<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Đặt Hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #007bff;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .card-title {
            color: #000000;
            font-weight: bold;
        }
        .card-text {
            color: #6c757d;
        }
        .price {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Đặt Hàng</h2>
        @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

        <button class="btn btn-primary mb-3" onclick="history.back()">⬅ Quay Lại</button>
        <div class="row">
            <div class="col-md-8">
                <form action="{{route('buy.checkout')}}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="mb-3">
                        <label for="name" class="form-label">Họ và Tên</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Nhập họ và tên" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Nhập email" required>
                    </div>
                    <div class="mb-3">
    <label for="phone" class="form-label">Số Điện Thoại</label>
    <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" placeholder="Nhập số điện thoại" required>
    @error('phone')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>
                    <div class="mb-3">
                        <label for="diachi" class="form-label">Địa Chỉ Nhận Hàng</label>
                        <input type="text" class="form-control" id="shipping" name="shipping" placeholder="Nhập địa chỉ nhận hànghàng" required>
                    </div>
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Số Lượng</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="total-price" class="form-label">Tổng Giá</label>
                        <input type="text" class="form-control" id="total-price" readonly>
                        <input type="hidden" name="total_price" id="hidden-total-price">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Đặt Hàng</button>
                </form>
            </div>
            <div class="col-md-4">
                <h4 class="text-primary">Sản Phẩm</h4>
                <div class="card">
                    @foreach($product->images as $image)
                        <img width="300px" src="{{ asset($image->image_path) }}" alt="Hình ảnh sản phẩm" class="img-fluid">
                    @endforeach
                    <div class="card-body">
                        <h5 class="card-title">{{$product->name}}</h5>
                        <p class="card-text">{{$product->description}}</p>
                        <p class="card-text price" id="base-price" data-price="{{ $product->price }}">
                            {{ number_format($product->price) }} VND
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("phone").addEventListener("input", function() {
    let phoneInput = this.value;
    let phonePattern = /^0\d{9}$/;
    
    if (!phonePattern.test(phoneInput)) {
        this.classList.add("is-invalid");
    } else {
        this.classList.remove("is-invalid");
    }
});
    document.addEventListener("DOMContentLoaded", function () {
        let quantityInput = document.getElementById("quantity");
        let priceElement = document.getElementById("total-price");
        let hiddenPriceInput = document.getElementById("hidden-total-price");
        let basePrice = parseFloat(document.getElementById("base-price").getAttribute("data-price"));

        function updateTotalPrice() {
            let quantity = parseInt(quantityInput.value) || 1; 
            let totalPrice = basePrice * quantity;
            priceElement.value = new Intl.NumberFormat('vi-VN').format(totalPrice) + " VND";
            hiddenPriceInput.value = totalPrice; 
        }
        updateTotalPrice();
        quantityInput.addEventListener("input", updateTotalPrice);
        quantityInput.addEventListener("change", updateTotalPrice);
    });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
