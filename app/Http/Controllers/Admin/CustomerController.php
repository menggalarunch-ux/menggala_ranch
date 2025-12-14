<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::with(['reservasis' => function($q) {
            $q->orderBy('Tanggal_Reservasi', 'desc');
        }]);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Nama_Customer', 'LIKE', "%{$search}%")
                  ->orWhere('Email', 'LIKE', "%{$search}%")
                  ->orWhere('No_HP', 'LIKE', "%{$search}%");
            });
        }

        // Pagination - get total count first
        $perPage = 10;
        $total = $query->count();
        $currentPage = $request->get('page', 1);
        $totalPages = ceil($total / $perPage);

        // Get paginated customers
        $customersData = $query->skip(($currentPage - 1) * $perPage)
                               ->take($perPage)
                               ->get();

        // Map customers with their total transaction data
        $customers = $customersData->map(function($customer) {
            $latestReservasi = $customer->reservasis->first();
            // Calculate total from all reservations
            $totalTransaksi = $customer->reservasis->sum('Total_Harga');
            return [
                'id' => $customer->ID_Customer,
                'nama' => $customer->Nama_Customer,
                'email' => $customer->Email,
                'no_hp' => $customer->No_HP ?? '-',
                'total_transaksi' => $totalTransaksi,
                'tanggal_kunjungan' => $latestReservasi ? $latestReservasi->Tanggal_Reservasi : null,
                'status' => $customer->Status,
            ];
        });

        return view('admin-kelola-customer', [
            'customers' => $customers,
            'currentPage' => (int)$currentPage,
            'totalPages' => $totalPages,
            'total' => $total,
            'perPage' => $perPage,
            'search' => $request->get('search', ''),
        ]);
    }

    public function show($id)
    {
        $customer = Customer::with(['reservasis.paketWisata'])->findOrFail($id);
        
        // Format data untuk JSON response
        $data = [
            'ID_Customer' => $customer->ID_Customer,
            'Nama_Customer' => $customer->Nama_Customer,
            'Email' => $customer->Email,
            'No_HP' => $customer->No_HP,
            'Status' => $customer->Status,
            'reservasis' => $customer->reservasis->map(function($reservasi) {
                return [
                    'ID_Reservasi' => $reservasi->ID_Reservasi,
                    'Kode_Reservasi' => $reservasi->Kode_Reservasi,
                    'Tanggal_Reservasi' => $reservasi->Tanggal_Reservasi ? $reservasi->Tanggal_Reservasi->format('d/m/Y') : null,
                    'Jumlah_Tiket' => $reservasi->Jumlah_Tiket,
                    'Total_Harga' => $reservasi->Total_Harga,
                    'Status' => $reservasi->Status,
                    'Paket' => $reservasi->paketWisata ? $reservasi->paketWisata->Nama_Paket : '-',
                ];
            }),
        ];
        
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Nama_Customer' => 'required|string|max:255',
            'Email' => 'required|email|max:255|unique:customer,Email,' . $id . ',ID_Customer',
            'No_HP' => 'nullable|string|max:20',
            'Status' => 'nullable|string|max:50',
        ]);

        try {
            $customer = Customer::findOrFail($id);
            $customer->update([
                'Nama_Customer' => $request->Nama_Customer,
                'Email' => $request->Email,
                'No_HP' => $request->No_HP,
                'Status' => $request->Status ?? $customer->Status,
            ]);

            return redirect()->route('admin.kelola-customer')->with('success', 'Data customer berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('admin.kelola-customer')->with('error', 'Gagal memperbarui customer: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $customer = Customer::findOrFail($id);
            $customer->delete();
            return redirect()->route('admin.kelola-customer')->with('success', 'Customer berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.kelola-customer')->with('error', 'Gagal menghapus customer: ' . $e->getMessage());
        }
    }

    public function exportExcel(Request $request)
    {
        $query = Customer::with(['reservasis' => function($q) {
            $q->orderBy('Tanggal_Reservasi', 'desc');
        }]);

        // Apply search filter if exists
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Nama_Customer', 'LIKE', "%{$search}%")
                  ->orWhere('Email', 'LIKE', "%{$search}%")
                  ->orWhere('No_HP', 'LIKE', "%{$search}%");
            });
        }

        // Get all customers (no pagination for export)
        $customers = $query->get();

        // Format filename
        $filename = 'data_customer_' . now()->format('Y-m-d_His') . '.csv';

        // Set headers for CSV download
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Pragma' => 'public',
        ];

        $callback = function() use ($customers) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8 Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Company Header
            fputcsv($file, ['Menggala Ranch'], ',');
            fputcsv($file, ['Laporan Data Customer'], ',');
            fputcsv($file, [], ',');
            
            // Report Info
            fputcsv($file, ['Dicetak', now()->format('d/m/Y H:i')], ',');
            fputcsv($file, ['Total Customer', $customers->count()], ',');
            fputcsv($file, [], ',');
            
            // Table Header
            fputcsv($file, [
                'No',
                'Nama Customer',
                'Email',
                'No HP',
                'Total Transaksi',
                'Total Pembayaran',
                'Tanggal Kunjungan Terakhir',
                'Status'
            ], ',');
            
            // Data rows
            $no = 1;
            foreach ($customers as $customer) {
                $totalTransaksi = $customer->reservasis->count();
                $totalPembayaran = $customer->reservasis->sum('Total_Harga');
                $latestReservasi = $customer->reservasis->first();
                $tanggalKunjungan = $latestReservasi && $latestReservasi->Tanggal_Reservasi 
                    ? $latestReservasi->Tanggal_Reservasi->format('d/m/Y') 
                    : '-';
                
                fputcsv($file, [
                    $no++,
                    $customer->Nama_Customer,
                    $customer->Email,
                    $customer->No_HP ?? '-',
                    $totalTransaksi,
                    'Rp ' . number_format($totalPembayaran, 0, ',', '.'),
                    $tanggalKunjungan,
                    $customer->Status ?? 'Aktif'
                ], ',');
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $query = Customer::with(['reservasis' => function($q) {
            $q->orderBy('Tanggal_Reservasi', 'desc');
        }]);

        // Apply search filter if exists
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Nama_Customer', 'LIKE', "%{$search}%")
                  ->orWhere('Email', 'LIKE', "%{$search}%")
                  ->orWhere('No_HP', 'LIKE', "%{$search}%");
            });
        }

        // Get all customers (no pagination for export)
        $customers = $query->get();

        // Calculate summary statistics
        $totalCustomer = $customers->count();
        $totalTransaksi = $customers->sum(function($customer) {
            return $customer->reservasis->count();
        });
        $totalPembayaran = $customers->sum(function($customer) {
            return $customer->reservasis->sum('Total_Harga');
        });
        $customerAktif = $customers->where('Status', 'Aktif')->count();

        // Generate HTML for PDF
        $html = view('exports.customer-pdf', compact('customers', 'totalCustomer', 'totalTransaksi', 'totalPembayaran', 'customerAktif'))->render();

        // Return HTML that can be printed as PDF via browser
        return response($html)->header('Content-Type', 'text/html');
    }
}

