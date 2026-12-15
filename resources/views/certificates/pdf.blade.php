<!doctype html>
<html><head><meta charset="utf-8"><style>
@page{margin:28px}body{font-family:DejaVu Sans, sans-serif;color:#172554}
.frame{border:8px double #1d4ed8;padding:34px;height:470px;text-align:center}
h1{font-size:34px;color:#1e3a8a;margin:12px}h2{font-size:25px;margin:18px}
.name{font-size:28px;font-weight:bold;border-bottom:1px solid #94a3b8;display:inline-block;padding:8px 35px}
.meta{font-size:12px;color:#475569}.qr{position:absolute;right:55px;bottom:35px;width:115px}
.id{font-size:12px;letter-spacing:1px}
</style></head><body>
<div class="frame">
<p style="letter-spacing:4px">EDUCHAIN VERIDOCS</p>
<h1>CERTIFICATE OF DOCUMENT VERIFICATION</h1>
<p>This is to certify that the academic document submitted by</p>
<div class="name">{{ $document->user->name }}</div>
<h2>{{ $document->title }}</h2>
<p>has been reviewed and approved by the authorized institution.</p>
<p class="id">CERTIFICATE ID: {{ $document->verification_code }}</p>
<p class="meta">Issued on {{ optional($document->certificate_issued_at)->format('d F Y') }} · SHA-256: {{ substr($document->sha256_hash,0,24) }}...</p>
<img class="qr" src="data:image/png;base64,{{ $qrData }}">
<p class="meta" style="position:absolute;right:36px;bottom:12px">Scan QR to verify online</p>
</div></body></html>
