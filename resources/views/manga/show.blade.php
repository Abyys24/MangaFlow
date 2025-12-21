<x-layout :title="$manga['title'] . ' - MangaFlow'">

    {{-- HERO SECTION: Background Gambar Blur --}}
    <div class="relative w-full h-[400px] overflow-hidden">
        {{-- Background Image (Blur) --}}
        <div class="absolute inset-0 bg-cover bg-center blur-xl opacity-50 scale-110" 
             style="background-image: url('{{ $manga['cover'] }}');">
        </div>
        
        {{-- Overlay Gelap --}}
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent"></div>

        {{-- KONTEN UTAMA --}}
        <div class="relative container mx-auto px-4 h-full flex items-end pb-8 gap-8">
            
            {{-- Poster Manga (Kiri) --}}
            <div class="hidden md:block w-48 h-72 flex-shrink-0 rounded-lg shadow-2xl overflow-hidden border-4 border-gray-800">
                <img src="{{ $manga['cover'] }}" alt="{{ $manga['title'] }}" class="w-full h-full object-cover">
            </div>

            {{-- Info Text (Kanan) --}}
            <div class="flex-grow text-white pb-4">
                <h1 class="text-4xl md:text-5xl font-bold mb-2 leading-tight drop-shadow-lg">{{ $manga['title'] }}</h1>
                
                {{-- Tombol Aksi --}}
                <div class="flex flex-wrap items-center gap-4 mt-6">
                    {{-- Tombol Baca Chapter 1 --}}
                    @if(count($chapters) > 0)
                        @php $firstChapter = $chapters->last(); @endphp
                        <a href="{{ route('manga.read', $firstChapter['id']) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full font-bold transition shadow-lg flex items-center gap-2">
                            <span>Mulai Baca</span>
                            <span class="text-xs opacity-75">(Ch. {{ $firstChapter['chapter'] }})</span>
                        </a>
                    @endif

                    {{-- TOMBOL BOOKMARK (Logika Diperbaiki) --}}
                    @auth
                        {{-- JIKA SUDAH LOGIN: Form Bookmark Normal --}}
                        <form action="{{ route('bookmark.toggle') }}" method="POST">
                            @csrf
                            <input type="hidden" name="manga_id" value="{{ $manga['id'] }}">
                            <input type="hidden" name="title" value="{{ $manga['title'] }}">
                            <input type="hidden" name="cover" value="{{ $manga['cover'] }}">
                            
                            <button type="submit" 
                                class="flex items-center gap-2 px-6 py-3 rounded-full font-bold transition shadow-lg border 
                                {{ $isBookmarked ? 'bg-red-600 border-red-600 hover:bg-red-700 text-white' : 'bg-gray-800 border-gray-600 hover:bg-gray-700 text-gray-300' }}">
                                
                                @if($isBookmarked)
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M3 3a1 1 0 011-1h12a1 1 0 011 1v15a1 1 0 01-.88.99A1 1 0 0116 19H4a1 1 0 01-1-1V3z"></path></svg>
                                    <span>Tersimpan</span>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                                    <span>Bookmark</span>
                                @endif
                            </button>
                        </form>
                    @else
                        {{-- JIKA BELUM LOGIN: Pemicu Modal (Bukan Link href) --}}
                        <button @click="authOpen = true; authMode = 'login'" 
                                class="flex items-center gap-2 px-6 py-3 rounded-full font-bold transition shadow-lg border bg-gray-800 border-gray-600 hover:bg-gray-700 text-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            <span>Login untuk Bookmark</span>
                        </button>
                    @endauth

                </div>
            </div>
        </div>
    </div>

    {{-- LIST CHAPTER & DESKRIPSI --}}
    <div class="container mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-8">
        
        {{-- Kolom Kiri: Deskripsi --}}
        <div class="md:col-span-2 space-y-8">
            
            {{-- FITUR BACA SELENGKAPNYA (Menggunakan Alpine.js) --}}
            <div class="bg-gray-800 rounded-xl p-6 shadow-lg border border-gray-700" x-data="{ expanded: false }">
                <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Sinopsis
                </h3>
                
                {{-- Teks Deskripsi --}}
                <div class="text-gray-300 leading-relaxed text-sm relative">
                    <p :class="expanded ? '' : 'line-clamp-4'">
                        {{ $manga['description'] ?: 'Tidak ada deskripsi untuk manga ini.' }}
                    </p>
                    
                    {{-- Tombol Toggle --}}
                    @if(strlen($manga['description']) > 150)
                        <button @click="expanded = !expanded" class="text-blue-400 hover:text-blue-300 text-sm font-bold mt-2 focus:outline-none">
                            <span x-text="expanded ? 'Tutup Deskripsi' : 'Baca Selengkapnya'"></span>
                        </button>
                    @endif
                </div>
            </div>

            {{-- List Chapter --}}
            <div class="bg-gray-800 rounded-xl overflow-hidden shadow-lg border border-gray-700">
                <div class="p-4 border-b border-gray-700 flex justify-between items-center bg-gray-800/50">
                    <h3 class="text-xl font-bold text-white">Chapter List</h3>
                    <span class="text-xs text-gray-400 bg-gray-700 px-2 py-1 rounded">{{ count($chapters) }} Chapter</span>
                </div>
                
                <div class="max-h-[600px] overflow-y-auto">
                    @forelse($chapters as $chapter)
                        <a href="{{ route('manga.read', $chapter['id']) }}" class="flex items-center justify-between p-4 hover:bg-gray-700 transition border-b border-gray-700/50 group">
                            <div class="flex items-center gap-3">
                                <span class="text-gray-400 font-mono text-sm group-hover:text-blue-400">#{{ $chapter['chapter'] }}</span>
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-200 group-hover:text-white line-clamp-1">
                                        {{ $chapter['title'] ?: 'Chapter ' . $chapter['chapter'] }}
                                    </h4>
                                    <span class="text-xs text-gray-500 group-hover:text-gray-400">{{ $chapter['published_at'] }}</span>
                                </div>
                            </div>
                            <span class="text-blue-500 opacity-0 group-hover:opacity-100 transition text-sm font-bold">Baca</span>
                        </a>
                    @empty
                        <div class="p-8 text-center text-gray-500">
                            <p>Belum ada chapter Bahasa Indonesia/Inggris.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Info Tambahan --}}
        <div class="space-y-6">
            <div class="bg-gray-800 rounded-xl p-6 shadow-lg border border-gray-700">
                <h3 class="text-sm font-bold text-gray-400 uppercase mb-4 tracking-wider">Info Manga</h3>
                <div class="space-y-3 text-sm">
                   <div class="flex justify-between">
                       <span class="text-gray-500">Status</span>
                       <span class="text-green-400 font-medium">Ongoing</span>
                   </div>
                   <div class="flex justify-between">
                       <span class="text-gray-500">Rating</span>
                       <span class="text-yellow-400 font-medium">★ 8.5</span>
                   </div>
                </div>
            </div>
        </div>
    </div>

</x-layout>