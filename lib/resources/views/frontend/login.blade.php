<!DOCTYPE html>
<html>

<head>
    <base href="{{asset('layout/frontend')}}/">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forms</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/datepicker3.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f5f5f5;
        }

        .login-panel {
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>

<body>
    <div class="login-panel panel panel-default">
        <div class="panel-heading text-center">
            <h1>Đăng nhập</h1>
        </div>
        </br>
        @if(session('error'))
        <script>
            alert("{{ session('error') }}");
        </script>
        @endif
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="panel-body">
            <form role='form' method="post">
                <fieldset>
                    <div class="form-group">
                        <input class="form-control" placeholder="E-mail" name="email" type="email" autofocus value="{{ old('email') }}">
                    </div>
                    <div class="form-group" style="position: relative;">
                        <input id="password" class="form-control" placeholder="Password" name="password" type="password">
                        <span id="togglePassword" style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer;">
                            👁️
                        </span>
                    </div>

                    <div>
                        <a href="{{ route('password.request') }}">Quên mật khẩu?</a>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block mt-3">Login</button>
                    <a href="{{ route('register') }}" class="btn btn-success mt-3">Register</a>
                </fieldset>
                {{ csrf_field() }}
            </form>
        </div>
    </div>
    <script>
        const togglePassword = document.querySelector("#togglePassword");
        const passwordField = document.querySelector("#password");

        togglePassword.addEventListener("click", function() {
            const type = passwordField.getAttribute("type") === "password" ? "text" : "password";
            passwordField.setAttribute("type", type);
            this.textContent = type === "password" ? "👁️" : "🙈";
        });
    </script>


    <script src="js/jquery-1.11.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>