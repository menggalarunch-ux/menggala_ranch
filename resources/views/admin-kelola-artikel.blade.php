<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Artikel | Menggala Ranch</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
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
        ['label' => 'Dashboard', 'icon' => 'home', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.dashboard', 'active' => false],
        ['label' => 'Kelola Reservasi', 'icon' => 'clipboard', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-reservasi', 'active' => false],
        ['label' => 'Kelola Customer', 'icon' => 'users', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-customer', 'active' => false],
        ['label' => 'Kelola Ulasan', 'icon' => 'star', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-ulasan', 'active' => false],
        ['label' => 'Kelola Paket Wisata', 'icon' => 'package', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-paket', 'active' => false],
        ['label' => 'Kelola Keuangan', 'icon' => 'wallet', 'color' => 'text-teal-500 bg-teal-50', 'route' => 'admin.kelola-keuangan', 'active' => false],
        ['label' => 'Kelola Artikel', 'icon' => 'article', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-artikel', 'active' => true],
        ['label' => 'Settings', 'icon' => 'cog', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.settings', 'active' => false],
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
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
          </svg>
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
        <p class="font-semibold text-slate-800">Kelola Artikel</p>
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
          <div class="bg-emerald-600 text-white px-6 py-3 rounded-xl inline-block mb-3">
            <h1 class="text-xl font-bold">Kelola Artikel</h1>
          </div>
          <p class="text-sm text-slate-500">Kelola artikel dan event yang ditampilkan di beranda</p>
        </div>
        <div class="flex items-center gap-4 ml-auto">
          <div class="text-right">
            <p class="text-xs text-slate-500">{{ $currentAdmin->Nama_Admin ?? session('user_name', 'Admin') }}</p>
            <p class="font-semibold text-slate-800">Admin</p>
          </div>
          @if($currentAdmin && $currentAdmin->Foto_Admin)
            <img src="{{ asset('storage/' . $currentAdmin->Foto_Admin) }}" 
                 alt="{{ $currentAdmin->Nama_Admin }}" 
                 class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-lg">
          @else
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 text-white font-semibold grid place-items-center">
              {{ strtoupper(substr($currentAdmin->Nama_Admin ?? session('user_name', 'A'), 0, 1)) }}
            </div>
          @endif
        </div>
      </div>
    </section>

    <!-- Breadcrumbs and Title -->
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div>
        <div class="text-sm text-slate-500 mb-2">
          Dashboard <span class="text-slate-400 mx-1">›</span> Kelola Artikel
        </div>
        <h2 class="text-3xl font-bold text-slate-800">Semua Artikel</h2>
        <p class="text-sm text-slate-500 mt-1">Kelola artikel dan event Menggala Ranch</p>
      </div>
      <a href="{{ route('admin.artikel.create') }}" class="bg-emerald-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-emerald-700 transition inline-flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Artikel Baru
      </a>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
      <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl">
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl">
        {{ session('error') }}
      </div>
    @endif

    <!-- Search and Filter -->
    <div class="glass rounded-2xl p-6 border border-white">
      <form method="GET" action="{{ route('admin.kelola-artikel') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="md:col-span-2">
          <input type="text" name="search" value="{{ $search }}" placeholder="Cari artikel..." 
                 class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400">
        </div>
        <div>
          <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400">
            <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
            <option value="Draft" {{ $statusFilter === 'Draft' ? 'selected' : '' }}>Draft</option>
            <option value="Published" {{ $statusFilter === 'Published' ? 'selected' : '' }}>Published</option>
          </select>
        </div>
        <div>
          <select name="status_event" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400">
            <option value="all" {{ $statusEventFilter === 'all' ? 'selected' : '' }}>Semua Event</option>
            <option value="Akan Datang" {{ $statusEventFilter === 'Akan Datang' ? 'selected' : '' }}>Akan Datang</option>
            <option value="Selesai" {{ $statusEventFilter === 'Selesai' ? 'selected' : '' }}>Selesai</option>
          </select>
        </div>
        <div class="md:col-span-4 flex gap-2">
          <button type="submit" class="bg-emerald-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-emerald-700 transition">
            Filter
          </button>
          <a href="{{ route('admin.kelola-artikel') }}" class="bg-slate-100 text-slate-600 px-6 py-2.5 rounded-xl font-medium hover:bg-slate-200 transition">
            Reset
          </a>
        </div>
      </form>
    </div>

    <!-- Artikel Table -->
    <section class="glass rounded-3xl border border-white overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
          <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
              <th class="px-6 py-3 text-left font-semibold">Gambar</th>
              <th class="px-6 py-3 text-left font-semibold">Judul Artikel</th>
              <th class="px-6 py-3 text-left font-semibold">Event</th>
              <th class="px-6 py-3 text-left font-semibold">Status</th>
              <th class="px-6 py-3 text-left font-semibold">Tanggal</th>
              <th class="px-6 py-3 text-left font-semibold">Dilihat</th>
              <th class="px-6 py-3 text-center font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-100">
            @forelse($artikel as $item)
            <tr class="hover:bg-slate-50 transition">
              <td class="px-6 py-4">
                @if($item->Gambar_Utama)
                <img src="{{ asset('storage/' . $item->Gambar_Utama) }}" 
                     alt="{{ $item->Judul_Artikel }}" 
                     class="w-16 h-16 object-cover rounded-lg">
                @else
                <div class="w-16 h-16 bg-slate-200 rounded-lg flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75c0 2.25 1.83 4.05 4.05 4.05h11.4c2.25 0 4.05-1.8 4.05-4.05V8.25c0-2.25-1.8-4.05-4.05-4.05H6.3c-2.22 0-4.05 1.8-4.05 4.05v7.5zM9.75 9.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm6 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                  </svg>
                </div>
                @endif
              </td>
              <td class="px-6 py-4">
                <div>
                  <p class="font-semibold text-slate-800">{{ $item->Judul_Artikel }}</p>
                  @if($item->Kategori)
                  <p class="text-xs text-slate-500 mt-1">{{ $item->Kategori }}</p>
                  @endif
                </div>
              </td>
              <td class="px-6 py-4">
                @if($item->Nama_Event)
                <div>
                  <p class="text-sm font-medium text-slate-800">{{ $item->Nama_Event }}</p>
                  <p class="text-xs text-slate-500">
                    @if($item->Tanggal_Event)
                      {{ $item->Tanggal_Event->format('d M Y') }}
                    @endif
                  </p>
                  <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-xs font-medium
                    {{ $item->Status_Event === 'Akan Datang' ? 'bg-blue-100 text-blue-700' : '' }}
                    {{ $item->Status_Event === 'Sedang Berlangsung' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $item->Status_Event === 'Selesai' ? 'bg-gray-100 text-gray-700' : '' }}
                    {{ $item->Status_Event === 'Dibatalkan' ? 'bg-red-100 text-red-700' : '' }}">
                    {{ $item->Status_Event }}
                  </span>
                </div>
                @else
                <span class="text-slate-400 text-sm">-</span>
                @endif
              </td>
              <td class="px-6 py-4">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                  {{ $item->Status === 'Published' ? 'bg-green-100 text-green-700' : '' }}
                  {{ $item->Status === 'Draft' ? 'bg-amber-100 text-amber-700' : '' }}
                  {{ $item->Status === 'Archived' ? 'bg-slate-100 text-slate-700' : '' }}">
                  {{ $item->Status }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-slate-600">
                {{ $item->Tanggal_Publish ? $item->Tanggal_Publish->format('d M Y') : $item->Tanggal_Dibuat->format('d M Y') }}
              </td>
              <td class="px-6 py-4 text-sm text-slate-600">
                {{ number_format($item->Jumlah_Dilihat) }}
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center justify-center gap-2">
                  <a href="{{ route('artikel.detail', ['slug' => $item->Slug]) }}" target="_blank" 
                     class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 text-slate-700 border border-slate-200 rounded-lg text-xs font-semibold hover:bg-slate-100 hover:border-slate-300 transition group"
                     title="Lihat artikel di halaman publik">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 group-hover:text-blue-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Lihat</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 opacity-60" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                  </a>
                  <a href="{{ route('admin.artikel.edit', $item->ID_Artikel) }}" 
                     class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold hover:bg-emerald-200 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                    </svg>
                    <span>Edit</span>
                  </a>
                  <form action="{{ route('admin.artikel.destroy', $item->ID_Artikel) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-100 text-rose-700 rounded-lg text-xs font-semibold hover:bg-rose-200 transition">
                      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                      </svg>
                      <span>Hapus</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                <p class="text-lg font-semibold">Tidak ada artikel</p>
                <p class="text-sm">Belum ada artikel yang terdaftar</p>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      @if($totalPages > 1)
      <div class="px-6 py-4 border-t border-slate-200 flex items-center justify-between">
        <div class="text-sm text-slate-600">
          Menampilkan {{ (($currentPage - 1) * $perPage) + 1 }} - {{ min($currentPage * $perPage, $total) }} dari {{ $total }} artikel
        </div>
        <div class="flex items-center gap-2">
          @if($currentPage > 1)
          <a href="{{ route('admin.kelola-artikel', ['page' => $currentPage - 1, 'search' => $search, 'status' => $statusFilter, 'status_event' => $statusEventFilter]) }}" 
             class="px-4 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">
            Sebelumnya
          </a>
          @endif
          
          @for($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++)
          <a href="{{ route('admin.kelola-artikel', ['page' => $i, 'search' => $search, 'status' => $statusFilter, 'status_event' => $statusEventFilter]) }}" 
             class="px-4 py-2 rounded-lg transition {{ $i === $currentPage ? 'bg-emerald-600 text-white' : 'border border-slate-300 text-slate-700 hover:bg-slate-50' }}">
            {{ $i }}
          </a>
          @endfor
          
          @if($currentPage < $totalPages)
          <a href="{{ route('admin.kelola-artikel', ['page' => $currentPage + 1, 'search' => $search, 'status' => $statusFilter, 'status_event' => $statusEventFilter]) }}" 
             class="px-4 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">
            Selanjutnya
          </a>
          @endif
        </div>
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
            mainContent.style.width = 'calc(100% - 288px)';
            mainContent.classList.remove('lg:ml-24');
            mainContent.classList.add('lg:ml-72');
          } else {
            mainContent.style.width = 'calc(100% - 96px)';
            mainContent.classList.remove('lg:ml-72');
            mainContent.classList.add('lg:ml-24');
          }
        }
      });
    })();
  </script>
</body>
</html>

