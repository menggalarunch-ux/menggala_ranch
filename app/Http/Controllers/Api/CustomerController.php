<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * @OA\Tag(
 *     name="Admin - Customer",
 *     description="Admin endpoints for managing customers"
 * )
 * @OA\Tag(
 *     name="Customer - Profile",
 *     description="Customer endpoints for profile management"
 * )
 */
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
        // Get customer from customer guard (set by JwtCustomer middleware)
        $customer = auth('customer')->user();
        
        // Fallback: try to get from request
        if (!$customer) {
            $customer = $request->user();
        }
        
        // If still no customer, return error
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer tidak ditemukan atau tidak terautentikasi.'
            ], 401);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'ID_Customer' => $customer->ID_Customer,
                'Nama_Customer' => $customer->Nama_Customer,
                'Email' => $customer->Email,
                'No_HP' => $customer->No_HP,
                'Foto_Customer' => $customer->Foto_Customer ? asset('storage/' . $customer->Foto_Customer) : null,
                'Tanggal_Daftar' => $customer->Tanggal_Daftar,
                'Status' => $customer->Status,
            ]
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
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"Nama_Customer","Email"},
     *                 @OA\Property(property="Nama_Customer", type="string", example="John Doe"),
     *                 @OA\Property(property="Email", type="string", format="email", example="john@example.com"),
     *                 @OA\Property(property="No_HP", type="string", nullable=true, example="081234567890"),
     *                 @OA\Property(property="Foto_Customer", type="string", format="binary", nullable=true, description="Profile picture file")
     *             )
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
     *     ),
     *     @OA\Response(response=422, description="Validation error"),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */
    public function updateProfile(Request $request)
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
            'Nama_Customer' => 'required|string|max:255',
            'Email' => 'required|email|max:255|unique:customer,Email,' . $customer->ID_Customer . ',ID_Customer',
            'No_HP' => 'nullable|string|max:20',
            'Foto_Customer' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'Nama_Customer.required' => 'Nama customer wajib diisi.',
            'Nama_Customer.max' => 'Nama customer maksimal 255 karakter.',
            'Email.required' => 'Email wajib diisi.',
            'Email.email' => 'Format email tidak valid.',
            'Email.unique' => 'Email sudah digunakan.',
            'No_HP.max' => 'Nomor HP maksimal 20 karakter.',
            'Foto_Customer.image' => 'File harus berupa gambar.',
            'Foto_Customer.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'Foto_Customer.max' => 'Ukuran gambar maksimal 2MB.',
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
     *             required={"new_password","new_password_confirmation"},
     *             @OA\Property(property="current_password", type="string", format="password", nullable=true, description="Required for regular users, optional for Google OAuth users", example="oldpassword"),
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

        // Deteksi Google OAuth users: jika No_HP null dan password adalah random (panjang > 50 karakter hash)
        // Atau kita bisa cek apakah customer pernah login via Google OAuth sebelumnya
        $isGoogleOAuth = empty($customer->No_HP) && strlen($customer->Password) > 50;

        // Validasi berbeda untuk Google OAuth users
        if ($isGoogleOAuth) {
            $request->validate([
                'new_password' => 'required|string|min:6|confirmed',
            ], [
                'new_password.required' => 'Password baru wajib diisi.',
                'new_password.min' => 'Password baru minimal 6 karakter.',
                'new_password.confirmed' => 'Konfirmasi password tidak sesuai.',
            ]);
        } else {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|string|min:6|confirmed',
            ], [
                'current_password.required' => 'Password lama wajib diisi.',
                'new_password.required' => 'Password baru wajib diisi.',
                'new_password.min' => 'Password baru minimal 6 karakter.',
                'new_password.confirmed' => 'Konfirmasi password tidak sesuai.',
            ]);
        }

        try {
            // Verify current password (hanya untuk non-Google OAuth users)
            if (!$isGoogleOAuth) {
                if (!Hash::check($request->current_password, $customer->Password)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Password lama tidak sesuai.'
                    ], 422);
                }
            }

            $customer->update([
                'Password' => Hash::make($request->new_password),
            ]);

            $message = $isGoogleOAuth 
                ? 'Password berhasil dibuat. Sekarang Anda bisa login dengan email dan password Anda.'
                : 'Password berhasil diperbarui.';

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui password: ' . $e->getMessage()
            ], 500);
        }
    }
}
