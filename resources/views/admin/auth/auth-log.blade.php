<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login | Fynwave</title>

  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/logos/fynwave-fav.png') }}" />

  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    body {
      background: linear-gradient(135deg, #0096FF, #69A1C9);
      animation: gradientBG 8s ease-in-out infinite alternate;
    }
    @keyframes gradientBG {
      0%   { background: linear-gradient(135deg, #385d77, #0096FF); }
      100% { background: linear-gradient(135deg, #0096FF, #385d77); }
    }
    .button {
      background: linear-gradient(90deg, #0096FF, #385d77);
      transition: background 0.3s ease;
    }
    .button:hover {
      background: linear-gradient(90deg, #69A1C9, #0096FF);
    }
    label, h1 { color: #0096FF; }
    input:focus {
      border-color: #008000;
      outline: none;
      box-shadow: 0 0 0 2px rgba(0, 128, 0, 0.2);
    }
    a { color: #008000; font-weight: 600; }
    a:hover { color: #0096FF; }
  </style>
</head>

<body class="flex items-center justify-center min-h-screen">
  <div class="bg-white p-6 rounded-lg shadow-2xl max-w-lg w-full">
    <img
      src="{{ asset('assets/img/logos/fynwave-logo.png') }}"
      class="h-20 mx-auto mb-4"
      alt="Fynwave Logo"
    />

    @if($errors->any())
      <div class="bg-red-500 text-white p-4 rounded mb-4">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="space-y-6">
      @csrf
      <h1 class="text-center text-3xl font-bold text-gray-800">Admin Login</h1>

      <div>
        <label for="email" class="block text-sm font-medium">Email</label>
        <input
          id="email"
          type="email"
          name="email"
          class="w-full p-2 border rounded focus:ring-2 focus:ring-blue-500"
          placeholder="Your Email"
          required
          autocomplete="username"
        />
      </div>

      <div>
        <label for="password" class="block text-sm font-medium">Password</label>

        <div class="relative">
          <input
            id="password"
            type="password"
            name="password"
            class="w-full p-2 pr-10 border rounded focus:ring-2 focus:ring-blue-500"
            placeholder="Your Password"
            required
            autocomplete="current-password"
            spellcheck="false"
          />

          <button
            type="button"
            id="togglePassword"
            class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-gray-700 focus:outline-none"
            aria-label="Show password"
            aria-controls="password"
            aria-pressed="false"
          >
            <!-- eye (show) -->
            <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M2.036 12.322a1.012 1.012 0 010-.644C3.423 7.51 7.36 5 12 5c4.64 0 8.577 2.51 9.964 6.678.07.21.07.434 0 .644C20.577 16.49 16.64 19 12 19c-4.64 0-8.577-2.51-9.964-6.678z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <!-- eye-off (hide), hidden initially -->
            <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.64 0-8.577-2.51-9.964-6.678a1.012 1.012 0 010-.644A10.058 10.058 0 015.7 6.7M9.88 9.88A3 3 0 1114.12 14.12M3 3l18 18" />
            </svg>
          </button>
        </div>
      </div>

      <div class="text-center">
        <button type="submit" class="w-full button text-white py-3 rounded-md font-bold">
          Log In
        </button>
      </div>

      <div class="text-center mt-3">
        <a href="{{ route('admin.pass') }}" class="text-blue-500">Forgot Password?</a>
      </div>
    </form>
  </div>

  <script>
    (function () {
      const pwd = document.getElementById('password');
      const btn = document.getElementById('togglePassword');
      const eyeOpen = document.getElementById('eyeOpen');
      const eyeClosed = document.getElementById('eyeClosed');

      btn.addEventListener('click', function () {
        const isHidden = pwd.type === 'password';
        pwd.type = isHidden ? 'text' : 'password';
        btn.setAttribute('aria-pressed', String(isHidden));
        btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        eyeOpen.classList.toggle('hidden', !isHidden);
        eyeClosed.classList.toggle('hidden', isHidden);
        if (!isHidden) pwd.focus();
      });
    })();
  </script>
</body>
</html>
