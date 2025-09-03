<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }

        .container {
            background-color: #fff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            margin-bottom: 25px;
            color: #333;
            text-align: center;
        }

        .message {
            margin-bottom: 20px;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
        }

        .message.success {
            background-color: #ECFDF5;
            color: #16A34A;
            border: 1px solid #BBF7D0;
        }

        .message.error {
            background-color: #FEF2F2;
            color: #DC2626;
            border: 1px solid #FECACA;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group svg {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #999;
            width: 20px;
            height: 20px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px 14px 44px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 14px;
            background-color: #f9f9f9;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: #007bff;
            background-color: #fff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
        }

        button {
            width: 100%;
            background-color: #007bff;
            color: #fff;
            padding: 14px 16px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        @media (max-width: 480px) {
            .container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Đặt lại mật khẩu</h2>

        <!-- Hiển thị lỗi -->
        @if ($errors->any())
            <div class="message error">{{ $errors->first() }}</div>
        @endif

        <!-- Hiển thị thông báo thành công -->
        @if (session('success'))
            <div class="message success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <!-- Email -->
            <div class="input-group">
                <i data-feather="mail"></i>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    placeholder="Nhập email của bạn" 
                    value="{{ old('email', request()->email) }}" 
                    required
                >
            </div>

            <!-- Mã xác nhận -->
            <div class="input-group">
                <i data-feather="key"></i>
                <input 
                    type="text" 
                    name="code" 
                    id="code" 
                    placeholder="Nhập mã xác nhận" 
                    value="{{ old('code') }}" 
                    required
                >
            </div>

            <!-- Mật khẩu mới -->
            <div class="input-group">
                <i data-feather="lock"></i>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    placeholder="Nhập mật khẩu mới" 
                    required
                >
                <i data-feather="eye" class="toggle-password" onclick="togglePassword('password', this)"></i>
            </div>

            <!-- Xác nhận mật khẩu -->
            <div class="input-group">
                <i data-feather="lock"></i>
                <input 
                    type="password" 
                    name="password_confirmation" 
                    id="password_confirmation" 
                    placeholder="Nhập lại mật khẩu mới" 
                    required
                >
                <i data-feather="eye" class="toggle-password" onclick="togglePassword('password_confirmation', this)"></i>
            </div>

            <!-- Nút submit -->
            <button type="submit">Đặt lại mật khẩu</button>
        </form>
    </div>

    <script>
        feather.replace();

        function togglePassword(fieldId, icon) {
            const field = document.getElementById(fieldId);
            const isPassword = field.getAttribute('type') === 'password';

            field.setAttribute('type', isPassword ? 'text' : 'password');
            icon.setAttribute('data-feather', isPassword ? 'eye-off' : 'eye');
            
            feather.replace();
        }
    </script>
</body>
</html>
