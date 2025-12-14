<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - Menggala Ranch</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #334155;
            line-height: 1.6;
            padding: 40px;
            background: #f8fafc;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e2e8f0;
        }
        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .logo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e2e8f0;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #0f172a;
        }
        .company-subtitle {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .report-info {
            text-align: right;
        }
        .report-title {
            font-size: 18px;
            font-weight: bold;
            color: #10b981;
        }
        .report-date {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }
        .summary-card {
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
        }
        .summary-card.blue {
            background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%);
            border-color: #93c5fd;
        }
        .summary-card.amber {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border-color: #fcd34d;
        }
        .summary-card.red {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            border-color: #fca5a5;
        }
        .summary-label {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .summary-value {
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 4px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e2e8f0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 24px;
        }
        thead th {
            background: linear-gradient(135deg, #10b981, #14b8a6);
            color: white;
            padding: 12px 10px;
            text-align: left;
            font-weight: 600;
        }
        thead th:first-child {
            border-radius: 8px 0 0 0;
        }
        thead th:last-child {
            border-radius: 0 8px 0 0;
        }
        tbody td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        tbody tr:hover {
            background: #f8fafc;
        }
        tbody tr:last-child td:first-child {
            border-radius: 0 0 0 8px;
        }
        tbody tr:last-child td:last-child {
            border-radius: 0 0 8px 0;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-paid {
            background: #dcfce7;
            color: #166534;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status-cancelled, .status-failed, .status-expired {
            background: #fee2e2;
            color: #991b1b;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #64748b;
        }
        .print-btn {
            display: block;
            margin: 20px auto;
            padding: 12px 32px;
            background: linear-gradient(135deg, #10b981, #14b8a6);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .print-btn:hover {
            opacity: 0.9;
        }
        @media print {
            body {
                padding: 0;
                background: white;
            }
            .container {
                box-shadow: none;
                padding: 20px;
            }
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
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
        
        $statusLabels = [
            'paid' => 'Lunas',
            'pending' => 'Pending',
            'cancelled' => 'Gagal',
            'failed' => 'Gagal',
            'expired' => 'Kadaluarsa',
        ];
    @endphp

    <div class="container">
        <div class="header">
            <div class="logo-section">
                <img src="{{ asset('assets/logo2.png') }}" alt="Menggala Ranch" class="logo">
                <div>
                    <div class="company-name">Menggala Ranch</div>
                    <div class="company-subtitle">Laporan Keuangan</div>
                </div>
            </div>
            <div class="report-info">
                <div class="report-title">Laporan Transaksi</div>
                <div class="report-date">
                    Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                </div>
                <div class="report-date">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-label">Total Pendapatan</div>
                <div class="summary-value" style="color: #10b981;">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</div>
            </div>
            <div class="summary-card blue">
                <div class="summary-label">Total Transaksi</div>
                <div class="summary-value">{{ $totalTransaksi ?? 0 }}</div>
            </div>
            <div class="summary-card amber">
                <div class="summary-label">Transaksi Lunas</div>
                <div class="summary-value" style="color: #059669;">{{ $transaksi->where('Status_Pembayaran', 'paid')->count() }}</div>
            </div>
            <div class="summary-card red">
                <div class="summary-label">Pending / Gagal</div>
                <div class="summary-value" style="color: #dc2626;">{{ $transaksi->where('Status_Pembayaran', 'pending')->count() }} / {{ $transaksi->whereIn('Status_Pembayaran', ['cancelled', 'failed', 'expired'])->count() }}</div>
            </div>
        </div>

        <div class="section-title">Detail Transaksi</div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Reservasi</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Paket Wisata</th>
                    <th>Metode</th>
                    <th class="text-right">Jumlah</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $index => $item)
                @php
                    $metode = $item->Metode_Pembayaran ?? '-';
                    $metodeLabel = $metodeLabels[$metode] ?? ucfirst($metode);
                    
                    $status = strtolower($item->Status_Pembayaran ?? '');
                    $statusLabel = $statusLabels[$status] ?? ucfirst($item->Status_Pembayaran ?? '-');
                    $statusClass = 'status-' . $status;
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->reservasi->Kode_Reservasi ?? '-' }}</td>
                    <td>{{ $item->Tanggal_Pembayaran ? $item->Tanggal_Pembayaran->format('d/m/Y H:i') : '-' }}</td>
                    <td>{{ $item->reservasi->customer->Nama_Customer ?? '-' }}</td>
                    <td>{{ $item->reservasi->paketWisata->Nama_Paket ?? '-' }}</td>
                    <td>{{ $metodeLabel }}</td>
                    <td class="text-right">Rp {{ number_format($item->Jumlah_Pembayaran ?? 0, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 30px;">Tidak ada data transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            <div>Menggala Ranch - Sistem Manajemen Wisata</div>
            <div>© {{ date('Y') }} All Rights Reserved</div>
        </div>
    </div>

    <button class="print-btn" onclick="window.print()">
        Cetak / Download PDF
    </button>
</body>
</html>
