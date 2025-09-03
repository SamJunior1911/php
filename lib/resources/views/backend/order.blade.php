<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đơn hàng | Admin</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f7fa;
        }

        /* Sidebar */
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

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        table th {
            background-color: #0d6efd;
            color: #fff;
        }

        .btn-action {
            display: flex;
            gap: 8px;
        }

        .order-status-select {
            border-radius: 8px;
            padding: 5px 10px;
            color: #fff;
            font-weight: 500;
            border: none;
        }

        .status-pending {
            background-color: #ffc107;
            color: #212529 !important;
        }

        .status-processing {
            background-color: #17a2b8;
        }

        .status-completed {
            background-color: #28a745;
        }

        .status-cancelled {
            background-color: #dc3545;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .navbar .user-info {
            font-weight: 500;
            color: #495057;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">Sang Admin</div>
        <a class="nav-link" href="{{ asset('admin/home') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <a class="nav-link" href="{{ asset('admin/product') }}"><i class="fas fa-box"></i> Sản phẩm</a>
        <a class="nav-link" href="{{ asset('admin/category') }}"><i class="fas fa-list"></i> Danh mục</a>
        <a class="nav-link active" href="{{ route('admin.orders.index') }}"><i class="fas fa-file-invoice"></i> Hóa đơn</a>
        <a class="nav-link" href="{{ asset('admin/user') }}"><i class="fas fa-users"></i> Người dùng</a>
    </div>

    <!-- Main content -->
    <div class="main-content">

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg mb-4">
            <div class="container-fluid justify-content-end">
                <span class="user-info me-3"><i class="fas fa-user-circle"></i> {{ Auth::user()->email }}</span>
                <a href="{{ asset('logout') }}" class="btn btn-warning btn-sm">Logout</a>
            </div>
        </nav>

        <!-- Page Header -->
        <h2 class="mb-4 fw-bold">Quản lý đơn hàng</h2>

        <!-- Success Message -->
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Order Table -->
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Ngày tạo</th>
                            <th>Tổng tiền</th>
                            <th>Thanh toán</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                        <tr>
                            <td>#{{ $order->order_id }}</td>
                            <td>{{ $order->created_at }}</td>
                            <td>{{ number_format($order->total_amount, 0, ',', '.') }} VND</td>
                            <td>
                                <select class="form-select form-select-sm auto-save-payment" data-order-id="{{ $order->order_id }}" data-field="payment_status">
                                    <option value="Paid" {{ $order->payment_status == 'Paid' ? 'selected' : '' }}>Đã thanh toán</option>
                                    <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Chưa thanh toán</option>
                                </select>
                            </td>
                            <td>
                                <select class="order-status-select auto-save-status" data-order-id="{{ $order->order_id }}" data-field="order_status">
                                    <option value="Pending" {{ $order->order_status == 'Pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                    <option value="Processing" {{ $order->order_status == 'Processing' ? 'selected' : '' }}>Đang xử lý</option>
                                    <option value="Completed" {{ $order->order_status == 'Completed' ? 'selected' : '' }}>Hoàn thành</option>
                                    <option value="Cancelled" {{ $order->order_status == 'Cancelled' ? 'selected' : '' }}>Đã hủy</option>
                                </select>
                            </td>
                            <td>
                                <div class="btn-action">
                                    <a href="{{ route('admin.orders.show', $order->order_id) }}" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a>
                                    <form action="{{ route('admin.orders.destroy', $order->order_id) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn xóa đơn hàng này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Script cập nhật màu trạng thái và ajax -->
    <script>
        function updateStatusColor(select) {
            const value = select.value;

            select.classList.remove('status-pending', 'status-processing', 'status-completed', 'status-cancelled');

            switch (value) {
                case 'Pending':
                    select.classList.add('status-pending');
                    break;
                case 'Processing':
                    select.classList.add('status-processing');
                    break;
                case 'Completed':
                    select.classList.add('status-completed');
                    break;
                case 'Cancelled':
                    select.classList.add('status-cancelled');
                    break;
            }
        }
        $(document).ready(function () {
    $('.order-status-select').each(function () {
        updateStatusColor(this);
    });

    // Khi thay đổi trạng thái
    $('.order-status-select').on('change', function () {
        const element = $(this);

        // Cập nhật màu ngay khi chọn
        updateStatusColor(this);

        // Gửi ajax cập nhật
        updateOrder(element);
    });

    $('.auto-save-payment').on('change', function () {
        updateOrder($(this));
    });

    function updateOrder(element) {
        let orderId = element.data('order-id');
        let field = element.data('field');
        let value = element.val();

        $.ajax({
            url: `{{ route('admin.orders.update', '') }}/${orderId}`,
            type: 'PUT',
            data: {
                _token: '{{ csrf_token() }}',
                [field]: value
            },
            success: function () {
                // Gọi lại màu trạng thái sau khi cập nhật thành công
                if (field === 'order_status') {
                    updateStatusColor(element[0]);
                }
                alert('Cập nhật thành công!');
            },
            error: function () {
                alert('Đã có lỗi xảy ra, vui lòng thử lại.');
            }
        });
    }

    // Cập nhật màu dựa trên trạng thái
    function updateStatusColor(select) {
        const value = select.value;

        // Xóa các class cũ trước
        select.classList.remove('status-pending', 'status-processing', 'status-completed', 'status-cancelled');

        // Thêm class mới dựa vào giá trị
        switch (value) {
            case 'Pending':
                select.classList.add('status-pending');
                break;
            case 'Processing':
                select.classList.add('status-processing');
                break;
            case 'Completed':
                select.classList.add('status-completed');
                break;
            case 'Cancelled':
                select.classList.add('status-cancelled');
                break;
        }
    }
});

    </script>
                <div class="d-flex justify-content-center mt-3">
                    {{ $orders->links('pagination::bootstrap-4') }}
                </div>
</body>

</html>
