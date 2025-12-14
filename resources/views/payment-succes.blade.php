<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pembayaran Berhasil | Menggala Ranch</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    body {
      background: linear-gradient(135deg, #f0fdf4, #d1fae5);
      min-height: 100vh;
      padding: 20px;
    }

    .checkmark-container {
      width: 120px;
      height: 120px;
      background: radial-gradient(circle at 30% 30%, #22c55e, #16a34a);
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto;
      box-shadow: 0 0 20px rgba(34, 197, 94, 0.4);
      animation: pop 0.6s ease-out forwards;
    }

    .checkmark {
      width: 40px;
      height: 70px;
      border-right: 6px solid white;
      border-bottom: 6px solid white;
      transform: rotate(45deg) scale(0);
      animation: draw 0.6s ease-out forwards 0.3s;
    }

    @keyframes pop {
      0% { transform: scale(0.5); opacity: 0; }
      60% { transform: scale(1.1); opacity: 1; }
      100% { transform: scale(1); }
    }

    @keyframes draw {
      0% { transform: rotate(45deg) scale(0); opacity: 0; }
      100% { transform: rotate(45deg) scale(1); opacity: 1; }
    }

    .confetti {
      position: fixed;
      width: 10px;
      height: 10px;
      background-color: #f87171;
      top: -10px;
      animation: fall linear forwards;
      opacity: 0.9;
    }

    @keyframes fall {
      to {
        transform: translateY(100vh) rotate(720deg);
        opacity: 0;
      }
    }
  </style>
</head>
<body class="flex items-center justify-center min-h-screen py-8">

  <div class="bg-white backdrop-blur-md border border-emerald-200 shadow-2xl rounded-3xl p-8 md:p-10 text-center w-full max-w-md mx-auto relative z-10">
    <div class="checkmark-container mb-6">
      <div class="checkmark"></div>
    </div>
    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-3">Pembayaran Berhasil!</h1>
    <p class="text-gray-600 mb-6 text-sm md:text-base">
      Paket wisata Anda telah berhasil dibayar.<br>
      Kami sedang menyiapkan paket Anda.
    </p>
    
    @if(isset($reservasi))
    <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-xl p-5 mb-6 border border-emerald-100">
      <div class="space-y-3 text-left">
        <div class="flex items-start gap-3">
          <div class="flex-shrink-0 mt-0.5">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-xs text-gray-500 mb-1">Kode Reservasi</p>
            <p class="text-sm font-semibold text-gray-800 break-all">{{ $reservasi->Kode_Reservasi }}</p>
          </div>
        </div>
        
        <div class="flex items-start gap-3">
          <div class="flex-shrink-0 mt-0.5">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-xs text-gray-500 mb-1">Paket</p>
            <p class="text-sm font-semibold text-gray-800">{{ $reservasi->paketWisata->Nama_Paket ?? 'Paket Wisata' }}</p>
          </div>
        </div>
        
        <div class="flex items-start gap-3">
          <div class="flex-shrink-0 mt-0.5">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-xs text-gray-500 mb-1">Total Pembayaran</p>
            <p class="text-lg font-bold text-emerald-600">Rp {{ number_format($reservasi->Total_Harga, 0, ',', '.') }}</p>
          </div>
        </div>
      </div>
    </div>
    @endif
    
    <div class="space-y-3">
      @if(isset($reservasi))
      <a href="{{ route('invoice.show', $reservasi->ID_Reservasi) }}"
         target="_blank"
         class="w-full bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white font-semibold py-3.5 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2.5">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <span>Lihat Invoice / Struk</span>
      </a>
      @endif
      <a href="{{ url('/') }}"
         class="w-full bg-white border-2 border-gray-300 hover:border-blue-500 text-gray-700 hover:text-blue-600 font-semibold py-3.5 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2.5">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
        </svg>
        <span>Kembali ke Beranda</span>
      </a>
    </div>
  </div>

  <script src="{{ asset('js/payment-success.js') }}"></script>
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

