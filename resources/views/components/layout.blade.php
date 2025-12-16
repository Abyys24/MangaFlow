<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MangaReader</title>
    <meta name="referrer" content="no-referrer">
    
    {{-- Font Google --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    {{-- Alpine.js (Wajib untuk Dropdown User) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #111827; }
        ::-webkit-scrollbar-thumb { background: #374151; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #4B5563; }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex flex-col">
    
    {{-- NAVBAR MULAI DI SINI --}}
    <nav class="fixed top-0 w-full z-[100] bg-gray-900/90 backdrop-blur-md border-b border-gray-800">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            
            {{-- 1. Logo Kiri --}}
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold shadow-lg shadow-blue-500/30">M</div>
                    <span class="text-xl font-bold tracking-tight text-white">Manga<span class="text-blue-500">Flow</span></span>
                </a>
                
                {{-- Menu Desktop --}}
                <div class="hidden md:flex gap-6 text-sm font-medium text-gray-400">
                    <a href="{{ route('home') }}" class="hover:text-white transition {{ request()->routeIs('home') ? 'text-white' : '' }}">Home</a>
                </div>
            </div>

            {{-- 2. Menu Kanan (Login / Register / User Profile) --}}
            <div class="flex items-center gap-4">
                
                @auth
                    {{-- JIKA SUDAH LOGIN --}}
                    
                    {{-- Tombol Dashboard / Bookmark --}}
                    <a href="{{ route('dashboard') }}" class="hidden md:flex items-center gap-2 text-sm font-medium text-gray-300 hover:text-white transition mr-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                        <span>Koleksi Saya</span>
                    </a>

                    {{-- PEMBUNGKUS DROPDOWN (YANG HILANG DI KODE ANDA) --}}
                    <div x-data="{ open: false }" class="relative">
                        
                        {{-- TOMBOL PEMICU (NAMA USER) --}}
                        <button @click="open = !open" class="flex items-center gap-2 text-sm font-medium text-white hover:text-gray-300 transition focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center border border-gray-600">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="hidden md:block">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        {{-- ISI DROPDOWN --}}
                        <div x-show="open" 
                             @click.outside="open = false"
                             x-transition
                             class="absolute right-0 mt-2 w-48 bg-gray-800 rounded-lg shadow-xl border border-gray-700 py-1" 
                             style="display: none;">
                            
                            {{-- Link Dashboard & Profil --}}
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white md:hidden">
                                Koleksi Saya
                            </a>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">
                                Pengaturan Akun
                            </a>
                            
                            <div class="border-t border-gray-700 my-1"></div>

                            {{-- Form Logout --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-gray-700 hover:text-red-300">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>

                @else
                    {{-- JIKA BELUM LOGIN (GUEST) --}}
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-300 hover:text-white transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2 px-4 rounded-full transition shadow-lg shadow-blue-900/20">
                        Daftar
                    </a>
                @endauth

            </div>
        </div>
    </nav>
    {{-- NAVBAR SELESAI --}}

    {{-- Spacer agar konten tidak ketutup navbar --}}
    <div class="h-16"></div>

    {{-- Konten Utama --}}
    <main class="flex-grow container mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    <footer class="border-t border-gray-800 bg-gray-900 py-8 text-center text-gray-500 text-sm">
        <p>&copy; {{ date('Y') }} MangaFlow Laravel. Powered by MangaDex API.</p>
    </footer>

</body>
</html>