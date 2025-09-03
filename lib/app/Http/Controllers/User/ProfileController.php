<?php 

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user(); 
        return view('frontend.profile', compact('user'));
    }

    public function update(Request $request)
{
    $request->validate([
        'address' => 'nullable|string|max:255',
        'phone' => 'nullable|regex:/^0[0-9]{9}$/',
    ], [
        'phone.regex' => 'Số điện thoại phải có 10 chữ số và bắt đầu bằng số 0',
    ]);

    $user = Auth::user();
    $user->update([
        'address' => $request->address,
        'phone' => $request->phone,
    ]);

    return response()->json(['success' => true, 'message' => 'Cập nhật thành công']);
}

}
