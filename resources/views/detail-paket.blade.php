<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $paket->Nama_Paket }} | Menggala Ranch</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root { --accent: #2f855a; }
    html { 
      scroll-behavior: smooth; 
      overflow-x: hidden;
    }
    body {
      overflow-x: hidden;
      max-width: 100vw;
    }

    @keyframes floaty {
      0%,100% { transform: translateY(0); }
      50% { transform: translateY(-6px); }
    }
    @keyframes shine {
      0% { background-position: -200% 0; }
      100% { background-position: 200% 0; }
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .card-hover {
      transition: all 0.35s ease;
    }
    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    }

    .shimmer {
      background-image: linear-gradient(90deg, rgba(255,255,255,0) 0, rgba(255,255,255,.5) 50%, rgba(255,255,255,0) 100%);
      background-size: 200% 100%;
      animation: shine 2.5s linear infinite;
    }

    .cta-gradient {
      background: linear-gradient(135deg, #2563eb, #22c55e);
      transition: all 0.3s ease;
      transform-origin: center;
    }
    .cta-gradient:hover {
      filter: brightness(1.1);
      transform: scale(1.02);
    }
    .cta-gradient:active {
      transform: scale(0.98);
    }

    .fade-in {
      animation: fadeIn 0.6s ease-out;
    }
    
    /* Word wrap untuk text di card */
    .card-text-wrap {
      word-wrap: break-word;
      overflow-wrap: break-word;
      max-width: 100%;
      overflow-x: hidden;
    }
    
    .card-text-wrap p,
    .card-text-wrap span,
    .card-text-wrap li {
      word-wrap: break-word;
      overflow-wrap: break-word;
      max-width: 100%;
    }
    
    .card-text-wrap ul {
      max-width: 100%;
      overflow-x: hidden;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-white to-emerald-50 text-gray-800">

  <!-- Simple Header -->
  <div class="max-w-7xl mx-auto px-6 lg:px-12 py-8">
    <div class="flex items-center gap-4 mb-6">
      <a href="{{ url('/') }}" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 hover:shadow-md transition-all duration-300" aria-label="Kembali">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
        </svg>
      </a>
      <h1 class="text-3xl md:text-4xl font-bold text-gray-800">{{ $paket->Nama_Paket }}</h1>
    </div>
  </div>

  <!-- Container -->
  <div class="max-w-7xl mx-auto px-6 lg:px-12 pb-16">

    <!-- Grid utama -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
      <!-- Gambar Utama -->
      <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden card-hover fade-in">
        @if($paket->Gambar_Card)
          <img src="{{ asset('storage/' . $paket->Gambar_Card) }}" alt="{{ $paket->Nama_Paket }}" class="w-full h-96 object-cover">
        @else
          <img src="{{ asset('assets/about.png') }}" alt="{{ $paket->Nama_Paket }}" class="w-full h-96 object-cover">
        @endif
        <div class="p-8 card-text-wrap">
          <div class="flex items-center justify-between mb-4 flex-wrap gap-4">
            <h2 class="text-2xl font-bold text-gray-800 break-words">
              {{ $paket->Nama_Paket }}
            </h2>
            <div class="text-right">
              <p class="text-3xl font-extrabold text-emerald-600">Rp {{ number_format($paket->Harga_Tiket, 0, ',', '.') }}</p>
              <p class="text-sm text-gray-500">per orang</p>
              @if($paket->Durasi_Kunjungan)
              <p class="text-sm text-gray-600 mt-2 flex items-center justify-end gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Durasi: {{ $paket->Durasi_Kunjungan }}
              </p>
              @endif
            </div>
          </div>
          <p class="text-gray-700 leading-relaxed mb-6 break-words overflow-wrap-anywhere">
            {{ $paket->Deskripsi_Singkat ?? $paket->Deskripsi_Paket ?? 'Nikmati pengalaman berwisata di alam terbuka bersama berbagai hewan ternak.' }}
          </p>
          @if($paket->Status === 'Aktif')
          <span class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Tersedia untuk Pemesanan
          </span>
          @endif
        </div>
      </div>

      <!-- Detail Kanan -->
      <div class="bg-white rounded-2xl border border-emerald-100 shadow-xl p-6 md:p-8 relative overflow-hidden fade-in card-text-wrap">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-50/60 via-white/70 to-blue-50/40"></div>
        <div class="relative z-10 space-y-6 overflow-hidden">

          <!-- Fasilitas -->
          @if($paket->Fasilitas && is_array($paket->Fasilitas) && count($paket->Fasilitas) > 0)
          <div>
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Fasilitas
            </h3>
            <ul class="space-y-3 text-gray-700">
              @foreach($paket->Fasilitas as $fasilitas)
              <li class="flex items-start gap-3 p-2 rounded-lg hover:bg-emerald-50/50 transition">
                <span class="text-emerald-600 mt-1 font-bold flex-shrink-0">✓</span>
                <span class="flex-1 break-words overflow-wrap-anywhere">{{ $fasilitas }}</span>
              </li>
              @endforeach
            </ul>
          </div>
          @endif

          <!-- Aktivitas -->
          @if($paket->Aktivitas && is_array($paket->Aktivitas) && count($paket->Aktivitas) > 0)
          <div>
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Aktivitas
            </h3>
            <ul class="space-y-3 text-gray-700">
              @foreach($paket->Aktivitas as $aktivitas)
              <li class="flex items-start gap-3 p-2 rounded-lg hover:bg-blue-50/50 transition">
                <span class="text-blue-600 mt-1 font-bold flex-shrink-0">•</span>
                <span class="flex-1 break-words overflow-wrap-anywhere">{{ $aktivitas }}</span>
              </li>
              @endforeach
            </ul>
          </div>
          @endif

          <!-- CTA Button -->
          <div class="pt-4 border-t border-gray-200 overflow-hidden">
            <a href="{{ route('reservasi.form', ['paket' => $paket->Nama_Paket]) }}" 
               class="cta-gradient text-white px-6 py-4 rounded-xl text-lg font-semibold shadow-lg hover:shadow-xl transition w-full block text-center overflow-hidden">
              Pesan Sekarang
            </a>
          </div>

        </div>
      </div>
    </div>

    <!-- Deskripsi Lengkap -->
    @if($paket->Deskripsi_Paket)
    <div class="mb-12 bg-white rounded-2xl border border-gray-100 shadow-xl p-8 md:p-10 fade-in card-text-wrap">
      <h2 class="text-3xl font-bold text-gray-800 mb-6 flex items-center gap-3">
        <div class="w-1 h-8 bg-gradient-to-b from-emerald-500 to-blue-500 rounded-full"></div>
        Tentang Paket
      </h2>
      <div class="prose max-w-none text-gray-700 leading-relaxed text-lg">
        <p class="whitespace-pre-line break-words overflow-wrap-anywhere">{{ $paket->Deskripsi_Paket }}</p>
      </div>
    </div>
    @endif

    <!-- Section Galeri -->
    @if($paket->Galeri && is_array($paket->Galeri) && count($paket->Galeri) > 0)
    <section id="galeri" class="mb-12 bg-white rounded-2xl border border-gray-100 shadow-xl py-12 fade-in">
      <div class="px-6 lg:px-12 text-center mb-10">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
          Galeri {{ $paket->Nama_Paket }}
        </h2>
        <p class="text-gray-600 text-lg max-w-2xl mx-auto">
          Lihat berbagai momen indah dan suasana alami di Menggala Ranch. Setiap foto diambil langsung dari pengalaman pengunjung kami.
        </p>
      </div>
      <div class="px-6 lg:px-12">

        <!-- Grid Gaya Unsplash - Dinamis -->
        <div class="columns-2 md:columns-3 lg:columns-4 gap-4 space-y-4">
          @foreach($paket->Galeri as $index => $gambar)
            @php
              $gambarUrl = strpos($gambar, 'http') === 0 || strpos($gambar, '/storage/') === 0 
                ? $gambar 
                : asset('storage/' . $gambar);
            @endphp
            <img src="{{ $gambarUrl }}" 
                 alt="Galeri {{ $index + 1 }}" 
                 class="w-full rounded-xl shadow-md hover:opacity-90 hover:scale-[1.02] transition-transform duration-300 object-cover cursor-pointer"
                 onclick="openLightbox('{{ $gambarUrl }}', {{ $index }})">
          @endforeach
        </div>
      </div>
    </section>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden items-center justify-center" onclick="closeLightbox()">
      <div class="relative w-full h-full flex items-center justify-center p-4">
        <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white hover:text-gray-300 text-4xl font-bold z-10 bg-black bg-opacity-50 rounded-full w-12 h-12 flex items-center justify-center">&times;</button>
        <img id="lightbox-img" src="" alt="Lightbox" class="max-w-[90vw] max-h-[90vh] w-auto h-auto object-contain rounded-lg">
      </div>
    </div>

    <script>
      @php
        $galeriUrls = [];
        if (isset($paket->Galeri) && is_array($paket->Galeri)) {
          foreach ($paket->Galeri as $gambar) {
            if (strpos($gambar, 'http') === 0 || strpos($gambar, '/storage/') === 0) {
              $galeriUrls[] = $gambar;
            } else {
              $galeriUrls[] = asset('storage/' . $gambar);
            }
          }
        }
      @endphp
      const galeriImages = @json($galeriUrls);
      let currentImageIndex = 0;

      function openLightbox(imgSrc, index) {
        currentImageIndex = index;
        document.getElementById('lightbox-img').src = imgSrc;
        document.getElementById('lightbox').classList.remove('hidden');
        document.getElementById('lightbox').classList.add('flex');
        document.body.style.overflow = 'hidden';
      }

      function closeLightbox() {
        document.getElementById('lightbox').classList.add('hidden');
        document.getElementById('lightbox').classList.remove('flex');
        document.body.style.overflow = 'auto';
      }

      // Keyboard navigation - hanya ESC untuk close
      document.addEventListener('keydown', function(e) {
        if (!document.getElementById('lightbox').classList.contains('hidden')) {
          if (e.key === 'Escape') closeLightbox();
        }
      });
    </script>
    @endif

    <!-- FAQ Section (setelah Gallery) -->
    <section class="mb-12 bg-white rounded-2xl border border-gray-100 shadow-xl py-12 fade-in card-text-wrap">
      <div class="px-6 lg:px-12">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-10 text-center">Pertanyaan yang Sering Diajukan</h2>
        <div class="max-w-4xl mx-auto space-y-4">
          @php
            // Handle berbagai format FAQ
            $faqData = null;
            
            // Cek apakah paket memiliki FAQ khusus
            if ($paket->FAQ) {
              // Jika sudah array, langsung pakai
              if (is_array($paket->FAQ)) {
                // Filter array kosong atau null
                $faqData = array_filter($paket->FAQ, function($item) {
                  if (is_array($item)) {
                    $hasQuestion = !empty($item['pertanyaan'] ?? $item['question'] ?? '');
                    $hasAnswer = !empty($item['jawaban'] ?? $item['answer'] ?? '');
                    return $hasQuestion || $hasAnswer;
                  }
                  return !empty($item);
                });
                // Re-index array
                $faqData = !empty($faqData) ? array_values($faqData) : null;
              }
              // Jika string, coba decode JSON
              elseif (is_string($paket->FAQ)) {
                $decoded = json_decode($paket->FAQ, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && !empty($decoded)) {
                  // Filter array kosong
                  $faqData = array_filter($decoded, function($item) {
                    if (is_array($item)) {
                      $hasQuestion = !empty($item['pertanyaan'] ?? $item['question'] ?? '');
                      $hasAnswer = !empty($item['jawaban'] ?? $item['answer'] ?? '');
                      return $hasQuestion || $hasAnswer;
                    }
                    return !empty($item);
                  });
                  $faqData = !empty($faqData) ? array_values($faqData) : null;
                }
              }
            }
            
            // Jika tidak ada FAQ khusus, gunakan FAQ default
            if (!$faqData || (is_array($faqData) && count($faqData) === 0)) {
              $faqData = [
                [
                  'pertanyaan' => 'Apakah perlu booking terlebih dahulu?',
                  'jawaban' => 'Ya, sangat disarankan untuk melakukan booking terlebih dahulu agar mendapatkan jadwal terbaik dan area tidak bentrok dengan pengunjung lain.'
                ],
                [
                  'pertanyaan' => 'Bagaimana cara melakukan reservasi?',
                  'jawaban' => 'Anda dapat melakukan reservasi melalui website kami dengan mengisi form reservasi yang tersedia. Setelah itu, Anda akan menerima konfirmasi melalui email atau WhatsApp.'
                ],
                [
                  'pertanyaan' => 'Apa saja yang perlu dibawa saat kunjungan?',
                  'jawaban' => 'Disarankan untuk membawa pakaian yang nyaman, sepatu yang sesuai untuk aktivitas outdoor, kamera atau smartphone untuk dokumentasi, dan persediaan air minum.'
                ],
                [
                  'pertanyaan' => 'Apakah ada fasilitas parkir?',
                  'jawaban' => 'Ya, tersedia area parkir yang luas dan aman untuk kendaraan roda dua maupun roda empat.'
                ]
              ];
              
              // Tambahkan FAQ durasi jika paket memiliki durasi
              if (!empty($paket->Durasi_Kunjungan)) {
                array_unshift($faqData, [
                  'pertanyaan' => 'Berapa lama durasi kunjungan?',
                  'jawaban' => 'Durasi kunjungan untuk paket ini adalah ' . $paket->Durasi_Kunjungan . '. Detail lengkap dapat dilihat di deskripsi paket.'
                ]);
              }
            }
          @endphp
          
          @if($faqData && is_array($faqData) && count($faqData) > 0)
            @foreach($faqData as $index => $faq)
            <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200 hover:shadow-md transition-all duration-300 overflow-hidden">
              <button 
                onclick="toggleFAQ({{ $index }})" 
                class="w-full p-6 flex items-start justify-between gap-4 text-left focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:ring-inset rounded-xl"
                aria-expanded="false"
                id="faq-button-{{ $index }}">
                <div class="flex items-start gap-3 flex-1">
                  <div class="flex-shrink-0 mt-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                    </svg>
                  </div>
                  <h3 class="font-bold text-lg text-gray-800 break-words overflow-wrap-anywhere flex-1">
                    @if(is_array($faq))
                      {{ $faq['pertanyaan'] ?? $faq['question'] ?? '' }}
                    @else
                      {{ $faq }}
                    @endif
                  </h3>
                </div>
                <svg 
                  xmlns="http://www.w3.org/2000/svg" 
                  class="w-5 h-5 text-gray-400 transition-transform duration-300 flex-shrink-0" 
                  id="faq-icon-{{ $index }}"
                  fill="none" 
                  viewBox="0 0 24 24" 
                  stroke-width="2" 
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
              </button>
              <div 
                id="faq-content-{{ $index }}" 
                class="hidden px-6 pb-6 pl-14">
                <p class="text-gray-700 leading-relaxed break-words overflow-wrap-anywhere">
                  @if(is_array($faq))
                    {{ $faq['jawaban'] ?? $faq['answer'] ?? '' }}
                  @else
                    {{ $faq }}
                  @endif
                </p>
              </div>
            </div>
            @endforeach
          @else
            <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-6 border border-gray-200 text-center">
              <p class="text-gray-500">Belum ada FAQ untuk paket ini.</p>
            </div>
          @endif
        </div>
      </div>
    </section>

  </div>

  <!-- JavaScript untuk FAQ Accordion -->
  <script>
    function toggleFAQ(index) {
      const content = document.getElementById('faq-content-' + index);
      const icon = document.getElementById('faq-icon-' + index);
      const button = document.getElementById('faq-button-' + index);
      
      if (content.classList.contains('hidden')) {
        // Buka FAQ
        content.classList.remove('hidden');
        content.classList.add('block');
        icon.classList.add('rotate-180');
        button.setAttribute('aria-expanded', 'true');
      } else {
        // Tutup FAQ
        content.classList.remove('block');
        content.classList.add('hidden');
        icon.classList.remove('rotate-180');
        button.setAttribute('aria-expanded', 'false');
      }
    }
  </script>

  <!-- Footer -->
  <section id="footer" class="bg-gray-100 pt-16 mt-20">
    <div class="w-full px-6 lg:px-12 xl:px-20 2xl:px-32 grid md:grid-cols-3 gap-12">
      <!-- Kolom 1: Kontak -->
      <div>
        <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">Tetap Terhubung</h3>
        <div class="text-gray-700 space-y-1 mb-4 text-lg leading-relaxed">
          <p>Alamat: Hutan, Tumiyang, Kec. Pekuncen, Kabupaten Banyumas,</p>
          <p>Jawa Tengah</p>
          <p>No HP: <a href="https://wa.me/6281229444421" target="_blank" class="text-blue-600 hover:underline">081229444421</a></p>
        </div>
        <p class="text-gray-700 text-lg mb-3">Ikuti kami di media sosial</p>
        <div class="flex items-center space-x-4 mb-2">
          <a href="https://www.tiktok.com/@menggalaranch" target="_blank">
            <img src="https://img.icons8.com/color/48/tiktok--v1.png" alt="TikTok" class="w-8 h-8 hover:scale-110 transition-transform duration-200"/>
          </a>
          <a href="https://www.instagram.com/menggalaranch" target="_blank">
            <img src="https://img.icons8.com/color/48/instagram-new--v1.png" alt="Instagram" class="w-8 h-8 hover:scale-110 transition-transform duration-200"/>
          </a>
          <a href="https://www.google.com/maps/place/AlamatKamu" target="_blank">
            <img src="https://img.icons8.com/color/48/google-maps.png"
            alt="Google Maps"
            class="w-8 h-8 hover:scale-110 transition-transform duration-200" />
          </a>
        </div>
        <p class="text-gray-700 text-lg">@menggalaranch</p>
      </div>

      <!-- Kolom 2: Link -->
      <div>
        <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">Menggala Ranch</h3>
        <ul class="space-y-3 text-gray-700 text-lg">
          <li><a href="{{ url('/') }}" class="hover:text-blue-600 transition">Beranda</a></li>
          <li><a href="{{ url('/#tentang') }}" class="hover:text-blue-600 transition">Tentang Kami</a></li>
          <li><a href="{{ url('/#paket') }}" class="hover:text-blue-600 transition">Paket</a></li>
          <li><a href="{{ url('/#review') }}" class="hover:text-blue-600 transition">Testimoni</a></li>
        </ul>
      </div>

      <!-- Kolom 3: Instagram -->
      <div>
        <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">On Instagram</h3>
        <div class="flex flex-wrap gap-4">
          <img src="https://picsum.photos/80?random=11" alt="ig1" class="w-14 h-14 rounded-full object-cover shadow-md hover:scale-105 transition-transform duration-200"/>
          <img src="https://picsum.photos/80?random=12" alt="ig2" class="w-14 h-14 rounded-full object-cover shadow-md hover:scale-105 transition-transform duration-200"/>
          <img src="https://picsum.photos/80?random=13" alt="ig3" class="w-14 h-14 rounded-full object-cover shadow-md hover:scale-105 transition-transform duration-200"/>
          <img src="https://picsum.photos/80?random=14" alt="ig4" class="w-14 h-14 rounded-full object-cover shadow-md hover:scale-105 transition-transform duration-200"/>
          <img src="https://picsum.photos/80?random=15" alt="ig5" class="w-14 h-14 rounded-full object-cover shadow-md hover:scale-105 transition-transform duration-200"/>
          <img src="https://picsum.photos/80?random=16" alt="ig6" class="w-14 h-14 rounded-full object-cover shadow-md hover:scale-105 transition-transform duration-200"/>
        </div>
      </div>
    </div>

    <!-- Copyright bar -->
    <div class="w-full bg-gray-800 text-white text-center py-4 mt-16 text-base">
      © 2025 Kelompok 2. All rights reserved.
    </div>
  </section>
  <!-- End Footer -->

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

</body>
</html>

