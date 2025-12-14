<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use App\Models\Customer;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index(Request $request)
    {
        // Mark semua ulasan yang belum dilihat admin sebagai sudah dilihat
        // Ini akan reset notifikasi badge ketika admin membuka halaman kelola ulasan
        Ulasan::whereNull('admin_viewed_at')
            ->update(['admin_viewed_at' => now()]);

        $query = Ulasan::with(['customer', 'paketWisata']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('customer', function($q) use ($search) {
                $q->where('Nama_Customer', 'LIKE', "%{$search}%")
                  ->orWhere('Email', 'LIKE', "%{$search}%");
            });
        }

        // Pagination - get total count first
        $perPage = 10;
        $total = $query->count();
        $currentPage = $request->get('page', 1);
        $totalPages = ceil($total / $perPage);

        // Get paginated ulasan
        $ulasanData = $query->orderBy('Tanggal_Ulasan', 'desc')
                           ->skip(($currentPage - 1) * $perPage)
                           ->take($perPage)
                           ->get();

        // Map ulasan with related data
        $ulasan = $ulasanData->map(function($item, $index) use ($currentPage, $perPage) {
            $paketName = $item->paketWisata 
                ? $item->paketWisata->Nama_Paket 
                : '-';
            
            return [
                'no' => (($currentPage - 1) * $perPage) + $index + 1,
                'id' => $item->ID_Ulasan,
                'nama' => $item->customer ? $item->customer->Nama_Customer : '-',
                'customer_id' => $item->ID_Customer,
                'jenis_paket' => $paketName,
                'rating' => $item->Rating,
                'aspek_dinilai' => $item->Aspek_Dinilai ?? '-',
                'tanggal_kunjungan' => $item->Tanggal_Ulasan,
                'tanggal_ulasan' => $item->Tanggal_Ulasan,
                'komentar' => $item->Komentar,
            ];
        });

        return view('admin-kelola-ulasan', [
            'ulasan' => $ulasan,
            'currentPage' => (int)$currentPage,
            'totalPages' => $totalPages,
            'total' => $total,
            'perPage' => $perPage,
            'search' => $request->get('search', ''),
        ]);
    }

    public function show($id)
    {
        $ulasan = Ulasan::with(['customer', 'paketWisata'])->findOrFail($id);
        
        // Format data untuk JSON response
        $data = [
            'ID_Ulasan' => $ulasan->ID_Ulasan,
            'ID_Customer' => $ulasan->ID_Customer,
            'ID_Paket' => $ulasan->ID_Paket,
            'Rating' => $ulasan->Rating,
            'Aspek_Dinilai' => $ulasan->Aspek_Dinilai,
            'Komentar' => $ulasan->Komentar,
            'Tanggal_Ulasan' => $ulasan->Tanggal_Ulasan ? $ulasan->Tanggal_Ulasan->format('d/m/Y') : null,
            'customer' => $ulasan->customer ? [
                'Nama_Customer' => $ulasan->customer->Nama_Customer,
                'Email' => $ulasan->customer->Email,
            ] : null,
            'paket' => $ulasan->paketWisata ? [
                'Nama_Paket' => $ulasan->paketWisata->Nama_Paket,
            ] : null,
        ];
        
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Rating' => 'required|integer|min:1|max:5',
            'Aspek_Dinilai' => 'nullable|string|max:255',
            'Komentar' => 'nullable|string',
        ]);

        try {
            $ulasan = Ulasan::findOrFail($id);
            $ulasan->update([
                'Rating' => $request->Rating,
                'Aspek_Dinilai' => $request->Aspek_Dinilai,
                'Komentar' => $request->Komentar,
            ]);

            return redirect()->route('admin.kelola-ulasan')->with('success', 'Ulasan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('admin.kelola-ulasan')->with('error', 'Gagal memperbarui ulasan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $ulasan = Ulasan::findOrFail($id);
            $ulasan->delete();
            return redirect()->route('admin.kelola-ulasan')->with('success', 'Ulasan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.kelola-ulasan')->with('error', 'Gagal menghapus ulasan: ' . $e->getMessage());
        }
    }
}

