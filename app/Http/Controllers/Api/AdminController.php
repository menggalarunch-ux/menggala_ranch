<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * @OA\Tag(
 *     name="Admin - Profile",
 *     description="Admin endpoints for profile management"
 * )
 */
class AdminController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/admin/profile",
     *     tags={"Admin - Profile"},
     *     summary="Get admin profile",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Admin profile",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="ID_Admin", type="integer", example=1),
     *                 @OA\Property(property="Nama_Admin", type="string", example="Admin Name"),
     *                 @OA\Property(property="Username", type="string", example="admin"),
     *                 @OA\Property(property="Foto_Admin", type="string", nullable=true, example="admin/foto/example.jpg")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */
    public function profile(Request $request)
    {
        // Get admin from request (set by JwtAdmin middleware)
        $admin = $request->get('user') ?? auth('admin')->user();
        
        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Admin tidak ditemukan'
            ], 401);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'ID_Admin' => $admin->ID_Admin,
                'Nama_Admin' => $admin->Nama_Admin,
                'Username' => $admin->Username,
                'Foto_Admin' => $admin->Foto_Admin,
            ]
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/admin/profile",
     *     tags={"Admin - Profile"},
     *     summary="Update admin profile",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"Nama_Admin","Username"},
     *                 @OA\Property(property="Nama_Admin", type="string", example="Admin Name"),
     *                 @OA\Property(property="Username", type="string", example="admin"),
     *                 @OA\Property(property="Foto_Admin", type="string", format="binary", description="Profile picture")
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
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function updateProfile(Request $request)
    {
        // Get admin from request (set by JwtAdmin middleware)
        $admin = $request->get('user') ?? auth('admin')->user();
        
        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Admin tidak ditemukan'
            ], 401);
        }

        $request->validate([
            'Nama_Admin' => 'required|string|max:255',
            'Username' => 'required|string|max:255|unique:admin,Username,' . $admin->ID_Admin . ',ID_Admin',
            'Foto_Admin' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $data = [
                'Nama_Admin' => $request->Nama_Admin,
                'Username' => $request->Username,
            ];

            // Handle foto upload
            if ($request->hasFile('Foto_Admin')) {
                // Delete old foto if exists
                if ($admin->Foto_Admin && Storage::disk('public')->exists($admin->Foto_Admin)) {
                    Storage::disk('public')->delete($admin->Foto_Admin);
                }
                
                // Store new foto
                $path = $request->file('Foto_Admin')->store('admin/foto', 'public');
                $data['Foto_Admin'] = $path;
            }

            $admin->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Profile berhasil diperbarui.',
                'data' => $admin->fresh()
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
     *     path="/api/admin/password",
     *     tags={"Admin - Profile"},
     *     summary="Update admin password",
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
        // Get admin from request (set by JwtAdmin middleware)
        $admin = $request->get('user') ?? auth('admin')->user();
        
        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Admin tidak ditemukan'
            ], 401);
        }

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        try {
            // Verify current password
            if (!Hash::check($request->current_password, $admin->Password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password lama tidak sesuai.'
                ], 422);
            }

            // Update password
            $admin->update([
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

