<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $artikel->Judul_Artikel }} | Menggala Ranch</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root { --accent: #10b981; }
    html { scroll-behavior: smooth; }
    
    .prose {
      max-width: none;
      color: #374151;
      line-height: 1.8;
    }
    
    .prose p {
      margin-bottom: 1.5rem;
      font-size: 1.125rem;
    }
    
    .prose h2 {
      font-size: 1.875rem;
      font-weight: 700;
      margin-top: 2rem;
      margin-bottom: 1rem;
      color: #1f2937;
    }
    
    .prose h3 {
      font-size: 1.5rem;
      font-weight: 600;
      margin-top: 1.5rem;
      margin-bottom: 0.75rem;
      color: #374151;
    }
    
    .prose img {
      max-width: 100%;
      height: auto;
      border-radius: 0.75rem;
      margin: 2rem 0;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .prose ul, .prose ol {
      margin: 1.5rem 0;
      padding-left: 2rem;
    }
    
    .prose li {
      margin-bottom: 0.75rem;
    }
    
    .prose a {
      color: #10b981;
      text-decoration: underline;
    }
    
    .prose a:hover {
      color: #059669;
    }
    
    .prose-content {
      max-width: 65ch;
      word-wrap: break-word;
      overflow-wrap: break-word;
    }
    
    .prose-content p {
      word-wrap: break-word;
      overflow-wrap: break-word;
    }
    
    .article-header-gradient {
      background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .fade-in-up {
      animation: fadeInUp 0.6s ease-out;
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-800">

  <!-- Navigation Bar -->
  <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-lg border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
          <img src="{{ asset('assets/logo2.png') }}" alt="Menggala Ranch" class="h-10 w-auto">
        </a>
        @if(session('user_type') === 'admin')
        <a href="{{ route('admin.kelola-artikel') }}" class="flex items-center gap-2 text-gray-600 hover:text-emerald-600 transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
          </svg>
          <span class="font-medium">Kembali ke Kelola Artikel</span>
        </a>
        @else
        <a href="{{ url('/#artikel') }}" class="flex items-center gap-2 text-gray-600 hover:text-emerald-600 transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
          </svg>
          <span class="font-medium">Kembali ke Artikel</span>
        </a>
        @endif
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <div class="relative bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
      <!-- Breadcrumb -->
      <nav class="mb-6 text-sm text-gray-500">
        <ol class="flex items-center space-x-2">
          @if(session('user_type') === 'admin')
          <li><a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-600 transition">Dashboard</a></li>
          <li><span class="mx-2">/</span></li>
          <li><a href="{{ route('admin.kelola-artikel') }}" class="hover:text-emerald-600 transition">Kelola Artikel</a></li>
          @else
          <li><a href="{{ url('/') }}" class="hover:text-emerald-600 transition">Beranda</a></li>
          <li><span class="mx-2">/</span></li>
          <li><a href="{{ url('/#artikel') }}" class="hover:text-emerald-600 transition">Artikel</a></li>
          @endif
          <li><span class="mx-2">/</span></li>
          <li class="text-gray-800 font-medium">{{ $artikel->Judul_Artikel }}</li>
        </ol>
      </nav>

      <!-- Category & Status Badges -->
      <div class="flex flex-wrap items-center gap-3 mb-6">
        @if($artikel->Kategori)
        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-emerald-100 text-emerald-700">
          {{ $artikel->Kategori }}
        </span>
        @endif
        @if($artikel->Status_Event)
        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold {{ $artikel->Status_Event === 'Akan Datang' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
          {{ $artikel->Status_Event }}
        </span>
        @endif
      </div>

      <!-- Title -->
      <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-6 leading-tight">
        {{ $artikel->Judul_Artikel }}
      </h1>

      <!-- Meta Information -->
      <div class="flex flex-wrap items-center gap-6 text-sm text-gray-600 mb-8">
        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
          </svg>
          <span class="font-medium">{{ $artikel->Tanggal_Publish ? $artikel->Tanggal_Publish->format('d F Y') : $artikel->Tanggal_Dibuat->format('d F Y') }}</span>
        </div>
        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span>{{ ceil(str_word_count(strip_tags($artikel->Isi_Artikel)) / 200) }} menit membaca</span>
        </div>
        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          <span>{{ number_format($artikel->Jumlah_Dilihat) }} kali dilihat</span>
        </div>
      </div>

      <!-- Featured Image -->
      @if($artikel->Gambar_Utama)
      <div class="relative w-full h-[400px] md:h-[500px] lg:h-[600px] rounded-2xl overflow-hidden shadow-2xl mb-8 fade-in-up">
        <img src="{{ asset('storage/' . $artikel->Gambar_Utama) }}" 
             alt="{{ $artikel->Judul_Artikel }}" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
      </div>
      @endif

      <!-- Short Description -->
      @if($artikel->Deskripsi_Singkat)
      <div class="bg-gradient-to-r from-emerald-50 to-blue-50 rounded-xl p-6 mb-4 border-l-4 border-emerald-500">
        <p class="text-lg md:text-xl text-gray-700 leading-relaxed font-medium italic">
          "{{ $artikel->Deskripsi_Singkat }}"
        </p>
      </div>
      @endif
    </div>
  </div>

  <!-- Main Content -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-8">
    <div class="flex flex-col lg:grid lg:grid-cols-12 gap-8">
      
      <!-- Article Content (Main) -->
      <article class="order-2 lg:order-none lg:col-span-8">
        <!-- Article Body -->
        <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden mb-6">
          <div class="p-6 md:p-10">
            <div class="prose prose-lg max-w-none mx-auto" style="max-width: 65ch;">
              <div class="prose-content">
                {!! $artikel->Isi_Artikel !!}
              </div>
            </div>
          </div>
        </div>

        <!-- Gallery Section -->
        @if($artikel->Galeri_Gambar && count($artikel->Galeri_Gambar) > 0)
        <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden mb-6">
          <div class="bg-emerald-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white flex items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6.75A1.5 1.5 0 0019.5 5.25h-16.5a1.5 1.5 0 00-1.5 1.5v12.75a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
              </svg>
              Galeri Event
            </h2>
          </div>
          <div class="p-6 md:p-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
              @foreach($artikel->Galeri_Gambar as $gambar)
              <div class="group relative rounded-xl overflow-hidden border-2 border-gray-200 hover:border-emerald-400 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 cursor-pointer" onclick="openLightbox('{{ asset('storage/' . $gambar) }}', {{ $loop->index }})">
                <img src="{{ asset('storage/' . $gambar) }}" 
                     alt="Galeri {{ $loop->iteration }}" 
                     class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/0 to-black/0 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-4">
                  <div class="bg-white/90 backdrop-blur-sm px-4 py-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM13.5 10.5V6.75a4.5 4.5 0 119 0v3.75M3.75 21.75h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H3.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
        </div>
        @endif

      </article>

      <!-- Sidebar -->
      <aside class="order-1 lg:order-none lg:col-span-4 space-y-6">
        <!-- Event Information Card -->
        @if($artikel->Nama_Event)
        <div class="bg-gradient-to-br from-emerald-50 via-white to-blue-50 rounded-xl shadow-md border border-emerald-100 overflow-hidden mb-6 lg:mb-0">
          <div class="bg-emerald-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white flex items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
              </svg>
              Informasi Event
            </h2>
          </div>
          <div class="p-6">
            <div class="space-y-4">
              <div class="flex items-start gap-4 pb-4 border-b border-gray-200">
                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 00.495-7.467 5.99 5.99 0 00-1.925 3.546 5.974 5.974 0 01-2.133-1A3.75 3.75 0 0012 18z" />
                  </svg>
                </div>
                <div class="flex-1">
                  <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Nama Event</p>
                  <p class="text-lg font-bold text-gray-900">{{ $artikel->Nama_Event }}</p>
                </div>
              </div>
              
              @if($artikel->Tanggal_Event)
              <div class="flex items-start gap-4 pb-4 border-b border-gray-200">
                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                  </svg>
                </div>
                <div class="flex-1">
                  <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Tanggal Event</p>
                  <p class="text-lg font-semibold text-gray-900">{{ $artikel->Tanggal_Event->format('d F Y') }}</p>
                </div>
              </div>
              @endif
              
              @if($artikel->Lokasi_Event)
              <div class="flex items-start gap-4">
                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                  </svg>
                </div>
                <div class="flex-1">
                  <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-1">Lokasi Event</p>
                  <p class="text-lg font-semibold text-gray-900">{{ $artikel->Lokasi_Event }}</p>
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>
        @endif

        <!-- Related Articles -->
        @if($relatedArticles && $relatedArticles->count() > 0)
        <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden sticky top-24">
          <div class="bg-gradient-to-r from-emerald-600 to-blue-600 px-6 py-4">
            <h3 class="text-xl font-bold text-white flex items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
              </svg>
              Artikel Terkait
            </h3>
          </div>
          <div class="p-6">
            <div class="space-y-4">
              @foreach($relatedArticles as $related)
              <a href="{{ route('artikel.detail', ['slug' => $related->Slug]) }}" class="group block">
                <div class="flex gap-4 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-blue-50 p-4 rounded-xl transition-all duration-300 border border-gray-100 hover:border-emerald-200 hover:shadow-md">
                  @if($related->Gambar_Utama)
                  <div class="flex-shrink-0 w-24 h-24 rounded-xl overflow-hidden border-2 border-gray-200 group-hover:border-emerald-400 shadow-sm group-hover:shadow-lg transition-all duration-300">
                    <img src="{{ asset('storage/' . $related->Gambar_Utama) }}" 
                         alt="{{ $related->Judul_Artikel }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                  </div>
                  @endif
                  <div class="flex-1 min-w-0">
                    <h4 class="font-bold text-base text-gray-900 mb-2 line-clamp-2 group-hover:text-emerald-600 transition-colors duration-300">{{ $related->Judul_Artikel }}</h4>
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                      </svg>
                      <span>{{ $related->Tanggal_Publish ? $related->Tanggal_Publish->format('d M Y') : $related->Tanggal_Dibuat->format('d M Y') }}</span>
                    </div>
                  </div>
                </div>
              </a>
              @endforeach
            </div>
          </div>
        </div>
        @endif
      </aside>
    </div>
  </div>

  <!-- Lightbox Modal -->
  <div id="lightbox" class="fixed inset-0 bg-black/95 z-50 hidden items-center justify-center p-4" onclick="closeLightbox()">
    <div class="relative w-full h-full flex items-center justify-center max-w-7xl mx-auto">
      <button onclick="closeLightbox(event)" class="absolute top-4 right-4 text-white hover:text-gray-300 text-4xl font-bold z-10 bg-black/50 rounded-full w-14 h-14 flex items-center justify-center backdrop-blur-sm transition">&times;</button>
      <img id="lightbox-img" src="" alt="Lightbox" class="max-w-full max-h-[90vh] w-auto h-auto object-contain rounded-lg shadow-2xl" onclick="event.stopPropagation()">
    </div>
  </div>

  <script>
    @php
      $galeriUrls = [];
      if ($artikel->Galeri_Gambar && is_array($artikel->Galeri_Gambar)) {
        foreach ($artikel->Galeri_Gambar as $gambar) {
          $galeriUrls[] = asset('storage/' . $gambar);
        }
      }
    @endphp
    const galeriImages = @json($galeriUrls);
    let currentImageIndex = 0;

    function openLightbox(imgSrc, index) {
      event.stopPropagation();
      currentImageIndex = index;
      document.getElementById('lightbox-img').src = imgSrc;
      document.getElementById('lightbox').classList.remove('hidden');
      document.getElementById('lightbox').classList.add('flex');
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox(e) {
      if (e) e.stopPropagation();
      document.getElementById('lightbox').classList.add('hidden');
      document.getElementById('lightbox').classList.remove('flex');
      document.body.style.overflow = 'auto';
    }

    document.addEventListener('keydown', function(e) {
      const lightbox = document.getElementById('lightbox');
      if (!lightbox.classList.contains('hidden')) {
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft' && currentImageIndex > 0) {
          currentImageIndex--;
          document.getElementById('lightbox-img').src = galeriImages[currentImageIndex];
        }
        if (e.key === 'ArrowRight' && currentImageIndex < galeriImages.length - 1) {
          currentImageIndex++;
          document.getElementById('lightbox-img').src = galeriImages[currentImageIndex];
        }
      }
    });
  </script>

  <!-- Footer -->
  <section id="footer" class="bg-gray-100 pt-12 sm:pt-16 mt-20">
    <div class="w-full px-4 sm:px-6 lg:px-12 xl:px-20 2xl:px-32 grid md:grid-cols-3 gap-8 sm:gap-10 md:gap-12">
      <!-- Kolom 1: Kontak -->
      <div>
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
            <img src="https://img.icons8.com/color/48/google-maps.png" alt="Google Maps" class="w-7 h-7 sm:w-8 sm:h-8 hover:scale-110 transition-transform duration-200" />
          </a>
        </div>
        <p class="text-gray-700 text-sm sm:text-base md:text-lg">@menggalaranch</p>
      </div>

      <!-- Kolom 2: Link -->
      <div>
        <h3 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-800 mb-3 sm:mb-4">Menggala Ranch</h3>
        <ul class="space-y-2 sm:space-y-3 text-gray-700 text-sm sm:text-base md:text-lg">
          <li><a href="{{ url('/') }}" class="hover:text-blue-600 transition">Beranda</a></li>
          <li><a href="{{ url('/#tentang') }}" class="hover:text-blue-600 transition">Tentang Kami</a></li>
          <li><a href="{{ url('/#paket') }}" class="hover:text-blue-600 transition">Paket</a></li>
          <li><a href="{{ url('/#artikel') }}" class="hover:text-blue-600 transition">Artikel</a></li>
          <li><a href="{{ url('/#review') }}" class="hover:text-blue-600 transition">Testimoni</a></li>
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

</body>
</html>
