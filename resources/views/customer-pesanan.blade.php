<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan Saya | Menggala Ranch</title>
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
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <!-- Dropdown Content -->
            <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border border-slate-200">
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
          <h1 class="text-3xl font-bold text-slate-800">Pesanan Saya</h1>
          <p class="text-sm text-slate-500 mt-1">Lihat dan kelola semua pesanan Anda</p>
        </div>
      </div>
    </section>

    <!-- Pesanan List -->
    <section class="glass rounded-3xl border border-white overflow-hidden">
      @forelse($reservasis as $reservasi)
        <div class="border-b border-slate-100 last:border-0 p-6 hover:bg-slate-50/50 transition">
          <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="flex-1">
              <div class="flex items-center gap-3 mb-3">
                <h3 class="text-lg font-semibold text-slate-800">{{ $reservasi->paketWisata->Nama_Paket ?? 'Paket Tidak Ditemukan' }}</h3>
                <span class="px-3 py-1 rounded-full text-xs font-semibold 
                  @if(strtolower($reservasi->Status) == 'paid') bg-emerald-50 text-emerald-600 border border-emerald-200
                  @elseif(strtolower($reservasi->Status) == 'pending') bg-yellow-50 text-yellow-600 border border-yellow-200
                  @else bg-red-50 text-red-600 border border-red-200
                  @endif">
                  @if(strtolower($reservasi->Status) == 'paid') Lunas
                  @elseif(strtolower($reservasi->Status) == 'pending') Menunggu Pembayaran
                  @else Dibatalkan
                  @endif
                </span>
              </div>
              <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div>
                  <p class="text-slate-500">Kode Reservasi</p>
                  <p class="font-mono font-semibold text-slate-800">{{ $reservasi->Kode_Reservasi ?? '-' }}</p>
                </div>
                <div>
                  <p class="text-slate-500">Tanggal Kunjungan</p>
                  <p class="font-semibold text-slate-800">{{ $reservasi->Tanggal_Reservasi ? $reservasi->Tanggal_Reservasi->format('d F Y') : '-' }}</p>
                </div>
                <div>
                  <p class="text-slate-500">Jumlah Tiket</p>
                  <p class="font-semibold text-slate-800">{{ $reservasi->Jumlah_Tiket ?? 0 }} tiket</p>
                </div>
                <div>
                  <p class="text-slate-500">Total Harga</p>
                  <p class="font-bold text-emerald-600 text-lg">Rp {{ number_format($reservasi->Total_Harga ?? 0, 0, ',', '.') }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="p-12 text-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2m-4 0V3m0 2a2 2 0 104 0m-4 0a2 2 0 114 0" />
          </svg>
          <p class="text-lg font-semibold text-slate-800 mb-2">Belum Ada Pesanan</p>
          <p class="text-slate-500 mb-6">Anda belum memiliki pesanan. Mulai pesan paket wisata sekarang!</p>
          <a href="/" class="inline-block px-6 py-3 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition">
            Lihat Paket Wisata
          </a>
        </div>
      @endforelse
    </section>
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

