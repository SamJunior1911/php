<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác nhận đơn hàng</title>
</head>
<body>
    <h2>Cảm ơn {{ $order->name }} đã đặt hàng tại SamShop!</h2>

    <p>Thông tin đơn hàng của bạn:</p>

    <ul>
        <li><strong>Sản phẩm:</strong> {{ $product->name }}</li>
        <li><strong>Số lượng:</strong> {{ $orderDetail->quantity }}</li>
        <li><strong>Tổng tiền:</strong> {{ number_format($order->total_amount, 0, ',', '.') }} VND</li>
        <li><strong>Phương thức thanh toán:</strong> {{ $order->payment_status == 'unpaid' ? 'Thanh toán khi nhận hàng (COD)' : 'Đã thanh toán' }}</li>
    </ul>

    <p>Đơn hàng của bạn sẽ được giao tới địa chỉ: <strong>{{ $order->shipping_address }}</strong></p>

    <p>Cảm ơn bạn đã tin tưởng và mua sắm tại SamShop!</p>
</body>
</html>
