<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembayaran | Menggala Ranch</title>
  <script src="https://cdn.tailwindcss.com"></script>
  @php
    $isProduction = false; // Force Sandbox
    $snapUrl = 'https://app.sandbox.midtrans.com/snap/snap.js'; // Always Sandbox
    $clientKey = env('MIDTRANS_CLIENT_KEY');
  @endphp
  <script type="text/javascript" src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}" id="midtrans-snap-script"></script>
  <style>
    #snap-container {
      min-height: 400px;
      display: flex;
      justify-content: center;
      align-items: flex-start;
    }
    @media (min-width: 640px) {
      #snap-container {
        min-height: 500px;
      }
    }
    @media (min-width: 1024px) {
      #snap-container {
        justify-content: flex-start;
      }
    }
    .snap-loading {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 400px;
    }
    @media (min-width: 640px) {
      .snap-loading {
        min-height: 500px;
      }
    }
    /* Center Midtrans iframe on mobile */
    @media (max-width: 1023px) {
      #snap-container iframe {
        margin: 0 auto !important;
      }
      #snap-container > div {
        margin: 0 auto !important;
        display: flex;
        justify-content: center;
      }
    }
  </style>
</head>
<body class="bg-gray-50 min-h-screen py-4 sm:py-6 md:py-8">
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    
    <!-- Header Minimalis -->
    <div class="mb-4 sm:mb-6">
      <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 transition mb-3 sm:mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 19.5L8.25 12l7.5-7.5" />
        </svg>
        <span class="text-sm">Kembali</span>
      </a>
      <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800">Pembayaran Reservasi</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
      
      <!-- Detail Reservasi - Minimalis -->
      <div class="lg:col-span-2 space-y-4 sm:space-y-6">
        
        <!-- Card Detail Reservasi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
          <div class="flex items-center gap-2 sm:gap-3 mb-4 sm:mb-6 pb-3 sm:pb-4 border-b border-gray-200">
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <h2 class="text-lg sm:text-xl font-semibold text-gray-800">Detail Reservasi</h2>
          </div>
          
          <div class="space-y-3 sm:space-y-4">
            <!-- Kode Reservasi -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-0 py-2 sm:py-3 border-b border-gray-100">
              <span class="text-xs sm:text-sm text-gray-600">Kode Reservasi</span>
              <span class="text-xs sm:text-sm font-mono font-semibold text-gray-800 break-all">{{ $reservasi->Kode_Reservasi }}</span>
            </div>

            <!-- Paket Wisata -->
            <div class="py-2 sm:py-3 border-b border-gray-100">
              <p class="text-xs text-gray-500 mb-1">Paket Wisata</p>
              <p class="text-sm sm:text-base font-semibold text-gray-800 break-words">{{ $reservasi->paketWisata->Nama_Paket ?? 'Paket Wisata' }}</p>
            </div>

            <!-- Info Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 py-2 sm:py-3 border-b border-gray-100">
              <div>
                <p class="text-xs text-gray-500 mb-1">Jumlah Pengunjung</p>
                <p class="text-sm sm:text-base font-semibold text-gray-800">{{ $reservasi->Jumlah_Tiket }} <span class="text-xs sm:text-sm font-normal text-gray-600">orang</span></p>
              </div>
              <div>
                <p class="text-xs text-gray-500 mb-1">Tanggal Kunjungan</p>
                <p class="text-sm sm:text-base font-semibold text-gray-800">{{ \Carbon\Carbon::parse($reservasi->Tanggal_Reservasi)->format('d M Y') }}</p>
                <p class="text-xs text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($reservasi->Tanggal_Reservasi)->locale('id')->isoFormat('dddd') }}</p>
              </div>
            </div>

            <!-- Customer Info -->
            <div class="py-2 sm:py-3">
              <p class="text-xs text-gray-500 mb-2">Informasi Pelanggan</p>
              <p class="text-sm font-medium text-gray-800 break-words">{{ $reservasi->customer->Nama_Customer ?? 'N/A' }}</p>
              <p class="text-xs text-gray-600 mt-1 break-words">{{ $reservasi->customer->Email ?? 'N/A' }}</p>
            </div>
          </div>
        </div>

        <!-- Ringkasan Pembayaran - Minimalis -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
          <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-3 sm:mb-4">Ringkasan Pembayaran</h3>
          <div class="space-y-2 sm:space-y-3">
            <div class="flex justify-between text-xs sm:text-sm">
              <span class="text-gray-600">Subtotal</span>
              <span class="text-gray-800 font-medium">Rp {{ number_format($reservasi->Total_Harga, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-xs sm:text-sm">
              <span class="text-gray-600">Biaya Layanan</span>
              <span class="text-emerald-600 font-medium">Gratis</span>
            </div>
            <div class="pt-2 sm:pt-3 border-t border-gray-200">
              <div class="flex justify-between items-center">
                <span class="text-sm sm:text-base font-semibold text-gray-800">Total</span>
                <span class="text-lg sm:text-xl font-bold text-emerald-600">Rp {{ number_format($reservasi->Total_Harga, 0, ',', '.') }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Snap Payment - Inline -->
      <div class="lg:col-span-1 order-first lg:order-last">
        <div class="lg:sticky lg:top-6">
          <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-3 sm:mb-4 text-center lg:text-left">Metode Pembayaran</h3>
          
          @if(empty($snapToken))
          <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex items-start gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <div>
                <p class="text-red-700 font-semibold text-sm">Token tidak ditemukan</p>
                <p class="text-red-600 text-xs mt-1">Silakan kembali ke halaman reservasi</p>
              </div>
            </div>
          </div>
          @else
          <!-- Snap Container - Pastikan ID unik dan container kosong -->
          <div id="snap-container" class="flex justify-center lg:justify-start" style="min-height: 500px;"></div>
          @endif

          <!-- Security Info -->
          <div class="mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-gray-200">
            <div class="flex items-center justify-center lg:justify-start gap-2 text-xs text-gray-500">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
              </svg>
              <span class="break-words">Pembayaran terjamin aman</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script type="text/javascript">
    var snapToken = '{{ $snapToken ?? '' }}';
    var snapReady = false;
    var snapCheckInterval = null;
    var snapEmbedded = false; // Flag untuk mencegah multiple embed calls
    
    function checkSnapReady() {
      if (typeof window.snap !== 'undefined' && typeof window.snap.embed === 'function') {
        snapReady = true;
        return true;
      }
      if (typeof snap !== 'undefined' && typeof snap.embed === 'function') {
        window.snap = snap;
        snapReady = true;
        return true;
      }
      return false;
    }
    
    function embedSnap() {
      // Prevent multiple calls
      if (snapEmbedded) {
        console.log('Snap already embedded, skipping...');
        return;
      }

      if (!snapToken || snapToken.trim() === '' || snapToken.length < 10) {
        document.getElementById('snap-container').innerHTML = '<div class="p-4 bg-red-50 border border-red-200 rounded-lg"><p class="text-red-700 text-sm">Token tidak valid</p></div>';
        return;
      }

      var snapAvailable = false;
      var snapEmbedFunction = null;
      
      if (typeof window.snap !== 'undefined' && typeof window.snap.embed === 'function') {
        snapAvailable = true;
        snapEmbedFunction = window.snap.embed;
      } else if (typeof snap !== 'undefined' && typeof snap.embed === 'function') {
        snapAvailable = true;
        snapEmbedFunction = snap.embed;
        window.snap = snap;
      }

      if (!snapAvailable || !snapEmbedFunction) {
        setTimeout(embedSnap, 500);
        return;
      }

      var container = document.getElementById('snap-container');
      if (!container) {
        console.error('Snap container not found');
        return;
      }

      // Mark as embedded before calling to prevent multiple calls
      snapEmbedded = true;

      try {
        // Show loading state
        container.innerHTML = '<div class="text-center py-8"><svg class="animate-spin h-8 w-8 text-emerald-600 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><p class="text-sm text-gray-600">Memuat metode pembayaran...</p></div>';
        
        // Small delay to ensure container is ready
        setTimeout(function() {
          // Clear container before embedding
          container.innerHTML = '';
          
          // Embed Snap inline (tidak popup)
          snapEmbedFunction(snapToken, {
            embedId: 'snap-container',
            onSuccess: function(result){
              window.location.href = '{{ route("reservasi.finish", $reservasi->ID_Reservasi) }}';
            },
            onPending: function(result){
              window.location.href = '{{ route("reservasi.finish", $reservasi->ID_Reservasi) }}';
            },
            onError: function(result){
              alert('Terjadi kesalahan saat memproses pembayaran.');
              snapEmbedded = false; // Reset flag on error
            },
            onClose: function(){
              // User menutup payment, tidak perlu redirect
            }
          });
        }, 100);
      } catch (error) {
        console.error('Snap embed error:', error);
        snapEmbedded = false; // Reset flag on error
        container.innerHTML = '<div class="p-4 bg-red-50 border border-red-200 rounded-lg"><p class="text-red-700 text-sm">Gagal memuat metode pembayaran: ' + (error.message || 'Unknown error') + '</p></div>';
      }
    }
    
    function waitForSnap(callback, maxAttempts = 30) {
      if (snapCheckInterval) clearInterval(snapCheckInterval);
      
      var attempts = 0;
      snapCheckInterval = setInterval(function() {
        attempts++;
        if (checkSnapReady()) {
          clearInterval(snapCheckInterval);
          snapCheckInterval = null;
          if (callback) callback();
        } else if (attempts >= maxAttempts) {
          clearInterval(snapCheckInterval);
          snapCheckInterval = null;
          document.getElementById('snap-container').innerHTML = '<div class="p-4 bg-red-50 border border-red-200 rounded-lg"><p class="text-red-700 text-sm">Gagal memuat Midtrans</p></div>';
        }
      }, 500);
    }
    
    // Use single event listener to prevent multiple calls
    (function() {
      var initialized = false;
      
      function initSnap() {
        if (initialized) return;
        initialized = true;

        if (!snapToken || snapToken.trim() === '' || snapToken.length < 10) {
          document.getElementById('snap-container').innerHTML = '<div class="p-4 bg-red-50 border border-red-200 rounded-lg"><p class="text-red-700 text-sm">Token tidak valid</p></div>';
          return;
        }
        
        waitForSnap(function() {
          embedSnap();
        });
      }

      // Try on DOMContentLoaded first
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSnap);
      } else {
        // DOM already loaded
        initSnap();
      }
    })();
  </script>
</body>
</html>
