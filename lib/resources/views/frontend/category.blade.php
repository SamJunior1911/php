<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">	
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<title>Vietpro Shop - Category</title>
	<base href="{{asset('layout/frontend')}}/">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
	<link rel="stylesheet" href="css/category.css">
	<script type="text/javascript" src="js/jquery-3.2.1.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.6/umd/popper.min.js"></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
	<style>
		.button-container {
	gap: 10px;
 	display: flex;
      justify-content: space-between;
     margin-top: 20px;
     }


	.product-list {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 20px;
}
/* Tạo khối chứa nút */
/* Nút "Thêm vào giỏ hàng" */
.add-to-cart {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #28a745;
    color: white !important; /* Đảm bảo màu chữ luôn là trắng */
    padding: 8px 12px;
    border-radius: 5px;
    font-size: 14px;
    font-weight: bold;
    transition: all 0.3s ease-in-out;
    text-decoration: none;
    border: none;
}

.add-to-cart i {
    margin-right: 5px;
}

.add-to-cart:hover {
    background: #218838;
    transform: scale(1.1);
}

/* Nút "Xem chi tiết" */
.view-detail {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #007bff;
    color: white !important; /* Đảm bảo màu chữ luôn là trắng */
    padding: 8px 12px;
    border-radius: 5px;
    font-size: 14px;
    font-weight: bold;
    transition: all 0.3s ease-in-out;
    text-decoration: none;
    border: none;
}

.view-detail i {
    margin-right: 5px;
}

.view-detail:hover {
    background: #0056b3;
    transform: scale(1.1);
}

.product-item {
    flex: 1 1 calc(25% - 20px);
    min-width: 250px;
    text-align: center;
    border-radius: 10px;
    padding: 15px;
    background: #fff;
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}


.product-item:hover {
    transform: scale(1.05);
    box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.1);
}

.product-item img {
    max-width: 100%;
    height: auto;
    border-radius: 5px;
}

		#user-menu .dropdown-toggle {
    cursor: pointer;
}

#user-menu .dropdown-menu {
    min-width: 150px;
    text-align: left;
}


#menu {
    position: relative;
    width: 100%;
}

.dropdown-menu {
    display: none;
    position: relative; /* Đổi từ absolute -> relative */
    background: white;
    border: 1px solid #ddd;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    width: 100%; /* Đảm bảo chiều rộng */
    padding: 5px 0;
}

#categoryDropdown {
    color: #ff5722; /* Màu cam nổi bật */
    font-weight: bold;
    transition: color 0.3s ease-in-out;
}

#categoryDropdown:hover {
    color:rgb(230, 117, 25); /* Màu cam đậm hơn khi hover */
}
#menu ul li.menu-item a {
    color: #000; /* Màu mặc định */
    text-decoration: none;
    transition: color 0.3s ease-in-out;
}

#menu ul li.menu-item a:hover,
#menu ul li.menu-item a:focus {
    color: #ff7f00; /* Màu cam khi hover hoặc click */
}
	</style>
</head>
<body>    
	<!-- header -->
	<header id="header">
    <div class="container">
        <div class="row align-items-center">
            <div id="logo" class="col-md-2 col-sm-12 col-xs-12 text-center">
			<h1>
    <a href="{{ asset('user/home') }}" style="color: white;">VSH</a>
</h1>
            </div>
            <div id="search" class="col-md-5 col-sm-12 col-xs-12">
                <form action="{{ route('frontend.search') }}" method="GET">
                    <input type="text" name="query" placeholder="Nhập từ khóa ..." value="{{ request('query') }}">
                    <input type="submit" name="submit" value="Tìm Kiếm">
                </form>
            </div>
			<div id="cart" class="col-md-2 col-sm-8 col-xs-8">
				<a class="display" href="{{ route('frontend.cart') }}">Giỏ hàng</a>
				<a href="{{ route('frontend.cart') }}">{{ session('cart') ? count(session('cart')) : 0 }}</a> <!-- Hiển thị số lượng giỏ hàng -->			    
				</div>
            <div id="invoice" class="col-md-1 col-sm-4 col-xs-6 text-center">
                <a class="display text-white" href="{{ route('frontend.invoice') }}">
                    <i class="fa fa-file-invoice"></i> Hóa đơn
                </a>
            </div>
            <div id="logout" class="col-md-1 col-sm-4 col-xs-12 text-center">
                <a class="text-white" href="{{asset('logout')}}">
                    <i class="fa fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>
</header><!-- /header -->
	<!-- endheader -->

	<!-- main -->
	<section id="body">
		<div class="container">
			<div class="row">
				<div id="sidebar" class="col-md-3">
				<nav id="menu">
    <ul>
        <li class="menu-item" id="categoryDropdown">
   			 Danh mục sản phẩm <i class="fa fa-chevron-down"></i>
		</li>

        <div id="dropdownContent">
		@foreach ( $catea as $cate )
			<li class="menu-item"><a href="{{asset('category/'.$cate->cate_id.'/'.$cate->cate_slug)}}" title="">{{$cate->cate_name}}</a></li>
		@endforeach		
        </div>
    </ul>
</nav>



					<div id="banner-l" class="text-center">
						<div class="banner-l-item">
							<img src="img/home/4.png" alt="" class="img-thumbnail"></a>
						</div>
						<div class="banner-l-item">
							<img src="img/home/66.png" alt="" class="img-thumbnail"></a>
						</div>
						<div class="banner-l-item">
							<img src="img/home/100.png" alt="" class="img-thumbnail"></a>
						</div>
						<div class="banner-l-item">
						<img src="img/home/banner4.jpg" alt="" class="img-thumbnail"></a>
						</div>
						<div class="banner-l-item">
							<img src="img/home/banner3.webp" alt="" class="img-thumbnail"></a>
						</div>
						<div class="banner-l-item">
							<img src="img/home/banner2.png" alt="" class="img-thumbnail"></a>
						</div>
						<div class="banner-l-item">
							<img src="img/home/banner1.png" alt="" class="img-thumbnail"></a>
						</div>
					</div>
				</div>

				<div id="main" class="col-md-9">
					<!-- main -->
					<!-- phan slide la cac hieu ung chuyen dong su dung jquey -->
					<div id="slider">
						<div id="demo" class="carousel slide" data-ride="carousel">

							<!-- Indicators -->
							<ul class="carousel-indicators">
								<li data-target="#demo" data-slide-to="0" class="active"></li>
								<li data-target="#demo" data-slide-to="1"></li>
								<li data-target="#demo" data-slide-to="2"></li>
							</ul>

							<!-- The slideshow -->
							<div class="carousel-inner">
								<div class="carousel-item active">
									<img width="830px" src="img/home/4.png" alt="Los Angeles" >
								</div>
								<div class="carousel-item">
									<img width="830px" height="308.41px" src="img/home/001.png" alt="Chicago">
								</div>
								<div class="carousel-item">
									<img width="830px" height="308.41px"  src="img/home/002.png" alt="New York" >
								</div>
							</div>

							<!-- Left and right controls -->
							<a class="carousel-control-prev" href="#demo" data-slide="prev">
								<span class="carousel-control-prev-icon"></span>
							</a>
							<a class="carousel-control-next" href="#demo" data-slide="next">
								<span class="carousel-control-next-icon"></span>
							</a>
						</div>
					</div>



						<div id="wrap-inner">
								<div class="products">
								<h3>{{$cateName->cate_name}}</h3>
								<div class="product-list row">
								@foreach ($items as $item)
								<div class="col-md-3 col-sm-6 col-xs-12 product-item">
							@foreach ($item->images as $image)
								<img width="100px" src="{{ asset($image->image_path) }}" class="thumbnail">
							@endforeach
							<p><a href="{{asset('detail/'.$item->id)}}">{{ $item->name }}</a></p>
							<p class="price">{{ number_format($item->price, 0, ',', '.') }} VNĐ</p>  
							<div class="button-container">
                            <a href="{{asset('detail/'.$item->id)}}" class="view-detail">Xem chi tiết</a>
                            <a href="javascript:void(0)" class="add-to-cart" data-product-id="{{ $item->id }}">Thêm giỏ hàng</a>
                        </div>                                 
						</div>
					@endforeach
					</div>
				</div>								
			</div>
			<div id="pagination">
    <ul class="pagination pagination-lg justify-content-center">
        <!-- Nút Previous -->
        <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $items->previousPageUrl() }}" aria-label="Previous">
                <span aria-hidden="true">&laquo; Previous</span>
            </a>
        </li>

        <!-- Hiển thị các số trang động -->
        @for ($i = 1; $i <= $items->lastPage(); $i++)
            <li class="page-item {{ $items->currentPage() == $i ? 'active' : '' }}">
                <a class="page-link" href="{{ $items->url($i) }}">{{ $i }}</a>
            </li>
        @endfor

        <!-- Nút Next -->
        <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
            <a class="page-link" href="{{ $items->nextPageUrl() }}" aria-label="Next">
                <span aria-hidden="true">Next &raquo;</span>
            </a>
        </li>
    </ul>
</div>


					
					<!-- end main -->
				</div>
			</div>
		</div>
	</section>
	<!-- endmain -->

	<footer id="footer">			
		<div id="footer-t">
			<div class="container">
				<div class="row">				
					<div id="logo-f" class="col-md-3 col-sm-12 col-xs-12 text-center">						
						<a href="#"><img src="img/home/logo2.jpg"></a>		
					</div>
					<div id="about" class="col-md-3 col-sm-12 col-xs-12">
						<h3>About us</h3>
						<p class="text-justify">Chúng tôi luôn đặt khách hàng làm trung tâm, cam kết mang đến sự hài lòng thông qua chất lượng dịch vụ và sự hỗ trợ tận tình. Hãy đồng hành cùng chúng tôi để trải nghiệm sự khác biệt!</p>
					</div>
					<div id="hotline" class="col-md-3 col-sm-12 col-xs-12">
						<h3>Hotline</h3>
						<p>Phone Sale: (+84) 0347014859</p>
						<p>Email: sle35915@gmail.com</p>
					</div>
					<div id="contact" class="col-md-3 col-sm-12 col-xs-12">
						<h3>Contact Us</h3>
						<p>Address 1: Thị trấn Cồn  - Hải Hậu - Nam Định</p>
						<p>Address 2: Tam Trinh - Hà Nội</p>
					</div>
				</div>				
			</div>
			<div id="footer-b">				
				<div class="container">
					<div class="row">
						<div id="footer-b-l" class="col-md-6 col-sm-12 col-xs-12 text-center">
							<p></p>
						</div>
						<div id="footer-b-r" class="col-md-6 col-sm-12 col-xs-12 text-center">
							<p>© 2025 VTC Academy</p>
						</div>
					</div>
				</div>

			</div>
		</div>
	</footer>
	<!-- endfooter -->
</body>
</html>