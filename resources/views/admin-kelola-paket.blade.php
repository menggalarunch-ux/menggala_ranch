<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Paket Wisata | Menggala Ranch</title>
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
        ['label' => 'Dashboard', 'icon' => 'home', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.dashboard', 'active' => false],
        ['label' => 'Kelola Reservasi', 'icon' => 'clipboard', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-reservasi', 'active' => false],
        ['label' => 'Kelola Customer', 'icon' => 'users', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-customer', 'active' => false],
        ['label' => 'Kelola Ulasan', 'icon' => 'star', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-ulasan', 'active' => false],
        ['label' => 'Kelola Paket Wisata', 'icon' => 'package', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-paket', 'active' => true],
        ['label' => 'Kelola Keuangan', 'icon' => 'wallet', 'color' => 'text-teal-500 bg-teal-50', 'route' => 'admin.kelola-keuangan', 'active' => false],
        ['label' => 'Kelola Artikel', 'icon' => 'article', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-artikel', 'active' => false],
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
          <div class="bg-emerald-600 text-white px-6 py-3 rounded-xl inline-block mb-3">
            <h1 class="text-xl font-bold">Kelola Paket Wisata</h1>
          </div>
          <p class="text-sm text-slate-500">Kelola paket wisata yang ditampilkan di beranda dan detail paket</p>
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
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-indigo-500 text-white font-semibold grid place-items-center">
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
          Dashboard <span class="text-slate-400 mx-1">›</span> Kelola Paket Wisata
        </div>
        <h2 class="text-3xl font-bold text-slate-800">Semua Paket Wisata</h2>
        <p class="text-sm text-slate-500 mt-1">Kelola konten paket wisata yang ditampilkan di website</p>
      </div>
      <a href="{{ route('admin.paket.create') }}" class="bg-emerald-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-emerald-700 transition inline-flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Paket Baru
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
    <div class="flex flex-wrap items-center justify-between gap-4">
      <form method="GET" action="{{ route('admin.kelola-paket') }}" class="flex-1 min-w-[250px]">
        <div class="relative">
          <input type="text" name="search" value="{{ $search }}" placeholder="Search paket wisata" 
                 class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0-6.15a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/>
          </svg>
        </div>
      </form>
    </div>

    <!-- Paket Wisata Table -->
    <section class="glass rounded-3xl border border-white overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
          <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
              <th class="px-6 py-3 text-left font-semibold">Gambar</th>
              <th class="px-6 py-3 text-left font-semibold">Nama Paket</th>
              <th class="px-6 py-3 text-left font-semibold">Lokasi</th>
              <th class="px-6 py-3 text-left font-semibold">Harga</th>
              <th class="px-6 py-3 text-left font-semibold">Rating</th>
              <th class="px-6 py-3 text-left font-semibold">Status</th>
              <th class="px-6 py-3 text-right font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-sm bg-white">
            @forelse($paketWisata as $paket)
              <tr class="hover:bg-slate-50/70">
                <td class="px-6 py-4">
                  @if($paket->Gambar_Card)
                    <img src="{{ Storage::url($paket->Gambar_Card) }}" alt="{{ $paket->Nama_Paket }}" class="w-16 h-16 object-cover rounded-lg">
                  @else
                    <div class="w-16 h-16 bg-slate-200 rounded-lg flex items-center justify-center text-slate-400 text-xs">No Image</div>
                  @endif
                </td>
                <td class="px-6 py-4">
                  <p class="font-semibold text-slate-800">{{ $paket->Nama_Paket }}</p>
                </td>
                <td class="px-6 py-4 text-slate-600">{{ $paket->Lokasi ?? '-' }}</td>
                <td class="px-6 py-4 font-semibold text-slate-800">
                  Rp {{ number_format($paket->Harga_Tiket, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4">
                  @if($paket->Rating)
                    <div class="flex items-center gap-1">
                      <span class="text-yellow-500">★</span>
                      <span class="text-slate-700">{{ $paket->Rating }}</span>
                    </div>
                  @else
                    <span class="text-slate-400">-</span>
                  @endif
                </td>
                <td class="px-6 py-4">
                  <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $paket->Status === 'Aktif' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-600' }}">
                    {{ $paket->Status }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-2 justify-end">
                    <a href="{{ route('admin.paket.edit', $paket->ID_Paket) }}" class="p-2 rounded-lg bg-emerald-50 text-emerald-500 hover:bg-emerald-100 transition" title="Edit">
                      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                    </a>
                    <form action="{{ route('admin.paket.destroy', $paket->ID_Paket) }}" method="POST" class="inline" 
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket ini?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="p-2 rounded-lg bg-rose-50 text-rose-500 hover:bg-rose-100 transition" title="Hapus">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                  <p>Tidak ada paket wisata ditemukan.</p>
                  <a href="{{ route('admin.paket.create') }}" class="text-emerald-600 hover:underline mt-2 inline-block">Tambah paket baru</a>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <!-- Pagination -->
      @if($totalPages > 1)
        <footer class="px-6 py-4 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500 border-t border-slate-100">
          <p>Menampilkan {{ (($currentPage - 1) * $perPage) + 1 }}-{{ min($currentPage * $perPage, $total) }} dari {{ $total }} data</p>
          <div class="flex items-center gap-2">
            @if($currentPage > 1)
              <a href="{{ route('admin.kelola-paket', ['page' => $currentPage - 1, 'search' => $search]) }}" 
                 class="px-3 py-1 rounded-full border border-slate-200 hover:border-emerald-400">Previous page</a>
            @endif
            @for($i = 1; $i <= $totalPages; $i++)
              @if($i == 1 || $i == $totalPages || ($i >= $currentPage - 1 && $i <= $currentPage + 1))
                <a href="{{ route('admin.kelola-paket', ['page' => $i, 'search' => $search]) }}" 
                   class="px-3 py-1 rounded-full border {{ $i == $currentPage ? 'border-emerald-400 bg-emerald-50 text-emerald-600' : 'border-slate-200 hover:border-emerald-400' }}">
                  {{ $i }}
                </a>
              @elseif($i == $currentPage - 2 || $i == $currentPage + 2)
                <span class="px-3 py-1">...</span>
              @endif
            @endfor
            @if($currentPage < $totalPages)
              <a href="{{ route('admin.kelola-paket', ['page' => $currentPage + 1, 'search' => $search]) }}" 
                 class="px-3 py-1 rounded-full border border-slate-200 hover:border-emerald-400">Next page</a>
            @endif
          </div>
        </footer>
      @endif
    </section>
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

    // Auto submit search on enter
    document.querySelector('input[name="search"]')?.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        this.form.submit();
      }
    });
  })();
</script>
</body>
</html>

