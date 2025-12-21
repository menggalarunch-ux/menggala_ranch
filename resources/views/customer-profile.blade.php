<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile Customer | Menggala Ranch</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: 'Inter', 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
    .glass {
      background: rgba(255, 255, 255, 0.92);
      box-shadow: 0 30px 70px rgba(15, 23, 42, 0.08);
      backdrop-filter: blur(18px);
    }
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateX(100%);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
    .animate-fade-in {
      animation: fadeIn 0.3s ease-out;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-white to-slate-50 min-h-screen">
  <!-- Navbar -->
  <nav class="bg-white/90 backdrop-blur-lg border-b border-slate-200 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <a href="/" class="flex items-center">
        <img src="{{ asset('assets/logo2.png') }}" alt="Menggala Ranch" class="h-14 md:h-16 w-auto object-contain">
      </a>
      <div class="flex items-center gap-4">
        <a href="/" class="text-slate-600 hover:text-emerald-600 font-medium transition">Beranda</a>
        @if(session('jwt_token') && session('user_type') === 'customer')
          <!-- Dropdown Menu -->
          <div class="relative group">
            <button class="flex items-center gap-2 text-emerald-600 font-semibold px-4 py-2 hover:bg-emerald-50 transition rounded-lg">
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
          <a href="{{ route('login') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
            Login
          </a>
        @endif
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="max-w-4xl mx-auto px-4 py-10 space-y-8">
    <!-- Header Section -->
    <section class="glass rounded-3xl p-8 border border-white">
      <div class="flex flex-wrap items-center gap-6">
        <div class="flex-1">
          <h1 class="text-3xl font-bold text-slate-800">Profile Saya</h1>
          <p class="text-sm text-slate-500 mt-1">Kelola informasi profil dan pengaturan akun Anda</p>
        </div>
        <div class="flex items-center gap-4">
          <div class="text-right">
            <p class="text-xs text-slate-500">{{ $customer->Nama_Customer }}</p>
            <p class="font-semibold text-slate-800">Customer</p>
          </div>
          @if($customer->Foto_Customer)
            <img src="{{ asset('storage/' . $customer->Foto_Customer) }}" 
                 alt="{{ $customer->Nama_Customer }}" 
                 class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-lg">
          @else
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-emerald-500 to-teal-500 text-white font-semibold grid place-items-center">
              {{ strtoupper(substr($customer->Nama_Customer, 0, 1)) }}
            </div>
          @endif
        </div>
      </div>
    </section>

    <!-- Profile Settings -->
    <section class="glass rounded-3xl p-8 border border-white">
      <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
        </div>
        <h2 class="text-xl font-bold text-slate-800">Pengaturan Profil</h2>
      </div>

      <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Foto Profile -->
        <div class="flex items-start gap-6">
          <div class="flex-shrink-0">
            <div class="relative">
              @if($customer->Foto_Customer)
                <img src="{{ asset('storage/' . $customer->Foto_Customer) }}" alt="Foto Customer" 
                     class="w-32 h-32 rounded-2xl object-cover border-4 border-white shadow-lg" id="fotoPreview">
              @else
                <div class="w-32 h-32 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-500 text-white font-bold text-4xl grid place-items-center border-4 border-white shadow-lg" id="fotoPreview">
                  {{ strtoupper(substr($customer->Nama_Customer, 0, 1)) }}
                </div>
              @endif
              <label for="Foto_Customer" class="absolute bottom-0 right-0 w-10 h-10 bg-emerald-600 text-white rounded-full grid place-items-center cursor-pointer hover:bg-emerald-700 transition shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </label>
              <input type="file" name="Foto_Customer" id="Foto_Customer" accept="image/*" class="hidden" onchange="previewFoto(event)">
            </div>
            <p class="text-xs text-slate-500 mt-2 text-center">Klik icon kamera untuk<br>mengubah foto</p>
          </div>

          <div class="flex-1 space-y-4">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-2">
                Nama Lengkap <span class="text-rose-500">*</span>
              </label>
              <input type="text" name="Nama_Customer" value="{{ old('Nama_Customer', $customer->Nama_Customer) }}" required
                     class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
              @error('Nama_Customer')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-2">
                Email <span class="text-rose-500">*</span>
              </label>
              <input type="email" name="Email" value="{{ old('Email', $customer->Email) }}" required
                     class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
              @error('Email')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-2">
                No. Handphone
              </label>
              <input type="text" name="No_HP" value="{{ old('No_HP', $customer->No_HP) }}"
                     class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
              @error('No_HP')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div class="pt-4">
              <button type="submit" class="px-6 py-3 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition">
                Simpan Perubahan
              </button>
            </div>
          </div>
        </div>
      </form>
    </section>

    <!-- Password Settings -->
    <section class="glass rounded-3xl p-8 border border-white">
      <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
        </div>
        <div>
          <h2 class="text-xl font-bold text-slate-800">
            @if($isGoogleOAuth ?? false)
              Buat Password
            @else
              Ubah Password
            @endif
          </h2>
          @if($isGoogleOAuth ?? false)
            <p class="text-sm text-slate-500 mt-1">Anda login menggunakan Google. Buat password untuk login dengan email dan password.</p>
          @endif
        </div>
      </div>

      <form action="{{ route('customer.profile.password') }}" method="POST" class="space-y-4 max-w-md">
        @csrf
        @method('PUT')

        @if(!($isGoogleOAuth ?? false))
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">
            Password Lama <span class="text-rose-500">*</span>
          </label>
          <input type="password" name="current_password" required
                 class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
          @error('current_password')
            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
          @enderror
        </div>
        @endif

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">
            Password Baru <span class="text-rose-500">*</span>
          </label>
          <input type="password" name="new_password" required minlength="6"
                 class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
          @error('new_password')
            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">
            Konfirmasi Password Baru <span class="text-rose-500">*</span>
          </label>
          <input type="password" name="new_password_confirmation" required minlength="6"
                 class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
        </div>

        <div class="pt-4">
          <button type="submit" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-semibold transition">
            @if($isGoogleOAuth ?? false)
              Buat Password
            @else
              Ubah Password
            @endif
          </button>
        </div>
      </form>
    </section>

    <!-- Account Info -->
    <section class="glass rounded-3xl p-6 border border-white">
      <h3 class="text-lg font-semibold text-slate-800 mb-4">Informasi Akun</h3>
      <div class="grid md:grid-cols-2 gap-4 text-sm">
        <div>
          <p class="text-slate-500">Tanggal Daftar</p>
          <p class="font-semibold text-slate-800 mt-1">
            {{ $customer->Tanggal_Daftar ? $customer->Tanggal_Daftar->format('d F Y') : '-' }}
          </p>
        </div>
        <div>
          <p class="text-slate-500">Status Akun</p>
          <p class="font-semibold text-emerald-600 mt-1">
            {{ $customer->Status ?? 'Aktif' }}
          </p>
        </div>
      </div>
    </section>
  </main>

  @php
    // Check both flash and regular session (like admin-settings)
    $successMessage = session('success') ?? session('_success_message');
    $errorMessage = session('error') ?? session('_error_message');
    $hasSuccess = !empty($successMessage);
    $hasError = !empty($errorMessage);
    
    // Debug logging
    \Log::info('Customer Profile View: Session check', [
      'has_success_flash' => session()->has('success'),
      'has_error_flash' => session()->has('error'),
      'has_success_regular' => session()->has('_success_message'),
      'has_error_regular' => session()->has('_error_message'),
      'success_value' => $successMessage,
      'error_value' => $errorMessage,
      'session_id' => session()->getId(),
      'all_session_keys' => array_keys(session()->all())
    ]);
    
    // Clear session messages after reading (if using regular session)
    if (session('_success_message')) {
      session()->forget('_success_message');
    }
    if (session('_error_message')) {
      session()->forget('_error_message');
    }
  @endphp

  @if($successMessage)
  <div id="successAlert" style="position: fixed !important; top: 20px !important; right: 20px !important; z-index: 99999 !important; background: #10b981 !important; color: white !important; padding: 16px 24px !important; border-radius: 12px !important; box-shadow: 0 10px 25px rgba(0,0,0,0.2) !important; display: flex !important; align-items: center !important; gap: 12px !important; min-width: 300px !important; max-width: 500px !important;">
    <svg xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <span style="flex: 1;">{{ $successMessage }}</span>
    <button onclick="closeAlert('successAlert')" style="background: rgba(255,255,255,0.2); border: none; color: white; padding: 4px; border-radius: 4px; cursor: pointer; flex-shrink: 0; transition: background 0.2s;">
      <svg xmlns="http://www.w3.org/2000/svg" style="width: 16px; height: 16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
  </div>
  <script>
    setTimeout(function() {
      const alert = document.getElementById('successAlert');
      if (alert && alert.parentNode) {
        alert.style.transition = 'opacity 0.5s, transform 0.5s';
        alert.style.opacity = '0';
        alert.style.transform = 'translateX(100%)';
        setTimeout(function() { 
          if (alert && alert.parentNode) {
            alert.remove(); 
          }
        }, 500);
      }
    }, 5000);
  </script>
  @endif

  @if($errorMessage)
  <div id="errorAlert" style="position: fixed !important; top: 20px !important; right: 20px !important; z-index: 99999 !important; background: #ef4444 !important; color: white !important; padding: 16px 24px !important; border-radius: 12px !important; box-shadow: 0 10px 25px rgba(0,0,0,0.2) !important; display: flex !important; align-items: center !important; gap: 12px !important; min-width: 300px !important; max-width: 500px !important;">
    <svg xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <span style="flex: 1;">{{ $errorMessage }}</span>
    <button onclick="closeAlert('errorAlert')" style="background: rgba(255,255,255,0.2); border: none; color: white; padding: 4px; border-radius: 4px; cursor: pointer; flex-shrink: 0; transition: background 0.2s;">
      <svg xmlns="http://www.w3.org/2000/svg" style="width: 16px; height: 16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
  </div>
  <script>
    setTimeout(function() {
      const alert = document.getElementById('errorAlert');
      if (alert && alert.parentNode) {
        alert.style.transition = 'opacity 0.5s, transform 0.5s';
        alert.style.opacity = '0';
        alert.style.transform = 'translateX(100%)';
        setTimeout(function() { 
          if (alert && alert.parentNode) {
            alert.remove(); 
          }
        }, 500);
      }
    }, 5000);
  </script>
  @endif

  <script>
    function previewFoto(event) {
      const reader = new FileReader();
      reader.onload = function() {
        const output = document.getElementById('fotoPreview');
        if (output.tagName === 'IMG') {
          output.src = reader.result;
        } else {
          // If it's a div (initials), replace it with an img tag
          const img = document.createElement('img');
          img.src = reader.result;
          img.alt = "Foto Customer";
          img.className = "w-32 h-32 rounded-2xl object-cover border-4 border-white shadow-lg";
          img.id = "fotoPreview";
          output.parentNode.replaceChild(img, output);
        }
      };
      reader.readAsDataURL(event.target.files[0]);
    }

    function closeAlert(alertId) {
      const alert = document.getElementById(alertId);
      if (alert) {
        alert.style.transition = 'opacity 0.3s, transform 0.3s';
        alert.style.opacity = '0';
        alert.style.transform = 'translateX(100%)';
        setTimeout(() => alert.remove(), 300);
      }
    }

    // Auto hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
      console.log('Customer Profile: DOMContentLoaded - Checking for alerts');
      const successAlert = document.getElementById('successAlert');
      const errorAlert = document.getElementById('errorAlert');
      
      console.log('Success alert element:', successAlert);
      console.log('Error alert element:', errorAlert);
      
      if (successAlert) {
        console.log('Success alert found, will auto-hide in 5 seconds');
        console.log('Success message:', successAlert.textContent);
        setTimeout(() => {
          closeAlert('successAlert');
        }, 5000);
      } else {
        console.log('Success alert NOT found in DOM');
      }
      
      if (errorAlert) {
        console.log('Error alert found, will auto-hide in 5 seconds');
        console.log('Error message:', errorAlert.textContent);
        setTimeout(() => {
          closeAlert('errorAlert');
        }, 5000);
      } else {
        console.log('Error alert NOT found in DOM');
      }
    });
  </script>
</body>
</html>

