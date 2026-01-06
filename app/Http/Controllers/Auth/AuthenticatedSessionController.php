<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
{
    // Lấy user theo email để kiểm tra block
    $user = \App\Models\User::where('email', $request->email)->first();

    // Nếu user tồn tại và bị chặn → không cho đăng nhập
    if ($user && $user->is_blocked) {
        return back()->withErrors([
            'email' => 'Tài khoản của bạn đã bị chặn. Vui lòng liên hệ quản trị viên.',
        ]);
    }

    // Xác thực đăng nhập (mặc định của Breeze)
    $request->authenticate();

    // Tạo session mới
    $request->session()->regenerate();

    return redirect()->intended('/')->with('success', 'Đăng nhập thành công!');
}



    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
