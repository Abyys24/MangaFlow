<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    {{-- ... (Head tetap sama seperti sebelumnya) ... --}}
    
    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- ... style scrollbar dll ... --}}
</head>

{{-- PENTING: Pindahkan x-data ke sini agar Global --}}
{{-- Logika: Jika ada error ($errors->any), modal otomatis terbuka agar user tau salahnya dimana --}}
<body x-data="{ 
        open: false, 
        authOpen: {{ $errors->any() ? 'true' : 'false' }}, 
        authMode: '{{ $errors->has('name') ? 'register' : 'login' }}' 
      }" 
      class="bg-gray-900 text-gray-100 min-h-screen flex flex-col">
    
    {{-- NAVBAR --}}
    <nav class="fixed top-0 w-full z-[999] bg-gray-900/90 backdrop-blur-md border-b border-gray-800">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            
            {{-- Logo Kiri (Tetap) --}}
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">M</div>
                    <span class="text-xl font-bold tracking-tight text-white">Manga<span class="text-blue-500">Flow</span></span>
                </a>
                <div class="hidden md:flex gap-6 text-sm font-medium text-gray-400">
                    <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                </div>
            </div>

            {{-- Menu Kanan --}}
            <div class="flex items-center gap-4">
                @auth
                    {{-- (Bagian User Login TETAP SAMA seperti sebelumnya) --}}
                    <a href="{{ route('dashboard') }}" class="hidden md:flex items-center gap-2 text-sm font-medium text-gray-300 hover:text-white mr-2">
                         <span>Koleksi Saya</span>
                    </a>
                    
                    {{-- Dropdown User (Yang sudah kita perbaiki sebelumnya) --}}
                    <div class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 focus:outline-none">
                            <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                            {{-- ... ikon user ... --}}
                        </button>
                        {{-- ... isi dropdown ... --}}
                         <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-48 bg-gray-800 rounded-lg shadow-xl border border-gray-700 py-1" style="display: none;">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-gray-700">Logout</button>
                            </form>
                        </div>
                    </div>

                @else
                    {{-- BAGIAN PENTING: GUEST --}}
                    {{-- Ubah Link menjadi Button yang memicu Modal --}}
                    
                    <button @click="authOpen = true; authMode = 'login'" class="text-sm font-medium text-gray-300 hover:text-white transition">
                        Masuk
                    </button>
                    
                    <button @click="authOpen = true; authMode = 'register'" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2 px-4 rounded-full transition shadow-lg">
                        Daftar
                    </button>
                @endauth
            </div>
        </div>
    </nav>

    <div class="h-16"></div>

    <main class="flex-grow container mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="...">...</footer>

    {{-- INCLUDE MODAL DI SINI (Di luar main, sebelum body tutup) --}}
    <x-auth-modal />

</body>
</html>