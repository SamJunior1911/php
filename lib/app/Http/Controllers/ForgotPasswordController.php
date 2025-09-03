<?php
namespace App\Http\Controllers;

use App\Models\PasswordResetCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    // Hiển thị form nhập email
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    // Gửi mã OTP đến email
    public function sendResetCode(Request $request)
    {
        $email = trim(strtolower($request->email)); // Chuẩn hóa email

$request->validate([
    'email' => 'required|email'
]);

if (!User::where('email', $email)->exists()) {
    return back()->withErrors(['email' => 'Email không tồn tại trong hệ thống!']);
}


        // Tạo mã OTP ngẫu nhiên (6 số)
        $code = rand(100000, 999999);

        // Xóa mã cũ nếu có
        PasswordResetCode::where('email', $request->email)->delete();

        // Lưu mã OTP vào database
        PasswordResetCode::create([
            'email' => $request->email,
            'code' => $code,
            'created_at' => now(),
        ]);

        // Gửi email chứa mã OTP
        Mail::raw("Mã xác nhận của bạn: $code", function ($message) use ($request) {
            $message->to($request->email)->subject('Mã xác nhận đặt lại mật khẩu');
        });

        return redirect()->route('password.reset')->with('success', 'Mã xác nhận đã được gửi!');
    }

    // Hiển thị form nhập mã OTP và mật khẩu mới
    public function showResetPasswordForm()
    {
        return view('auth.reset-password');
    }

    // Xác thực mã OTP và đặt lại mật khẩu
    public function resetPassword(Request $request)
    {
        $email = trim(strtolower($request->email));
        $request->validate([
            'email' => 'required|email',
            'code' => 'required',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[A-Z])(?=.*[\W_]).+$/'
            ],
        ]);

        // Kiểm tra mã OTP có hợp lệ không
        $resetCode = PasswordResetCode::where('email', $request->email)
                                      ->where('code', $request->code)
                                      ->first();

        if (!$resetCode || Carbon::parse($resetCode->created_at)->addMinutes(10)->isPast()) {
            return back()->withErrors(['code' => 'Mã xác nhận không hợp lệ hoặc đã hết hạn!']);
        }

        // Cập nhật mật khẩu mới
        $user = User::where('email', $request->email)->first();
        $user->update(['password' => Hash::make($request->password)]);

        // Xóa mã OTP sau khi dùng
        $resetCode->delete();

        return redirect()->route('ilogin')->with('success', 'Mật khẩu đã được đặt lại thành công!');
    }
}
