<!DOCTYPE html>
<html lang="vi">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <title>Đăng Ký Tài Khoản</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="{{ asset('layout/backend/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            font-family: 'Roboto', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #333;
        }

        .card {
            width: 100%;
            max-width: 420px;
            border-radius: 16px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
            background-color: #ffffff;
            animation: fadeIn 0.6s ease-in-out;
            padding: 30px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h3 {
            text-align: center;
            font-weight: 700;
            color: #333;
        }

        .form-group {
            position: relative;
            margin-bottom: 24px;
        }

        .form-group input {
            height: 48px;
            padding-left: 44px;
            border-radius: 12px;
            font-size: 15px;
        }

        .form-group label {
            position: absolute;
            top: 50%;
            left: 44px;
            transform: translateY(-50%);
            font-size: 14px;
            color: #6c757d;
            transition: 0.3s;
            pointer-events: none;
            background: white;
            padding: 0 4px;
        }

        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label {
            top: -12px;
            left: 12px;
            font-size: 12px;
            color: #007bff;
        }

        .form-group .icon {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #adb5bd;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #adb5bd;
        }

        .btn-primary, .btn-success {
            height: 48px;
            border-radius: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-link {
            display: block;
            text-align: center;
            font-size: 14px;
            color: #007bff;
        }

        #otpCountdown {
            font-size: 13px;
            margin-top: 5px;
            color: #6c757d;
        }

        .btn.disabled, .btn:disabled {
            pointer-events: none;
            opacity: 0.6;
        }

        .spin {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        /* Tùy chỉnh popup SweetAlert2 */
.swal2-popup-custom {
    border-radius: 16px !important;
    padding: 24px !important;
    font-family: 'Roboto', sans-serif;
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
}

.swal2-popup-custom .swal2-title {
    font-size: 20px !important;
    color: #333 !important;
    margin-bottom: 10px !important;
}

.swal2-popup-custom .swal2-html-container {
    font-size: 15px !important;
    color: #555 !important;
}

.swal2-popup-custom .btn-primary {
    background-color: #007bff !important;
    color: #fff !important;
    border: none;
    border-radius: 8px;
    padding: 10px 24px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

.swal2-popup-custom .btn-primary:hover {
    background-color: #0056b3 !important;
}


    </style>
</head>
<body>

<div class="card">

    <h3>Tạo Tài Khoản</h3>
<br>
    <form id="registerForm" method="POST" action="{{ route('register.verifyOtp') }}">
        @csrf
        <div class="form-group">
            <i class="icon" data-lucide="mail"></i>
            <input type="email" name="email" id="email" class="form-control" required placeholder=" ">
            <label for="email">Email</label>
        </div>
        <div class="form-group">
            <i class="icon" data-lucide="lock"></i>
            <input type="password" name="password" id="password" class="form-control" required placeholder=" ">
            <label for="password">Mật khẩu</label>
            <div class="toggle-password" toggle="#password">
                <i data-lucide="eye"></i>
            </div>
        </div>

        <div class="form-group">
            <i class="icon" data-lucide="lock"></i>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder=" ">
            <label for="password_confirmation">Xác nhận mật khẩu</label>
            <div class="toggle-password" toggle="#password_confirmation">
                <i data-lucide="eye"></i>
            </div>
        </div>

        <div class="form-group">
    <label for="code" style="left: 12px; top: -12px;">Mã OTP</label>
    
    <!-- Input nhập mã OTP -->
    <input type="text" name="code" id="code" class="form-control otp-input" placeholder="Nhập mã OTP" maxlength="6">
<br>
    <!-- Nút gửi mã tách riêng -->
    <div class="d-flex justify-content-between align-items-center mt-2">
        <button type="button" class="btn btn-primary flex-grow-1 me-2" id="sendOtpBtn">
            <i data-lucide="send"></i> Lấy mã
        </button>
        <small id="otpCountdown" class="flex-grow-1 text-end" style="font-size: 13px;"></small>
    </div>
</div>


        <button type="submit" class="btn btn-success btn-block mt-3">
            <i data-lucide="user-plus"></i> Đăng ký
        </button>

        <a href="{{ route('ilogin') }}" class="btn btn-link">Đã có tài khoản? Đăng nhập</a>
    </form>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('layout/backend/js/bootstrap.bundle.min.js') }}"></script>
<script>
    lucide.createIcons();

    $(document).ready(function() {

        let countdownTimer;
        const countdownEl = $('#otpCountdown');
        const sendOtpBtn = $('#sendOtpBtn');

        function showAlert(type, message) {
    Swal.fire({
        icon: type === 'danger' ? 'error' : type,
        title: type === 'success' ? 'Thành công' : (type === 'danger' ? 'Có lỗi xảy ra' : 'Thông báo'),
        html: `<div style="font-size: 15px; color: #555;">${message}</div>`,
        showConfirmButton: true,
        confirmButtonText: 'Đóng',
        customClass: {
            popup: 'swal2-popup-custom',
            confirmButton: 'btn btn-primary'
        },
        buttonsStyling: false,
        width: '400px',
        backdrop: `
            rgba(0,0,0,0.4)
            left top
            no-repeat
        `,
    });
}


        function startCountdown() {
            let timeLeft = 60;
            sendOtpBtn.prop('disabled', true).html('<i data-lucide="clock"></i> Gửi lại (60s)');
            lucide.createIcons();

            countdownEl.html('<i data-lucide="hourglass"></i> Vui lòng đợi 60 giây');
            lucide.createIcons();

            countdownTimer = setInterval(() => {
                timeLeft--;
                sendOtpBtn.html(`<i data-lucide="clock"></i> Gửi lại (${timeLeft}s)`);
                countdownEl.html(`<i data-lucide="hourglass"></i> Vui lòng đợi ${timeLeft} giây`);
                lucide.createIcons();

                if (timeLeft <= 0) {
                    clearInterval(countdownTimer);
                    sendOtpBtn.prop('disabled', false).html('<i data-lucide="send"></i> Lấy mã');
                    countdownEl.html('<span style="color: green;"><i data-lucide="check-circle"></i> Bạn có thể yêu cầu mã mới.</span>');
                    lucide.createIcons();
                }
            }, 1000);
        }

        sendOtpBtn.click(function(e) {
            e.preventDefault();

            const email = $('#email').val().trim();
            const password = $('#password').val().trim();
            const password_confirmation = $('#password_confirmation').val().trim();

            if (!email || !password || !password_confirmation) {
                showAlert('danger', 'Vui lòng nhập đầy đủ Email, Mật khẩu và Xác nhận mật khẩu!');
                return;
            }

            if (password !== password_confirmation) {
                showAlert('danger', 'Mật khẩu và Xác nhận mật khẩu không khớp!');
                return;
            }

            $.ajax({
                url: "{{ route('register.checkEmail') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    email: email
                },
                beforeSend: function() {
                    sendOtpBtn.prop('disabled', true).html('<i data-lucide="loader" class="spin"></i> Kiểm tra...');
                    lucide.createIcons();
                },
                success: function(response) {
                    if (response.status) {
                        sendOtp(email, password, password_confirmation);
                    } else {
                        sendOtpBtn.prop('disabled', false).html('<i data-lucide="send"></i> Lấy mã');
                        showAlert('danger', response.message);
                        lucide.createIcons();
                    }
                },
                error: function(xhr) {
                    sendOtpBtn.prop('disabled', false).html('<i data-lucide="send"></i> Lấy mã');
                    const res = xhr.responseJSON;
                    let message = res && res.message ? res.message : 'Đã xảy ra lỗi khi kiểm tra email!';
                    showAlert('danger', message);
                    lucide.createIcons();
                }
            });
        });

        function sendOtp(email, password, password_confirmation) {
            $.ajax({
                url: "{{ route('register.sendOtp') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    email: email,
                    password: password,
                    password_confirmation: password_confirmation
                },
                beforeSend: function() {
                    sendOtpBtn.prop('disabled', true).html('<i data-lucide="loader" class="spin"></i> Đang gửi...');
                    lucide.createIcons();
                },
                success: function(response) {
                    showAlert('success', 'Mã OTP đã được gửi đến email của bạn!');
                    startCountdown();
                },
                error: function(xhr) {
                    sendOtpBtn.prop('disabled', false).html('<i data-lucide="send"></i> Lấy mã');
                    const res = xhr.responseJSON;
                    let message = 'Đã xảy ra lỗi khi gửi mã OTP!';
                    if (res && res.errors) {
                        message = Object.values(res.errors).join('<br>');
                    } else if (res && res.message) {
                        message = res.message;
                    }
                    showAlert('danger', message);
                    lucide.createIcons();
                }
            });
        }

        $('.toggle-password').click(function() {
            const targetInput = $($(this).attr('toggle'));
            const icon = $(this).find('i');

            if (targetInput.attr('type') === 'password') {
                targetInput.attr('type', 'text');
                icon.attr('data-lucide', 'eye-off');
            } else {
                targetInput.attr('type', 'password');
                icon.attr('data-lucide', 'eye');
            }

            lucide.createIcons();
        });

    });
</script>

</body>
</html>
