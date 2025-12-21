<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    {{-- 1. JUDUL DINAMIS (PENTING: Agar tab browser menampilkan "Naruto - MangaFlow") --}}
    <title>{{ $title ?? 'MangaFlow' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    {{-- 2. FIX GAMBAR MANGADEX (PENTING: Agar gambar tidak broken) --}}
    <meta name="referrer" content="no-referrer">
    
    {{-- Font Google --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    {{-- Alpine.js & Tailwind --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #111827; }
        ::-webkit-scrollbar-thumb { background: #374151; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #4B5563; }
        [x-cloak] { display: none !important; }
    </style>
</head>

{{-- 3. STATE GLOBAL ALPINE.JS (Mengatur Modal Login & Dropdown) --}}
<body x-data="{ 
        open: false, 
        authOpen: {{ $errors->any() ? 'true' : 'false' }}, 
        authMode: '{{ $errors->has('name') ? 'register' : 'login' }}' 
      }" 
      class="bg-gray-900 text-gray-100 min-h-screen flex flex-col">
    
    {{-- NAVBAR --}}
    <nav class="fixed top-0 w-full z-[999] bg-gray-900/90 backdrop-blur-md border-b border-gray-800">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            
            {{-- Logo Kiri --}}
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

            {{-- Menu Kanan --}}
            <div class="flex items-center gap-4">
                @auth
                    {{-- SUDAH LOGIN --}}
                    <a href="{{ route('dashboard') }}" class="hidden md:flex items-center gap-2 text-sm font-medium text-gray-300 hover:text-white mr-2 transition">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                        <span>Koleksi Saya</span>
                    </a>

                    {{-- Dropdown User --}}
                    <div class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 text-sm font-medium text-white hover:text-gray-300 transition focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center border border-gray-600 text-xs">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="hidden md:block">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        {{-- Isi Dropdown --}}
                        <div x-show="open" 
                             @click.outside="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-gray-800 rounded-lg shadow-xl border border-gray-700 py-1" 
                             style="display: none;">
                            
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white md:hidden">
                                Koleksi Saya
                            </a>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">
                                Pengaturan Akun
                            </a>
                            
                            <div class="border-t border-gray-700 my-1"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-gray-700 hover:text-red-300">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>

                @else
                    {{-- BELUM LOGIN (GUEST) - MEMICU MODAL --}}
                    <button @click="authOpen = true; authMode = 'login'" class="text-sm font-medium text-gray-300 hover:text-white transition">
                        Masuk
                    </button>
                    <button @click="authOpen = true; authMode = 'register'" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2 px-4 rounded-full transition shadow-lg shadow-blue-900/20">
                        Daftar
                    </button>
                @endauth

            </div>
        </div>
    </nav>

    {{-- Spacer agar konten tidak tertutup Navbar --}}
    <div class="h-16"></div>

    {{-- KONTEN UTAMA --}}
    <main class="flex-grow container mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    {{-- FOOTER --}}
    <footer class="border-t border-gray-800 bg-gray-900 py-8 text-center text-gray-500 text-sm">
        <div class="container mx-auto px-4">
            <p>&copy; {{ date('Y') }} MangaFlow. Powered by MangaDex API.</p>
            <p class="mt-2 text-xs text-gray-600">Dibuat dengan Laravel 12 & Tailwind CSS</p>
        </div>
    </footer>

    {{-- MODAL LOGIN/REGISTER (Dipanggil dari sini) --}}
    <x-auth-modal />

</body>
</html>