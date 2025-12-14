<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Reservasi | Menggala Ranch</title>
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
        ['label' => 'Kelola Reservasi', 'icon' => 'clipboard', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-reservasi', 'active' => true],
        ['label' => 'Kelola Customer', 'icon' => 'users', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-customer', 'active' => false],
        ['label' => 'Kelola Ulasan', 'icon' => 'star', 'color' => 'text-emerald-500 bg-emerald-50', 'route' => 'admin.kelola-ulasan', 'active' => false],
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
  <main id="mainContent" class="lg:ml-72 px-4 lg:px-10 py-10 mt-20 lg:mt-0 space-y-8 h-screen overflow-y-auto transition-all duration-300" style="width: calc(100% - 288px);">
    <!-- Header Section -->
    <section class="glass rounded-3xl p-8 border border-white">
      <div class="flex flex-wrap items-center gap-6">
        <div class="flex-1">
          <div class="bg-emerald-600 text-white px-6 py-3 rounded-xl inline-block mb-3">
            <h1 class="text-xl font-bold">Kelola Reservasi</h1>
          </div>
          <p class="text-sm text-slate-500">Kelola dan monitor semua data reservasi customer</p>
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
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 text-white font-semibold grid place-items-center">
              {{ strtoupper(substr($currentAdmin->Nama_Admin ?? session('user_name', 'A'), 0, 1)) }}
            </div>
          @endif
        </div>
      </div>
    </section>

    <!-- Search and Filter -->
    <section class="glass rounded-3xl p-6 border border-white">
      <form method="GET" action="{{ route('admin.kelola-reservasi') }}" class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[200px]">
          <label class="block text-sm font-medium text-slate-700 mb-2">Cari Reservasi</label>
          <input type="text" name="search" value="{{ $search }}" placeholder="Kode Reservasi, Nama, Email, Paket..."
                 class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
        </div>
        <div class="min-w-[150px]">
          <label class="block text-sm font-medium text-slate-700 mb-2">Filter Status</label>
          <select name="status" class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
            <option value="">Semua Status</option>
            <option value="pending" {{ strtolower($statusFilter) === 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
            <option value="paid" {{ strtolower($statusFilter) === 'paid' ? 'selected' : '' }}>Lunas</option>
            <option value="cancelled" {{ strtolower($statusFilter) === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
          </select>
        </div>
        <button type="submit" class="px-6 py-2.5 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition">
          Cari
        </button>
        @if($search || $statusFilter)
        <a href="{{ route('admin.kelola-reservasi') }}" class="px-6 py-2.5 border border-slate-300 text-slate-700 rounded-xl font-semibold hover:bg-slate-50 transition">
          Reset
        </a>
        @endif
      </form>
    </section>

    <!-- Table Section -->
    <section class="glass rounded-3xl p-8 border border-white">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-slate-200">
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Kode Reservasi</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Customer</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Paket</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Tanggal Kunjungan</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Jumlah Tiket</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Total Harga</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Status</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($reservasis as $reservasi)
            <tr class="hover:bg-slate-50/70 transition">
              <td class="px-6 py-4">
                <span class="font-mono text-sm font-semibold text-slate-800">{{ $reservasi->Kode_Reservasi ?? '-' }}</span>
              </td>
              <td class="px-6 py-4">
                <div>
                  <p class="font-semibold text-slate-800">{{ $reservasi->customer->Nama_Customer ?? '-' }}</p>
                  <p class="text-xs text-slate-500">{{ $reservasi->customer->Email ?? '-' }}</p>
                </div>
              </td>
              <td class="px-6 py-4 text-slate-700">
                {{ $reservasi->paketWisata->Nama_Paket ?? '-' }}
              </td>
              <td class="px-6 py-4 text-slate-700">
                {{ $reservasi->Tanggal_Reservasi ? $reservasi->Tanggal_Reservasi->format('d/m/Y') : '-' }}
              </td>
              <td class="px-6 py-4 text-slate-700">
                {{ $reservasi->Jumlah_Tiket ?? 0 }}
              </td>
              <td class="px-6 py-4">
                <span class="font-semibold text-slate-800">Rp {{ number_format($reservasi->Total_Harga ?? 0, 0, ',', '.') }}</span>
              </td>
              <td class="px-6 py-4">
                @php
                  // Normalize status to lowercase untuk konsistensi
                  $currentStatus = strtolower($reservasi->Status ?? 'pending');
                  
                  $statusColors = [
                    'pending' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                    'paid' => 'bg-blue-50 text-blue-700 border-blue-200',
                    'cancelled' => 'bg-red-50 text-red-700 border-red-200',
                    'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                  ];
                  $statusLabels = [
                    'pending' => 'Menunggu Pembayaran',
                    'paid' => 'Lunas',
                    'cancelled' => 'Dibatalkan',
                    'completed' => 'Selesai',
                  ];
                  $color = $statusColors[$currentStatus] ?? 'bg-slate-50 text-slate-700 border-slate-200';
                  $label = $statusLabels[$currentStatus] ?? ucfirst($currentStatus);
                  
                  // Tampilkan info bahwa status otomatis dari pembayaran
                  $statusInfo = '';
                  if ($reservasi->Midtrans_Transaction_Status) {
                    $statusInfo = ' (' . strtoupper($reservasi->Midtrans_Transaction_Status) . ')';
                  }
                @endphp
                <div class="flex flex-col gap-1">
                  <span class="px-3 py-1 rounded-full text-xs font-semibold border {{ $color }}">
                    {{ $label }}
                  </span>
                  @if($statusInfo)
                  <span class="text-xs text-slate-500">{{ $statusInfo }}</span>
                  @endif
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                  <button onclick="viewDetail({{ $reservasi->ID_Reservasi }})" 
                          class="px-3 py-1.5 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-semibold hover:bg-emerald-200 transition">
                    Detail
                  </button>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="8" class="px-6 py-12 text-center text-slate-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h4.125M8.25 8.25l2.25-2.25m0 0l2.25 2.25m-2.25-2.25v11.25" />
                </svg>
                <p class="text-lg font-semibold">Tidak ada data reservasi</p>
                <p class="text-sm">Belum ada reservasi yang terdaftar</p>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      @if($totalPages > 1)
      <div class="mt-6 flex items-center justify-between">
        <div class="text-sm text-slate-600">
          Menampilkan {{ (($currentPage - 1) * $perPage) + 1 }} - {{ min($currentPage * $perPage, $total) }} dari {{ $total }} reservasi
        </div>
        <div class="flex items-center gap-2">
          @if($currentPage > 1)
          <a href="{{ route('admin.kelola-reservasi', ['page' => $currentPage - 1, 'search' => $search, 'status' => $statusFilter]) }}" 
             class="px-4 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">
            Sebelumnya
          </a>
          @endif
          
          @for($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++)
          <a href="{{ route('admin.kelola-reservasi', ['page' => $i, 'search' => $search, 'status' => $statusFilter]) }}" 
             class="px-4 py-2 rounded-lg transition {{ $i === $currentPage ? 'bg-emerald-600 text-white' : 'border border-slate-300 text-slate-700 hover:bg-slate-50' }}">
            {{ $i }}
          </a>
          @endfor
          
          @if($currentPage < $totalPages)
          <a href="{{ route('admin.kelola-reservasi', ['page' => $currentPage + 1, 'search' => $search, 'status' => $statusFilter]) }}" 
             class="px-4 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">
            Selanjutnya
          </a>
          @endif
        </div>
      </div>
      @endif
    </section>
  </main>

  <!-- Detail Modal -->
  <div id="detailModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
      <div class="p-6 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-xl font-bold text-slate-800">Detail Reservasi</h2>
        <button onclick="closeDetailModal()" class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
      <div id="detailContent" class="p-6">
        <!-- Content will be loaded here -->
      </div>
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

  function viewDetail(id) {
    // Show loading state
    document.getElementById('detailContent').innerHTML = '<div class="text-center py-8"><div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div><p class="mt-4 text-slate-600">Memuat data...</p></div>';
    document.getElementById('detailModal').classList.remove('hidden');
    document.getElementById('detailModal').classList.add('flex');
    
    fetch(`/admin/reservasi/${id}`, {
      method: 'GET',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
      .then(response => {
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
      })
      .then(data => {
        // Format status dengan label yang lebih jelas
        const statusLabels = {
          'pending': 'Menunggu Pembayaran',
          'paid': 'Lunas',
          'cancelled': 'Dibatalkan',
          'completed': 'Selesai'
        };
        const statusLabel = statusLabels[data.Status?.toLowerCase()] || data.Status || '-';
        
        const content = `
          <div class="space-y-6">
            <div class="grid md:grid-cols-2 gap-6">
              <div>
                <h3 class="text-sm font-semibold text-slate-500 mb-2">Kode Reservasi</h3>
                <p class="text-lg font-bold text-slate-800">${data.Kode_Reservasi || '-'}</p>
              </div>
              <div>
                <h3 class="text-sm font-semibold text-slate-500 mb-2">Status</h3>
                <p class="text-lg font-semibold text-slate-800">${statusLabel}</p>
                ${data.Midtrans_Transaction_Status ? `<p class="text-xs text-slate-500 mt-1">Midtrans: ${data.Midtrans_Transaction_Status}</p>` : ''}
              </div>
              <div>
                <h3 class="text-sm font-semibold text-slate-500 mb-2">Customer</h3>
                <p class="text-lg text-slate-800">${data.customer?.Nama_Customer || '-'}</p>
                <p class="text-sm text-slate-500">${data.customer?.Email || '-'}</p>
                ${data.customer?.No_HP ? `<p class="text-xs text-slate-500">${data.customer.No_HP}</p>` : ''}
              </div>
              <div>
                <h3 class="text-sm font-semibold text-slate-500 mb-2">Paket</h3>
                <p class="text-lg text-slate-800">${data.paket_wisata?.Nama_Paket || '-'}</p>
                ${data.paket_wisata?.Harga_Tiket ? `<p class="text-sm text-slate-500">Rp ${new Intl.NumberFormat('id-ID').format(data.paket_wisata.Harga_Tiket)}/tiket</p>` : ''}
              </div>
              <div>
                <h3 class="text-sm font-semibold text-slate-500 mb-2">Tanggal Kunjungan</h3>
                <p class="text-lg text-slate-800">${data.Tanggal_Reservasi || '-'}</p>
              </div>
              <div>
                <h3 class="text-sm font-semibold text-slate-500 mb-2">Jumlah Tiket</h3>
                <p class="text-lg text-slate-800">${data.Jumlah_Tiket || 0}</p>
              </div>
              <div>
                <h3 class="text-sm font-semibold text-slate-500 mb-2">Total Harga</h3>
                <p class="text-lg font-bold text-emerald-600">Rp ${new Intl.NumberFormat('id-ID').format(data.Total_Harga || 0)}</p>
              </div>
              <div>
                <h3 class="text-sm font-semibold text-slate-500 mb-2">Midtrans Order ID</h3>
                <p class="text-sm text-slate-600 font-mono">${data.Midtrans_Order_ID || '-'}</p>
              </div>
            </div>
          </div>
        `;
        document.getElementById('detailContent').innerHTML = content;
      })
      .catch(error => {
        console.error('Error fetching detail:', error);
        document.getElementById('detailContent').innerHTML = `
          <div class="text-center py-8">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto text-rose-500 mb-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <p class="text-lg font-semibold text-slate-800 mb-2">Gagal Memuat Data</p>
            <p class="text-sm text-slate-500">${error.message || 'Terjadi kesalahan saat memuat detail reservasi'}</p>
            <button onclick="viewDetail(${id})" class="mt-4 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
              Coba Lagi
            </button>
          </div>
        `;
      });
  }

  function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
    document.getElementById('detailModal').classList.remove('flex');
  }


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

