<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | Menggala Ranch</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 lg:bg-white">
  <div class="grid grid-cols-1 lg:grid-cols-2 min-h-screen">
    <!-- Left: Form -->
    <div class="p-6 sm:p-8 md:p-10 lg:p-10 overflow-y-auto bg-white lg:bg-white min-h-screen lg:min-h-0 lg:flex lg:items-center lg:justify-center relative">
      <div class="w-full max-w-sm sm:max-w-md lg:mx-auto">
        <!-- Mobile: Logo at Top -->
        <div class="flex flex-col items-center mb-8 lg:hidden pt-4">
          <a href="{{ url('/') }}" class="absolute top-6 left-6 inline-flex items-center justify-center w-9 h-9 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition z-10" aria-label="Kembali">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
          </a>
          <div class="mb-6">
            <img src="{{ asset('assets/logo2.png') }}" alt="Logo Menggala Ranch" class="w-24 h-24 object-contain" />
          </div>
          <h2 class="text-3xl font-bold text-gray-800 mb-1">Masuk</h2>
        </div>

        <!-- Desktop: Header -->
        <div class="hidden lg:flex lg:items-center lg:justify-start mb-6 gap-8">
          <a href="{{ url('/') }}" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition z-10" aria-label="Kembali">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
          </a>
          <h2 class="text-2xl font-semibold text-gray-800 flex items-center">Masuk</h2>
        </div>

        @if(session('error'))
          <div class="mb-3 p-2 bg-red-100 border border-red-400 text-red-700 rounded text-xs">
            {{ session('error') }}
          </div>
        @endif

        @if(session('success'))
          <div class="mb-3 p-2 bg-emerald-100 border border-emerald-400 text-emerald-700 rounded text-xs">
            {{ session('success') }}
          </div>
        @endif

        <!-- Form Customer -->
        <form id="form-customer" action="{{ route('login.customer') }}" method="POST" class="space-y-5 lg:space-y-4">
          @csrf
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2 lg:mb-2">Email</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
              </div>
              <input type="email" name="email" value="{{ old('email') }}" placeholder="Email ID" required class="w-full rounded-lg border border-gray-300 bg-white pl-10 pr-4 py-3 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-sm" />
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2 lg:mb-2">Password</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </div>
              <input id="password-customer" type="password" name="password" required placeholder="Password" class="w-full rounded-lg border border-gray-300 bg-white pl-10 pr-12 py-3 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-sm" />
              <button type="button" data-toggle-target="password-customer" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition" aria-label="Tampilkan password">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 toggle-eye-open">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-5 h-5 toggle-eye-closed hidden">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 002.25 12s3.75 7.5 9.75 7.5c2.038 0 3.873-.583 5.393-1.49M6.228 6.228A10.45 10.45 0 0112 4.5c6 0 9.75 7.5 9.75 7.5a10.523 10.523 0 01-4.318 4.57M3 3l18 18" />
                </svg>
              </button>
            </div>
          </div>

          <div class="pt-1">
            <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-3.5 text-white font-semibold shadow-md hover:bg-emerald-700 active:translate-y-px transition transform hover:scale-[1.01] text-base">Login</button>
          </div>
        </form>

        <!-- Divider -->
        <div class="relative my-6 lg:my-6">
          <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-200"></div>
          </div>
          <div class="relative flex justify-center">
            <span class="px-4 bg-white text-sm text-gray-500 font-medium">OR</span>
          </div>
        </div>

        <!-- Google Sign-In Button -->
        <div>
          <a href="{{ route('auth.google') }}" class="w-full inline-flex items-center justify-center gap-3 rounded-lg border-2 border-gray-200 bg-white px-4 py-3 text-gray-700 font-medium shadow-sm hover:bg-gray-50 hover:border-gray-300 active:translate-y-px transition transform hover:scale-[1.01] text-sm">
            <svg class="w-5 h-5" viewBox="0 0 24 24">
              <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
              <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
              <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
              <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            <span>Masuk dengan Google</span>
          </a>
        </div>

        <div class="mt-6 text-sm text-gray-600 text-center">Belum punya akun? <a href="{{ url('/register') }}" class="text-emerald-600 hover:text-emerald-700 font-medium">Daftar</a></div>
      </div>
    </div>

    <!-- Right: Logo Section -->
    <div class="hidden lg:flex items-center justify-center h-full bg-emerald-600 relative min-h-[400px]">
      <img src="{{ asset('assets/logo2.png') }}" alt="Logo Menggala Ranch" class="w-80 h-80 lg:w-96 lg:h-96 xl:w-[28rem] xl:h-[28rem] object-contain brightness-0 invert" />
    </div>
  </div>

  <script src="{{ asset('js/auth.js') }}"></script>
  <script>
    // Verify Tailwind is loaded
    window.addEventListener('load', function() {
      if (typeof tailwind !== 'undefined') {
        console.log('Tailwind CSS loaded successfully');
      } else {
        console.error('Tailwind CSS failed to load');
      }
    });
  </script>
</body>
</html>
