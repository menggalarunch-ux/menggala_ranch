<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    /**
     * Display a listing of published articles
     */
    public function index()
    {
        $artikel = Artikel::where('Status', 'Published')
            ->orderBy('Tanggal_Publish', 'desc')
            ->paginate(9);
        
        return view('artikel-index', compact('artikel'));
    }

    /**
     * Display the specified article
     */
    public function show($slug)
    {
        $artikel = Artikel::where('Slug', $slug)
            ->where('Status', 'Published')
            ->firstOrFail();
        
        // Increment view counter
        $artikel->increment('Jumlah_Dilihat');
        
        // Get related articles (same category or recent)
        $relatedArticles = Artikel::where('Status', 'Published')
            ->where('ID_Artikel', '!=', $artikel->ID_Artikel)
            ->where(function($query) use ($artikel) {
                if ($artikel->Kategori) {
                    $query->where('Kategori', $artikel->Kategori)
                          ->orWhere('Status_Event', $artikel->Status_Event);
                } else {
                    $query->where('Status_Event', $artikel->Status_Event);
                }
            })
            ->orderBy('Tanggal_Publish', 'desc')
            ->limit(3)
            ->get();
        
        return view('artikel-detail', compact('artikel', 'relatedArticles'));
    }
}
