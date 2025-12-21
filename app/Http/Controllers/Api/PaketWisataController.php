<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaketWisata;
use App\Models\Reservasi;
use App\Models\Ulasan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * @OA\Tag(
 *     name="Public - Paket Wisata",
 *     description="Public endpoints for tour packages"
 * )
 * @OA\Tag(
 *     name="Admin - Paket Wisata",
 *     description="Admin endpoints for managing tour packages"
 * )
 */
class PaketWisataController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/paket-wisata",
     *     tags={"Public - Paket Wisata"},
     *     summary="List all active tour packages",
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search by package name or location",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="status",
     *         in="query",
     *         description="Filter by status",
     *         required=false,
     *         @OA\Schema(type="string", enum={"Aktif", "Nonaktif"})
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of tour packages",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     *     )
     * 
     * @OA\Get(
     *     path="/api/admin/paket-wisata",
     *     tags={"Admin - Paket Wisata"},
     *     summary="List all tour packages (Admin)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search by package name or location",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="status",
     *         in="query",
     *         description="Filter by status",
     *         required=false,
     *         @OA\Schema(type="string", enum={"Aktif", "Nonaktif"})
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of tour packages",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = PaketWisata::query();

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Nama_Paket', 'LIKE', "%{$search}%")
                  ->orWhere('Lokasi', 'LIKE', "%{$search}%");
            });
        }

        // Status filter
        if ($request->has('status')) {
            $query->where('Status', $request->status);
        }

        $paketWisata = $query->orderBy('ID_Paket', 'desc')->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'data' => $paketWisata
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/admin/paket-wisata",
     *     tags={"Admin - Paket Wisata"},
     *     summary="Create new tour package",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"Nama_Paket","Deskripsi_Paket","Harga_Tiket","Status"},
     *                 @OA\Property(property="Nama_Paket", type="string", example="Paket Prewedding"),
     *                 @OA\Property(property="Deskripsi_Paket", type="string", example="Paket lengkap untuk foto prewedding"),
     *                 @OA\Property(property="Deskripsi_Singkat", type="string", example="Paket prewedding dengan berbagai fasilitas"),
     *                 @OA\Property(property="Harga_Tiket", type="integer", example=250000),
     *                 @OA\Property(property="Gambar_Card", type="string", format="binary"),
     *                 @OA\Property(property="Fasilitas", type="string", example="Parkir\nToilet\nMushola"),
     *                 @OA\Property(property="Aktivitas", type="string", example="Foto\nFeeding\nTrekking"),
     *                 @OA\Property(property="FAQ", type="string", example="Q: Apakah bisa bawa kamera?|A: Bisa"),
     *                 @OA\Property(property="Status", type="string", enum={"Aktif", "Nonaktif"}, example="Aktif"),
     *                 @OA\Property(property="Galeri_Files[]", type="array", @OA\Items(type="string", format="binary"))
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Package created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Nama_Paket' => 'required|string|max:255',
            'Deskripsi_Paket' => 'required|string',
            'Deskripsi_Singkat' => 'nullable|string|max:500',
            'Harga_Tiket' => 'required|integer|min:0',
            'Gambar_Card' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'Fasilitas' => 'nullable|string',
            'Aktivitas' => 'nullable|string',
            'Galeri_Files' => 'nullable|array',
            'Galeri_Files.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'FAQ' => 'nullable|string',
            'Status' => 'required|in:Aktif,Nonaktif',
        ]);

        try {
            // Handle file uploads
            if ($request->hasFile('Gambar_Card')) {
                $validated['Gambar_Card'] = $request->file('Gambar_Card')->store('paket-wisata', 'public');
            }

            // Generate slug
            $validated['Slug'] = Str::slug($validated['Nama_Paket']);

            // Parse JSON fields
            $validated['Fasilitas'] = $this->parseJsonField($request->Fasilitas, 'simple');
            $validated['Aktivitas'] = $this->parseJsonField($request->Aktivitas, 'simple');
            
            // Handle Galeri
            $galeriFiles = [];
            if ($request->hasFile('Galeri_Files')) {
                $files = $request->file('Galeri_Files');
                if (count($files) > 10) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Maksimal 10 gambar untuk galeri.'
                    ], 422);
                }
                foreach ($files as $file) {
                    $path = $file->store('paket-wisata/galeri', 'public');
                    $galeriFiles[] = $path;
                }
            }
            $validated['Galeri'] = !empty($galeriFiles) ? $galeriFiles : null;
            
            $validated['FAQ'] = $this->parseJsonField($request->FAQ, 'faq');

            // Set lokasi otomatis
            $validated['Lokasi'] = 'Hutan Tumiyang, Kec. Pekuncen, Kabupaten Banyumas, Jawa Tengah';

            // Set admin ID from authenticated user
            $validated['ID_Admin'] = auth('admin')->id() ?? auth()->id();

            $paket = PaketWisata::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Paket wisata berhasil ditambahkan.',
                'data' => $paket
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan paket wisata: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/paket-wisata/{id}",
     *     tags={"Public - Paket Wisata"},
     *     summary="Get tour package details",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Package details",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Package not found")
     *     )
     * 
     * @OA\Get(
     *     path="/api/admin/paket-wisata/{id}",
     *     tags={"Admin - Paket Wisata"},
     *     summary="Get tour package details (Admin)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Package details",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Package not found")
     * )
     */
    public function show($id)
    {
        $paket = PaketWisata::find($id);

        if (!$paket) {
            return response()->json([
                'success' => false,
                'message' => 'Paket wisata tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $paket
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/admin/paket-wisata/{id}",
     *     tags={"Admin - Paket Wisata"},
     *     summary="Update tour package",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"Nama_Paket","Deskripsi_Paket","Harga_Tiket","Status"},
     *                 @OA\Property(property="Nama_Paket", type="string"),
     *                 @OA\Property(property="Deskripsi_Paket", type="string"),
     *                 @OA\Property(property="Deskripsi_Singkat", type="string"),
     *                 @OA\Property(property="Harga_Tiket", type="integer"),
     *                 @OA\Property(property="Gambar_Card", type="string", format="binary"),
     *                 @OA\Property(property="Fasilitas", type="string"),
     *                 @OA\Property(property="Aktivitas", type="string"),
     *                 @OA\Property(property="FAQ", type="string"),
     *                 @OA\Property(property="Status", type="string", enum={"Aktif", "Nonaktif"}),
     *                 @OA\Property(property="Galeri_Files[]", type="array", @OA\Items(type="string", format="binary")),
     *                 @OA\Property(property="removed_galeri", type="string", example="[]")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Package updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
    /**
     * Parse multipart/form-data from raw input for PUT requests
     */
    private function parseMultipartFormData($rawInput, $contentType)
    {
        $data = [];
        
        // Extract boundary from Content-Type header
        if (preg_match('/boundary=([^;]+)/i', $contentType, $matches)) {
            $boundary = trim($matches[1], '"');
        } else {
            return $data;
        }
        
        // Split by boundary
        $parts = explode('--' . $boundary, $rawInput);
        
        foreach ($parts as $part) {
            // Skip empty parts and closing boundary
            $part = trim($part);
            if ($part === '' || $part === '--') {
                continue;
            }
            
            // Find Content-Disposition header
            if (preg_match('/Content-Disposition:\s*form-data;\s*name="([^"]+)"(?:;\s*filename="([^"]+)")?/i', $part, $matches)) {
                $fieldName = $matches[1];
                
                // Skip file fields for now (we'll handle them separately)
                if (isset($matches[2]) && $matches[2] !== '') {
                    continue;
                }
                
                // Extract value (everything after the first double CRLF)
                $headerEnd = strpos($part, "\r\n\r\n");
                if ($headerEnd !== false) {
                    $value = substr($part, $headerEnd + 4);
                    // Remove trailing CRLF if present
                    $value = rtrim($value, "\r\n");
                    $data[$fieldName] = $value;
                }
            }
        }
        
        return $data;
    }

    public function update(Request $request, $id)
    {
        $paket = PaketWisata::findOrFail($id);

        // Laravel doesn't parse multipart/form-data for PUT requests
        // We need to parse it manually from raw input
        $data = [];
        
        // Try reading from $_POST first (works for POST requests)
        if (!empty($_POST)) {
            $data = $_POST;
        } else {
            // For PUT requests, parse from raw input
            $contentType = $request->header('Content-Type', '');
            if (strpos($contentType, 'multipart/form-data') !== false) {
                $rawInput = file_get_contents('php://input');
                $data = $this->parseMultipartFormData($rawInput, $contentType);
            }
        }
        
        // Also try reading from input() as fallback
        $inputFields = ['Nama_Paket', 'Deskripsi_Paket', 'Deskripsi_Singkat', 'Harga_Tiket', 
                       'Fasilitas', 'Aktivitas', 'FAQ', 'Status', 'removed_galeri'];
        
        foreach ($inputFields as $field) {
            $value = $request->input($field);
            if ($value !== null && $value !== '') {
                $data[$field] = $value;
            } elseif (!isset($data[$field]) && isset($_POST[$field])) {
                $data[$field] = $_POST[$field];
            }
        }
        
        // Handle Harga_Tiket conversion
        if (isset($data['Harga_Tiket'])) {
            $data['Harga_Tiket'] = (int) $data['Harga_Tiket'];
        }
        
        // Merge the data back to request for validation
        $request->merge($data);

        // Validate using Validator directly with merged data
        $validator = Validator::make($data, [
            'Nama_Paket' => 'required|string|max:255',
            'Deskripsi_Paket' => 'required|string',
            'Deskripsi_Singkat' => 'nullable|string|max:500',
            'Harga_Tiket' => 'required|integer|min:1',
            'Gambar_Card' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'Fasilitas' => 'nullable|string',
            'Aktivitas' => 'nullable|string',
            'Galeri_Files' => 'nullable|array',
            'Galeri_Files.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'FAQ' => 'nullable|string',
            'Status' => 'required|in:Aktif,Nonaktif',
            'removed_galeri' => 'nullable|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
                'debug' => [
                    'post_data' => $_POST,
                    'parsed_data' => $data,
                    'request_all' => $request->all(),
                    'content_type' => $request->header('Content-Type'),
                    'method' => $request->method(),
                ]
            ], 422);
        }
        
        $validated = $validator->validated();
        
        // Trim string values to remove whitespace
        $validated['Nama_Paket'] = trim($validated['Nama_Paket']);
        $validated['Deskripsi_Paket'] = trim($validated['Deskripsi_Paket']);
        if (isset($validated['Deskripsi_Singkat']) && !empty($validated['Deskripsi_Singkat'])) {
            $validated['Deskripsi_Singkat'] = trim($validated['Deskripsi_Singkat']);
        }

        try {
            // Handle file uploads
            if ($request->hasFile('Gambar_Card')) {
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
            
            // Handle Galeri
            $existingGaleri = is_array($paket->Galeri) ? $paket->Galeri : [];
            
            // Convert URL to path if needed
            $existingGaleri = array_map(function($item) {
                if (strpos($item, '/storage/') === 0) {
                    return str_replace('/storage/', '', $item);
                }
                if (strpos($item, 'http') === 0) {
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
                $removedPath = $removedItem;
                if (strpos($removedItem, '/storage/') === 0) {
                    $removedPath = str_replace('/storage/', '', $removedItem);
                } elseif (strpos($removedItem, 'http') === 0) {
                    $parsed = parse_url($removedItem);
                    if (isset($parsed['path'])) {
                        $removedPath = str_replace('/storage/', '', $parsed['path']);
                    }
                }
                
                if ($removedPath && $removedPath !== $removedItem) {
                    Storage::disk('public')->delete($removedPath);
                }
                
                $existingGaleri = array_filter($existingGaleri, function($item) use ($removedItem, $removedPath) {
                    $currentPath = $item;
                    if (strpos($item, '/storage/') === 0) {
                        $currentPath = str_replace('/storage/', '', $item);
                    }
                    return $currentPath !== $removedPath && $item !== $removedItem;
                });
            }
            $existingGaleri = array_values($existingGaleri);
            
            // Add new uploaded files
            $galeriFiles = [];
            if ($request->hasFile('Galeri_Files')) {
                $files = $request->file('Galeri_Files');
                $totalGaleri = count($existingGaleri) + count($files);
                if ($totalGaleri > 10) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Total gambar galeri tidak boleh lebih dari 10.'
                    ], 422);
                }
                foreach ($files as $file) {
                    $path = $file->store('paket-wisata/galeri', 'public');
                    $galeriFiles[] = $path;
                }
            }
            
            $validated['Galeri'] = array_merge($existingGaleri, $galeriFiles);
            $validated['Galeri'] = !empty($validated['Galeri']) ? $validated['Galeri'] : null;
            
            $validated['FAQ'] = $this->parseJsonField($request->FAQ, 'faq');

            // Set lokasi otomatis
            $validated['Lokasi'] = 'Hutan Tumiyang, Kec. Pekuncen, Kabupaten Banyumas, Jawa Tengah';

            $paket->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Paket wisata berhasil diperbarui.',
                'data' => $paket->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui paket wisata: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/admin/paket-wisata/{id}",
     *     tags={"Admin - Paket Wisata"},
     *     summary="Delete tour package",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Package deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Package not found")
     * )
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $paket = PaketWisata::findOrFail($id);

            // Delete related ulasan first (if any)
            $ulasanCount = Ulasan::where('ID_Paket', $id)->count();
            if ($ulasanCount > 0) {
                Ulasan::where('ID_Paket', $id)->delete();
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
                    }
                    // Then delete the reservasi
                    $reservasi->delete();
                }
            }

            // Delete images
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
                if ($cardPath && Storage::disk('public')->exists($cardPath)) {
                    Storage::disk('public')->delete($cardPath);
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
                    if ($galeriPath && Storage::disk('public')->exists($galeriPath)) {
                        Storage::disk('public')->delete($galeriPath);
                    }
                }
            }

            // Delete the paket record
            $paket->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Paket wisata berhasil dihapus.' . 
                    ($reservasiCount > 0 ? " ($reservasiCount reservasi dan $ulasanCount ulasan terkait juga dihapus.)" : '')
            ]);

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            // Handle foreign key constraint errors
            if ($e->getCode() == 23000) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus paket wisata: Paket ini masih digunakan dalam reservasi atau ulasan. Silakan hapus data terkait terlebih dahulu.'
                ], 409);
            }
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus paket wisata: ' . $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus paket wisata: ' . $e->getMessage()
            ], 500);
        }
    }

    private function parseJsonField($value, $type = 'simple')
    {
        if (empty($value)) {
            return null;
        }

        // Try to decode if it's already JSON
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        // Parse from text format
        if (is_string($value)) {
            $lines = array_filter(array_map('trim', explode("\n", $value)));
            
            if ($type === 'faq') {
                $faq = [];
                foreach ($lines as $line) {
                    if (strpos($line, '|') !== false) {
                        [$pertanyaan, $jawaban] = explode('|', $line, 2);
                        $faq[] = [
                            'pertanyaan' => trim($pertanyaan),
                            'jawaban' => trim($jawaban)
                        ];
                    }
                }
                return !empty($faq) ? $faq : null;
            } else {
                return !empty($lines) ? array_values($lines) : null;
            }
        }

        return is_array($value) ? $value : null;
    }
}
