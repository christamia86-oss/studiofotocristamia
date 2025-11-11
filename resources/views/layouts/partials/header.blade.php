<header class="fixed top-0 left-0 w-full z-50 bg-[#0f0f0f]/80 backdrop-blur-md shadow-lg">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        {{-- Logo --}}
        <a href="{{ url('/') }}" class="flex items-center space-x-2">
            <img src="/images/logo.png" alt="LensCraft Logo" class="w-10 h-10 object-cover rounded-full">
            <span class="text-2xl font-semibold photo-gradient-text">LensCraft</span>
        </a>

        {{-- Navbar --}}
        <nav class="hidden md:flex space-x-8 text-gray-300 font-medium">
            <a href="#about" class="hover:text-yellow-400 transition">Tentang</a>
            <a href="#portfolio" class="hover:text-yellow-400 transition">Portofolio</a>
            <a href="#services" class="hover:text-yellow-400 transition">Layanan</a>
            <a href="#contact" class="hover:text-yellow-400 transition">Kontak</a>
        </nav>

        {{-- Tombol Kontak --}}
        <a href="#contact" 
           class="hidden md:inline-block bg-yellow-500 text-gray-900 font-semibold px-5 py-2 rounded-full hover:bg-yellow-400 transition hover-lift">
           Booking Sekarang
        </a>

        {{-- Mobile Menu Button --}}
        <button id="menu-toggle" class="md:hidden text-gray-300 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h16m-7 6h7" />
            </svg>
        </button>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden bg-[#1a1a1a] md:hidden px-6 py-4 space-y-4">
        <a href="#about" class="block text-gray-300 hover:text-yellow-400">Tentang</a>
        <a href="#portfolio" class="block text-gray-300 hover:text-yellow-400">Portofolio</a>
        <a href="#services" class="block text-gray-300 hover:text-yellow-400">Layanan</a>
        <a href="#contact" class="block text-gray-300 hover:text-yellow-400">Kontak</a>
    </div>

    <script>
        // Toggle menu mobile
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</header>

{{-- Spacer agar konten tidak tertutup navbar --}}
<div class="h-20"></div>
