<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý danh mục | Admin</title>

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
        <a class="nav-link active" href="{{ asset('admin/category') }}"><i class="fas fa-list"></i> Danh mục</a>
        <a class="nav-link" href="{{ route('admin.orders.index') }}"><i class="fas fa-file-invoice"></i> Hóa đơn</a>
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
        <h2 class="mb-4 fw-bold">Quản lý danh mục</h2>

        <!-- Success Message -->
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <!-- Form thêm danh mục -->
            <div class="col-lg-4 mb-4">
                <div class="card p-4">
                    <h5 class="mb-3">Thêm danh mục</h5>
                    @include('errors.note')
                    <form action="{{ route('category.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Tên danh mục</label>
                            <input type="text" name="name" class="form-control" placeholder="Nhập tên danh mục">
                        </div>
                        <button type="submit" class="btn btn-primary">Thêm mới</button>
                    </form>
                </div>
            </div>

            <!-- Danh sách danh mục -->
            <div class="col-lg-8">
                <div class="card p-4">
                    <h5 class="mb-3">Danh sách danh mục</h5>
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tên danh mục</th>
                                    <th class="text-center">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cateList as $cate)
                                <tr>
                                    <td>{{ $cate->cate_id }}</td>
                                    <td>{{ $cate->cate_name }}</td>
                                    <td class="text-center">
                                        <div class="btn-action justify-content-center">
                                            <a href="{{ asset('admin/category/edit/'.$cate->cate_id) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ asset('admin/category/delete/'.$cate->cate_id) }}"  onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này?')">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(count($cateList) === 0)
                        <p class="text-center text-muted">Không có danh mục nào!</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
