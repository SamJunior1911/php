<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sang Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f7fa;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #dee2e6;
            position: fixed;
        }

        .sidebar .logo {
            font-size: 20px;
            font-weight: 700;
            padding: 20px;
            color: #0d6efd;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
        }

        .sidebar .nav-link {
            color: #495057;
            font-weight: 500;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover {
            background-color: #f1f3f5;
            color: #0d6efd;
        }

        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #fff;
            border-radius: 0 50px 50px 0;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-left: 250px;
            padding: 15px 30px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar .user-info {
            font-weight: 500;
            color: #495057;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .card:hover {
            transform: translateY(-2px);
            transition: all 0.3s;
        }

        .card-stats .icon {
            font-size: 24px;
            color: #fff;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 15px;
        }

        .bg-primary { background-color: #17a2b8 !important; }
        .bg-success { background-color: #198754 !important; }
        .bg-warning { background-color: #ffc107 !important; color: #212529 !important; }
        .bg-danger { background-color: #dc3545 !important; }

        table th {
            background-color: #0d6efd;
            color: #fff;
        }

        footer {
            margin-left: 250px;
            padding: 20px;
            background-color: #ffffff;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
            border-top: 1px solid #dee2e6;
        }
    </style>
</head>

<body>

    <div class="sidebar d-flex flex-column">
        <div class="logo">Sang Admin</div>
        <a class="nav-link active" href="{{ asset('admin/home') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a class="nav-link" href="{{ asset('admin/product') }}"><i class="fas fa-box"></i> Sản phẩm</a>
        <a class="nav-link" href="{{ asset('admin/category') }}"><i class="fas fa-list"></i> Danh mục</a>
        <a class="nav-link" href="{{ asset('admin/user') }}"><i class="fas fa-users"></i> Người dùng</a>
        <a class="nav-link" href="{{ route('admin.orders.index') }}"><i class="fas fa-file-invoice"></i> Đơn hàng</a>
    </div>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid justify-content-end">
            <span class="user-info me-3"><i class="fas fa-user-circle"></i> {{ Auth::user()->email ?? 'admin@sangshop.vn' }}</span>
            <a href="{{ asset('logout') }}" class="btn btn-warning btn-sm">Đăng xuất</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Dashboard</h2>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
        <div class="col-md-3">
    <div class="card card-stats p-3">
        <div class="d-flex align-items-center">
            <div class="icon bg-primary"><i class="fas fa-box"></i></div>
            <div>
                <h6 class="text-muted mb-1">Sản phẩm</h6>
                <h4 class="mb-0">{{ $totalProducts }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="col-md-3">
    <div class="card card-stats p-3">
        <div class="d-flex align-items-center">
            <div class="icon bg-success"><i class="fas fa-shopping-cart"></i></div>
            <div>
                <h6 class="text-muted mb-1">Đơn hàng</h6>
                <h4 class="mb-0">{{ $totalOrders }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="col-md-3">
    <div class="card card-stats p-3">
        <div class="d-flex align-items-center">
            <div class="icon bg-warning"><i class="fas fa-users"></i></div>
            <div>
                <h6 class="text-muted mb-1">Khách hàng</h6>
                <h4 class="mb-0">{{ $totalUsers }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="col-md-3">
    <div class="card card-stats p-3">
        <div class="d-flex align-items-center">
            <div class="icon bg-danger"><i class="fas fa-dollar-sign"></i></div>
            <div>
                <h6 class="text-muted mb-1">Doanh thu</h6>
                <h4 class="mb-0">{{ number_format($totalRevenue, 0, ',', '.') }} VNĐ</h4>
            </div>
        </div>
    </div>
</div>


        <!-- Chart -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="fw-bold mb-0">Biểu đồ doanh thu</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>

        <!-- Latest Orders Table -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="fw-bold mb-0">Đơn hàng mới nhất</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Khách hàng</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($latestOrders as $order)
<tr>
    <td>
        @if($order->order_id)
            #{{ $order->order_id }}
        @else
            #
        @endif
    </td>

    <td>
        {{ $order->name ?? 'Không rõ' }}
    </td>

    <td>{{ $order->created_at ? \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') : 'Không rõ' }}</td>

    <td>{{ number_format($order->total_amount ?? 0, 0, ',', '.') }} VNĐ</td>

    <td>
    @switch($order->order_status)
         @case('pending')
            <span class="badge bg-warning ">Đang chờ xử lý</span>
            @break
         @case('Processing')
            <span class="badge bg-primary">Đang xử lý</span>
            @break
         @case('Completed')
            <span class="badge bg-success">Đã hoàn thành</span>
             @break
        @case('Cancelled')
             <span class="badge bg-danger">Đã hủy</span>
              @break
         @default
               <span class="badge badge-light">{{ $order->order_status }}</span>
              @endswitch
    </td>

    <td>
@endforeach

            </tbody>
        </table>
    </div>
</div>
                        <!-- Thêm đơn hàng khác nếu cần -->
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <footer>
        © 2025 Sang Shop. All rights reserved.
    </footer>
    @php
    $labels = [];
    $data = [];

    for ($i = 1; $i <= 12; $i++) {
        $labels[] = 'Tháng ' . $i;

        $revenue = $monthlyRevenue->firstWhere('month', $i);
        $data[] = $revenue ? $revenue->revenue : 0;
    }
@endphp

<canvas id="revenueChart"></canvas>
    <!-- Bootstrap JS + Chart -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Chart.js Example -->
    <script>
 const ctx = document.getElementById('revenueChart').getContext('2d');

const revenueChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [{
            label: 'Doanh thu (VNĐ)',
            data: {!! json_encode($data) !!},
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13, 110, 253, 0.1)',
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</body>

</html>
