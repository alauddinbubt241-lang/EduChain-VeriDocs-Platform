@extends('layouts.app')
@section('title','Certificate Verification')
@section('content')
<div class="card"><h1>Certificate Verification</h1>
<p><strong>Status:</strong> <span style="color:green">Authentic / Approved</span></p>
<p><strong>Certificate ID:</strong> {{ $document->verification_code }}</p>
<p><strong>Student:</strong> {{ $document->user->name }}</p>
<p><strong>Document:</strong> {{ $document->title }}</p>
<p><strong>Issued:</strong> {{ optional($document->certificate_issued_at)->format('d M Y, h:i A') }}</p>
<p><strong>SHA-256:</strong> <code>{{ $document->sha256_hash }}</code></p>
</div>
@endsection
