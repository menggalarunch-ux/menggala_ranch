<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * @OA\Tag(
 *     name="Admin - Reservasi",
 *     description="Admin endpoints for managing reservations"
 * )
 * @OA\Tag(
 *     name="Customer - Reservasi",
 *     description="Customer endpoints for viewing reservations"
 * )
 */
class ReservasiController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/admin/reservasi",
     *     tags={"Admin - Reservasi"},
     *     summary="List all reservations (Admin)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search by code, order ID, customer name or email",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="status",
     *         in="query",
     *         description="Filter by status",
     *         required=false,
     *         @OA\Schema(type="string", enum={"paid", "pending", "cancelled"})
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
     *         required=false,
     *         @OA\Schema(type="integer", default=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of reservations",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = Reservasi::with(['customer', 'paketWisata']);

        // Search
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

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->whereRaw('LOWER(Status) = ?', [strtolower($request->status)]);
        }

        $reservasis = $query->orderBy('Tanggal_Reservasi', 'desc')
            ->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'data' => $reservasis
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/customer/reservations",
     *     tags={"Customer - Reservasi"},
     *     operationId="1_createCustomerReservation",
     *     summary="1. Create new reservation",
     *     description="Create a new reservation for the authenticated customer",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"ID_Paket","Jumlah_Tiket","Tanggal_Reservasi"},
     *             @OA\Property(property="ID_Paket", type="integer", example=1, description="ID of the tour package"),
     *             @OA\Property(property="Jumlah_Tiket", type="integer", example=2, description="Number of tickets", minimum=1),
     *             @OA\Property(property="Tanggal_Reservasi", type="string", format="date", example="2025-12-25", description="Reservation date (must be today or future)")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Reservation created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=422, description="Validation error"),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Tour package not found")
     * )
     */
    public function store(Request $request)
    {
        // Get customer from customer guard
        $customer = auth('customer')->user();
        
        // Fallback: try to get from request
        if (!$customer) {
            $customer = $request->user();
        }
        
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer tidak ditemukan atau tidak terautentikasi.'
            ], 401);
        }

        $request->validate([
            'ID_Paket' => 'required|integer|exists:PaketWisata,ID_Paket',
            'Jumlah_Tiket' => 'required|integer|min:1',
            'Tanggal_Reservasi' => 'required|date|after_or_equal:today',
        ], [
            'ID_Paket.required' => 'ID Paket wajib diisi.',
            'ID_Paket.exists' => 'Paket wisata tidak ditemukan.',
            'Jumlah_Tiket.required' => 'Jumlah tiket wajib diisi.',
            'Jumlah_Tiket.min' => 'Jumlah tiket minimal 1.',
            'Tanggal_Reservasi.required' => 'Tanggal reservasi wajib diisi.',
            'Tanggal_Reservasi.date' => 'Format tanggal tidak valid.',
            'Tanggal_Reservasi.after_or_equal' => 'Tanggal reservasi harus hari ini atau masa depan.',
        ]);

        try {
            // Get paket wisata
            $paketWisata = \App\Models\PaketWisata::find($request->ID_Paket);
            
            if (!$paketWisata) {
                return response()->json([
                    'success' => false,
                    'message' => 'Paket wisata tidak ditemukan.'
                ], 404);
            }

            // Calculate total price
            $hargaSatuan = $paketWisata->Harga_Tiket;
            $totalHarga = $hargaSatuan * $request->Jumlah_Tiket;

            // Generate unique reservation code
            $kodeReservasi = 'RSV-' . date('YmdHis') . '-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
            $kodeReservasi = substr($kodeReservasi, 0, 50); // Max 50 chars for Midtrans

            // Create reservation
            $reservasi = Reservasi::create([
                'ID_Customer' => $customer->ID_Customer,
                'ID_Paket' => $paketWisata->ID_Paket,
                'ID_Admin' => null,
                'Tanggal_Reservasi' => $request->Tanggal_Reservasi,
                'Jumlah_Tiket' => $request->Jumlah_Tiket,
                'Total_Harga' => $totalHarga,
                'Status' => 'pending',
                'Kode_Reservasi' => $kodeReservasi,
                'Midtrans_Order_ID' => $kodeReservasi,
            ]);

            // Load relationships
            $reservasi->load(['paketWisata', 'customer']);

            return response()->json([
                'success' => true,
                'message' => 'Reservasi berhasil dibuat.',
                'data' => [
                    'ID_Reservasi' => $reservasi->ID_Reservasi,
                    'Kode_Reservasi' => $reservasi->Kode_Reservasi,
                    'Status' => $reservasi->Status,
                    'Tanggal_Reservasi' => $reservasi->Tanggal_Reservasi,
                    'Jumlah_Tiket' => $reservasi->Jumlah_Tiket,
                    'Total_Harga' => $reservasi->Total_Harga,
                    'paket_wisata' => [
                        'ID_Paket' => $paketWisata->ID_Paket,
                        'Nama_Paket' => $paketWisata->Nama_Paket,
                        'Harga_Tiket' => $paketWisata->Harga_Tiket,
                    ],
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat reservasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/customer/reservations",
     *     tags={"Customer - Reservasi"},
     *     operationId="2_listCustomerReservations",
     *     summary="2. Get customer's reservations",
     *     description="Get all reservations for the authenticated customer",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="List of customer reservations",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     )
     * )
     */
    public function customerReservations(Request $request)
    {
        // Get customer from customer guard
        $customer = auth('customer')->user();
        
        // Fallback: try to get from request
        if (!$customer) {
            $customer = $request->user();
        }
        
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer tidak ditemukan atau tidak terautentikasi.'
            ], 401);
        }
        
        $reservasis = Reservasi::with(['paketWisata'])
            ->where('ID_Customer', $customer->ID_Customer)
            ->orderBy('Tanggal_Reservasi', 'desc')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $reservasis
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/admin/reservasi/{id}",
     *     tags={"Admin - Reservasi"},
     *     summary="Get reservation details (Admin)",
     *     description="Get detailed information about a specific reservation",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Reservation ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Reservation details",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Reservation not found"),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     * 
     * @OA\Get(
     *     path="/api/customer/reservations/{id}",
     *     tags={"Customer - Reservasi"},
     *     operationId="3_getCustomerReservationDetail",
     *     summary="3. Get customer's reservation details",
     *     description="Get detailed information about a specific reservation for the authenticated customer",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Reservation ID",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Reservation details",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Reservation not found"),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */
    public function show($id)
    {
        try {
            $reservasi = Reservasi::with(['customer', 'paketWisata'])->findOrFail($id);
            
            $data = [
                'ID_Reservasi' => $reservasi->ID_Reservasi,
                'Kode_Reservasi' => $reservasi->Kode_Reservasi,
                'Status' => $reservasi->Status,
                'Tanggal_Reservasi' => $reservasi->Tanggal_Reservasi,
                'Jumlah_Tiket' => $reservasi->Jumlah_Tiket,
                'Total_Harga' => $reservasi->Total_Harga,
                'Midtrans_Order_ID' => $reservasi->Midtrans_Order_ID,
                'Midtrans_Transaction_Status' => $reservasi->Midtrans_Transaction_Status,
                'customer' => $reservasi->customer ? [
                    'ID_Customer' => $reservasi->customer->ID_Customer,
                    'Nama_Customer' => $reservasi->customer->Nama_Customer,
                    'Email' => $reservasi->customer->Email,
                    'No_HP' => $reservasi->customer->No_HP,
                ] : null,
                'paket_wisata' => $reservasi->paketWisata ? [
                    'ID_Paket' => $reservasi->paketWisata->ID_Paket,
                    'Nama_Paket' => $reservasi->paketWisata->Nama_Paket,
                    'Harga_Tiket' => $reservasi->paketWisata->Harga_Tiket,
                ] : null,
            ];
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Reservasi tidak ditemukan'
            ], 404);
        }
    }


    /**
     * @OA\Delete(
     *     path="/api/admin/reservasi/{id}",
     *     tags={"Admin - Reservasi"},
     *     summary="Delete reservation (Admin)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Reservation deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Reservation not found")
     * )
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            // Check if reservasi exists
            $reservasi = Reservasi::find($id);
            
            if (!$reservasi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reservasi tidak ditemukan.'
                ], 404);
            }
            
            // Delete related pembayaran first (if any)
            $pembayaranCount = Pembayaran::where('ID_Reservasi', $id)->count();
            if ($pembayaranCount > 0) {
                Pembayaran::where('ID_Reservasi', $id)->delete();
            }
            
            // Delete the reservasi
            $reservasi->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Reservasi berhasil dihapus.' . 
                    ($pembayaranCount > 0 ? " ($pembayaranCount pembayaran terkait juga dihapus.)" : '')
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            // Handle foreign key constraint errors
            if ($e->getCode() == 23000) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus reservasi: Reservasi ini masih memiliki data terkait yang tidak dapat dihapus.'
                ], 409);
            }
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus reservasi: ' . $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus reservasi: ' . $e->getMessage()
            ], 500);
        }
    }
}
