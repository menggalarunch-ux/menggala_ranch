<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | Menggala Ranch</title>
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
          <h2 class="text-3xl font-bold text-gray-800 mb-1">Daftar</h2>
        </div>

        <!-- Desktop: Header -->
        <div class="hidden lg:flex lg:items-center lg:justify-start mb-6 gap-8">
          <a href="{{ url('/') }}" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition z-10" aria-label="Kembali">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
          </a>
          <h2 class="text-2xl font-semibold text-gray-800 flex items-center">Daftar</h2>
        </div>

        @if(session('error'))
          <div class="mb-3 p-2 bg-red-100 border border-red-400 text-red-700 rounded text-xs">
            {{ session('error') }}
          </div>
        @endif

        @if($errors->any())
          <div class="mb-3 p-2 bg-red-100 border border-red-400 text-red-700 rounded text-xs">
            <ul>
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @if(session('success'))
          <div class="mb-3 p-2 bg-emerald-100 border border-emerald-400 text-emerald-700 rounded text-xs">
            {{ session('success') }}
          </div>
        @endif

        <!-- Form Customer -->
        <form action="{{ route('register.submit') }}" method="POST" class="space-y-5 lg:space-y-4">
          @csrf
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2 lg:mb-2">Nama Lengkap</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
              </div>
              <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama Lengkap" required class="w-full rounded-lg border border-gray-300 bg-white pl-10 pr-4 py-3 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-sm" />
            </div>
          </div>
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
            <label class="block text-sm font-medium text-gray-700 mb-2 lg:mb-2">No. HP (Opsional)</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
              </div>
              <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="081234567890" class="w-full rounded-lg border border-gray-300 bg-white pl-10 pr-4 py-3 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-sm" />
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
              <input id="password" type="password" name="password" required minlength="6" placeholder="Password" class="w-full rounded-lg border border-gray-300 bg-white pl-10 pr-12 py-3 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-sm" />
              <button type="button" data-toggle-target="password" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition" aria-label="Tampilkan password">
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

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2 lg:mb-2">Konfirmasi Password</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </div>
              <input id="password_confirmation" type="password" name="password_confirmation" required minlength="6" placeholder="Konfirmasi Password" class="w-full rounded-lg border border-gray-300 bg-white pl-10 pr-12 py-3 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition text-sm" />
              <button type="button" data-toggle-target="password_confirmation" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition" aria-label="Tampilkan password">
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
            <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-3.5 text-white font-semibold shadow-md hover:bg-emerald-700 active:translate-y-px transition transform hover:scale-[1.01] text-base">Daftar</button>
          </div>
        </form>

        <div class="mt-6 text-sm text-gray-600 text-center">Sudah punya akun? <a href="{{ url('/login') }}" class="text-emerald-600 hover:text-emerald-700 font-medium">Masuk</a></div>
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
