<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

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
     * @OA\Get(
     *     path="/api/admin/reservasi/{id}",
     *     tags={"Admin - Reservasi"},
     *     summary="Get reservation details (Admin)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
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
     *     @OA\Response(response=404, description="Reservation not found")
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
     * @OA\Get(
     *     path="/api/customer/reservations",
     *     tags={"Customer - Reservasi"},
     *     summary="Get customer's reservations",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="List of customer reservations",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     )
     * )
     */
    public function customerReservations(Request $request)
    {
        $customer = $request->user();
        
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
        try {
            $reservasi = Reservasi::findOrFail($id);
            $reservasi->delete();

            return response()->json([
                'success' => true,
                'message' => 'Reservasi berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus reservasi: ' . $e->getMessage()
            ], 500);
        }
    }
}
