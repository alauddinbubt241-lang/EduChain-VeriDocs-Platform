@extends('layouts.app')
@section('title','EduChain VeriDocs')
@section('content')
<div class="card">
<h1>Academic Document & Certificate Verification</h1>
<p class="muted">A secure platform to submit academic documents, review them, issue downloadable certificates and verify authenticity using QR codes.</p>
<a class="btn" href="{{ route('register') }}">Create Student Account</a>
<a class="btn secondary" href="{{ route('login') }}">Sign In</a>
</div>
<div class="card"><h2>How it works</h2><p>Students upload documents → Teachers/Admin review → Approved documents receive a certificate PDF with a QR code → Anyone can scan the QR code to verify the certificate online.</p></div>
@endsection
