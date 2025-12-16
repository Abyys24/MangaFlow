<x-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-white mb-6">Koleksi Manga Saya</h2>

            @if(session('status'))
                <div class="bg-green-500 text-white p-4 rounded mb-4">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($bookmarks->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                        @foreach($bookmarks as $book)
                            <div class="relative group">
                                <a href="{{ route('manga.show', $book->manga_id) }}" class="block">
                                    <img src="{{ $book->cover }}" class="w-full h-48 object-cover rounded-lg shadow hover:opacity-75 transition">
                                    <h3 class="mt-2 text-white font-semibold text-sm truncate">{{ $book->title }}</h3>
                                </a>
                                
                                {{-- Tombol Hapus Cepat --}}
                                <form action="{{ route('bookmark.toggle') }}" method="POST" class="absolute top-2 right-2">
                                    @csrf
                                    <input type="hidden" name="manga_id" value="{{ $book->manga_id }}">
                                    <button type="submit" class="bg-red-600 text-white p-1 rounded-full hover:bg-red-700" onclick="return confirm('Hapus?')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400">Anda belum menyimpan manga apapun.</p>
                    <a href="{{ route('home') }}" class="text-blue-400 hover:underline mt-2 inline-block">Cari Manga</a>
                @endif
            </div>
        </div>
    </div>
</x-layout>