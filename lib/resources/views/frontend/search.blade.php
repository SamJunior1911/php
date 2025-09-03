<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">	
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<title>Sam Shop - Home</title>
	<base href="{{asset('layout/frontend')}}/">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/home.css">
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Bootstrap 5.3 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet"/>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- AOS CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet"/>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
	<script type="text/javascript" src="js/jquery-3.2.1.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.6/umd/popper.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<style>   body {
      font-family: 'Poppins', sans-serif;
      background-color: #fefefe;
      color: #333;
    }
	.card {
  transition: all 0.3s ease;
}

.card:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
}

.card img {
  transition: all 0.3s ease;
}

.card:hover img {
  filter: brightness(1.1);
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

</head>
<body>    
	<!-- header -->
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
  <form action="{{ route('frontend.search') }}" method="GET" class="d-flex align-items-center my-2 my-lg-0">
    <input 
      type="text" 
      name="query" 
      class="form-control me-2" 
      placeholder="Tìm sản phẩm..." 
      style="border-radius: 30px; max-width: 250px;"
    >
    <button 
      type="submit" 
      class="btn" 
      style="background-color: #d4aa3c; border-color: #d4aa3c; border-radius: 30px; color: #fff;"
    >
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

          <li class="nav-item">
            <a href="{{ asset('user/logout') }}" class="nav-link d-flex align-items-center">
              <i class="fa fa-sign-out-alt me-2" style="color: #d4aa3c;"></i>
              <span>Logout</span>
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

        </ul>
      </div>
    </div>
  </nav>
</header>
	<!-- endheader -->

	<!-- main -->
	<!-- main -->
<section id="body" class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold" style="color: #d4aa3c;">Kết Quả Tìm Kiếm</h2>
      <p class="text-muted">Hiển thị các sản phẩm phù hợp với tìm kiếm của bạn</p>
    </div>

    @if($products->count() > 0)
      <div class="row g-4">
        @foreach($products as $product)
          <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 shadow-sm border-0 rounded-4">
              <div class="position-relative">
                @if ($product->images->count() > 0)
                  <img src="{{ asset($product->images->first()->image_path) }}" class="card-img-top rounded-top-4" style="height: 250px; object-fit: cover;" alt="{{ $product->name }}">
                @else
                  <img src="https://via.placeholder.com/250x250?text=No+Image" class="card-img-top rounded-top-4" alt="No Image">
                @endif
                <div class="position-absolute top-0 end-0 m-2">
                  <a href="{{ asset('detail/'.$product->id) }}" class="btn btn-sm btn-warning rounded-pill shadow-sm">
                    Xem chi tiết
                  </a>
                </div>
              </div>

              <div class="card-body text-center">
                <h5 class="card-title fw-semibold mb-2" style="color: #333;">{{ $product->name }}</h5>
                <p class="card-text fw-bold text-danger">{{ number_format($product->price, 0, ',', '.') }} VND</p>
				<a href="javascript:void(0)" class="btn btn-warning d-inline-flex align-items-center justify-content-center rounded-pill px-4 py-2 shadow-sm add-to-cart"  data-product-id="{{ $product->id }}"style="background-color: #d4aa3c; border: none; color: #fff; font-weight: 600; transition: all 0.3s;"><i class="fas fa-cart-plus me-2"></i> Thêm giỏ hàng</a>
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="alert alert-warning text-center" role="alert">
        Không tìm thấy sản phẩm nào phù hợp với từ khóa của bạn.
      </div>
    @endif
  </div>
</section>
<!-- end main -->

	<footer>
    <p>&copy; 2025 SamShop. All Rights Reserved.</p>
	<p><i class="fas fa-phone"></i> Phone: 0347014859</p>
    <div class="mt-2">
      <a href="https://www.facebook.com/SangOtiss"><i class="fab fa-facebook fa-lg"></i></a>
    </div>
	
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true,
    mirror: false
  });
</script>

</body>
</html>