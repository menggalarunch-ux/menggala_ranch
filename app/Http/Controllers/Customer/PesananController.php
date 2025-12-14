<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $customerId = session('user_id');
        
        if (!session('jwt_token') || session('user_type') !== 'customer') {
            return redirect('/login')->with('error', 'Anda harus login sebagai customer untuk mengakses halaman ini.');
        }
        
        $reservasis = Reservasi::with(['paketWisata'])
            ->where('ID_Customer', $customerId)
            ->orderBy('Tanggal_Reservasi', 'desc')
            ->get();
        
        return view('customer-pesanan', compact('reservasis'));
    }
}
