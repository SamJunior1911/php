<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>SamShop - Danh sách Hóa Đơn</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }

        header {
            background: #fff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand span {
            color: #FF7A00;
        }

        nav a.nav-link {
            color: #333;
            font-weight: 500;
            transition: 0.3s;
        }

        nav a.nav-link:hover {
            color: #FF7A00;
        }

        .badge {
            border-radius: 20px;
            font-weight: 600;
            padding: 0.4rem 0.75rem;
        }

        .badge-warning {
            background-color: #ffc107;
            color: #000;
        }

        .badge-info {
            background-color: #17a2b8;
        }

        .badge-primary {
            background-color: #007bff;
        }

        .badge-success {
            background-color: #28a745;
        }

        .badge-danger {
            background-color: #dc3545;
        }

        .table {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        th {
            background-color: #FF7A00;
            color: #fff;
            text-align: center;
        }

        td {
            vertical-align: middle !important;
            text-align: center;
        }

        .action-btn {
            min-width: 120px;
            transition: all 0.3s ease;
            font-weight: 500;
            border-radius: 30px;
        }

        .btn-info {
            background: #17a2b8;
            border: none;
        }

        .btn-info:hover {
            background: #138496;
        }

        .btn-danger {
            background: #dc3545;
            border: none;
        }

        .btn-danger:hover {
            background: #bd2130;
        }

        .btn-dark {
            background: #343a40;
            border: none;
        }

        footer {
            background: #222;
            color: #aaa;
            padding: 2rem 0;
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

        .btn-lux.order-now {
            background: linear-gradient(135deg, #FF7A00, #d4aa3c);
            color: #fff;
            padding: 0.75rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s ease;
            box-shadow: 0 10px 25px rgba(255, 78, 0, 0.3);
        }

        .btn-lux.order-now:hover {
            background: linear-gradient(135deg, #d4aa3c, #FF7A00);
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 78, 0, 0.5);
        }
        .btn-info.action-btn {
    color: #fff !important;
}

    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
  <nav class="container d-flex justify-content-between align-items-center py-3">
  <!-- Logo -->
  <a class="navbar-brand d-flex align-items-center" href="{{asset('user/home')}}">
    <i class="fas fa-crown me-2" style="color: #d4aa3c; font-size: 1.8rem;"></i>
    <span style="font-weight: 700; font-size: 1.8rem; color: #000;">SamShop</span>
  </a>

  <!-- Menu Items -->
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

    <!-- Cart Icon with Count -->
    <a href="{{ route('frontend.cart') }}" class="nav-link d-flex align-items-center position-relative">
      <i class="fas fa-shopping-cart" style="color: #d4aa3c; font-size: 1.4rem;"></i>
      <!-- Badge -->
      <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.75rem;">
        {{ session('cart') ? count(session('cart')) : 0 }}
      </span>
    </a>
  </div>
</nav>

  </header>
    <section id="body">
        <div class="container my-5">
            <h1 class="text-center mb-4" >Đơn hàng của bạn</h1>
</br>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Ngày đặt hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Chi tiết / Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                    @php $cancelStatus = $order->cancelStatus(); @endphp
                    <tr>
                        <td>{{ $order->order_id }}</td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ number_format($order->total_amount, 0, ',', '.') }} VND</td>
                        <td>
                            @switch($order->order_status)
                            @case('pending')
                            <span class="badge badge-warning">Đang chờ xử lý</span>
                            @break
                            @case('Processing')
                            <span class="badge badge-info">Đang xử lý</span>
                            @break
                            @case('Shipping')
                            <span class="badge badge-primary">Đang giao hàng</span>
                            @break
                            @case('Completed')
                            <span class="badge badge-success">Đã hoàn thành</span>
                            @break
                            @case('Cancelled')
                            <span class="badge badge-danger">Đã hủy</span>
                            @break
                            @default
                            <span class="badge badge-light">{{ $order->order_status }}</span>
                            @endswitch
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('frontend.invoice.details', $order->order_id) }}" class="btn btn-info btn-sm action-btn">
                                    <i class="fas fa-eye"></i> Xem chi tiết
                                </a>
                                @if ($cancelStatus === 'can_cancel')
                                <form action="{{ route('orders.cancel', $order->order_id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn hủy đơn hàng này không?');">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm action-btn">Hủy Đơn</button>
                                </form>
                                @elseif ($cancelStatus === 'cancelled_by_user')
                                <button class="btn btn-danger btn-sm action-btn" disabled>Đã hủy</button>
                                @elseif ($cancelStatus === 'cannot_cancel_anymore')
                                <button class="btn btn-dark btn-sm action-btn" disabled>Không thể hủy</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-center mt-3">
                {{ $orders->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </section>
    <footer>
    <p>&copy; 2025 SamShop. All Rights Reserved.</p>
	<p><i class="fas fa-phone"></i> Phone: 0347014859</p>
    <div class="mt-2">
      <a href="https://www.facebook.com/SangOtiss"><i class="fab fa-facebook fa-lg"></i></a>
    </div>
  </footer>
</body>

</html>
