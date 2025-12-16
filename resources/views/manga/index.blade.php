<x-layout>
    {{-- Header & Search Section --}}
    <div class="mb-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            
            {{-- Judul Halaman Dinamis --}}
            <div>
                @if($searchQuery)
                    <h2 class="text-3xl font-bold text-white">Hasil Pencarian: "<span class="text-blue-500">{{ $searchQuery }}</span>"</h2>
                    <a href="{{ route('home') }}" class="text-sm text-gray-400 hover:text-white mt-1 inline-block">
                        &larr; Kembali ke Populer
                    </a>
                @else
                    <h2 class="text-3xl font-bold text-white">Populer Saat Ini</h2>
                    <p class="text-gray-400 mt-1">Manga yang sedang hangat dibicarakan</p>
                @endif
            </div>

            {{-- Form Pencarian --}}
            {{-- Komponen Search Live dengan Alpine.js --}}
            <div x-data="{ 
                    query: '{{ $searchQuery }}', 
                    results: [],
                    isLoading: false,
                    isOpen: false,
                    
                    async fetchSuggestions() {
                        if (this.query.length < 3) {
                            this.results = [];
                            this.isOpen = false;
                            return;
                        }
                        
                        this.isLoading = true;
                        this.isOpen = true;

                        try {
                            // Panggil endpoint yang baru kita buat
                            let response = await fetch(`/search/suggestions?q=${this.query}`);
                            this.results = await response.json();
                        } catch (error) {
                            console.error('Error fetching data:', error);
                        } finally {
                            this.isLoading = false;
                        }
                    }
                }" 
                class="w-full md:w-1/3 relative z-50"> <form action="{{ route('home') }}" method="GET">
                    <div class="relative">
                        <input type="text" 
                              name="q" 
                              x-model="query"
                              @input.debounce.500ms="fetchSuggestions()"
                              @focus="isOpen = true"
                              @click.outside="isOpen = false"
                              autocomplete="off"
                              placeholder="Cari manga (min. 3 huruf)..." 
                              class="w-full bg-gray-800 text-white border border-gray-700 rounded-full py-2 px-5 pl-12 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition shadow-lg placeholder-gray-500">
                        
                        {{-- Ikon Search --}}
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            {{-- Tampilkan Spinner saat Loading --}}
                            <svg x-show="isLoading" class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            
                            {{-- Ikon Kaca Pembesar (Default) --}}
                            <svg x-show="!isLoading" class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                </form>

                {{-- Dropdown Hasil Live Search --}}
                <div x-show="isOpen && query.length >= 3" 
                    x-transition.opacity
                    class="absolute w-full mt-2 bg-gray-800 border border-gray-700 rounded-xl shadow-2xl overflow-hidden"
                    style="display: none;">
                    
                    <template x-if="results.length > 0">
                        <ul>
                            <template x-for="manga in results" :key="manga.id">
                                <li>
                                    <a :href="`/manga/${manga.id}`" class="flex items-center gap-3 p-3 hover:bg-gray-700 transition border-b border-gray-700/50 last:border-0">
                                        {{-- Thumbnail Kecil --}}
                                        <img :src="manga.cover" class="w-10 h-14 object-cover rounded shadow-sm bg-gray-900">
                                        
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-gray-200 truncate" x-text="manga.title"></p>
                                            <p class="text-xs text-gray-500" x-text="manga.year ? 'Tahun: ' + manga.year : ''"></p>
                                        </div>
                                    </a>
                                </li>
                            </template>
                            {{-- Link Lihat Semua --}}
                            <li class="bg-gray-900/50 p-2 text-center">
                                <button @click="$el.closest('form').submit()" class="text-xs text-blue-400 hover:text-blue-300 font-semibold w-full block">
                                    Lihat semua hasil pencarian &rarr;
                                </button>
                            </li>
                        </ul>
                    </template>

                    {{-- Pesan Jika Tidak Ditemukan --}}
                    <template x-if="results.length === 0 && !isLoading">
                        <div class="p-4 text-center text-gray-500 text-sm">
                            Tidak ada hasil yang cocok.
                        </div>
                    </template>
                </div>
            </div>
                    
                    {{-- Ikon Search Absolute --}}
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>

                    {{-- Tombol Submit (Hidden tapi berfungsi saat Enter) --}}
                    <button type="submit" class="hidden">Cari</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Grid Manga (Kode di bawah ini sama seperti sebelumnya) --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
        @forelse($mangas as $manga)
            {{-- ... Kode Card Manga Anda sebelumnya ... --}}
             <a href="{{ route('manga.show', $manga['id']) }}" class="group relative block bg-gray-800 rounded-xl overflow-hidden shadow-lg hover:shadow-blue-900/20 transition-all duration-300 hover:-translate-y-1">
                {{-- ... isi card ... --}}
                <div class="aspect-[2/3] overflow-hidden relative">
                     <img src="{{ $manga['cover'] }}" alt="{{ $manga['title'] }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500 ease-in-out">
                     <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent opacity-60 group-hover:opacity-40 transition"></div>
                </div>
                <div class="p-4">
                    <h3 class="text-white font-semibold truncate group-hover:text-blue-400 transition">{{ $manga['title'] }}</h3>
                </div>
            </a>
        @empty
            {{-- Tampilan Jika Tidak Ada Hasil --}}
            <div class="col-span-full py-12 text-center">
                <div class="inline-block p-4 rounded-full bg-gray-800 mb-4">
                    <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-300">Tidak ditemukan</h3>
                <p class="text-gray-500 mt-2">Coba kata kunci lain atau judul bahasa Inggrisnya.</p>
                <a href="{{ route('home') }}" class="mt-4 inline-block text-blue-500 hover:underline">Reset Pencarian</a>
            </div>
        @endforelse
    </div>
</x-layout>