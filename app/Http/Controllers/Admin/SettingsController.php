<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $adminId = session('user_id');
        $admin = Admin::find($adminId);
        
        if (!$admin) {
            return redirect()->route('admin.dashboard')->with('error', 'Admin tidak ditemukan');
        }
        
        return view('admin-settings', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $adminId = session('user_id');
        $admin = Admin::findOrFail($adminId);

        $request->validate([
            'Nama_Admin' => 'required|string|max:255',
            'Username' => 'required|string|max:255|unique:admin,Username,' . $adminId . ',ID_Admin',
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
            
            // Refresh admin data
            $admin->refresh();

            // Update session
            session(['user_name' => $admin->Nama_Admin]);

            return redirect()->route('admin.settings')->with('success', 'Profile berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('admin.settings')->with('error', 'Gagal memperbarui profile: ' . $e->getMessage());
        }
    }

    public function updatePassword(Request $request)
    {
        $adminId = session('user_id');
        $admin = Admin::findOrFail($adminId);

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        try {
            // Verify current password
            if (!Hash::check($request->current_password, $admin->Password)) {
                return redirect()->route('admin.settings')->with('error', 'Password lama tidak sesuai.');
            }

            // Update password
            $admin->update([
                'Password' => Hash::make($request->new_password),
            ]);

            return redirect()->route('admin.settings')->with('success', 'Password berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('admin.settings')->with('error', 'Gagal memperbarui password: ' . $e->getMessage());
        }
    }
}

