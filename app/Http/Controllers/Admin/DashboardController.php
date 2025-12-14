<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Customer;
use App\Models\Ulasan;
use App\Models\PaketWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Reservasi
        $totalReservasi = Reservasi::count();
        $reservasiPaid = Reservasi::whereRaw('LOWER(Status) = ?', ['paid'])->count();
        $reservasiPending = Reservasi::whereRaw('LOWER(Status) = ?', ['pending'])->count();
        $reservasiCancelled = Reservasi::whereRaw('LOWER(Status) = ?', ['cancelled'])->count();
        $totalPendapatan = Reservasi::whereRaw('LOWER(Status) = ?', ['paid'])->sum('Total_Harga');
        
        // Statistik Customer
        $totalCustomer = Customer::count();
        $customerBaruBulanIni = Customer::whereMonth('Tanggal_Daftar', Carbon::now()->month)
            ->whereYear('Tanggal_Daftar', Carbon::now()->year)
            ->count();
        
        // Statistik Ulasan
        $totalUlasan = Ulasan::count();
        $rataRataRating = Ulasan::avg('Rating') ?? 0;
        $ulasanBulanIni = Ulasan::whereMonth('Tanggal_Ulasan', Carbon::now()->month)
            ->whereYear('Tanggal_Ulasan', Carbon::now()->year)
            ->count();
        
        // Statistik Paket Wisata
        $totalPaket = PaketWisata::count();
        $paketAktif = PaketWisata::where('Status', 'Aktif')->count();
        
        // Grafik Reservasi per Bulan (7 bulan terakhir)
        $reservasiPerBulan = Reservasi::select(
                DB::raw('MONTH(Tanggal_Reservasi) as bulan'),
                DB::raw('YEAR(Tanggal_Reservasi) as tahun'),
                DB::raw('COUNT(*) as jumlah')
            )
            ->whereNotNull('Tanggal_Reservasi')
            ->where('Tanggal_Reservasi', '>=', Carbon::now()->subMonths(6)->startOfMonth())
            ->groupBy('bulan', 'tahun')
            ->orderBy('tahun', 'asc')
            ->orderBy('bulan', 'asc')
            ->get();
        
        // Generate labels untuk 7 bulan terakhir
        $labelsBulan = [];
        $dataReservasi = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $labelsBulan[] = $date->format('M Y');
            $found = $reservasiPerBulan->first(function($item) use ($date) {
                return $item->bulan == $date->month && $item->tahun == $date->year;
            });
            $dataReservasi[] = $found ? $found->jumlah : 0;
        }
        
        // Grafik Status Reservasi
        $statusData = [
            'Paid' => $reservasiPaid,
            'Pending' => $reservasiPending,
            'Cancelled' => $reservasiCancelled,
        ];
        
        // Grafik Rating Ulasan
        $ratingDistribution = Ulasan::select('Rating', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('Rating')
            ->orderBy('Rating', 'asc')
            ->get();
        
        $ratingLabels = [];
        $ratingData = [];
        for ($i = 1; $i <= 5; $i++) {
            $ratingLabels[] = $i . ' Bintang';
            $rating = $ratingDistribution->firstWhere('Rating', $i);
            $ratingData[] = $rating ? $rating->jumlah : 0;
        }
        
        // Reservasi Terbaru (5 terakhir)
        $reservasiTerbaru = Reservasi::with(['customer', 'paketWisata'])
            ->orderBy('Tanggal_Reservasi', 'desc')
            ->take(5)
            ->get();
        
        // Ulasan Terbaru (5 terakhir)
        $ulasanTerbaru = Ulasan::with(['customer', 'paketWisata'])
            ->orderBy('Tanggal_Ulasan', 'desc')
            ->take(5)
            ->get();
        
        // Pendapatan per Bulan (untuk grafik line)
        $pendapatanPerBulan = Reservasi::select(
                DB::raw('MONTH(Tanggal_Reservasi) as bulan'),
                DB::raw('YEAR(Tanggal_Reservasi) as tahun'),
                DB::raw('SUM(Total_Harga) as total')
            )
            ->whereRaw('LOWER(Status) = ?', ['paid'])
            ->whereNotNull('Tanggal_Reservasi')
            ->where('Tanggal_Reservasi', '>=', Carbon::now()->subMonths(6)->startOfMonth())
            ->groupBy('bulan', 'tahun')
            ->orderBy('tahun', 'asc')
            ->orderBy('bulan', 'asc')
            ->get();
        
        // Generate data pendapatan untuk 7 bulan terakhir
        $dataPendapatan = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $found = $pendapatanPerBulan->first(function($item) use ($date) {
                return $item->bulan == $date->month && $item->tahun == $date->year;
            });
            $dataPendapatan[] = $found ? ($found->total ?? 0) : 0;
        }
        
        return view('admin-dashboard', [
            // Statistik Utama
            'totalReservasi' => $totalReservasi,
            'reservasiPaid' => $reservasiPaid,
            'reservasiPending' => $reservasiPending,
            'reservasiCancelled' => $reservasiCancelled,
            'totalPendapatan' => $totalPendapatan,
            'totalCustomer' => $totalCustomer,
            'customerBaruBulanIni' => $customerBaruBulanIni,
            'totalUlasan' => $totalUlasan,
            'rataRataRating' => round($rataRataRating, 1),
            'ulasanBulanIni' => $ulasanBulanIni,
            'totalPaket' => $totalPaket,
            'paketAktif' => $paketAktif,
            
            // Data Grafik
            'labelsBulan' => $labelsBulan,
            'dataReservasi' => $dataReservasi,
            'dataPendapatan' => $dataPendapatan,
            'statusData' => $statusData,
            'ratingLabels' => $ratingLabels,
            'ratingData' => $ratingData,
            
            // Data Terbaru
            'reservasiTerbaru' => $reservasiTerbaru,
            'ulasanTerbaru' => $ulasanTerbaru,
        ]);
    }
}

