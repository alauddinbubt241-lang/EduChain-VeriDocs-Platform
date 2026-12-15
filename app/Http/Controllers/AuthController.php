<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OtpChallenge;
use App\Support\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showOtp()
    {
        if (!session()->has('pending_otp_user_id')) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Please login first.']);
        }

        return view('auth.otp');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $email = strtolower(trim($data['email']));

        $user = User::create([
            'name' => $data['name'],
            'email' => $email,
            'password' => $data['password'],
            'role' => 'student',
            'is_active' => true,
        ]);

        $this->sendOtp($user);

        session([
            'pending_otp_user_id' => $user->id,
            'pending_otp_purpose' => 'registration',
        ]);

        return redirect()->route('otp.form')
            ->with('status', 'Registration successful. Check your email/log for OTP.');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', strtolower(trim($data['email'])))->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'Invalid email or password.',
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => 'Your account is disabled. Contact administrator.',
            ]);
        }

        $this->sendOtp($user);

        session([
            'pending_otp_user_id' => $user->id,
            'pending_otp_purpose' => 'login',
        ]);

        return redirect()->route('otp.form')
            ->with('status', 'OTP sent. Check your email/log.');
    }

    private function sendOtp(User $user): void
    {
        OtpChallenge::where('user_id', $user->id)
            ->where('used', false)
            ->update(['used' => true]);

        $otp = (string) random_int(100000, 999999);

        OtpChallenge::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(5),
            'attempts' => 0,
            'used' => false,
        ]);
        // Plaintext OTP must never be written to application logs.

        Mail::raw(
            "Your EduChain VeriDocs OTP is: {$otp}\nThis code expires in 5 minutes.",
            function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('EduChain VeriDocs OTP Verification');
            }
        );
    }

    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $userId = session('pending_otp_user_id');

        if (!$userId) {
            return redirect()->route('login')
                ->withErrors(['otp' => 'Session expired. Please login again.']);
        }

        $challenge = OtpChallenge::where('user_id', $userId)
            ->where('used', false)
            ->latest()
            ->first();

        if (!$challenge || $challenge->expires_at->isPast()) {
            if ($challenge) {
                $challenge->update(['used' => true]);
            }

            throw ValidationException::withMessages([
                'otp' => 'OTP expired. Please login/register again.',
            ]);
        }

        if ($challenge->attempts >= 5) {
            $challenge->update(['used' => true]);

            throw ValidationException::withMessages([
                'otp' => 'Too many incorrect attempts. Please login again.',
            ]);
        }

        if (!Hash::check($data['otp'], $challenge->code_hash)) {
            $challenge->increment('attempts');

            throw ValidationException::withMessages([
                'otp' => 'Incorrect OTP. Please try again.',
            ]);
        }

        $challenge->update(['used' => true]);

        $user = User::findOrFail($userId);

        if (!$user->is_active) {
            session()->forget(['pending_otp_user_id', 'pending_otp_purpose']);

            throw ValidationException::withMessages([
                'otp' => 'Your account is disabled.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        session()->forget(['pending_otp_user_id', 'pending_otp_purpose']);

        Activity::log('login_success', 'User logged in successfully');

        return redirect()->route('dashboard')
            ->with('status', 'Welcome to EduChain VeriDocs!');
    }

    public function logout(Request $request)
    {
        Activity::log('logout', 'User logged out');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('status', 'You have been logged out.');
    }
}
