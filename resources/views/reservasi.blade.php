<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reservasi Paket | Menggala Ranch</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">

  <!-- Header Minimalis -->
  <header class="py-4 sm:py-6 px-4">
    <div class="max-w-6xl mx-auto">
      <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" 
         class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 transition mb-3 sm:mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
        </svg>
        <span class="text-sm">Kembali</span>
      </a>
      
      <div>
        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800">Reservasi Paket Wisata</h1>
        <p class="text-gray-600 mt-1 sm:mt-2 text-xs sm:text-sm">
          @if($customer ?? false)
            Data Anda sudah terisi otomatis. Silakan lengkapi informasi reservasi.
          @else
            Lengkapi data berikut untuk melakukan pemesanan.
          @endif
        </p>
      </div>
    </div>
  </header>

  <!-- Container -->
  <div class="max-w-6xl mx-auto px-4 sm:px-6 pb-6 sm:pb-8 md:pb-12 grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">

    <!-- Informasi Paket -->
    <div class="lg:col-span-1 order-2 lg:order-1">
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6 lg:sticky lg:top-6">
        <h2 class="text-base sm:text-lg font-semibold mb-3 sm:mb-4 text-gray-800">Detail Paket</h2>
        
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
    <div class="lg:col-span-2 order-1 lg:order-2">
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
        <h2 class="text-base sm:text-lg font-semibold mb-4 sm:mb-6 text-gray-800">Formulir Reservasi</h2>
        <!-- Error Message -->
        @if(session('error'))
        <div class="mb-3 sm:mb-4 p-2.5 sm:p-3 bg-red-50 border border-red-200 rounded-lg">
          <p class="text-red-700 text-xs sm:text-sm break-words">{!! session('error') !!}</p>
        </div>
        @endif
        
        <!-- Success Message -->
        @if(session('success'))
        <div class="mb-3 sm:mb-4 p-2.5 sm:p-3 bg-green-50 border border-green-200 rounded-lg">
          <p class="text-green-700 text-xs sm:text-sm break-words">{{ session('success') }}</p>
        </div>
        @endif
        
        <form action="{{ route('reservasi.submit') }}" method="POST" class="space-y-3 sm:space-y-4">
          @csrf

          <!-- Nama -->
          <div>
            <label for="nama" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1.5">
              Nama Lengkap
              @if($customer ?? false && !($isGoogleOAuth ?? false))
                <span class="text-xs text-gray-500 font-normal">(Terisi otomatis)</span>
              @elseif($isGoogleOAuth ?? false)
                <span class="text-xs text-red-500 font-normal">*</span>
              @endif
            </label>
            <input type="text" name="nama" id="nama" 
                   placeholder="{{ ($isGoogleOAuth ?? false) && ($customer->Nama_Customer ?? '') ? 'Contoh: ' . $customer->Nama_Customer : 'Masukkan nama lengkap' }}" 
                   required
                   value="{{ old('nama', ($isGoogleOAuth ?? false) ? '' : ($customer->Nama_Customer ?? '')) }}"
                   class="w-full px-3 sm:px-4 py-2 sm:py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition {{ ($customer ?? false) && !($isGoogleOAuth ?? false) ? 'bg-gray-50 cursor-not-allowed' : 'bg-white' }}"
                   {{ ($customer ?? false) && !($isGoogleOAuth ?? false) ? 'readonly' : '' }}>
            @if($customer ?? false && !($isGoogleOAuth ?? false))
              <p class="text-xs text-gray-500 mt-1">Nama terisi otomatis dari profil Anda</p>
            @elseif($isGoogleOAuth ?? false)
              <p class="text-xs text-red-500 mt-1 font-medium">* Wajib diisi. 
                @if($customer->Nama_Customer ?? '')
                  Pastikan nama yang diisi konsisten dengan reservasi sebelumnya ({{ $customer->Nama_Customer }}).
                @else
                  Silakan isi nama lengkap Anda.
                @endif
              </p>
            @endif
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1.5">
              Email
              @if($customer ?? false)
                <span class="text-xs text-gray-500 font-normal">(Terisi otomatis)</span>
              @endif
            </label>
            <input type="email" name="email" id="email" placeholder="contoh@email.com" required
                   value="{{ old('email', $customer->Email ?? '') }}"
                   class="w-full px-3 sm:px-4 py-2 sm:py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition {{ $customer ? 'bg-gray-50 cursor-not-allowed' : 'bg-white' }}"
                   {{ $customer ? 'readonly' : '' }}>
            @if($customer ?? false)
              <p class="text-xs text-gray-500 mt-1">Email terisi otomatis dari akun Google Anda</p>
            @endif
          </div>

          <!-- No HP -->
          <div>
            <label for="no_hp" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1.5">
              No HP
              @if($customer ?? false && !($isGoogleOAuth ?? false))
                <span class="text-xs text-gray-500 font-normal">(Terisi otomatis)</span>
              @elseif($isGoogleOAuth ?? false)
                <span class="text-xs text-red-500 font-normal">*</span>
              @endif
            </label>
            <input type="tel" name="no_hp" id="no_hp" 
                   placeholder="{{ ($isGoogleOAuth ?? false) && ($customer->No_HP ?? '') ? 'Contoh: ' . $customer->No_HP : '0812xxxxxxx' }}" 
                   required
                   value="{{ old('no_hp', ($isGoogleOAuth ?? false) ? '' : ($customer->No_HP ?? '')) }}"
                   class="w-full px-3 sm:px-4 py-2 sm:py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition {{ ($customer ?? false) && !($isGoogleOAuth ?? false) ? 'bg-gray-50 cursor-not-allowed' : 'bg-white' }}"
                   {{ ($customer ?? false) && !($isGoogleOAuth ?? false) ? 'readonly' : '' }}>
            @if($customer ?? false && !($isGoogleOAuth ?? false))
              <p class="text-xs text-gray-500 mt-1">No HP terisi otomatis dari profil Anda</p>
            @elseif($isGoogleOAuth ?? false)
              <p class="text-xs text-red-500 mt-1 font-medium">* Wajib diisi. 
                @if($customer->No_HP ?? '')
                  Pastikan nomor HP yang diisi konsisten dengan reservasi sebelumnya ({{ $customer->No_HP }}).
                @else
                  Silakan isi nomor telepon Anda.
                @endif
              </p>
            @endif
          </div>

          <!-- Hidden Paket -->
          <input type="hidden" name="paket" value="{{ $paket }}">

          <!-- Jumlah Pengunjung -->
          <div>
            <label for="jumlah" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1.5">Jumlah Pengunjung</label>
            <input type="number" name="jumlah" id="jumlah" min="1" placeholder="Masukkan jumlah pengunjung" required
                   class="w-full px-3 sm:px-4 py-2 sm:py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition bg-white">
          </div>

          <!-- Tanggal Kunjungan -->
          <div>
            <label for="tanggal" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1.5">Tanggal Kunjungan</label>
            <input type="date" name="tanggal" id="tanggal" required
                   class="w-full px-3 sm:px-4 py-2 sm:py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition bg-white">
          </div>

          <!-- Tombol -->
          <div class="pt-2">
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg transition shadow-sm hover:shadow-md flex items-center justify-center gap-2 text-sm sm:text-base">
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

</body>
</html>
