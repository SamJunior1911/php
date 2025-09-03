<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>{{ $product->name }} - SamShop</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet"/>
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  
  <!-- AOS CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet"/>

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
    .product-detail {
      margin-top: 60px;
    }
    .product-images img {
      width: 100%;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .product-info h1 {
      font-size: 2.5rem;
      font-weight: 700;
    }
    .price {
      font-size: 1.8rem;
      color:red;
      font-weight: 600;
      margin: 1rem 0;
    }
    .product-description {
      font-size: 1rem;
      color: #555;
      margin-bottom: 2rem;
    }
    .btn-lux.add {
      background: linear-gradient(135deg, #d4aa3c, #b28e33);
      color: #fff;
      padding: 0.75rem 1.8rem;
      font-weight: 600;
      border-radius: 50px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      transition: all 0.4s ease;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .btn-lux.add:hover {
      background: linear-gradient(135deg, #b28e33, #d4aa3c);
      box-shadow: 0 15px 40px rgba(212, 170, 60, 0.5);
      transform: translateY(-3px);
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
  background: linear-gradient(135deg, #ff4e00, #ec9f05); /* Cam nổi bật */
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


.btn-lux.order-now i {
  font-size: 1.2rem;
}
/* Container tổng */
.product-detail {
  background-color: #fefefe;
}

/* Hình ảnh */
.product-images .main-image img {
  width: 100%;
  border-radius: 12px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-images .main-image img:hover {
  transform: scale(1.05);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
}

.product-warranty {
  background-color: #fff9f0;
  border: 1px solid #ffe0b2;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.product-warranty h3 {
  font-size: 18px;
  color: #ff6f00;
  margin-bottom: 10px;
}

.product-warranty ul {
  padding-left: 20px;
  list-style: none;
}

.product-warranty ul li {
  margin-bottom: 8px;
  font-size: 14px;
  color: #555;
}

/* Tên & giá sản phẩm */
.product-name {
  font-size: 32px;
  font-weight: 700;
  color: #333;
  margin-bottom: 15px;
}

.product-price {
  font-size: 28px;
  color:red;
  font-weight: 600;
  margin-bottom: 20px;
}

.product-price span {
  font-size: 18px;
  color: #999;
  margin-left: 4px;
}

/* Tình trạng */
.in-stock {
  color: #28a745;
  font-weight: 600;
}

.out-stock {
  color: #dc3545;
  font-weight: 600;
}

/* Nút hành động */
.buy-actions {
  display: flex;
  gap: 15px;
}

.btn-buy, .btn-cart {
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  font-size: 16px;
  transition: all 0.3s ease;
  cursor: pointer;
}

.btn-buy {
  background-color: #ff6600;
  color: white;
  border: none;
}

.btn-buy:hover {
  background-color: #e65c00;
  transform: translateY(-2px);
}

.btn-cart {
  background-color: #f1f1f1;
  color: #333;
  border: 1px solid #ccc;
}

.btn-cart:hover {
  background-color: #e0e0e0;
  transform: translateY(-2px);
}
.product-warranty {
  background-color: #fff9f0;
  border: 2px solid white;
  border-radius: 12px;
  color:#000;
  padding: 20px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
  width: 100%; /* full width của cột */
}

.product-warranty h3 {
  font-size: 18px;
  color:black;
  margin-bottom: 10px;
}

.product-warranty ul {
  padding-left: 0;
  list-style: none;
}

.product-warranty ul li {
  margin-bottom: 8px;
  font-size: 20px;
  color: #000;
}
.specs-container {
  background-color:white;
  border: 2px solid white;
  border-radius: 12px;
  padding: 25px 30px;
  margin-top: 20px;
  width: 100%;
  max-width: 800px;  /* Kéo dài container ra hơn */
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
}

.specs-container p.spec {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  margin-bottom: 18px;
  font-size: 1.2rem; /* To hơn xíu */
  color: #333;
  font-weight: 600;  /* Đậm hơn */
  transition: all 0.3s ease;
  width: 100%;
}

.specs-container p.spec:last-child {
  margin-bottom: 0;
}

.specs-container p.spec:hover {
  background-color: #fff3e0;
  border-radius: 8px;
  padding: 10px 15px;
  transform: translateX(5px);
}

.specs-container i.icon {
  font-size: 1.6rem; /* Icon to hơn */
  color:black;
  margin-right: 14px;
  width: 35px;
  text-align: center;
}

.specs-container .label {
  font-weight: 700; /* Rất đậm cho tiêu đề */
  color: #222;
  margin-right: 12px;
  min-width: 150px;  /* Kéo dài vùng label */
  text-transform: uppercase;  /* In hoa label nếu muốn */
}

.specs-container .value {
  color: #444;
  font-weight: 600; /* Đậm cho thông số */
  flex-grow: 1;
  text-align: left;
}




  </style>
</head>

<body>
  <!-- Header -->
  <header>
    <nav class="container d-flex justify-content-between align-items-center py-3">
      <!-- Logo -->
      <a class="navbar-brand" href="{{ asset('user/home') }}">
        <i class="fas fa-crown me-2" style="color: #d4aa3c; font-size: 1.8rem;"></i>
        <span>SamShop</span>
      </a>

      <!-- Menu Items -->
      <div class="d-flex align-items-center gap-4">
        <a href="{{ asset('user/home') }}" class="nav-link d-flex align-items-center">
          <i class="fas fa-home me-2" style="color: #d4aa3c;"></i>
          <span>Trang Chủ</span>
        </a>
        <a href="{{ route('frontend.invoice') }}" class="nav-link d-flex align-items-center">
          <i class="fa fa-file-invoice me-2" style="color: #d4aa3c;"></i>
          <span>Hóa Đơn</span>
        </a>
        <a href="{{ route('frontend.profile') }}" class="nav-link d-flex align-items-center">
          <i class="fa fa-user me-2" style="color: #d4aa3c;"></i>
          <span>Thông tin cá nhân</span>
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
  <section class="product-detail container py-5">
  <div class="row gx-5">
    <!-- ẢNH SẢN PHẨM -->
    <div class="col-md-6" data-aos="fade-right">
      <div class="product-images">
        @foreach ($product->images as $image)
          <div class="main-image">
            <img src="{{ asset($image->image_path) }}" alt="{{ $product->name }}">
          </div>
          <div class="product-warranty mt-4">
          <h3>🔒 Thông tin bảo hành</h3>
          <ul>
            <li>✅ Bảo hành 12 tháng tại cửa hàng</li>
            <li>🎁 Gói bảo hành VIP: Đổi mới trong 15 ngày</li>
          </ul>
        </div>
          @break
        @endforeach


      </div>
    </div>

    <!-- THÔNG TIN SẢN PHẨM -->
    <div class="col-md-6 d-flex flex-column justify-content-center" data-aos="fade-left">
      <div class="product-info">
        <h1 class="product-name">{{ $product->name }}</h1>

        <div class="product-price">
          {{ number_format($product->price, 0, ',', '.') }} VND<span></span>
        </div>

        <div class="product-description">
          <p><strong>Tình trạng:</strong>
            @if ($product->status == 1)
              <span class="in-stock">Còn hàng</span>
            @else
              <span class="out-stock">Hết hàng</span>
            @endif
          </p>

          <!-- THÔNG SỐ SẢN PHẨM -->
          <div class="specs-container">
            <p class="spec cpu">
              <i class="fas fa-microchip icon"></i>
              <span class="label">CPU:</span>
              <span class="value">{{ $product->cpu }}</span>
            </p>
            <p class="spec ram">
              <i class="fas fa-memory icon"></i>
              <span class="label">RAM:</span>
              <span class="value">{{ $product->ram }}</span>
            </p>
            <p class="spec storage">
              <i class="fas fa-hdd icon"></i>
              <span class="label">Ổ cứng:</span>
              <span class="value">{{ $product->ocung }}</span>
            </p>
            <p class="spec gpu">
              <i class="fas fa-video icon"></i>
              <span class="label">Card đồ họa:</span>
              <span class="value">{{ $product->card }}</span>
            </p>
            <p class="spec display">
              <i class="fas fa-desktop icon"></i>
              <span class="label">Màn hình:</span>
              <span class="value">{{ $product->manhinh }}</span>
            </p>
          </div>
        </div>

        <div class="buy-actions mt-4">
        <a href="javascript:void(0)" class="btn-lux add add-to-cart" data-product-id="{{ $product->id }}">
              <i class="fas fa-cart-plus me-2"></i> Thêm vào giỏ hàng
            </a>
			<a href="{{ route('buynow', $product->id) }}" class="btn-lux order-now">
  <i class="fas fa-bolt me-2"></i> Đặt hàng ngay
</a>
        </div>
            
      </div>
    </div>
  </div>
</section>
          </div>
        </div>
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

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    AOS.init({
      duration: 1000,
      once: true
    });

    $(document).ready(function() {
      $('.add-to-cart').click(function() {
        var productId = $(this).data('product-id');

        $.ajax({
          url: "{{ route('cart.add', ':productId') }}".replace(':productId', productId),
          type: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
          },
          success: function(response) {
            Swal.fire({
              icon: 'success',
              title: 'Đã thêm vào giỏ hàng!',
              text: response.message,
              timer: 2000
            }).then(() => {
              location.reload();
            });
          },
          error: function() {
            Swal.fire({
              icon: 'error',
              title: 'Lỗi!',
              text: 'Vui lòng thử lại.',
            });
          }
        });
      });
    });
  </script>
</body>
</html>
