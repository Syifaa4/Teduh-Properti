<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Teduh Properti</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{--p:#4f46e5;--n:#17163f;--m:#6b7095;--l:#e8e9f6}
*{box-sizing:border-box}body{margin:0;font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:#f3f3fd;color:var(--n)}
aside{position:fixed;inset:0 auto 0 0;width:220px;background:#fff;padding:24px 16px;display:flex;flex-direction:column;gap:6px;border-right:1px solid var(--l)}
aside b{font-size:20px;margin:0 10px 24px}aside a{padding:11px 14px;border-radius:12px;color:var(--m);text-decoration:none;font-weight:600}
aside a.on{background:linear-gradient(90deg,#4f46e5,#7c3aed);color:#fff}aside form{margin-top:auto}
.main{margin-left:220px;padding:28px;max-width:1200px}.guest{max-width:400px;margin:10vh auto;background:#fff;padding:32px;border-radius:24px;box-shadow:0 20px 50px #4f46e522}
h1{margin:0 0 18px}a{color:var(--p);font-weight:600}
input,select,textarea{font:inherit;padding:10px 12px;border:1px solid var(--l);border-radius:12px;background:#fff}
button,.btn{font:inherit;font-weight:600;border:0;border-radius:12px;padding:10px 18px;background:var(--p);color:#fff;cursor:pointer;text-decoration:none;display:inline-block}
label{display:block;margin:14px 0;font-weight:600}label input,label select,label textarea{display:block;width:100%;max-width:420px;margin-top:6px}
.x,.card{background:#fff;border-radius:20px;box-shadow:0 8px 24px #17163f0d;padding:20px}.x{overflow-x:auto;margin:16px 0;padding:8px 16px}
table{width:100%;border-collapse:collapse}th{color:var(--m);font-size:12px;text-transform:uppercase}td,th{padding:14px 10px;text-align:left;border-bottom:1px solid var(--l)}td a{margin-right:10px}td button{background:#fff1f2;color:#be123c;padding:6px 12px}
.e{color:#dc2626}.ok{background:#ecfdf5;color:#047857;padding:12px 16px;border-radius:12px}
.hero{display:flex;justify-content:space-between;align-items:center;gap:16px;border-radius:24px;padding:28px;background:linear-gradient(120deg,#c7d2fe,#e9d5ff);overflow:hidden}.hero svg{width:240px;flex:none;margin-bottom:-28px}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin:18px 0}.two{display:grid;grid-template-columns:2fr 1fr;gap:16px}
.card small{color:var(--m);font-weight:600}.card strong{display:block;font-size:23px;margin-top:8px}.dark{background:linear-gradient(135deg,#1e1b4b,#5b21b6);color:#fff}.dark small{color:#ddd6fe}
.bar{height:8px;background:var(--l);border-radius:9px;margin:5px 0;overflow:hidden}.bar i{display:block;height:100%;background:var(--p);border-radius:9px}.bar.r i{background:#fb7185}
.donut{width:160px;height:160px;border-radius:50%;margin:16px auto;display:grid;place-items:center}.donut span{background:#fff;width:116px;height:116px;border-radius:50%;display:grid;place-items:center;font-weight:800;font-size:22px}
.tag{padding:5px 11px;border-radius:99px;font-size:12px;font-weight:800;background:#ecfdf5;color:#047857}.tag.draft{background:#fffbeb;color:#b45309}
@media(max-width:800px){aside{position:static;width:auto;flex-direction:row;flex-wrap:wrap;align-items:center;padding:12px}aside b{margin:0 8px}aside form{margin:0}.main{margin:0;padding:16px}.grid{grid-template-columns:1fr 1fr}.two{grid-template-columns:1fr}.hero svg{display:none}}
</style></head><body>
@auth<aside><b>🏡 Teduh Properti</b>
<a href="/dashboard" @class(['on' => request()->is('dashboard')])>Dashboard</a>
<a href="/reports" @class(['on' => request()->is('reports*')])>Laporan Sewa</a>
<form method="post" action="/logout">@csrf<button>Logout</button></form></aside>@endauth
<main class="{{ auth()->check() ? 'main' : 'guest' }}">
@if(session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
@foreach($errors->all() as $e)<p class="e">{{ $e }}</p>@endforeach
@yield('body')</main></body></html>
