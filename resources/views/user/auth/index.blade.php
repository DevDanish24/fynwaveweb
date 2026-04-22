<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"> <!-- meta setup --> <!-- [web:61] -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- [web:61] -->
  <title>Fynwave | Login</title> <!-- [web:61] -->
  <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet"> <!-- [web:61] -->
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/logos/fynwave-fav.png') }}" /> <!-- [web:61] -->

  <!-- Font Awesome 5 (solid + regular) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"> <!-- [web:99][web:100] -->

  <style>
  :root {
    --deep-blue: #2270B3;
    --light-blue: #69A1C9;
    --dark-gray: #474747;
    --white: #FEFEFE;
    --gradient: linear-gradient(135deg, var(--light-blue) 0%, var(--dark-gray) 100%);
    --btn-gradient: linear-gradient(90deg, var(--light-blue) 0%, var(--deep-blue) 100%);
    --bg-light: #f5f7fa;
    --text-gray: var(--dark-gray);
  } /* [web:61] */

  * { box-sizing: border-box; } /* [web:61] */

  html, body {
    height: 100%;
    font-family: 'Jost', sans-serif;
    margin: 0;
    padding: 0;
    background-color: var(--bg-light);
  } /* [web:61] */

  .login-wrapper {
    display: flex;
    min-height: 100%;
    align-items: center;
    justify-content: center;
    padding: 20px;
  } /* [web:61] */

  .login-container {
    display: flex;
    width: 100%;
    max-width: 1000px;
    min-height: 500px;
    background: var(--white);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
  } /* [web:61] */

  .login-left {
    flex: 1;
    background: var(--gradient);
    position: relative;
    color: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px;
    text-align: center;
  } /* [web:61] */

  .login-left::before {
    content: "";
    position: absolute;
    bottom: 0; left: 0;
    width: 100%; height: 150px;
    background: url("data:image/svg+xml,%3Csvg viewBox='0 0 500 150' preserveAspectRatio='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0.00,49.98 C150.00,150.00 349.91,-50.00 500.00,49.98 L500.00,150.00 L0.00,150.00 Z' fill='%23ffffff20'%3E%3C/path%3E%3C/svg%3E") no-repeat;
    background-size: cover;
  } /* [web:61] */

  .login-left-content { max-width: 400px; z-index: 1; padding: 10px; } /* [web:61] */

  .login-left h1 {
    font-size: clamp(1.5rem, 4vw, 2rem);
    font-weight: 700;
    margin-bottom: 1rem;
    line-height: 1.3;
  } /* [web:61] */

  .login-left p {
    opacity: 0.9;
    line-height: 1.5;
    font-size: clamp(0.9rem, 2vw, 1rem);
    margin: 0 auto;
  } /* [web:61] */

  .login-right {
    flex: 1;
    background: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px;
  } /* [web:61] */

  .login-card { width: 100%; max-width: 350px; text-align: center; } /* [web:61] */
  .login-logo { margin-bottom: clamp(20px, 6vw, 30px); } /* [web:61] */
  .login-logo img { width: clamp(140px, 40vw, 260px); height: auto; } /* [web:61] */

  .login-header { margin-bottom: clamp(15px, 3vw, 25px); } /* [web:61] */
  .login-header h3 { font-weight: 700; margin-bottom: 8px; color: var(--deep-blue); font-size: clamp(1.3rem, 3vw, 1.5rem); } /* [web:61] */
  .login-header p { font-size: clamp(0.85rem, 2vw, 0.95rem); color: var(--text-gray); margin: 0; line-height: 1.4; } /* [web:61] */

  .form-group { margin-bottom: 15px; position: relative; width: 100%; } /* [web:61] */

  .form-control {
    border-radius: 30px;
    padding: clamp(12px, 3vw, 14px) 44px clamp(12px, 3vw, 14px) 20px; /* room for icon */ /* [web:73] */
    border: 2px solid transparent;
    background: #eef2ff;
    font-size: clamp(0.9rem, 2vw, 1rem);
    width: 100%;
    transition: all 0.3s ease;
  } /* [web:73] */

  .form-control:focus {
    border-color: var(--light-blue);
    box-shadow: 0 0 0 3px rgba(34, 112, 179, 0.2);
    outline: none;
    background: var(--white);
  } /* [web:61] */

  /* Eye button "box" inside input */
  .password-wrap { position: relative; } /* [web:73] */
  .password-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    background: #eef2ff; /* make box visible */
    color: #2270B3;
    border-radius: 6px;
    cursor: pointer;
    z-index: 2;           /* above input */
    pointer-events: auto; /* clickable */
  } /* [web:73][web:83] */

  .password-toggle:focus { outline: 2px solid #69A1C9; outline-offset: 2px; } /* [web:61] */

  .btn-login {
    width: 100%;
    background: var(--btn-gradient);
    color: var(--white);
    padding: clamp(12px, 3vw, 14px);
    border: none;
    border-radius: 30px;
    font-weight: 600;
    font-size: clamp(0.95rem, 2vw, 1rem);
    transition: all 0.3s;
    cursor: pointer;
    margin-top: 5px;
  } /* [web:61] */

  .btn-login:hover {
    background: linear-gradient(90deg, var(--deep-blue), var(--dark-gray));
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(34, 112, 179, 0.3);
  } /* [web:61] */

  .login-footer { margin-top: clamp(15px, 3vw, 25px); font-size: clamp(0.85rem, 2vw, 0.9rem); } /* [web:61] */
  .login-footer a { color: #2270B3; font-weight: 500; text-decoration: none; transition: color 0.2s; } /* [web:61] */
  .login-footer a:hover { color: var(--light-blue); text-decoration: underline; } /* [web:61] */

  @media (max-width: 992px) {
    .login-container { flex-direction: column; }
    .login-left, .login-right { width: 100%; padding: 40px 25px; }
  } /* [web:61] */
  @media (max-width: 768px) {
    .login-wrapper { padding: 10px; }
    .login-left, .login-right { padding: 30px 20px; }
  } /* [web:61] */
  @media (max-width: 576px) {
    .login-container { border-radius: 0; min-height: 100vh; flex-direction: column; box-shadow: none; }
    .login-left, .login-right { padding: 30px 15px; }
  } /* [web:61] */
  </style>
</head>

<body>
<div class="login-wrapper">
  <div class="login-container">
    <div class="login-left">
      <div class="login-left-content">
        <h1>Welcome To Fynwave</h1> <!-- text content --> <!-- [web:61] -->
        <p>Fynwave is a B2B fintech platform engineered to streamline business transactions through offerings such as BBPS. The solution delivers secure, efficient, and frictionless financial operations, powered by advanced capabilities and next-gen integrations designed to drive operational scalability and long-term value.</p> <!-- [web:61] -->
      </div>
    </div>

    <div class="login-right">
      <div class="login-card">
        <div class="login-logo">
          <img src="{{ asset('assets/img/logos/fynwave-logo.png') }}" alt="Fynwave Logo" style="width:260px; height:auto;"> <!-- [web:61] -->
        </div>

        <div class="login-header">
          <h3>Welcome</h3> <!-- [web:61] -->
          <p>Login to your account to continue</p> <!-- [web:61] -->
        </div>

        @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li> <!-- server-side errors --> <!-- [web:61] -->
            @endforeach
          </ul>
        </div>
        @endif

        <form action="{{ route('customer.loginF') }}" method="POST">
          @csrf

          <div class="form-group">
            <input name="phone" type="text" id="phone" class="form-control" placeholder="Your phone number" required autocomplete="username"> <!-- [web:61] -->
          </div>

          <div class="form-group password-wrap">
            <input
              name="password"
              type="password"
              id="password"
              class="form-control"
              placeholder="Password"
              required
              autocomplete="current-password"
              spellcheck="false"
              aria-describedby="password-help"
            > <!-- accessible attributes --> <!-- [web:49][web:61] -->

            <button
              type="button"
              id="togglePassword"
              class="password-toggle"
              aria-label="Show password"
              aria-controls="password"
              aria-pressed="false"
              title="Show password"
            >
              <i id="eyeOpen" class="fas fa-eye" aria-hidden="true"></i>
              <i id="eyeClosed" class="fas fa-eye-slash" aria-hidden="true" style="display:none;"></i>
            </button> <!-- icon button box --> <!-- [web:96][web:98] -->

            <small id="password-help" class="sr-only">Toggle to show or hide your password.</small> <!-- [web:49] -->
          </div>

          <button type="submit" class="btn-login">LOG IN</button> <!-- [web:61] -->
        </form>

        <div class="login-footer">
          <a href="{{ route('password.request') }}">Forgot your password?</a><br> <!-- [web:61] -->
          Don't have an account? <a href="{{ route('/verfy-retailer.form') }}">Sign Up</a> <!-- [web:61] -->
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    const pwd = document.getElementById('password');
    const btn = document.getElementById('togglePassword');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    btn.addEventListener('click', function () {
      const show = pwd.type === 'password';
      pwd.type = show ? 'text' : 'password';
      btn.setAttribute('aria-pressed', String(show));
      btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      btn.setAttribute('title', show ? 'Hide password' : 'Show password');
      eyeOpen.style.display = show ? 'none' : '';
      eyeClosed.style.display = show ? '' : 'none';
      if (!show) pwd.focus();
    });
  })();
</script> <!-- accessible toggle --> <!-- [web:49] -->
</body>
</html>
