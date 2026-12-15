@extends('layouts.app')
@section('title','Reset Password')
@section('content')
<div class="card" style="max-width:520px;margin:auto"><h1>Reset Password</h1>
<form method="POST" action="{{ route('password.update') }}">@csrf
<input type="hidden" name="token" value="{{ $token }}">
<label>Email</label><input type="email" name="email" value="{{ $email }}" required>
<label>New password</label><input type="password" name="password" minlength="8" required>
<label>Confirm new password</label><input type="password" name="password_confirmation" required>
<button>Reset password</button></form></div>
@endsection
