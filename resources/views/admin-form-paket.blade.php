<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $paket ? 'Edit' : 'Tambah' }} Paket Wisata | Menggala Ranch</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { 
      font-family: 'Inter', 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; 
    }
    .card-modern {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.98) 100%);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06), 0 1px 3px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
    }
    .card-modern:hover {
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1), 0 2px 6px rgba(0, 0, 0, 0.12);
      transform: translateY(-2px);
    }
    .section-header {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .input-modern {
      transition: all 0.2s ease;
    }
    .input-modern:focus {
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }
    .upload-area {
      border: 2px solid #cbd5e1;
      transition: all 0.3s ease;
    }
    .upload-area:hover {
      border-color: #10b981;
      background-color: #f0fdf4;
    }
    .upload-area.dragover {
      border-color: #10b981;
      background-color: #ecfdf5;
      transform: scale(1.02);
    }
  </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-emerald-50/30 to-slate-50 min-h-screen">
  <!-- Header -->
  <header class="bg-white/80 backdrop-blur-lg border-b border-slate-200/60 sticky top-0 z-10 shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold bg-gradient-to-r from-emerald-600 to-emerald-700 bg-clip-text text-transparent">
            {{ $paket ? 'Edit' : 'Tambah' }} Paket Wisata
          </h1>
          <p class="text-sm text-slate-500 mt-1">Kelola konten paket wisata yang ditampilkan di website</p>
        </div>
        <a href="{{ route('admin.kelola-paket') }}" 
           class="flex items-center gap-2 px-4 py-2 text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
          Kembali
        </a>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="max-w-7xl mx-auto px-6 py-8">
    @if($errors->any())
      <div class="mb-6 card-modern rounded-2xl p-4 border-l-4 border-rose-500 bg-rose-50">
        <div class="flex items-start gap-3">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-rose-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
          </svg>
          <div class="flex-1">
            <h3 class="font-semibold text-rose-800 mb-2">Terdapat kesalahan pada form:</h3>
            <ul class="list-disc list-inside text-sm text-rose-700 space-y-1">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    @endif

    <form action="{{ $paket ? route('admin.paket.update', $paket->ID_Paket) : route('admin.paket.store') }}" 
          method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @if($paket)
        @method('PUT')
      @endif

      <!-- Section 1: Informasi Dasar -->
      <section class="card-modern rounded-2xl p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
            </svg>
          </div>
          <h2 class="text-xl font-bold section-header">Informasi Dasar</h2>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Nama Paket <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="Nama_Paket" value="{{ old('Nama_Paket', $paket->Nama_Paket ?? '') }}" required
                   placeholder="Contoh: Paket Reguler"
                   class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
          </div>
          <!-- Lokasi otomatis, tidak perlu input -->
          <input type="hidden" name="Lokasi" value="Hutan Tumiyang, Kec. Pekuncen, Kabupaten Banyumas, Jawa Tengah">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Harga Tiket (Rp) <span class="text-rose-500">*</span>
            </label>
            <input type="text" id="hargaTiketDisplay" 
                   value="{{ old('Harga_Tiket', $paket->Harga_Tiket ?? '') ? 'Rp ' . number_format(old('Harga_Tiket', $paket->Harga_Tiket ?? 0), 0, ',', '.') : '' }}"
                   placeholder="Rp 25.000"
                   class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none"
                   oninput="formatRupiah(this)">
            <input type="hidden" name="Harga_Tiket" id="hargaTiketValue" 
                   value="{{ old('Harga_Tiket', $paket->Harga_Tiket ?? '') }}" required>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Status <span class="text-rose-500">*</span>
            </label>
            <select name="Status" required 
                    class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none bg-white">
              <option value="Aktif" {{ old('Status', $paket->Status ?? '') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
              <option value="Nonaktif" {{ old('Status', $paket->Status ?? '') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
          </div>
        </div>
      </section>

      <!-- Section 2: Deskripsi -->
      <section class="card-modern rounded-2xl p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
          </div>
          <h2 class="text-xl font-bold section-header">Deskripsi</h2>
        </div>
        <div class="space-y-6">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Deskripsi Singkat (untuk Card di Beranda)
            </label>
            <textarea name="Deskripsi_Singkat" rows="3" 
                      placeholder="Deskripsi singkat yang ditampilkan di card paket di halaman beranda..."
                      class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none resize-none">{{ old('Deskripsi_Singkat', $paket->Deskripsi_Singkat ?? '') }}</textarea>
            <p class="text-xs text-slate-500 mt-2 flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Maksimal 500 karakter
            </p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Deskripsi Lengkap (untuk Halaman Detail) <span class="text-rose-500">*</span>
            </label>
            <textarea name="Deskripsi_Paket" rows="6" required 
                      placeholder="Deskripsi lengkap paket wisata yang akan ditampilkan di halaman detail..."
                      class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none resize-none">{{ old('Deskripsi_Paket', $paket->Deskripsi_Paket ?? '') }}</textarea>
          </div>
        </div>
      </section>

      <!-- Section 3: Gambar Card -->
      <section class="card-modern rounded-2xl p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6.75A1.5 1.5 0 0019.5 5.25h-16.5a1.5 1.5 0 00-1.5 1.5v12.75a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
          </div>
          <h2 class="text-xl font-bold section-header">Gambar Card</h2>
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-3">
            Gambar untuk Card di Beranda (1 gambar)
          </label>
          @if($paket && $paket->Gambar_Card)
            <div class="relative group mb-4">
              <img src="{{ asset('storage/' . $paket->Gambar_Card) }}" alt="Current" 
                   class="w-full h-48 object-cover rounded-xl border-2 border-slate-200 shadow-md">
              <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition rounded-xl flex items-center justify-center">
                <span class="text-white text-sm font-medium">Gambar Saat Ini</span>
              </div>
            </div>
          @endif
          <div class="upload-area rounded-xl p-6 text-center">
            <input type="file" name="Gambar_Card" accept="image/*" id="gambarCard"
                   class="hidden">
            <label for="gambarCard" class="cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
              </svg>
              <p class="text-sm font-semibold text-slate-700 mb-1">Klik atau drag & drop untuk upload</p>
              <p class="text-xs text-slate-500">JPG, PNG, GIF • Maks. 2MB</p>
            </label>
          </div>
        </div>
      </section>

      <!-- Section 4: Fasilitas & Aktivitas -->
      <section class="card-modern rounded-2xl p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" />
            </svg>
          </div>
          <h2 class="text-xl font-bold section-header">Fasilitas & Aktivitas</h2>
        </div>
        <div class="grid md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Fasilitas</label>
            <textarea name="Fasilitas" rows="8" 
                      placeholder="Satu item per baris, contoh:&#10;✓ Kebersihan terjamin&#10;✓ Area parkir luas&#10;✓ Ruang ganti nyaman&#10;✓ Tersedia pemandu"
                      class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none resize-none font-mono text-sm">{{ old('Fasilitas', is_array($paket->Fasilitas ?? null) ? implode("\n", $paket->Fasilitas) : ($paket->Fasilitas ?? '')) }}</textarea>
            <p class="text-xs text-slate-500 mt-2 flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Satu item per baris
            </p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Aktivitas</label>
            <textarea name="Aktivitas" rows="8" 
                      placeholder="Satu item per baris, contoh:&#10;📸 Sesi foto outdoor&#10;🐴 Berinteraksi dengan hewan ternak&#10;🌿 Eksplorasi area ranch&#10;📷 Dokumentasi profesional"
                      class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none resize-none font-mono text-sm">{{ old('Aktivitas', is_array($paket->Aktivitas ?? null) ? implode("\n", $paket->Aktivitas) : ($paket->Aktivitas ?? '')) }}</textarea>
            <p class="text-xs text-slate-500 mt-2 flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Satu item per baris
            </p>
          </div>
        </div>
      </section>

      <!-- Section 5: Galeri -->
      <section class="card-modern rounded-2xl p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6.75A1.5 1.5 0 0019.5 5.25h-16.5a1.5 1.5 0 00-1.5 1.5v12.75a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
          </div>
          <h2 class="text-xl font-bold section-header">Galeri</h2>
        </div>
        
        <!-- Upload Multiple Images -->
        <div class="mb-6">
          <label class="block text-sm font-semibold text-slate-700 mb-3">
            Upload Gambar Galeri (Maks. 10 gambar)
          </label>
          <div class="upload-area rounded-xl p-6 text-center">
            <input type="file" name="Galeri_Files[]" accept="image/*" multiple
                   class="hidden" id="galeriFiles" max="10">
            <label for="galeriFiles" class="cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
              </svg>
              <p class="text-sm font-semibold text-slate-700 mb-1">Klik atau drag & drop untuk upload</p>
              <p class="text-xs text-slate-500">JPG, PNG, GIF • Maks. 2MB per gambar • Maks. 10 gambar</p>
            </label>
          </div>
          
          <!-- Preview Uploaded Images -->
          <div id="galeriPreview" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mt-6 hidden">
            <!-- Preview images will be inserted here -->
          </div>
        </div>

        <!-- Existing Images -->
        @if($paket && is_array($paket->Galeri) && count($paket->Galeri) > 0)
          <div class="border-t border-slate-200 pt-6">
            <label class="block text-sm font-semibold text-slate-700 mb-4">
              Gambar Galeri yang Sudah Ada <span class="text-slate-500 font-normal">({{ count($paket->Galeri) }} gambar)</span>
            </label>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4" id="existingGaleriContainer">
              @foreach($paket->Galeri as $index => $gambar)
                <div class="relative group galeri-item" data-index="{{ $index }}">
                  <div class="aspect-square rounded-xl overflow-hidden border-2 border-slate-200 shadow-sm">
                    <img src="{{ strpos($gambar, 'http') === 0 || strpos($gambar, '/storage/') === 0 ? $gambar : asset('storage/' . $gambar) }}" 
                         alt="Galeri {{ $index + 1 }}" 
                         class="w-full h-full object-cover">
                  </div>
                  <button type="button" onclick="removeGaleriImage(this, '{{ strpos($gambar, 'http') === 0 || strpos($gambar, '/storage/') === 0 ? $gambar : asset('storage/' . $gambar) }}')" 
                          class="absolute -top-2 -right-2 bg-rose-500 text-white rounded-full p-1.5 opacity-0 group-hover:opacity-100 transition shadow-lg hover:bg-rose-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
              @endforeach
            </div>
            <input type="hidden" name="removed_galeri" id="removedGaleri" value="[]">
          </div>
        @endif
      </section>


      <!-- Submit Buttons -->
      <div class="flex items-center justify-end gap-4 pt-4">
        <a href="{{ route('admin.kelola-paket') }}" 
           class="px-6 py-3 border-2 border-slate-300 rounded-xl text-slate-700 font-semibold hover:bg-slate-50 hover:border-slate-400 transition">
          Batal
        </a>
        <button type="submit" 
                class="px-8 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-xl font-semibold hover:from-emerald-700 hover:to-emerald-800 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
          <span class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
            {{ $paket ? 'Simpan Perubahan' : 'Tambah Paket' }}
          </span>
        </button>
      </div>
    </form>
  </main>

<script>
  // Preview uploaded images
  const galeriFilesInput = document.getElementById('galeriFiles');
  if (galeriFilesInput) {
    galeriFilesInput.addEventListener('change', function(e) {
      const preview = document.getElementById('galeriPreview');
      preview.innerHTML = '';
      preview.classList.remove('hidden');
      
      const files = Array.from(e.target.files);
      
      // Validasi max 10 gambar
      const existingCount = document.getElementById('existingGaleriContainer') 
        ? document.getElementById('existingGaleriContainer').children.length 
        : 0;
      
      if (existingCount + files.length > 10) {
        alert('Total gambar galeri tidak boleh lebih dari 10. Anda sudah memiliki ' + existingCount + ' gambar, dan mencoba menambahkan ' + files.length + ' gambar lagi.');
        e.target.value = '';
        preview.innerHTML = '';
        preview.classList.add('hidden');
        return;
      }
      
      files.forEach((file, index) => {
        if (file.size > 2 * 1024 * 1024) {
          alert(`Gambar ${file.name} terlalu besar. Maksimal 2MB per gambar.`);
          return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
          const div = document.createElement('div');
          div.className = 'relative group';
          div.innerHTML = `
            <div class="aspect-square rounded-xl overflow-hidden border-2 border-slate-200 shadow-sm">
              <img src="${e.target.result}" alt="Preview ${index + 1}" class="w-full h-full object-cover">
            </div>
            <button type="button" onclick="removePreviewImage(this)" 
                    class="absolute -top-2 -right-2 bg-rose-500 text-white rounded-full p-1.5 opacity-0 group-hover:opacity-100 transition shadow-lg hover:bg-rose-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          `;
          preview.appendChild(div);
        };
        reader.readAsDataURL(file);
      });
    });

    // Drag and drop
    const uploadArea = galeriFilesInput.closest('.upload-area');
    if (uploadArea) {
      ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, preventDefaults, false);
      });

      function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
      }

      ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, () => uploadArea.classList.add('dragover'), false);
      });

      ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, () => uploadArea.classList.remove('dragover'), false);
      });

      uploadArea.addEventListener('drop', handleDrop, false);

      function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        galeriFilesInput.files = files;
        galeriFilesInput.dispatchEvent(new Event('change', { bubbles: true }));
      }
    }
  }

  function removePreviewImage(button) {
    button.closest('div').remove();
    const preview = document.getElementById('galeriPreview');
    if (preview && preview.children.length === 0) {
      preview.classList.add('hidden');
    }
  }

  function removeGaleriImage(button, imageUrl) {
    if (confirm('Apakah Anda yakin ingin menghapus gambar ini?')) {
      button.closest('.galeri-item').remove();
      
      const removedInput = document.getElementById('removedGaleri');
      const removed = JSON.parse(removedInput.value || '[]');
      removed.push(imageUrl);
      removedInput.value = JSON.stringify(removed);
    }
  }

  // Format Rupiah untuk Harga Tiket
  function formatRupiah(input) {
    // Hapus semua karakter selain angka
    let value = input.value.replace(/\D/g, '');
    
    // Simpan nilai angka murni ke hidden input
    document.getElementById('hargaTiketValue').value = value;
    
    // Format dengan titik sebagai pemisah ribuan
    if (value) {
      value = parseInt(value).toLocaleString('id-ID');
      input.value = 'Rp ' + value;
    } else {
      input.value = '';
    }
  }

  // Validasi form sebelum submit
  document.querySelector('form').addEventListener('submit', function(e) {
    const hargaValue = document.getElementById('hargaTiketValue').value;
    if (!hargaValue || hargaValue === '0') {
      e.preventDefault();
      alert('Harga tiket harus diisi dan lebih dari 0');
      document.getElementById('hargaTiketDisplay').focus();
      return false;
    }
  });
</script>
</body>
</html>
