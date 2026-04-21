<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Exception;

class AuthController extends Controller
{
    // Chuyển hướng người dùng sang Google/Facebook
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    // Xử lý dữ liệu trả về sau khi người dùng cho phép
    public function callback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();

            // Tìm user theo email
            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                // Lần đầu đăng nhập -> Tạo tài khoản mới
                $user = User::create([
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'avatar' => $socialUser->getAvatar(),
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                    'student_id' => '23810310424', // Điền mã SV của bạn
                    'password' => null // Vì đăng nhập social nên không cần password
                ]);
            } else {
                // Đã có tài khoản -> Cập nhật avatar và ID nền tảng mới nhất
                $user->update([
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                    'avatar' => $socialUser->getAvatar(),
                ]);
            }

            // Tiến hành cho user đăng nhập vào hệ thống
            Auth::login($user);

            // Chuyển tới trang quản trị
            return redirect()->route('dashboard');

        } catch (Exception $e) {
            // Lỗi hoặc user từ chối quyền -> đẩy về trang đăng nhập
            return redirect()->route('login')->withErrors([
                'error' => 'Đăng nhập thất bại hoặc bạn đã từ chối cấp quyền.'
            ]);
        }
    }

    // Hiển thị giao diện Dashboard
    public function dashboard()
    {
        return view('dashboard');
    }

    // Đăng xuất
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}