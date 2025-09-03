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
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Bootstrap 5.3 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet"/>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- AOS CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.6/umd/popper.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style> 
           body {
      font-family: 'Poppins', sans-serif;
      background-color: #fefefe;
      color: #333;
    }

    header {
      background: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      padding: 1rem 0;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .navbar-brand {
      font-weight: 700;
      color: #000;
      display: flex;
      align-items: center;
      font-size: 1.8rem;
      text-decoration: none;
    }
    footer {
      background: #000;
      color: #aaa;
      padding: 2rem 0;
      text-align: center;
    }
    footer a {
      color: #f0c14b;
      margin: 0 0.5rem;
      text-decoration: none;
      transition: 0.3s;
    }
    footer a:hover {
      color: #d4aa3c;
    }

    </style>
</head>
<body>

<header>
  <nav class="container d-flex justify-content-between align-items-center py-3">
  <a class="navbar-brand d-flex align-items-center" href="{{asset('user/home')}}">
    <i class="fas fa-crown me-2" style="color: #d4aa3c; font-size: 1.8rem;"></i>
    <span style="font-weight: 700; font-size: 1.8rem; color: #000;">SamShop</span>
  </a>
  <div class="d-flex align-items-center gap-4">
    <a href="{{asset('user/home')}}" class="nav-link d-flex align-items-center">
      <i class="fas fa-home me-2" style="color: #d4aa3c;"></i>
      <span>Trang Chủ</span>
    </a>

    <a href="{{ route('frontend.invoice') }}" class="nav-link d-flex align-items-center">
      <i class="fa fa-file-invoice me-2" style="color: #d4aa3c; "></i>
      <span> Hóa Đơn</span>
    </a>

    <a href="{{ route('frontend.profile') }}" class="nav-link d-flex align-items-center">
      <i class="fa fa-user me-2" style="color: #d4aa3c;"></i>
      <span>Thông tin cá nhân</span>
    </a>
    <a href="{{ asset('user/logout')}}" class="nav-link d-flex align-items-center">
      <i class="fa fa-user me-2" style="color: #d4aa3c;"></i>
      <span>Logout</span>
    </a>
    <a href="{{ route('frontend.cart') }}" class="nav-link d-flex align-items-center position-relative">
      <i class="fas fa-shopping-cart" style="color: #d4aa3c; font-size: 1.4rem;"></i>

      <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.75rem;">
        {{ session('cart') ? count(session('cart')) : 0 }}
      </span>
    </a>
  </div>
</nav>
  </header>

    <!-- BODY -->
    <section id="body">
        <div class="container">
            <div class="row">
                <div id="main" class="col-md-12">
                    <h1 class="mt-4 mb-4">Hóa Đơn Của Bạn</h1>
                    <table class="table table-bordered">
                        <tr>
                            <th>Mã đơn hàng</th>
                            <td>{{ $order->order_id }}</td>
                        </tr>
                        <tr>
                            <th>Tên khách hàng</th>
                            <td>{{ $order->name }}</td>
                        </tr>
                        <tr>
                            <th>Email liên hệ</th>
                            <td>{{ $order->email }}</td>
                        </tr>
                        <tr>
                            <th>Số điện thoại</th>
                            <td>{{ $order->phone }}</td>
                        </tr>
                        <tr>
                            <th>Order Date</th>
                            <td>{{ $order->created_at }}</td>
                        </tr>
                        <tr>
                            <th>Địa chỉ nhận hàng</th>
                            <td>{{ $order->shipping_address }}</td>
                        </tr>
                    </table>

                    <!-- Chi tiết sản phẩm -->
                    <h3 class="mt-4 mb-3">Chi tiết đơn hàng:</h3>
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
                                    <td>{{ number_format($detail->quantity * $detail->unit_price, 0, ',', '.') }} VND</td>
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

    <!-- FOOTER -->
    <footer>
    <p>&copy; 2025 SamShop. All Rights Reserved.</p>
	<p><i class="fas fa-phone"></i> Phone: 0347014859</p>
    <div class="mt-2">
      <a href="https://www.facebook.com/SangOtiss"><i class="fab fa-facebook fa-lg"></i></a>
    </div>
  </footer>
</body>
</html>
