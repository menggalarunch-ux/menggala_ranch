<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reservasi Paket | Menggala Ranch</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root { --accent: #059669; }

    .cta-gradient {
      background: linear-gradient(135deg, #2563eb, #22c55e);
      transition: all 0.3s ease;
    }
    .cta-gradient:hover {
      filter: brightness(1.1);
      transform: scale(1.03);
    }

    .card-section {
      background: white;
      border-radius: 1rem;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
      padding: 1rem;
      transition: all 0.3s ease;
      word-wrap: break-word;
      overflow-wrap: break-word;
      max-width: 100%;
      overflow-x: hidden;
    }
    @media (min-width: 640px) {
      .card-section {
        padding: 1.25rem;
        border-radius: 1.125rem;
      }
    }
    @media (min-width: 768px) {
      .card-section {
        padding: 1.5rem;
        border-radius: 1.25rem;
      }
    }
    @media (min-width: 1024px) {
      .card-section {
        padding: 2rem;
      }
    }
    .card-section:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.08);
    }
    .card-section * {
      max-width: 100%;
    }
  </style>
</head>

<body class="bg-gradient-to-br from-emerald-50 via-white to-slate-50 text-gray-800">

  <!-- Header Section -->
  <header class="py-4 sm:py-6 md:py-8 lg:py-12 px-3 sm:px-4">
    <div class="max-w-6xl mx-auto">
      <!-- Back Button -->
      <div class="mb-4 sm:mb-6">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" 
           class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 hover:shadow-md transition-all duration-300" 
           aria-label="Kembali">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
          </svg>
        </a>
      </div>
      
      <!-- Title and Description -->
      <div class="text-center">
        <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-extrabold text-gray-800">Reservasi Menggala Ranch</h1>
        <p class="text-gray-600 mt-2 sm:mt-3 text-xs sm:text-sm md:text-base lg:text-lg max-w-2xl mx-auto px-2">
      @if($customer ?? false)
        Data Anda sudah terisi otomatis. Silakan pilih jumlah pengunjung dan tanggal kunjungan untuk melanjutkan pemesanan.
      @else
        Lengkapi data berikut untuk melakukan pemesanan paket wisata pilihanmu.  
        Kami akan segera mengonfirmasi reservasimu.
      @endif
        </p>
      </div>
    </div>
  </header>

  <!-- Container -->
  <div class="max-w-6xl mx-auto px-3 sm:px-4 md:px-6 lg:px-10 pb-8 sm:pb-12 md:pb-20 grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 md:gap-8">

    <!-- Informasi Paket -->
    <div class="md:col-span-1">
      <div class="card-section md:sticky md:top-6">
        <h2 class="text-lg sm:text-xl md:text-2xl font-bold mb-2 sm:mb-3 md:mb-4 text-emerald-700 flex items-center gap-1.5 sm:gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 lg:w-7 lg:h-7 text-emerald-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <span class="break-words">Detail Paket</span>
        </h2>
        
        @if($paketWisata)
          <!-- Gambar Paket -->
          @if($paketWisata->Gambar_Card)
          <div class="mb-2 sm:mb-3 md:mb-4 rounded-lg sm:rounded-xl overflow-hidden shadow-md">
            <img src="{{ asset('storage/' . $paketWisata->Gambar_Card) }}" 
                 alt="{{ $paketWisata->Nama_Paket }}" 
                 class="w-full h-32 sm:h-40 md:h-48 object-cover">
          </div>
          @endif
          
          <!-- Nama Paket -->
          <h3 class="text-base sm:text-lg md:text-xl font-bold text-gray-800 mb-2 sm:mb-3 break-words overflow-wrap-anywhere">{{ $paketWisata->Nama_Paket }}</h3>
          
          <!-- Harga -->
          <div class="mb-2 sm:mb-3 md:mb-4 p-2 sm:p-2.5 md:p-3 bg-emerald-50 rounded-lg border border-emerald-200">
            <p class="text-xs sm:text-sm text-gray-600 mb-0.5 sm:mb-1">Harga per orang</p>
            <p class="text-lg sm:text-xl md:text-2xl font-bold text-emerald-700 break-words">Rp {{ number_format($paketWisata->Harga_Tiket, 0, ',', '.') }}</p>
          </div>
          
          <!-- Deskripsi Singkat -->
          @if($paketWisata->Deskripsi_Singkat)
          <div class="mb-2 sm:mb-3 md:mb-4">
            <p class="text-gray-700 leading-relaxed text-xs sm:text-sm break-words overflow-wrap-anywhere">{{ $paketWisata->Deskripsi_Singkat }}</p>
          </div>
          @endif
          
          <!-- Lokasi -->
          @if($paketWisata->Lokasi)
          <div class="mb-2 sm:mb-3 md:mb-4 pb-2 sm:pb-3 md:pb-4 border-b border-gray-200">
            <div class="flex items-start gap-1.5 sm:gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 sm:w-4 sm:h-4 md:w-5 md:h-5 text-gray-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <p class="text-xs sm:text-sm text-gray-600 break-words overflow-wrap-anywhere flex-1 leading-relaxed">{{ $paketWisata->Lokasi }}</p>
            </div>
          </div>
          @endif
          
          <!-- Fasilitas -->
          @if($paketWisata->Fasilitas && is_array($paketWisata->Fasilitas) && count($paketWisata->Fasilitas) > 0)
          <div class="mb-2 sm:mb-3 md:mb-4">
            <h4 class="text-xs sm:text-sm font-semibold text-gray-700 mb-1 sm:mb-1.5 md:mb-2 flex items-center gap-1 sm:gap-1.5 md:gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 sm:w-3.5 sm:h-3.5 md:w-4 md:h-4 text-emerald-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span>Fasilitas</span>
            </h4>
            <ul class="space-y-0.5 sm:space-y-1 md:space-y-1.5">
              @foreach(array_slice($paketWisata->Fasilitas, 0, 5) as $fasilitas)
              <li class="text-xs sm:text-sm text-gray-600 flex items-start gap-1 sm:gap-1.5 md:gap-2">
                <span class="text-emerald-600 mt-0.5 flex-shrink-0">•</span>
                <span class="break-words overflow-wrap-anywhere flex-1 leading-relaxed">{{ $fasilitas }}</span>
              </li>
              @endforeach
              @if(count($paketWisata->Fasilitas) > 5)
              <li class="text-xs text-gray-500 italic">+ {{ count($paketWisata->Fasilitas) - 5 }} fasilitas lainnya</li>
              @endif
            </ul>
          </div>
          @endif
          
          <!-- Aktivitas -->
          @if($paketWisata->Aktivitas && is_array($paketWisata->Aktivitas) && count($paketWisata->Aktivitas) > 0)
          <div class="mb-2 sm:mb-3 md:mb-4">
            <h4 class="text-xs sm:text-sm font-semibold text-gray-700 mb-1 sm:mb-1.5 md:mb-2 flex items-center gap-1 sm:gap-1.5 md:gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 sm:w-3.5 sm:h-3.5 md:w-4 md:h-4 text-blue-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span>Aktivitas</span>
            </h4>
            <ul class="space-y-0.5 sm:space-y-1 md:space-y-1.5">
              @foreach(array_slice($paketWisata->Aktivitas, 0, 5) as $aktivitas)
              <li class="text-xs sm:text-sm text-gray-600 flex items-start gap-1 sm:gap-1.5 md:gap-2">
                <span class="text-blue-600 mt-0.5 flex-shrink-0">•</span>
                <span class="break-words overflow-wrap-anywhere flex-1 leading-relaxed">{{ $aktivitas }}</span>
              </li>
              @endforeach
              @if(count($paketWisata->Aktivitas) > 5)
              <li class="text-xs text-gray-500 italic">+ {{ count($paketWisata->Aktivitas) - 5 }} aktivitas lainnya</li>
              @endif
            </ul>
          </div>
          @endif
          
        @else
          <!-- Fallback jika paket tidak ditemukan di database -->
          <div class="mb-4">
            <h3 class="text-lg font-bold text-gray-800 mb-3">{{ $paket }}</h3>
            <div class="p-3 bg-emerald-50 rounded-lg border border-emerald-200">
              <p class="text-sm text-gray-600 mb-1">Harga per orang</p>
              <p class="text-2xl font-bold text-emerald-700">Rp {{ number_format($harga, 0, ',', '.') }}</p>
            </div>
            <p class="mt-4 text-gray-600 text-sm leading-relaxed break-words overflow-wrap-anywhere">
              Nikmati pengalaman unik di Menggala Ranch dengan fasilitas terbaik dan suasana alami.
            </p>
          </div>
        @endif
      </div>
    </div>

    <!-- Formulir Reservasi -->
    <div class="md:col-span-2">
      <div class="card-section">
        <h2 class="text-lg sm:text-xl md:text-2xl font-bold mb-3 sm:mb-4 md:mb-6 text-gray-800 flex items-center gap-1.5 sm:gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 lg:w-7 lg:h-7 text-emerald-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <span class="break-words">Formulir Reservasi</span>
        </h2>
        <!-- Error Message -->
        @if(session('error'))
        <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-red-50 border border-red-200 rounded-xl">
          <div class="flex items-start gap-2 sm:gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6 text-red-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
              <p class="text-red-700 font-semibold mb-1 text-sm sm:text-base">Error</p>
              <p class="text-red-600 text-xs sm:text-sm">{!! session('error') !!}</p>
            </div>
          </div>
        </div>
        @endif
        
        <!-- Success Message -->
        @if(session('success'))
        <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-green-50 border border-green-200 rounded-xl">
          <div class="flex items-start gap-2 sm:gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6 text-green-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
              <p class="text-green-700 font-semibold mb-1 text-sm sm:text-base">Berhasil</p>
              <p class="text-green-600 text-xs sm:text-sm">{{ session('success') }}</p>
            </div>
          </div>
        </div>
        @endif
        
        <form action="{{ route('reservasi.submit') }}" method="POST" class="form-hover space-y-3 sm:space-y-4 md:space-y-5">
          @csrf

          <!-- Nama -->
          <div>
            <label for="nama" class="block text-gray-700 font-medium mb-1 sm:mb-1.5 md:mb-2 text-xs sm:text-sm md:text-base">
              Nama Lengkap
              @if($customer ?? false)
                <span class="text-xs text-gray-500 font-normal">(Terisi otomatis)</span>
              @endif
            </label>
            <input type="text" name="nama" id="nama" placeholder="Masukkan nama lengkap" required
                   value="{{ old('nama', $customer->Nama_Customer ?? '') }}"
                   class="w-full px-3 sm:px-4 py-2 sm:py-2.5 md:py-3 text-sm sm:text-base border border-gray-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-emerald-400 focus:outline-none {{ $customer ? 'bg-gray-50 cursor-not-allowed' : '' }}"
                   {{ $customer ? 'readonly' : '' }}>
            @if($customer ?? false)
              <p class="text-xs text-gray-500 mt-0.5 sm:mt-1">Nama terisi otomatis dari profil Anda</p>
            @endif
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="block text-gray-700 font-medium mb-1 sm:mb-1.5 md:mb-2 text-xs sm:text-sm md:text-base">
              Email
              @if($customer ?? false)
                <span class="text-xs text-gray-500 font-normal">(Terisi otomatis)</span>
              @endif
            </label>
            <input type="email" name="email" id="email" placeholder="contoh@email.com" required
                   value="{{ old('email', $customer->Email ?? '') }}"
                   class="w-full px-3 sm:px-4 py-2 sm:py-2.5 md:py-3 text-sm sm:text-base border border-gray-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-emerald-400 focus:outline-none {{ $customer ? 'bg-gray-50 cursor-not-allowed' : '' }}"
                   {{ $customer ? 'readonly' : '' }}>
            @if($customer ?? false)
              <p class="text-xs text-gray-500 mt-0.5 sm:mt-1">Email terisi otomatis dari akun Anda</p>
            @endif
          </div>

          <!-- No HP -->
          <div>
            <label for="no_hp" class="block text-gray-700 font-medium mb-1 sm:mb-1.5 md:mb-2 text-xs sm:text-sm md:text-base">
              No HP
              @if($customer ?? false)
                <span class="text-xs text-gray-500 font-normal">(Terisi otomatis)</span>
              @endif
            </label>
            <input type="tel" name="no_hp" id="no_hp" placeholder="0812xxxxxxx" required
                   value="{{ old('no_hp', $customer->No_HP ?? '') }}"
                   class="w-full px-3 sm:px-4 py-2 sm:py-2.5 md:py-3 text-sm sm:text-base border border-gray-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-emerald-400 focus:outline-none {{ $customer ? 'bg-gray-50 cursor-not-allowed' : '' }}"
                   {{ $customer ? 'readonly' : '' }}>
            @if($customer ?? false)
              <p class="text-xs text-gray-500 mt-0.5 sm:mt-1">No HP terisi otomatis dari profil Anda</p>
            @endif
          </div>

          <!-- Hidden Paket -->
          <input type="hidden" name="paket" value="{{ $paket }}">

          <!-- Jumlah Pengunjung -->
          <div>
            <label for="jumlah" class="block text-gray-700 font-medium mb-1 sm:mb-1.5 md:mb-2 text-xs sm:text-sm md:text-base">Jumlah Pengunjung</label>
            <input type="number" name="jumlah" id="jumlah" min="1" placeholder="Masukkan jumlah pengunjung" required
                   class="w-full px-3 sm:px-4 py-2 sm:py-2.5 md:py-3 text-sm sm:text-base border border-gray-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-emerald-400 focus:outline-none">
          </div>

          <!-- Tanggal Kunjungan -->
          <div>
            <label for="tanggal" class="block text-gray-700 font-medium mb-1 sm:mb-1.5 md:mb-2 text-xs sm:text-sm md:text-base">Tanggal Kunjungan</label>
            <input type="date" name="tanggal" id="tanggal" required
                   class="w-full px-3 sm:px-4 py-2 sm:py-2.5 md:py-3 text-sm sm:text-base border border-gray-300 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-emerald-400 focus:outline-none">
          </div>

          <!-- Tombol -->
          <div class="pt-2 sm:pt-3 md:pt-4">
            <button type="submit" class="cta-gradient text-white px-4 sm:px-6 md:px-8 lg:px-10 py-2.5 sm:py-3 text-xs sm:text-sm md:text-base rounded-lg sm:rounded-xl font-semibold shadow-lg w-full sm:w-auto mx-auto flex items-center justify-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              <span>Lanjutkan ke Pembayaran</span>
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>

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
</body>
</html>
