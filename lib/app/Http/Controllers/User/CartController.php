<?php

namespace App\Http\Controllers\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Mail\OrderSuccessMail; 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log; 
use App\Models\OrderDetail;
use Illuminate\Support\Facades\Auth;
class CartController extends Controller
{
    // Thêm sản phẩm vào giỏ hàng
    public function addToCart($id)
    {
        $product = Product::find($id);
    
        if (!$product) {
            return response()->json(['message' => 'Sản phẩm không tồn tại'], 404);
        }
        $imagePath = $product->firstImage?->image_path ?? 'img/no-image.png';
        $cart = session()->get('cart', []);
    
        // Nếu sản phẩm đã có trong giỏ, tăng số lượng
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Nếu chưa có, thêm sản phẩm vào giỏ
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => asset($imagePath),
            ];
        }
    
        // Lưu lại giỏ hàng vào session
        session()->put('cart', $cart);
    
        // Tính tổng số lượng các sản phẩm trong giỏ hàng
        $cartCount = array_sum(array_column($cart, 'quantity'));
    
        // Trả về thông báo thành công và số lượng giỏ hàng
        return response()->json([
            'message' => 'Thêm giỏ hàng thành công',
            'cartCount' => $cartCount, // Thay count($cart) bằng tổng số sản phẩm
        ]);
    }
    


    // Hiển thị giỏ hàng
    public function showCart()
    {
        $cart = session()->get('cart', []);
        return view('frontend.cart', compact('cart'));
    }


    // Xóa sản phẩm khỏi giỏ hàng
    public function removeFromCart($productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return redirect()->route('frontend.cart')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }
    public function update(Request $request, $id)
{
    $cart = session()->get('cart', []);
    if (isset($cart[$id])) {
        $cart[$id]['quantity'] = max(1, (int) $request->quantity); // Đảm bảo số lượng >= 1
        session()->put('cart', $cart);
        return response()->json(['success' => true]);
    }
    return response()->json(['success' => false]);
}

 public function checkout(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email|max:255',
        'name' => 'required|string|max:100',
        'phone' => ['required', 'regex:/^0[0-9]{9}$/'], 
        'add' => 'required|string|max:255',
        'phone.regex' => 'Số điện thoại phải có đúng 10 chữ số và không chứa ký tự đặc biệt!',
    ]);
    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }
    
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->back()->with('error', 'Giỏ hàng trống!');
    }

    DB::beginTransaction(); // Bắt đầu transaction để đảm bảo tính toàn vẹn dữ liệu

    try {
        // Tính tổng tiền đơn hàng
        $totalAmount = array_sum(array_map(function ($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        // Lấy user_id nếu có đăng nhập
        $userId = Auth::check() ? Auth::id() : null;

        // Tạo đơn hàng
        $order = Order::create([
            'user_id' => $userId,
            'order_date' => now(), // Carbon::now() có thể thay bằng now()
            'order_status' => 'pending', // Đơn hàng đang chờ xử lý
            'total_amount' => $totalAmount,
            'payment_status' => 'unpaid', // Chưa thanh toán
            'shipping_address' => $request->add,
            'phone' => $request->phone,
            'email' => $request->email,
            'name' => $request->name,
            'shipping_method' => 'standard', // Mặc định là giao hàng tiêu chuẩn
            'shipping_cost' => 10.00, // Nếu có phí vận chuyển, có thể thay đổi giá trị này
        ]);

        // Lưu chi tiết đơn hàng và cập nhật số lượng tồn kho
        foreach ($cart as $productId => $details) {
            $product = Product::find($productId);

            if (!$product || $product->quantity < $details['quantity']) {
                DB::rollBack(); // Hủy transaction nếu sản phẩm không đủ hàng
                return redirect()->back()->with('error', 'Sản phẩm ' . ($product ? $product->name : 'không xác định') . ' không đủ hàng!');
            }

            // Lưu chi tiết đơn hàng
            OrderDetail::create([
                'order_id' => $order->order_id , // Sửa từ $order->order_id thành $order->id
                'product_id' => $productId,
                'quantity' => $details['quantity'],
                'unit_price' => $details['price'],
                'total_price' => $details['price'] * $details['quantity'],
            ]);
            
            // Cập nhật số lượng tồn kho
            $product->quantity -= $details['quantity'];
            $product->save();
        }

        DB::commit(); // Xác nhận transaction
        Mail::to($order->email)->send(new OrderSuccessMail($order, $order->orderDetails->first(), $product));

        // Xóa giỏ hàng sau khi đặt hàng thành công
        session()->forget('cart');

        return redirect()->route('frontend.invoice')->with('success', 'Đặt hàng thành công!');
    } catch (\Exception $e) {
        DB::rollBack(); // Hủy transaction nếu có lỗi
        return redirect()->back()->with('error', 'Có lỗi xảy ra! ' . $e->getMessage());
    }
}

    public function buy($id)
    {
        $product = Product::with('images')->find($id);
        if (!$product) {
            return response()->json(['message' => 'Sản phẩm không tồn tại'], 404);
        }
        else
        {
            return view('frontend.buynoww',compact('product'));
        }
    }
    public function checkoutbuy(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => ['required', 'regex:/^0[0-9]{9}$/'], // Chỉ nhận số, bắt đầu bằng 0 và có đúng 10 số
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric',
            'product_id' => 'required|exists:products,id',
        ], [
            'phone.regex' => 'Số điện thoại phải có đúng 10 chữ số và không chứa ký tự đặc biệt!',
        ]);
    
        try {
            DB::beginTransaction(); // Bắt đầu transaction để tránh lỗi dữ liệu
    
            // Lấy thông tin sản phẩm
            $product = Product::find($request->product_id);
            if (!$product) {
                return response()->json(['message' => 'Sản phẩm không tồn tại'], 404);
            }
    
            // Kiểm tra số lượng sản phẩm có đủ không
            if ($product->quantity < $request->quantity) {
                return redirect()->back()->with('error', 'Sản phẩm không đủ hàng trong kho!');
            }
    
            // Lấy user_id nếu có đăng nhập
            $userId = Auth::check() ? Auth::id() : null;
    
            // Tạo đơn hàng mới
            $order = Order::create([
                'user_id' => $userId,
                'order_date' => now(),
                'order_status' => 'pending', // Trạng thái mặc định
                'total_amount' => $request->total_price,
                'payment_status' => 'unpaid', // Chưa thanh toán
                'shipping_address' => $request->shipping,
                'shipping_method' => 'COD',
                'phone' => $request->phone,
                'name' => $request->name,
                'email' => $request->email
            ]);
    
            // Tạo chi tiết đơn hàng
            OrderDetail::create([
                'order_id' => $order->order_id, // Sửa lỗi từ $order->order_id thành $order->id
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'unit_price' => $product->price,
                'total_price' => $request->quantity * $product->price,
            ]);
    
            // Cập nhật số lượng sản phẩm trong kho
            $product->quantity -= $request->quantity;
            $product->save();
    // Sau DB::commit()
Mail::to($order->email)->send(new OrderSuccessMail($order, $order->orderDetails->first(), $product));

            DB::commit(); // Lưu vào database
    
            return redirect()->route('frontend.invoice')->with('success', 'Đặt hàng thành công!');
        } catch (\Exception $e) {
            DB::rollback(); // Nếu có lỗi, rollback dữ liệu
            Log::error('🔥 Lỗi khi lưu đơn hàng: ' . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại sau!'. $e->getMessage());
        }
    }
    public function cancel(Order $order)
    {
        // Kiểm tra xem đơn hàng có thuộc về user hiện tại không
        if ($order->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Bạn không có quyền hủy đơn hàng này.');
        }

        // Kiểm tra xem đơn hàng có thể hủy không
        if (!$order->isCancelable()) {
            return redirect()->back()->with('error', 'Đơn hàng không thể hủy.');
        }

        // Cập nhật trạng thái đơn hàng
        $order->update(['order_status' => 'Cancelled']);
        foreach ($order->orderDetails as $detail) {
            // Cộng lại số lượng sản phẩm trong kho
            $product = $detail->product;
            $product->quantity += $detail->quantity; // Cộng lại số lượng
            $product->save();
        }

        return redirect()->back()->with('success', 'Đơn hàng đã được hủy thành công.');
    }
    
    
}
