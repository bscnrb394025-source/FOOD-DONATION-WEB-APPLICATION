<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | FoodShare</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f8f5;
            color: #17221b;
        }

        .navbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid #e5ebe7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
        }

        .logo {
            color: #198754;
            font-size: 27px;
            font-weight: 800;
            text-decoration: none;
        }

        .home-link {
            color: #374151;
            text-decoration: none;
            font-size: 15px;
        }

        .home-link:hover {
            color: #198754;
        }

        .page {
            min-height: calc(100vh - 72px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: white;
            border-radius: 15px;
            padding: 38px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.08);
            border: 1px solid #e5ebe7;
        }

        .icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #e5f6eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        h1 {
            text-align: center;
            margin: 0 0 10px;
            font-size: 30px;
        }

        .subtitle {
            text-align: center;
            color: #68736c;
            margin: 0 0 30px;
            line-height: 1.5;
        }

        .alert {
            background: #fde8e8;
            color: #b42318;
            border: 1px solid #f5c2c2;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #ccd5cf;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
            transition: 0.2s;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
            color: #59655e;
            font-size: 14px;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: #198754;
        }

        .login-button {
            width: 100%;
            border: none;
            background: #198754;
            color: white;
            padding: 14px;
            border-radius: 7px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .login-button:hover {
            background: #157347;
        }

        .register-text {
            text-align: center;
            margin-top: 25px;
            color: #68736c;
            font-size: 14px;
        }

        .register-text a {
            color: #198754;
            font-weight: 700;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 18px;
        }

        .back-home a {
            color: #68736c;
            text-decoration: none;
            font-size: 14px;
        }

        .back-home a:hover {
            color: #198754;
        }

        @media (max-width: 500px) {
            .navbar {
                padding: 0 5%;
            }

            .login-card {
                padding: 28px 22px;
            }

            h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <a href="{{ route('home') }}" class="logo">
            FoodShare
        </a>

        <a href="{{ route('home') }}" class="home-link">
            ← Back to Home
        </a>

    </nav>


    <!-- LOGIN PAGE -->
    <main class="page">

        <div class="login-card">

            <div class="icon">
                🔐
            </div>

            <h1>
                Welcome Back
            </h1>

            <p class="subtitle">
                Sign in to your FoodShare account.
            </p>


            @if ($errors->any())

                <div class="alert">

                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach

                </div>

            @endif


            <form method="POST" action="{{ route('login') }}">

                @csrf


                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        autofocus
                    >

                </div>


                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                </div>


                <label class="remember">

                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >

                    Remember me

                </label>


                <button type="submit" class="login-button">
                    Login to FoodShare
                </button>

            </form>


            <div class="register-text">

                Don't have an account?

                <a href="{{ route('register') }}">
                    Create one
                </a>

            </div>


            <div class="back-home">

                <a href="{{ route('home') }}">
                    ← Return to homepage
                </a>

            </div>

        </div>

    </main>

</body>
</html>