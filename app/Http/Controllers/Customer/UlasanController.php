<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use App\Models\Reservasi;
use App\Models\PaketWisata;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index()
    {
        $customerId = session('user_id');
        
        if (!session('jwt_token') || session('user_type') !== 'customer') {
            return redirect('/login')->with('error', 'Anda harus login sebagai customer untuk mengakses halaman ini.');
        }
        
        $ulasans = Ulasan::with(['paketWisata'])
            ->where('ID_Customer', $customerId)
            ->orderBy('Tanggal_Ulasan', 'desc')
            ->get();
        
        // Ambil paket yang sudah dibayar (paid) dan belum diulas oleh customer ini
        $paketSudahDibayar = Reservasi::with(['paketWisata'])
            ->where('ID_Customer', $customerId)
            ->whereRaw('LOWER(Status) = ?', ['paid'])
            ->whereNotNull('ID_Paket')
            ->get()
            ->map(function($reservasi) use ($customerId) {
                // Cek apakah paket ini sudah diulas
                $sudahUlas = Ulasan::where('ID_Customer', $customerId)
                    ->where('ID_Paket', $reservasi->ID_Paket)
                    ->exists();
                
                return [
                    'ID_Paket' => $reservasi->ID_Paket,
                    'Nama_Paket' => $reservasi->paketWisata->Nama_Paket ?? 'Paket Tidak Ditemukan',
                    'sudah_ulas' => $sudahUlas
                ];
            })
            ->filter(function($paket) {
                return !$paket['sudah_ulas']; // Hanya paket yang belum diulas
            })
            ->unique('ID_Paket')
            ->values();
        
        return view('customer-ulasan', compact('ulasans', 'paketSudahDibayar'));
    }

    public function store(Request $request)
    {
        $customerId = session('user_id');
        
        if (!session('jwt_token') || session('user_type') !== 'customer') {
            return redirect('/login')->with('error', 'Anda harus login sebagai customer untuk mengakses halaman ini.');
        }

        // Validasi
        $request->validate([
            'ID_Paket' => 'required|exists:paketwisata,ID_Paket',
            'Rating' => 'required|integer|min:1|max:5',
            'Aspek_Dinilai' => 'nullable|string|max:255',
            'Komentar' => 'nullable|string|max:1000',
        ]);

        // Cek apakah customer sudah membayar paket ini
        $reservasiPaid = Reservasi::where('ID_Customer', $customerId)
            ->where('ID_Paket', $request->ID_Paket)
            ->whereRaw('LOWER(Status) = ?', ['paid'])
            ->exists();

        if (!$reservasiPaid) {
            return redirect()->route('customer.ulasan')
                ->with('error', 'Anda hanya dapat memberikan ulasan untuk paket yang sudah dibayar.');
        }

        // Cek apakah sudah pernah memberikan ulasan untuk paket ini
        $sudahUlas = Ulasan::where('ID_Customer', $customerId)
            ->where('ID_Paket', $request->ID_Paket)
            ->exists();

        if ($sudahUlas) {
            return redirect()->route('customer.ulasan')
                ->with('error', 'Anda sudah memberikan ulasan untuk paket ini.');
        }

        // Simpan ulasan
        Ulasan::create([
            'ID_Customer' => $customerId,
            'ID_Paket' => $request->ID_Paket,
            'Rating' => $request->Rating,
            'Aspek_Dinilai' => $request->Aspek_Dinilai,
            'Komentar' => $request->Komentar,
            'Tanggal_Ulasan' => now(),
            'Status' => 'Pending', // Status default, admin bisa approve/reject
        ]);

        return redirect()->route('customer.ulasan')
            ->with('success', 'Ulasan berhasil dikirim! Terima kasih atas feedback Anda.');
    }
}
