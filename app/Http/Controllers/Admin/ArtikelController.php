<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ArtikelController extends Controller
{
    /**
     * Display a listing of articles
     */
    public function index(Request $request)
    {
        $query = Artikel::with('admin');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Judul_Artikel', 'LIKE', "%{$search}%")
                  ->orWhere('Nama_Event', 'LIKE', "%{$search}%")
                  ->orWhere('Kategori', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('Status', $request->status);
        }

        // Filter by event status
        if ($request->has('status_event') && $request->status_event !== 'all') {
            $query->where('Status_Event', $request->status_event);
        }

        // Filter by sudah dilakukan
        if ($request->has('sudah_dilakukan') && $request->sudah_dilakukan !== 'all') {
            $query->where('Apakah_Sudah_Dilakukan', $request->sudah_dilakukan === 'true');
        }

        // Pagination
        $perPage = 10;
        $total = $query->count();
        $currentPage = $request->get('page', 1);
        $totalPages = ceil($total / $perPage);

        $artikel = $query->orderBy('Tanggal_Dibuat', 'desc')
                        ->skip(($currentPage - 1) * $perPage)
                        ->take($perPage)
                        ->get();

        // Get current admin
        $currentAdmin = Admin::find(session('user_id'));

        return view('admin-kelola-artikel', [
            'artikel' => $artikel,
            'currentPage' => (int)$currentPage,
            'totalPages' => $totalPages,
            'total' => $total,
            'perPage' => $perPage,
            'search' => $request->get('search', ''),
            'statusFilter' => $request->get('status', 'all'),
            'statusEventFilter' => $request->get('status_event', 'all'),
            'sudahDilakukanFilter' => $request->get('sudah_dilakukan', 'all'),
            'currentAdmin' => $currentAdmin,
        ]);
    }

    /**
     * Show the form for creating a new article
     */
    public function create()
    {
        return view('admin-form-artikel', ['artikel' => null]);
    }

    /**
     * Store a newly created article
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Judul_Artikel' => 'required|string|max:255',
            'Deskripsi_Singkat' => 'nullable|string',
            'Isi_Artikel' => 'required|string',
            'Gambar_Utama' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'Galeri_Gambar.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'Nama_Event' => 'nullable|string|max:255',
            'Tanggal_Event' => 'nullable|date',
            'Waktu_Event' => 'nullable',
            'Lokasi_Event' => 'nullable|string|max:255',
            'Status_Event' => 'required|in:Akan Datang,Selesai',
            'Apakah_Sudah_Dilakukan' => 'boolean',
            'Kategori' => 'nullable|string|max:100',
            'Status' => 'required|in:Draft,Published',
        ]);

        // Generate slug
        $slug = Artikel::generateSlug($validated['Judul_Artikel']);

        // Handle gambar utama
        $gambarUtama = null;
        if ($request->hasFile('Gambar_Utama')) {
            $gambarUtama = $request->file('Gambar_Utama')->store('artikel/' . $slug, 'public');
        }

        // Handle galeri gambar (maksimal 5)
        $galeriGambar = [];
        if ($request->hasFile('Galeri_Gambar')) {
            $files = $request->file('Galeri_Gambar');
            $count = 0;
            foreach ($files as $file) {
                if ($count >= 5) break; // Maksimal 5 gambar
                $galeriGambar[] = $file->store('artikel/' . $slug, 'public');
                $count++;
            }
        }

        // Set tanggal publish jika status Published
        $tanggalPublish = null;
        if ($validated['Status'] === 'Published') {
            $tanggalPublish = now();
        }

        $artikel = Artikel::create([
            'ID_Admin' => session('user_id'),
            'Judul_Artikel' => $validated['Judul_Artikel'],
            'Slug' => $slug,
            'Deskripsi_Singkat' => $validated['Deskripsi_Singkat'] ?? null,
            'Isi_Artikel' => $validated['Isi_Artikel'],
            'Gambar_Utama' => $gambarUtama,
            'Galeri_Gambar' => !empty($galeriGambar) ? $galeriGambar : null,
            'Nama_Event' => $validated['Nama_Event'] ?? null,
            'Tanggal_Event' => $validated['Tanggal_Event'] ?? null,
            'Waktu_Event' => $validated['Waktu_Event'] ?? null,
            'Lokasi_Event' => $validated['Lokasi_Event'] ?? null,
            'Status_Event' => $validated['Status_Event'],
            'Apakah_Sudah_Dilakukan' => $validated['Apakah_Sudah_Dilakukan'] ?? false,
            'Kategori' => $validated['Kategori'] ?? null,
            'Status' => $validated['Status'],
            'Tanggal_Publish' => $tanggalPublish,
        ]);

        return redirect()->route('admin.kelola-artikel')->with('success', 'Artikel berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified article
     */
    public function edit($id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('admin-form-artikel', ['artikel' => $artikel]);
    }

    /**
     * Update the specified article
     */
    public function update(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);

        $validated = $request->validate([
            'Judul_Artikel' => 'required|string|max:255',
            'Deskripsi_Singkat' => 'nullable|string',
            'Isi_Artikel' => 'required|string',
            'Gambar_Utama' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'Galeri_Gambar.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'Nama_Event' => 'nullable|string|max:255',
            'Tanggal_Event' => 'nullable|date',
            'Waktu_Event' => 'nullable',
            'Lokasi_Event' => 'nullable|string|max:255',
            'Status_Event' => 'required|in:Akan Datang,Selesai',
            'Apakah_Sudah_Dilakukan' => 'boolean',
            'Kategori' => 'nullable|string|max:100',
            'Status' => 'required|in:Draft,Published',
            'hapus_gambar_utama' => 'boolean',
            'hapus_galeri' => 'array',
        ]);

        // Update slug jika judul berubah
        if ($artikel->Judul_Artikel !== $validated['Judul_Artikel']) {
            $slug = Artikel::generateSlug($validated['Judul_Artikel']);
            // Jika slug berbeda, perlu pindahkan folder gambar
            if ($slug !== $artikel->Slug) {
                // Move files jika ada
                if ($artikel->Gambar_Utama) {
                    $oldPath = $artikel->Gambar_Utama;
                    $newPath = str_replace($artikel->Slug, $slug, $oldPath);
                    if (Storage::disk('public')->exists($oldPath)) {
                        Storage::disk('public')->move($oldPath, $newPath);
                        $artikel->Gambar_Utama = $newPath;
                    }
                }
                // Move galeri
                if ($artikel->Galeri_Gambar) {
                    $newGaleri = [];
                    foreach ($artikel->Galeri_Gambar as $gambar) {
                        $newPath = str_replace($artikel->Slug, $slug, $gambar);
                        if (Storage::disk('public')->exists($gambar)) {
                            Storage::disk('public')->move($gambar, $newPath);
                            $newGaleri[] = $newPath;
                        } else {
                            $newGaleri[] = $gambar;
                        }
                    }
                    $artikel->Galeri_Gambar = $newGaleri;
                }
                $artikel->Slug = $slug;
            }
        }

        // Handle gambar utama
        if ($request->hasFile('Gambar_Utama')) {
            // Hapus gambar lama jika ada
            if ($artikel->Gambar_Utama && Storage::disk('public')->exists($artikel->Gambar_Utama)) {
                Storage::disk('public')->delete($artikel->Gambar_Utama);
            }
            $artikel->Gambar_Utama = $request->file('Gambar_Utama')->store('artikel/' . $artikel->Slug, 'public');
        } elseif ($request->has('hapus_gambar_utama') && $request->hapus_gambar_utama) {
            if ($artikel->Gambar_Utama && Storage::disk('public')->exists($artikel->Gambar_Utama)) {
                Storage::disk('public')->delete($artikel->Gambar_Utama);
            }
            $artikel->Gambar_Utama = null;
        }

        // Handle galeri gambar
        $galeriLama = $artikel->Galeri_Gambar ?? [];
        $galeriBaru = [];

        // Hapus gambar yang dipilih untuk dihapus
        $hapusGaleri = $request->input('hapus_galeri', []);
        if (!empty($hapusGaleri) && is_array($hapusGaleri)) {
            // Filter array untuk menghapus nilai kosong
            $hapusGaleri = array_filter($hapusGaleri, function($item) {
                return !empty($item);
            });
            
            foreach ($galeriLama as $gambar) {
                if (!in_array($gambar, $hapusGaleri)) {
                    $galeriBaru[] = $gambar;
                } else {
                    // Hapus file dari storage
                    if (Storage::disk('public')->exists($gambar)) {
                        Storage::disk('public')->delete($gambar);
                    }
                }
            }
        } else {
            $galeriBaru = $galeriLama;
        }

        // Tambah gambar baru (maksimal 5 total)
        if ($request->hasFile('Galeri_Gambar')) {
            $files = $request->file('Galeri_Gambar');
            $maxGaleri = 5;
            foreach ($files as $file) {
                if (count($galeriBaru) >= $maxGaleri) break; // Maksimal 5 gambar
                $galeriBaru[] = $file->store('artikel/' . $artikel->Slug, 'public');
            }
        }

        // Set tanggal publish jika status berubah ke Published
        if ($validated['Status'] === 'Published' && $artikel->Status !== 'Published') {
            $artikel->Tanggal_Publish = now();
        }

        $artikel->update([
            'Judul_Artikel' => $validated['Judul_Artikel'],
            'Deskripsi_Singkat' => $validated['Deskripsi_Singkat'] ?? null,
            'Isi_Artikel' => $validated['Isi_Artikel'],
            'Galeri_Gambar' => !empty($galeriBaru) ? $galeriBaru : null,
            'Nama_Event' => $validated['Nama_Event'] ?? null,
            'Tanggal_Event' => $validated['Tanggal_Event'] ?? null,
            'Waktu_Event' => $validated['Waktu_Event'] ?? null,
            'Lokasi_Event' => $validated['Lokasi_Event'] ?? null,
            'Status_Event' => $validated['Status_Event'],
            'Apakah_Sudah_Dilakukan' => $validated['Apakah_Sudah_Dilakukan'] ?? false,
            'Kategori' => $validated['Kategori'] ?? null,
            'Status' => $validated['Status'],
        ]);

        return redirect()->route('admin.kelola-artikel')->with('success', 'Artikel berhasil diperbarui!');
    }

    /**
     * Remove the specified article
     */
    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);

        // Hapus gambar dari storage
        if ($artikel->Gambar_Utama && Storage::disk('public')->exists($artikel->Gambar_Utama)) {
            Storage::disk('public')->delete($artikel->Gambar_Utama);
        }

        if ($artikel->Galeri_Gambar) {
            foreach ($artikel->Galeri_Gambar as $gambar) {
                if (Storage::disk('public')->exists($gambar)) {
                    Storage::disk('public')->delete($gambar);
                }
            }
        }

        // Hapus folder artikel jika kosong
        $folderPath = 'artikel/' . $artikel->Slug;
        if (Storage::disk('public')->exists($folderPath)) {
            Storage::disk('public')->deleteDirectory($folderPath);
        }

        $artikel->delete();

        return redirect()->route('admin.kelola-artikel')->with('success', 'Artikel berhasil dihapus!');
    }
}
