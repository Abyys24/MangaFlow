<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    // Menampilkan daftar bookmark di Dashboard
    public function index()
    {
        $bookmarks = Auth::user()->bookmarks()->latest()->get();
        return view('dashboard', compact('bookmarks'));
    }

    // Menyimpan / Menghapus Bookmark (Toggle)
    public function toggle(Request $request)
    {
        $user = Auth::user();
        $mangaId = $request->manga_id;

        // Cek apakah sudah ada
        $existing = Bookmark::where('user_id', $user->id)
                            ->where('manga_id', $mangaId)
                            ->first();

        if ($existing) {
            // Jika ada, hapus (Un-bookmark)
            $existing->delete();
            return back()->with('status', 'Manga dihapus dari favorit.');
        } else {
            // Jika belum ada, simpan
            Bookmark::create([
                'user_id' => $user->id,
                'manga_id' => $mangaId,
                'title' => $request->title,
                'cover' => $request->cover,
            ]);
            return back()->with('status', 'Manga ditambahkan ke favorit!');
        }
    }
}