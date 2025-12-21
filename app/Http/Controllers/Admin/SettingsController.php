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
        \Log::info('SettingsController: index called', [
            'session_id' => session()->getId(),
            'has_success' => session()->has('_success_message'),
            'has_error' => session()->has('_error_message'),
            'all_session_keys' => array_keys(session()->all())
        ]);
        
        $adminId = session('user_id');
        $admin = Admin::find($adminId);
        
        if (!$admin) {
            return redirect()->route('admin.dashboard')->with('error', 'Admin tidak ditemukan');
        }
        
        return view('admin-settings', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        \Log::info('SettingsController: updateProfile called', [
            'method' => $request->method(),
            'has_csrf' => $request->has('_token'),
            'all_input' => $request->all()
        ]);
        
        $adminId = session('user_id');
        $admin = Admin::findOrFail($adminId);

        try {
            $validated = $request->validate([
                'Nama_Admin' => 'required|string|max:255',
                'Foto_Admin' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ], [
                'Nama_Admin.required' => 'Nama admin wajib diisi.',
                'Nama_Admin.max' => 'Nama admin maksimal 255 karakter.',
                'Foto_Admin.image' => 'File harus berupa gambar.',
                'Foto_Admin.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
                'Foto_Admin.max' => 'Ukuran gambar maksimal 2MB.',
            ]);

            $data = [
                'Nama_Admin' => $validated['Nama_Admin'],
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
            
            // Store success message in session (not flash, so it persists)
            session(['_success_message' => 'Profile berhasil diperbarui.']);
            session()->save();
            
            \Log::info('SettingsController: Profile updated, session saved', [
                'has_success' => session()->has('_success_message'),
                'success_msg' => session('_success_message')
            ]);
            
            return redirect()->route('admin.settings');
        } catch (\Illuminate\Validation\ValidationException $e) {
            session(['_error_message' => 'Terdapat kesalahan pada data yang diinput.']);
            session()->save();
            return redirect()->route('admin.settings')
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            session(['_error_message' => 'Gagal memperbarui profile: ' . $e->getMessage()]);
            session()->save();
            return redirect()->route('admin.settings');
        }
    }

    public function updatePassword(Request $request)
    {
        \Log::info('SettingsController: updatePassword called', [
            'method' => $request->method(),
            'has_csrf' => $request->has('_token'),
            'all_input' => $request->except(['current_password', 'new_password', 'new_password_confirmation'])
        ]);
        
        $adminId = session('user_id');
        $admin = Admin::findOrFail($adminId);

        try {
            $validated = $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|string|min:6|confirmed',
            ], [
                'current_password.required' => 'Password lama wajib diisi.',
                'new_password.required' => 'Password baru wajib diisi.',
                'new_password.min' => 'Password baru minimal 6 karakter.',
                'new_password.confirmed' => 'Konfirmasi password tidak sesuai.',
            ]);

            // Verify current password
            if (!Hash::check($validated['current_password'], $admin->Password)) {
                session(['_error_message' => 'Password lama tidak sesuai.']);
                session()->save();
                return redirect()->route('admin.settings');
            }

            // Update password
            $admin->update([
                'Password' => Hash::make($validated['new_password']),
            ]);

            // Store success message in session (not flash, so it persists)
            session(['_success_message' => 'Password berhasil diperbarui.']);
            session()->save();
            
            \Log::info('SettingsController: Password updated, session saved', [
                'has_success' => session()->has('_success_message'),
                'success_msg' => session('_success_message')
            ]);
            
            return redirect()->route('admin.settings');
        } catch (\Illuminate\Validation\ValidationException $e) {
            session(['_error_message' => 'Terdapat kesalahan pada data yang diinput.']);
            session()->save();
            return redirect()->route('admin.settings')
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            session(['_error_message' => 'Gagal memperbarui password: ' . $e->getMessage()]);
            session()->save();
            return redirect()->route('admin.settings');
        }
    }
}

