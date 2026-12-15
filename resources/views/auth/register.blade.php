@extends('layouts.app')
@section('title','Register')
@section('content')
<div class="card" style="max-width:520px;margin:auto"><h1>Student Registration</h1>
<form method="POST" action="{{ route('register') }}">@csrf
<label>Full name</label><input name="name" value="{{ old('name') }}" required maxlength="120">
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>Password</label><input type="password" name="password" required minlength="8">
<label>Confirm password</label><input type="password" name="password_confirmation" required>
<button>Create account</button>
</form></div>
@endsection
