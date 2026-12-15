<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'EduChain VeriDocs')</title>
<style>
:root{--navy:#14213d;--blue:#2563eb;--bg:#f3f6fb;--muted:#64748b}
*{box-sizing:border-box}body{margin:0;background:var(--bg);font-family:Arial,sans-serif;color:#172033}
nav{background:var(--navy);color:white;padding:16px 5%;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
nav a{color:white;text-decoration:none;margin-right:14px}.wrap{max-width:1100px;margin:32px auto;padding:0 18px}
.card{background:white;border-radius:14px;padding:22px;margin:16px 0;box-shadow:0 5px 24px #14213d0c}
h1,h2,h3{color:var(--navy)}input,select,textarea{width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:8px;margin:6px 0 14px}
button,.btn{background:var(--blue);color:white;border:0;padding:11px 16px;border-radius:8px;cursor:pointer;text-decoration:none;display:inline-block}
.btn.secondary{background:#475569}.danger{background:#b91c1c}.muted{color:var(--muted)}.alert{padding:12px;border-radius:8px;background:#dcfce7;margin:12px 0}.error{background:#fee2e2;padding:10px;border-radius:8px}
table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:10px;border-bottom:1px solid #e2e8f0}small{color:var(--muted)}
</style>
</head>
<body>
<nav><strong>EduChain VeriDocs</strong><div><a href="{{ route('home') }}">Home</a>@auth<a href="{{ route('dashboard') }}">Dashboard</a><form style="display:inline" method="POST" action="{{ route('logout') }}">@csrf<button class="danger">Logout</button></form>@else<a href="{{ route('login') }}">Login</a><a href="{{ route('register') }}">Register</a>@endauth</div></nav>
<div class="wrap">
@if(session('status'))<div class="alert">{{ session('status') }}</div>@endif
@if($errors->any())<div class="error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</div>
</body></html>
