<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $customerId = session('user_id');
        
        if (!session('jwt_token') || session('user_type') !== 'customer') {
            return redirect('/login')->with('error', 'Anda harus login sebagai customer untuk mengakses halaman ini.');
        }
        
        // Statistik Reservasi
        $totalReservasi = Reservasi::where('ID_Customer', $customerId)->count();
        $reservasiPaid = Reservasi::where('ID_Customer', $customerId)
            ->whereRaw('LOWER(Status) = ?', ['paid'])->count();
        $reservasiPending = Reservasi::where('ID_Customer', $customerId)
            ->whereRaw('LOWER(Status) = ?', ['pending'])->count();
        $totalPembayaran = Reservasi::where('ID_Customer', $customerId)
            ->whereRaw('LOWER(Status) = ?', ['paid'])->sum('Total_Harga');
        
        // Statistik Ulasan
        $totalUlasan = Ulasan::where('ID_Customer', $customerId)->count();
        $rataRataRating = Ulasan::where('ID_Customer', $customerId)->avg('Rating') ?? 0;
        
        // Reservasi Terbaru (5 terakhir)
        $reservasiTerbaru = Reservasi::with(['paketWisata'])
            ->where('ID_Customer', $customerId)
            ->orderBy('Tanggal_Reservasi', 'desc')
            ->take(5)
            ->get();
        
        // Ulasan Terbaru (5 terakhir)
        $ulasanTerbaru = Ulasan::with(['paketWisata'])
            ->where('ID_Customer', $customerId)
            ->orderBy('Tanggal_Ulasan', 'desc')
            ->take(5)
            ->get();
        
        return view('customer-dashboard', [
            'totalReservasi' => $totalReservasi,
            'reservasiPaid' => $reservasiPaid,
            'reservasiPending' => $reservasiPending,
            'totalPembayaran' => $totalPembayaran,
            'totalUlasan' => $totalUlasan,
            'rataRataRating' => round($rataRataRating, 1),
            'reservasiTerbaru' => $reservasiTerbaru,
            'ulasanTerbaru' => $ulasanTerbaru,
        ]);
    }
}
