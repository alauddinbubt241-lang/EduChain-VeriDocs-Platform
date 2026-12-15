<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PasswordController extends Controller
{
    public function showForgot() { return view('auth.forgot'); }

    public function sendReset(Request $request)
    {
        $data = $request->validate(['email' => ['required','email']]);
        $user = User::where('email', strtolower($data['email']))->first();
        if ($user) {
            $token = Str::random(64);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                ['token' => Hash::make($token), 'created_at' => now()]
            );
            $url = route('password.reset', ['token' => $token]).'?email='.urlencode($user->email);
            Mail::raw("Reset your password using this link (valid for 60 minutes): {$url}", function ($message) use ($user) {
                $message->to($user->email)->subject('EduChain VeriDocs password reset');
            });
            Activity::log('password_reset_requested', 'Password reset requested');
        }
        return back()->with('status', 'If the email exists, a password reset link has been sent.');
    }

    public function showReset(string $token, Request $request)
    {
        return view('auth.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'token' => ['required'], 'email' => ['required','email'],
            'password' => ['required','confirmed','min:8'],
        ]);
        $record = DB::table('password_reset_tokens')->where('email', strtolower($data['email']))->first();
        if (!$record || now()->diffInMinutes($record->created_at) > 60 || !Hash::check($data['token'], $record->token)) {
            throw ValidationException::withMessages(['email' => 'Reset link is invalid or expired.']);
        }
        User::where('email', strtolower($data['email']))->update(['password' => Hash::make($data['password'])]);
        DB::table('password_reset_tokens')->where('email', strtolower($data['email']))->delete();
        Activity::log('password_reset', 'Password successfully reset');
        return redirect()->route('login')->with('status', 'Password changed. Please log in again.');
    }
}
