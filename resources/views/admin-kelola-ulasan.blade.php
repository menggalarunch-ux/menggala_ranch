<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Ulasan Customer | Menggala Ranch</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo2.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: 'Inter', 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
    .glass {
      background: rgba(255, 255, 255, 0.92);
      box-shadow: 0 30px 70px rgba(15, 23, 42, 0.08);
      backdrop-filter: blur(18px);
    }
    .star-filled {
      color: #fbbf24;
    }
    .star-empty {
      color: #e5e7eb;
    }
    /* Word wrap untuk deskripsi ulasan */
    #detailModalContent p {
      word-wrap: break-word;
      overflow-wrap: break-word;
      max-width: 100%;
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
        ['label' => 'Kelola Ulasan', 'icon' => 'star', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-ulasan', 'active' => true],
        ['label' => 'Kelola Paket Wisata', 'icon' => 'package', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-paket', 'active' => false],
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
  <main class="lg:ml-72 px-4 lg:px-10 py-10 mt-20 lg:mt-0 space-y-8 h-screen overflow-y-auto" style="width: calc(100% - 288px);">
    <!-- Header Section -->
    <section class="glass rounded-3xl p-8 border border-white">
      <div class="flex flex-wrap items-center gap-6">
        <div class="flex-1">
          <div class="bg-emerald-600 text-white px-6 py-3 rounded-xl inline-block mb-3">
            <h1 class="text-xl font-bold">Kelola Ulasan Customer</h1>
          </div>
          <p class="text-sm text-slate-500">Pantau dan tangani ulasan pelanggan untuk meningkatkan kualitas layanan</p>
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
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-rose-500 to-pink-500 text-white font-semibold grid place-items-center">
              {{ strtoupper(substr($currentAdmin->Nama_Admin ?? session('user_name', 'A'), 0, 1)) }}
            </div>
          @endif
        </div>
      </div>
    </section>

    <!-- Search Bar (Top) -->
    <div class="flex flex-wrap items-center justify-between gap-4">
      <form method="GET" action="{{ route('admin.kelola-ulasan') }}" class="flex-1 min-w-[300px]">
        <div class="relative">
          <input type="text" name="search" value="{{ $search }}" placeholder="Cari berdasarkan nama customer" 
                 class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0-6.15a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/>
          </svg>
        </div>
      </form>
      <button class="flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:border-emerald-400 hover:text-emerald-600 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M5 8h14l-1.5 12h-11z"/>
        </svg>
        Filter
      </button>
    </div>

    <!-- Breadcrumbs and Title -->
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div>
        <div class="text-sm text-slate-500 mb-2">
          Dashboard <span class="text-slate-400 mx-1">›</span> Kelola Ulasan
        </div>
        <h2 class="text-3xl font-bold text-slate-800">Semua Customer</h2>
        <p class="text-sm text-slate-500 mt-1">Monitor Customer/user</p>
      </div>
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

    <!-- Search and Filter (Table Specific) -->
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div class="flex flex-wrap gap-3 flex-1">
        <form method="GET" action="{{ route('admin.kelola-ulasan') }}" class="flex-1 min-w-[250px]">
          <div class="relative">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search customer" 
                   class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
              <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0-6.15a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/>
            </svg>
          </div>
        </form>
        <button class="flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:border-emerald-400 hover:text-emerald-600 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M5 8h14l-1.5 12h-11z"/>
          </svg>
          Filter
        </button>
      </div>
    </div>

    <!-- Ulasan Table -->
    <section class="glass rounded-3xl border border-white overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100">
          <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
              <th class="px-6 py-3 text-left font-semibold">No</th>
              <th class="px-6 py-3 text-left font-semibold">Nama</th>
              <th class="px-6 py-3 text-left font-semibold">Jenis Paket</th>
              <th class="px-6 py-3 text-left font-semibold">Rating</th>
              <th class="px-6 py-3 text-left font-semibold">Aspek Dinilai</th>
              <th class="px-6 py-3 text-left font-semibold">Tanggal Kunjungan</th>
              <th class="px-6 py-3 text-right font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-sm bg-white">
            @forelse($ulasan as $item)
              <tr class="hover:bg-slate-50/70">
                <td class="px-6 py-4 text-slate-600">{{ $item['no'] }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-500 to-teal-500 text-white font-semibold grid place-items-center">
                      {{ strtoupper(substr($item['nama'], 0, 1)) }}
                    </div>
                    <div>
                      <p class="font-semibold text-slate-800">{{ $item['nama'] }}</p>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 text-slate-600">{{ $item['jenis_paket'] }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-1">
                    @for($i = 1; $i <= 5; $i++)
                      @if($i <= $item['rating'])
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 star-filled" viewBox="0 0 24 24" fill="currentColor">
                          <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                      @else
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 star-empty" viewBox="0 0 24 24" fill="currentColor">
                          <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                      @endif
                    @endfor
                  </div>
                </td>
                <td class="px-6 py-4 text-slate-600">
                  @if($item['aspek_dinilai'] && $item['aspek_dinilai'] != '-')
                    {{ $item['aspek_dinilai'] }}
                  @else
                    -
                  @endif
                </td>
                <td class="px-6 py-4 text-slate-600">
                  @if($item['tanggal_kunjungan'])
                    {{ \Carbon\Carbon::parse($item['tanggal_kunjungan'])->format('d/m/Y') }}
                  @else
                    -
                  @endif
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-2 justify-end">
                    <button onclick="showDetail({{ $item['id'] }})" class="p-2 rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-100 transition" title="Detail">
                      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                      </svg>
                    </button>
                    <button onclick="editUlasan({{ $item['id'] }})" class="p-2 rounded-lg bg-emerald-50 text-emerald-500 hover:bg-emerald-100 transition" title="Edit">
                      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                  <p>Tidak ada ulasan ditemukan.</p>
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
              <a href="{{ route('admin.kelola-ulasan', ['page' => $currentPage - 1, 'search' => $search]) }}" 
                 class="px-3 py-1 rounded-full border border-slate-200 hover:border-emerald-400">Previous page</a>
            @endif
            @for($i = 1; $i <= $totalPages; $i++)
              @if($i == 1 || $i == $totalPages || ($i >= $currentPage - 1 && $i <= $currentPage + 1))
                <a href="{{ route('admin.kelola-ulasan', ['page' => $i, 'search' => $search]) }}" 
                   class="px-3 py-1 rounded-full border {{ $i == $currentPage ? 'border-emerald-400 bg-emerald-50 text-emerald-600' : 'border-slate-200 hover:border-emerald-400' }}">
                  {{ $i }}
                </a>
              @elseif($i == $currentPage - 2 || $i == $currentPage + 2)
                <span class="px-3 py-1">...</span>
              @endif
            @endfor
            @if($currentPage < $totalPages)
              <a href="{{ route('admin.kelola-ulasan', ['page' => $currentPage + 1, 'search' => $search]) }}" 
                 class="px-3 py-1 rounded-full border border-slate-200 hover:border-emerald-400">Next page</a>
            @endif
          </div>
        </footer>
      @endif
    </section>

    <!-- Time and Date Footer -->
    <div class="fixed bottom-4 right-4 text-xs text-slate-400">
      <p id="currentTime"></p>
      <p id="currentDate"></p>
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

    // Update time and date
    function updateTime() {
      const now = new Date();
      const time = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: true });
      const date = now.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' });
      document.getElementById('currentTime').textContent = time;
      document.getElementById('currentDate').textContent = date;
    }
    updateTime();
    setInterval(updateTime, 1000);

    // Auto submit search on enter
    document.querySelectorAll('input[name="search"]').forEach(input => {
      input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
          this.form.submit();
        }
      });
    });
  })();

  // Detail Modal
  function showDetail(id) {
    fetch(`/admin/ulasan/${id}`)
      .then(response => response.json())
      .then(data => {
        const stars = Array.from({length: 5}, (_, i) => 
          i < data.Rating 
            ? '<svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-yellow-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>'
            : '<svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>'
        ).join('');

        document.getElementById('detailModalContent').innerHTML = `
          <div class="space-y-6">
            <div class="grid md:grid-cols-2 gap-6">
              <div>
                <h3 class="text-sm font-semibold text-slate-500 mb-2">Customer</h3>
                <p class="text-lg font-bold text-slate-800">${data.customer?.Nama_Customer || '-'}</p>
                <p class="text-sm text-slate-600">${data.customer?.Email || '-'}</p>
              </div>
              <div>
                <h3 class="text-sm font-semibold text-slate-500 mb-2">Paket</h3>
                <p class="text-lg text-slate-800">${data.reservasi?.Paket || '-'}</p>
                <p class="text-sm text-slate-600">Kode: ${data.reservasi?.Kode_Reservasi || '-'}</p>
              </div>
              <div>
                <h3 class="text-sm font-semibold text-slate-500 mb-2">Rating</h3>
                <div class="flex items-center gap-1">${stars}</div>
                <p class="text-sm text-slate-600 mt-1">${data.Rating || 0} / 5</p>
              </div>
              <div>
                <h3 class="text-sm font-semibold text-slate-500 mb-2">Tanggal Ulasan</h3>
                <p class="text-lg text-slate-800">${data.Tanggal_Ulasan || '-'}</p>
              </div>
            </div>
            <div>
              <h3 class="text-sm font-semibold text-slate-500 mb-2">Aspek Dinilai</h3>
              <p class="text-slate-800 break-words overflow-wrap-anywhere">${data.Aspek_Dinilai || '-'}</p>
            </div>
            <div>
              <h3 class="text-sm font-semibold text-slate-500 mb-2">Komentar</h3>
              <p class="text-slate-800 whitespace-pre-wrap break-words overflow-wrap-anywhere max-w-full">${data.Komentar || '-'}</p>
            </div>
          </div>
        `;
        document.getElementById('detailModal').classList.remove('hidden');
        document.getElementById('detailModal').classList.add('flex');
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Gagal memuat detail ulasan');
      });
  }

  function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
    document.getElementById('detailModal').classList.remove('flex');
  }

  // Edit Modal
  function editUlasan(id) {
    fetch(`/admin/ulasan/${id}`)
      .then(response => response.json())
      .then(data => {
        document.getElementById('editRating').value = data.Rating || 1;
        document.getElementById('editAspek').value = data.Aspek_Dinilai || '';
        document.getElementById('editKomentar').value = data.Komentar || '';
        document.getElementById('editForm').action = `/admin/ulasan/${id}`;
        document.getElementById('editModal').classList.remove('hidden');
        document.getElementById('editModal').classList.add('flex');
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Gagal memuat data ulasan');
      });
  }

  function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.getElementById('editModal').classList.remove('flex');
  }

  // Close modal when clicking outside
  document.addEventListener('click', function(event) {
    if (event.target.id === 'detailModal' || event.target.id === 'editModal') {
      closeDetailModal();
      closeEditModal();
    }
  });
</script>

<!-- Detail Modal -->
<div id="detailModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
    <div class="p-6 border-b border-slate-200 flex items-center justify-between">
      <h2 class="text-xl font-bold text-slate-800">Detail Ulasan</h2>
      <button onclick="closeDetailModal()" class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>
    <div id="detailModalContent" class="p-6 overflow-x-hidden">
      <!-- Content will be loaded here -->
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
    <div class="p-6 border-b border-slate-200 flex items-center justify-between">
      <h2 class="text-xl font-bold text-slate-800">Edit Ulasan</h2>
      <button onclick="closeEditModal()" class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>
    <form id="editForm" method="POST" class="p-6">
      @csrf
      @method('PUT')
      <div class="space-y-4">
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">Rating <span class="text-rose-500">*</span></label>
          <select id="editRating" name="Rating" required
                  class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
            <option value="1">1 Bintang</option>
            <option value="2">2 Bintang</option>
            <option value="3">3 Bintang</option>
            <option value="4">4 Bintang</option>
            <option value="5">5 Bintang</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">Aspek Dinilai</label>
          <input type="text" id="editAspek" name="Aspek_Dinilai"
                 class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2">Komentar</label>
          <textarea id="editKomentar" name="Komentar" rows="5"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-400 focus:border-emerald-400 outline-none resize-none"></textarea>
        </div>
        <div class="flex items-center gap-3 pt-4">
          <button type="submit" class="flex-1 px-6 py-2.5 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition">
            Simpan Perubahan
          </button>
          <button type="button" onclick="closeEditModal()" class="px-6 py-2.5 border border-slate-300 text-slate-700 rounded-xl font-semibold hover:bg-slate-50 transition">
            Batal
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

@if(session('success'))
<div id="successAlert" class="fixed top-4 right-4 bg-emerald-500 text-white px-6 py-3 rounded-xl shadow-lg z-50">
  {{ session('success') }}
</div>
@endif

@if(session('error'))
<div id="errorAlert" class="fixed top-4 right-4 bg-rose-500 text-white px-6 py-3 rounded-xl shadow-lg z-50">
  {{ session('error') }}
</div>
@endif

<script>
  // Auto hide alerts
  setTimeout(() => {
    const alerts = document.querySelectorAll('#successAlert, #errorAlert');
    alerts.forEach(alert => {
      if (alert) {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
      }
    });
  }, 3000);
</script>
</body>
</html>

