<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $reservasi->Kode_Reservasi }} | Menggala Ranch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                margin: 0;
                padding: 20px;
            }
            .invoice-container {
                box-shadow: none !important;
                border: none !important;
            }
        }
        @page {
            margin: 1cm;
        }
        @media (max-width: 640px) {
            .mobile-table {
                display: block;
            }
            .mobile-table thead {
                display: none;
            }
            .mobile-table tbody {
                display: block;
            }
            .mobile-table tr {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid #e5e7eb;
                border-radius: 0.5rem;
                padding: 1rem;
                background: #f9fafb;
            }
            .mobile-table td {
                display: block;
                text-align: left !important;
                padding: 0.5rem 0 !important;
                border: none !important;
                width: 100% !important;
            }
            .mobile-table td[colspan] {
                display: block;
            }
            .mobile-table td:before {
                content: attr(data-label);
                font-weight: 600;
                display: block;
                margin-bottom: 0.25rem;
                color: #6b7280;
                font-size: 0.75rem;
                text-transform: uppercase;
            }
            .mobile-table td[colspan]:before {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-gray-50 py-4 sm:py-6 md:py-8 px-3 sm:px-4">
    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-lg overflow-hidden invoice-container">
        <!-- Header -->
        <div class="bg-gradient-to-r from-emerald-600 to-green-600 text-white p-4 sm:p-6 md:p-8">
            <div class="flex flex-col sm:flex-row justify-between items-start gap-4 sm:gap-0">
                <div>
                    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold mb-1 sm:mb-2">Menggala Ranch</h1>
                    <p class="text-emerald-100 text-xs sm:text-sm">Paket Wisata & Petualangan</p>
                </div>
                <div class="text-left sm:text-right">
                    <h2 class="text-xl sm:text-2xl font-bold mb-1 sm:mb-2">INVOICE</h2>
                    <p class="text-emerald-100 text-xs sm:text-sm">#{{ $reservasi->Kode_Reservasi }}</p>
                </div>
            </div>
        </div>

        <!-- Invoice Info -->
        <div class="p-4 sm:p-6 md:p-8 border-b border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                <!-- Bill To -->
                <div>
                    <h3 class="text-xs sm:text-sm font-semibold text-gray-500 uppercase mb-2 sm:mb-3">Tagihan Kepada</h3>
                    <div class="text-gray-800">
                        <p class="font-semibold text-base sm:text-lg mb-1 break-words">{{ $reservasi->customer->Nama_Customer ?? 'N/A' }}</p>
                        <p class="text-xs sm:text-sm mb-1 break-words">{{ $reservasi->customer->Email ?? 'N/A' }}</p>
                        <p class="text-xs sm:text-sm break-words">{{ $reservasi->customer->No_HP ?? 'N/A' }}</p>
                    </div>
                </div>
                <!-- Invoice Details -->
                <div class="text-left md:text-right">
                    <h3 class="text-xs sm:text-sm font-semibold text-gray-500 uppercase mb-2 sm:mb-3">Detail Invoice</h3>
                    <div class="text-gray-800 space-y-1.5 sm:space-y-2">
                        <p class="text-xs sm:text-sm"><span class="font-semibold">Tanggal Invoice:</span><br class="sm:hidden">{{ now()->format('d F Y') }}</p>
                        <p class="text-xs sm:text-sm"><span class="font-semibold">Tanggal Reservasi:</span><br class="sm:hidden">{{ \Carbon\Carbon::parse($reservasi->Tanggal_Reservasi)->format('d F Y') }}</p>
                        @if($reservasi->pembayaran)
                        <p class="text-xs sm:text-sm"><span class="font-semibold">Tanggal Pembayaran:</span><br class="sm:hidden">{{ \Carbon\Carbon::parse($reservasi->pembayaran->Tanggal_Pembayaran)->format('d F Y, H:i') }}</p>
                        @endif
                        <p class="text-xs sm:text-sm"><span class="font-semibold">Status:</span> 
                            <span class="inline-block px-2 sm:px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 mt-1 sm:mt-0">
                                {{ strtoupper($reservasi->Status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Package Details -->
        <div class="p-4 sm:p-6 md:p-8 border-b border-gray-200">
            <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-3 sm:mb-4">Detail Paket Wisata</h3>
            <div class="bg-gray-50 rounded-lg p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row items-start gap-3 sm:gap-4">
                    @if($reservasi->paketWisata && $reservasi->paketWisata->Gambar_Card)
                    <img src="{{ asset('storage/' . $reservasi->paketWisata->Gambar_Card) }}" 
                         alt="{{ $reservasi->paketWisata->Nama_Paket }}" 
                         class="w-full sm:w-20 md:w-24 h-32 sm:h-20 md:h-24 object-cover rounded-lg mx-auto sm:mx-0">
                    @endif
                    <div class="flex-1 w-full">
                        <h4 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 break-words">
                            {{ $reservasi->paketWisata->Nama_Paket ?? 'Paket Wisata' }}
                        </h4>
                        @if($reservasi->paketWisata && $reservasi->paketWisata->Lokasi)
                        <p class="text-gray-600 mb-2 text-sm sm:text-base break-words">
                            <svg class="inline-block w-4 h-4 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ $reservasi->paketWisata->Lokasi }}
                        </p>
                        @endif
                        @if($reservasi->paketWisata && $reservasi->paketWisata->Deskripsi_Singkat)
                        <p class="text-gray-600 text-xs sm:text-sm break-words">{{ $reservasi->paketWisata->Deskripsi_Singkat }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="p-4 sm:p-6 md:p-8 border-b border-gray-200">
            <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-3 sm:mb-4">Detail Pembayaran</h3>
            <div class="overflow-x-auto -mx-4 sm:mx-0">
                <table class="w-full mobile-table">
                    <thead class="hidden sm:table-header-group">
                        <tr class="bg-gray-50">
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Deskripsi</th>
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Jumlah</th>
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Harga Satuan</th>
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr>
                            <td class="px-3 sm:px-4 py-3 sm:py-4 text-sm text-gray-900" data-label="Deskripsi">
                                <div>
                                    <p class="font-semibold break-words">{{ $reservasi->paketWisata->Nama_Paket ?? 'Paket Wisata' }}</p>
                                    <p class="text-gray-500 text-xs mt-1">Paket Wisata</p>
                                </div>
                            </td>
                            <td class="px-3 sm:px-4 py-3 sm:py-4 text-sm text-gray-900 text-center sm:text-center" data-label="Jumlah">{{ $reservasi->Jumlah_Tiket }} Tiket</td>
                            <td class="px-3 sm:px-4 py-3 sm:py-4 text-sm text-gray-900 text-left sm:text-right" data-label="Harga Satuan">Rp {{ number_format($reservasi->paketWisata->Harga_Tiket ?? 0, 0, ',', '.') }}</td>
                            <td class="px-3 sm:px-4 py-3 sm:py-4 text-sm font-semibold text-gray-900 text-left sm:text-right" data-label="Total">Rp {{ number_format(($reservasi->paketWisata->Harga_Tiket ?? 0) * $reservasi->Jumlah_Tiket, 0, ',', '.') }}</td>
                        </tr>
                        @if($reservasi->Total_Harga > (($reservasi->paketWisata->Harga_Tiket ?? 0) * $reservasi->Jumlah_Tiket))
                        <tr>
                            <td class="px-3 sm:px-4 py-3 sm:py-4 text-sm text-gray-900" data-label="Deskripsi" colspan="3">
                                <div>
                                    <p class="font-semibold">Biaya Layanan</p>
                                    <p class="text-gray-500 text-xs mt-1">Service Fee</p>
                                </div>
                            </td>
                            <td class="px-3 sm:px-4 py-3 sm:py-4 text-sm font-semibold text-gray-900 text-left sm:text-right" data-label="Total">Rp {{ number_format($reservasi->Total_Harga - (($reservasi->paketWisata->Harga_Tiket ?? 0) * $reservasi->Jumlah_Tiket), 0, ',', '.') }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Total -->
        <div class="p-4 sm:p-6 md:p-8 bg-gray-50">
            <div class="flex justify-end">
                <div class="w-full sm:w-full md:w-1/2 lg:w-1/3">
                    <div class="space-y-2">
                        <div class="flex justify-between text-xs sm:text-sm text-gray-600">
                            <span>Subtotal:</span>
                            <span class="break-words text-right">Rp {{ number_format(($reservasi->paketWisata->Harga_Tiket ?? 0) * $reservasi->Jumlah_Tiket, 0, ',', '.') }}</span>
                        </div>
                        @if($reservasi->Total_Harga > (($reservasi->paketWisata->Harga_Tiket ?? 0) * $reservasi->Jumlah_Tiket))
                        <div class="flex justify-between text-xs sm:text-sm text-gray-600">
                            <span>Biaya Layanan:</span>
                            <span class="break-words text-right">Rp {{ number_format($reservasi->Total_Harga - (($reservasi->paketWisata->Harga_Tiket ?? 0) * $reservasi->Jumlah_Tiket), 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="border-t border-gray-300 pt-2 mt-2">
                            <div class="flex justify-between items-center">
                                <span class="text-base sm:text-lg font-bold text-gray-900">Total Pembayaran:</span>
                                <span class="text-base sm:text-lg font-bold text-emerald-600 break-words text-right">Rp {{ number_format($reservasi->Total_Harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        @if($reservasi->pembayaran)
        <div class="p-4 sm:p-6 md:p-8 border-t border-gray-200 bg-emerald-50">
            <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-3 sm:mb-4">Informasi Pembayaran</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                <div>
                    <p class="text-xs sm:text-sm text-gray-600 mb-1">Metode Pembayaran</p>
                    <p class="font-semibold text-sm sm:text-base text-gray-900 break-words">{{ $reservasi->pembayaran->Metode_Pembayaran ?? 'Midtrans' }}</p>
                </div>
                @if($reservasi->Midtrans_Order_ID)
                <div>
                    <p class="text-xs sm:text-sm text-gray-600 mb-1">Order ID</p>
                    <p class="font-semibold text-sm sm:text-base text-gray-900 break-words">{{ $reservasi->Midtrans_Order_ID }}</p>
                </div>
                @endif
                @if($reservasi->Midtrans_Transaction_Status)
                <div>
                    <p class="text-xs sm:text-sm text-gray-600 mb-1">Status Transaksi</p>
                    <p class="font-semibold text-sm sm:text-base text-gray-900 break-words">{{ strtoupper($reservasi->Midtrans_Transaction_Status) }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Footer -->
        <div class="p-4 sm:p-6 md:p-8 bg-gray-800 text-gray-300 text-center text-xs sm:text-sm">
            <p class="mb-2">Terima kasih telah memilih Menggala Ranch!</p>
            <p class="text-xs">Invoice ini adalah bukti pembayaran yang sah. Simpan invoice ini untuk keperluan Anda.</p>
            <p class="text-xs mt-2">Jika ada pertanyaan, silakan hubungi customer service kami.</p>
        </div>

        <!-- Action Buttons (No Print) -->
        <div class="p-4 sm:p-6 bg-gray-100 no-print flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center">
            <button onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg shadow-md transition-transform hover:scale-105 flex items-center justify-center gap-2 text-sm sm:text-base w-full sm:w-auto">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                <span class="whitespace-nowrap">Cetak / Download PDF</span>
            </button>
            <a href="{{ route('pembayaran.berhasil', ['id' => $reservasi->ID_Reservasi]) }}" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg shadow-md transition-transform hover:scale-105 flex items-center justify-center gap-2 text-sm sm:text-base w-full sm:w-auto">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
        </div>
    </div>
</body>
</html>

