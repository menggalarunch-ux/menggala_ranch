<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | Menggala Ranch</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @keyframes slowZoom {
      0% { transform: scale(1); }
      100% { transform: scale(1.06); }
    }
    .image-animate {
      animation: slowZoom 18s ease-in-out infinite alternate;
    }
  </style>
</head>
<body class="min-h-screen md:h-screen md:overflow-hidden bg-gray-100 flex items-center justify-center p-4">
  <div class="max-w-7xl w-full max-h-[95vh] md:max-h-screen bg-white rounded-3xl shadow-2xl overflow-hidden ring-1 ring-gray-200 transition hover:shadow-[0_25px_60px_rgba(0,0,0,0.12)]">
    <div class="grid grid-cols-1 md:grid-cols-2 h-full">
      <!-- Left: Form -->
      <div class="p-6 sm:p-8 overflow-y-auto max-h-[95vh] md:max-h-screen">
        <div class="relative flex items-center justify-center mb-3 md:justify-start gap-4">
          <a href="{{ url('/') }}" class="absolute left-0 md:relative md:left-auto inline-flex items-center justify-center w-9 h-9 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition z-10" aria-label="Kembali">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
          </a>
          <h2 class="text-xl sm:text-2xl font-semibold text-gray-800 text-center md:text-left ml-12 md:ml-0">Menggala Ranch</h2>
        </div>

        <div class="flex justify-center mb-3">
          <img src="{{ asset('assets/logo2.png') }}" alt="Logo Menggala Ranch" class="w-20 h-20 object-contain rounded-full shadow-md" />
        </div>

        <p class="text-gray-600 text-sm mb-3">Selamat Datang, Silahkan Daftarkan akun Anda</p>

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

        <form action="{{ route('register.submit') }}" method="POST" class="space-y-3">
          @csrf
          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Nama</label>
            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Chris" required class="w-full rounded-md border border-gray-300 bg-white px-3 py-1.5 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
          </div>
          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="chris@gmail.com" required class="w-full rounded-md border border-gray-300 bg-white px-3 py-1.5 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
          </div>
          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">No. HP (Opsional)</label>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="081234567890" class="w-full rounded-md border border-gray-300 bg-white px-3 py-1.5 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
          </div>
          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Password</label>
            <div class="relative">
              <input id="password" type="password" name="password" required minlength="6" class="w-full rounded-md border border-gray-300 bg-white px-3 py-1.5 pr-10 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
              <button type="button" aria-label="Toggle password" class="absolute inset-y-0 right-2 flex items-center text-gray-400 hover:text-gray-600" data-toggle-target="password">
                <!-- Eye open -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 toggle-eye-open">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                </svg>
                <!-- Eye slash -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 toggle-eye-closed hidden">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 002.25 12s3.75 7.5 9.75 7.5c2.038 0 3.873-.583 5.393-1.49M6.228 6.228A10.45 10.45 0 0112 4.5c6 0 9.75 7.5 9.75 7.5a10.523 10.523 0 01-4.318 4.57M3 3l18 18" />
                </svg>
              </button>
            </div>
          </div>

          <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Konfirmasi Password</label>
            <div class="relative">
              <input id="password_confirmation" type="password" name="password_confirmation" required minlength="6" class="w-full rounded-md border border-gray-300 bg-white px-3 py-1.5 pr-10 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
              <button type="button" aria-label="Toggle confirm password" class="absolute inset-y-0 right-2 flex items-center text-gray-400 hover:text-gray-600" data-toggle-target="password_confirmation">
                <!-- Eye open -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 toggle-eye-open">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                </svg>
                <!-- Eye slash -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 toggle-eye-closed hidden">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 002.25 12s3.75 7.5 9.75 7.5c2.038 0 3.873-.583 5.393-1.49M6.228 6.228A10.45 10.45 0 0112 4.5c6 0 9.75 7.5 9.75 7.5a10.523 10.523 0 01-4.318 4.57M3 3l18 18" />
                </svg>
              </button>
            </div>
          </div>

          <div class="pt-1 text-center">
            <button type="submit" class="w-full inline-flex items-center justify-center rounded-md bg-green-600 px-3 py-2 text-white font-medium shadow hover:bg-green-700 active:translate-y-px transition transform hover:scale-[1.02]">Sign Up</button>
          </div>
        </form>

        <!-- Divider -->
        <div class="relative my-4">
          <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-300"></div>
          </div>
          <div class="relative flex justify-center text-xs">
            <span class="px-2 bg-white text-gray-500">atau</span>
          </div>
        </div>

        <!-- Google Sign-Up Button -->
        <div class="pt-1">
          <a href="{{ route('auth.google') }}" class="w-full inline-flex items-center justify-center gap-2 rounded-md border-2 border-gray-300 bg-white px-3 py-2 text-gray-700 font-medium shadow-sm hover:bg-gray-50 hover:border-gray-400 active:translate-y-px transition transform hover:scale-[1.02]">
            <svg class="w-5 h-5" viewBox="0 0 24 24">
              <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
              <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
              <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
              <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            <span>Daftar dengan Google</span>
          </a>
        </div>

        <div class="mt-3 text-xs text-gray-700 text-center">Sudah punya akun? <a href="{{ url('/login') }}" class="text-green-600 hover:text-green-700">klik disini</a></div>
      </div>

      <!-- Right: Image -->
      <div class="hidden md:block relative md:h-full md:overflow-hidden">
        <img src="{{ asset('assets/register.png') }}" alt="Menggala Ranch" class="h-full w-full object-cover image-animate" />
        <div class="absolute inset-0 rounded-l-3xl pointer-events-none" style="background: linear-gradient(to left, rgba(0,0,0,0.25), rgba(0,0,0,0));"></div>
      </div>
    </div>
  </div>
</body>
<script src="{{ asset('js/auth.js') }}"></script>
<script>
  // Verify Tailwind is loaded
  window.addEventListener('load', function() {
    if (typeof tailwind !== 'undefined') {
      console.log('Tailwind CSS loaded successfully');
      // tailwind.refresh() tidak tersedia di CDN version
    } else {
      console.error('Tailwind CSS failed to load');
    }
  });
</script>
</html>
