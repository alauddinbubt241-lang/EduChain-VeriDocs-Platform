@extends('layouts.app')
@section('title','Forgot Password')
@section('content')
<div class="card" style="max-width:520px;margin:auto"><h1>Forgot Password</h1>
<form method="POST" action="{{ route('password.email') }}">@csrf
<label>Account email</label><input type="email" name="email" required><button>Send reset link</button></form></div>
@endsection
