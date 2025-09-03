<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin cá nhân</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap 5.3 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- FontAwesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet"/>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<!-- AOS CSS -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet"/>
    <style>
        body {
            background-color: #f8f9fa;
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
        .profile-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .form-control {
            border-radius: 6px;
        }
        .btn-primary {
            width: 100%;
            font-weight: bold;
        }
        #success-message {
            display: none;
            transition: all 0.3s ease-in-out;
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
    <a href="{{ asset('user/logout')}}" class="nav-link d-flex align-items-center">
      <i class="fa fa-user me-2" style="color: #d4aa3c;"></i>
      <span>Logout</span>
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

<div class="container">
    <div class="profile-container">
        <h2 class="text-center text-primary">Thông tin cá nhân</h2>

        <div id="success-message" class="alert alert-success mt-3 text-center">
            <i class="fa fa-check-circle"></i> Cập nhật thông tin thành công!
        </div>

        <form id="profile-form" action="{{ route('frontend.profile.update') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-bold">Email:</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" readonly>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label fw-bold">Địa chỉ:</label>
                <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $user->address ?? '') }}">
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label fw-bold">Số điện thoại:</label>
                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $user->phone ?? '') }}">
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>
    </div>
</div>
<footer>
    <p>&copy; 2025 SamShop. All Rights Reserved.</p>
	<p><i class="fas fa-phone"></i> Phone: 0347014859</p>
    <div class="mt-2">
      <a href="https://www.facebook.com/SangOtiss"><i class="fab fa-facebook fa-lg"></i></a>
    </div>
  </footer>

<script>
    document.getElementById("profile-form").addEventListener("submit", function(event) {
        event.preventDefault();
        let formData = new FormData(this);

        fetch(this.action, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(response => response.json()) 
        .then(data => {
            if (data.success) {
                let successMessage = document.getElementById("success-message");
                successMessage.style.display = "block";
                setTimeout(() => {
                    successMessage.style.opacity = "1";
                }, 100);

                setTimeout(() => {
                    successMessage.style.opacity = "0";
                    setTimeout(() => { successMessage.style.display = "none"; }, 300);
                }, 3000);
                
                document.getElementById("profile-form").reset();
            } else {
                alert("Có lỗi xảy ra!"); 
            }
        })
        .catch(error => console.error("Lỗi:", error));
    });
</script>

</body>
</html>
