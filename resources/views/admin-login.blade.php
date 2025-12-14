<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login | Menggala Ranch</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">
  <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden ring-1 ring-slate-200 transition hover:shadow-[0_25px_60px_rgba(0,0,0,0.12)]">
    <div class="grid grid-cols-1 md:grid-cols-2">
      <!-- Left: Form Panel -->
      <div class="p-6 sm:p-10">
        <p class="text-sm font-medium text-emerald-600 mb-2">Admin Login</p>
        <h3 class="text-2xl font-semibold text-slate-900 mb-6">Masuk untuk mulai mengelola</h3>

        @if(session('error'))
          <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 rounded-xl">
            {{ session('error') }}
          </div>
        @endif

        @if(session('success'))
          <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl">
            {{ session('success') }}
          </div>
        @endif

        <form action="{{ route('login.admin') }}" method="POST" class="space-y-5">
          @csrf
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Username</label>
            <input type="text" name="username" value="{{ old('username') }}" placeholder="admin" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition" />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
            <div class="relative">
              <input id="password-admin" type="password" name="password" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 pr-12 text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition" />
              <button type="button" data-toggle-target="password-admin" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition" aria-label="Tampilkan password">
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
          <div class="flex items-center gap-2 text-sm text-slate-500">
            <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
            Mode aman aktif
          </div>
          <button type="submit" class="w-full inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-emerald-500 via-emerald-600 to-blue-600 px-4 py-3 text-white font-semibold shadow-lg shadow-emerald-500/40 hover:shadow-emerald-500/60 active:translate-y-px transition transform hover:scale-[1.01]">Masuk Dashboard Admin</button>
        </form>
      </div>

      <!-- Right: Info Panel -->
      <div class="hidden md:flex relative bg-gradient-to-br from-white via-emerald-50 to-blue-50 p-10 flex-col justify-center">
        <div class="absolute inset-0 pointer-events-none opacity-80">
          <div class="w-48 h-48 bg-emerald-100 blur-[140px] absolute -top-10 right-0"></div>
          <div class="w-56 h-56 bg-blue-100 blur-[140px] absolute bottom-0 left-4"></div>
        </div>

        <div class="relative">
          <div class="flex items-center gap-3 mb-8">
            <img src="{{ asset('assets/logo2.png') }}" alt="Logo Menggala Ranch" class="w-14 h-14 rounded-2xl border border-white/70 shadow-lg" />
            <div>
              <p class="text-sm uppercase tracking-[0.4em] text-emerald-700">Admin Portal</p>
              <h1 class="text-2xl font-semibold text-slate-800">Menggala Ranch</h1>
            </div>
          </div>

          <div class="space-y-5 text-slate-700">
            <p class="text-xs uppercase tracking-[0.6em] text-emerald-600/80">Manajemen internal</p>
            <h2 class="text-3xl font-bold leading-tight text-slate-900">Selamat datang di aplikasi pengelolaan Menggala Ranch</h2>
            <p class="leading-relaxed">Dashboard terpusat untuk kebutuhan operasional internal Menggala Ranch</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/auth.js') }}"></script>
  <script>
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
