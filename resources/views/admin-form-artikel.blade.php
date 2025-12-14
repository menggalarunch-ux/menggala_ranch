<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $artikel ? 'Edit' : 'Tambah' }} Artikel | Menggala Ranch</title>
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
            {{ $artikel ? 'Edit' : 'Tambah' }} Artikel
          </h1>
          <p class="text-sm text-slate-500 mt-1">Kelola artikel dan event Menggala Ranch</p>
        </div>
        <a href="{{ route('admin.kelola-artikel') }}" 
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

    <form action="{{ $artikel ? route('admin.artikel.update', $artikel->ID_Artikel) : route('admin.artikel.store') }}" 
          method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @if($artikel)
        @method('PUT')
      @endif

      <!-- Section 1: Informasi Dasar Artikel -->
      <section class="card-modern rounded-2xl p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
          </div>
          <h2 class="text-xl font-bold section-header">Informasi Dasar Artikel</h2>
        </div>
        <div class="grid md:grid-cols-2 gap-6">
          <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Judul Artikel <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="Judul_Artikel" value="{{ old('Judul_Artikel', $artikel->Judul_Artikel ?? '') }}" required
                   placeholder="Contoh: Festival Peternakan Menggala Ranch 2025"
                   class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Kategori
            </label>
            <select name="Kategori" 
                    class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none bg-white">
              <option value="">Pilih Kategori</option>
              <option value="Event" {{ old('Kategori', $artikel->Kategori ?? '') === 'Event' ? 'selected' : '' }}>Event</option>
              <option value="Info Berita" {{ old('Kategori', $artikel->Kategori ?? '') === 'Info Berita' ? 'selected' : '' }}>Info Berita</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Status <span class="text-rose-500">*</span>
            </label>
            <select name="Status" required 
                    class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none bg-white">
              <option value="Draft" {{ old('Status', $artikel->Status ?? 'Draft') === 'Draft' ? 'selected' : '' }}>Draft</option>
              <option value="Published" {{ old('Status', $artikel->Status ?? '') === 'Published' ? 'selected' : '' }}>Published</option>
            </select>
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Deskripsi Singkat
            </label>
            <textarea name="Deskripsi_Singkat" rows="3" 
                      placeholder="Ringkasan singkat artikel yang akan ditampilkan di card artikel..."
                      class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none resize-none">{{ old('Deskripsi_Singkat', $artikel->Deskripsi_Singkat ?? '') }}</textarea>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Nama Event
            </label>
            <input type="text" name="Nama_Event" value="{{ old('Nama_Event', $artikel->Nama_Event ?? '') }}"
                   placeholder="Contoh: Festival Peternakan 2025"
                   class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Status Event <span class="text-rose-500">*</span>
            </label>
            <select name="Status_Event" required 
                    class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none bg-white">
              <option value="Akan Datang" {{ old('Status_Event', $artikel->Status_Event ?? 'Akan Datang') === 'Akan Datang' ? 'selected' : '' }}>Akan Datang</option>
              <option value="Selesai" {{ old('Status_Event', $artikel->Status_Event ?? '') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Tanggal Event
            </label>
            <input type="date" name="Tanggal_Event" value="{{ old('Tanggal_Event', $artikel && $artikel->Tanggal_Event ? $artikel->Tanggal_Event->format('Y-m-d') : '') }}"
                   class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
              Lokasi Event
            </label>
            <input type="text" name="Lokasi_Event" value="{{ old('Lokasi_Event', $artikel->Lokasi_Event ?? '') }}"
                   placeholder="Contoh: Menggala Ranch, Banyumas"
                   class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
          </div>
          <div class="md:col-span-2">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" name="Apakah_Sudah_Dilakukan" value="1" 
                     {{ old('Apakah_Sudah_Dilakukan', $artikel->Apakah_Sudah_Dilakukan ?? false) ? 'checked' : '' }}
                     class="w-5 h-5 text-emerald-600 border-slate-300 rounded focus:ring-emerald-500">
              <span class="text-sm font-semibold text-slate-700">Event sudah dilakukan</span>
            </label>
          </div>
        </div>
      </section>

      <!-- Section 2: Isi Artikel -->
      <section class="card-modern rounded-2xl p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
          </div>
          <h2 class="text-xl font-bold section-header">Isi Artikel</h2>
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">
            Konten Artikel <span class="text-rose-500">*</span>
          </label>
          <textarea name="Isi_Artikel" rows="15" required
                    class="input-modern w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none resize-y">{{ old('Isi_Artikel', $artikel->Isi_Artikel ?? '') }}</textarea>
        </div>
      </section>

      <!-- Section 3: Gambar Utama -->
      <section class="card-modern rounded-2xl p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6.75A1.5 1.5 0 0019.5 5.25h-16.5a1.5 1.5 0 00-1.5 1.5v12.75a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
          </div>
          <h2 class="text-xl font-bold section-header">Gambar Utama</h2>
        </div>
        <div>
          @if($artikel && $artikel->Gambar_Utama)
            <div class="relative group mb-4">
              <img src="{{ asset('storage/' . $artikel->Gambar_Utama) }}" alt="Current" 
                   class="w-full h-48 object-cover rounded-xl border-2 border-slate-200 shadow-md">
              <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition rounded-xl flex items-center justify-center">
                <span class="text-white text-sm font-medium">Gambar Saat Ini</span>
              </div>
              <label class="absolute top-2 right-2 cursor-pointer">
                <input type="checkbox" name="hapus_gambar_utama" value="1" class="hidden" id="hapusGambarUtama">
                <span class="px-3 py-1.5 bg-rose-500 text-white rounded-lg text-xs font-semibold hover:bg-rose-600 transition">
                  Hapus
                </span>
              </label>
            </div>
          @endif
          <div class="upload-area rounded-xl p-6 text-center">
            <input type="file" name="Gambar_Utama" accept="image/*" id="gambarUtama"
                   class="hidden">
            <label for="gambarUtama" class="cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
              </svg>
              <p class="text-sm font-semibold text-slate-700 mb-1">Klik atau drag & drop untuk upload</p>
              <p class="text-xs text-slate-500">JPG, PNG, GIF • Maks. 2MB</p>
            </label>
          </div>
        </div>
      </section>

      <!-- Section 3: Galeri Gambar (Maksimal 5) -->
      <section class="card-modern rounded-2xl p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6.75A1.5 1.5 0 0019.5 5.25h-16.5a1.5 1.5 0 00-1.5 1.5v12.75a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
          </div>
          <h2 class="text-xl font-bold section-header">Galeri Gambar</h2>
        </div>
        
        <!-- Upload Multiple Images (Maksimal 5) -->
        <div class="mb-6">
          <label class="block text-sm font-semibold text-slate-700 mb-3">
            Upload Gambar Galeri (Maks. 5 gambar)
          </label>
          <div class="upload-area rounded-xl p-6 text-center">
            <input type="file" name="Galeri_Gambar[]" accept="image/*" multiple
                   class="hidden" id="galeriGambar" max="5">
            <label for="galeriGambar" class="cursor-pointer">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
              </svg>
              <p class="text-sm font-semibold text-slate-700 mb-1">Klik atau drag & drop untuk upload</p>
              <p class="text-xs text-slate-500">JPG, PNG, GIF • Maks. 2MB per gambar • Maks. 5 gambar</p>
            </label>
          </div>
          
          <!-- Preview Uploaded Images -->
          <div id="galeriPreview" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mt-6 hidden">
            <!-- Preview images will be inserted here -->
          </div>
        </div>

        <!-- Existing Images -->
        @if($artikel && is_array($artikel->Galeri_Gambar) && count($artikel->Galeri_Gambar) > 0)
        <div class="mb-6">
          <label class="block text-sm font-semibold text-slate-700 mb-3">
            Gambar yang Sudah Ada
          </label>
          <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4" id="existingGaleri">
            @foreach($artikel->Galeri_Gambar as $gambar)
            <div class="galeri-item relative group" data-image="{{ $gambar }}">
              <img src="{{ asset('storage/' . $gambar) }}" 
                   alt="Galeri {{ $loop->iteration }}" 
                   class="w-full h-32 object-cover rounded-xl border-2 border-slate-200 shadow-md">
              <button type="button" onclick="removeGaleriImage(this, '{{ $gambar }}')" 
                      class="absolute top-2 right-2 px-2 py-1 bg-rose-500 text-white rounded-lg text-xs font-semibold hover:bg-rose-600 transition opacity-0 group-hover:opacity-100">
                Hapus
              </button>
              <input type="hidden" name="hapus_galeri[]" value="" class="galeri-remove-input" data-image="{{ $gambar }}">
            </div>
            @endforeach
          </div>
        </div>
        @endif
        <input type="hidden" id="removedGaleri" name="removed_galeri" value="[]">
      </section>

      <!-- Submit Button -->
      <div class="flex items-center justify-end gap-4">
        <a href="{{ route('admin.kelola-artikel') }}" 
           class="px-6 py-3 bg-slate-100 text-slate-700 rounded-xl font-semibold hover:bg-slate-200 transition">
          Batal
        </a>
        <button type="submit" 
                class="px-6 py-3 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition shadow-lg hover:shadow-xl">
          {{ $artikel ? 'Update Artikel' : 'Simpan Artikel' }}
        </button>
      </div>
    </form>
  </main>

  <script>
    // Preview Galeri Gambar
    const galeriGambarInput = document.getElementById('galeriGambar');
    if (galeriGambarInput) {
      galeriGambarInput.addEventListener('change', function(e) {
        const preview = document.getElementById('galeriPreview');
        preview.innerHTML = '';
        preview.classList.remove('hidden');

        const files = Array.from(e.target.files).slice(0, 5); // Maksimal 5
        
        files.forEach((file, index) => {
          if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
              const div = document.createElement('div');
              div.className = 'relative group';
              div.innerHTML = `
                <img src="${e.target.result}" alt="Preview ${index + 1}" 
                     class="w-full h-32 object-cover rounded-xl border-2 border-slate-200 shadow-md">
                <button type="button" onclick="removePreviewImage(this)" 
                        class="absolute top-2 right-2 px-2 py-1 bg-rose-500 text-white rounded-lg text-xs font-semibold hover:bg-rose-600 transition opacity-0 group-hover:opacity-100">
                  Hapus
                </button>
              `;
              preview.appendChild(div);
            };
            reader.readAsDataURL(file);
          }
        });
      });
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
        const galeriItem = button.closest('.galeri-item');
        const removeInput = galeriItem.querySelector('.galeri-remove-input');
        if (removeInput) {
          // Set value ke imageUrl untuk menandai gambar yang akan dihapus
          removeInput.value = imageUrl;
          // Tandai visual bahwa gambar akan dihapus
          galeriItem.style.opacity = '0.5';
          galeriItem.style.pointerEvents = 'none';
          galeriItem.classList.add('to-be-deleted');
        }
      }
    }

    // Validasi maksimal 5 gambar
    document.querySelector('form').addEventListener('submit', function(e) {
      const galeriInput = document.getElementById('galeriGambar');
      const existingGaleri = document.getElementById('existingGaleri');
      
      // Hitung gambar yang akan dihapus
      let deletedCount = 0;
      if (existingGaleri) {
        const toBeDeleted = existingGaleri.querySelectorAll('.to-be-deleted');
        deletedCount = toBeDeleted.length;
      }
      
      const existingCount = {{ $artikel && is_array($artikel->Galeri_Gambar) ? count($artikel->Galeri_Gambar) : 0 }} - deletedCount;
      const newCount = galeriInput ? galeriInput.files.length : 0;
      
      if (existingCount + newCount > 5) {
        e.preventDefault();
        alert('Maksimal 5 gambar untuk galeri. Setelah menghapus ' + deletedCount + ' gambar, Anda akan memiliki ' + existingCount + ' gambar dan mencoba menambahkan ' + newCount + ' gambar baru.');
        return false;
      }
    });
  </script>
</body>
</html>

