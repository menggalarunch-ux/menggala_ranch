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
    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.5; }
    }
    .loading-pulse {
      animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    .card-hover {
      transition: all 0.3s ease;
    }
    .card-hover:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-white to-slate-50 min-h-screen py-8 md:py-12">
  
  <div class="max-w-5xl mx-auto px-4 md:px-6">
    
    <!-- Header -->
    <div class="text-center mb-8">
      <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">Pembayaran Reservasi</h1>
      <p class="text-gray-600">Selesaikan pembayaran Anda untuk menyelesaikan reservasi</p>
    </div>

    <div class="grid md:grid-cols-3 gap-6 md:gap-8">
      
      <!-- Detail Reservasi Card -->
      <div class="md:col-span-2 space-y-6">
        
        <!-- Informasi Reservasi -->
        <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8 card-hover">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Detail Reservasi</h2>
          </div>
          
          <div class="space-y-4">
            <!-- Kode Reservasi -->
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
              <div class="flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                </svg>
                <span class="text-gray-700 font-medium">Kode Reservasi</span>
              </div>
              <span class="text-gray-800 font-bold font-mono">{{ $reservasi->Kode_Reservasi }}</span>
            </div>

            <!-- Paket Wisata -->
            <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-100">
              <div class="flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <div class="flex-1">
                  <p class="text-sm text-gray-600 mb-1">Paket Wisata</p>
                  <p class="text-lg font-semibold text-gray-800">{{ $reservasi->paketWisata->Nama_Paket ?? 'Paket Wisata' }}</p>
                </div>
              </div>
            </div>

            <!-- Informasi Detail -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <!-- Jumlah Pengunjung -->
              <div class="p-4 bg-white border border-gray-200 rounded-xl">
                <div class="flex items-center gap-2 mb-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                  <span class="text-sm text-gray-600">Jumlah Pengunjung</span>
                </div>
                <p class="text-xl font-bold text-gray-800">{{ $reservasi->Jumlah_Tiket }} <span class="text-sm font-normal text-gray-600">orang</span></p>
              </div>

              <!-- Tanggal Kunjungan -->
              <div class="p-4 bg-white border border-gray-200 rounded-xl">
                <div class="flex items-center gap-2 mb-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                  <span class="text-sm text-gray-600">Tanggal Kunjungan</span>
                </div>
                <p class="text-xl font-bold text-gray-800">{{ \Carbon\Carbon::parse($reservasi->Tanggal_Reservasi)->format('d M Y') }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($reservasi->Tanggal_Reservasi)->locale('id')->isoFormat('dddd') }}</p>
              </div>
            </div>

            <!-- Customer Info -->
            <div class="p-4 bg-blue-50 rounded-xl border border-blue-100">
              <div class="flex items-center gap-2 mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="text-sm font-semibold text-blue-700">Informasi Pelanggan</span>
              </div>
              <p class="text-gray-800 font-medium">{{ $reservasi->customer->Nama_Customer ?? 'N/A' }}</p>
              <p class="text-sm text-gray-600 mt-1">{{ $reservasi->customer->Email ?? 'N/A' }}</p>
            </div>
          </div>
        </div>

        <!-- Metode Pembayaran Info -->
        <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
              </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Metode Pembayaran</h2>
          </div>
          <p class="text-gray-600 text-sm mb-4">Pilih metode pembayaran yang tersedia setelah klik tombol "Bayar Sekarang"</p>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <!-- Virtual Account -->
            <div class="p-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl border border-blue-200 text-center hover:shadow-md transition-shadow">
              <div class="flex justify-center mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
              </div>
              <p class="text-xs font-semibold text-gray-700">Virtual Account</p>
            </div>
            
            <!-- E-Wallet -->
            <div class="p-4 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl border border-purple-200 text-center hover:shadow-md transition-shadow">
              <div class="flex justify-center mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
              </div>
              <p class="text-xs font-semibold text-gray-700">E-Wallet</p>
            </div>
            
            <!-- QRIS -->
            <div class="p-4 bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-xl border border-emerald-200 text-center hover:shadow-md transition-shadow">
              <div class="flex justify-center mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
              </div>
              <p class="text-xs font-semibold text-gray-700">QRIS</p>
            </div>
            
            <!-- Credit Card -->
            <div class="p-4 bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl border border-indigo-200 text-center hover:shadow-md transition-shadow">
              <div class="flex justify-center mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
              </div>
              <p class="text-xs font-semibold text-gray-700">Credit Card</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar: Total & Payment Button -->
      <div class="md:col-span-1">
        <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-6">
          <!-- Total Pembayaran -->
          <div class="mb-6">
            <h3 class="text-sm font-semibold text-gray-600 mb-4">Ringkasan Pembayaran</h3>
            <div class="space-y-3">
              <div class="flex justify-between text-gray-700">
                <span>Subtotal</span>
                <span>Rp {{ number_format($reservasi->Total_Harga, 0, ',', '.') }}</span>
              </div>
              <div class="flex justify-between text-gray-700">
                <span>Biaya Layanan</span>
                <span class="text-emerald-600">Gratis</span>
              </div>
              <div class="border-t border-gray-200 pt-3 mt-3">
                <div class="flex justify-between items-center">
                  <span class="text-lg font-semibold text-gray-800">Total</span>
                  <span class="text-2xl font-bold text-emerald-600">Rp {{ number_format($reservasi->Total_Harga, 0, ',', '.') }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Payment Button -->
          <div id="snap-container" class="space-y-4">
            <button id="pay-button" 
                    class="w-full bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white font-bold py-4 px-6 rounded-xl shadow-lg transition-all duration-300 transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none flex items-center justify-center gap-2 loading-pulse" 
                    disabled>
              <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span>Memuat...</span>
            </button>
            
            @if(empty($snapToken))
            <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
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
            @endif

            <!-- Security Info -->
            <div class="pt-4 border-t border-gray-200">
              <div class="flex items-center gap-2 text-xs text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span>Pembayaran terjamin aman oleh sistem</span>
              </div>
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
    
    function checkSnapReady() {
      if (typeof window.snap !== 'undefined' && typeof window.snap.pay === 'function') {
        snapReady = true;
        var payButton = document.getElementById('pay-button');
        if (payButton) {
          payButton.disabled = false;
          payButton.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg><span>Bayar Sekarang</span>';
          payButton.classList.remove('loading-pulse');
        }
        return true;
      }
      if (typeof snap !== 'undefined' && typeof snap.pay === 'function') {
        window.snap = snap;
        snapReady = true;
        var payButton = document.getElementById('pay-button');
        if (payButton) {
          payButton.disabled = false;
          payButton.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg><span>Bayar Sekarang</span>';
          payButton.classList.remove('loading-pulse');
        }
        return true;
      }
      return false;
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
          var payButton = document.getElementById('pay-button');
          if (payButton) {
            payButton.disabled = true;
            payButton.innerHTML = '<span>Error: Midtrans tidak dapat dimuat</span>';
            payButton.classList.add('bg-red-500', 'hover:bg-red-600');
            payButton.classList.remove('loading-pulse');
          }
        }
      }, 500);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
      if (!snapToken || snapToken.trim() === '' || snapToken.length < 10) {
        var payButton = document.getElementById('pay-button');
        if (payButton) {
          payButton.disabled = true;
          payButton.innerHTML = '<span>Error: Token tidak valid</span>';
          payButton.classList.add('bg-red-500', 'hover:bg-red-600');
          payButton.classList.remove('loading-pulse');
        }
        return;
      }
      
      waitForSnap(function() {
        var payButton = document.getElementById('pay-button');
        if (payButton) {
          payButton.disabled = false;
          payButton.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg><span>Bayar Sekarang</span>';
          payButton.classList.remove('loading-pulse');
        }
      });
    });

    window.addEventListener('load', function() {
      if (checkSnapReady()) return;
      if (!snapReady) {
        waitForSnap(function() {
          var payButton = document.getElementById('pay-button');
          if (payButton && payButton.disabled) {
            payButton.disabled = false;
            payButton.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg><span>Bayar Sekarang</span>';
            payButton.classList.remove('loading-pulse');
          }
        });
      }
    });

    document.addEventListener('DOMContentLoaded', function() {
      var payButton = document.getElementById('pay-button');
      if (!payButton) return;
      
      payButton.addEventListener('click', function (e) {
        e.preventDefault();
        
        var snapAvailable = false;
        var snapPayFunction = null;
        
        if (typeof window.snap !== 'undefined' && typeof window.snap.pay === 'function') {
          snapAvailable = true;
          snapPayFunction = window.snap.pay;
        } else if (typeof snap !== 'undefined' && typeof snap.pay === 'function') {
          snapAvailable = true;
          snapPayFunction = snap.pay;
          window.snap = snap;
        }
        
        if (!snapAvailable || !snapPayFunction) {
          alert('Midtrans belum siap. Silakan tunggu beberapa detik dan coba lagi.');
          waitForSnap(function() {
            alert('Midtrans sudah siap. Silakan klik tombol "Bayar Sekarang" lagi.');
          }, 10);
          return;
        }

        if (!snapToken || snapToken.trim() === '') {
          alert('Error: Token pembayaran tidak valid.');
          return;
        }

        payButton.disabled = true;
        payButton.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Memproses...</span>';
        
        try {
          snapPayFunction(snapToken, {
            onSuccess: function(result){
              window.location.href = '{{ route("reservasi.finish", $reservasi->ID_Reservasi) }}';
            },
            onPending: function(result){
              alert('Pembayaran Anda sedang diproses. Silakan selesaikan pembayaran.');
              window.location.href = '{{ route("reservasi.finish", $reservasi->ID_Reservasi) }}';
            },
            onError: function(result){
              var errorMsg = 'Terjadi kesalahan saat memproses pembayaran.';
              if (result && result.status_message) {
                errorMsg += '\n' + result.status_message;
              }
              alert(errorMsg);
              payButton.disabled = false;
              payButton.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg><span>Bayar Sekarang</span>';
            },
            onClose: function(){
              payButton.disabled = false;
              payButton.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg><span>Bayar Sekarang</span>';
            }
          });
        } catch (error) {
          alert('Error: ' + (error.message || 'Terjadi kesalahan saat membuka popup pembayaran'));
          payButton.disabled = false;
          payButton.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg><span>Bayar Sekarang</span>';
        }
      });
    });
  </script>
</body>
</html>
