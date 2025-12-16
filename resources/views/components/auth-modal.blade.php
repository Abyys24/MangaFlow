{{-- resources/views/components/auth-modal.blade.php --}}
<div x-show="authOpen" 
     style="display: none;"
     class="fixed inset-0 z-[9999] overflow-y-auto" 
     aria-labelledby="modal-title" role="dialog" aria-modal="true">
    
    {{-- Backdrop (Background Gelap Blur) --}}
    <div x-show="authOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" 
         @click="authOpen = false"></div>

    {{-- Modal Panel --}}
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div x-show="authOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative transform overflow-hidden rounded-2xl bg-gray-900 border border-white/10 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md">
            
            {{-- Tombol Close (X) --}}
            <button @click="authOpen = false" class="absolute top-4 right-4 text-gray-400 hover:text-white transition z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            {{-- HEADER: Toggle Login / Register --}}
            <div class="flex border-b border-gray-700">
                <button @click="authMode = 'login'" 
                        :class="authMode === 'login' ? 'text-blue-500 border-b-2 border-blue-500 bg-gray-800/50' : 'text-gray-400 hover:text-white'"
                        class="w-1/2 py-4 text-center font-bold transition">
                    Login
                </button>
                <button @click="authMode = 'register'"
                        :class="authMode === 'register' ? 'text-blue-500 border-b-2 border-blue-500 bg-gray-800/50' : 'text-gray-400 hover:text-white'"
                        class="w-1/2 py-4 text-center font-bold transition">
                    Register
                </button>
            </div>

            <div class="p-8">
                
                {{-- FORM LOGIN --}}
                <div x-show="authMode === 'login'" x-transition:enter="transition ease-out duration-300">
                    <h3 class="text-2xl font-bold text-white mb-1">Selamat Datang Kembali!</h3>
                    <p class="text-gray-400 text-sm mb-6">Silakan login ke akun Anda.</p>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Email Address</label>
                                <input type="email" name="email" required class="w-full bg-black/50 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition" placeholder="name@email.com" value="{{ old('email') }}">
                                @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Password</label>
                                <input type="password" name="password" required class="w-full bg-black/50 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition" placeholder="••••••••">
                            </div>

                            <div class="flex items-center justify-between text-sm">
                                <label class="flex items-center text-gray-400 cursor-pointer">
                                    <input type="checkbox" name="remember" class="mr-2 rounded bg-gray-700 border-gray-600 text-blue-600 focus:ring-0">
                                    Ingat Saya
                                </label>
                                <a href="{{ route('password.request') }}" class="text-blue-400 hover:underline">Lupa Password?</a>
                            </div>

                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition shadow-lg shadow-blue-900/30">
                                LOGIN
                            </button>
                        </div>
                    </form>
                    
                    <p class="mt-6 text-center text-gray-500 text-sm">
                        Belum punya akun? <button @click="authMode = 'register'" class="text-white hover:underline">Daftar sekarang</button>
                    </p>
                </div>

                {{-- FORM REGISTER --}}
                <div x-show="authMode === 'register'" x-transition:enter="transition ease-out duration-300" style="display: none;">
                    <h3 class="text-2xl font-bold text-white mb-1">Buat Akun Baru</h3>
                    <p class="text-gray-400 text-sm mb-6">Bergabunglah dengan komunitas kami.</p>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Nama Lengkap</label>
                                <input type="text" name="name" required class="w-full bg-black/50 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition" placeholder="Nama Anda" value="{{ old('name') }}">
                                @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Email Address</label>
                                <input type="email" name="email" required class="w-full bg-black/50 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition" placeholder="name@email.com" value="{{ old('email') }}">
                                @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Password</label>
                                <input type="password" name="password" required class="w-full bg-black/50 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition" placeholder="••••••••">
                                @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" required class="w-full bg-black/50 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition" placeholder="••••••••">
                            </div>

                            <button type="submit" class="w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 rounded-lg transition shadow-lg shadow-pink-900/30">
                                REGISTER
                            </button>
                        </div>
                    </form>

                    <p class="mt-6 text-center text-gray-500 text-sm">
                        Sudah punya akun? <button @click="authMode = 'login'" class="text-white hover:underline">Login disini</button>
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>