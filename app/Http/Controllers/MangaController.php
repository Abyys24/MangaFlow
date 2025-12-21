<?php

namespace App\Http\Controllers;

use App\Services\MangaDexService;
use Illuminate\Http\Request;

class MangaController extends Controller
{
    protected $mangaService;

    public function __construct(MangaDexService $mangaService)
    {
        $this->mangaService = $mangaService;
    }

    public function index(Request $request)
    {
        // 1. Tangkap input pencarian dari URL (?q=naruto)
        $searchQuery = $request->input('q');

        // 2. Panggil service dengan parameter pencarian
        $data = $this->mangaService->getMangaList(20, 0, $searchQuery);
        
        $mangas = collect($data['data'])->map(function ($item) {
            $coverRel = collect($item['relationships'])->firstWhere('type', 'cover_art');
            $fileName = $coverRel['attributes']['fileName'] ?? '';
            
            return [
                'id' => $item['id'],
                // LOGIKA BARU: Cek 'en', jika kosong ambil element pertama array title
                'title' => $item['attributes']['title']['en'] ?? array_values($item['attributes']['title'])[0] ?? 'No Title',
                'cover' => $fileName 
                    ? "https://uploads.mangadex.org/covers/{$item['id']}/{$fileName}.256.jpg"
                    : "https://via.placeholder.com/256x384?text=No+Cover", // Fallback jika tidak ada cover
            ];
        });

        // 3. Kirim data manga DAN text pencarian ke view (agar input tidak hilang setelah reload)
        return view('manga.index', compact('mangas', 'searchQuery'));
    }

    public function show($id)
    {
        // 1. Ambil Detail Manga (Judul, Deskripsi, Cover)
        $mangaResponse = $this->mangaService->getMangaDetail($id);
        $mangaData = $mangaResponse['data'];

        // Helper sederhana untuk cari nama file cover
        $coverRel = collect($mangaData['relationships'])->firstWhere('type', 'cover_art');
        $coverFileName = $coverRel['attributes']['fileName'] ?? '';

        $manga = [
            'id' => $mangaData['id'],
            'title' => $mangaData['attributes']['title']['en'] ?? array_values($mangaData['attributes']['title'])[0] ?? 'Tanpa Judul',
            'description' => $mangaData['attributes']['description']['en'] ?? 'Tidak ada deskripsi',
            'cover' => "https://uploads.mangadex.org/covers/{$mangaData['id']}/{$coverFileName}.512.jpg",
        ];

        // 2. Ambil List Chapter (Bahasa Indonesia)
        $feedResponse = $this->mangaService->getMangaFeed($id);
        
        // Filter & Format Chapter agar rapi di View
        $chapters = collect($feedResponse['data'])->map(function($chap) {
            return [
                'id' => $chap['id'],
                'chapter' => $chap['attributes']['chapter'],
                'title' => $chap['attributes']['title'] ?? '',
                'published_at' => \Carbon\Carbon::parse($chap['attributes']['publishAt'])->diffForHumans(),
            ];
        });

        // 3. Cek status bookmark
        $isBookmarked = false;
        if (auth()->check()) {
            $isBookmarked = \App\Models\Bookmark::where('user_id', auth()->id())
                            ->where('manga_id', $id)
                            ->exists();
        }

        // PERBAIKAN: Tambahkan 'isBookmarked' ke dalam compact
        return view('manga.show', compact('manga', 'chapters', 'isBookmarked'));
    }

    public function read($chapterId)
    {
        $data = $this->mangaService->getChapterPages($chapterId);
        
        // MangaDex mengembalikan baseUrl, hash, dan array filenames
        $baseUrl = $data['baseUrl'];
        $hash = $data['chapter']['hash'];
        $images = $data['chapter']['data']; // 'data' untuk kualitas tinggi, 'dataSaver' untuk hemat kuota

        // Susun URL gambar lengkap
        $imageUrls = collect($images)->map(function($file) use ($baseUrl, $hash) {
            return "{$baseUrl}/data/{$hash}/{$file}";
        });

        return view('manga.read', compact('imageUrls'));
    }
    public function suggestions(Request $request)
    {
        $query = $request->input('q');

        // Validasi: Jangan cari jika kurang dari 3 huruf (hemat API Call)
        if (strlen($query) < 3) {
            return response()->json([]);
        }

        // Ambil hanya 5 data teratas
        $data = $this->mangaService->getMangaList(5, 0, $query);

        // Format data seringan mungkin untuk JSON
        $results = collect($data['data'])->map(function ($item) {
            $coverRel = collect($item['relationships'])->firstWhere('type', 'cover_art');
            $fileName = $coverRel['attributes']['fileName'] ?? '';
            
            return [
                'id' => $item['id'],
                'title' => $item['attributes']['title']['en'] ?? array_values($item['attributes']['title'])[0] ?? 'No Title',
                // Gunakan ukuran thumbnail kecil (256px) agar loading cepat
                'cover' => $fileName 
                    ? "https://uploads.mangadex.org/covers/{$item['id']}/{$fileName}.256.jpg" 
                    : "https://via.placeholder.com/100x150",
                'year' => $item['attributes']['year'] ?? '-',
            ];
        });

        return response()->json($results);
    }
}