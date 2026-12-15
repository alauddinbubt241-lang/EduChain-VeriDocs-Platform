@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="card" style="max-width:520px;margin:auto"><h1>Login</h1>
<form method="POST" action="{{ route('login') }}">@csrf
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
<label>Password</label><input type="password" name="password" required autocomplete="current-password">
<button>Continue with OTP</button>
</form><p><a href="{{ route('password.request') }}">Forgot password?</a> · <a href="{{ route('register') }}">Create account</a></p></div>
@endsection
