<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class MangaDexService
{
    protected $baseUrl = 'https://api.mangadex.org';

    // 1. Ambil List Manga (Home & Search)
    public function getMangaList($limit = 20, $offset = 0, $title = null)
    {
        // Cache key unik
        $cacheKey = "manga_list_" . ($title ? "search_" . md5($title) : "popular") . "_{$offset}";

        return Cache::remember($cacheKey, 600, function () use ($limit, $offset, $title) {
            
            $queryParams = [
                'limit' => $limit,
                'offset' => $offset,
                // PERBAIKAN: Gunakan array biasa, Laravel akan otomatis format jadi includes[]=...
                'includes' => ['cover_art'], 
                'contentRating' => ['safe', 'suggestive'], // Filter konten
                'order' => ['followedCount' => 'desc'], // Urutkan popularity
            ];

            if ($title) {
                $queryParams['title'] = $title;
            }

            // WAJIB withoutVerifying()
            return Http::withoutVerifying()->get("{$this->baseUrl}/manga", $queryParams)->json();
        });
    }

    // 2. Ambil Detail Manga (Judul, Deskripsi, Cover)
    public function getMangaDetail($id)
    {
        // PERBAIKAN: Tambahkan withoutVerifying() dan perbaiki syntax includes
        return Http::withoutVerifying()->get("{$this->baseUrl}/manga/{$id}", [
            'includes' => ['cover_art', 'author', 'artist']
        ])->json();
    }

    // 3. Ambil List Chapter (Feed)
    public function getMangaFeed($mangaId)
    {
        // PERBAIKAN: Tambahkan withoutVerifying()
        return Http::withoutVerifying()->get("{$this->baseUrl}/manga/{$mangaId}/feed", [
            // PERBAIKAN: Ambil 'id' (Indo) DAN 'en' (Inggris) agar tidak kosong
            'translatedLanguage' => ['id', 'en'], 
            'order' => ['chapter' => 'desc'],
            'limit' => 200 // Ambil banyak sekalian
        ])->json();
    }
    
    // 4. Ambil Halaman Baca (Gambar per Chapter)
    public function getChapterPages($chapterId)
    {
        // PERBAIKAN: Tambahkan withoutVerifying()
        return Http::withoutVerifying()->get("{$this->baseUrl}/at-home/server/{$chapterId}")->json();
    }
}