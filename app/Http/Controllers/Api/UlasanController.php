<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/admin/ulasan",
     *     tags={"Admin - Ulasan"},
     *     summary="List all reviews (Admin)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search by customer name or email",
     *         required=false,
     *         @OA\Schema(type="string")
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
     *         description="List of reviews",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = Ulasan::with(['customer', 'paketWisata']);

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('customer', function($q) use ($search) {
                $q->where('Nama_Customer', 'LIKE', "%{$search}%")
                  ->orWhere('Email', 'LIKE', "%{$search}%");
            });
        }

        $ulasan = $query->orderBy('Tanggal_Ulasan', 'desc')
            ->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'data' => $ulasan
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/admin/ulasan/{id}",
     *     tags={"Admin - Ulasan"},
     *     summary="Get review details (Admin)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Review details",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Review not found")
     * )
     */
    public function show($id)
    {
        try {
            $ulasan = Ulasan::with(['customer', 'paketWisata'])->findOrFail($id);
            
            $data = [
                'ID_Ulasan' => $ulasan->ID_Ulasan,
                'ID_Customer' => $ulasan->ID_Customer,
                'ID_Paket' => $ulasan->ID_Paket,
                'Rating' => $ulasan->Rating,
                'Aspek_Dinilai' => $ulasan->Aspek_Dinilai,
                'Komentar' => $ulasan->Komentar,
                'Tanggal_Ulasan' => $ulasan->Tanggal_Ulasan,
                'Status' => $ulasan->Status,
                'customer' => $ulasan->customer ? [
                    'ID_Customer' => $ulasan->customer->ID_Customer,
                    'Nama_Customer' => $ulasan->customer->Nama_Customer,
                    'Email' => $ulasan->customer->Email,
                ] : null,
                'paket' => $ulasan->paketWisata ? [
                    'ID_Paket' => $ulasan->paketWisata->ID_Paket,
                    'Nama_Paket' => $ulasan->paketWisata->Nama_Paket,
                ] : null,
            ];
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ulasan tidak ditemukan'
            ], 404);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/admin/ulasan/{id}",
     *     tags={"Admin - Ulasan"},
     *     summary="Delete review (Admin)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Review deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string")
     *         )
     *     )
     * )
     */
    public function destroy($id)
    {
        try {
            $ulasan = Ulasan::findOrFail($id);
            $ulasan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Ulasan berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus ulasan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/customer/reviews",
     *     tags={"Customer - Ulasan"},
     *     summary="Get customer's reviews",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="List of customer reviews",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     )
     * )
     */
    public function customerReviews(Request $request)
    {
        $customer = $request->user();
        
        $ulasans = Ulasan::with(['paketWisata'])
            ->where('ID_Customer', $customer->ID_Customer)
            ->orderBy('Tanggal_Ulasan', 'desc')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $ulasans
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/customer/reviews",
     *     tags={"Customer - Ulasan"},
     *     summary="Create new review",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"ID_Paket","Rating"},
     *             @OA\Property(property="ID_Paket", type="integer", example=1),
     *             @OA\Property(property="Rating", type="integer", example=5, minimum=1, maximum=5),
     *             @OA\Property(property="Aspek_Dinilai", type="string", example="Pelayanan, Kebersihan, Fasilitas"),
     *             @OA\Property(property="Komentar", type="string", example="Sangat puas dengan pelayanan")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Review created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(Request $request)
    {
        $customer = $request->user();

        $request->validate([
            'ID_Paket' => 'required|integer|exists:paketwisata,ID_Paket',
            'Rating' => 'required|integer|min:1|max:5',
            'Aspek_Dinilai' => 'nullable|string|max:255',
            'Komentar' => 'nullable|string',
        ]);

        try {
            $ulasan = Ulasan::create([
                'ID_Customer' => $customer->ID_Customer,
                'ID_Paket' => $request->ID_Paket,
                'Rating' => $request->Rating,
                'Aspek_Dinilai' => $request->Aspek_Dinilai,
                'Komentar' => $request->Komentar,
                'Tanggal_Ulasan' => now(),
                'Status' => 'Aktif',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Ulasan berhasil ditambahkan.',
                'data' => $ulasan->load('paketWisata')
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan ulasan: ' . $e->getMessage()
            ], 500);
        }
    }
}
