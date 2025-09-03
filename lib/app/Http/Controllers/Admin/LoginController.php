<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class LoginController extends Controller
{
    public function getLogin()
    {
        return view('backend.login');
    }

    public function postLogin(Request $request)
    {   
        $credentials = ['email' => $request->email, 'password' => $request->password];

        $remember = $request->has('remember'); // Kiểm tra remember

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if ($user->level == 1) {
                return redirect()->intended('admin/home');
            }

            // Nếu user có level 2, đăng xuất ngay lập tức
            Auth::logout();
        }

        return back()->withInput()->with('error', 'Tài khoản hoặc mật khẩu không đúng');
    }
    
    
    
}
