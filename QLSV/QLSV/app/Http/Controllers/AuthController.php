<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Hiển thị form đăng ký
    public function showRegister()
    {
        return view('auth.register');
    }

    // Xử lý đăng ký
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required'       => 'Vui lòng nhập họ tên.',
            'name.max'            => 'Họ tên không được vượt quá 255 ký tự.',
            'email.required'      => 'Vui lòng nhập email.',
            'email.email'         => 'Email không đúng định dạng.',
            'password.required'   => 'Vui lòng nhập mật khẩu.',
            'password.min'        => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed'  => 'Xác nhận mật khẩu không khớp.',
        ]);

        // Lấy danh sách users từ session
        $users = session('users', []);

        // Kiểm tra email đã tồn tại chưa
        foreach ($users as $user) {
            if ($user['email'] === $request->email) {
                return back()->withErrors(['email' => 'Email đã được sử dụng.'])->withInput();
            }
        }

        // Thêm user mới
        $users[] = [
            'id'       => count($users) + 1,
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
        ];

        session(['users' => $users]);

        return redirect()->route('login')->with('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
    }

    // Hiển thị form đăng nhập
    public function showLogin()
    {
        return view('auth.login');
    }

    // Xử lý đăng nhập
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Vui lòng nhập email.',
            'email.email'       => 'Email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $users = session('users', []);

        foreach ($users as $user) {
            if ($user['email'] === $request->email && $user['password'] === $request->password) {
                session(['user' => $user]);
                return redirect()->route('lophoc.index')->with('success', 'Đăng nhập thành công!');
            }
        }

        return back()->withErrors(['email' => 'Email hoặc mật khẩu không đúng.'])->withInput();
    }

    // Đăng xuất
    public function logout()
    {
        session()->forget('user');
        return redirect()->route('login')->with('success', 'Đã đăng xuất.');
    }
}
