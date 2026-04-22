



<!DOCTYPE html>
<html lang="en">
<head>
    <title>Fynwave Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
   <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/logos/fynwave-fav.png') }}"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

   <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/logos/fynwave-logo.png') }}">
 <style>
    :root {
      --blue-dark: #2270B3;
      --blue-light: #69A1C9;
      --gray-dark: #474747;
      --white: #FEFEFE;
      --black: #000000;
      --red: #FF1A1A;
      --gradient: linear-gradient(135deg, var(--blue-dark), var(--blue-light));
      --btn-gradient: linear-gradient(90deg, var(--blue-dark), var(--blue-light));
      --bg-light: #f7f9fb;
      --text-gray: var(--gray-dark);
      --text-dark: var(--blue-dark);
      --input-focus: rgba(34, 112, 179, 0.15);
    }

    body, html {
      height: 100%;
      font-family: 'Jost', sans-serif;
      margin: 0;
      padding: 0;
      color: var(--text-dark);
      background-color: var(--white);
    }

    .container-fluid {
      overflow: hidden;
    }

    .row {
      min-height: 100vh;
    }

    /* Left Section */
    .bg-img {
      background: var(--gradient);
      color: var(--white);
      display: flex;
      align-items: center;
      padding: 3rem;
      position: relative;
    }

    .bg-img::before {
      content: "";
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 150px;
      background: url("data:image/svg+xml,%3Csvg viewBox='0 0 500 150' preserveAspectRatio='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0.00,49.98 C150.00,150.00 349.91,-50.00 500.00,49.98 L500.00,150.00 L0.00,150.00 Z' fill='%23ffffff20'%3E%3C/path%3E%3C/svg%3E") no-repeat;
      background-size: cover;
    }

    .bg-img-inner {
      max-width: 600px;
      z-index: 2;
    }

    .bg-img-inner h1 {
      font-weight: 800;
      font-size: clamp(1.8rem, 4vw, 2.5rem);
      margin-bottom: 1.5rem;
      line-height: 1.3;
    }

    .bg-img-inner p {
      font-size: 1.1rem;
      opacity: 0.95;
      line-height: 1.7;
    }

    /* Right Section */
    .form-info {
      background-color: var(--bg-light);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem;
    }

    .form-section {
      width: 100%;
      max-width: 550px;
      background: var(--white);
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    }

    .form-section .logo {
      text-align: center;
      margin-bottom: 0.8rem;
    }

    .form-section .logo img {
      width: 260px;
      height: auto;
      transition: transform 0.3s ease;
    }

    .form-section .logo:hover img {
      transform: scale(1.05);
    }

    .form-section h3 {
      color: var(--blue-dark);
      margin-bottom: 0.8rem;
      font-weight: 700;
      font-size: 1.8rem;
      text-align: center;
      position: relative;
      padding-bottom: 10px;
    }

    .form-section h3::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 3px;
      background: var(--btn-gradient);
      border-radius: 3px;
    }

    .form-box {
      margin-bottom: 1.2rem;
    }

    .form-label {
      display: flex;
      align-items: center;
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: var(--text-dark);
      font-size: 0.95rem;
    }

    .form-label .input-icon {
      margin-right: 0.75rem;
      color: var(--blue-dark);
      font-size: 0.9rem;
      width: 16px;
      text-align: center;
    }

    .form-control {
      width: 90%;
      padding: 0.9rem 1rem;
      border: 1px solid #e2e8f0;
      border-radius: 40px;
      font-size: 0.95rem;
      transition: all 0.3s;
      background-color: white;
    }

    .form-control:focus {
      border-color: var(--blue-dark);
      box-shadow: 0 0 0 3px var(--input-focus);
      outline: none;
    }

    .btn-theme {
      width: 100%;
      background: var(--btn-gradient);
      color: white;
      padding: 1rem;
      font-weight: 600;
      font-size: 1rem;
      border: none;
      border-radius: 8px;
      transition: all 0.3s;
      cursor: pointer;
      margin-top: 0.5rem;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 6px rgba(34, 112, 179, 0.3);
    }

    .btn-theme:hover {
      filter: brightness(1.1);
      transform: translateY(-2px);
      background: linear-gradient(90deg, var(--blue-light), var(--blue-dark));
      box-shadow: 0 7px 14px rgba(34, 112, 179, 0.4);
    }

    .text-danger {
      color: var(--red);
      font-size: 0.85rem;
      margin-top: 0.3rem;
      display: block;
    }

    .required-star {
      color: var(--red);
      margin-left: 3px;
    }

    .login-link {
      text-align: center;
      margin-top: 1.5rem;
      font-size: 0.95rem;
    }

    .login-link a {
      color: var(--blue-light);
      font-weight: 600;
      text-decoration: none;
      transition: color 0.2s;
    }

    .login-link a:hover {
      color: var(--blue-dark);
      text-decoration: underline;
    }

    /* Responsive Adjustments */
    @media (max-width: 991px) {
      .row {
        flex-direction: column;
      }
      .bg-img, .form-info {
        padding: 3rem 2rem;
      }
      .bg-img-inner {
        text-align: center;
        margin-bottom: 2rem;
      }
    }

    @media (max-width: 575px) {
      .form-section {
        box-shadow: none;
        background: transparent;
        padding: 1.5rem;
      }
    }
  </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">
        <!-- Left -->
        <div class="col-lg-6 bg-img">
            <div class="bg-img-inner">
                <h1>Welcome To Fynwave</h1>
                <p>Fynwave is a B2B fintech platform engineered to streamline business transactions through offerings such as BBPS. The solution delivers secure, efficient, and frictionless financial operations, powered by advanced capabilities and next-gen integrations designed to drive operational scalability and long-term value.</p>
            </div>
        </div>

        <!-- Right -->
        <div class="col-lg-6 form-info">
            <div class="form-section">
                <div class="form-section-innner">
                    <div class="logo">
                        <a href="{{ route('/verfy-retailer.form') }}">
               <img src="{{ asset('assets/img/logos/fynwave-logo.png') }}" alt="Fynwave Logo" style="width:260px; height:auto;">
                        </a>
                    </div>

                    <h3>Personal Information</h3>

                    <form action="{{ route('admin.client.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-box">
                            <label class="form-label">
                                <i class="input-icon fas fa-user"></i>
                                Name <span class="required-star">*</span>
                            </label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                        </div>

                        <div class="form-box">
                            <label class="form-label">
                                <i class="input-icon fas fa-store"></i>
                                Shop Name <span class="required-star">*</span>
                            </label>
                            <input type="text" name="shop_name" class="form-control" placeholder="Enter your shop name" required>
                        </div>

                        <div class="form-box">
                            <label class="form-label">
                                <i class="input-icon fas fa-envelope"></i>
                                Email <span class="required-star">*</span>
                            </label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
                        </div>

                        <div class="form-box">
                            <label class="form-label">
                                <i class="input-icon fas fa-map-marker-alt"></i>
                                State <span class="required-star">*</span>
                            </label>
                            <input type="text" name="state" class="form-control" placeholder="Enter your state" required>
                        </div>

                        <div class="form-box">
                            <label class="form-label">
                                <i class="input-icon fas fa-mobile-alt"></i>
                                Mobile Number <span class="required-star">*</span>
                            </label>
                            <input type="text" name="mobile" class="form-control" placeholder="Enter 10-digit mobile number" maxlength="10" required>
                        </div>

                        <div class="form-box">
                            <label class="form-label">
                                <i class="input-icon fas fa-map-pin"></i>
                                Pin Code <span class="required-star">*</span>
                            </label>
                            <input type="text" name="pincode" class="form-control" placeholder="Enter your pincode" required>
                        </div>

                        <div class="form-box">
                            <label class="form-label">
                                <i class="input-icon fas fa-city"></i>
                                City <span class="required-star">*</span>
                            </label>
                            <input type="text" name="city" class="form-control" placeholder="Enter your city" required>
                        </div>

                        <div class="form-box">
                            <label class="form-label">
                                <i class="input-icon fas fa-question-circle"></i>
                                Enquiry For <span class="required-star">*</span>
                            </label>
                            <input type="text" name="enquiry_for" class="form-control" placeholder="Enter your enquiry purpose" required>
                        </div>

                        <!-- Hidden fields -->
                        <input type="number" hidden value="0" name="balance">
                        <input type="text" hidden value="Retailer" name="role">

                        <div class="form-box">
                            <button type="submit" class="btn-theme">
                                <i class="fas fa-paper-plane" style="margin-right: 8px;"></i> SUBMIT APPLICATION
                            </button>
                        </div>

                        <div class="login-link">
                            Already have an account? <a href="{{ route('customer.login') }}">Login here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS libraries -->
<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>