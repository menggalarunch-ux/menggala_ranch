<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketWisata;
use App\Models\Reservasi;
use App\Models\Ulasan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaketWisataController extends Controller
{
    public function index(Request $request)
    {
        $query = PaketWisata::query();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Nama_Paket', 'LIKE', "%{$search}%")
                  ->orWhere('Lokasi', 'LIKE', "%{$search}%");
            });
        }

        // Pagination
        $perPage = 10;
        $total = $query->count();
        $currentPage = $request->get('page', 1);
        $totalPages = ceil($total / $perPage);

        $paketWisata = $query->orderBy('ID_Paket', 'desc')
                            ->skip(($currentPage - 1) * $perPage)
                            ->take($perPage)
                            ->get();

        return view('admin-kelola-paket', [
            'paketWisata' => $paketWisata,
            'currentPage' => (int)$currentPage,
            'totalPages' => $totalPages,
            'total' => $total,
            'perPage' => $perPage,
            'search' => $request->get('search', ''),
        ]);
    }

    public function create()
    {
        return view('admin-form-paket', ['paket' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Nama_Paket' => 'required|string|max:255',
            'Lokasi' => 'required|string|max:255',
            'Deskripsi_Paket' => 'required|string',
            'Deskripsi_Singkat' => 'nullable|string|max:500',
            'Harga_Tiket' => 'required|integer|min:0',
            'Durasi_Kunjungan' => 'nullable|string|max:50',
            'Gambar_Card' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'Fasilitas' => 'nullable|string',
            'Aktivitas' => 'nullable|string',
            'Galeri_Files' => 'nullable|array',
            'Galeri_Files.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'Status' => 'required|in:Aktif,Nonaktif',
        ]);

        // Handle file uploads
        if ($request->hasFile('Gambar_Card')) {
            $validated['Gambar_Card'] = $request->file('Gambar_Card')->store('paket-wisata', 'public');
        }

        // Generate slug
        $validated['Slug'] = Str::slug($validated['Nama_Paket']);

        // Parse JSON fields
        $validated['Fasilitas'] = $this->parseJsonField($request->Fasilitas, 'simple');
        $validated['Aktivitas'] = $this->parseJsonField($request->Aktivitas, 'simple');
        
        // Handle Galeri: only from uploaded files (local)
        $galeriFiles = [];
        if ($request->hasFile('Galeri_Files')) {
            foreach ($request->file('Galeri_Files') as $file) {
                $path = $file->store('paket-wisata/galeri', 'public');
                $galeriFiles[] = Storage::url($path);
            }
        }
        $validated['Galeri'] = !empty($galeriFiles) ? $galeriFiles : null;
        
        // Set FAQ default untuk semua paket
        $validated['FAQ'] = $this->getDefaultFAQ();

        // Set lokasi otomatis
        $validated['Lokasi'] = 'Hutan Tumiyang, Kec. Pekuncen, Kabupaten Banyumas, Jawa Tengah';

        // Set admin ID from session
        $validated['ID_Admin'] = session('user_id');

        $paket = PaketWisata::create($validated);
        
        // Log setelah create untuk memastikan FAQ tersimpan
        Log::info('Paket created with FAQ', [
            'paket_id' => $paket->ID_Paket,
            'faq_after_create' => $paket->FAQ,
            'faq_type' => gettype($paket->FAQ)
        ]);

        return redirect()->route('admin.kelola-paket')->with('success', 'Paket wisata berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $paket = PaketWisata::findOrFail($id);
        return view('admin-form-paket', ['paket' => $paket]);
    }

    public function update(Request $request, $id)
    {
        $paket = PaketWisata::findOrFail($id);

        $validated = $request->validate([
            'Nama_Paket' => 'required|string|max:255',
            'Deskripsi_Paket' => 'required|string',
            'Deskripsi_Singkat' => 'nullable|string|max:500',
            'Harga_Tiket' => 'required|integer|min:0',
            'Durasi_Kunjungan' => 'nullable|string|max:50',
            'Gambar_Card' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'Fasilitas' => 'nullable|string',
            'Aktivitas' => 'nullable|string',
            'Galeri_Files' => 'nullable|array',
            'Galeri_Files.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'Status' => 'required|in:Aktif,Nonaktif',
        ]);

        // Handle file uploads
        if ($request->hasFile('Gambar_Card')) {
            // Delete old image
            if ($paket->Gambar_Card) {
                Storage::disk('public')->delete($paket->Gambar_Card);
            }
            $validated['Gambar_Card'] = $request->file('Gambar_Card')->store('paket-wisata', 'public');
        }

        // Generate slug
        $validated['Slug'] = Str::slug($validated['Nama_Paket']);

        // Parse JSON fields
        $validated['Fasilitas'] = $this->parseJsonField($request->Fasilitas, 'simple');
        $validated['Aktivitas'] = $this->parseJsonField($request->Aktivitas, 'simple');
        
        // Handle Galeri: only from uploaded files (local)
        $existingGaleri = is_array($paket->Galeri) ? $paket->Galeri : [];
        
        // Convert URL to path if needed (for backward compatibility)
        $existingGaleri = array_map(function($item) {
            if (strpos($item, '/storage/') === 0) {
                return str_replace('/storage/', '', $item);
            }
            if (strpos($item, 'http') === 0) {
                // Extract path from full URL
                $parsed = parse_url($item);
                if (isset($parsed['path'])) {
                    return str_replace('/storage/', '', $parsed['path']);
                }
            }
            return $item;
        }, $existingGaleri);
        
        // Remove deleted images
        $removedGaleri = json_decode($request->removed_galeri ?? '[]', true) ?? [];
        foreach ($removedGaleri as $removedItem) {
            // Handle both URL and path format
            $removedPath = $removedItem;
            if (strpos($removedItem, '/storage/') === 0) {
                $removedPath = str_replace('/storage/', '', $removedItem);
            } elseif (strpos($removedItem, 'http') === 0) {
                $parsed = parse_url($removedItem);
                if (isset($parsed['path'])) {
                    $removedPath = str_replace('/storage/', '', $parsed['path']);
                }
            }
            
            // Delete file from storage
            if ($removedPath && $removedPath !== $removedItem) {
                Storage::disk('public')->delete($removedPath);
            }
            
            // Remove from existing array
            $existingGaleri = array_filter($existingGaleri, function($item) use ($removedItem, $removedPath) {
                $currentPath = $item;
                if (strpos($item, '/storage/') === 0) {
                    $currentPath = str_replace('/storage/', '', $item);
                }
                return $currentPath !== $removedPath && $item !== $removedItem;
            });
        }
        $existingGaleri = array_values($existingGaleri); // Re-index array
        
        // Add new uploaded files - max 10 images
        $galeriFiles = [];
        if ($request->hasFile('Galeri_Files')) {
            $files = $request->file('Galeri_Files');
            $totalGaleri = count($existingGaleri) + count($files);
            if ($totalGaleri > 10) {
                return redirect()->back()->withInput()->withErrors(['Galeri_Files' => 'Total gambar galeri tidak boleh lebih dari 10.']);
            }
            foreach ($files as $file) {
                $path = $file->store('paket-wisata/galeri', 'public');
                // Simpan path relatif, bukan URL lengkap
                $galeriFiles[] = $path;
            }
        }
        
        // Combine existing and new files
        $validated['Galeri'] = array_merge($existingGaleri, $galeriFiles);
        $validated['Galeri'] = !empty($validated['Galeri']) ? $validated['Galeri'] : null;
        
        // Set FAQ default untuk semua paket
        $validated['FAQ'] = $this->getDefaultFAQ();

        // Set lokasi otomatis
        $validated['Lokasi'] = 'Hutan Tumiyang, Kec. Pekuncen, Kabupaten Banyumas, Jawa Tengah';

        $paket->update($validated);

        return redirect()->route('admin.kelola-paket')->with('success', 'Paket wisata berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $paket = PaketWisata::findOrFail($id);
            
            Log::info('Deleting paket wisata', ['id' => $id, 'nama' => $paket->Nama_Paket]);
            
            // Normalize and delete card image
            if ($paket->Gambar_Card) {
                $cardPath = $paket->Gambar_Card;
                // Handle URL format (convert to path)
                if (strpos($cardPath, '/storage/') === 0) {
                    $cardPath = str_replace('/storage/', '', $cardPath);
                } elseif (strpos($cardPath, 'http') === 0) {
                    $parsed = parse_url($cardPath);
                    if (isset($parsed['path'])) {
                        $cardPath = str_replace('/storage/', '', $parsed['path']);
                    }
                }
                // Delete file if it exists
                if ($cardPath && Storage::disk('public')->exists($cardPath)) {
                    Storage::disk('public')->delete($cardPath);
                    Log::info('Deleted card image', ['path' => $cardPath]);
                }
            }
            
            // Delete galeri images
            if (is_array($paket->Galeri) && !empty($paket->Galeri)) {
                foreach ($paket->Galeri as $gambar) {
                    $galeriPath = $gambar;
                    // Handle URL format (convert to path)
                    if (strpos($gambar, '/storage/') === 0) {
                        $galeriPath = str_replace('/storage/', '', $gambar);
                    } elseif (strpos($gambar, 'http') === 0) {
                        $parsed = parse_url($gambar);
                        if (isset($parsed['path'])) {
                            $galeriPath = str_replace('/storage/', '', $parsed['path']);
                        }
                    }
                    // Delete file if it exists
                    if ($galeriPath && Storage::disk('public')->exists($galeriPath)) {
                        Storage::disk('public')->delete($galeriPath);
                        Log::info('Deleted galeri image', ['path' => $galeriPath]);
                    }
                }
            }
            
            // Delete related ulasan first (if any)
            $ulasanCount = Ulasan::where('ID_Paket', $id)->count();
            if ($ulasanCount > 0) {
                Ulasan::where('ID_Paket', $id)->delete();
                Log::info('Deleted related ulasan', ['count' => $ulasanCount]);
            }
            
            // Delete related reservasi and their pembayaran first (if any)
            $reservasiList = Reservasi::where('ID_Paket', $id)->get();
            $reservasiCount = $reservasiList->count();
            if ($reservasiCount > 0) {
                foreach ($reservasiList as $reservasi) {
                    // Delete pembayaran related to this reservasi first
                    $pembayaranCount = Pembayaran::where('ID_Reservasi', $reservasi->ID_Reservasi)->count();
                    if ($pembayaranCount > 0) {
                        Pembayaran::where('ID_Reservasi', $reservasi->ID_Reservasi)->delete();
                        Log::info('Deleted related pembayaran', [
                            'reservasi_id' => $reservasi->ID_Reservasi,
                            'count' => $pembayaranCount
                        ]);
                    }
                    // Then delete the reservasi
                    $reservasi->delete();
                }
                Log::info('Deleted related reservasi', ['count' => $reservasiCount]);
            }
            
            // Delete the paket record
            $paket->delete();
            Log::info('Deleted paket wisata successfully', ['id' => $id]);
            
            DB::commit();
            return redirect()->route('admin.kelola-paket')->with('success', 'Paket wisata berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            Log::error('Database error deleting paket wisata', [
                'id' => $id,
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ]);
            // Handle foreign key constraint errors
            if ($e->getCode() == 23000) {
                return redirect()->route('admin.kelola-paket')->with('error', 'Gagal menghapus paket wisata: Paket ini masih digunakan dalam reservasi atau ulasan. Hapus data terkait terlebih dahulu.');
            }
            return redirect()->route('admin.kelola-paket')->with('error', 'Gagal menghapus paket wisata: ' . $e->getMessage());
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting paket wisata', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('admin.kelola-paket')->with('error', 'Gagal menghapus paket wisata: ' . $e->getMessage());
        }
    }

    private function parseJsonField($value, $type = 'simple')
    {
        if (empty($value)) {
            return null;
        }

        // Try to decode if it's already JSON
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }

        // If it's a newline-separated string, convert to array
        if (is_string($value)) {
            $lines = array_filter(array_map('trim', explode("\n", $value)));
            
            if (empty($lines)) {
                return null;
            }

            // For testimoni: format is "Nama|Komentar"
            if ($type === 'testimoni') {
                $result = [];
                foreach ($lines as $line) {
                    $parts = explode('|', $line, 2);
                    if (count($parts) === 2) {
                        $result[] = [
                            'nama' => trim($parts[0]),
                            'komentar' => trim($parts[1])
                        ];
                    }
                }
                return !empty($result) ? $result : null;
            }

            // For FAQ: format is "Pertanyaan|Jawaban"
            if ($type === 'faq') {
                $result = [];
                foreach ($lines as $line) {
                    $parts = explode('|', $line, 2);
                    if (count($parts) === 2) {
                        $result[] = [
                            'pertanyaan' => trim($parts[0]),
                            'jawaban' => trim($parts[1])
                        ];
                    }
                }
                return !empty($result) ? $result : null;
            }

            // For simple arrays (Fasilitas, Aktivitas, Galeri)
            return $lines;
        }

        return null;
    }

    /**
     * Get default FAQ for all packages
     */
    private function getDefaultFAQ()
    {
        return [
            [
                'pertanyaan' => 'Apakah perlu booking terlebih dahulu?',
                'jawaban' => 'Ya, sangat disarankan untuk melakukan booking terlebih dahulu agar mendapatkan jadwal terbaik dan area tidak bentrok dengan pengunjung lain.'
            ],
            [
                'pertanyaan' => 'Bagaimana cara melakukan reservasi?',
                'jawaban' => 'Anda dapat melakukan reservasi melalui website kami dengan mengisi form reservasi yang tersedia. Setelah itu, Anda akan menerima konfirmasi melalui email atau WhatsApp.'
            ],
            [
                'pertanyaan' => 'Apa saja yang perlu dibawa saat kunjungan?',
                'jawaban' => 'Disarankan untuk membawa pakaian yang nyaman, sepatu yang sesuai untuk aktivitas outdoor, kamera atau smartphone untuk dokumentasi, dan persediaan air minum.'
            ],
            [
                'pertanyaan' => 'Apakah ada fasilitas parkir?',
                'jawaban' => 'Ya, tersedia area parkir yang luas dan aman untuk kendaraan roda dua maupun roda empat.'
            ]
        ];
    }
}

