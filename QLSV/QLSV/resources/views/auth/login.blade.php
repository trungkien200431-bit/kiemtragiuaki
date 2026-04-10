@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="card" style="max-width: 500px; margin: 40px auto;">
    <h2 class="text-center">Đăng nhập</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Mật khẩu</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="btn btn-primary" style="width:100%; margin-top:8px;">Đăng nhập</button>
    </form>
    <p class="text-center mt-2">Chưa có tài khoản? <a href="{{ route('register') }}" class="link">Đăng ký</a></p>
</div>
@endsection
