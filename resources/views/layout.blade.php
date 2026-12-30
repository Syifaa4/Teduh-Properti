<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Teduh Properti</title>
<style>body{font-family:system-ui;max-width:860px;margin:auto;padding:16px;color:#1c2340}nav{display:flex;gap:16px;align-items:center}table{width:100%;border-collapse:collapse}td,th{border-bottom:1px solid #ddd;padding:8px;text-align:left}.x{overflow-x:auto}label{display:block;margin:10px 0}input,select,textarea,button{padding:8px;font:inherit}.e{color:#b42318}.c{display:inline-block;background:#eef2ff;padding:12px;margin:4px;border-radius:8px}</style></head><body>
@auth<nav><b>Teduh Properti</b><a href="/dashboard">Dashboard</a><a href="/reports">Laporan</a><form method="post" action="/logout">@csrf<button>Logout</button></form></nav>@endauth
@if(session('ok'))<p>{{ session('ok') }}</p>@endif
@foreach($errors->all() as $e)<p class="e">{{ $e }}</p>@endforeach
@yield('body')</body></html>
