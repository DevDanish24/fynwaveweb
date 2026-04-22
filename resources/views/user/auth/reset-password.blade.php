<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Password Reset | FynWave</title>
  <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="shortcut icon" href="{{ asset('assets/img/logos/fynwave-fav.png') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/logos/fynwave-fav.png') }}"/>

  <style>
    :root {
      --primary-dark: #2270B3;
      --primary-light: #69A1C9;
      --gray-dark: #474747;
      --black: #000000;
      --white: #FEFEFE;

      --gradient: linear-gradient(135deg, var(--primary-light), var(--gray-dark));
      --btn-gradient: linear-gradient(90deg, var(--primary-dark), var(--primary-light));
      --bg-light: #f5f7fa;
      --text-dark: var(--gray-dark);
      --text-gray: #6b7280;
      --error-color: #b91c1c;
      --success-color: #15803d;
      --input-focus: rgba(34, 112, 179, 0.25);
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
      background: var(--white);
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    /* Left side */
    .login-left {
      flex: 1;
      background: var(--gradient);
      color: var(--white);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px;
      text-align: center;
      position: relative;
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
    }

    /* Right side */
    .login-right {
      flex: 1;
      background: var(--white);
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
      width: clamp(120px, 25vw, 260px);
      height: auto;
    }

    .login-header h3 {
      font-weight: 700;
      color: var(--primary-dark);
      margin-bottom: 8px;
      font-size: clamp(1.3rem, 3vw, 1.5rem);
    }

    .login-header p {
      font-size: clamp(0.85rem, 2vw, 0.95rem);
      color: var(--text-gray);
    }

    .form-group {
      margin-bottom: 15px;
      position: relative;
    }

    .form-control {
      border-radius: 30px;
      padding: 14px 20px;
      border: 2px solid transparent;
      background: #f0f4ff;
      font-size: 1rem;
      width: 100%;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: var(--primary-light);
      box-shadow: 0 0 0 3px var(--input-focus);
      outline: none;
      background: white;
    }

    .password-toggle {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-gray);
      cursor: pointer;
    }

    .password-toggle:hover {
      color: var(--primary-dark);
    }

    .btn-login {
      width: 100%;
      background: var(--btn-gradient);
      color: white;
      padding: 14px;
      border: none;
      border-radius: 30px;
      font-weight: 600;
      font-size: 1rem;
      transition: all 0.3s;
      cursor: pointer;
      margin-top: 10px;
      box-shadow: 0 4px 6px rgba(34, 112, 179, 0.2);
    }

    .btn-login:hover {
      transform: translateY(-2px);
      filter: brightness(1.1);
      background: linear-gradient(90deg, var(--primary-light), var(--primary-dark));
      box-shadow: 0 5px 15px rgba(34, 112, 179, 0.3);
    }

    .login-footer {
      margin-top: 20px;
      font-size: 0.9rem;
    }

    .login-footer a {
      color: var(--primary-dark);
      font-weight: 500;
      text-decoration: none;
    }

    .login-footer a:hover {
      color: var(--primary-light);
      text-decoration: underline;
    }

    /* Responsive layout */
    @media (max-width: 992px) {
      .login-container {
        flex-direction: column;
      }

      .login-left, .login-right {
        width: 100%;
        padding: 40px 25px;
      }
    }

    @media (max-width: 576px) {
      .login-container {
        border-radius: 0;
        box-shadow: none;
      }
    }
  </style>
</head>

<body>
  <div class="login-wrapper">
    <div class="login-container">
      <!-- Left side -->
      <div class="login-left">
        <div class="login-left-content">
          <h1>Reset Your Password</h1>
          <p>FynWave helps you securely reset your password and get back to managing your financial insights effortlessly.</p>
        </div>
      </div>

      <!-- Right side -->
      <div class="login-right">
        <div class="login-card">
          <div class="login-logo">
            <img src="{{ asset('assets/img/logos/fynwave-logo.png') }}" alt="FynWave Logo">
          </div>

          <div class="login-header">
            <h3>Create New Password</h3>
            <p>Enter and confirm your new password below</p>
          </div>

          @if($errors->any())
            <div class="error-container">
              <ul class="error-list">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="mobile" value="{{ $mobile }}">

            <div class="form-group">
              <input type="password" id="password" name="password" class="form-control" placeholder="New Password" required>
              <span class="password-toggle" onclick="togglePassword('password')"><i class="far fa-eye"></i></span>
            </div>

            <div class="form-group">
              <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
              <span class="password-toggle" onclick="togglePassword('password_confirmation')"><i class="far fa-eye"></i></span>
            </div>

            <button type="submit" class="btn-login">RESET PASSWORD</button>
          </form>

          <div class="login-footer">
            Remember your password? <a href="{{ route('customer.login') }}">Login here</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    function togglePassword(fieldId) {
      const field = document.getElementById(fieldId);
      const icon = field.nextElementSibling.querySelector('i');
      if (field.type === 'password') {
        field.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        field.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
      }
    }
  </script>
</body>
</html>
