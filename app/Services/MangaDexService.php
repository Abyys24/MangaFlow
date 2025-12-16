<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class MangaDexService
{
    protected $baseUrl = 'https://api.mangadex.org';

    // Tambahkan parameter $title = null
    public function getMangaList($limit = 20, $offset = 0, $title = null)
    {
        // PENTING: Cache key harus unik berdasarkan pencarian
        // Jika user cari "Naruto", kita tidak mau menampilkan cache "One Piece"
        $cacheKey = "manga_list_" . ($title ? "search_" . md5($title) : "popular") . "_{$offset}";

        return Cache::remember($cacheKey, 600, function () use ($limit, $offset, $title) {
            
            $queryParams = [
                'limit' => $limit,
                'offset' => $offset,
                'includes[]' => 'cover_art',
                'contentRating[]' => 'safe',
                'order[followedCount]' => 'desc', // Urutkan dari yang terpopuler
            ];

            // Jika ada pencarian, tambahkan parameter title
            if ($title) {
                $queryParams['title'] = $title;
            }

            // Jangan lupa withoutVerifying() jika di localhost Windows
            $response = Http::withoutVerifying()->get("{$this->baseUrl}/manga", $queryParams);

            return $response->json();
        });
    }

    // Ambil Detail Manga & List Chapter
    public function getMangaFeed($mangaId)
    {
        return Http::get("{$this->baseUrl}/manga/{$mangaId}/feed", [
            'translatedLanguage[]' => 'id', // Filter bahasa Indonesia (atau 'en' untuk Inggris)
            'order[chapter]' => 'desc',
            'limit' => 100
        ])->json();
    }
    
    // Ambil Halaman Chapter (PENTING)
    public function getChapterPages($chapterId)
    {
        // Endpoint ini disebut "At-Home Server" di MangaDex
        return Http::get("{$this->baseUrl}/at-home/server/{$chapterId}")->json();
    }

    public function getMangaDetail($id)
    {
        // Mengambil detail manga + cover art + author
        return Http::get("{$this->baseUrl}/manga/{$id}", [
            'includes[]' => ['cover_art', 'author']
        ])->json();
    }
}