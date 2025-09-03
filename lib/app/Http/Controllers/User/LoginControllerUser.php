<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\EmailVerificationCode;
use Illuminate\Support\Str;
class LoginControllerUser extends Controller
{
    public function getLogin()
    {
        return view('frontend.login');
    }

    public function postLogin(Request $request)
    {   
        $credentials = ['email' => $request->email, 'password' => $request->password];

        $remember = $request->has('remember'); // Kiểm tra remember

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if ($user->level == 2) {
                return redirect()->intended('user/home');
            }

            // Nếu user có level 1, đăng xuất ngay lập tức
            Auth::logout();
        }

        return back()->withInput()->with('error', 'Tài khoản hoặc mật khẩu không đúng');
    }
    // Hiển thị form đăng ký
    public function getRegister()
    {
        return view('frontend.register');
    }
    
    // Gửi mã OTP
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:vp_users,email',
            'password' => [
                'required',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[A-Z])(?=.*[\W]).+$/'
            ],
        ], [
            'email.unique' => 'Tài khoản đã tồn tại!',
            'password.regex' => 'Mật khẩu phải có ít nhất một chữ hoa và một ký tự đặc biệt!',
        ]);
        if (User::where('email', $request->email)->exists()) {
            return redirect()->route('register')->withErrors([
                'email' => 'Email này đã có tài khoản rồi!'
            ])->withInput();
        }
        // Tạo mã OTP
        $otp = rand(100000, 999999);
    
        // Xóa OTP cũ nếu có
        EmailVerificationCode::where('email', $request->email)->delete();
    
        // Lưu OTP mới
        EmailVerificationCode::create([
            'email' => $request->email,
            'code' => $otp,
        ]);
    
        // Gửi OTP qua email
        Mail::raw("Mã xác nhận đăng ký tài khoản của bạn là: $otp", function ($message) use ($request) {
            $message->to($request->email)->subject('Xác nhận đăng ký tài khoản');
        });
    
        // Lưu thông tin đăng ký vào session
        session()->put('register_data', [
            'email' => $request->email,
            'password' => $request->password,
        ]);
    
        // Cờ để view hiển thị form OTP
        session()->flash('show_otp_form', true);
    
        return redirect()->route('register')->with('success', 'Mã OTP đã được gửi, vui lòng kiểm tra email!');
    }
    
    // Xác thực mã OTP và tạo tài khoản
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:6',
        ]);
    
        $verification = EmailVerificationCode::where('email', $request->email)
            ->where('code', $request->code)
            ->first();
    
            if (!$verification || now()->diffInSeconds($verification->created_at) > 60) {
                session()->flash('show_otp_form', true);
                return redirect()->route('register')->withErrors(['code' => 'Mã OTP không hợp lệ hoặc đã hết hạn!']);
            }
            
    
        // Xóa mã OTP sau khi xác thực thành công
        $verification->delete();
    
        // Lấy dữ liệu đăng ký từ session
        $registerData = session('register_data');
    
        if (!$registerData) {
            return redirect()->route('register')->withErrors(['error' => 'Dữ liệu đăng ký không hợp lệ, vui lòng thử lại.']);
        }
    
        // Tạo user mới
        $user = new User();
        $user->email = $registerData['email'];
        $user->password = bcrypt($registerData['password']);
        $user->level = 2;
        $user->save();
    
        // Xóa session
        session()->forget('register_data');
    
        return redirect()->route('ilogin')->with('success', 'Tài khoản của bạn đã được tạo!');
    }
    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);
    
        $emailExists = User::where('email', $request->email)->exists();
    
        if ($emailExists) {
            return response()->json([
                'status' => false,
                'message' => 'Email này đã tồn tại. Vui lòng chọn email khác!'
            ], 200);
        }
    
        return response()->json([
            'status' => true,
            'message' => 'Email hợp lệ. Tiếp tục đăng ký.'
        ]);
    }
    

    
}
