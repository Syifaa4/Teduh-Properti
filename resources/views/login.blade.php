@extends('layout') @section('body')
<h1>Login</h1><form method="post" action="/login">@csrf
<label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
<label>Password <input type="password" name="password" required></label><button>Masuk</button></form>
@endsection
