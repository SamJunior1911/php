<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
class InvoiceController extends Controller
{
    public function showInvoice()
    {
        // Kiểm tra nếu người dùng chưa đăng nhập
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Lấy các đơn hàng của người dùng
        $orders = Order::where('user_id', auth()->id())->paginate(6);

        return view('frontend.invoice', compact('orders'));
    }
    
    public function showInvoiceDetails($orderId)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Tìm đơn hàng theo ID
        $order = Order::where('user_id', auth()->id())->findOrFail($orderId);

        // Trả về view chi tiết đơn hàng
        return view('frontend.invoice_details', compact('order'));
    }

}

