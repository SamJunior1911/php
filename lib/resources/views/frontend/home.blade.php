<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sam Shop</title>
<!-- Bootstrap 5.3.2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />


<!-- FontAwesome 6.5.1 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
	<script type="text/javascript" src="js/jquery-3.2.1.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.6/umd/popper.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<!-- AOS CSS -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Bootstrap Bundle (JS + Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


  <style>
    .nav-link {
  color: #333;
  font-weight: 500;
  transition: color 0.3s, transform 0.3s, box-shadow 0.3s;
  text-decoration: none;
  position: relative;
}

.nav-link:hover {
  color: #d4aa3c;
  transform: translateY(-2px);
}

.nav-link::after {
  content: '';
  position: absolute;
  bottom: -5px;
  left: 0;
  width: 0%;
  height: 2px;
  background-color: #d4aa3c;
  transition: width 0.3s;
}

.nav-link:hover::after {
  width: 100%;
}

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

    .navbar-brand i {
      color: #d4aa3c;
      margin-right: 0.5rem;
    }

    .nav-link {
      color: #555;
      margin-right: 1.5rem;
      transition: 0.3s ease;
      font-weight: 500;
    }

    .nav-link:hover {
      color: #d4aa3c;
    }

    .hero {
      height: 80vh;
      background: linear-gradient(135deg, #000, #333);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      position: relative;
    }

    .hero::after {
      content: '';
      background-image: url('https://images.unsplash.com/photo-1600185365526-3f246df79a02?auto=format&fit=crop&w=1950&q=80');
      background-size: cover;
      background-position: center;
      opacity: 0.2;
      position: absolute;
      top: 0; left: 0; width: 100%; height: 100%;
      z-index: 0;
    }

    .hero h1, .hero p {
      position: relative;
      z-index: 1;
    }

    .hero h1 {
      font-size: 4rem;
      font-weight: 700;
      color: #fff;
      margin-bottom: 1rem;
    }

    .hero p {
      font-size: 1.5rem;
      color: #ccc;
    }

    .btn-primary {
      background-color: #d4aa3c;
      border: none;
      border-radius: 50px;
      padding: 0.8rem 2rem;
      font-weight: 600;
      transition: 0.3s;
      display: inline-flex;
      align-items: center;
      text-decoration: none;
      color: #fff;
      position: relative;
      z-index: 1;
    }

    .btn-primary:hover {
      background-color: #b28e33;
      transform: translateY(-2px);
    }
    .product-image {
  height: 250px;
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
}

.product-image img {
  max-height: 100%;
  max-width: 100%;
  object-fit: cover; 
}
.product-image {
  position: relative;
  overflow: hidden;
}
.btn-lux {
  background-color: #ff6600;
  color: #fff;
  padding: 8px 16px;
  border-radius: 8px;
  transition: background-color 0.3s ease, transform 0.3s ease;
}

.btn-lux:hover {
  background-color: #e65500;
  transform: translateY(-2px);
}


.product-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.product-card:hover .product-image img {

   filter: brightness(1.1);
}

.product-card {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  height: 100%;
  padding: 15px;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
}
.product-card:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
}
.product-info h5 {
  min-height: 48px; 
  overflow: hidden;
  text-overflow: ellipsis;
  display: -webkit-box;
  -webkit-line-clamp: 2; 
  -webkit-box-orient: vertical;
}
.col-lg-3, .col-md-4, .col-sm-6 {
  display: flex;
}



.price {
  color: red;
  font-weight: 600;
  font-size: 1.2rem;
  margin-bottom: 2rem;
  min-height: 30px; 
  display: flex;
  align-items: center; 
  justify-content: center; 
}


    .btn-add-cart {
      background-color: #000;
      border: none;
      border-radius: 30px;
      color: #fff;
      padding: 0.6rem 1.5rem;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s ease;
    }
    .nav-link {
  color: #333;
  font-weight: 500;
  transition: color 0.3s, transform 0.3s;
  text-decoration: none;
}

.nav-link:hover {
  color: #d4aa3c;
  transform: translateY(-2px);
}

.nav-link span {
  font-size: 1rem;
}

.badge {
  padding: 0.4em 0.6em;
}


.navbar-brand:hover {
  text-decoration: none;
}

.navbar-brand span {
  transition: color 0.3s;
}

.navbar-brand:hover span {
  color: #d4aa3c;
}

    .btn-add-cart:hover {
      background-color: #333;
      color: #fff;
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
    .btn-lux {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0.75rem 1.8rem;
  font-size: 1rem;
  font-weight: 600;
  border-radius: 50px;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.4s ease;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  backdrop-filter: blur(5px);
  border: none;
  position: relative;
  overflow: hidden;
}

.btn-lux.detail {
  background: rgba(255, 255, 255, 0.15);
  border: 1px solid #d4aa3c;
  color: #d4aa3c;
}

.btn-lux.detail:hover {
  background: linear-gradient(135deg, #d4aa3c, #b28e33);
  color: #fff;
  box-shadow: 0 15px 40px rgba(212, 170, 60, 0.5);
  transform: translateY(-3px);
}

.btn-lux.add {
  background: linear-gradient(135deg, #d4aa3c, #b28e33);
  color: #fff;
}

.btn-lux.add:hover {
  background: linear-gradient(135deg, #b28e33, #d4aa3c);
  transform: translateY(-3px);
}

.btn-lux::before {
  position: absolute;
  top: 0; left: -75%;
  width: 50%;
  height: 100%;
  background: rgba(255, 255, 255, 0.3);
  transform: skewX(-20deg);
  transition: left 0.5s;
}
.product-card {
  background: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
}
.hero h1, .hero p, .btn-primary {
  opacity: 0;
  transform: translateY(20px);
  animation: fadeInUp 1s forwards;
}

.hero p {
  animation-delay: 0.3s;
}

.btn-primary {
  animation-delay: 0.6s;
}

@keyframes fadeInUp {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}


.btn-lux:hover::before {
  left: 125%;
}

.btn-lux i {
  font-size: 1.1rem;
}
.hero {
  position: relative;
  width: 100%;
  height: 100vh;
  background-image: url('img/home/cc.jpg');
  background-size: cover; 
  background-position: center;
  background-repeat: no-repeat;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
}

.hero .overlay {
  position: absolute;
  top: 0; left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.4); /* Lớp phủ giúp chữ rõ hơn */
}

.hero .content {
  position: relative;
  text-align: center;
  z-index: 2;
}

.hero h1 {
  font-size: 48px;
  color: #fff;
}

.hero p {
  font-size: 24px;
  color: #ddd;
}

.hero .btn-primary {
  background-color: #ff6600;
  border: none;
  padding: 12px 24px;
  font-size: 18px;
  border-radius: 8px;
  color: #fff;
  transition: background-color 0.3s ease;
}

.hero .btn-primary:hover {
  background-color: #e65c00;
}
@media (max-width: 1200px) {
  .hero h1 {
    font-size: 3rem;
  }

  .hero p {
    font-size: 1.25rem;
  }

  .btn-primary, .btn-lux {
    padding: 0.6rem 1.5rem;
    font-size: 1rem;
  }

  .product-image {
    height: 200px;
  }
}

@media (max-width: 992px) {
  .hero {
    height: 70vh;
  }

  .hero h1 {
    font-size: 2.5rem;
  }

  .hero p {
    font-size: 1.1rem;
  }

  .btn-primary, .btn-lux {
    padding: 0.6rem 1.2rem;
  }

  .product-image {
    height: 180px;
  }

  .product-card {
    padding: 10px;
  }
}

@media (max-width: 768px) {
  header {
    padding: 0.5rem 0;
  }

  .navbar-brand {
    font-size: 1.5rem;
  }

  .nav-link {
    margin-right: 1rem;
  }

  .hero {
    height: 60vh;
    background-position: center center;
  }

  .hero h1 {
    font-size: 2rem;
  }

  .hero p {
    font-size: 1rem;
  }

  .btn-primary, .btn-lux {
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
  }

  .product-image {
    height: 150px;
  }

  .product-card {
    padding: 10px;
    border-radius: 8px;
  }

  .price {
    font-size: 1rem;
  }
}

@media (max-width: 576px) {
  .hero {
    height: 50vh;
    padding: 1rem;
  }

  .hero h1 {
    font-size: 1.6rem;
  }

  .hero p {
    font-size: 0.9rem;
  }

  .btn-primary, .btn-lux {
    padding: 0.5rem 0.8rem;
    font-size: 0.8rem;
  }

  .product-image {
    height: 130px;
  }

  .product-card {
    padding: 8px;
  }

  .price {
    font-size: 0.9rem;
  }

  footer {
    padding: 1rem 0;
  }
}




  </style>
</head>
<body>

<header>
  <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container py-2">
      
      <!-- Logo -->
      <a class="navbar-brand d-flex align-items-center" href="{{ asset('user/home') }}">
        <i class="fas fa-crown me-2" style="color: #d4aa3c; font-size: 1.8rem;"></i>
        <span style="font-weight: 700; font-size: 1.8rem; color: #000;">SamShop</span>
      </a>

      <!-- Nút toggle hamburger -->
      <button 
        class="navbar-toggler" 
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#navbarNavDropdown" 
        aria-controls="navbarNavDropdown" 
        aria-expanded="false" 
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu điều hướng -->
      <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-4">

          <li class="nav-item">
            <a href="{{ asset('user/home') }}" class="nav-link d-flex align-items-center">
              <i class="fas fa-home me-2" style="color: #d4aa3c;"></i>
              <span>Trang Chủ</span>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('frontend.invoice') }}" class="nav-link d-flex align-items-center">
              <i class="fa fa-file-invoice me-2" style="color: #d4aa3c;"></i>
              <span>Hóa Đơn</span>
            </a>
          </li>

          <li class="nav-item">
            <form id="search-form" action="{{ route('frontend.search') }}" method="GET" class="d-flex align-items-center my-2 my-lg-0">
              <input 
                type="text" 
                name="query" 
                class="form-control me-2" 
                placeholder="Tìm sản phẩm..." 
                style="border-radius: 30px; max-width: 250px;"
              >
              <button type="submit" class="btn btn-primary" style="border-radius: 30px;">
                <i class="fas fa-search"></i>
              </button>
            </form>
          </li>

          <li class="nav-item">
            <a href="{{ route('frontend.profile') }}" class="nav-link d-flex align-items-center">
              <i class="fa fa-user me-2" style="color: #d4aa3c;"></i>
              <span>Thông tin cá nhân</span>
            </a>
          </li>
          <li class="nav-item position-relative">
            <a href="{{ route('frontend.cart') }}" class="nav-link d-flex align-items-center position-relative">
              <i class="fas fa-shopping-cart" style="color: #d4aa3c; font-size: 1.4rem;"></i>
              <span 
                id="cart-count" 
                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                style="font-size: 0.75rem;"
              >
                {{ session('cart') ? count(session('cart')) : 0 }}
              </span>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ asset('user/logout') }}" class="nav-link d-flex align-items-center">
              <i class="fa fa-sign-out-alt me-2" style="color: #d4aa3c;"></i>
              <span>Logout</span>
            </a>
          </li>

        </ul>
      </div>
    </div>
  </nav>
</header>
@include('errors.note')

  <section class="hero" style="background-image: url('/layout/frontend/img/home/cc.jpg');
">
  <div class="overlay"></div>
  <div class="content" data-aos="fade-up">
    <h1><i class="fas fa-star"></i> Phong Cách Tối Giản</h1>
    <p>Bộ Sưu Tập Mới Nhất 2025 - Sang Trọng & Tinh Tế</p>
  </div>
</section>
<br>

<br>
  <section class="products container">
    <h2 class="text-center mb-5" data-aos="fade-down"><i class="fas fa-fire"></i> Sản Phẩm Nổi Bật</h2>
    <div class="row ">
      @foreach ($product->take(8) as $pro)
      <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4" data-aos="fade-up">
  <div class="product-card">
    <div class="product-image" style="height: 250px;">
      @foreach ($pro->images as $image)
        <img src="{{asset($image->image_path)}}" class="thumbnail">
      @endforeach
    </div>
</br>
    <div class="product-info">
      <h5><i class="fas fa-watch"></i> {{ $pro->name }}</h5>
      <div class="price">{{ number_format($pro->price, 0, ',', '.') }} VND</div>
      <div class="d-flex justify-content-center gap-3 mt-4">
  <!-- Nút Xem Chi Tiết -->
   
  <a href="{{ asset('detail/'.$pro->id) }}" class="btn-lux detail d-inline-flex align-items-center">
    <i class="fas fa-eye me-2"></i> Xem chi tiết
  </a>
  <!-- Nút Thêm Giỏ Hàng -->
  <a href="javascript:void(0)" class=" add-to-cart btn-lux add d-inline-flex align-items-center" data-product-id="{{ $pro->id }}">
    <i class="fas fa-cart-plus me-2"></i> Thêm giỏ hàng
  </a>
</div>

    </div>
  </div>
</div>
      @endforeach
    </div>
  </section>
  <div class="d-flex justify-content-center mt-3">
    {{ $product->links('pagination::bootstrap-4') }}
    </div>
      </div>
     <footer>
    <p>&copy; 2025 SamShop. All Rights Reserved.</p>
	<p><i class="fas fa-phone"></i> Phone: 0347014859</p>
    <div class="mt-2">
      <a href="https://www.facebook.com/SangOtiss"><i class="fab fa-facebook fa-lg"></i></a>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script type="text/javascript">
		$(function() {
			var pull        = $('#pull');
			menu        = $('nav ul');
			menuHeight  = menu.height();

			$(pull).on('click', function(e) {
				e.preventDefault();
				menu.slideToggle();
			});
		});

		$(window).resize(function(){
			var w = $(window).width();
			if(w > 320 && menu.is(':hidden')) {
				menu.removeAttr('style');
			}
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
                $('#cart-count').text(response.cartCount);

                Swal.fire({
                    icon: 'success',
                    title: 'Thành công!',
                    text: response.message,
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {
                    location.reload();
                });
            },
            error: function(response) {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: 'Đã có lỗi xảy ra. Vui lòng thử lại!',
                    confirmButtonText: 'OK'
                });
            }
        });
    });
});



	$(document).ready(function() {
    $("#categoryDropdown").click(function(e) {
        e.preventDefault();
        $("#dropdownContent").slideToggle(300);
    });

    // Ẩn menu khi click ra ngoài
    $(document).click(function(event) {
        if (!$(event.target).closest("#menu").length) {
            $("#dropdownContent").slideUp(300);
        }
    });
});


$(document).ready(function() {
    $("#menu ul li.menu-item a").click(function() {
        $("#menu ul li.menu-item a").css("color", "#000"); // Đặt lại màu cho tất cả
        $(this).css("color", "#ff7f00"); // Đổi màu cam cho mục được click
    });
});

	</script>
  <script>
    AOS.init({
      duration: 1000,
      once: true
    });
  </script>
  <script>
    AOS.init({
      duration: 1000,
      once: true
    });
  </script>

</body>
</html>