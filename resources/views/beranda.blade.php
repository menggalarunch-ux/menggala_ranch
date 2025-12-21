<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menggala Ranch</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    html { scroll-behavior: smooth; }
    /* jarak aman saat scroll ke section agar tidak tertutup navbar */
    section { scroll-margin-top: 90px; }

    /* Fade-in on scroll */
    [data-reveal] {
      opacity: 0;
      transform: translateY(24px) scale(0.98);
      transition: opacity .6s ease, transform .6s ease;
      will-change: opacity, transform;
    }
    [data-reveal].show {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
    
    /* Ensure hamburger menu is visible on mobile */
    @media (max-width: 767px) {
      #mobileBtn {
        display: flex !important;
        visibility: visible !important;
      }
    }
    
    /* Responsive text wrapping */
    .break-words {
      word-wrap: break-word;
      overflow-wrap: break-word;
      max-width: 100%;
    }
  </style>
</head>
<body class="font-sans bg-gray-50">

<!-- <script>
    window.addEventListener('scroll', function() {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('bg-white', 'shadow-md', 'border-b', 'border-gray-200');
        navbar.classList.remove('bg-transparent');
        
        // Update text colors to dark when navbar has white background
        navbar.querySelector('h1').classList.remove('text-white');
        navbar.querySelector('h1').classList.add('text-gray-800');
        
        const links = navbar.querySelectorAll('ul li a');
        links.forEach(link => {
          link.classList.remove('text-white');
          link.classList.add('text-gray-700');
          link.classList.remove('hover:text-blue-300');
          link.classList.add('hover:text-blue-600');
          
          // Update underline color
          link.classList.remove('after:bg-blue-300');
          link.classList.add('after:bg-blue-600');
        });
      } else {
        navbar.classList.remove('bg-white', 'shadow-md', 'border-b', 'border-gray-200');
        navbar.classList.add('bg-transparent');
        
        // Revert text colors to white when navbar is transparent
        navbar.querySelector('h1').classList.remove('text-gray-800');
        navbar.querySelector('h1').classList.add('text-white');
        
        const links = navbar.querySelectorAll('ul li a');
        links.forEach(link => {
          link.classList.remove('text-gray-700');
          link.classList.add('text-white');
          link.classList.remove('hover:text-blue-600');
          link.classList.add('hover:text-blue-300');
          
          // Revert underline color
          link.classList.remove('after:bg-blue-600');
          link.classList.add('after:bg-blue-300');
        });
      }
    });
</script> -->

<!-- Navbar -->
<nav id="navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-300 bg-transparent">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-4 flex justify-between items-center relative">

    <!-- Logo -->
    <a href="{{ url('/') }}" class="z-10 flex items-center">
      <img id="navbarLogo" src="{{ asset('assets/logo2.png') }}" alt="Menggala Ranch" class="h-14 sm:h-18 md:h-20 lg:h-24 w-auto object-contain transition-all duration-300 brightness-0 invert">
    </a>

    <!-- Desktop Menu - Centered -->
    <ul class="hidden md:flex space-x-8 text-white font-medium text-base lg:text-lg absolute left-1/2 transform -translate-x-1/2">
      <li><a href="#" class="relative hover:text-emerald-300 transition-colors duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-emerald-300 after:transition-all after:duration-300 hover:after:w-full">Beranda</a></li>
      <li><a href="#tentang" class="relative hover:text-emerald-300 transition-colors duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-emerald-300 after:transition-all after:duration-300 hover:after:w-full">Tentang Kami</a></li>
      <li><a href="#paket" class="relative hover:text-emerald-300 transition-colors duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-emerald-300 after:transition-all after:duration-300 hover:after:w-full">Paket</a></li>
      <li><a href="#review" class="relative hover:text-emerald-300 transition-colors duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-emerald-300 after:transition-all after:duration-300 hover:after:w-full">Testimoni</a></li>
      <li><a href="#kontak" class="relative hover:text-emerald-300 transition-colors duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-emerald-300 after:transition-all after:duration-300 hover:after:w-full">Kontak Kami</a></li>
      <li><a href="#artikel" class="relative hover:text-emerald-300 transition-colors duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-emerald-300 after:transition-all after:duration-300 hover:after:w-full">Artikel</a></li>
    </ul>

    <!-- Desktop Buttons -->
    <div class="space-x-3 hidden md:flex items-center z-10">
      @if(session('jwt_token') && session('user_type') === 'customer')
        <!-- Dropdown Menu -->
        <div class="relative group">
          <button class="flex items-center gap-2 text-white font-medium px-4 py-2 hover:text-emerald-300 transition rounded-lg hover:bg-white/10">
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
        <!-- WhatsApp Icon Button -->
        <a href="https://wa.me/628876634529?text={{ rawurlencode('Halo Menggala Ranch, saya ingin bertanya tentang paket wisata dan reservasi') }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-11 h-11 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white transition-all duration-300 hover:scale-110 hover:shadow-lg" title="Hubungi via WhatsApp">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M20.52 3.48A11.91 11.91 0 0012 0a12 12 0 00-10.3 17.93L0 24l6.22-1.65A12 12 0 0024 12a12 12 0 00-3.48-8.52zM12 22a10 10 0 01-5.37-1.56l-.39-.24-3.7.98.99-3.6-.25-.41A10 10 0 1112 22zm5.44-7.2c-.3-.15-1.78-.88-2.06-.98s-.48-.15-.68.15-.78.98-.95 1.18-.35.22-.64.07a8.11 8.11 0 01-2.38-1.47 8.9 8.9 0 01-1.65-2.06c-.17-.3 0-.46.13-.62s.3-.35.45-.55.2-.3.3-.49a.55.55 0 00-.03-.53c-.08-.15-.68-1.62-.93-2.22s-.49-.51-.68-.52l-.58-.01a1.1 1.1 0 00-.8.37c-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08a10.85 10.85 0 004 3.62c.56.24 1 .38 1.35.49.57.18 1.09.15 1.5.09a2.45 2.45 0 001.62-1.14c.2-.34.2-.62.14-.76s-.26-.2-.56-.35z"/>
          </svg>
        </a>
      @endif
    </div>

    <!-- Mobile Button -->
    <button id="mobileBtn" class="md:hidden flex items-center justify-center w-12 h-12 rounded-xl text-white hover:bg-white/10 transition z-50 relative">
      <svg id="iconHamburger" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
      <svg id="iconClose" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>

  </div>

  <!-- Mobile Menu -->
  <div id="mobileMenu" class="hidden md:hidden absolute top-full left-1/2 -translate-x-1/2 mt-2 w-[90%] max-w-sm py-6 px-6 space-y-4 origin-top transition-all duration-300 scale-95 opacity-0 pointer-events-none bg-white rounded-2xl shadow-2xl border border-gray-200 z-40">

    <a href="#" class="block text-gray-800 font-medium text-base hover:text-emerald-600 transition py-1.5">Beranda</a>
    <a href="#tentang" class="block text-gray-800 font-medium text-base hover:text-emerald-600 transition py-1.5">Tentang Kami</a>
    <a href="#paket" class="block text-gray-800 font-medium text-base hover:text-emerald-600 transition py-1.5">Paket</a>
    <a href="#review" class="block text-gray-800 font-medium text-base hover:text-emerald-600 transition py-1.5">Testimoni</a>
    <a href="#kontak" class="block text-gray-800 font-medium text-base hover:text-emerald-600 transition py-1.5">Kontak Kami</a>
    <a href="#artikel" class="block text-gray-800 font-medium text-base hover:text-emerald-600 transition py-1.5">Artikel</a>

    @if(session('jwt_token') && session('user_type') === 'customer')
    <div class="pt-4 border-t border-gray-200">
      <p class="text-gray-700 font-semibold mb-3">Menu</p>
      <a href="{{ route('customer.dashboard') }}" class="block text-gray-700 font-medium hover:text-blue-600 transition py-2 pl-4 border-l-2 border-transparent hover:border-blue-500">
        Dashboard
      </a>
      <a href="{{ route('customer.profile') }}" class="block text-gray-700 font-medium hover:text-blue-600 transition py-2 pl-4 border-l-2 border-transparent hover:border-blue-500">
        Profile
      </a>
      <a href="{{ route('customer.pesanan') }}" class="block text-gray-700 font-medium hover:text-blue-600 transition py-2 pl-4 border-l-2 border-transparent hover:border-blue-500">
        Pesanan Saya
      </a>
      <a href="{{ route('customer.ulasan') }}" class="block text-gray-700 font-medium hover:text-blue-600 transition py-2 pl-4 border-l-2 border-transparent hover:border-blue-500">
        Ulasan Saya
      </a>
      <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf
        <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm font-medium">
          Logout
        </button>
      </form>
    </div>
    @else
    <div class="pt-4 border-t border-gray-200">
      <!-- WhatsApp Icon Button -->
      <a href="https://wa.me/628876634529?text={{ rawurlencode('Halo Menggala Ranch, saya ingin bertanya tentang paket wisata dan reservasi') }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-full h-12 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white transition-all duration-300" title="Hubungi via WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
          <path d="M20.52 3.48A11.91 11.91 0 0012 0a12 12 0 00-10.3 17.93L0 24l6.22-1.65A12 12 0 0024 12a12 12 0 00-3.48-8.52zM12 22a10 10 0 01-5.37-1.56l-.39-.24-3.7.98.99-3.6-.25-.41A10 10 0 1112 22zm5.44-7.2c-.3-.15-1.78-.88-2.06-.98s-.48-.15-.68.15-.78.98-.95 1.18-.35.22-.64.07a8.11 8.11 0 01-2.38-1.47 8.9 8.9 0 01-1.65-2.06c-.17-.3 0-.46.13-.62s.3-.35.45-.55.2-.3.3-.49a.55.55 0 00-.03-.53c-.08-.15-.68-1.62-.93-2.22s-.49-.51-.68-.52l-.58-.01a1.1 1.1 0 00-.8.37c-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08a10.85 10.85 0 004 3.62c.56.24 1 .38 1.35.49.57.18 1.09.15 1.5.09a2.45 2.45 0 001.62-1.14c.2-.34.2-.62.14-.76s-.26-.2-.56-.35z"/>
        </svg>
      </a>
    </div>
    @endif

  </div>
</nav>


<!-- Hero Section -->
<section class="relative mt-0">
  <div class="relative">
    <img src="{{ asset('assets/hero-section.jpg') }}"
         alt="Menggala Ranch"
         class="w-full h-[400px] sm:h-[500px] md:h-[600px] lg:h-[750px] object-cover brightness-75">

    <!-- Overlay gradient (opsional untuk kontras teks) -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/30 to-black/50"></div>

    <!-- Swiss of Java Card -->
    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 z-20 w-[90%] md:w-[80%] lg:w-[70%]">
  <div class="bg-white text-gray-800 rounded-2xl shadow-2xl px-6 sm:px-8 md:px-10 py-6 sm:py-8 text-center border border-gray-200" data-reveal>
    <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-emerald-700 mb-2">
      Swiss Of Java
    </h2>
    <p class="text-base sm:text-lg md:text-xl">
      Saatnya bermain dan belajar bersama hewan-hewan di Menggala Ranch!
    </p>
  </div>
</div>

</div>
</section>

<!-- Spacer section to create proper separation -->
<section class="h-12 sm:h-16 md:h-20 bg-transparent"></section>

 <!-- Tentang Kami Section -->
<section id="tentang" class="py-12 sm:py-16 md:py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 grid md:grid-cols-2 gap-8 md:gap-12 items-center" data-reveal>
    
    <!-- Gambar -->
    <div class="rounded-xl overflow-hidden shadow-lg order-2 md:order-1">
      <img src="{{ asset('assets/about.png') }}" 
           alt="Peternakan Menggala Ranch" 
           class="w-full h-[250px] sm:h-[300px] md:h-[350px] object-cover">
    </div>

    <!-- Teks -->
    <div data-reveal class="order-1 md:order-2">
      <h3 class="text-2xl sm:text-3xl md:text-4xl font-bold text-emerald-700 mb-4 sm:mb-6 text-center md:text-left">
        Tentang Menggala Ranch
      </h3>

      <div class="space-y-4 sm:space-y-5 text-gray-700 leading-relaxed text-justify text-sm sm:text-base">
        <p class="italic break-words">
          "Jelajahi keajaiban alam tersembunyi di Jawa Tengah! Manggala Ranch, 
          'Swiss of Java' di Banyumas, hadir sebagai destinasi unik yang menawarkan 
          lebih dari sekadar rekreasi. Terletak di perbukitan dengan pemandangan 
          hijau yang memukau dan udara sejuk khas pedesaan New Zealand, tempat ini 
          adalah peternakan luas tempat pengunjung dapat mengenal berbagai hewan 
          seperti domba dan kelinci. Sempurna sebagai wisata keluarga, Manggala Ranch 
          menjanjikan pengalaman rekreasi yang mendidik di tengah keasrian alam yang bersih."
        </p>

        <p class="italic break-words">
          "Lupakan sejenak hiruk pikuk kota, dan sambut ketenangan pegunungan. 
          Manggala Ranch, 'Swiss of Java' di Banyumas, hadir sebagai destinasi 
          unik yang menawarkan lebih dari sekadar rekreasi."
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Daftar Paket -->
<section id="paket" class="py-12 sm:py-16 md:py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 text-center">
    
    <!-- Judul -->
    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-emerald-700 mb-2 sm:mb-3">
      Daftar Paket
    </h2>
    <p class="text-sm sm:text-base text-gray-600 mb-8 sm:mb-12 px-4">
      Jelajahi Paket Wisata Terbaik Menggala Ranch di Banyumas, Jawa Tengah
    </p>

    <!-- Grid Card -->
    @if($pakets && $pakets->count() > 0)
      <div class="grid gap-6 sm:gap-8 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($pakets as $paket)
          <div class="bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 p-4 sm:p-6 text-left" data-reveal>
            <h3 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3 sm:mb-4 break-words">{{ $paket->Nama_Paket }}</h3>

            <!-- Gambar dengan radius di dalam card -->
            <div class="rounded-2xl overflow-hidden mb-3 sm:mb-4">
              @if($paket->Gambar_Card)
                <img src="{{ asset('storage/' . $paket->Gambar_Card) }}" alt="{{ $paket->Nama_Paket }}" class="w-full h-40 sm:h-48 md:h-52 object-cover">
              @else
                <img src="{{ asset('assets/about.png') }}" alt="{{ $paket->Nama_Paket }}" class="w-full h-40 sm:h-48 md:h-52 object-cover">
              @endif
            </div>

            <!-- Deskripsi Singkat -->
            @if($paket->Deskripsi_Singkat)
              <p class="text-xs sm:text-sm text-gray-600 mb-3 sm:mb-4 line-clamp-2 break-words">{{ $paket->Deskripsi_Singkat }}</p>
            @endif

            <!-- Dinamis Rating -->
            <div class="flex items-center mb-3 sm:mb-4 text-xs sm:text-sm">
              <div class="flex space-x-1">
                @for($i = 1; $i <= 5; $i++)
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 sm:w-4 sm:h-4 {{ $i <= round($paket->rating ?? 0) ? 'text-amber-500 fill-amber-500' : 'text-gray-300' }}" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                  </svg>
                @endfor
              </div>
              <span class="text-gray-500 ml-2">{{ number_format($paket->rating ?? 0, 1) }} / 5</span>
              @if($paket->total_ulasan > 0)
                <span class="text-gray-400 text-xs ml-1">({{ $paket->total_ulasan }})</span>
              @endif
            </div>

            <!-- Harga dan tombol aksi -->
            <div class="flex items-center justify-between flex-wrap gap-2">
              <div>
                <p class="text-gray-900 font-extrabold text-lg sm:text-xl md:text-2xl leading-tight break-words">Rp {{ number_format($paket->Harga_Tiket ?? 0, 0, ',', '.') }}<span class="text-gray-600 text-xs sm:text-sm font-normal"> /</span></p>
                <p class="text-gray-500 text-xs sm:text-sm">orang</p>
              </div>
              <a href="{{ route('paket.detail', ['slug' => $paket->Slug ?? $paket->ID_Paket]) }}" 
                  class="bg-emerald-600 text-white px-4 sm:px-5 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-medium hover:bg-emerald-700 hover:shadow-md transition whitespace-nowrap">
                  Lanjut
              </a>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="text-center py-12 sm:py-16">
        <!-- Empty State Illustration -->
        <div class="max-w-md mx-auto mb-6">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300" class="w-full h-auto max-h-64">
            <!-- Background circle -->
            <circle cx="200" cy="120" r="100" fill="#f0fdf4" opacity="0.5"/>
            
            <!-- Main illustration: Person with magnifying glass -->
            <g transform="translate(200, 150)">
              <!-- Person -->
              <g>
                <!-- Head -->
                <circle cx="0" cy="-50" r="22" fill="#1f2937"/>
                <!-- Hair -->
                <path d="M -18 -50 Q -20 -60 -15 -65 Q -10 -70 0 -70 Q 10 -70 15 -65 Q 20 -60 18 -50" fill="#1f2937"/>
                
                <!-- Body -->
                <rect x="-18" y="-28" width="36" height="45" rx="8" fill="#22c55e"/>
                
                <!-- Arms -->
                <ellipse cx="-25" y="-10" rx="8" ry="20" fill="#22c55e"/>
                <ellipse cx="25" y="-10" rx="8" ry="20" fill="#22c55e"/>
                
                <!-- Hands -->
                <circle cx="-25" cy="12" r="6" fill="#fbbf24"/>
                <circle cx="25" cy="12" r="6" fill="#fbbf24"/>
                
                <!-- Legs -->
                <rect x="-12" y="17" width="10" height="30" rx="5" fill="#4b5563"/>
                <rect x="2" y="17" width="10" height="30" rx="5" fill="#4b5563"/>
                
                <!-- Feet -->
                <ellipse cx="-7" cy="50" rx="8" ry="4" fill="#22c55e"/>
                <ellipse cx="7" cy="50" rx="8" ry="4" fill="#22c55e"/>
              </g>
              
              <!-- Magnifying glass -->
              <g transform="translate(35, -30)">
                <!-- Glass circle -->
                <circle cx="0" cy="0" r="25" fill="none" stroke="#22c55e" stroke-width="3"/>
                <circle cx="0" cy="0" r="20" fill="#ecfdf5" opacity="0.3"/>
                
                <!-- Handle -->
                <line x1="18" y1="18" x2="35" y2="35" stroke="#22c55e" stroke-width="4" stroke-linecap="round"/>
                
                <!-- Question mark inside -->
                <text x="0" y="8" font-family="Arial, sans-serif" font-size="24" font-weight="bold" fill="#22c55e" text-anchor="middle">?</text>
              </g>
            </g>
            
            <!-- Floating elements -->
            <g opacity="0.4">
              <!-- Document icon -->
              <g transform="translate(80, 80)">
                <rect x="0" y="0" width="30" height="40" rx="2" fill="#d1d5db" stroke="#9ca3af" stroke-width="1.5"/>
                <line x1="8" y1="12" x2="22" y2="12" stroke="#9ca3af" stroke-width="1.5"/>
                <line x1="8" y1="18" x2="22" y2="18" stroke="#9ca3af" stroke-width="1.5"/>
                <line x1="8" y1="24" x2="18" y2="24" stroke="#9ca3af" stroke-width="1.5"/>
              </g>
              
              <!-- Folder icon -->
              <g transform="translate(320, 100)">
                <path d="M 0 10 L 0 35 L 35 35 L 35 15 L 20 15 L 15 10 Z" fill="#d1d5db" stroke="#9ca3af" stroke-width="1.5"/>
                <path d="M 0 10 L 15 10 L 20 15 L 0 15 Z" fill="#e5e7eb" stroke="#9ca3af" stroke-width="1.5"/>
              </g>
              
              <!-- Box icon -->
              <g transform="translate(50, 200)">
                <rect x="0" y="0" width="25" height="25" rx="2" fill="#d1d5db" stroke="#9ca3af" stroke-width="1.5"/>
                <rect x="0" y="0" width="25" height="8" rx="2" fill="#e5e7eb" stroke="#9ca3af" stroke-width="1.5"/>
              </g>
            </g>
          </svg>
        </div>
        
        <!-- Empty State Text -->
        <h3 class="text-xl sm:text-2xl font-semibold text-gray-700 mb-2">
          Tidak ada data
        </h3>
        <p class="text-sm sm:text-base text-gray-500">
          Kami tidak menemukan data untuk ditampilkan.
        </p>
      </div>
    @endif
  </div>
</section>

<!-- Review Section -->
<section id="review" class="py-12 sm:py-16 md:py-20 bg-gray-100">
<style>
    /* Hilangkan scrollbar */
    #reviewCarousel [data-slider]::-webkit-scrollbar { display: none; }
    #reviewCarousel [data-slider] { -ms-overflow-style: none; scrollbar-width: none; }

    /* Animasi smooth scroll */
    [data-slider] {
      scroll-behavior: smooth;
    }
  </style>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12" data-reveal>
    <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-emerald-700 text-center mb-8 sm:mb-12 md:mb-14">
      Apa Kata Pelanggan Tentang Kami
    </h2>

    <div id="reviewCarousel" class="relative">
      <!-- Track -->
      <div class="flex overflow-x-auto snap-x snap-mandatory gap-8 px-4 pb-10 pt-6" data-slider>
        
        <!-- Slide -->
        <div class="relative min-w-[85%] sm:min-w-[70%] md:min-w-[65%] lg:min-w-[40%] snap-center">
          <div class="bg-white rounded-3xl shadow-xl p-6 sm:p-8 md:p-10 pt-12 sm:pt-14 text-center relative overflow-visible" data-reveal>
            <div class="absolute -top-8 sm:-top-10 left-1/2 -translate-x-1/2">
              <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e?q=80&w=200&h=200&fit=crop" alt="Avatar"
                   class="w-16 h-16 sm:w-20 sm:h-20 rounded-full ring-4 ring-white shadow-md object-cover">
            </div>
            <h4 class="mt-5 sm:mt-6 font-semibold text-gray-800 text-base sm:text-lg">Hanafi</h4>
            <div class="flex justify-center mt-2 mb-3 text-yellow-400" data-stars="5">
              <!-- icon bintang akan diisi dinamis -->
            </div>
            <p class="text-gray-600 text-sm sm:text-base px-2 break-words">Tempatnya keren bangettt....</p>
          </div>
        </div>

        <div class="relative min-w-[85%] sm:min-w-[70%] md:min-w-[65%] lg:min-w-[40%] snap-center">
          <div class="bg-white rounded-3xl shadow-xl p-6 sm:p-8 md:p-10 pt-12 sm:pt-14 text-center relative overflow-visible" data-reveal>
            <div class="absolute -top-8 sm:-top-10 left-1/2 -translate-x-1/2">
              <img src="https://images.unsplash.com/photo-1527980965255-d3b416303d12?q=80&w=200&h=200&fit=crop" alt="Avatar"
                   class="w-16 h-16 sm:w-20 sm:h-20 rounded-full ring-4 ring-white shadow-md object-cover">
            </div>
            <h4 class="mt-5 sm:mt-6 font-semibold text-gray-800 text-base sm:text-lg">Sinta</h4>
            <div class="flex justify-center mt-2 mb-3 text-yellow-400" data-stars="4">
            </div>
            <p class="text-gray-600 text-sm sm:text-base px-2 break-words">Pelayanan ramah, anak-anak betah dan senang belajar.</p>
          </div>
        </div>

        <div class="relative min-w-[85%] sm:min-w-[70%] md:min-w-[65%] lg:min-w-[40%] snap-center">
          <div class="bg-white rounded-3xl shadow-xl p-6 sm:p-8 md:p-10 pt-12 sm:pt-14 text-center relative overflow-visible" data-reveal>
            <div class="absolute -top-8 sm:-top-10 left-1/2 -translate-x-1/2">
              <img src="https://images.unsplash.com/photo-1544723795-3fb6469f5b39?q=80&w=200&h=200&fit=crop" alt="Avatar"
                   class="w-16 h-16 sm:w-20 sm:h-20 rounded-full ring-4 ring-white shadow-md object-cover">
            </div>
            <h4 class="mt-5 sm:mt-6 font-semibold text-gray-800 text-base sm:text-lg">Bagas</h4>
            <div class="flex justify-center mt-2 mb-3 text-yellow-400" data-stars="5">
            </div>
            <p class="text-gray-600 text-sm sm:text-base px-2 break-words">Pemandangan cakep, suasana adem. Recommended!</p>
          </div>
        </div>
      </div>

      <!-- Dots -->
      <div class="flex items-center justify-center space-x-3 mt-6" id="reviewDots">
        <button class="w-3 h-3 rounded-full bg-emerald-600" data-dot="0"></button>
        <button class="w-3 h-3 rounded-full bg-emerald-300" data-dot="1"></button>
        <button class="w-3 h-3 rounded-full bg-emerald-300" data-dot="2"></button>
      </div>
    </div>
  </div>
</section>

<!-- Contact Us Section -->
<section id="kontak" class="py-12 sm:py-16 md:py-20 bg-white relative">
  <div class="absolute inset-0 pointer-events-none">
    <div class="w-40 h-40 bg-emerald-100 rounded-full blur-3xl opacity-60 absolute -top-10 -left-10"></div>
    <div class="w-32 h-32 bg-blue-100 rounded-full blur-2xl opacity-60 absolute bottom-10 right-10"></div>
  </div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 relative">
    <div class="text-center mb-8 sm:mb-12">
      <!-- <span class="inline-block px-4 py-1 rounded-full bg-emerald-50 text-emerald-700 text-sm font-semibold shadow-sm">Hubungi Kami</span> -->
      <h2 class="mt-4 text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-800">Butuh bantuan?</h2>
      <p class="mt-2 text-sm sm:text-base text-gray-600 px-4">Tim Menggala Ranch siap membantu Anda. Silakan pilih cara kontak di bawah ini.</p>
    </div>

    <div class="grid md:grid-cols-2 gap-6 sm:gap-8 md:gap-10">
      <!-- Info Cards -->
      <div class="space-y-6">
        <!-- WhatsApp -->
        <div class="bg-white rounded-2xl shadow-lg p-4 sm:p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300" data-reveal>
          <div class="flex items-start gap-3 sm:gap-4">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shadow flex-shrink-0">
              <!-- phone icon -->
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.188 3.563a1 1 0 01-.272 1.06L9.12 9.88a16.017 16.017 0 006.001 6.001l1.575-1.052a1 1 0 011.06-.272l3.563 1.188A1 1 0 0122 16.72V20a2 2 0 01-2 2h-1C9.163 22 2 14.837 2 6V5z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
              <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-1 sm:mb-2">Chat via WhatsApp</h3>
              <p class="text-xs sm:text-sm text-gray-600 mb-2 sm:mb-3 break-words">Mau tanya cepat? Klik tombol di bawah untuk langsung chat.</p>
              <a href="https://wa.me/628876634529?text={{ rawurlencode('Halo Menggala Ranch, saya ingin bertanya tentang paket wisata dan reservasi') }}" target="_blank" rel="noopener noreferrer" class="mt-2 sm:mt-3 inline-flex items-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl bg-emerald-600 text-white text-xs sm:text-sm font-semibold shadow hover:bg-emerald-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.91 11.91 0 0012 0a12 12 0 00-10.3 17.93L0 24l6.22-1.65A12 12 0 0024 12a12 12 0 00-3.48-8.52zM12 22a10 10 0 01-5.37-1.56l-.39-.24-3.7.98.99-3.6-.25-.41A10 10 0 1112 22zm5.44-7.2c-.3-.15-1.78-.88-2.06-.98s-.48-.15-.68.15-.78.98-.95 1.18-.35.22-.64.07a8.11 8.11 0 01-2.38-1.47 8.9 8.9 0 01-1.65-2.06c-.17-.3 0-.46.13-.62s.3-.35.45-.55.2-.3.3-.49a.55.55 0 00-.03-.53c-.08-.15-.68-1.62-.93-2.22s-.49-.51-.68-.52l-.58-.01a1.1 1.1 0 00-.8.37c-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08a10.85 10.85 0 004 3.62c.56.24 1 .38 1.35.49.57.18 1.09.15 1.5.09a2.45 2.45 0 001.62-1.14c.2-.34.2-.62.14-.76s-.26-.2-.56-.35z"/></svg>
                <span class="whitespace-nowrap">WhatsApp Sekarang</span>
              </a>
            </div>
          </div>
        </div>

        <!-- Alamat -->
        <div class="bg-white rounded-2xl shadow-lg p-4 sm:p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300" data-reveal>
          <div class="flex items-start gap-3 sm:gap-4">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shadow flex-shrink-0">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5 9 6.343 9 8s1.343 3 3 3z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 8c0 7-7.5 12-7.5 12S4.5 15 4.5 8a7.5 7.5 0 1115 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
              <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-1 sm:mb-2">Alamat</h3>
              <p class="text-xs sm:text-sm text-gray-600 mb-2 sm:mb-3 break-words">Hutan, Tumiyang, Kec. Pekuncen, Kabupaten Banyumas, Jawa Tengah</p>
              <div class="mt-2 sm:mt-3 rounded-xl overflow-hidden shadow">
                <iframe title="Lokasi Menggala Ranch" src="https://www.google.com/maps?q=Hutan,+Tumiyang,+Pekuncen,+Banyumas&output=embed" width="100%" height="140" class="sm:h-[160px]" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            </div>
          </div>
        </div>

        <!-- Jam Operasional -->
        <div class="bg-white rounded-2xl shadow-lg p-4 sm:p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300" data-reveal>
          <div class="flex items-start gap-3 sm:gap-4">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shadow flex-shrink-0">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22a10 10 0 100-20 10 10 0 000 20z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
              <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-1 sm:mb-2">Jam Operasional</h3>
              <p class="text-xs sm:text-sm text-gray-600 break-words">Setiap hari pukul 09.00 – 17.00 WIB</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div>
        <div class="bg-white rounded-3xl shadow-lg p-4 sm:p-6 md:p-8 hover:shadow-2xl transition-all duration-300" data-reveal>
          <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 sm:mb-6">Kirim Pesan</h3>
          <form id="contactForm" class="space-y-3 sm:space-y-4" onsubmit="handleEmailSubmit(event)">
            <div>
              <label class="block text-sm sm:text-base text-gray-700 mb-1 sm:mb-2">Nama</label>
              <input type="text" id="c_name" class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-500" placeholder="Nama lengkap" required>
            </div>
            <div>
              <label class="block text-sm sm:text-base text-gray-700 mb-1 sm:mb-2">Email</label>
              <input type="email" id="c_email" class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-500" placeholder="email@contoh.com">
            </div>
            <div>
              <label class="block text-sm sm:text-base text-gray-700 mb-1 sm:mb-2">Pesan</label>
              <textarea id="c_message" rows="4" class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-500 resize-none" placeholder="Tulis pesan Anda" required></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 sm:py-3 rounded-xl bg-emerald-600 text-white text-sm sm:text-base font-semibold shadow hover:bg-emerald-700 transition">Kirim via Email</button>
            <p class="text-xs text-gray-500 mt-1 sm:mt-2">Dengan mengirim, pesan Anda akan diarahkan ke email</p>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Section Artikel -->
<section id="artikel" class="py-12 sm:py-16 md:py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
    <div class="text-center mb-8 sm:mb-12" data-reveal>
      <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-emerald-700 mb-2 sm:mb-3">
        Artikel & Event Terbaru
      </h2>
      <p class="text-sm sm:text-base text-gray-600 px-4">
        Ikuti berita terbaru, tips, dan event seru di Menggala Ranch!
      </p>
    </div>

    @if($artikel && $artikel->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
      @foreach($artikel as $item)
      <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 hover:-translate-y-1" data-reveal>
        <div class="relative h-48 sm:h-56 overflow-hidden">
          @if($item->Gambar_Utama)
          <img src="{{ asset('storage/' . $item->Gambar_Utama) }}" alt="{{ $item->Judul_Artikel }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
          @else
          <img src="{{ asset('assets/about.png') }}" alt="{{ $item->Judul_Artikel }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
          @endif
          <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        </div>
        <div class="p-5 sm:p-6">
          <p class="text-xs text-gray-500 mb-2">
            {{ $item->Tanggal_Publish ? $item->Tanggal_Publish->format('d F Y') : $item->Tanggal_Dibuat->format('d F Y') }}
          </p>
          @if($item->Kategori)
          <span class="inline-block px-2 py-1 mb-2 text-xs font-semibold bg-emerald-100 text-emerald-700 rounded-full">
            {{ $item->Kategori }}
          </span>
          @endif
          <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 line-clamp-2">{{ $item->Judul_Artikel }}</h3>
          <p class="text-sm sm:text-base text-gray-600 mb-4 line-clamp-3">
            {{ $item->Deskripsi_Singkat ?: \Illuminate\Support\Str::limit(strip_tags($item->Isi_Artikel), 120) }}
          </p>
          <a href="{{ route('artikel.detail', ['slug' => $item->Slug]) }}" class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700 font-medium text-sm sm:text-base transition">
            <span>Baca Selengkapnya</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
            </svg>
          </a>
        </div>
      </div>
      @endforeach
    </div>
    @else
    <div class="text-center py-12 sm:py-16">
      <!-- Empty State Illustration -->
      <div class="max-w-md mx-auto mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300" class="w-full h-auto max-h-64">
          <!-- Background circle -->
          <circle cx="200" cy="120" r="100" fill="#f0fdf4" opacity="0.5"/>
          
          <!-- Main illustration: Person with magnifying glass -->
          <g transform="translate(200, 150)">
            <!-- Person -->
            <g>
              <!-- Head -->
              <circle cx="0" cy="-50" r="22" fill="#1f2937"/>
              <!-- Hair -->
              <path d="M -18 -50 Q -20 -60 -15 -65 Q -10 -70 0 -70 Q 10 -70 15 -65 Q 20 -60 18 -50" fill="#1f2937"/>
              
              <!-- Body -->
              <rect x="-18" y="-28" width="36" height="45" rx="8" fill="#22c55e"/>
              
              <!-- Arms -->
              <ellipse cx="-25" y="-10" rx="8" ry="20" fill="#22c55e"/>
              <ellipse cx="25" y="-10" rx="8" ry="20" fill="#22c55e"/>
              
              <!-- Hands -->
              <circle cx="-25" cy="12" r="6" fill="#fbbf24"/>
              <circle cx="25" cy="12" r="6" fill="#fbbf24"/>
              
              <!-- Legs -->
              <rect x="-12" y="17" width="10" height="30" rx="5" fill="#4b5563"/>
              <rect x="2" y="17" width="10" height="30" rx="5" fill="#4b5563"/>
              
              <!-- Feet -->
              <ellipse cx="-7" cy="50" rx="8" ry="4" fill="#22c55e"/>
              <ellipse cx="7" cy="50" rx="8" ry="4" fill="#22c55e"/>
            </g>
            
            <!-- Magnifying glass -->
            <g transform="translate(35, -30)">
              <!-- Glass circle -->
              <circle cx="0" cy="0" r="25" fill="none" stroke="#22c55e" stroke-width="3"/>
              <circle cx="0" cy="0" r="20" fill="#ecfdf5" opacity="0.3"/>
              
              <!-- Handle -->
              <line x1="18" y1="18" x2="35" y2="35" stroke="#22c55e" stroke-width="4" stroke-linecap="round"/>
              
              <!-- Question mark inside -->
              <text x="0" y="8" font-family="Arial, sans-serif" font-size="24" font-weight="bold" fill="#22c55e" text-anchor="middle">?</text>
            </g>
          </g>
          
          <!-- Floating elements -->
          <g opacity="0.4">
            <!-- Document icon -->
            <g transform="translate(80, 80)">
              <rect x="0" y="0" width="30" height="40" rx="2" fill="#d1d5db" stroke="#9ca3af" stroke-width="1.5"/>
              <line x1="8" y1="12" x2="22" y2="12" stroke="#9ca3af" stroke-width="1.5"/>
              <line x1="8" y1="18" x2="22" y2="18" stroke="#9ca3af" stroke-width="1.5"/>
              <line x1="8" y1="24" x2="18" y2="24" stroke="#9ca3af" stroke-width="1.5"/>
            </g>
            
            <!-- Folder icon -->
            <g transform="translate(320, 100)">
              <path d="M 0 10 L 0 35 L 35 35 L 35 15 L 20 15 L 15 10 Z" fill="#d1d5db" stroke="#9ca3af" stroke-width="1.5"/>
              <path d="M 0 10 L 15 10 L 20 15 L 0 15 Z" fill="#e5e7eb" stroke="#9ca3af" stroke-width="1.5"/>
            </g>
            
            <!-- Box icon -->
            <g transform="translate(50, 200)">
              <rect x="0" y="0" width="25" height="25" rx="2" fill="#d1d5db" stroke="#9ca3af" stroke-width="1.5"/>
              <rect x="0" y="0" width="25" height="8" rx="2" fill="#e5e7eb" stroke="#9ca3af" stroke-width="1.5"/>
            </g>
          </g>
        </svg>
      </div>
      
      <!-- Empty State Text -->
      <h3 class="text-xl sm:text-2xl font-semibold text-gray-700 mb-2">
        Tidak ada data
      </h3>
      <p class="text-sm sm:text-base text-gray-500">
        Kami tidak menemukan data untuk ditampilkan.
      </p>
    </div>
    @endif
  </div>
</section>

<!-- Section Register (hanya muncul jika sudah login) -->
@if(session('jwt_token') && session('user_type') === 'customer')
@php
  $bgImage = asset('assets/banner1.png');
@endphp

<section class="relative h-[350px] sm:h-[400px] md:h-[500px] bg-cover bg-center mb-0 flex items-center text-center text-white"
         style="background-image: url('{{ $bgImage }}');">
  
  <!-- cinematic gradient + soft blur -->
  <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/50 to-black/50 backdrop-blur-[1.2px]"></div>
  <div class="absolute inset-0 bg-white/25 mix-blend-screen opacity-60"></div>

  <div class="relative z-10 w-full px-4 sm:px-6 md:px-12 lg:px-24">
    <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight drop-shadow-xl mb-3 sm:mb-4">
      Temukan Destinasi Impianmu
    </h2>
    <p class="text-sm sm:text-base md:text-lg mb-6 sm:mb-8 opacity-90 max-w-2xl mx-auto px-4">
      Daftar sekarang dan nikmati berbagai informasi wisata terbaik di Indonesia
    </p>

    <a href="{{ url('/register') }}">
      <button class="px-5 sm:px-7 py-2 sm:py-3 text-sm sm:text-base bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xl hover:shadow-2xl transition-all duration-300">
        Mulai Daftar
      </button>
    </a>
  </div>
</section>
@endif

<div id="heroOverlay" class="fixed inset-0 bg-black/40 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-300 hidden z-40"></div>

<!-- Floating Action Button (FAB) untuk Login - Subtle & Non-intrusive -->
@if(!session('jwt_token') || session('user_type') !== 'customer')
<div id="loginFAB" class="fixed bottom-5 right-5 z-40 fab-container">
  <div class="fab-wrapper">
    <!-- Close Button (X) - bisa di-dismiss -->
    <button onclick="dismissFAB()" class="fab-close" aria-label="Tutup" title="Tutup">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
    
    <!-- Main FAB Button -->
    <a href="{{ route('login') }}?direct=1" 
       class="fab-button group"
       title="Masuk ke akun Anda">
      <!-- Icon User -->
      <svg xmlns="http://www.w3.org/2000/svg" class="fab-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
      </svg>
      <!-- Tooltip Text (appears on hover) -->
      <span class="fab-tooltip">Masuk</span>
    </a>
  </div>
</div>

<style>
  /* FAB Container - Subtle & Elegant */
  .fab-container {
    animation: fabFadeIn 0.6s ease-out;
  }
  
  .fab-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  /* Main FAB Button - Minimal & Clean */
  .fab-button {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 3.5rem;
    height: 3.5rem;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(16, 185, 129, 0.2);
    border-radius: 50%;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08), 
                0 2px 4px rgba(0, 0, 0, 0.04);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    text-decoration: none;
    position: relative;
  }
  
  .fab-button:hover {
    background: rgba(255, 255, 255, 1);
    border-color: rgba(16, 185, 129, 0.4);
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.15),
                0 2px 6px rgba(0, 0, 0, 0.08);
    transform: translateY(-2px) scale(1.05);
  }
  
  .fab-button:active {
    transform: translateY(0) scale(0.98);
  }
  
  /* Icon - Soft Emerald Color */
  .fab-icon {
    width: 1.25rem;
    height: 1.25rem;
    color: #10b981;
    transition: all 0.3s ease;
  }
  
  .fab-button:hover .fab-icon {
    color: #059669;
    transform: scale(1.1);
  }
  
  /* Tooltip - Appears on hover */
  .fab-tooltip {
    position: absolute;
    right: calc(100% + 0.75rem);
    white-space: nowrap;
    background: rgba(17, 24, 39, 0.95);
    backdrop-filter: blur(8px);
    color: white;
    padding: 0.5rem 0.75rem;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    opacity: 0;
    pointer-events: none;
    transform: translateX(-10px);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }
  
  .fab-tooltip::after {
    content: '';
    position: absolute;
    left: 100%;
    top: 50%;
    transform: translateY(-50%);
    border: 6px solid transparent;
    border-left-color: rgba(17, 24, 39, 0.95);
  }
  
  .fab-button:hover .fab-tooltip {
    opacity: 1;
    transform: translateX(0);
  }
  
  /* Close Button - Subtle X */
  .fab-close {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 1.5rem;
    height: 1.5rem;
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.2);
    border-radius: 50%;
    color: rgba(239, 68, 68, 0.7);
    cursor: pointer;
    transition: all 0.2s ease;
    opacity: 0;
    pointer-events: none;
  }
  
  .fab-wrapper:hover .fab-close {
    opacity: 1;
    pointer-events: auto;
  }
  
  .fab-close:hover {
    background: rgba(239, 68, 68, 0.15);
    border-color: rgba(239, 68, 68, 0.3);
    color: rgba(239, 68, 68, 0.9);
    transform: scale(1.1);
  }
  
  /* Fade In Animation */
  @keyframes fabFadeIn {
    from {
      opacity: 0;
      transform: translateY(30px) scale(0.8);
    }
    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }
  
  /* Mobile Optimizations */
  @media (max-width: 640px) {
    .fab-container {
      bottom: 1rem;
      right: 1rem;
    }
    
    .fab-button {
      width: 3rem;
      height: 3rem;
    }
    
    .fab-icon {
      width: 1.125rem;
      height: 1.125rem;
    }
    
    /* Hide tooltip on mobile */
    .fab-tooltip {
      display: none;
    }
    
    /* Show close button on mobile */
    .fab-close {
      opacity: 0.6;
      pointer-events: auto;
    }
  }
  
  /* Tablet adjustments */
  @media (min-width: 641px) and (max-width: 1024px) {
    .fab-container {
      bottom: 1.25rem;
      right: 1.25rem;
    }
  }
  
  /* Prevent FAB from covering important content */
  @media (max-width: 768px) {
    .fab-container {
      bottom: 5rem; /* Above mobile menu */
    }
  }
  
  /* Smooth scroll behavior - FAB doesn't interfere */
  html {
    scroll-behavior: smooth;
  }
</style>

<script>
  // Dismiss FAB function
  function dismissFAB() {
    const fab = document.getElementById('loginFAB');
    if (fab) {
      fab.style.animation = 'fabFadeOut 0.3s ease-out';
      setTimeout(() => {
        fab.style.display = 'none';
        // Store dismissal in sessionStorage to persist across page loads
        sessionStorage.setItem('fabDismissed', 'true');
      }, 300);
    }
  }
  
  // Check if FAB was dismissed
  if (sessionStorage.getItem('fabDismissed') === 'true') {
    const fab = document.getElementById('loginFAB');
    if (fab) {
      fab.style.display = 'none';
    }
  }
  
  // Fade out animation
  const style = document.createElement('style');
  style.textContent = `
    @keyframes fabFadeOut {
      from {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
      to {
        opacity: 0;
        transform: translateY(20px) scale(0.8);
      }
    }
  `;
  document.head.appendChild(style);
</script>
@endif

<!-- Footer -->
<section id="footer" class="bg-gray-100 pt-12 sm:pt-16">
  <div class="w-full px-4 sm:px-6 lg:px-12 xl:px-20 2xl:px-32 grid md:grid-cols-3 gap-8 sm:gap-10 md:gap-12">
    <!-- Kolom 1: Kontak -->
    <div data-reveal>
      <h3 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 mb-3 sm:mb-4">Tetap Terhubung</h3>
      <div class="text-gray-700 space-y-1 mb-3 sm:mb-4 text-sm sm:text-base md:text-lg leading-relaxed break-words">
        <p>Alamat: Hutan, Tumiyang, Kec. Pekuncen, Kabupaten Banyumas,</p>
        <p>Jawa Tengah</p>
        <p>No HP: <a href="https://wa.me/628876634529?text={{ rawurlencode('Halo Menggala Ranch, saya ingin bertanya tentang paket wisata dan reservasi') }}" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline break-all">+62 887-6634-529</a></p>
      </div>
      <p class="text-gray-700 text-sm sm:text-base md:text-lg mb-2 sm:mb-3">Ikuti kami di media sosial</p>
      <div class="flex items-center space-x-3 sm:space-x-4 mb-2">
        <a href="https://www.tiktok.com/@menggalaranch" target="_blank">
          <img src="https://img.icons8.com/color/48/tiktok--v1.png" alt="TikTok" class="w-7 h-7 sm:w-8 sm:h-8 hover:scale-110 transition-transform duration-200"/>
        </a>
        <a href="https://www.instagram.com/menggalaranch" target="_blank">
          <img src="https://img.icons8.com/color/48/instagram-new--v1.png" alt="Instagram" class="w-7 h-7 sm:w-8 sm:h-8 hover:scale-110 transition-transform duration-200"/>
        </a>
        <a href="https://www.google.com/maps/place/AlamatKamu" target="_blank">
            <img src="https://img.icons8.com/color/48/google-maps.png"
            alt="Google Maps"
            class="w-7 h-7 sm:w-8 sm:h-8 hover:scale-110 transition-transform duration-200" />
        </a>
      </div>
      <p class="text-gray-700 text-sm sm:text-base md:text-lg">@menggalaranch</p>
    </div>

    <!-- Kolom 2: Link -->
    <div data-reveal>
      <h3 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 mb-3 sm:mb-4">Menggala Ranch</h3>
      <ul class="space-y-2 sm:space-y-3 text-gray-700 text-sm sm:text-base md:text-lg">
        <li><a href="#" class="hover:text-blue-600 transition">Beranda</a></li>
        <li><a href="#tentang" class="hover:text-blue-600 transition">Tentang Kami</a></li>
        <li><a href="#paket" class="hover:text-blue-600 transition">Paket</a></li>
        <li><a href="#review" class="hover:text-blue-600 transition">Testimoni</a></li>
      </ul>
    </div>

    <!-- Kolom 3: Instagram -->
    <div>
      <h3 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 mb-3 sm:mb-4">On Instagram</h3>
      <div class="flex flex-wrap gap-3 sm:gap-4">
        <a href="https://www.instagram.com/p/DO7UZlGkqfa/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA==" target="_blank" rel="noopener noreferrer" class="block">
          <img src="{{ asset('assets/post1.png') }}" alt="Instagram Post 1" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover shadow-md hover:scale-105 transition-transform duration-200 cursor-pointer"/>
        </a>
        <a href="https://www.instagram.com/reel/DPIdf2_Ee54/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA==" target="_blank" rel="noopener noreferrer" class="block">
          <img src="{{ asset('assets/post2.png') }}" alt="Instagram Post 2" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover shadow-md hover:scale-105 transition-transform duration-200 cursor-pointer"/>
        </a>
        <a href="https://www.instagram.com/reel/DQ-5JhFE18N/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA==" target="_blank" rel="noopener noreferrer" class="block">
          <img src="{{ asset('assets/post3.png') }}" alt="Instagram Post 3" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover shadow-md hover:scale-105 transition-transform duration-200 cursor-pointer"/>
        </a>
        <a href="https://www.instagram.com/reel/DRQdASZE-XV/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA==" target="_blank" rel="noopener noreferrer" class="block">
          <img src="{{ asset('assets/post4.png') }}" alt="Instagram Post 4" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover shadow-md hover:scale-105 transition-transform duration-200 cursor-pointer"/>
        </a>
        <a href="https://www.instagram.com/reel/DMollR4zSvi/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA==" target="_blank" rel="noopener noreferrer" class="block">
          <img src="{{ asset('assets/post5.png') }}" alt="Instagram Post 5" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover shadow-md hover:scale-105 transition-transform duration-200 cursor-pointer"/>
        </a>
        <a href="https://www.instagram.com/reel/DI5PPbjSoDF/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA==" target="_blank" rel="noopener noreferrer" class="block">
          <img src="{{ asset('assets/post6.png') }}" alt="Instagram Post 6" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover shadow-md hover:scale-105 transition-transform duration-200 cursor-pointer"/>
        </a>
      </div>
    </div>
  </div>

  <!-- Copyright bar -->
  <div class="w-full bg-gray-800 text-white text-center py-3 sm:py-4 mt-12 sm:mt-16 text-xs sm:text-sm md:text-base">
    © 2025 Kelompok 2. All rights reserved.
  </div>
</section>
<!-- End Footer -->

<script src="{{ asset('js/beranda.js') }}"></script>
<script>
  // Handle Email Form Submit - Redirect to Gmail Compose
  function handleEmailSubmit(event) {
    event.preventDefault();
    
    // Get form values
    const name = document.getElementById('c_name').value.trim();
    const email = document.getElementById('c_email').value.trim();
    const message = document.getElementById('c_message').value.trim();
    
    // Validate required fields
    if (!name || !message) {
      alert('Mohon lengkapi nama dan pesan Anda.');
      return;
    }
    
    // Create email subject
    const subject = `Pertanyaan dari ${name} - Menggala Ranch`;
    
    // Create email body with form data
    let body = `Halo Menggala Ranch,\n\n`;
    if (email) {
      body += `Email: ${email}\n`;
    }
    body += `\n${message}\n\n`;
    body += `Terima kasih,\n${name}`;
    
    // Encode for URL
    const encodedSubject = encodeURIComponent(subject);
    const encodedBody = encodeURIComponent(body);
    
    // Create Gmail compose URL
    const gmailUrl = `https://mail.google.com/mail/?view=cm&to=menggalaranch@gmail.com&su=${encodedSubject}&body=${encodedBody}`;
    
    // Open Gmail in new tab (no delay)
    window.open(gmailUrl, '_blank', 'noopener,noreferrer');
  }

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
