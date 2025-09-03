<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý sản phẩm | Admin</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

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
            top: 0;
            left: 0;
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

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .navbar .user-info {
            font-weight: 500;
            color: #495057;
        }

        .product-image {
            width: 80px;
            border-radius: 6px;
        }

        .search-form {
            max-width: 400px;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">Sang Admin</div>
        <a class="nav-link" href="{{ asset('admin/home') }}"><i class="fas fa-home"></i> Trang chủ</a>
        <a class="nav-link active" href="{{ asset('admin/product') }}"><i class="fas fa-box"></i> Sản phẩm</a>
        <a class="nav-link" href="{{ asset('admin/category') }}"><i class="fas fa-list"></i> Danh mục</a>
        <a class="nav-link" href="{{ route('admin.orders.index') }}"><i class="fas fa-file-invoice"></i> Hóa đơn</a>
        <a class="nav-link" href="{{ asset('admin/user') }}"><i class="fas fa-users"></i> Người dùng</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg mb-4">
            <div class="container-fluid justify-content-end">
                <span class="user-info me-3"><i class="fas fa-user-circle"></i> {{ Auth::user()->email }}</span>
                <a href="{{ asset('logout') }}" class="btn btn-warning btn-sm">Logout</a>
            </div>
        </nav>

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Quản lý sản phẩm</h2>
            <a href="{{ asset('admin/product/addadd') }}" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Thêm sản phẩm</a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Search Form -->
        <form action="{{ route('admin.product.index') }}" method="GET" class="search-form mb-4 d-flex">
            <input type="text" name="keyword" class="form-control me-2" placeholder="Tìm sản phẩm..." value="{{ request('keyword') }}">
            <button type="submit" class="btn btn-outline-primary"><i class="fas fa-search"></i></button>
        </form>

        <!-- Product Table -->
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên Sản phẩm</th>
                            <th>Giá sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Danh mục</th>
                            <th>Ảnh sản phẩm</th>
                            <th>Tùy chọn</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($product as $pr)
                        <tr>
                            <td>{{ $pr->id }}</td>
                            <td>{{ $pr->name }}</td>
                            <td>{{ number_format($pr->price, 0, ',', '.') }} VND</td>
                            <td>{{ $pr->quantity }}</td>
                            <td>{{ $pr->category->cate_name }}</td>
                            <td>
                                @foreach ($pr->images as $image)
                                    <img src="{{ asset($image->image_path) }}" alt="Product Image" class="product-image me-1 mb-1">
                                @endforeach
                            </td>
                            <td>
                                <div class="btn-action">
                                    <a href="{{ asset('admin/product/edit/'.$pr->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                    <a href="{{ asset('admin/product/delete/'.$pr->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');"><i class="fas fa-trash-alt"></i></a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $product->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</body>

</html>
