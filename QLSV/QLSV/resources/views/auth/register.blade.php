@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<div class="card" style="max-width: 500px; margin: 40px auto;">
    <h2 class="text-center">Đăng ký tài khoản</h2>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label for="name">Họ tên</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Mật khẩu</label>
        <input type="password" id="password" name="password" required>

        <label for="password_confirmation">Xác nhận mật khẩu</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>

        <button type="submit" class="btn btn-primary" style="width:100%; margin-top:8px;">Đăng ký</button>
    </form>
    <p class="text-center mt-2">Đã có tài khoản? <a href="{{ route('login') }}" class="link">Đăng nhập</a></p>
</div>
@endsection
