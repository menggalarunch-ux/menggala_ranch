<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ulasan Saya | Menggala Ranch</title>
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
          <h1 class="text-3xl font-bold text-slate-800">Ulasan Saya</h1>
          <p class="text-sm text-slate-500 mt-1">Berikan ulasan untuk paket yang sudah Anda bayar</p>
        </div>
      </div>
    </section>

    <!-- Form Tambah Ulasan -->
    @if(isset($paketSudahDibayar) && $paketSudahDibayar->count() > 0)
    <section class="glass rounded-3xl p-8 border border-white">
      <h2 class="text-xl font-bold text-slate-800 mb-6">Tambah Ulasan Baru</h2>
      <form action="{{ route('customer.ulasan.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <!-- Dropdown Paket -->
        <div>
          <label for="ID_Paket" class="block text-sm font-semibold text-slate-700 mb-2">
            Pilih Paket <span class="text-red-500">*</span>
          </label>
          <select name="ID_Paket" id="ID_Paket" required
                  class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition">
            <option value="">-- Pilih Paket --</option>
            @foreach($paketSudahDibayar as $paket)
              <option value="{{ $paket['ID_Paket'] }}">{{ $paket['Nama_Paket'] }}</option>
            @endforeach
          </select>
          @error('ID_Paket')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Rating -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">
            Rating <span class="text-red-500">*</span>
          </label>
          <div class="flex items-center gap-2" id="ratingContainer">
            @for($i = 1; $i <= 5; $i++)
              <button type="button" 
                      data-rating="{{ $i }}"
                      class="rating-star w-12 h-12 text-gray-300 hover:text-amber-400 transition-colors focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-full h-full fill-current" viewBox="0 0 24 24">
                  <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
              </button>
            @endfor
          </div>
          <input type="hidden" name="Rating" id="ratingInput" required>
          @error('Rating')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Aspek Dinilai -->
        <div>
          <label for="Aspek_Dinilai" class="block text-sm font-semibold text-slate-700 mb-2">
            Aspek yang Dinilai
          </label>
          <input type="text" name="Aspek_Dinilai" id="Aspek_Dinilai" 
                 placeholder="Contoh: Pelayanan, Fasilitas, Kebersihan"
                 class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
                 maxlength="255">
          @error('Aspek_Dinilai')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Komentar -->
        <div>
          <label for="Komentar" class="block text-sm font-semibold text-slate-700 mb-2">
            Komentar
          </label>
          <textarea name="Komentar" id="Komentar" rows="4"
                    placeholder="Bagikan pengalaman Anda tentang paket ini..."
                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition resize-none"
                    maxlength="1000"></textarea>
          <p class="text-xs text-slate-500 mt-1">Maksimal 1000 karakter</p>
          @error('Komentar')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Submit Button -->
        <div class="flex gap-3">
          <button type="submit" 
                  class="flex-1 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
            Kirim Ulasan
          </button>
        </div>
      </form>
    </section>
    @endif

    <!-- Ulasan List -->
    <section class="glass rounded-3xl border border-white overflow-hidden">
      @forelse($ulasans as $ulasan)
        <div class="border-b border-slate-100 last:border-0 p-6 hover:bg-slate-50/50 transition">
          <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="flex-1">
              <div class="flex items-center gap-3 mb-3">
                <h3 class="text-lg font-semibold text-slate-800">{{ $ulasan->paketWisata->Nama_Paket ?? 'Paket Tidak Ditemukan' }}</h3>
                <div class="flex items-center gap-1">
                  @for($i = 1; $i <= 5; $i++)
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 {{ $i <= $ulasan->Rating ? 'text-amber-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                  @endfor
                </div>
              </div>
              @if($ulasan->Aspek_Dinilai)
                <p class="text-sm text-slate-600 mb-2">
                  <span class="font-semibold">Aspek:</span> {{ $ulasan->Aspek_Dinilai }}
                </p>
              @endif
              @if($ulasan->Komentar)
                <p class="text-slate-700 mb-3">{{ $ulasan->Komentar }}</p>
              @endif
              <div class="flex items-center gap-4 text-sm text-slate-500">
                <span>Tanggal Ulasan: <span class="font-mono font-semibold text-slate-700">{{ $ulasan->Tanggal_Ulasan ? $ulasan->Tanggal_Ulasan->format('d/m/Y') : '-' }}</span></span>
                <span>•</span>
                <span>{{ $ulasan->Tanggal_Ulasan ? $ulasan->Tanggal_Ulasan->format('d F Y') : '-' }}</span>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="p-12 text-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
          </svg>
          <p class="text-lg font-semibold text-slate-800 mb-2">Belum Ada Ulasan</p>
          <p class="text-slate-500 mb-6">Anda belum memberikan ulasan untuk pesanan Anda.</p>
          <a href="{{ route('customer.pesanan') }}" class="inline-block px-6 py-3 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition">
            Lihat Pesanan Saya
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
    // Rating Star Selection
    const ratingStars = document.querySelectorAll('.rating-star');
    const ratingInput = document.getElementById('ratingInput');
    let selectedRating = 0;

    ratingStars.forEach((star, index) => {
      star.addEventListener('click', () => {
        selectedRating = index + 1;
        ratingInput.value = selectedRating;
        
        ratingStars.forEach((s, i) => {
          if (i < selectedRating) {
            s.classList.remove('text-gray-300');
            s.classList.add('text-amber-400');
          } else {
            s.classList.remove('text-amber-400');
            s.classList.add('text-gray-300');
          }
        });
      });

      star.addEventListener('mouseenter', () => {
        const hoverRating = index + 1;
        ratingStars.forEach((s, i) => {
          if (i < hoverRating) {
            s.classList.add('text-amber-300');
          }
        });
      });

      star.addEventListener('mouseleave', () => {
        ratingStars.forEach((s, i) => {
          if (i >= selectedRating) {
            s.classList.remove('text-amber-300');
          }
        });
      });
    });

    // Auto-hide alerts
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

