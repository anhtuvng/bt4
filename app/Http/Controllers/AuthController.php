<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Hiển thị trang đăng nhập
    public function showLogin()
    {
        // Nếu đã đăng nhập rồi thì vào thẳng Dashboard, không cho ở lại trang Login nữa
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    // 2. Xử lý đăng nhập
    public function login(Request $request)
    {
        // Kiểm tra dữ liệu đầu vào
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Vui lòng nhập tài khoản',
            'password.required' => 'Vui lòng nhập mật khẩu',
        ]);

        // Thực hiện đăng nhập
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            /**
             * SỬA TẠI ĐÂY: Chuyển hướng về trang 'dashboard' thay vì 'students'
             * intended('dashboard') sẽ ưu tiên quay lại trang người dùng định vào trước đó, 
             * nếu không có thì mặc định vào dashboard.
             */
            return redirect()->intended(route('dashboard'))->with('success', 'Chào mừng ' . Auth::user()->name);
        }

        // Nếu thất bại, quay lại kèm thông báo lỗi
        return back()->withErrors([
            'loginError' => 'Tài khoản hoặc mật khẩu không chính xác.',
        ])->withInput($request->only('username'));
    }

    // 3. Đăng xuất
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}