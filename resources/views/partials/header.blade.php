<header class="bg-white shadow">
    <div class="container mx-auto px-4 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="https://via.placeholder.com/48x48.png?text=P" alt="logo" class="h-10 w-10 rounded-full" />
            <a href="{{ route('beranda') }}" class="text-lg font-bold">PhysioTherapy</a>
        </div>

        <div class="hidden md:flex space-x-4">
            <a href="{{ route('beranda') }}" class="text-gray-600 hover:text-gray-900">Beranda</a>
            <a href="{{ route('services.index') }}" class="text-gray-600 hover:text-gray-900">Services</a>
            <a href="{{ route('posts.index') }}" class="text-gray-600 hover:text-gray-900">Blog</a>
            <a href="{{ route('contact') }}" class="text-gray-600 hover:text-gray-900">Contact</a>
        </div>

        <div class="md:hidden">
            <button id="mobile-menu-toggle" class="p-2 rounded-md bg-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="md:hidden hidden px-4 pb-4">
    <a href="{{ route('beranda') }}" class="block py-2">Beranda</a>
    <a href="{{ route('services.index') }}" class="block py-2">Services</a>
    <a href="{{ route('posts.index') }}" class="block py-2">Blog</a>
    <a href="{{ route('contact') }}" class="block py-2">Contact</a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            var btn = document.getElementById('mobile-menu-toggle');
            var menu = document.getElementById('mobile-menu');
            if (btn) btn.addEventListener('click', function(){
                if (menu.classList.contains('hidden')) menu.classList.remove('hidden'); else menu.classList.add('hidden');
            });
        });
    </script>
</header>
