<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/admin/customer",
     *     tags={"Admin - Customer"},
     *     summary="List all customers (Admin)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search by name, email or phone",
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
     *         description="List of customers",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = Customer::with(['reservasis' => function($q) {
            $q->orderBy('Tanggal_Reservasi', 'desc');
        }]);

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Nama_Customer', 'LIKE', "%{$search}%")
                  ->orWhere('Email', 'LIKE', "%{$search}%")
                  ->orWhere('No_HP', 'LIKE', "%{$search}%");
            });
        }

        $customers = $query->orderBy('ID_Customer', 'desc')
            ->paginate($request->get('per_page', 10));

        // Add total transaction for each customer
        $customers->getCollection()->transform(function($customer) {
            $customer->total_transaksi = $customer->reservasis->sum('Total_Harga');
            return $customer;
        });

        return response()->json([
            'success' => true,
            'data' => $customers
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/admin/customer/{id}",
     *     tags={"Admin - Customer"},
     *     summary="Get customer details (Admin)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Customer details",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Customer not found")
     * )
     */
    public function show($id)
    {
        try {
            $customer = Customer::with(['reservasis.paketWisata'])->findOrFail($id);
            
            $data = [
                'ID_Customer' => $customer->ID_Customer,
                'Nama_Customer' => $customer->Nama_Customer,
                'Email' => $customer->Email,
                'No_HP' => $customer->No_HP,
                'Status' => $customer->Status,
                'Tanggal_Daftar' => $customer->Tanggal_Daftar,
                'Foto_Customer' => $customer->Foto_Customer,
                'reservasis' => $customer->reservasis->map(function($reservasi) {
                    return [
                        'ID_Reservasi' => $reservasi->ID_Reservasi,
                        'Kode_Reservasi' => $reservasi->Kode_Reservasi,
                        'Tanggal_Reservasi' => $reservasi->Tanggal_Reservasi,
                        'Jumlah_Tiket' => $reservasi->Jumlah_Tiket,
                        'Total_Harga' => $reservasi->Total_Harga,
                        'Status' => $reservasi->Status,
                        'Paket' => $reservasi->paketWisata ? $reservasi->paketWisata->Nama_Paket : '-',
                    ];
                }),
            ];
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Customer tidak ditemukan'
            ], 404);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/admin/customer/{id}",
     *     tags={"Admin - Customer"},
     *     summary="Update customer (Admin)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"Nama_Customer","Email"},
     *             @OA\Property(property="Nama_Customer", type="string", example="John Doe"),
     *             @OA\Property(property="Email", type="string", format="email", example="john@example.com"),
     *             @OA\Property(property="No_HP", type="string", example="081234567890"),
     *             @OA\Property(property="Status", type="string", example="Aktif")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Customer updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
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

            return response()->json([
                'success' => true,
                'message' => 'Data customer berhasil diperbarui.',
                'data' => $customer->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui customer: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/admin/customer/{id}",
     *     tags={"Admin - Customer"},
     *     summary="Delete customer (Admin)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Customer deleted successfully",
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
            $customer = Customer::findOrFail($id);
            $customer->delete();

            return response()->json([
                'success' => true,
                'message' => 'Customer berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus customer: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/customer/profile",
     *     tags={"Customer - Profile"},
     *     summary="Get customer profile",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Customer profile",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
    public function profile(Request $request)
    {
        $customer = $request->user();
        
        return response()->json([
            'success' => true,
            'data' => $customer
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/customer/profile",
     *     tags={"Customer - Profile"},
     *     summary="Update customer profile",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"Nama_Customer","Email"},
     *             @OA\Property(property="Nama_Customer", type="string", example="John Doe"),
     *             @OA\Property(property="Email", type="string", format="email", example="john@example.com"),
     *             @OA\Property(property="No_HP", type="string", example="081234567890"),
     *             @OA\Property(property="Foto_Customer", type="string", format="binary", description="Profile picture")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Profile updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
    public function updateProfile(Request $request)
    {
        $customer = $request->user();

        $request->validate([
            'Nama_Customer' => 'required|string|max:255',
            'Email' => 'required|email|max:255|unique:customer,Email,' . $customer->ID_Customer . ',ID_Customer',
            'No_HP' => 'nullable|string|max:20',
            'Foto_Customer' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $data = [
                'Nama_Customer' => $request->Nama_Customer,
                'Email' => $request->Email,
                'No_HP' => $request->No_HP,
            ];

            // Handle foto upload
            if ($request->hasFile('Foto_Customer')) {
                if ($customer->Foto_Customer && Storage::disk('public')->exists($customer->Foto_Customer)) {
                    Storage::disk('public')->delete($customer->Foto_Customer);
                }
                
                $path = $request->file('Foto_Customer')->store('customer/foto', 'public');
                $data['Foto_Customer'] = $path;
            }

            $customer->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Profile berhasil diperbarui.',
                'data' => $customer->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui profile: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/customer/password",
     *     tags={"Customer - Profile"},
     *     summary="Update customer password",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"current_password","new_password","new_password_confirmation"},
     *             @OA\Property(property="current_password", type="string", format="password", example="oldpassword"),
     *             @OA\Property(property="new_password", type="string", format="password", example="newpassword123"),
     *             @OA\Property(property="new_password_confirmation", type="string", format="password", example="newpassword123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Password updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string")
     *         )
     *     ),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function updatePassword(Request $request)
    {
        $customer = $request->user();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        try {
            if (!Hash::check($request->current_password, $customer->Password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password lama tidak sesuai.'
                ], 422);
            }

            $customer->update([
                'Password' => Hash::make($request->new_password),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui password: ' . $e->getMessage()
            ], 500);
        }
    }
}
