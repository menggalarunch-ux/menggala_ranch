<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\PaketWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        // Filter parameters
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $status = $request->input('status', 'all');
        $metodePembayaran = $request->input('metode_pembayaran', 'all');

        // Base query
        $query = Pembayaran::with(['reservasi.customer', 'reservasi.paketWisata'])
            ->whereHas('reservasi')
            ->whereBetween('Tanggal_Pembayaran', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        // Apply status filter (3 opsi: lunas, pending, gagal)
        if ($status !== 'all') {
            if ($status === 'paid') {
                $query->where('Status_Pembayaran', 'paid');
            } elseif ($status === 'pending') {
                $query->where('Status_Pembayaran', 'pending');
            } elseif ($status === 'failed') {
                // Gagal mencakup cancelled, failed, expired
                $query->whereIn('Status_Pembayaran', ['cancelled', 'failed', 'expired']);
            }
        }

        // Apply metode pembayaran filter
        if ($metodePembayaran !== 'all') {
            // Handle berbagai format metode pembayaran dari Midtrans
            $query->where(function($q) use ($metodePembayaran) {
                $q->where('Metode_Pembayaran', $metodePembayaran)
                  ->orWhere('Metode_Pembayaran', 'LIKE', '%' . $metodePembayaran . '%');
            });
        }

        // Get paginated transactions
        $transaksi = $query->orderBy('Tanggal_Pembayaran', 'desc')->paginate(15);

        // Summary statistics - use fresh query without status filter
        $baseQuery = Pembayaran::with(['reservasi.customer', 'reservasi.paketWisata'])
            ->whereHas('reservasi')
            ->whereBetween('Tanggal_Pembayaran', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        
        if ($metodePembayaran !== 'all') {
            $baseQuery->where(function($q) use ($metodePembayaran) {
                $q->where('Metode_Pembayaran', $metodePembayaran)
                  ->orWhere('Metode_Pembayaran', 'LIKE', '%' . $metodePembayaran . '%');
            });
        }

        $totalPendapatan = (clone $baseQuery)->where('Status_Pembayaran', 'paid')->sum('Jumlah_Pembayaran');
        $totalTransaksi = (clone $baseQuery)->count();
        $transaksiSukses = (clone $baseQuery)->where('Status_Pembayaran', 'paid')->count();
        $transaksiPending = (clone $baseQuery)->where('Status_Pembayaran', 'pending')->count();
        $transaksiBatal = (clone $baseQuery)->whereIn('Status_Pembayaran', ['cancelled', 'failed', 'expired'])->count();

        // Chart data - Monthly revenue for the year
        $chartData = $this->getChartData($request);

        return view('admin-kelola-keuangan', compact(
            'transaksi',
            'totalPendapatan',
            'totalTransaksi',
            'transaksiSukses',
            'transaksiPending',
            'transaksiBatal',
            'chartData',
            'startDate',
            'endDate',
            'status',
            'metodePembayaran'
        ));
    }

    private function getChartData(Request $request)
    {
        $year = $request->input('chart_year', Carbon::now()->year);
        
        $monthlyData = Pembayaran::select(
                DB::raw('MONTH(Tanggal_Pembayaran) as month'),
                DB::raw('SUM(CASE WHEN Status_Pembayaran = "paid" THEN Jumlah_Pembayaran ELSE 0 END) as pendapatan'),
                DB::raw('COUNT(*) as total_transaksi')
            )
            ->whereYear('Tanggal_Pembayaran', $year)
            ->groupBy(DB::raw('MONTH(Tanggal_Pembayaran)'))
            ->orderBy('month')
            ->get();

        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $pendapatan = array_fill(0, 12, 0);
        $jumlahTransaksi = array_fill(0, 12, 0);

        foreach ($monthlyData as $data) {
            $pendapatan[$data->month - 1] = (int) $data->pendapatan;
            $jumlahTransaksi[$data->month - 1] = (int) $data->total_transaksi;
        }

        return [
            'labels' => $labels,
            'pendapatan' => $pendapatan,
            'jumlahTransaksi' => $jumlahTransaksi,
            'year' => $year,
        ];
    }

    public function export(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $status = $request->input('status', 'all');
        $metodePembayaran = $request->input('metode_pembayaran', 'all');

        // Build query
        $query = Pembayaran::with(['reservasi.customer', 'reservasi.paketWisata'])
            ->whereHas('reservasi')
            ->whereBetween('Tanggal_Pembayaran', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        // Apply status filter (3 opsi: lunas, pending, gagal)
        if ($status !== 'all') {
            if ($status === 'paid') {
                $query->where('Status_Pembayaran', 'paid');
            } elseif ($status === 'pending') {
                $query->where('Status_Pembayaran', 'pending');
            } elseif ($status === 'failed') {
                $query->whereIn('Status_Pembayaran', ['cancelled', 'failed', 'expired']);
            }
        }

        // Apply metode pembayaran filter
        if ($metodePembayaran !== 'all') {
            $query->where(function($q) use ($metodePembayaran) {
                $q->where('Metode_Pembayaran', $metodePembayaran)
                  ->orWhere('Metode_Pembayaran', 'LIKE', '%' . $metodePembayaran . '%');
            });
        }

        $transaksi = $query->orderBy('Tanggal_Pembayaran', 'desc')->get();

        return $this->exportPdf($transaksi, $startDate, $endDate);
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $status = $request->input('status', 'all');
        $metodePembayaran = $request->input('metode_pembayaran', 'all');

        // Build query
        $query = Pembayaran::with(['reservasi.customer', 'reservasi.paketWisata'])
            ->whereHas('reservasi')
            ->whereBetween('Tanggal_Pembayaran', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        // Apply status filter
        if ($status !== 'all') {
            if ($status === 'paid') {
                $query->where('Status_Pembayaran', 'paid');
            } elseif ($status === 'pending') {
                $query->where('Status_Pembayaran', 'pending');
            } elseif ($status === 'failed') {
                $query->whereIn('Status_Pembayaran', ['cancelled', 'failed', 'expired']);
            }
        }

        // Apply metode pembayaran filter
        if ($metodePembayaran !== 'all') {
            $query->where(function($q) use ($metodePembayaran) {
                $q->where('Metode_Pembayaran', $metodePembayaran)
                  ->orWhere('Metode_Pembayaran', 'LIKE', '%' . $metodePembayaran . '%');
            });
        }

        $transaksi = $query->orderBy('Tanggal_Pembayaran', 'desc')->get();

        // Calculate summary statistics
        $totalPendapatan = $transaksi->where('Status_Pembayaran', 'paid')->sum('Jumlah_Pembayaran');
        $totalTransaksi = count($transaksi);
        $transaksiSukses = $transaksi->where('Status_Pembayaran', 'paid')->count();
        $transaksiPending = $transaksi->where('Status_Pembayaran', 'pending')->count();
        $transaksiBatal = $transaksi->whereIn('Status_Pembayaran', ['cancelled', 'failed', 'expired'])->count();

        // Generate Excel/CSV content
        $filename = 'laporan_keuangan_' . $startDate . '_' . $endDate . '.csv';
        
        $headers = [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Pragma' => 'public',
        ];

        $callback = function() use ($transaksi, $startDate, $endDate, $totalPendapatan, $totalTransaksi, $transaksiSukses, $transaksiPending, $transaksiBatal) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8 Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Company Header
            fputcsv($file, ['Menggala Ranch'], ',');
            fputcsv($file, ['Laporan Keuangan'], ',');
            fputcsv($file, [], ',');
            
            // Report Info
            fputcsv($file, ['Laporan Transaksi'], ',');
            fputcsv($file, ['Periode', \Carbon\Carbon::parse($startDate)->format('d/m/Y') . ' - ' . \Carbon\Carbon::parse($endDate)->format('d/m/Y')], ',');
            fputcsv($file, ['Dicetak', now()->format('d/m/Y H:i')], ',');
            fputcsv($file, [], ',');
            
            // Summary Section
            fputcsv($file, ['RINGKASAN'], ',');
            fputcsv($file, ['Total Pendapatan', 'Rp ' . number_format($totalPendapatan, 0, ',', '.')], ',');
            fputcsv($file, ['Total Transaksi', $totalTransaksi], ',');
            fputcsv($file, ['Transaksi Lunas', $transaksiSukses], ',');
            fputcsv($file, ['Pending / Gagal', $transaksiPending . ' / ' . $transaksiBatal], ',');
            fputcsv($file, [], ',');
            
            // Table Header - Sama persis dengan PDF
            fputcsv($file, ['Detail Transaksi'], ',');
            fputcsv($file, [
                'No',
                'Kode Reservasi',
                'Tanggal',
                'Customer',
                'Paket Wisata',
                'Metode',
                'Jumlah',
                'Status'
            ], ',');
            
            // Data rows - Format sama dengan PDF
            $no = 1;
            foreach ($transaksi as $item) {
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
                $metode = $item->Metode_Pembayaran ?? '-';
                $metodeLabel = $metodeLabels[$metode] ?? ucfirst($metode);
                
                $statusLabels = [
                    'paid' => 'Lunas',
                    'pending' => 'Pending',
                    'cancelled' => 'Gagal',
                    'failed' => 'Gagal',
                    'expired' => 'Kadaluarsa',
                ];
                $status = strtolower($item->Status_Pembayaran ?? '');
                $statusLabel = $statusLabels[$status] ?? ucfirst($item->Status_Pembayaran ?? '-');
                
                fputcsv($file, [
                    $no++,
                    $item->reservasi->Kode_Reservasi ?? '-',
                    $item->Tanggal_Pembayaran ? $item->Tanggal_Pembayaran->format('d/m/Y H:i') : '-',
                    $item->reservasi->customer->Nama_Customer ?? '-',
                    $item->reservasi->paketWisata->Nama_Paket ?? '-',
                    $metodeLabel,
                    'Rp ' . number_format($item->Jumlah_Pembayaran ?? 0, 0, ',', '.'),
                    $statusLabel
                ], ',');
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportPdf($transaksi, $startDate, $endDate)
    {
        // Generate HTML for PDF
        $totalPendapatan = $transaksi->where('Status_Pembayaran', 'paid')->sum('Jumlah_Pembayaran');
        $totalTransaksi = count($transaksi);

        $html = view('exports.keuangan-pdf', compact('transaksi', 'startDate', 'endDate', 'totalPendapatan', 'totalTransaksi'))->render();

        // For now, return HTML that can be printed as PDF via browser
        return response($html)->header('Content-Type', 'text/html');
    }
}

