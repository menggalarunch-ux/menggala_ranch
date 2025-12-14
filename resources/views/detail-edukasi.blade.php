<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Detail Paket Foto Prewedding | Menggala Ranch</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root { --accent: #2f855a; }

    @keyframes floaty {
      0%,100% { transform: translateY(0); }
      50% { transform: translateY(-6px); }
    }
    @keyframes shine {
      0% { background-position: -200% 0; }
      100% { background-position: 200% 0; }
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
    }
    .cta-gradient:hover {
      filter: brightness(1.1);
      transform: scale(1.05);
    }
  </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-white to-emerald-50 text-gray-800">

  <!-- Container -->
  <div class="max-w-6xl mx-auto px-6 lg:px-10 py-12">

    <!-- Header -->
    <div class="bg-white/70 backdrop-blur-lg rounded-3xl shadow-md p-6 md:p-8 mb-10 border border-gray-100">
      <div class="flex items-center gap-3">
        <a href="{{ url('/') }}" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition" aria-label="Kembali">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
          </svg>
        </a>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Detail Paket Edukasi Anak </h1>
      </div>
      <p class="text-gray-600 mt-2">Jelajahi Paket Wisata Terbaik Menggala Ranch di Banyumas, Jawa Tengah</p>
    </div>

    <!-- Grid utama -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">
      <!-- Kartu Kiri -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-lg overflow-hidden card-hover">
        <img src="{{ asset('assets/edu.png') }}" alt="Foto Prewedding" class="w-full h-56 object-cover">
        <div class="p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-2">
            Paket Edukasi Anak <span class="text-emerald-700 font-bold">(Rp 15.000)</span>
          </h2>
          <p class="text-gray-600 text-sm leading-relaxed mb-4">
            Paket khusus untuk anak-anak TK dan SD yang ingin belajar mengenal hewan ternak secara langsung. 
            Kegiatan mencakup memberi makan hewan, bermain di area edukatif, dan belajar tentang kehidupan peternakan dengan cara menyenangkan.
          </p>
          <div class="flex flex-wrap items-center gap-3">
            <span class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full bg-emerald-50 text-emerald-700">
              ★ 4.8 Rating
            </span>
            <span class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full bg-blue-50 text-blue-700">
              Best Seller
            </span>
          </div>
        </div>
      </div>

      <!-- Detail Kanan -->
      <div class="bg-white rounded-2xl border border-emerald-100 shadow-lg p-6 md:p-8 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-50/60 via-white/70 to-blue-50/40"></div>
        <div class="relative z-10 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">

          <!-- Fasilitas -->
          <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Fasilitas</h3>
            <ul class="space-y-2 text-gray-700">
              <li>✓ Kebersihan terjamin</li>
              <li>✓ Area parkir luas</li>
              <li>✓ Ruang ganti nyaman</li>
              <li>✓ Tersedia pemandu</li>
            </ul>
          </div>

          <!-- Aktivitas -->
          <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Aktivitas</h3>
            <ul class="space-y-2 text-gray-700">
              <li>📸 Sesi foto outdoor</li>
              <li>🐴 Berinteraksi dengan hewan ternak</li>
              <li>🌿 Eksplorasi area ranch</li>
            </ul>
          </div>

          <!-- Jam -->
          <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Jam Operasional</h3>
            <p class="text-gray-700">09:00 – 17:00 WIB</p>
          </div>

          <!-- Lokasi -->
          <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Lokasi</h3>
            <p class="text-gray-700 text-sm">Hutan, Tumiyang, Kec. Pekuncen, Kabupaten Banyumas, Jawa Tengah</p>
          </div>
        </div>

        <!-- Tombol -->
        <div class="relative z-10 mt-10 text-center">
          <a href="{{ route('reservasi.form', ['paket' => 'Paket Edukasi Anak']) }}" class="cta-gradient shimmer text-white px-8 py-3 rounded-xl inline-flex items-center justify-center gap-2 font-semibold shadow-md">
            Pesan Sekarang
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Section Galeri -->
<section id="galeri" class="py-20 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6 lg:px-12 text-center">
    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-10">
      Galeri Menggala Ranch
    </h2>
    <p class="text-gray-600 mb-10 text-lg">
      Lihat berbagai momen indah dan suasana alami di Menggala Ranch. Setiap foto diambil langsung dari pengalaman pengunjung kami.
    </p>

    <!-- Grid Gaya Unsplash -->
    <div class="columns-2 md:columns-3 lg:columns-4 gap-4 space-y-4">
      <img src="https://picsum.photos/600/800?random=1" alt="Galeri 1" class="w-full rounded-xl shadow-md hover:opacity-90 hover:scale-[1.02] transition-transform duration-300 object-cover cursor-pointer">
      <img src="https://picsum.photos/500/500?random=2" alt="Galeri 2" class="w-full rounded-xl shadow-md hover:opacity-90 hover:scale-[1.02] transition-transform duration-300 object-cover cursor-pointer">
      <img src="https://picsum.photos/600/400?random=3" alt="Galeri 3" class="w-full rounded-xl shadow-md hover:opacity-90 hover:scale-[1.02] transition-transform duration-300 object-cover cursor-pointer">
      <img src="https://picsum.photos/500/700?random=4" alt="Galeri 4" class="w-full rounded-xl shadow-md hover:opacity-90 hover:scale-[1.02] transition-transform duration-300 object-cover cursor-pointer">
      <img src="https://picsum.photos/600/600?random=5" alt="Galeri 5" class="w-full rounded-xl shadow-md hover:opacity-90 hover:scale-[1.02] transition-transform duration-300 object-cover cursor-pointer">
      <img src="https://picsum.photos/500/600?random=6" alt="Galeri 6" class="w-full rounded-xl shadow-md hover:opacity-90 hover:scale-[1.02] transition-transform duration-300 object-cover cursor-pointer">
      <img src="https://picsum.photos/600/700?random=7" alt="Galeri 7" class="w-full rounded-xl shadow-md hover:opacity-90 hover:scale-[1.02] transition-transform duration-300 object-cover cursor-pointer">
      <img src="https://picsum.photos/600/500?random=8" alt="Galeri 8" class="w-full rounded-xl shadow-md hover:opacity-90 hover:scale-[1.02] transition-transform duration-300 object-cover cursor-pointer">
    </div>
  </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center hidden z-50">
  <div class="relative max-w-4xl w-full">
    <button id="closeLightbox" class="absolute top-4 right-4 text-white text-3xl font-bold hover:text-red-500 transition-colors">&times;</button>
    <img id="lightboxImg" src="" alt="Preview" class="w-full max-h-[80vh] object-contain rounded-xl shadow-lg">
  </div>
</div>

  <!-- Testimoni -->
  <section class="py-16 bg-emerald-50">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800 text-center mb-8">Apa Kata Mereka</h2>
    <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-6 px-6">
      <div class="bg-white p-6 rounded-2xl shadow-md">
        <p class="text-gray-700 italic mb-3">"Tempatnya keren banget, hasil fotonya natural dan romantis!"</p>
        <h4 class="font-semibold text-emerald-700">— Dita & Rian</h4>
      </div>
      <div class="bg-white p-6 rounded-2xl shadow-md">
        <p class="text-gray-700 italic mb-3">"Timnya ramah, lokasi luas, dan suasananya adem."</p>
        <h4 class="font-semibold text-emerald-700">— Rafi & Nisa</h4>
      </div>
      <div class="bg-white p-6 rounded-2xl shadow-md">
        <p class="text-gray-700 italic mb-3">"Worth it banget buat harga segini, puas banget hasilnya."</p>
        <h4 class="font-semibold text-emerald-700">— Andi & Lala</h4>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="max-w-6xl mx-auto py-16 px-6">
    <h2 class="text-2xl md:text-3xl font-bold text-gray-800 text-center mb-8">Pertanyaan yang Sering Diajukan</h2>
    <div class="space-y-6 max-w-3xl mx-auto">
      <details class="bg-white p-5 rounded-xl shadow-sm">
        <summary class="font-semibold cursor-pointer text-emerald-700">Apakah perlu booking terlebih dahulu?</summary>
        <p class="text-gray-600 mt-2">Ya, agar mendapatkan jadwal terbaik dan area tidak bentrok dengan pengunjung lain.</p>
      </details>
      <details class="bg-white p-5 rounded-xl shadow-sm">
        <summary class="font-semibold cursor-pointer text-emerald-700">Apakah tersedia fotografer dari pihak ranch?</summary>
        <p class="text-gray-600 mt-2">Kami bisa membantu merekomendasikan fotografer lokal berpengalaman.</p>
      </details>
      <details class="bg-white p-5 rounded-xl shadow-sm">
        <summary class="font-semibold cursor-pointer text-emerald-700">Apakah boleh membawa properti foto sendiri?</summary>
        <p class="text-gray-600 mt-2">Tentu saja, kamu bebas membawa properti sesuai konsep yang diinginkan.</p>
      </details>
    </div>
  </section>

  <!-- CTA Akhir -->
  <section class="text-center py-16 bg-gradient-to-r from-emerald-600 to-blue-600 text-white">
    <h2 class="text-2xl md:text-3xl font-bold mb-4">Siap Mengabadikan Momen Spesialmu?</h2>
    <p class="text-lg mb-6">Jadikan Menggala Ranch sebagai latar kisah cinta yang abadi.</p>
    <a href="#" class="bg-white text-emerald-700 px-8 py-3 rounded-xl font-semibold hover:scale-105 transition-transform">Pesan Sekarang</a>
  </section>

  <!-- Footer -->
  <section id="footer" class="bg-gray-100 pt-16">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 grid md:grid-cols-3 gap-12">
      <div>
        <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">Tetap Terhubung</h3>
        <p class="text-gray-700 mb-3">Alamat: Hutan, Tumiyang, Kec. Pekuncen, Kabupaten Banyumas</p>
        <p class="text-gray-700 mb-3">No HP: <a href="https://wa.me/6281229444421" target="_blank" class="text-blue-600 hover:underline">081229444421</a></p>
        <p class="text-gray-700 mb-2">Ikuti kami:</p>
        <div class="flex gap-3">
          <a href="https://www.tiktok.com/@menggalaranch"><img src="https://img.icons8.com/color/48/tiktok--v1.png" class="w-8 h-8 hover:scale-110 transition"/></a>
          <a href="https://www.instagram.com/menggalaranch"><img src="https://img.icons8.com/color/48/instagram-new--v1.png" class="w-8 h-8 hover:scale-110 transition"/></a>
        </div>
      </div>
      <div>
        <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">Menggala Ranch</h3>
        <ul class="space-y-3 text-gray-700">
          <li><a href="#" class="hover:text-blue-600">Beranda</a></li>
          <li><a href="#tentang" class="hover:text-blue-600">Tentang Kami</a></li>
          <li><a href="#paket" class="hover:text-blue-600">Paket</a></li>
          <li><a href="#review" class="hover:text-blue-600">Testimoni</a></li>
        </ul>
      </div>
      <div>
        <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">On Instagram</h3>
        <div class="flex flex-wrap gap-3">
          <img src="https://picsum.photos/80?random=11" class="w-14 h-14 rounded-full object-cover shadow-md hover:scale-105 transition">
          <img src="https://picsum.photos/80?random=12" class="w-14 h-14 rounded-full object-cover shadow-md hover:scale-105 transition">
          <img src="https://picsum.photos/80?random=13" class="w-14 h-14 rounded-full object-cover shadow-md hover:scale-105 transition">
          <img src="https://picsum.photos/80?random=14" class="w-14 h-14 rounded-full object-cover shadow-md hover:scale-105 transition">
        </div>
      </div>
    </div>
    <div class="w-full bg-gray-800 text-white text-center py-4 mt-16 text-base">
      © 2025 Kelompok 2. All rights reserved.
    </div>
  </section>

  <script src="{{ asset('js/lightbox.js') }}"></script>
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
