<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Customer | Menggala Ranch</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: 'Inter', 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
    .glass {
      background: rgba(255, 255, 255, 0.92);
      box-shadow: 0 30px 70px rgba(15, 23, 42, 0.08);
      backdrop-filter: blur(18px);
    }
  </style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-white to-slate-50 min-h-screen">
  <!-- Navbar -->
  <nav class="bg-white/90 backdrop-blur-lg border-b border-slate-200 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <a href="/" class="flex items-center">
        <img src="{{ asset('assets/logo2.png') }}" alt="Menggala Ranch" class="h-14 md:h-16 w-auto object-contain">
      </a>
      <div class="flex items-center gap-4">
        <a href="/" class="text-slate-600 hover:text-emerald-600 font-medium transition">Beranda</a>
        @if(session('jwt_token') && session('user_type') === 'customer')
          <!-- Dropdown Menu -->
          <div class="relative group">
            <button class="flex items-center gap-2 text-emerald-600 font-semibold px-4 py-2 hover:bg-emerald-50 transition rounded-lg">
              <span>Menu</span>
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform duration-200 group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <!-- Dropdown Content -->
            <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl opacity-0 invisible transition-all duration-200 z-50 border border-slate-200 transform translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0">
              <div class="py-2">
                <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4M9 21h6" />
                  </svg>
                  <span>Dashboard</span>
                </a>
                <a href="{{ route('customer.profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 transition">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                  <span>Profile</span>
                </a>
                <a href="{{ route('customer.pesanan') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2m-4 0V3m0 2a2 2 0 104 0m-4 0a2 2 0 114 0" />
                  </svg>
                  <span>Pesanan Saya</span>
                </a>
                <a href="{{ route('customer.ulasan') }}" class="flex items-center gap-3 px-4 py-2.5 text-slate-700 hover:bg-rose-50 hover:text-rose-600 transition">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                  </svg>
                  <span>Ulasan Saya</span>
                </a>
                <div class="border-t border-slate-200 my-1"></div>
                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-slate-700 hover:bg-red-50 hover:text-red-600 transition text-left">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Logout</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        @else
          <a href="{{ route('login') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
            Login
          </a>
        @endif
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="max-w-6xl mx-auto px-4 py-10 space-y-8">
    <!-- Header Section -->
    <section class="glass rounded-3xl p-8 border border-white">
      <div class="flex flex-wrap items-center gap-6">
        <div class="flex-1">
          <h1 class="text-3xl font-bold text-slate-800">Dashboard Saya</h1>
          <p class="text-sm text-slate-500 mt-1">Ringkasan aktivitas dan statistik pesanan Anda</p>
        </div>
      </div>
    </section>

    <!-- Statistik Cards -->
    <div class="grid lg:grid-cols-4 md:grid-cols-2 gap-5">
      <!-- Total Reservasi -->
      <article class="glass rounded-3xl border border-white px-6 py-6 shadow-md transition transform hover:-translate-y-1 hover:shadow-lg">
        <div class="flex items-center justify-between mb-4">
          <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2m-4 0V3m0 2a2 2 0 104 0m-4 0a2 2 0 114 0" />
            </svg>
          </div>
        </div>
        <p class="text-xs uppercase tracking-wide text-slate-400 mb-2">Total Pesanan</p>
        <p class="text-3xl font-bold text-slate-800 mb-1">{{ number_format($totalReservasi) }}</p>
        <div class="flex items-center gap-2 mt-3">
          <span class="px-2 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600">{{ $reservasiPaid }} Lunas</span>
          <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-50 text-yellow-600">{{ $reservasiPending }} Pending</span>
        </div>
      </article>

      <!-- Total Pembayaran -->
      <article class="glass rounded-3xl border border-white px-6 py-6 shadow-md transition transform hover:-translate-y-1 hover:shadow-lg">
        <div class="flex items-center justify-between mb-4">
          <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
        <p class="text-xs uppercase tracking-wide text-slate-400 mb-2">Total Pembayaran</p>
        <p class="text-3xl font-bold text-emerald-600 mb-1">Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-500 mt-2">Dari {{ $reservasiPaid }} pesanan</p>
      </article>

      <!-- Total Ulasan -->
      <article class="glass rounded-3xl border border-white px-6 py-6 shadow-md transition transform hover:-translate-y-1 hover:shadow-lg">
        <div class="flex items-center justify-between mb-4">
          <div class="w-12 h-12 rounded-xl bg-rose-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-rose-600" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
          </div>
        </div>
        <p class="text-xs uppercase tracking-wide text-slate-400 mb-2">Total Ulasan</p>
        <p class="text-3xl font-bold text-slate-800 mb-1">{{ number_format($totalUlasan) }}</p>
        <div class="flex items-center gap-2 mt-3">
          <span class="text-sm font-semibold text-amber-600">⭐ {{ $rataRataRating }}/5</span>
        </div>
      </article>

      <!-- Quick Actions -->
      <article class="glass rounded-3xl border border-white px-6 py-6 shadow-md transition transform hover:-translate-y-1 hover:shadow-lg">
        <div class="flex items-center justify-between mb-4">
          <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
          </div>
        </div>
        <p class="text-xs uppercase tracking-wide text-slate-400 mb-2">Aksi Cepat</p>
        <div class="space-y-2 mt-4">
          <a href="/#paket" class="block text-sm font-semibold text-blue-600 hover:text-blue-700 transition">
            Pesan Paket →
          </a>
          <a href="{{ route('customer.pesanan') }}" class="block text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition">
            Lihat Pesanan →
          </a>
        </div>
      </article>
    </div>

    <!-- Pesanan Terbaru & Ulasan Terbaru -->
    <div class="grid lg:grid-cols-2 gap-6">
      <!-- Pesanan Terbaru -->
      <section class="glass rounded-3xl border border-white p-6">
        <div class="flex items-center justify-between mb-6">
          <h3 class="font-semibold text-slate-800 text-lg">Pesanan Terbaru</h3>
          <a href="{{ route('customer.pesanan') }}" class="text-xs text-indigo-600 hover:text-indigo-700">Lihat semua →</a>
        </div>
        <div class="space-y-3 max-h-96 overflow-y-auto">
          @forelse($reservasiTerbaru as $reservasi)
            <div class="flex items-start gap-3 p-3 rounded-xl border border-slate-100 hover:bg-slate-50 transition">
              <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 text-white font-semibold grid place-items-center text-sm flex-shrink-0">
                {{ strtoupper(substr($reservasi->paketWisata->Nama_Paket ?? 'N', 0, 1)) }}
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-slate-800 truncate">{{ $reservasi->paketWisata->Nama_Paket ?? 'N/A' }}</p>
                <p class="text-xs text-slate-500">{{ $reservasi->Kode_Reservasi ?? '-' }}</p>
                <div class="flex items-center gap-2 mt-1">
                  <span class="px-2 py-0.5 rounded-full text-xs font-semibold 
                    @if(strtolower($reservasi->Status) == 'paid') bg-emerald-50 text-emerald-600
                    @elseif(strtolower($reservasi->Status) == 'pending') bg-yellow-50 text-yellow-600
                    @else bg-red-50 text-red-600
                    @endif">
                    {{ ucfirst($reservasi->Status) }}
                  </span>
                  <span class="text-xs text-slate-400">{{ $reservasi->Tanggal_Reservasi ? $reservasi->Tanggal_Reservasi->format('d/m/Y') : '-' }}</span>
                </div>
              </div>
            </div>
          @empty
            <p class="text-sm text-slate-500 text-center py-4">Belum ada pesanan</p>
          @endforelse
        </div>
      </section>

      <!-- Ulasan Terbaru -->
      <section class="glass rounded-3xl border border-white p-6">
        <div class="flex items-center justify-between mb-6">
          <h3 class="font-semibold text-slate-800 text-lg">Ulasan Terbaru</h3>
          <a href="{{ route('customer.ulasan') }}" class="text-xs text-rose-600 hover:text-rose-700">Lihat semua →</a>
        </div>
        <div class="space-y-3 max-h-96 overflow-y-auto">
          @forelse($ulasanTerbaru as $ulasan)
            <div class="flex items-start gap-3 p-3 rounded-xl border border-slate-100 hover:bg-slate-50 transition">
              <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rose-500 to-pink-500 text-white font-semibold grid place-items-center text-sm flex-shrink-0">
                {{ strtoupper(substr($ulasan->paketWisata->Nama_Paket ?? 'N', 0, 1)) }}
              </div>
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                  <p class="text-sm font-semibold text-slate-800 truncate">{{ $ulasan->paketWisata->Nama_Paket ?? 'N/A' }}</p>
                  <div class="flex items-center gap-1">
                    @for($i = 1; $i <= 5; $i++)
                      <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 {{ $i <= $ulasan->Rating ? 'text-amber-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                      </svg>
                    @endfor
                  </div>
                </div>
                <p class="text-xs text-slate-500 line-clamp-2">{{ $ulasan->Komentar ?? '-' }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ $ulasan->Tanggal_Ulasan ? $ulasan->Tanggal_Ulasan->format('d/m/Y') : '-' }}</p>
              </div>
            </div>
          @empty
            <p class="text-sm text-slate-500 text-center py-4">Belum ada ulasan</p>
          @endforelse
        </div>
      </section>
    </div>
  </main>

  @if(session('success'))
  <div id="successAlert" class="fixed top-4 right-4 bg-emerald-500 text-white px-6 py-3 rounded-xl shadow-lg z-50">
    {{ session('success') }}
  </div>
  @endif

  @if(session('error'))
  <div id="errorAlert" class="fixed top-4 right-4 bg-rose-500 text-white px-6 py-3 rounded-xl shadow-lg z-50">
    {{ session('error') }}
  </div>
  @endif

  <script>
    setTimeout(() => {
      const alerts = document.querySelectorAll('#successAlert, #errorAlert');
      alerts.forEach(alert => {
        if (alert) {
          alert.style.transition = 'opacity 0.5s';
          alert.style.opacity = '0';
          setTimeout(() => alert.remove(), 500);
        }
      });
    }, 3000);

  </script>
</body>
</html>

