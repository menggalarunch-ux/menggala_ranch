<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $customerId = session('user_id');
        $customer = Customer::find($customerId);
        
        if (!$customer || session('user_type') !== 'customer') {
            return redirect('/login')->with('error', 'Anda harus login sebagai customer untuk mengakses halaman ini.');
        }
        
        // Cek apakah customer login via Google OAuth
        $isGoogleOAuth = session('is_google_oauth') === true;
        
        // Debug logging untuk session messages
        \Log::info('Customer Profile: index called', [
            'session_id' => session()->getId(),
            'has_success' => session()->has('success'),
            'has_error' => session()->has('error'),
            'success_value' => session('success'),
            'error_value' => session('error'),
            'all_flash_old' => session()->get('_flash.old', []),
            'all_flash_new' => session()->get('_flash.new', []),
            'customer_id' => $customerId
        ]);
        
        return view('customer-profile', compact('customer', 'isGoogleOAuth'));
    }

    public function updateProfile(Request $request)
    {
        $customerId = session('user_id');
        $customer = Customer::findOrFail($customerId);

        if (session('user_type') !== 'customer') {
            return back()->with('error', 'Unauthorized.');
        }

        $request->validate([
            'Nama_Customer' => 'required|string|max:255',
            'Email' => 'required|email|max:255|unique:customer,Email,' . $customerId . ',ID_Customer',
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
                // Delete old foto if exists
                if ($customer->Foto_Customer && Storage::disk('public')->exists($customer->Foto_Customer)) {
                    Storage::disk('public')->delete($customer->Foto_Customer);
                }
                
                // Store new foto
                $path = $request->file('Foto_Customer')->store('customer/foto', 'public');
                $data['Foto_Customer'] = $path;
            }

            $customer->update($data);
            
            // Refresh customer data
            $customer->refresh();

            // Update session
            session(['user_name' => $customer->Nama_Customer]);

            // Store success message in session (persistent, not flash)
            session()->put('_success_message', 'Profile berhasil diperbarui.');
            session()->save();
            
            \Log::info('Customer Profile: Profile updated successfully', [
                'customer_id' => $customer->ID_Customer,
                'session_id' => session()->getId(),
                'has_success_message' => session()->has('_success_message'),
                'success_message' => session('_success_message')
            ]);

            return redirect()->route('customer.profile');
        } catch (\Exception $e) {
            session()->put('_error_message', 'Gagal memperbarui profile: ' . $e->getMessage());
            session()->save();
            
            \Log::error('Customer Profile: Profile update failed', [
                'customer_id' => $customerId,
                'error' => $e->getMessage(),
                'session_id' => session()->getId()
            ]);
            
            return redirect()->route('customer.profile');
        }
    }

    public function updatePassword(Request $request)
    {
        $customerId = session('user_id');
        $customer = Customer::findOrFail($customerId);

        if (session('user_type') !== 'customer') {
            return back()->with('error', 'Unauthorized.');
        }

        // Cek apakah customer login via Google OAuth
        $isGoogleOAuth = session('is_google_oauth') === true;

        // Validasi berbeda untuk Google OAuth users
        if ($isGoogleOAuth) {
            // Google OAuth users: tidak perlu password lama, langsung set password baru
            $request->validate([
                'new_password' => 'required|string|min:6|confirmed',
            ], [
                'new_password.required' => 'Password baru wajib diisi.',
                'new_password.min' => 'Password baru minimal 6 karakter.',
                'new_password.confirmed' => 'Konfirmasi password tidak sesuai.',
            ]);
        } else {
            // Regular users: perlu password lama untuk verifikasi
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
                    return redirect()->route('customer.profile')->with('error', 'Password lama tidak sesuai.');
                }
            }

            // Update password
            $customer->update([
                'Password' => Hash::make($request->new_password),
            ]);

            // Hapus flag Google OAuth setelah password di-set (user sekarang punya password sendiri)
            if ($isGoogleOAuth) {
                session()->forget('is_google_oauth');
            }

            $message = $isGoogleOAuth 
                ? 'Password berhasil dibuat. Sekarang Anda bisa login dengan email dan password Anda.'
                : 'Password berhasil diperbarui.';

            // Store success message in session (persistent, not flash)
            session()->put('_success_message', $message);
            session()->save();
            
            \Log::info('Customer Profile: Password updated successfully', [
                'customer_id' => $customer->ID_Customer,
                'is_google_oauth' => $isGoogleOAuth,
                'session_id' => session()->getId(),
                'has_success_message' => session()->has('_success_message'),
                'success_message' => session('_success_message')
            ]);

            return redirect()->route('customer.profile');
        } catch (\Exception $e) {
            session()->put('_error_message', 'Gagal memperbarui password: ' . $e->getMessage());
            session()->save();
            
            \Log::error('Customer Profile: Password update failed', [
                'customer_id' => $customerId,
                'error' => $e->getMessage(),
                'session_id' => session()->getId()
            ]);
            
            return redirect()->route('customer.profile');
        }
    }
}
