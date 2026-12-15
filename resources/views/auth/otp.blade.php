@extends('layouts.app')
@section('title','OTP Verification')
@section('content')
<div class="card" style="max-width:520px;margin:auto"><h1>OTP Verification</h1><p>Enter the 6-digit code sent to your email. In local mode, find it in <code>storage/logs/laravel.log</code>.</p>
<form method="POST" action="{{ route('otp.verify') }}">@csrf
<label>6-digit OTP</label><input name="otp" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required>
<button>Verify & Continue</button></form></div>
@endsection
