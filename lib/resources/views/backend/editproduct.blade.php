<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm | Admin</title>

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
            background-color: #fff;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .navbar .user-info {
            font-weight: 500;
            color: #495057;
        }

        .form-label {
            font-weight: 500;
        }

        .form-control {
            border-radius: 8px;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        #current-image {
            width: 120px;
            border-radius: 8px;
            margin-top: 10px;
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Sửa sản phẩm</h2>
            <a href="{{ route('admin.product.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
        </div>

        <!-- Form Edit Product -->
        <div class="card p-4">
            @include('errors.note')
            <form action="{{ route('product.update', ['id' => $pro->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('POST')

                <div class="mb-3">
                    <label for="name" class="form-label">Tên sản phẩm:</label>
                    <input type="text" name="name" class="form-control" id="name" value="{{ old('name', $pro->name) }}">
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Giá sản phẩm:</label>
                    <input type="text" name="price" class="form-control" id="price" value="{{ old('price', $pro->price) }}">
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">Số lượng:</label>
                    <input type="number" name="quantity" class="form-control" id="quantity" min="1" value="{{ old('quantity', $pro->quantity) }}">
                </div>

                <div class="mb-3">
                    <label for="cpu" class="form-label">CPU:</label>
                    <input type="text" name="cpu" class="form-control" id="cpu" value="{{ old('cpu', $pro->cpu) }}">
                </div>

                <div class="mb-3">
                    <label for="ram" class="form-label">RAM:</label>
                    <input type="text" name="ram" class="form-control" id="ram" value="{{ old('ram', $pro->ram) }}">
                </div>

                <div class="mb-3">
                    <label for="ocung" class="form-label">Ổ cứng:</label>
                    <input type="text" name="ocung" class="form-control" id="ocung" value="{{ old('ocung', $pro->ocung) }}">
                </div>

                <div class="mb-3">
                    <label for="card" class="form-label">Card đồ họa:</label>
                    <input type="text" name="card" class="form-control" id="card" value="{{ old('card', $pro->card) }}">
                </div>

                <div class="mb-3">
                    <label for="manhinh" class="form-label">Màn hình:</label>
                    <input type="text" name="manhinh" class="form-control" id="manhinh" value="{{ old('manhinh', $pro->manhinh) }}">
                </div>

                <div class="mb-3">
                    <label for="img" class="form-label">Ảnh sản phẩm:</label>
                    <input type="file" name="img" class="form-control" id="img">
                    @if($pro->images->count() > 0)
                        <img id="current-image" src="{{ asset($pro->images->first()->image_path) }}" alt="Product Image">
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Cập nhật</button>
                    <a href="{{ asset('admin/product') }}" class="btn btn-danger"><i class="fas fa-times"></i> Hủy bỏ</a>
                </div>
            </form>
        </div>

    </div>

    <!-- Bootstrap JS + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        document.querySelector('input[name="img"]').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const imgPreview = document.getElementById('current-image');
                    if (imgPreview) {
                        imgPreview.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    </script>

</body>

</html>
