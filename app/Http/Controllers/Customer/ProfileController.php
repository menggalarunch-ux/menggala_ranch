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
        
        return view('customer-profile', compact('customer'));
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

            return redirect()->route('customer.profile')->with('success', 'Profile berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('customer.profile')->with('error', 'Gagal memperbarui profile: ' . $e->getMessage());
        }
    }

    public function updatePassword(Request $request)
    {
        $customerId = session('user_id');
        $customer = Customer::findOrFail($customerId);

        if (session('user_type') !== 'customer') {
            return back()->with('error', 'Unauthorized.');
        }

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        try {
            // Verify current password
            if (!Hash::check($request->current_password, $customer->Password)) {
                return redirect()->route('customer.profile')->with('error', 'Password lama tidak sesuai.');
            }

            // Update password
            $customer->update([
                'Password' => Hash::make($request->new_password),
            ]);

            return redirect()->route('customer.profile')->with('success', 'Password berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('customer.profile')->with('error', 'Gagal memperbarui password: ' . $e->getMessage());
        }
    }
}
