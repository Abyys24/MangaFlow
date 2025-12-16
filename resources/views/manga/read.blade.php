<x-layout>
    <div class="max-w-3xl mx-auto bg-black">
        @foreach($imageUrls as $url)
            <img src="{{ $url }}" loading="lazy" class="w-full block">
        @endforeach
    </div>
    
    <div class="text-center p-4">
        <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Home</a>
    </div>
</x-layout>