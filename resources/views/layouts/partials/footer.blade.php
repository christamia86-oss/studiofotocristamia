<footer class="bg-[#0f0f0f] border-t border-gray-700 py-10">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-10 text-gray-300">
        {{-- Kolom 1: Logo dan deskripsi --}}
        <div>
            <div class="flex items-center space-x-2 mb-4">
                <img src="/images/logo.png" alt="LensCraft Logo" class="w-10 h-10 object-cover rounded-full">
                <span class="text-2xl font-semibold photo-gradient-text">LensCraft Studio</span>
            </div>
            <p class="text-gray-400 text-sm">
                Menangkap setiap momen dengan presisi dan rasa. Dari potret pribadi hingga event besar — setiap jepretan punya cerita.
            </p>
        </div>

        {{-- Kolom 2: Navigasi --}}
        <div>
            <h3 class="text-lg font-semibold mb-4 text-yellow-400">Navigasi</h3>
            <ul class="space-y-2">
                <li><a href="#about" class="hover:text-yellow-400 transition">Tentang</a></li>
                <li><a href="#portfolio" class="hover:text-yellow-400 transition">Portofolio</a></li>
                <li><a href="#services" class="hover:text-yellow-400 transition">Layanan</a></li>
                <li><a href="#contact" class="hover:text-yellow-400 transition">Kontak</a></li>
            </ul>
        </div>

        {{-- Kolom 3: Kontak & Sosial Media --}}
        <div>
            <h3 class="text-lg font-semibold mb-4 text-yellow-400">Hubungi Kami</h3>
            <p class="text-sm text-gray-400 mb-4">Email: info@lenscraftstudio.com</p>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-yellow-400 transition" aria-label="Instagram">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h10a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V9a2 2 0 012-2z" />
                        <circle cx="12" cy="13" r="3" />
                        <path d="M16.5 7.5h.01" />
                    </svg>
                </a>
                <a href="#" class="hover:text-yellow-400 transition" aria-label="Facebook">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M22 12.07C22 6.48 17.52 2 12 2S2 6.48 2 12.07C2 17.1 5.66 21.25 10.44 22v-7h-3v-3h3V9.5c0-3 1.79-4.67 4.53-4.67 1.31 0 2.68.23 2.68.23v3h-1.51c-1.49 0-1.95.93-1.95 1.88V12h3.32l-.53 3h-2.79v7C18.34 21.25 22 17.1 22 12.07z"/>
                    </svg>
                </a>
                <a href="#" class="hover:text-yellow-400 transition" aria-label="WhatsApp">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16.72 13.7c-.23-.12-1.36-.67-1.57-.75-.21-.08-.36-.12-.52.12-.16.24-.6.75-.74.9-.14.16-.27.18-.5.06a6.35 6.35 0 01-1.86-1.15 6.84 6.84 0 01-1.26-1.57c-.13-.22-.01-.34.1-.46.11-.11.25-.3.37-.45.12-.15.16-.25.24-.42.08-.17.04-.31-.02-.43-.06-.12-.52-1.25-.71-1.7-.19-.45-.38-.39-.52-.4-.13 0-.28-.01-.43-.01-.15 0-.4.06-.61.3-.21.24-.8.78-.8 1.9 0 1.12.82 2.2.94 2.35.12.15 1.61 2.47 3.91 3.46 2.3.99 2.3.66 2.71.62.41-.04 1.36-.55 1.55-1.08.19-.53.19-.98.13-1.08-.06-.1-.21-.16-.44-.28z" />
                        <path d="M12 21c4.97 0 9-4.03 9-9s-4.03-9-9-9S3 7.03 3 12c0 1.48.36 2.86 1 4.09L3 21l4.09-1C8.14 20.64 9.52 21 11 21h1z"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <div class="mt-10 text-center text-gray-500 text-sm border-t border-gray-800 pt-6">
        © {{ date('Y') }} LensCraft Studio. Semua hak cipta dilindungi.
    </div>
</footer>
