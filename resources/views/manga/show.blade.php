<x-layout>
    {{-- Banner Background Blur --}}
    <div class="relative w-full h-64 md:h-80 overflow-hidden rounded-2xl mb-8">
        {{-- Background Image dengan Blur --}}
        <div class="absolute inset-0 bg-cover bg-center blur-xl opacity-50 scale-110" 
             style="background-image: url('{{ $manga['cover'] }}');">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent"></div>
        
        {{-- Konten Header --}}
        <div class="absolute bottom-0 left-0 w-full p-6 md:p-10 flex flex-col md:flex-row items-end gap-6">
            {{-- Cover Depan (Floating) --}}
            <img src="{{ $manga['cover'] }}" 
                 class="w-32 md:w-48 rounded-lg shadow-2xl border-4 border-gray-800 transform md:translate-y-16 hidden md:block">
            
            <div class="flex-1">
                <h1 class="text-3xl md:text-5xl font-bold text-white mb-2 leading-tight">
                    {{ $manga['title'] }}
                </h1>
                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="px-3 py-1 bg-blue-600 text-xs font-bold rounded-full text-white">Action</span>
                    <span class="px-3 py-1 bg-gray-700 text-xs font-bold rounded-full text-gray-300">Adventure</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Layout Dua Kolom --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12 md:mt-20">
        
        {{-- Kolom Kiri: Info & Sinopsis --}}
        <div class="md:col-span-1 space-y-6">
            {{-- Tampilkan Cover di Mobile saja --}}
            <img src="{{ $manga['cover'] }}" class="w-2/3 mx-auto rounded-lg shadow-lg md:hidden mb-6">

            <div class="bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-700">
                <h3 class="text-lg font-bold text-white mb-4 border-b border-gray-700 pb-2">Sinopsis</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    {{ Str::limit($manga['description'], 400) }}
                </p>
                @if(strlen($manga['description']) > 400)
                    <button class="text-blue-400 text-xs mt-2 hover:underline">Baca Selengkapnya</button>
                @endif
            </div>

            <div class="bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-700">
                <h3 class="text-lg font-bold text-white mb-4 border-b border-gray-700 pb-2">Info</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status</span>
                        <span class="text-green-400">Ongoing</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Rating</span>
                        <span class="text-yellow-400">★ 8.5</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-4">
            @auth
                <form action="{{ route('bookmark.toggle') }}" method="POST">
                    @csrf
                    <input type="hidden" name="manga_id" value="{{ $manga['id'] }}">
                    <input type="hidden" name="title" value="{{ $manga['title'] }}">
                    <input type="hidden" name="cover" value="{{ $manga['cover'] }}">

                    <button type="submit" 
                        class="flex items-center gap-2 px-6 py-2 rounded-full font-bold transition shadow-lg
                        {{ $isBookmarked 
                            ? 'bg-red-600 hover:bg-red-700 text-white' 
                            : 'bg-blue-600 hover:bg-blue-700 text-white' 
                        }}">
                        
                        @if($isBookmarked)
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M3 3a1 1 0 011-1h12a1 1 0 011 1v15a1 1 0 01-1.447.894L10 15.618l-5.553 3.276A1 1 0 013 18V3z"/></svg>
                            <span>Hapus dari Favorit</span>
                        @else
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                            <span>Tambah ke Favorit</span>
                        @endif
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="inline-block px-6 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-full font-bold transition">
                    Login untuk Bookmark
                </a>
            @endauth
        </div>

        {{-- Kolom Kanan: Chapter List --}}
        <div class="md:col-span-2">
            <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700">
                <div class="p-4 bg-gray-800 border-b border-gray-700 flex justify-between items-center">
                    <h2 class="text-xl font-bold text-white">Chapter List</h2>
                    <span class="text-xs text-gray-500">{{ count($chapters) }} Chapter Tersedia</span>
                </div>

                <div class="max-h-[600px] overflow-y-auto custom-scrollbar">
                    @forelse($chapters as $chap)
                        <a href="{{ route('manga.read', $chap['id']) }}" 
                           class="flex items-center justify-between p-4 hover:bg-gray-700/50 transition border-b border-gray-700/50 last:border-0 group">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center text-gray-400 group-hover:bg-blue-600 group-hover:text-white transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-200 group-hover:text-blue-400 transition">Chapter {{ $chap['chapter'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $chap['title'] ?: 'Tidak ada judul' }}</p>
                                </div>
                            </div>
                            <span class="text-xs text-gray-500 font-mono">{{ $chap['published_at'] }}</span>
                        </a>
                    @empty
                        <div class="p-8 text-center text-gray-500">
                            Belum ada chapter dalam Bahasa Indonesia.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layout>