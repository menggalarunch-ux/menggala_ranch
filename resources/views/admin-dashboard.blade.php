<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin | Menggala Ranch</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    body { font-family: 'Inter', 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
    .glass {
      background: rgba(255, 255, 255, 0.92);
      box-shadow: 0 30px 70px rgba(15, 23, 42, 0.08);
      backdrop-filter: blur(18px);
    }
  </style>
</head>
<body class="bg-slate-50 min-h-screen overflow-hidden">
  <!-- Sidebar -->
  <aside id="sidebar" class="hidden lg:flex flex-col fixed left-0 top-0 h-screen w-72 bg-white border-r border-slate-200 transition-all duration-300 overflow-y-auto z-30">
    <div class="px-6 py-10 flex items-center justify-between gap-3">
      <div class="flex items-center gap-3">
        <img id="sidebarLogo" src="{{ asset('assets/logo2.png') }}" alt="Menggala Ranch" class="w-12 h-12 rounded-full shadow">
        <div id="sidebarBrand">
          <p class="text-xs text-slate-500 uppercase tracking-[0.3em]">Menggala</p>
          <p class="text-lg font-bold text-emerald-600">Admin Panel</p>
        </div>
      </div>
    <div class="grid place-items-center">
  <button id="sidebarToggle" class="w-10 h-10 grid place-items-center transition">
    <svg id="hamburgerIcon" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 transition-all duration-300"
      fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
      <path id="line1" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16" />
      <path id="line2" stroke-linecap="round" stroke-linejoin="round" d="M4 12h16" />
      <path id="line3" stroke-linecap="round" stroke-linejoin="round" d="M4 18h16" />
    </svg>
  </button>
</div>

    </div>
    <nav class="flex-1 px-4 space-y-1 text-sm">
      @php
      $sidebar = [
        ['label' => 'Dashboard', 'icon' => 'home', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.dashboard', 'active' => true],
        ['label' => 'Kelola Reservasi', 'icon' => 'clipboard', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-reservasi'],
        ['label' => 'Kelola Customer', 'icon' => 'users', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-customer'],
        ['label' => 'Kelola Ulasan', 'icon' => 'star', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-ulasan'],
        ['label' => 'Kelola Paket Wisata', 'icon' => 'package', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-paket'],
        ['label' => 'Kelola Keuangan', 'icon' => 'wallet', 'color' => 'text-teal-500 bg-teal-50', 'route' => 'admin.kelola-keuangan'],
        ['label' => 'Kelola Artikel', 'icon' => 'article', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-artikel'],
        ['label' => 'Settings', 'icon' => 'cog', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.settings'],
      ];
      @endphp
      @foreach ($sidebar as $item)
        <a href="{{ isset($item['route']) ? route($item['route']) : '#' }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition relative
                  {{ ($item['active'] ?? false) ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
          <span class="w-10 h-10 rounded-2xl grid place-items-center {{ $item['color'] ?? 'bg-slate-100 text-slate-500' }}">
            @switch($item['icon'] ?? 'dot')
              @case('home')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4M9 21h6"/></svg>
                @break
              @case('clipboard')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2m-4 0V3m0 2a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                @break
              @case('users')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16 14a4 4 0 01-8 0m8 0a4 4 0 018 0v2a2 2 0 01-2 2h-1.5m-12-4a4 4 0 00-8 0v2a2 2 0 002 2H5.5M16 14a4 4 0 00-8 0"/></svg>
                @break
              @case('star')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                @break
              @case('package')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                @break
              @case('wallet')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3"/>
                </svg>
                @break
              @case('article')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                @break
              @case('cog')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317a1 1 0 011.35-.447 9.04 9.04 0 013.337 3.337 1 1 0 01-.447 1.35l-.91.455a1 1 0 00-.516.832v1.174a1 1 0 00.516.832l.91.455a1 1 0 01.447 1.35 9.04 9.04 0 01-3.337 3.337 1 1 0 01-1.35-.447l-.455-.91a1 1 0 00-.832-.516H9.679a1 1 0 00-.832.516l-.455.91a1 1 0 01-1.35.447 9.04 9.04 0 01-3.337-3.337 1 1 0 01.447-1.35l.91-.455a1 1 0 00.516-.832v-1.174a1 1 0 00-.516-.832l-.91-.455a1 1 0 01-.447-1.35 9.04 9.04 0 013.337-3.337 1 1 0 011.35.447l.455.91a1 1 0 00.832.516h1.174a1 1 0 00.832-.516l.455-.91zM12 14a2 2 0 100-4 2 2 0 000 4z"/></svg>
                @break
              @default
                <span class="w-2 h-2 rounded-full {{ ($item['active'] ?? false) ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
            @endswitch
          </span>
          <span class="sidebar-text flex-1">{{ $item['label'] }}</span>
          @if($item['label'] === 'Kelola Reservasi' && ($reservationNotificationCount ?? 0) > 0)
            <span class="flex items-center justify-center min-w-[20px] h-5 px-1.5 text-xs font-semibold text-white bg-red-500 rounded-full">{{ $reservationNotificationCount }}</span>
          @endif
          @if($item['label'] === 'Kelola Ulasan' && ($ulasanNotificationCount ?? 0) > 0)
            <span class="flex items-center justify-center min-w-[20px] h-5 px-1.5 text-xs font-semibold text-white bg-red-500 rounded-full">{{ $ulasanNotificationCount }}</span>
          @endif
        </a>
      @endforeach
    </nav>
    <div class="px-6 py-6 border-t border-slate-200">
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="flex items-center gap-2 text-rose-500 font-semibold hover:text-rose-600 transition-colors w-full">
          <span class="w-2 h-2 rounded-full bg-rose-400 animate-pulse"></span>
          Logout
        </button>
      </form>
    </div>
  </aside>

  <!-- Mobile top bar -->
  <header class="lg:hidden fixed top-4 left-4 right-4 z-40 flex items-center justify-between px-4 py-3 bg-white/90 backdrop-blur rounded-2xl shadow">
    <div class="flex items-center gap-3">
      <img src="{{ asset('assets/logo2.png') }}" class="w-10 h-10 rounded-full" alt="Logo">
      <div>
        <p class="text-xs text-slate-500">Menggala Ranch</p>
        <p class="font-semibold text-slate-800">Dashboard Admin</p>
      </div>
    </div>
    <button class="w-10 h-10 grid place-items-center rounded-xl bg-emerald-600 text-white">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>
  </header>

  <!-- Main content -->
  <main id="mainContent" class="lg:ml-72 px-4 lg:px-10 py-10 mt-20 lg:mt-0 space-y-8 h-screen overflow-y-auto transition-all duration-300" style="width: calc(100% - 288px);">
    <!-- Header Section -->
    <section class="glass rounded-3xl p-8 border border-white">
      <div class="flex flex-wrap items-center gap-6">
        <div class="flex-1">
          <p class="text-sm text-slate-500">Hai Admin 👋🏼</p>
          <h2 class="text-3xl font-bold text-slate-800 mt-2">Dashboard Admin</h2>
          <p class="text-sm text-slate-500 mt-1">Ringkasan statistik dan aktivitas terbaru dari semua menu.</p>
        </div>
        <div class="flex items-center gap-4 ml-auto">
          <div class="text-right">
            <p class="text-xs text-slate-500">{{ $currentAdmin->Nama_Admin ?? session('user_name', 'Admin') }}</p>
            <p class="font-semibold text-slate-800">Administrator</p>
            <p class="text-xs text-emerald-600 font-semibold">Online</p>
          </div>
          @if($currentAdmin && $currentAdmin->Foto_Admin)
            <img src="{{ asset('storage/' . $currentAdmin->Foto_Admin) }}" 
                 alt="{{ $currentAdmin->Nama_Admin }}" 
                 class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-lg">
          @else
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-emerald-500 to-teal-500 text-white font-semibold grid place-items-center">
              {{ strtoupper(substr($currentAdmin->Nama_Admin ?? session('user_name', 'A'), 0, 1)) }}
            </div>
          @endif
        </div>
      </div>
    </section>

    <!-- Statistik Cards -->
    <div class="grid lg:grid-cols-4 md:grid-cols-2 gap-5">
      <!-- Total Reservasi -->
      <article class="glass rounded-3xl border border-white px-6 py-6 shadow-md transition transform hover:-translate-y-1 hover:shadow-lg">
        <div class="flex items-center justify-between mb-4">
          <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2m-4 0V3m0 2a2 2 0 104 0m-4 0a2 2 0 114 0" />
            </svg>
          </div>
          <a href="{{ route('admin.kelola-reservasi') }}" class="text-xs text-slate-400 hover:text-indigo-600">Lihat semua →</a>
        </div>
        <p class="text-xs uppercase tracking-wide text-slate-400 mb-2">Total Reservasi</p>
        <p class="text-3xl font-bold text-slate-800 mb-1">{{ number_format($totalReservasi) }}</p>
        <div class="flex items-center gap-2 mt-3">
          <span class="px-2 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600">{{ $reservasiPaid }} Lunas</span>
          <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-50 text-yellow-600">{{ $reservasiPending }} Pending</span>
        </div>
      </article>

      <!-- Total Customer -->
      <article class="glass rounded-3xl border border-white px-6 py-6 shadow-md transition transform hover:-translate-y-1 hover:shadow-lg">
        <div class="flex items-center justify-between mb-4">
          <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 14a4 4 0 01-8 0m8 0a4 4 0 018 0v2a2 2 0 01-2 2h-1.5m-12-4a4 4 0 00-8 0v2a2 2 0 002 2H5.5M16 14a4 4 0 00-8 0" />
            </svg>
          </div>
          <a href="{{ route('admin.kelola-customer') }}" class="text-xs text-slate-400 hover:text-amber-600">Lihat semua →</a>
        </div>
        <p class="text-xs uppercase tracking-wide text-slate-400 mb-2">Total Customer</p>
        <p class="text-3xl font-bold text-slate-800 mb-1">{{ number_format($totalCustomer) }}</p>
        <p class="text-xs text-slate-500 mt-2">+{{ $customerBaruBulanIni }} customer baru bulan ini</p>
      </article>

      <!-- Total Ulasan -->
      <article class="glass rounded-3xl border border-white px-6 py-6 shadow-md transition transform hover:-translate-y-1 hover:shadow-lg">
        <div class="flex items-center justify-between mb-4">
          <div class="w-12 h-12 rounded-xl bg-rose-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-rose-600" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
          </div>
          <a href="{{ route('admin.kelola-ulasan') }}" class="text-xs text-slate-400 hover:text-rose-600">Lihat semua →</a>
        </div>
        <p class="text-xs uppercase tracking-wide text-slate-400 mb-2">Total Ulasan</p>
        <p class="text-3xl font-bold text-slate-800 mb-1">{{ number_format($totalUlasan) }}</p>
        <div class="flex items-center gap-2 mt-3">
          <span class="text-sm font-semibold text-amber-600">⭐ {{ $rataRataRating }}/5</span>
          <span class="text-xs text-slate-500">({{ $ulasanBulanIni }} ulasan bulan ini)</span>
        </div>
      </article>

      <!-- Total Pendapatan -->
      <article class="glass rounded-3xl border border-white px-6 py-6 shadow-md transition transform hover:-translate-y-1 hover:shadow-lg">
        <div class="flex items-center justify-between mb-4">
          <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
        <p class="text-xs uppercase tracking-wide text-slate-400 mb-2">Total Pendapatan</p>
        <p class="text-3xl font-bold text-emerald-600 mb-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-500 mt-2">Dari {{ $reservasiPaid }} reservasi yang sudah dibayar</p>
      </article>
    </div>

    <!-- Grafik Section -->
    <div class="grid lg:grid-cols-2 gap-6">
      <!-- Grafik Reservasi per Bulan -->
      <section class="glass rounded-3xl border border-white p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <h3 class="font-semibold text-slate-800 text-lg">Reservasi per Bulan</h3>
            <p class="text-xs text-slate-500 mt-1">7 bulan terakhir</p>
          </div>
        </div>
        <div class="relative" style="height: 300px; max-height: 300px;">
          <canvas id="reservasiChart"></canvas>
        </div>
      </section>

      <!-- Grafik Status Reservasi -->
      <section class="glass rounded-3xl border border-white p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <h3 class="font-semibold text-slate-800 text-lg">Status Reservasi</h3>
            <p class="text-xs text-slate-500 mt-1">Distribusi status pembayaran</p>
          </div>
        </div>
        <div class="relative" style="height: 300px; max-height: 300px;">
          <canvas id="statusChart"></canvas>
        </div>
      </section>
    </div>

    <!-- Grafik Pendapatan & Rating -->
    <div class="grid lg:grid-cols-2 gap-6">
      <!-- Grafik Pendapatan per Bulan -->
      <section class="glass rounded-3xl border border-white p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <h3 class="font-semibold text-slate-800 text-lg">Pendapatan per Bulan</h3>
            <p class="text-xs text-slate-500 mt-1">7 bulan terakhir (Rp)</p>
          </div>
        </div>
        <div class="relative" style="height: 300px; max-height: 300px;">
          <canvas id="pendapatanChart"></canvas>
        </div>
      </section>

      <!-- Grafik Distribusi Rating -->
      <section class="glass rounded-3xl border border-white p-6">
        <div class="flex items-center justify-between mb-6">
          <div>
            <h3 class="font-semibold text-slate-800 text-lg">Distribusi Rating</h3>
            <p class="text-xs text-slate-500 mt-1">Jumlah ulasan per rating</p>
          </div>
        </div>
        <div class="relative" style="height: 300px; max-height: 300px;">
          <canvas id="ratingChart"></canvas>
        </div>
      </section>
    </div>

    <!-- Menu Cepat & Data Terbaru -->
    <div class="grid lg:grid-cols-3 gap-6">
      <!-- Menu Cepat -->
      <section class="glass rounded-3xl border border-white p-6">
        <div class="flex items-center justify-between mb-6">
          <h3 class="font-semibold text-slate-800 text-lg">Menu Cepat</h3>
          <span class="text-xs text-slate-500">Akses cepat</span>
        </div>
        <div class="space-y-3">
          <a href="{{ route('admin.kelola-reservasi') }}" class="flex items-center gap-3 p-4 rounded-xl border border-slate-100 hover:border-indigo-300 hover:bg-indigo-50/50 transition group">
            <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center group-hover:bg-indigo-200 transition">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2m-4 0V3m0 2a2 2 0 104 0m-4 0a2 2 0 114 0" />
              </svg>
            </div>
            <div class="flex-1">
              <p class="text-sm font-semibold text-slate-800">Kelola Reservasi</p>
              <p class="text-xs text-slate-500">Monitor semua reservasi</p>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-400 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
          </a>

          <a href="{{ route('admin.kelola-paket') }}" class="flex items-center gap-3 p-4 rounded-xl border border-slate-100 hover:border-blue-300 hover:bg-blue-50/50 transition group">
            <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
              </svg>
            </div>
            <div class="flex-1">
              <p class="text-sm font-semibold text-slate-800">Tambah Paket</p>
              <p class="text-xs text-slate-500">Buat paket wisata baru</p>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
          </a>

          <a href="{{ route('admin.kelola-customer') }}" class="flex items-center gap-3 p-4 rounded-xl border border-slate-100 hover:border-amber-300 hover:bg-amber-50/50 transition group">
            <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center group-hover:bg-amber-200 transition">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 14a4 4 0 01-8 0m8 0a4 4 0 018 0v2a2 2 0 01-2 2h-1.5m-12-4a4 4 0 00-8 0v2a2 2 0 002 2H5.5M16 14a4 4 0 00-8 0" />
              </svg>
            </div>
            <div class="flex-1">
              <p class="text-sm font-semibold text-slate-800">Kelola Customer</p>
              <p class="text-xs text-slate-500">Lihat data customer</p>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-400 group-hover:text-amber-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
          </a>

          <a href="{{ route('admin.kelola-ulasan') }}" class="flex items-center gap-3 p-4 rounded-xl border border-slate-100 hover:border-rose-300 hover:bg-rose-50/50 transition group">
            <div class="w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center group-hover:bg-rose-200 transition">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-rose-600" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
              </svg>
            </div>
            <div class="flex-1">
              <p class="text-sm font-semibold text-slate-800">Kelola Ulasan</p>
              <p class="text-xs text-slate-500">Monitor ulasan customer</p>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-400 group-hover:text-rose-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
          </a>
        </div>
      </section>

      <!-- Reservasi Terbaru -->
      <section class="glass rounded-3xl border border-white p-6">
        <div class="flex items-center justify-between mb-6">
          <h3 class="font-semibold text-slate-800 text-lg">Reservasi Terbaru</h3>
          <a href="{{ route('admin.kelola-reservasi') }}" class="text-xs text-indigo-600 hover:text-indigo-700">Lihat semua →</a>
        </div>
        <div class="space-y-3 max-h-96 overflow-y-auto">
          @forelse($reservasiTerbaru as $reservasi)
            <div class="flex items-start gap-3 p-3 rounded-xl border border-slate-100 hover:bg-slate-50 transition">
              <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 text-white font-semibold grid place-items-center text-sm flex-shrink-0">
                {{ strtoupper(substr($reservasi->customer->Nama_Customer ?? 'N', 0, 1)) }}
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-slate-800 truncate">{{ $reservasi->customer->Nama_Customer ?? 'N/A' }}</p>
                <p class="text-xs text-slate-500">{{ $reservasi->paketWisata->Nama_Paket ?? 'N/A' }}</p>
                <div class="flex items-center gap-2 mt-1">
                  <span class="px-2 py-0.5 rounded-full text-xs font-semibold 
                    @if(strtolower($reservasi->Status) == 'paid') bg-emerald-50 text-emerald-600
                    @elseif(strtolower($reservasi->Status) == 'pending') bg-yellow-50 text-yellow-600
                    @else bg-red-50 text-red-600
                    @endif">
                    {{ ucfirst($reservasi->Status) }}
                  </span>
                  <span class="text-xs text-slate-400">{{ $reservasi->Tanggal_Reservasi ? $reservasi->Tanggal_Reservasi->format('d/m/Y') : '-' }}</span>
                </div>
              </div>
            </div>
          @empty
            <p class="text-sm text-slate-500 text-center py-4">Belum ada reservasi</p>
          @endforelse
        </div>
      </section>

      <!-- Ulasan Terbaru -->
      <section class="glass rounded-3xl border border-white p-6">
        <div class="flex items-center justify-between mb-6">
          <h3 class="font-semibold text-slate-800 text-lg">Ulasan Terbaru</h3>
          <a href="{{ route('admin.kelola-ulasan') }}" class="text-xs text-rose-600 hover:text-rose-700">Lihat semua →</a>
        </div>
        <div class="space-y-3 max-h-96 overflow-y-auto">
          @forelse($ulasanTerbaru as $ulasan)
            <div class="flex items-start gap-3 p-3 rounded-xl border border-slate-100 hover:bg-slate-50 transition">
              <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rose-500 to-pink-500 text-white font-semibold grid place-items-center text-sm flex-shrink-0">
                {{ strtoupper(substr($ulasan->customer->Nama_Customer ?? 'N', 0, 1)) }}
              </div>
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                  <p class="text-sm font-semibold text-slate-800 truncate">{{ $ulasan->customer->Nama_Customer ?? 'N/A' }}</p>
                  <div class="flex items-center gap-1">
                    @for($i = 1; $i <= 5; $i++)
                      <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 {{ $i <= $ulasan->Rating ? 'text-amber-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                      </svg>
                    @endfor
                  </div>
                </div>
                <p class="text-xs text-slate-500 line-clamp-2">{{ $ulasan->Komentar ?? '-' }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ $ulasan->Tanggal_Ulasan ? $ulasan->Tanggal_Ulasan->format('d/m/Y') : '-' }}</p>
              </div>
            </div>
          @empty
            <p class="text-sm text-slate-500 text-center py-4">Belum ada ulasan</p>
          @endforelse
        </div>
      </section>
    </div>

    <!-- Statistik Tambahan -->
    <div class="grid lg:grid-cols-3 gap-6">
      <section class="glass rounded-3xl border border-white p-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="font-semibold text-slate-800">Paket Wisata</h3>
        </div>
        <div class="flex items-center gap-4">
          <div class="flex-1">
            <p class="text-3xl font-bold text-blue-600">{{ $totalPaket }}</p>
            <p class="text-xs text-slate-500 mt-1">Total Paket</p>
          </div>
          <div class="flex-1">
            <p class="text-3xl font-bold text-emerald-600">{{ $paketAktif }}</p>
            <p class="text-xs text-slate-500 mt-1">Paket Aktif</p>
          </div>
        </div>
        <a href="{{ route('admin.kelola-paket') }}" class="mt-4 inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700 font-semibold">
          Kelola Paket →
        </a>
      </section>

      <section class="glass rounded-3xl border border-white p-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="font-semibold text-slate-800">Ringkasan Status</h3>
        </div>
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <span class="text-sm text-slate-600">Lunas</span>
            <span class="text-sm font-semibold text-emerald-600">{{ $reservasiPaid }}</span>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-sm text-slate-600">Pending</span>
            <span class="text-sm font-semibold text-yellow-600">{{ $reservasiPending }}</span>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-sm text-slate-600">Dibatalkan</span>
            <span class="text-sm font-semibold text-red-600">{{ $reservasiCancelled }}</span>
          </div>
        </div>
      </section>

      <section class="glass rounded-3xl border border-white p-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="font-semibold text-slate-800">Aktivitas Bulan Ini</h3>
        </div>
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <span class="text-sm text-slate-600">Customer Baru</span>
            <span class="text-sm font-semibold text-amber-600">+{{ $customerBaruBulanIni }}</span>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-sm text-slate-600">Ulasan Baru</span>
            <span class="text-sm font-semibold text-rose-600">+{{ $ulasanBulanIni }}</span>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-sm text-slate-600">Rata-rata Rating</span>
            <span class="text-sm font-semibold text-amber-600">⭐ {{ $rataRataRating }}/5</span>
          </div>
        </div>
      </section>
    </div>
  </main>

<script>
  (function() {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const brand = document.getElementById('sidebarBrand');
    const logo = document.getElementById('sidebarLogo');
    const textNodes = document.querySelectorAll('.sidebar-text');
    const mainContent = document.getElementById('mainContent');

    toggle?.addEventListener('click', () => {
      const isCollapsed = sidebar?.classList.contains('w-24');
      
      sidebar?.classList.toggle('w-72');
      sidebar?.classList.toggle('w-24');
      brand?.classList.toggle('hidden');
      logo?.classList.toggle('hidden');
      textNodes.forEach(node => node.classList.toggle('hidden'));
      
      // Update main content width
      if (mainContent) {
        if (isCollapsed) {
          // Expand sidebar: w-24 (96px) -> w-72 (288px)
          mainContent.style.width = 'calc(100% - 288px)';
          mainContent.classList.remove('lg:ml-24');
          mainContent.classList.add('lg:ml-72');
        } else {
          // Collapse sidebar: w-72 (288px) -> w-24 (96px)
          mainContent.style.width = 'calc(100% - 96px)';
          mainContent.classList.remove('lg:ml-72');
          mainContent.classList.add('lg:ml-24');
        }
      }
    });

    // Chart.js Configuration
    const chartOptions = {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top',
        },
      },
      scales: {
        y: {
          beginAtZero: true
        }
      },
      layout: {
        padding: {
          top: 10,
          bottom: 10,
          left: 10,
          right: 10
        }
      }
    };

    // Grafik Reservasi per Bulan
    const reservasiCtx = document.getElementById('reservasiChart');
    if (reservasiCtx) {
      new Chart(reservasiCtx, {
        type: 'line',
        data: {
          labels: @json($labelsBulan),
          datasets: [{
            label: 'Jumlah Reservasi',
            data: @json($dataReservasi),
            borderColor: 'rgb(99, 102, 241)',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            tension: 0.4,
            fill: true
          }]
        },
        options: chartOptions
      });
    }

    // Grafik Status Reservasi
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
      new Chart(statusCtx, {
        type: 'doughnut',
        data: {
          labels: ['Lunas', 'Pending', 'Dibatalkan'],
          datasets: [{
            data: [{{ $statusData['Paid'] }}, {{ $statusData['Pending'] }}, {{ $statusData['Cancelled'] }}],
            backgroundColor: [
              'rgb(16, 185, 129)',
              'rgb(234, 179, 8)',
              'rgb(239, 68, 68)'
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom',
            }
          }
        }
      });
    }

    // Grafik Pendapatan per Bulan
    const pendapatanCtx = document.getElementById('pendapatanChart');
    if (pendapatanCtx) {
      new Chart(pendapatanCtx, {
        type: 'bar',
        data: {
          labels: @json($labelsBulan),
          datasets: [{
            label: 'Pendapatan (Rp)',
            data: @json($dataPendapatan),
            backgroundColor: 'rgba(16, 185, 129, 0.8)',
            borderColor: 'rgb(16, 185, 129)',
            borderWidth: 1
          }]
        },
        options: {
          ...chartOptions,
          plugins: {
            ...chartOptions.plugins,
            tooltip: {
              callbacks: {
                label: function(context) {
                  return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                }
              }
            }
          }
        }
      });
    }

    // Grafik Distribusi Rating
    const ratingCtx = document.getElementById('ratingChart');
    if (ratingCtx) {
      new Chart(ratingCtx, {
        type: 'bar',
        data: {
          labels: @json($ratingLabels),
          datasets: [{
            label: 'Jumlah Ulasan',
            data: @json($ratingData),
            backgroundColor: [
              'rgba(239, 68, 68, 0.8)',
              'rgba(249, 115, 22, 0.8)',
              'rgba(234, 179, 8, 0.8)',
              'rgba(34, 197, 94, 0.8)',
              'rgba(16, 185, 129, 0.8)'
            ],
            borderColor: [
              'rgb(239, 68, 68)',
              'rgb(249, 115, 22)',
              'rgb(234, 179, 8)',
              'rgb(34, 197, 94)',
              'rgb(16, 185, 129)'
            ],
            borderWidth: 1
          }]
        },
        options: chartOptions
      });
    }
  })();
</script>
</body>
</html>
