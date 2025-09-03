<!DOCTYPE html>
<html lang="vi">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<title>SamShop - Giỏ hàng</title>
	<base href="{{ asset('layout/frontend') }}/">
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

	<!-- Bootstrap 5.3 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<!-- FontAwesome -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet" />

	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

	<!-- AOS CSS -->
	<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/cart.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

	<script src="js/jquery-3.2.1.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.6/umd/popper.min.js"></script>
	<script src="js/bootstrap.min.js"></script>

	<style>
		body {
			font-family: 'Arial', sans-serif;
			background-color: #f8f8f8;
			color: #333;
		}

		#header {
			background-color: #FF6600;
			color: white;
			padding: 15px 0;
		}

		#logo h1 a {
			font-size: 28px;
			color: white;
			text-decoration: none;
			font-weight: bold;
		}

		h3 {
			color: #FF6600;
			margin-bottom: 20px;
			font-weight: bold;
		}

		.table {
			background-color: #fff;
			border-radius: 8px;
			overflow: hidden;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
		}

		.table th,
		.table td {
			vertical-align: middle !important;
		}

		.table th {
			background-color: #FF6600;
			color: #fff;
		}

		.total-price {
			font-size: 20px;
			font-weight: bold;
			color: #FF6600;
		}

		body {
			font-family: 'Poppins', sans-serif;
			background-color: #fefefe;
			color: #333;
		}

		header {
			background: #fff;
			box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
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

		.my-btn.btn {
			background-color: #FF6600;
			color: white;
			padding: 10px 20px;
			border-radius: 5px;
			transition: 0.3s;
			text-decoration: none;
		}

		.my-btn.btn:hover {
			background-color: #e65c00;
			color: #fff;
			text-decoration: none;
		}

		.btn-default {
			background-color: #FF6600;
			color: #fff;
			border: none;
			padding: 10px 20px;
			border-radius: 5px;
			transition: 0.3s;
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

		.btn-default:hover {
			background-color: #e65c00;
		}

		.form-control {
			border-radius: 4px;
		}

		#wrap-inner {
			background-color: #fff;
			padding: 20px;
			border-radius: 8px;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
		}

		#xac-nhan {
			margin-top: 40px;
		}

		.btn-primary.mb-3 {
			background-color: #FF6600;
			border: none;
		}

		.btn-primary.mb-3:hover {
			background-color: #e65c00;
		}
	</style>

	<script>
		$(function() {
			var pull = $('#pull');
			menu = $('nav ul');
			menuHeight = menu.height();

			$(pull).on('click', function(e) {
				e.preventDefault();
				menu.slideToggle();
			});
		});

		$(window).resize(function() {
			var w = $(window).width();
			if (w > 320 && menu.is(':hidden')) {
				menu.removeAttr('style');
			}
		});

		document.addEventListener('DOMContentLoaded', function() {
			function updateTotalPrice() {
				let total = 0;
				document.querySelectorAll('.product-row').forEach(row => {
					let quantityInput = row.querySelector('.quantity-input');
					let quantity = parseInt(quantityInput.value);
					let price = parseInt(quantityInput.getAttribute('data-price'));
					let totalPrice = price * quantity;

					row.querySelector('.total-price-item').textContent = new Intl.NumberFormat('vi-VN').format(totalPrice) + " VND";
					total += totalPrice;
				});

				document.querySelector('.total-price').textContent = new Intl.NumberFormat('vi-VN').format(total) + " VND";
			}

			document.querySelectorAll('.quantity-input').forEach(input => {
				input.addEventListener('change', function() {
					if (this.value < 1) this.value = 1;
					let productId = this.getAttribute('data-product-id');
					let newQuantity = this.value;

					fetch(`/cart/update/${productId}`, {
						method: "POST",
						headers: {
							"Content-Type": "application/json",
							"X-CSRF-TOKEN": "{{ csrf_token() }}"
						},
						body: JSON.stringify({
							quantity: newQuantity
						})
					}).then(response => response.json()).then(data => {
						if (data.success) updateTotalPrice();
						else alert("Cập nhật thất bại!");
					});
				});
			});

			updateTotalPrice();
		});
	</script>
</head>

<body>
	<header>
		<nav class="container d-flex justify-content-between align-items-center py-3">
			<a class="navbar-brand d-flex align-items-center" href="{{asset('user/home')}}">
				<i class="fas fa-crown me-2" style="color: #d4aa3c; font-size: 1.8rem;"></i>
				<span style="font-weight: 700; font-size: 1.8rem; color: #000;">SamShop</span>
			</a>
			<div class="d-flex align-items-center gap-4">
				<a href="{{asset('user/home')}}" class="nav-link d-flex align-items-center">
					<i class="fas fa-home me-2" style="color: #d4aa3c;"></i>
					<span>Trang Chủ</span>
				</a>

				<a href="{{ route('frontend.invoice') }}" class="nav-link d-flex align-items-center">
					<i class="fa fa-file-invoice me-2" style="color: #d4aa3c; "></i>
					<span> Hóa Đơn</span>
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

	<section id="body" style="margin-top: 20px;">
		<div class="container">
			<div class="row justify-content-center">
				<div id="main" class="col-md-9">
					<div id="wrap-inner">
						<div id="list-cart">
							@if (session('success'))
							<div class="alert alert-success">
								{{ session('success') }}
							</div>
							@endif
							@if (session('error'))
							<div class="alert alert-danger">
								{{ session('error') }}
							</div>
							@endif
							@include('errors.note')

							<h3>Giỏ hàng</h3>

							<form>
								<table class="table table-bordered text-center">
									<tr>
										<th>Ảnh mô tả</th>
										<th>Tên sản phẩm</th>
										<th>Số lượng</th>
										<th>Đơn giá</th>
										<th>Thành tiền</th>
										<th>Xóa</th>
									</tr>
									@if(session('cart') && count(session('cart')) > 0)
									@foreach(session('cart') as $productId => $details)
									<tr class="product-row">
										<td><img class="img-responsive" src="{{ asset($details['image']) }}" width="80"></td>
										<td>{{ $details['name'] }}</td>
										<td>
											<div class="form-group mb-0">
												<input class="form-control quantity-input" type="number" min="1"
													value="{{ $details['quantity'] }}" data-product-id="{{ $productId }}"
													data-price="{{ $details['price'] }}">
											</div>
										</td>
										<td>{{ number_format($details['price']) }} VND</td>
										<td class="total-price-item">{{ number_format($details['price'] * $details['quantity']) }} VND</td>
										<td><a href="{{ route('cart.remove', $productId) }}" class="text-danger">Xóa</a></td>
									</tr>
									@endforeach
									@else
									<tr>
										<td colspan="6" class="text-center">Giỏ hàng của bạn đang trống!</td>
									</tr>
									@endif
								</table>

								<div class="row" id="total-price">
									<div class="col-md-6 col-sm-12 col-xs-12">
										Tổng thanh toán:
										<span class="total-price">
											@php
											$total = session('cart') ? array_sum(array_map(function($item) {
											return $item['price'] * $item['quantity'];
											}, session('cart'))) : 0;
											@endphp
											{{ number_format($total) }} VND
										</span>
									</div>
									<div class="col-md-6 col-sm-12 col-xs-12 text-right">
										<a href="{{ asset('user/home') }}" class="my-btn btn">Mua tiếp</a>
									</div>
								</div>
							</form>
						</div>

						<div id="xac-nhan">
							<h3>Xác nhận mua hàng</h3>
							<form action="{{ route('cart.checkout') }}" method="POST">
								@csrf
								<div class="form-group">
									<label for="email">Email address:</label>
									<input required type="email" class="form-control" id="email" name="email">
								</div>
								<div class="form-group">
									<label for="name">Họ và tên:</label>
									<input required type="text" class="form-control" id="name" name="name">
								</div>
								<div class="form-group">
									<label for="phone" class="form-label">Số Điện Thoại</label>
									<input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" placeholder="Nhập số điện thoại" required>
								</div>
								@error('phone')
								<div class="invalid-feedback">
									{{ $message }}
								</div>
								@enderror <div class="form-group">
									<label for="add">Địa chỉ:</label>
									<input required type="text" class="form-control" id="add" name="add">
								</div>
								<div class="form-group text-right">
									<button type="submit" class="btn btn-default">Thực hiện đơn hàng</button>
								</div>
							</form>
						</div>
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
</body>

</html>