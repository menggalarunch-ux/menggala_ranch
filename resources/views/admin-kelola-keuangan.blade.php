<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Keuangan | Menggala Ranch</title>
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
          <svg id="hamburgerIcon" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 transition-all duration-300" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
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
        ['label' => 'Dashboard', 'icon' => 'home', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.dashboard'],
        ['label' => 'Kelola Reservasi', 'icon' => 'clipboard', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-reservasi'],
        ['label' => 'Kelola Customer', 'icon' => 'users', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-customer'],
        ['label' => 'Kelola Ulasan', 'icon' => 'star', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-ulasan'],
        ['label' => 'Kelola Paket Wisata', 'icon' => 'package', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-paket'],
        ['label' => 'Kelola Keuangan', 'icon' => 'wallet', 'color' => 'text-teal-500 bg-teal-50', 'route' => 'admin.kelola-keuangan', 'active' => true],
        ['label' => 'Kelola Artikel', 'icon' => 'article', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-artikel', 'active' => false],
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
        <p class="font-semibold text-slate-800">Kelola Keuangan</p>
      </div>
    </div>
    <button class="w-10 h-10 grid place-items-center rounded-xl bg-emerald-600 text-white">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>
  </header>

  <!-- Main content -->
  <main id="mainContent" class="lg:ml-72 px-4 lg:px-10 py-10 mt-20 lg:mt-0 space-y-6 h-screen overflow-y-auto transition-all duration-300" style="width: calc(100% - 288px);">
    <!-- Header Section -->
    <section class="glass rounded-3xl p-6 border border-white">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <div class="bg-emerald-600 text-white px-6 py-3 rounded-xl inline-block mb-3">
            <h1 class="text-xl font-bold">Kelola Keuangan</h1>
          </div>
          <p class="text-sm text-slate-500">Pantau pendapatan dan transaksi pembayaran</p>
        </div>
        @if(session('success'))
          <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
          </div>
        @endif
        @if(session('error'))
          <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ session('error') }}
          </div>
        @endif
        <div class="flex items-center gap-3">
          <!-- Export Excel Button -->
          <a href="{{ route('admin.keuangan.export.excel', request()->query()) }}" class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl font-medium shadow-lg shadow-green-500/30 hover:shadow-green-500/50 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
            </svg>
            Export Excel
          </a>
          <!-- Export PDF Button -->
          <a href="{{ route('admin.keuangan.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" target="_blank" class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-red-500 to-rose-600 text-white rounded-xl font-medium shadow-lg shadow-red-500/30 hover:shadow-red-500/50 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
            </svg>
            Export PDF
          </a>
        </div>
      </div>
    </section>

    <!-- Statistics Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <!-- Total Pendapatan -->
      <div class="glass rounded-2xl p-5 border border-white">
        <div class="flex items-center gap-4">
          <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-500 grid place-items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div>
            <p class="text-sm text-slate-500">Total Pendapatan</p>
            <p class="text-2xl font-bold text-slate-800">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</p>
          </div>
        </div>
      </div>

      <!-- Total Transaksi -->
      <div class="glass rounded-2xl p-5 border border-white">
        <div class="flex items-center gap-4">
          <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 grid place-items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
            </svg>
          </div>
          <div>
            <p class="text-sm text-slate-500">Total Transaksi</p>
            <p class="text-2xl font-bold text-slate-800">{{ $totalTransaksi ?? 0 }}</p>
          </div>
        </div>
      </div>

      <!-- Transaksi Sukses -->
      <div class="glass rounded-2xl p-5 border border-white">
        <div class="flex items-center gap-4">
          <div class="w-14 h-14 rounded-2xl bg-green-50 text-green-500 grid place-items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div>
            <p class="text-sm text-slate-500">Transaksi Lunas</p>
            <p class="text-2xl font-bold text-green-600">{{ $transaksiSukses ?? 0 }}</p>
          </div>
        </div>
      </div>

      <!-- Transaksi Pending/Gagal -->
      <div class="glass rounded-2xl p-5 border border-white">
        <div class="flex items-center gap-4">
          <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 grid place-items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div>
            <p class="text-sm text-slate-500">Pending / Gagal</p>
            <p class="text-2xl font-bold text-slate-800">
              <span class="text-amber-600">{{ $transaksiPending ?? 0 }}</span> / 
              <span class="text-red-600">{{ $transaksiBatal ?? 0 }}</span>
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Filter Section -->
    <section class="glass rounded-2xl p-6 border border-white">
      <h3 class="text-lg font-semibold text-slate-800 mb-4">Filter Data</h3>
      <form action="{{ route('admin.kelola-keuangan') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div>
          <label class="block text-sm font-medium text-slate-600 mb-1">Tanggal Mulai</label>
          <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-600 mb-1">Tanggal Akhir</label>
          <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-600 mb-1">Status Pembayaran</label>
          <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
            <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Lunas</option>
            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="failed" {{ $status === 'failed' ? 'selected' : '' }}>Gagal</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-600 mb-1">Metode Pembayaran</label>
          <select name="metode_pembayaran" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
            <option value="all">Semua Metode</option>
            <option value="bank_transfer" {{ $metodePembayaran === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer (VA)</option>
            <option value="bca_va" {{ $metodePembayaran === 'bca_va' ? 'selected' : '' }}>BCA Virtual Account</option>
            <option value="bni_va" {{ $metodePembayaran === 'bni_va' ? 'selected' : '' }}>BNI Virtual Account</option>
            <option value="bri_va" {{ $metodePembayaran === 'bri_va' ? 'selected' : '' }}>BRI Virtual Account</option>
            <option value="permata_va" {{ $metodePembayaran === 'permata_va' ? 'selected' : '' }}>Permata Virtual Account</option>
            <option value="mandiri_bill" {{ $metodePembayaran === 'mandiri_bill' ? 'selected' : '' }}>Mandiri Bill</option>
            <option value="echannel" {{ $metodePembayaran === 'echannel' ? 'selected' : '' }}>Mandiri E-Channel</option>
            <option value="gopay" {{ $metodePembayaran === 'gopay' ? 'selected' : '' }}>GoPay</option>
            <option value="shopeepay" {{ $metodePembayaran === 'shopeepay' ? 'selected' : '' }}>ShopeePay</option>
            <option value="qris" {{ $metodePembayaran === 'qris' ? 'selected' : '' }}>QRIS</option>
            <option value="credit_card" {{ $metodePembayaran === 'credit_card' ? 'selected' : '' }}>Kartu Kredit</option>
            <option value="cstore" {{ $metodePembayaran === 'cstore' ? 'selected' : '' }}>Convenience Store</option>
            <option value="indomaret" {{ $metodePembayaran === 'indomaret' ? 'selected' : '' }}>Indomaret</option>
            <option value="alfamart" {{ $metodePembayaran === 'alfamart' ? 'selected' : '' }}>Alfamart</option>
            <option value="akulaku" {{ $metodePembayaran === 'akulaku' ? 'selected' : '' }}>Akulaku</option>
            <option value="kredivo" {{ $metodePembayaran === 'kredivo' ? 'selected' : '' }}>Kredivo</option>
          </select>
        </div>
        <div class="flex items-end gap-2">
          <button type="submit" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-xl font-medium shadow hover:shadow-lg transition">
            Terapkan
          </button>
          <a href="{{ route('admin.kelola-keuangan') }}" class="px-4 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-medium hover:bg-slate-200 transition">
            Reset
          </a>
        </div>
      </form>
    </section>

    <!-- Charts Section - Separated -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Grafik Pendapatan -->
      <div class="glass rounded-2xl p-6 border border-white">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Grafik Pendapatan Bulanan {{ $chartData['year'] ?? date('Y') }}</h3>
        <div class="h-64">
          <canvas id="revenueChart"></canvas>
        </div>
      </div>

      <!-- Grafik Jumlah Transaksi -->
      <div class="glass rounded-2xl p-6 border border-white">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Grafik Jumlah Transaksi {{ $chartData['year'] ?? date('Y') }}</h3>
        <div class="h-64">
          <canvas id="transactionChart"></canvas>
        </div>
      </div>
    </section>

    <!-- Transaction Table -->
    <section class="glass rounded-2xl p-6 border border-white">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-slate-800">Daftar Transaksi</h3>
        <p class="text-sm text-slate-500">Total: {{ $transaksi->total() }} transaksi</p>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="bg-slate-50 text-slate-600">
              <th class="px-4 py-3 text-left rounded-l-xl">No</th>
              <th class="px-4 py-3 text-left">Kode Reservasi</th>
              <th class="px-4 py-3 text-left">Tanggal</th>
              <th class="px-4 py-3 text-left">Customer</th>
              <th class="px-4 py-3 text-left">Paket</th>
              <th class="px-4 py-3 text-left">Metode</th>
              <th class="px-4 py-3 text-right">Jumlah</th>
              <th class="px-4 py-3 text-center rounded-r-xl">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($transaksi as $index => $item)
            <tr class="hover:bg-slate-50/50 transition">
              <td class="px-4 py-3 text-slate-600">{{ $transaksi->firstItem() + $index }}</td>
              <td class="px-4 py-3">
                <span class="font-mono text-xs bg-slate-100 px-2 py-1 rounded">{{ $item->reservasi->Kode_Reservasi ?? '-' }}</span>
              </td>
              <td class="px-4 py-3 text-slate-600">{{ $item->Tanggal_Pembayaran ? $item->Tanggal_Pembayaran->format('d/m/Y H:i') : '-' }}</td>
              <td class="px-4 py-3 font-medium text-slate-800">{{ $item->reservasi->customer->Nama_Customer ?? '-' }}</td>
              <td class="px-4 py-3 text-slate-600">{{ $item->reservasi->paketWisata->Nama_Paket ?? '-' }}</td>
              <td class="px-4 py-3">
                @php
                  $metodeLabels = [
                    'bank_transfer' => 'Bank Transfer',
                    'bca_va' => 'BCA VA',
                    'bni_va' => 'BNI VA',
                    'bri_va' => 'BRI VA',
                    'permata_va' => 'Permata VA',
                    'mandiri_bill' => 'Mandiri Bill',
                    'echannel' => 'Mandiri E-Channel',
                    'gopay' => 'GoPay',
                    'shopeepay' => 'ShopeePay',
                    'qris' => 'QRIS',
                    'credit_card' => 'Kartu Kredit',
                    'cstore' => 'Convenience Store',
                    'indomaret' => 'Indomaret',
                    'alfamart' => 'Alfamart',
                    'akulaku' => 'Akulaku',
                    'kredivo' => 'Kredivo',
                  ];
                  $metodeLabel = $metodeLabels[$item->Metode_Pembayaran ?? ''] ?? ucfirst($item->Metode_Pembayaran ?? '-');
                @endphp
                <span class="text-xs bg-blue-50 text-blue-700 px-2 py-1 rounded-full">{{ $metodeLabel }}</span>
              </td>
              <td class="px-4 py-3 text-right font-semibold text-slate-800">Rp {{ number_format($item->Jumlah_Pembayaran ?? 0, 0, ',', '.') }}</td>
              <td class="px-4 py-3 text-center">
                @php
                  $statusColors = [
                    'paid' => 'bg-green-100 text-green-700',
                    'pending' => 'bg-amber-100 text-amber-700',
                    'cancelled' => 'bg-red-100 text-red-700',
                    'failed' => 'bg-red-100 text-red-700',
                    'expired' => 'bg-slate-100 text-slate-700',
                  ];
                  $statusLabels = [
                    'paid' => 'Lunas',
                    'pending' => 'Pending',
                    'cancelled' => 'Gagal',
                    'failed' => 'Gagal',
                    'expired' => 'Kadaluarsa',
                  ];
                  $statusColor = $statusColors[strtolower($item->Status_Pembayaran ?? '')] ?? 'bg-slate-100 text-slate-700';
                  $statusLabel = $statusLabels[strtolower($item->Status_Pembayaran ?? '')] ?? ucfirst($item->Status_Pembayaran ?? '-');
                @endphp
                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $statusColor }}">
                  {{ $statusLabel }}
                </span>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="8" class="px-4 py-12 text-center text-slate-500">
                <div class="flex flex-col items-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                  </svg>
                  <p class="font-medium">Tidak ada data transaksi</p>
                  <p class="text-sm">Coba ubah filter untuk melihat data lainnya</p>
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      @if($transaksi->hasPages())
      <div class="mt-6 flex justify-center">
        {{ $transaksi->withQueryString()->links() }}
      </div>
      @endif
    </section>
  </main>

  <script>
    // Sidebar Toggle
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
    })();

    // Charts
    document.addEventListener('DOMContentLoaded', function() {
      const chartData = @json($chartData ?? ['labels' => [], 'pendapatan' => [], 'jumlahTransaksi' => []]);
      
      // Revenue Chart
      const revenueCtx = document.getElementById('revenueChart').getContext('2d');
      new Chart(revenueCtx, {
        type: 'bar',
        data: {
          labels: chartData.labels,
          datasets: [{
            label: 'Pendapatan (Rp)',
            data: chartData.pendapatan,
            backgroundColor: 'rgba(16, 185, 129, 0.7)',
            borderColor: 'rgb(16, 185, 129)',
            borderWidth: 1,
            borderRadius: 6,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              backgroundColor: 'rgba(15, 23, 42, 0.9)',
              padding: 12,
              callbacks: {
                label: function(context) {
                  return 'Rp ' + context.raw.toLocaleString('id-ID');
                }
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                callback: function(value) {
                  if (value >= 1000000) {
                    return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                  } else if (value >= 1000) {
                    return 'Rp ' + (value / 1000).toFixed(0) + 'rb';
                  }
                  return 'Rp ' + value;
                }
              },
              grid: {
                color: 'rgba(148, 163, 184, 0.1)'
              }
            },
            x: {
              grid: {
                display: false
              }
            }
          }
        }
      });

      // Transaction Chart
      const transactionCtx = document.getElementById('transactionChart').getContext('2d');
      new Chart(transactionCtx, {
        type: 'line',
        data: {
          labels: chartData.labels,
          datasets: [{
            label: 'Jumlah Transaksi',
            data: chartData.jumlahTransaksi,
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointBackgroundColor: 'rgb(59, 130, 246)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              backgroundColor: 'rgba(15, 23, 42, 0.9)',
              padding: 12,
              callbacks: {
                label: function(context) {
                  return context.raw + ' transaksi';
                }
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                stepSize: 1
              },
              grid: {
                color: 'rgba(148, 163, 184, 0.1)'
              }
            },
            x: {
              grid: {
                display: false
              }
            }
          }
        }
      });
    });
  </script>
</body>
</html>
