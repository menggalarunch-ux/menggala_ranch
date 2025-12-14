<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        // Mark semua reservasi yang statusnya paid dan belum dilihat admin sebagai sudah dilihat
        // Ini akan reset notifikasi badge ketika admin membuka halaman kelola reservasi
        Reservasi::whereRaw('LOWER(Status) = ?', ['paid'])
            ->whereNull('admin_viewed_at')
            ->update(['admin_viewed_at' => now()]);

        $query = Reservasi::with(['customer', 'paketWisata']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Kode_Reservasi', 'LIKE', "%{$search}%")
                ->orWhere('Midtrans_Order_ID', 'LIKE', "%{$search}%")
                ->orWhereHas('customer', function($q) use ($search) {
                    $q->where('Nama_Customer', 'LIKE', "%{$search}%")
                    ->orWhere('Email', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('paketWisata', function($q) use ($search) {
                    $q->where('Nama_Paket', 'LIKE', "%{$search}%");
                });
            });
        }

        // Filter by status (case insensitive untuk konsistensi)
        if ($request->has('status') && $request->status) {
            $query->whereRaw('LOWER(Status) = ?', [strtolower($request->status)]);
        }

        // Pagination
        $perPage = 10;
        $total = $query->count();
        $currentPage = $request->get('page', 1);
        $totalPages = ceil($total / $perPage);

        // Get paginated reservations
        $reservasis = $query->orderBy('Tanggal_Reservasi', 'desc')
                            ->skip(($currentPage - 1) * $perPage)
                            ->take($perPage)
                            ->get();

        return view('admin-kelola-reservasi', [
            'reservasis' => $reservasis,
            'currentPage' => (int)$currentPage,
            'totalPages' => $totalPages,
            'total' => $total,
            'perPage' => $perPage,
            'search' => $request->get('search', ''),
            'statusFilter' => $request->get('status', ''),
        ]);
    }

    public function show($id)
    {
        try {
            // Load reservasi dengan relationship yang aman
            $reservasi = Reservasi::with(['customer', 'paketWisata'])->findOrFail($id);
            
            // Format tanggal dengan aman
            $tanggalReservasi = null;
            if ($reservasi->Tanggal_Reservasi) {
                try {
                    if (is_string($reservasi->Tanggal_Reservasi)) {
                        $tanggalReservasi = \Carbon\Carbon::parse($reservasi->Tanggal_Reservasi)->format('d/m/Y');
                    } else {
                        $tanggalReservasi = $reservasi->Tanggal_Reservasi->format('d/m/Y');
                    }
                } catch (\Exception $e) {
                    $tanggalReservasi = $reservasi->Tanggal_Reservasi;
                }
            }
            
            // Format data untuk JSON response dengan null safety
            $data = [
                'ID_Reservasi' => (int)($reservasi->ID_Reservasi ?? 0),
                'Kode_Reservasi' => (string)($reservasi->Kode_Reservasi ?? '-'),
                'Status' => (string)($reservasi->Status ?? 'pending'),
                'Tanggal_Reservasi' => $tanggalReservasi,
                'Jumlah_Tiket' => (int)($reservasi->Jumlah_Tiket ?? 0),
                'Total_Harga' => (int)($reservasi->Total_Harga ?? 0),
                'Midtrans_Order_ID' => $reservasi->Midtrans_Order_ID ? (string)$reservasi->Midtrans_Order_ID : null,
                'Midtrans_Transaction_Status' => $reservasi->Midtrans_Transaction_Status ? (string)$reservasi->Midtrans_Transaction_Status : null,
                'customer' => null,
                'paket_wisata' => null,
            ];
            
            // Set customer data jika ada
            if ($reservasi->customer) {
                $data['customer'] = [
                    'Nama_Customer' => (string)($reservasi->customer->Nama_Customer ?? '-'),
                    'Email' => (string)($reservasi->customer->Email ?? '-'),
                    'No_HP' => $reservasi->customer->No_HP ? (string)$reservasi->customer->No_HP : '-',
                ];
            }
            
            // Set paket wisata data jika ada
            if ($reservasi->paketWisata) {
                $data['paket_wisata'] = [
                    'Nama_Paket' => (string)($reservasi->paketWisata->Nama_Paket ?? '-'),
                    'Harga_Tiket' => (int)($reservasi->paketWisata->Harga_Tiket ?? 0),
                ];
            }
            
            return response()->json($data, 200, [], JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            \Log::warning('Reservasi not found: ' . $id);
            return response()->json([
                'error' => 'Reservasi tidak ditemukan',
                'message' => 'Reservasi dengan ID ' . $id . ' tidak ditemukan'
            ], 404);
            
        } catch (\Exception $e) {
            \Log::error('Error in ReservasiController@show: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'error' => 'Terjadi kesalahan saat memuat data',
                'message' => config('app.debug') ? $e->getMessage() : 'Silakan coba lagi nanti'
            ], 500);
        }
    }

    // Method ini dihapus karena status harus otomatis dari callback pembayaran
    // Status tidak bisa diubah manual oleh admin

    public function destroy($id)
    {
        try {
            $reservasi = Reservasi::findOrFail($id);
            $reservasi->delete();
            return redirect()->route('admin.kelola-reservasi')->with('success', 'Reservasi berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.kelola-reservasi')->with('error', 'Gagal menghapus reservasi: ' . $e->getMessage());
        }
    }
}

