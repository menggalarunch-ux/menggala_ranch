<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ReservasiController as CustomerReservasiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    // Ambil semua paket wisata yang aktif
    $pakets = \App\Models\PaketWisata::where('Status', 'Aktif')->get();
    
    // Hitung rating untuk setiap paket (ulasan memiliki ID_Paket langsung)
    $pakets->each(function ($paket) {
        $ulasans = \App\Models\Ulasan::where('ID_Paket', $paket->ID_Paket)->get();
        
        $paket->rating = $ulasans->count() > 0 ? round($ulasans->avg('Rating'), 1) : 0;
        $paket->total_ulasan = $ulasans->count();
    });
    
    // Ambil artikel yang published (maksimal 3 untuk ditampilkan di beranda)
    $artikel = \App\Models\Artikel::where('Status', 'Published')
        ->orderBy('Tanggal_Publish', 'desc')
        ->limit(3)
        ->get();
    
    return view('beranda', compact('pakets', 'artikel'));
});

use App\Models\PaketWisata;

Route::get('/paket/{slug}', function ($slug) {
    $paket = PaketWisata::where('Slug', $slug)
        ->orWhere('Nama_Paket', 'LIKE', '%' . $slug . '%')
        ->orWhere('ID_Paket', $slug)
        ->first();
    
    if (!$paket) {
        abort(404, 'Paket tidak ditemukan');
    }
    
    // Hitung rating dari ulasan (ulasan memiliki ID_Paket langsung)
    $ulasans = \App\Models\Ulasan::where('ID_Paket', $paket->ID_Paket)->get();
    
    $paket->rating = $ulasans->count() > 0 ? round($ulasans->avg('Rating'), 1) : 0;
    $paket->total_ulasan = $ulasans->count();
    
    // Pastikan FAQ ter-decode dengan benar
    // Model sudah memiliki cast 'FAQ' => 'array', tapi pastikan data valid
    $faqRaw = $paket->getRawOriginal('FAQ');
    
    if ($faqRaw) {
        // Jika masih string, decode manual
        if (is_string($faqRaw)) {
            $decoded = json_decode($faqRaw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && !empty($decoded)) {
                $paket->setAttribute('FAQ', $decoded);
            } else {
                $paket->setAttribute('FAQ', null);
            }
        }
        // Jika sudah array dari cast, pastikan tidak kosong dan valid
        elseif (is_array($paket->FAQ)) {
            // Filter array kosong atau null
            $faqFiltered = array_filter($paket->FAQ, function($item) {
                if (is_array($item)) {
                    return !empty($item['pertanyaan'] ?? $item['question'] ?? '') || 
                           !empty($item['jawaban'] ?? $item['answer'] ?? '');
                }
                return !empty($item);
            });
            $paket->setAttribute('FAQ', !empty($faqFiltered) ? array_values($faqFiltered) : null);
        } else {
            $paket->setAttribute('FAQ', null);
        }
    } else {
        $paket->setAttribute('FAQ', null);
    }
    
    // Debug log untuk troubleshooting
    \Log::info('Paket FAQ Debug', [
        'paket_id' => $paket->ID_Paket,
        'faq_raw' => $faqRaw,
        'faq_casted' => $paket->FAQ,
        'faq_type' => gettype($paket->FAQ),
        'is_array' => is_array($paket->FAQ),
        'count' => is_array($paket->FAQ) ? count($paket->FAQ) : 0
    ]);
    
    return view('detail-paket', compact('paket'));
})->name('paket.detail');

// Legacy routes - redirect to dynamic detail page
Route::get('/paket/prewedding', function () {
    $paket = PaketWisata::where('Nama_Paket', 'LIKE', '%Prewed%')->first();
    if ($paket) {
        return redirect()->route('paket.detail', ['slug' => $paket->Slug]);
    }
    abort(404, 'Paket tidak ditemukan');
});

Route::get('/paket/edukasi', function () {
    $paket = PaketWisata::where('Nama_Paket', 'LIKE', '%Edukasi%')->first();
    if ($paket) {
        return redirect()->route('paket.detail', ['slug' => $paket->Slug]);
    }
    abort(404, 'Paket tidak ditemukan');
});

Route::get('/paket/reguler', function () {
    $paket = PaketWisata::where('Nama_Paket', 'LIKE', '%Reguler%')->first();
    if ($paket) {
        return redirect()->route('paket.detail', ['slug' => $paket->Slug]);
    }
    abort(404, 'Paket tidak ditemukan');
});

// Reservasi routes - protected with customer auth
Route::middleware(['customer.auth'])->group(function () {
    Route::get('/reservasi/{paket}', [CustomerReservasiController::class, 'form'])->name('reservasi.form');
    Route::get('/reservasi', function() {
        return redirect()->route('reservasi.form', ['paket' => 'Paket Reguler']);
    })->name('reservasi');
    Route::post('/reservasi', [CustomerReservasiController::class, 'submit'])->name('reservasi.submit');
});

// Callback routes - tidak perlu auth karena dipanggil oleh Midtrans
Route::post('/reservasi/callback', [CustomerReservasiController::class, 'callback'])->name('reservasi.callback');
Route::get('/reservasi/finish/{id}', [CustomerReservasiController::class, 'finish'])->name('reservasi.finish');


use App\Http\Controllers\Auth\WebAuthController;

Route::get('/login', [WebAuthController::class, 'showLoginForm'])->name('login');
Route::get('/admin/login', [WebAuthController::class, 'showAdminLoginForm'])->name('admin.login');
Route::get('/register', [WebAuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [WebAuthController::class, 'register'])->name('register.submit');
Route::post('/login/customer', [WebAuthController::class, 'loginCustomer'])->name('login.customer');
Route::post('/login/admin', [WebAuthController::class, 'loginAdmin'])->name('login.admin');
Route::get('/logout', [WebAuthController::class, 'logout'])->name('logout');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout.post');

// Google OAuth routes
Route::get('/auth/google', [WebAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [WebAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Customer Routes - protected with middleware
Route::middleware(['customer.auth'])->group(function () {
    Route::get('/profile', [\App\Http\Controllers\Customer\ProfileController::class, 'index'])->name('customer.profile');
    Route::put('/profile/update', [\App\Http\Controllers\Customer\ProfileController::class, 'updateProfile'])->name('customer.profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\Customer\ProfileController::class, 'updatePassword'])->name('customer.profile.password');
    Route::get('/dashboard', [\App\Http\Controllers\Customer\DashboardController::class, 'index'])->name('customer.dashboard');
    Route::get('/pesanan-saya', [\App\Http\Controllers\Customer\PesananController::class, 'index'])->name('customer.pesanan');
    Route::get('/ulasan-saya', [\App\Http\Controllers\Customer\UlasanController::class, 'index'])->name('customer.ulasan');
    Route::post('/ulasan-saya', [\App\Http\Controllers\Customer\UlasanController::class, 'store'])->name('customer.ulasan.store');
});

Route::get('/pembayaran-berhasil', function (Request $request) {
    $reservasi = session('reservasi');
    
    // Jika ada ID di query parameter, load dari database
    if ($request->has('id')) {
        $reservasi = \App\Models\Reservasi::with(['customer', 'paketWisata', 'pembayaran'])
            ->find($request->id);
    }
    
    // Jika masih null, coba ambil dari session dengan relasi
    if ($reservasi && is_object($reservasi) && !$reservasi->relationLoaded('customer')) {
        $reservasi = \App\Models\Reservasi::with(['customer', 'paketWisata', 'pembayaran'])
            ->find($reservasi->ID_Reservasi);
    }
    
    return view('payment-succes', compact('reservasi'));
})->name('pembayaran.berhasil');

Route::get('/invoice/{id}', [\App\Http\Controllers\ReservasiController::class, 'invoice'])->name('invoice.show');
Route::get('/invoice/{id}/download', [\App\Http\Controllers\ReservasiController::class, 'downloadInvoice'])->name('invoice.download');

// Artikel routes (public)
Route::get('/artikel', [\App\Http\Controllers\ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{slug}', [\App\Http\Controllers\ArtikelController::class, 'show'])->name('artikel.detail');

// Admin routes - protected
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\UlasanController;
use App\Http\Controllers\Admin\ReservasiController;

Route::middleware(['admin.auth'])->group(function () {
    Route::get('/admin/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/detail-pesanan', function () {
        return view('admin-detail-pesanan');
    })->name('admin.detail-pesanan');

    Route::get('/admin/kelola-reservasi', [ReservasiController::class, 'index'])->name('admin.kelola-reservasi');
    Route::get('/admin/reservasi/{id}', [ReservasiController::class, 'show'])->name('admin.reservasi.show');
    // Route update status dihapus - status otomatis dari callback pembayaran Midtrans
    Route::delete('/admin/reservasi/{id}', [ReservasiController::class, 'destroy'])->name('admin.reservasi.destroy');

    Route::get('/admin/kelola-customer', [CustomerController::class, 'index'])->name('admin.kelola-customer');
    Route::get('/admin/customer/export-excel', [CustomerController::class, 'exportExcel'])->name('admin.customer.export-excel');
    Route::get('/admin/customer/export-pdf', [CustomerController::class, 'exportPdf'])->name('admin.customer.export-pdf');
    Route::get('/admin/customer/{id}', [CustomerController::class, 'show'])->name('admin.customer.show');
    Route::put('/admin/customer/{id}', [CustomerController::class, 'update'])->name('admin.customer.update');
    Route::delete('/admin/customer/{id}', [CustomerController::class, 'destroy'])->name('admin.customer.destroy');

    Route::get('/admin/kelola-ulasan', [UlasanController::class, 'index'])->name('admin.kelola-ulasan');
    Route::get('/admin/ulasan/{id}', [UlasanController::class, 'show'])->name('admin.ulasan.show');
    Route::put('/admin/ulasan/{id}', [UlasanController::class, 'update'])->name('admin.ulasan.update');
    Route::delete('/admin/ulasan/{id}', [UlasanController::class, 'destroy'])->name('admin.ulasan.destroy');

    Route::get('/admin/kelola-paket', [\App\Http\Controllers\Admin\PaketWisataController::class, 'index'])->name('admin.kelola-paket');
    Route::get('/admin/paket/create', [\App\Http\Controllers\Admin\PaketWisataController::class, 'create'])->name('admin.paket.create');
    Route::post('/admin/paket', [\App\Http\Controllers\Admin\PaketWisataController::class, 'store'])->name('admin.paket.store');
    Route::get('/admin/paket/{id}/edit', [\App\Http\Controllers\Admin\PaketWisataController::class, 'edit'])->name('admin.paket.edit');
    Route::put('/admin/paket/{id}', [\App\Http\Controllers\Admin\PaketWisataController::class, 'update'])->name('admin.paket.update');
    Route::delete('/admin/paket/{id}', [\App\Http\Controllers\Admin\PaketWisataController::class, 'destroy'])->name('admin.paket.destroy');

    Route::get('/admin/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('admin.settings');
    Route::put('/admin/settings/profile', [\App\Http\Controllers\Admin\SettingsController::class, 'updateProfile'])->name('admin.settings.update-profile');
    Route::put('/admin/settings/password', [\App\Http\Controllers\Admin\SettingsController::class, 'updatePassword'])->name('admin.settings.update-password');

    // Kelola Keuangan
    Route::get('/admin/kelola-keuangan', [\App\Http\Controllers\Admin\KeuanganController::class, 'index'])->name('admin.kelola-keuangan');
    Route::get('/admin/keuangan/export', [\App\Http\Controllers\Admin\KeuanganController::class, 'export'])->name('admin.keuangan.export');
    Route::get('/admin/keuangan/export/excel', [\App\Http\Controllers\Admin\KeuanganController::class, 'exportExcel'])->name('admin.keuangan.export.excel');

    // Kelola Artikel
    Route::get('/admin/kelola-artikel', [\App\Http\Controllers\Admin\ArtikelController::class, 'index'])->name('admin.kelola-artikel');
    Route::get('/admin/artikel/create', [\App\Http\Controllers\Admin\ArtikelController::class, 'create'])->name('admin.artikel.create');
    Route::post('/admin/artikel', [\App\Http\Controllers\Admin\ArtikelController::class, 'store'])->name('admin.artikel.store');
    Route::get('/admin/artikel/{id}/edit', [\App\Http\Controllers\Admin\ArtikelController::class, 'edit'])->name('admin.artikel.edit');
    Route::put('/admin/artikel/{id}', [\App\Http\Controllers\Admin\ArtikelController::class, 'update'])->name('admin.artikel.update');
    Route::delete('/admin/artikel/{id}', [\App\Http\Controllers\Admin\ArtikelController::class, 'destroy'])->name('admin.artikel.destroy');
});

