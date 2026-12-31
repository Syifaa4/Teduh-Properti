<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login - Teduh Properti</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;font-family:'Plus Jakarta Sans',system-ui,sans-serif;color:#17163f;background:#4c4673 url(/images/login.jpg) center bottom/cover fixed}
.bg{position:fixed;inset:0;width:100%;height:100%}.brand{position:fixed;top:24px;left:32px;color:#fff;font-weight:800;font-size:20px}
form{position:relative;width:100%;max-width:390px;padding:36px;border-radius:28px;text-align:center;background:#ffffffd1;backdrop-filter:blur(16px);border:1px solid #fff;box-shadow:0 30px 70px #0006}
h1{margin:8px 0;font-size:26px}p{margin:0 0 20px;color:#6b7095;font-size:14px}.ico{font-size:48px}
label{display:block;text-align:left;font-weight:600;font-size:14px;margin-top:14px}
input{display:block;width:100%;margin-top:6px;padding:12px 14px;border-radius:14px;border:1px solid #dcdcf2;font:inherit}
button{width:100%;margin-top:22px;padding:13px;border:0;border-radius:99px;background:linear-gradient(90deg,#4f46e5,#7c3aed);color:#fff;font:800 15px inherit;font-family:inherit;cursor:pointer}
.e{color:#be123c;background:#fff1f2;padding:10px;border-radius:12px}
</style></head><body>

<div class="brand">🏡 Teduh Properti</div>
<form method="post" action="/login">@csrf
<div class="ico">🔑</div><h1>Selamat datang!</h1><p>Masuk untuk memantau laporan sewa properti.</p>
@foreach($errors->all() as $e)<p class="e">{{ $e }}</p>@endforeach
<label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
<label>Password<input type="password" name="password" required></label>
<button>Masuk</button></form></body></html>
