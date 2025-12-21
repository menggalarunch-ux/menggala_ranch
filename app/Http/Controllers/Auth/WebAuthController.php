<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Laravel\Socialite\Facades\Socialite;

class WebAuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm(Request $request)
    {
        // Jika sudah login sebagai admin, redirect ke dashboard
        if (session('jwt_token') && session('user_type') === 'admin') {
            return redirect('/admin/dashboard');
        }
        
        // Jika sudah login sebagai customer, redirect ke beranda atau intended_url
        if (session('jwt_token') && session('user_type') === 'customer') {
            $intendedUrl = session('url.intended');
            if ($intendedUrl) {
                session()->forget('url.intended');
                return redirect($intendedUrl);
            }
            return redirect('/');
        }
        
        // Jika user mengakses login langsung (via FAB dengan parameter direct=1), clear intended_url
        // agar setelah login redirect ke beranda, bukan ke halaman yang sebelumnya diakses
        if ($request->has('direct') && $request->direct == '1') {
            session()->forget('url.intended');
        }
        
        return view('login');
    }

    /**
     * Show admin login form
     */
    public function showAdminLoginForm()
    {
        if (session('jwt_token') && session('user_type') === 'admin') {
            return redirect('/admin/dashboard');
        }

        if (session('jwt_token') && session('user_type') === 'customer') {
            return redirect('/');
        }

        return view('admin-login');
    }

    /**
     * Show register form
     */
    public function showRegisterForm()
    {
        return view('register');
    }

    /**
     * Handle customer registration
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:Customer,Email',
            'no_hp' => 'nullable|string|max:15',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Cek apakah email sudah ada
            $existingCustomer = Customer::where('Email', $request->email)->first();
            if ($existingCustomer) {
                return back()->with('error', 'Email sudah terdaftar. Silakan gunakan email lain.')->withInput();
            }

            // Buat customer baru
            $customer = new Customer();
            $customer->Nama_Customer = $request->nama;
            $customer->Email = $request->email;
            $customer->No_HP = $request->no_hp ?? null;
            $customer->Password = Hash::make($request->password);
            $customer->Tanggal_Daftar = now()->format('Y-m-d');
            $customer->Status = 'Aktif';
            $customer->save();

            // Generate token
            $token = JWTAuth::fromUser($customer);

            // Store token in session - use put() to ensure it's saved as persistent (not flash)
            session()->put('jwt_token', $token);
            session()->put('user_type', 'customer');
            session()->put('user_id', $customer->ID_Customer);
            session()->put('user_name', $customer->Nama_Customer);
            
            // Save session explicitly
            session()->save();

            \Log::info('Customer registered successfully', [
                'id' => $customer->ID_Customer,
                'email' => $customer->Email,
                'nama' => $customer->Nama_Customer
            ]);

            // Redirect ke intended URL jika ada, jika tidak redirect ke beranda
            $intendedUrl = session('url.intended');
            if ($intendedUrl) {
                session()->forget('url.intended');
                return redirect($intendedUrl)->with('success', 'Registrasi berhasil! Selamat datang, ' . $customer->Nama_Customer);
            }

            // Return with success message (flash data only)
            // Note: jwt_token and user_type should NOT be in flash data, they're already in session
            return redirect('/')->with('success', 'Registrasi berhasil! Selamat datang, ' . $customer->Nama_Customer);
        } catch (\Exception $e) {
            \Log::error('Customer registration failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Registrasi gagal: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Handle customer login
     */
    public function loginCustomer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $customer = Customer::where('Email', $request->email)->first();

        if (!$customer || !Hash::check($request->password, $customer->Password)) {
            return back()->with('error', 'Email atau password salah')->withInput();
        }

        try {
            $token = JWTAuth::fromUser($customer);
            
            if (!$token) {
                return back()->with('error', 'Gagal membuat token autentikasi')->withInput();
            }
            
            // Set session data - use put() to ensure it's saved as persistent (not flash)
            session()->put('jwt_token', $token);
            session()->put('user_type', 'customer');
            session()->put('user_id', $customer->ID_Customer);
            session()->put('user_name', $customer->Nama_Customer);
            
            // Save session explicitly
            session()->save();
            
            \Log::info('Customer login: Session saved', [
                'customer_id' => $customer->ID_Customer,
                'has_token' => session('jwt_token') ? true : false,
                'user_type' => session('user_type'),
                'session_id' => session()->getId()
            ]);

            // Redirect ke intended URL jika ada (dari request atau session), jika tidak redirect ke beranda
            // Prioritas: intended_url dari request > session url.intended
            $intendedUrl = $request->input('intended_url');
            
            // Jika tidak ada dari request, cek session (dari middleware redirect)
            if (!$intendedUrl) {
                $intendedUrl = session('url.intended');
            }
            
            // Jika ada intended URL, redirect ke sana
            if ($intendedUrl) {
                session()->forget('url.intended');
                \Log::info('Customer login: Redirecting to intended URL', [
                    'intended_url' => $intendedUrl,
                    'customer_id' => $customer->ID_Customer
                ]);
                return redirect($intendedUrl)->with('success', 'Login berhasil! Selamat datang, ' . $customer->Nama_Customer);
            }

            // Return with success message (flash data only)
            // Note: jwt_token and user_type should NOT be in flash data, they're already in session
            \Log::info('Customer login: No intended URL, redirecting to home', [
                'customer_id' => $customer->ID_Customer
            ]);
            return redirect('/')->with('success', 'Login berhasil! Selamat datang, ' . $customer->Nama_Customer);
        } catch (\Exception $e) {
            return back()->with('error', 'Login gagal: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Handle admin login
     */
    public function loginAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $admin = Admin::where('Username', $request->username)->first();

        if (!$admin || !Hash::check($request->password, $admin->Password)) {
            return back()->with('error', 'Username atau password salah')->withInput();
        }

        try {
            // Generate token - JWTAuth::fromUser() should work with Admin model
            $token = JWTAuth::fromUser($admin);
            
            if (!$token) {
                return back()->with('error', 'Gagal membuat token autentikasi')->withInput();
            }
            
            // Set session data - use put() to ensure it's saved
            session()->put('jwt_token', $token);
            session()->put('user_type', 'admin');
            session()->put('user_id', $admin->ID_Admin);
            session()->put('user_name', $admin->Nama_Admin);
            
            // Save session explicitly
            session()->save();
            
            \Log::info('Admin login: Session saved', [
                'admin_id' => $admin->ID_Admin,
                'has_token' => session('jwt_token') ? true : false,
                'user_type' => session('user_type'),
                'session_id' => session()->getId()
            ]);

            // Return with success message (flash data)
            // Note: jwt_token and user_type should NOT be in flash data, they're already in session
            return redirect('/admin/dashboard')->with('success', 'Login berhasil! Selamat datang, ' . $admin->Nama_Admin);
        } catch (\Exception $e) {
            return back()->with('error', 'Login gagal: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        $userType = session('user_type');
        
        try {
            if (session('jwt_token')) {
                JWTAuth::setToken(session('jwt_token'))->invalidate();
            }
        } catch (\Exception $e) {
            // Token might already be invalid, continue with logout
        }

        session()->forget(['jwt_token', 'user_type', 'user_id', 'user_name', 'is_google_oauth']);
        session()->flush();

        // Redirect berdasarkan user type
        if ($userType === 'admin') {
            return redirect('/admin/login')->with('success', 'Logout berhasil');
        }

        return redirect('/')->with('success', 'Logout berhasil');
    }

    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle(Request $request)
    {
        try {
            // Simpan intended URL dari query parameter atau referer
            $intendedUrl = $request->input('intended');
            if ($intendedUrl) {
                session()->put('url.intended', $intendedUrl);
            } else {
                // Fallback ke referer jika tidak ada intended URL
                $referer = request()->headers->get('referer');
                if ($referer) {
                    session()->put('google_oauth_referer', $referer);
                }
            }
            return Socialite::driver('google')->redirect();
        } catch (\Exception $e) {
            \Log::error('Google OAuth redirect failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            // Redirect ke halaman sebelumnya atau login sebagai fallback
            $referer = session('url.intended') ?: session('google_oauth_referer', '/login');
            session()->forget(['google_oauth_referer', 'url.intended']);
            return redirect($referer)->with('error', 'Gagal mengakses Google OAuth. Pastikan konfigurasi sudah benar.');
        }
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            \Log::info('Google OAuth callback received', [
                'email' => $googleUser->getEmail(),
                'name' => $googleUser->getName(),
                'id' => $googleUser->getId()
            ]);

            // Cek apakah customer sudah ada berdasarkan email
            $customer = Customer::where('Email', $googleUser->getEmail())->first();
            $isNewUser = false;

            if ($customer) {
                // Customer sudah ada, langsung login
                \Log::info('Existing customer found, logging in', [
                    'customer_id' => $customer->ID_Customer,
                    'email' => $customer->Email
                ]);
            } else {
                // Customer belum ada, buat akun baru (auto-register)
                $isNewUser = true;
                $customer = new Customer();
                $customer->Nama_Customer = $googleUser->getName() ?? 'Customer';
                $customer->Email = $googleUser->getEmail();
                $customer->No_HP = null; // Google tidak selalu provide phone number
                // Generate random password karena user tidak akan login dengan password
                // Password tetap diperlukan untuk struktur database
                $customer->Password = Hash::make(uniqid() . time());
                $customer->Tanggal_Daftar = now()->format('Y-m-d');
                $customer->Status = 'Aktif';
                $customer->save();

                \Log::info('New customer created via Google OAuth', [
                    'customer_id' => $customer->ID_Customer,
                    'email' => $customer->Email,
                    'nama' => $customer->Nama_Customer
                ]);
            }

            // Generate JWT token
            $token = JWTAuth::fromUser($customer);
            
            if (!$token) {
                \Log::error('Failed to generate JWT token for Google OAuth user');
                return redirect('/login')->with('error', 'Gagal membuat token autentikasi');
            }

            // Set session data
            session()->put('jwt_token', $token);
            session()->put('user_type', 'customer');
            session()->put('user_id', $customer->ID_Customer);
            session()->put('user_name', $customer->Nama_Customer);
            session()->put('is_google_oauth', true); // Flag untuk menandakan login via Google OAuth
            session()->save();

            \Log::info('Google OAuth login successful', [
                'customer_id' => $customer->ID_Customer,
                'email' => $customer->Email,
                'session_id' => session()->getId(),
                'is_new_user' => $isNewUser
            ]);

            // Tentukan pesan sukses berdasarkan apakah user baru atau sudah ada
            $successMessage = $isNewUser 
                ? 'Registrasi berhasil! Selamat datang, ' . $customer->Nama_Customer
                : 'Login berhasil! Selamat datang kembali, ' . $customer->Nama_Customer;

            // Hapus referer Google OAuth jika ada
            session()->forget('google_oauth_referer');

            // Redirect ke intended URL jika ada, jika tidak redirect ke beranda
            $intendedUrl = session('url.intended');
            if ($intendedUrl) {
                session()->forget('url.intended');
                \Log::info('Google OAuth login: Redirecting to intended URL', [
                    'intended_url' => $intendedUrl,
                    'customer_id' => $customer->ID_Customer
                ]);
                return redirect($intendedUrl)->with('success', $successMessage);
            }

            \Log::info('Google OAuth login: No intended URL, redirecting to home', [
                'customer_id' => $customer->ID_Customer
            ]);
            return redirect('/')->with('success', $successMessage);

        } catch (\Exception $e) {
            \Log::error('Google OAuth callback failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect('/login')->with('error', 'Gagal login dengan Google: ' . $e->getMessage());
        }
    }
}

