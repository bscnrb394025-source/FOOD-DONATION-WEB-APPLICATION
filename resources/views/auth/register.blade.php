<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | FoodShare</title>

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
            padding: 45px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-card {
            width: 100%;
            max-width: 620px;
            background: white;
            border-radius: 15px;
            padding: 38px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.08);
            border: 1px solid #e5ebe7;
        }

        .icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 18px;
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
            margin: 0 0 28px;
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        input,
        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #ccd5cf;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
            background: white;
            transition: 0.2s;
        }

        input:focus,
        select:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
        }

        .role-help {
            color: #68736c;
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.4;
        }

        .register-button {
            width: 100%;
            border: none;
            background: #198754;
            color: white;
            padding: 14px;
            border-radius: 7px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 5px;
        }

        .register-button:hover {
            background: #157347;
        }

        .login-text {
            text-align: center;
            margin-top: 24px;
            color: #68736c;
            font-size: 14px;
        }

        .login-text a {
            color: #198754;
            font-weight: 700;
            text-decoration: none;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 16px;
        }

        .back-home a {
            color: #68736c;
            text-decoration: none;
            font-size: 14px;
        }

        .back-home a:hover {
            color: #198754;
        }

        @media (max-width: 600px) {

            .navbar {
                padding: 0 5%;
            }

            .register-card {
                padding: 28px 22px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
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


    <!-- REGISTER PAGE -->

    <main class="page">

        <div class="register-card">

            <div class="icon">
                🌱
            </div>

            <h1>
                Join FoodShare
            </h1>

            <p class="subtitle">
                Create an account and help reduce food waste in your community.
            </p>


            @if ($errors->any())

                <div class="alert">

                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach

                </div>

            @endif


            <form method="POST" action="{{ route('register') }}">

                @csrf


                <div class="form-row">

                    <div class="form-group">

                        <label for="name">
                            Full Name
                        </label>

                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            required
                        >

                    </div>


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
                        >

                    </div>

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label for="phone">
                            Phone Number
                        </label>

                        <input
                            id="phone"
                            type="text"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="e.g. 0712345678"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="location">
                            Location
                        </label>

                        <input
                            id="location"
                            type="text"
                            name="location"
                            value="{{ old('location') }}"
                            placeholder="e.g. Nairobi"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label for="role">
                        Account Type
                    </label>

                    <select id="role" name="role" required>

                        <option value="">
                            Select your role
                        </option>

                        <option value="donor"
                            {{ old('role') === 'donor' ? 'selected' : '' }}>
                            Donor
                        </option>

                        <option value="recipient"
                            {{ old('role') === 'recipient' ? 'selected' : '' }}>
                            Recipient
                        </option>

                        <option value="ngo"
                            {{ old('role') === 'ngo' ? 'selected' : '' }}>
                            NGO / Organization
                        </option>

                    </select>

                    <div class="role-help">
                        Donors provide surplus food. Recipients and NGOs request available food.
                    </div>

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Create a password"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="password_confirmation">
                            Confirm Password
                        </label>

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Repeat your password"
                            required
                        >

                    </div>

                </div>


                <button type="submit" class="register-button">
                    Create FoodShare Account
                </button>

            </form>


            <div class="login-text">

                Already have an account?

                <a href="{{ route('login') }}">
                    Login here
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