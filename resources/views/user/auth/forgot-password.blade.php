<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | FynWave</title>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/logos/fynwave-fav.png') }}"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-blue: #2270B3;
            --light-blue: #69A1C9;
            --dark-gray: #474747;
            --black: #000000;
            --white: #FEFEFE;

            --gradient: linear-gradient(135deg, var(--light-blue) 0%, var(--dark-gray) 100%);
            --btn-gradient: linear-gradient(90deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            --bg-light: #f5f7fa;
            --text-gray: var(--dark-gray);
            --error-color: var(--primary-blue);
            --success-color: var(--primary-blue);
        }

        * {
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            font-family: 'Jost', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-light);
        }

        .login-wrapper {
            display: flex;
            min-height: 100%;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            display: flex;
            width: 100%;
            max-width: 1000px;
            min-height: 500px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        /* Left Side */
        .login-left {
            flex: 1;
            background: var(--gradient);
            position: relative;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            text-align: center;
        }

        .login-left::before {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 150px;
            background: url("data:image/svg+xml,%3Csvg viewBox='0 0 500 150' preserveAspectRatio='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0.00,49.98 C150.00,150.00 349.91,-50.00 500.00,49.98 L500.00,150.00 L0.00,150.00 Z' fill='%23ffffff20'%3E%3C/path%3E%3C/svg%3E") no-repeat;
            background-size: cover;
        }

        .login-left-content {
            max-width: 400px;
            z-index: 2;
            padding: 10px;
        }

        .login-left h1 {
            font-size: clamp(1.5rem, 4vw, 2rem);
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .login-left p {
            opacity: 0.9;
            line-height: 1.5;
            font-size: clamp(0.9rem, 2vw, 1rem);
            margin: 0 auto;
        }

        /* Right Side */
        .login-right {
            flex: 1;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .login-card {
            width: 100%;
            max-width: 350px;
            text-align: center;
        }

        .login-logo {
            margin-bottom: clamp(15px, 3vw, 25px);
        }

        .login-logo img {
            width: clamp(180px, 25vw, 260px);
            height: auto;
        }

        .login-header {
            margin-bottom: clamp(15px, 3vw, 25px);
        }

        .login-header h3 {
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--primary-blue);
            font-size: clamp(1.3rem, 3vw, 1.5rem);
        }

        .login-header p {
            font-size: clamp(0.85rem, 2vw, 0.95rem);
            color: var(--text-gray);
            margin: 0;
            line-height: 1.4;
        }

        .form-group {
            margin-bottom: 15px;
            position: relative;
            width: 100%;
        }

        .form-control {
            border-radius: 30px;
            padding: clamp(12px, 3vw, 14px) 20px;
            border: 2px solid #ddd;
            font-size: clamp(0.9rem, 2vw, 1rem);
            width: 100%;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(34, 112, 179, 0.2);
            outline: none;
            background: white;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-blue);
        }

        .btn-login {
            width: 100%;
            background: var(--btn-gradient);
            color: white;
            padding: clamp(12px, 3vw, 14px);
            border: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: clamp(0.95rem, 2vw, 1rem);
            transition: all 0.3s;
            cursor: pointer;
            margin-top: 5px;
            box-shadow: 0 4px 10px rgba(34, 112, 179, 0.2);
        }

        .btn-login:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            background: linear-gradient(90deg, var(--light-blue), var(--primary-blue));
            box-shadow: 0 5px 15px rgba(34, 112, 179, 0.3);
        }

        .login-footer {
            margin-top: clamp(15px, 3vw, 25px);
            font-size: clamp(0.85rem, 2vw, 0.9rem);
        }

        .login-footer a {
            color: var(--primary-blue);
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s;
        }

        .login-footer a:hover {
            color: var(--light-blue);
            text-decoration: underline;
        }

        /* Messages */
        .error-container {
            background: #fee2e2;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #b91c1c;
        }

        .error-list {
            margin: 0;
            padding-left: 1rem;
            color: #b91c1c;
            list-style-type: none;
            font-size: 0.85rem;
        }

        .error-message {
            color: #b91c1c;
            font-size: 0.8rem;
            margin-top: 0.5rem;
            display: block;
            padding-left: 1.5rem;
            text-align: left;
        }

        .success-message {
            background: #e0ebff;
            color: var(--primary-blue);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary-blue);
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 0.9rem;
            text-align: left;
        }

        .success-message i {
            font-size: 1.1rem;
        }

        /* Responsive Layout */
        @media (max-width: 992px) {
            .login-container {
                flex-direction: column;
                height: auto;
                min-height: auto;
                margin: 0;
            }

            .login-left, .login-right {
                flex: none;
                width: 100%;
                padding: 40px 25px;
            }
        }

        @media (max-width: 576px) {
            .login-wrapper {
                display: block;
                padding: 0;
            }

            .login-container {
                border-radius: 0;
                min-height: 100vh;
                flex-direction: column;
                box-shadow: none;
            }

            .login-left, .login-right {
                padding: 30px 15px;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-container">
        <!-- Left -->
        <div class="login-left">
            <div class="login-left-content">
                <h1>Welcome To FynWave</h1>
                <p>Fynwave is a B2B fintech platform engineered to streamline business transactions through offerings such as BBPS. The solution delivers secure, efficient, and frictionless financial operations, powered by advanced capabilities and next-gen integrations designed to drive operational scalability and long-term value.</p>
            </div>
        </div>

        <!-- Right -->
        <div class="login-right">
            <div class="login-card">
                <div class="login-logo">
                    <a href="{{ route('password.request') }}">
                        <img src="{{ asset('assets/img/logos/fynwave-logo.png') }}" alt="FynWave Logo">
                    </a>
                </div>

                <div class="login-header">
                    <h3>Recover Your Password</h3>
                    <p>Enter your details to reset your password</p>
                </div>

                @if (session('status'))
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="error-container">
                        <ul class="error-list">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <input type="text" name="mobile" id="mobile" class="form-control" 
                               placeholder="Your registered phone number" 
                               value="{{ old('mobile') }}" required>
                        <i class="input-icon fas fa-mobile-alt"></i>
                        @error('mobile')
                            <span class="error-message">
                                <i class="fas fa-exclamation-circle" style="margin-right: 5px;"></i>{{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <input type="email" name="email" id="email" class="form-control" 
                               placeholder="Your registered email" 
                               value="{{ old('email') }}" required>
                        <i class="input-icon fas fa-envelope"></i>
                        @error('email')
                            <span class="error-message">
                                <i class="fas fa-exclamation-circle" style="margin-right: 5px;"></i>{{ $message }}
                            </span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="fas fa-paper-plane" style="margin-right: 8px;"></i> Send Reset Link
                    </button>
                </form>

                <div class="login-footer">
                    Remember your password? <a href="{{ route('customer.login') }}">Login here</a>
                    <br>
                    Don’t have an account? <a href="{{ route('/verfy-retailer.form') }}">Sign Up</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const firstInput = document.querySelector('input');
        if (firstInput) firstInput.focus();
    });
</script>
</body>
</html>
