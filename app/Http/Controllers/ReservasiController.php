<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Customer;
use App\Models\PaketWisata;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Midtrans\Transaction;

class ReservasiController extends Controller
{
    public function __construct()
    {
        // Set Midtrans configuration - PASTIKAN HANYA SANDBOX
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $clientKey = env('MIDTRANS_CLIENT_KEY');
        
        // PASTIKAN SELALU MENGGUNAKAN SANDBOX (false)
        // Jangan gunakan production untuk testing
        $isProduction = false; // Force Sandbox
        
        if (empty($serverKey)) {
            \Log::error('Midtrans Server Key is empty!');
            throw new \Exception('Midtrans Server Key tidak ditemukan. Pastikan MIDTRANS_SERVER_KEY sudah di-set di .env');
        }
        
        if (empty($clientKey)) {
            \Log::error('Midtrans Client Key is empty!');
            throw new \Exception('Midtrans Client Key tidak ditemukan. Pastikan MIDTRANS_CLIENT_KEY sudah di-set di .env');
        }
        
        // Validate key format (some Sandbox keys may not have SB- prefix)
        $isProductionEnv = false; // Force Sandbox
        
        // Log environment info - SELALU SANDBOX
        \Log::info('Midtrans Environment: Sandbox (FORCED)');
        
        // Set Midtrans configuration sesuai dokumentasi resmi
        // PASTIKAN SELALU SANDBOX
        Config::$serverKey = $serverKey;
        Config::$isProduction = false; // Force Sandbox
        Config::$isSanitized = true; // Auto-sanitize input
        Config::$is3ds = true; // Enable 3D Secure
        
        \Log::info('Midtrans Config - Production: false (FORCED SANDBOX)');
        \Log::info('Midtrans Config - Server Key: ' . substr($serverKey, 0, 20) . '...');
        \Log::info('Midtrans Config - Client Key: ' . substr($clientKey, 0, 20) . '...');
    }

    public function form($paket)
    {
        // Ambil data paket dari database atau gunakan default
        $paketWisata = PaketWisata::where('Nama_Paket', 'LIKE', '%' . $paket . '%')
            ->orWhere('Slug', $paket)
            ->first();
        
        // Harga paket (fallback jika tidak ada di database)
        $hargaPaket = [
            'Paket Reguler' => 25000,
            'Paket Edukasi Anak' => 15000,
            'Paket Prewed' => 100000,
        ];

        $harga = $paketWisata ? $paketWisata->Harga_Tiket : ($hargaPaket[$paket] ?? 0);

        // Ambil data customer jika sudah login
        $customer = null;
        $isGoogleOAuth = false; // Flag untuk customer yang login via Google
        
        if (session('jwt_token') && session('user_type') === 'customer' && session('user_id')) {
            $customerId = session('user_id');
            $customer = Customer::find($customerId);
            
            // Deteksi customer yang login via Google OAuth
            // Cek dari session flag terlebih dahulu (lebih akurat)
            // Jika tidak ada di session, cek dari No_HP null (untuk backward compatibility)
            if (session('is_google_oauth') === true) {
                $isGoogleOAuth = true;
            } elseif ($customer && is_null($customer->No_HP)) {
                // Fallback: jika No_HP null, kemungkinan Google OAuth user
                $isGoogleOAuth = true;
            }
            
            // Log untuk debugging
            if ($customer) {
                \Log::info('Customer data loaded for reservation form', [
                    'customer_id' => $customer->ID_Customer,
                    'nama' => $customer->Nama_Customer,
                    'email' => $customer->Email,
                    'no_hp' => $customer->No_HP,
                    'is_google_oauth' => $isGoogleOAuth
                ]);
            } else {
                \Log::warning('Customer not found for reservation form', [
                    'customer_id' => $customerId,
                    'session_user_id' => session('user_id')
                ]);
            }
        } else {
            \Log::info('No customer session found for reservation form', [
                'has_token' => session('jwt_token') ? true : false,
                'user_type' => session('user_type'),
                'user_id' => session('user_id')
            ]);
        }

        return view('reservasi', compact('paket', 'harga', 'customer', 'paketWisata', 'isGoogleOAuth'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
            'paket' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date|after_or_equal:today',
        ]);

        // Jika customer sudah login, gunakan data dari session
        if (session('jwt_token') && session('user_type') === 'customer' && session('user_id')) {
            $customer = Customer::find(session('user_id'));
            
            if ($customer) {
                // Validasi: pastikan email yang dikirim sama dengan email customer yang login
                if ($request->email !== $customer->Email) {
                    \Log::warning('Email mismatch in reservation form', [
                        'customer_id' => $customer->ID_Customer,
                        'session_email' => $customer->Email,
                        'request_email' => $request->email
                    ]);
                    return back()->withErrors(['email' => 'Email tidak dapat diubah. Gunakan email dari akun Anda.'])->withInput();
                }
                
                // Deteksi apakah customer login via Google OAuth
                // Cek dari session flag terlebih dahulu (lebih akurat)
                $isGoogleOAuth = session('is_google_oauth') === true;
                
                // Update data customer
                // Untuk Google OAuth users: selalu update nama dan no_hp (wajib diisi)
                // Untuk customer biasa: update jika ada perubahan
                if ($isGoogleOAuth) {
                    // Google OAuth users: selalu update nama dan no_hp
                    $customer->update([
                        'Nama_Customer' => $request->nama,
                        'No_HP' => $request->no_hp,
                    ]);
                } else {
                    // Customer biasa: update jika ada perubahan
                    $updateData = [];
                    if ($customer->Nama_Customer !== $request->nama) {
                        $updateData['Nama_Customer'] = $request->nama;
                    }
                    if ($customer->No_HP !== $request->no_hp) {
                        $updateData['No_HP'] = $request->no_hp;
                    }
                    if (!empty($updateData)) {
                        $customer->update($updateData);
                    }
                }
                
                \Log::info('Customer data updated during reservation', [
                    'customer_id' => $customer->ID_Customer,
                    'nama' => $request->nama,
                    'no_hp' => $request->no_hp,
                    'is_google_oauth' => $isGoogleOAuth
                ]);
            } else {
                // Jika customer tidak ditemukan, buat baru
                $customer = Customer::firstOrCreate(
                    ['Email' => $request->email],
                    [
                        'Nama_Customer' => $request->nama,
                        'No_HP' => $request->no_hp,
                        'Tanggal_Daftar' => now(),
                        'Password' => Hash::make(uniqid()),
                        'Status' => 'Aktif',
                    ]
                );
            }
        } else {
            // Jika belum login, cari atau buat customer
            $customer = Customer::firstOrCreate(
                ['Email' => $request->email],
                [
                    'Nama_Customer' => $request->nama,
                    'No_HP' => $request->no_hp,
                    'Tanggal_Daftar' => now(),
                    'Password' => Hash::make(uniqid()), // Generate random password
                    'Status' => 'Aktif',
                ]
            );

            // Update customer jika sudah ada
            if ($customer->wasRecentlyCreated === false) {
                $customer->update([
                    'Nama_Customer' => $request->nama,
                    'No_HP' => $request->no_hp,
                ]);
            }
        }

        // Cari paket wisata
        $paketWisata = PaketWisata::where('Nama_Paket', 'LIKE', '%' . $request->paket . '%')->first();
        
        // Harga paket (fallback jika tidak ada di database)
        $hargaPaket = [
            'Paket Reguler' => 25000,
            'Paket Edukasi Anak' => 15000,
            'Paket Prewed' => 100000,
        ];

        $hargaSatuan = $paketWisata ? $paketWisata->Harga_Tiket : ($hargaPaket[$request->paket] ?? 0);
        $totalHarga = $hargaSatuan * $request->jumlah;

        // Generate kode reservasi (harus unique, max 50 karakter untuk Midtrans)
        // Format: RSV-YYYYMMDD-HHMMSS-XXXXXX
        // Tambahkan random string untuk memastikan unique
        $kodeReservasi = 'RSV-' . date('YmdHis') . '-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
        
        // Pastikan order ID tidak lebih dari 50 karakter
        $kodeReservasi = substr($kodeReservasi, 0, 50);

        // Simpan reservasi
        $reservasi = Reservasi::create([
            'ID_Customer' => $customer->ID_Customer,
            'ID_Paket' => $paketWisata ? $paketWisata->ID_Paket : null,
            'ID_Admin' => null, // Akan diisi admin nanti
            'Tanggal_Reservasi' => $request->tanggal,
            'Jumlah_Tiket' => $request->jumlah,
            'Total_Harga' => $totalHarga,
            'Status' => 'pending',
            'Kode_Reservasi' => $kodeReservasi,
            'Midtrans_Order_ID' => $kodeReservasi,
        ]);

        // Prepare Midtrans transaction
        // Pastikan order_id unik dan tidak lebih dari 50 karakter
        $orderId = $kodeReservasi; // Sudah di-substr di atas
        
        // Validasi dan bersihkan nomor HP (hanya angka, min 10 digit, max 15 digit)
        $phone = preg_replace('/[^0-9]/', '', $request->no_hp);
        if (strlen($phone) < 10 || strlen($phone) > 15) {
            $phone = '081234567890'; // Fallback jika nomor tidak valid
        }
        
        // Validasi nama (tidak boleh kosong, max 255 karakter)
        $firstName = trim($request->nama);
        if (empty($firstName)) {
            $firstName = 'Customer';
        }
        $firstName = substr($firstName, 0, 20);
        
        // Validasi email
        $email = filter_var($request->email, FILTER_VALIDATE_EMAIL);
        if (!$email) {
            throw new \Exception('Email tidak valid');
        }
        
        // Pastikan total harga sesuai dengan item details
        // Total item details harus sama dengan gross_amount
        $itemTotal = (int)$hargaSatuan * (int)$request->jumlah;
        if ($itemTotal != $totalHarga) {
            // Jika tidak sama, sesuaikan
            $totalHarga = $itemTotal;
            $reservasi->update(['Total_Harga' => $totalHarga]);
        }
        
        // Prepare payload sesuai dokumentasi resmi Midtrans
        // Referensi: https://github.com/Midtrans/midtrans-php
        // Format minimal yang valid untuk menghindari error 500
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int)$totalHarga, // Harus integer, dalam IDR
            ],
            'customer_details' => [
                'first_name' => $firstName,
                'last_name' => '',
                'email' => $email,
                'phone' => $phone,
            ],
            'item_details' => [
                [
                    'id' => $paketWisata ? (string)$paketWisata->ID_Paket : 'PAKET-1',
                    'price' => (int)$hargaSatuan, // Harus integer
                    'quantity' => (int)$request->jumlah, // Harus integer
                    'name' => substr($request->paket, 0, 50), // Max 50 karakter
                ],
            ],
        ];
        
        // Filter payment methods - Hapus Akulaku dan Kredivo
        // Daftar payment methods yang diizinkan (tanpa akulaku dan kredivo)
        $params['enabled_payments'] = [
            'credit_card',      // Kartu Kredit
            'bca_va',          // BCA Virtual Account
            'bni_va',          // BNI Virtual Account
            'bri_va',          // BRI Virtual Account
            'mandiri_va',      // Mandiri Virtual Account
            'permata_va',      // Permata Virtual Account
            'cimb_va',         // CIMB Virtual Account
            'gopay',           // GoPay
            'shopeepay',       // ShopeePay
            'qris',            // QRIS
            'indomaret',       // Indomaret
            'alfamart',        // Alfamart
            // 'akulaku',      // DIHAPUS - Tidak ditampilkan
            // 'kredivo',      // DIHAPUS - Tidak ditampilkan
        ];
        
        // JANGAN tambahkan currency jika tidak diperlukan
        // Midtrans default menggunakan IDR
        // $params['currency'] = 'IDR';
        
        // JANGAN tambahkan billing_address jika menyebabkan error
        // Hanya tambahkan jika benar-benar diperlukan
        // $params['customer_details']['billing_address'] = [...];
        
        // JANGAN tambahkan callbacks untuk localhost
        // Midtrans tidak menerima localhost/127.0.0.1 untuk callback URL
        // Ini akan menyebabkan error 500
        // $params['callbacks'] = [...];

        try {
            // Validate parameters
            // Midtrans minimum adalah Rp 10.000, tapi kita bisa menurunkan untuk testing
            // Atau berikan error message yang lebih jelas
            if ($totalHarga < 10000) {
                $errorMsg = 'Total pembayaran Anda adalah Rp ' . number_format($totalHarga, 0, ',', '.') . 
                           '. Minimum pembayaran adalah Rp 10.000. ' .
                           'Silakan tambahkan jumlah pengunjung atau pilih paket dengan harga lebih tinggi.';
                \Log::warning('Payment amount below minimum', [
                    'total_harga' => $totalHarga,
                    'minimum' => 10000
                ]);
                return back()->with('error', $errorMsg)->withInput();
            }
            
            // Validasi item details total harus sama dengan gross_amount
            $calculatedTotal = 0;
            foreach ($params['item_details'] as $item) {
                $calculatedTotal += (int)$item['price'] * (int)$item['quantity'];
            }
            
            if ($calculatedTotal != $params['transaction_details']['gross_amount']) {
                \Log::warning('Item total mismatch. Calculated: ' . $calculatedTotal . ', Gross: ' . $params['transaction_details']['gross_amount']);
                // Sesuaikan gross_amount dengan item total
                $params['transaction_details']['gross_amount'] = $calculatedTotal;
                $totalHarga = $calculatedTotal;
                $reservasi->update(['Total_Harga' => $totalHarga]);
            }

            // Log parameters for debugging
            \Log::info('=== Midtrans Request ===');
            \Log::info('Order ID: ' . $orderId);
            \Log::info('Gross Amount: ' . $params['transaction_details']['gross_amount']);
            \Log::info('Item Total: ' . $calculatedTotal);
            \Log::info('Server Key: ' . substr(Config::$serverKey, 0, 20) . '...');
            \Log::info('Is Production: false (FORCED SANDBOX)');
            \Log::info('Full Params: ' . json_encode($params, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            // Get Snap Token sesuai dokumentasi resmi
            // Referensi: https://github.com/Midtrans/midtrans-php
            // Menggunakan payload minimal untuk menghindari error 500
            try {
                $snapToken = Snap::getSnapToken($params);
                
                if (empty($snapToken)) {
                    throw new \Exception('Snap token tidak berhasil dibuat. Token kosong.');
                }
                
                \Log::info('Snap Token generated successfully: ' . substr($snapToken, 0, 50) . '...');
                \Log::info('Snap Token Length: ' . strlen($snapToken));
                \Log::info('Using minimal payload (no enabled_payments, no billing_address)');
                
            } catch (\Midtrans\Exception $e) {
                // Midtrans specific exception
                \Log::error('Midtrans Snap Exception: ' . $e->getMessage());
                \Log::error('Midtrans Exception Code: ' . $e->getCode());
                \Log::error('Midtrans Exception Trace: ' . $e->getTraceAsString());
                \Log::error('Params that caused error: ' . json_encode($params, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                
                $errorMessage = 'Gagal membuat snap token: ' . $e->getMessage();
                $errorMessage .= '. Pastikan Server Key dan Client Key sudah benar.';
                
                throw new \Exception($errorMessage);
            } catch (\Exception $e) {
                // General exception
                \Log::error('General Exception: ' . $e->getMessage());
                \Log::error('Exception Trace: ' . $e->getTraceAsString());
                throw $e;
            }

            // Validate snapToken before passing to view
            if (empty($snapToken) || strlen($snapToken) < 10) {
                \Log::error('Invalid snapToken passed to payment view', [
                    'token_length' => strlen($snapToken),
                    'token_preview' => substr($snapToken, 0, 50)
                ]);
                throw new \Exception('Snap token tidak valid. Token terlalu pendek atau kosong.');
            }
            
            \Log::info('Rendering payment view', [
                'reservasi_id' => $reservasi->ID_Reservasi,
                'snap_token_length' => strlen($snapToken),
                'client_key_set' => !empty(env('MIDTRANS_CLIENT_KEY'))
            ]);
            
            return view('payment', [
                'reservasi' => $reservasi,
                'snapToken' => $snapToken,
                'clientKey' => env('MIDTRANS_CLIENT_KEY'),
            ]);
        } catch (\Exception $e) {
            \Log::error('Midtrans Error: ' . $e->getMessage());
            \Log::error('Midtrans Trace: ' . $e->getTraceAsString());
            \Log::error('Midtrans Params: ' . json_encode($params, JSON_PRETTY_PRINT));
            
            $errorMessage = 'Gagal membuat transaksi pembayaran: ' . $e->getMessage();
            $errorMessage .= '<br><br>Pastikan:';
            $errorMessage .= '<br>1. Server Key dan Client Key sudah benar';
            $errorMessage .= '<br>2. Key cocok dengan environment (Sandbox/Production)';
            $errorMessage .= '<br>3. Payment methods sudah diaktifkan di Midtrans Dashboard';
            $errorMessage .= '<br>4. Akun Midtrans sudah fully activated';
            
            return back()->with('error', $errorMessage)->withInput();
        }
    }

    public function callback(Request $request)
    {
        // Handle Midtrans notification sesuai dokumentasi resmi
        // Referensi: https://github.com/Midtrans/midtrans-php
        try {
            $notification = new Notification();
            
            $orderId = $notification->order_id;
            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status;
            $paymentType = $notification->payment_type;
            
            \Log::info('Midtrans Callback Received');
            \Log::info('Order ID: ' . $orderId);
            \Log::info('Transaction Status: ' . $transactionStatus);
            \Log::info('Fraud Status: ' . $fraudStatus);
            \Log::info('Payment Type: ' . $paymentType);
            
            $reservasi = Reservasi::where('Midtrans_Order_ID', $orderId)->first();

            if (!$reservasi) {
                \Log::warning('Reservasi tidak ditemukan untuk Order ID: ' . $orderId);
                return response()->json(['message' => 'Reservasi tidak ditemukan'], 404);
            }

            // Update status reservasi berdasarkan transaction status
            // Referensi: https://docs.midtrans.com/docs/core-api-status-code
            // Status otomatis dari Midtrans callback, tidak bisa diubah manual oleh admin
            $statusReservasi = 'pending'; // Default lowercase untuk konsistensi
            
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'challenge') {
                    // Transaksi sedang dalam challenge (fraud check)
                    $statusReservasi = 'pending';
                } else if ($fraudStatus == 'accept') {
                    // Pembayaran berhasil
                    $statusReservasi = 'paid';
                }
            } else if ($transactionStatus == 'settlement') {
                // Pembayaran sudah diselesaikan (settled)
                $statusReservasi = 'paid';
            } else if ($transactionStatus == 'pending') {
                // Menunggu pembayaran
                $statusReservasi = 'pending';
            } else if ($transactionStatus == 'deny') {
                // Pembayaran ditolak
                $statusReservasi = 'cancelled';
            } else if ($transactionStatus == 'expire') {
                // Pembayaran kadaluarsa
                $statusReservasi = 'cancelled';
            } else if ($transactionStatus == 'cancel') {
                // Pembayaran dibatalkan
                $statusReservasi = 'cancelled';
            }

            $reservasi->update([
                'Status' => $statusReservasi,
                'Midtrans_Transaction_Status' => $transactionStatus,
                'Midtrans_Response' => json_encode($notification->getResponse()),
            ]);

            // Update atau buat record pembayaran
            Pembayaran::updateOrCreate(
                ['ID_Reservasi' => $reservasi->ID_Reservasi],
                [
                    'Tanggal_Pembayaran' => now(),
                    'Metode_Pembayaran' => $paymentType ?? 'Midtrans',
                    'Jumlah_Pembayaran' => $reservasi->Total_Harga,
                    'Status_Pembayaran' => $statusReservasi,
                ]
            );

            \Log::info('Callback processed successfully for Order ID: ' . $orderId);
            return response()->json(['message' => 'Callback processed'], 200);
            
        } catch (\Exception $e) {
            \Log::error('Callback Error: ' . $e->getMessage());
            \Log::error('Callback Trace: ' . $e->getTraceAsString());
            return response()->json(['message' => 'Callback error: ' . $e->getMessage()], 500);
        }
    }

    public function finish($id)
    {
        $reservasi = Reservasi::findOrFail($id);

        // Jika status sudah paid, langsung redirect ke success
        if (strtolower($reservasi->Status) == 'paid') {
            return redirect()->route('pembayaran.berhasil', ['id' => $reservasi->ID_Reservasi])
                ->with('reservasi', $reservasi);
        }

        // Jika ada Midtrans Order ID, cek status langsung dari Midtrans API
        // Ini penting karena callback mungkin belum diproses atau tidak sampai (localhost issue)
        if ($reservasi->Midtrans_Order_ID) {
            try {
                \Log::info('Checking transaction status from Midtrans API', [
                    'order_id' => $reservasi->Midtrans_Order_ID,
                    'current_status' => $reservasi->Status
                ]);

                // Get transaction status from Midtrans API
                $transactionStatus = Transaction::status($reservasi->Midtrans_Order_ID);
                
                \Log::info('Midtrans API Response', [
                    'order_id' => $transactionStatus->order_id ?? 'N/A',
                    'transaction_status' => $transactionStatus->transaction_status ?? 'N/A',
                    'fraud_status' => $transactionStatus->fraud_status ?? 'N/A',
                    'payment_type' => $transactionStatus->payment_type ?? 'N/A'
                ]);

                $midtransStatus = $transactionStatus->transaction_status ?? null;
                $fraudStatus = $transactionStatus->fraud_status ?? null;
                $paymentType = $transactionStatus->payment_type ?? 'Midtrans';

                // Update status reservasi berdasarkan transaction status dari API
                $statusReservasi = 'pending';
                
                if ($midtransStatus == 'capture') {
                    if ($fraudStatus == 'challenge') {
                        $statusReservasi = 'pending';
                    } else if ($fraudStatus == 'accept') {
                        $statusReservasi = 'paid';
                    }
                } else if ($midtransStatus == 'settlement') {
                    $statusReservasi = 'paid';
                } else if ($midtransStatus == 'pending') {
                    $statusReservasi = 'pending';
                } else if ($midtransStatus == 'deny') {
                    $statusReservasi = 'cancelled';
                } else if ($midtransStatus == 'expire') {
                    $statusReservasi = 'cancelled';
                } else if ($midtransStatus == 'cancel') {
                    $statusReservasi = 'cancelled';
                }

                // Update reservasi dengan status terbaru dari Midtrans
                $reservasi->update([
                    'Status' => $statusReservasi,
                    'Midtrans_Transaction_Status' => $midtransStatus,
                    'Midtrans_Response' => json_encode($transactionStatus),
                ]);

                // Update atau buat record pembayaran
                Pembayaran::updateOrCreate(
                    ['ID_Reservasi' => $reservasi->ID_Reservasi],
                    [
                        'Tanggal_Pembayaran' => now(),
                        'Metode_Pembayaran' => $paymentType,
                        'Jumlah_Pembayaran' => $reservasi->Total_Harga,
                        'Status_Pembayaran' => $statusReservasi,
                    ]
                );

                \Log::info('Transaction status updated from Midtrans API', [
                    'order_id' => $reservasi->Midtrans_Order_ID,
                    'new_status' => $statusReservasi,
                    'midtrans_status' => $midtransStatus
                ]);

                // Jika status sudah paid, redirect ke success
                if ($statusReservasi == 'paid') {
                    return redirect()->route('pembayaran.berhasil', ['id' => $reservasi->ID_Reservasi])
                        ->with('reservasi', $reservasi);
                }

            } catch (\Exception $e) {
                \Log::error('Error checking transaction status from Midtrans API', [
                    'order_id' => $reservasi->Midtrans_Order_ID,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                // Continue dengan pengecekan status database jika API error
            }
        }

        // Refresh reservasi dari database untuk mendapatkan status terbaru
        $reservasi->refresh();

        // Cek lagi status setelah refresh
        if (strtolower($reservasi->Status) == 'paid') {
            return redirect()->route('pembayaran.berhasil', ['id' => $reservasi->ID_Reservasi])
                ->with('reservasi', $reservasi);
        }

        // Jika masih pending, tampilkan pesan yang lebih informatif
        $paketNama = 'Paket Reguler';
        if ($reservasi->paketWisata) {
            $paketNama = $reservasi->paketWisata->Nama_Paket;
        }
        
        // Tampilkan pesan berdasarkan status Midtrans jika ada
        $midtransStatusMsg = '';
        if ($reservasi->Midtrans_Transaction_Status) {
            $midtransStatusMsg = ' Status Midtrans: ' . $reservasi->Midtrans_Transaction_Status . '.';
        }
        
        return redirect()->route('reservasi.form', ['paket' => $paketNama])
            ->with('error', 'Pembayaran belum selesai. Silakan tunggu beberapa saat atau cek status pembayaran Anda.' . $midtransStatusMsg);
    }

    public function invoice($id)
    {
        $reservasi = Reservasi::with(['customer', 'paketWisata', 'pembayaran'])->findOrFail($id);

        // Pastikan reservasi sudah dibayar
        if (strtolower($reservasi->Status) != 'paid') {
            return redirect()->route('pembayaran.berhasil')
                ->with('error', 'Invoice hanya tersedia untuk reservasi yang sudah dibayar.');
        }

        return view('invoice', compact('reservasi'));
    }

    public function downloadInvoice($id)
    {
        $reservasi = Reservasi::with(['customer', 'paketWisata', 'pembayaran'])->findOrFail($id);

        // Pastikan reservasi sudah dibayar
        if (strtolower($reservasi->Status) != 'paid') {
            return redirect()->route('pembayaran.berhasil')
                ->with('error', 'Invoice hanya tersedia untuk reservasi yang sudah dibayar.');
        }

        // Return view dengan header untuk print/download
        return view('invoice', compact('reservasi'));
    }
}
