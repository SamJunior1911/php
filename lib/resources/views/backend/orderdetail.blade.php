<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">    
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Vietpro Shop - Invoice Details</title>
    <base href="{{asset('layout/frontend')}}/">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/home.css">
    <script type="text/javascript" src="js/jquery-3.2.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.6/umd/popper.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <section id="body">
        <div class="container">
            <div class="row">
                <div id="main" class="col-md-12">
                    <h1>Hóa Đơn Của Bạn</h1>
                    <button class="btn btn-primary mb-3" onclick="history.back()">⬅ Quay Lại</button>

                    <table class="table table-bordered">
                        <tr>
                            <th>Mã đơn hàng</th>
                            <td>{{ $order->order_id }}</td>
                        </tr>
                        @if(session('customer_info'))
                        <tr>
                            <th>Tên</th>
                            <td>{{ session('customer_info')['name'] }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ session('customer_info')['email'] }}</td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>{{ session('customer_info')['phone'] }}</td>
                        </tr>
                        <tr>
                            <th>Địa chỉ</th>
                            <td>{{ session('customer_info')['add'] }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Order Date</th>
                            <td>{{ $order->created_at }}</td>
                        </tr>
                        <tr>
                            <th>Địa chỉ nhận hàng</th>
                            <td>{{ $order->shipping_address }}</td>
                        </tr>
                    </table>

                    <h3>Chi tiết đơn hàng:</h3>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Đơn giá</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $total = 0;
                            @endphp
                            @foreach ($order->orderDetails as $detail)
                                <tr>
                                    <td>{{ $detail->product->name }}</td>
                                    <td>{{ $detail->quantity }}</td>
                                    <td>{{ number_format($detail->unit_price, 0, ',', '.') }} VND</td>
                                    <td>{{ number_format($detail->total_price, 0, ',', '.') }} VND</td>
                                </tr>
                                @php
                                    $total += $detail->quantity * $detail->unit_price;
                                @endphp
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">Tổng cộng:</th>
                                <th>{{ number_format($total, 0, ',', '.') }} VND</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
