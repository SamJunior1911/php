<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderDetail;


class OrderController extends Controller
{
    public function index()
{
    $orders = Order::orderBy('order_date', 'desc')->paginate(10);
    return view('backend.order', compact('orders'));
}
public function update(Request $request, $id)
{
    $request->validate([
        'order_status' => 'nullable|string',
        'payment_status' => 'nullable|string',
    ]);

    $order = Order::findOrFail($id);
    $previousStatus = $order->order_status;

    $order->update(array_filter($request->only(['order_status', 'payment_status'])));

    if ($request->order_status === 'Cancelled' && $previousStatus !== 'Cancelled') {
        $orderDetails = OrderDetail::where('order_id', $id)->get();

        foreach ($orderDetails as $detail) {
            $product = $detail->product;
            if ($product) {
                $product->quantity += $detail->quantity;
                $product->save();
            }
        }
    }

    return response()->json(['success' => true]);
}




public function destroy($id)
{
    $order = Order::findOrFail($id);
    $order->delete();

    return redirect()->route('admin.orders.index')->with('success', 'Xóa hóa đơn thành công!');
}

public function show($id)
{
    // Lấy đơn hàng cùng với chi tiết sản phẩm
    $order = Order::with('orderDetails.product')->findOrFail($id);
    return view('backend.orderdetail', compact('order'));
}
public function edit($id)
{
    $order = Order::findOrFail($id);
    return view('backend.edit.order', compact('order'));
}



}
