<footer class="bg-white border-t mt-12">
    <div class="container mx-auto px-4 py-6 text-center text-sm text-gray-600">
        <div class="mb-3">
            <!-- About page removed per request; link omitted -->
            <a href="{{ route('services.index') }}" class="mx-2">Layanan</a>
            <a href="{{ route('posts.index') }}" class="mx-2">Edukasi</a>
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="mx-2">Login</a>
            @endif
            <a href="{{ route('contact') }}" class="mx-2">Kontak</a>
        </div>
        &copy; {{ date('Y') }} PhysioTherapy. All rights reserved.
    </div>
</footer>
