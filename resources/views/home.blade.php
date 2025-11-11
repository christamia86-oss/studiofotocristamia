@extends('layouts.app')

@section('title', 'LensCraft Studio - Capture Your Moment')

@section('content')
    {{-- Hero Section --}}
    <section class="relative h-screen flex items-center justify-center bg-cover bg-center" 
        style="background-image: url('/images/hero-studio.jpg');">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="relative text-center z-10 px-6">
            <h1 class="text-5xl md:text-6xl font-bold photo-gradient-text mb-4">
                Abadikan Setiap Momen Berharga Anda
            </h1>
            <p class="text-gray-200 max-w-2xl mx-auto mb-6">
                Kami menghadirkan pengalaman fotografi profesional untuk pernikahan, produk, potret, dan kenangan Anda yang tak ternilai.
            </p>
            <a href="#portfolio" 
               class="bg-yellow-500 text-gray-900 font-semibold px-6 py-3 rounded-full hover:bg-yellow-400 transition-all duration-300 hover-lift">
                Lihat Portofolio
            </a>
        </div>
    </section>

    {{-- About Section --}}
    <section id="about" class="py-20 bg-[#121212] text-center">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-6 photo-gradient-text">Tentang Kami</h2>
            <p class="text-gray-300 leading-relaxed">
                <strong>LensCraft Studio</strong> adalah studio foto profesional yang berkomitmen mengabadikan setiap momen dengan sentuhan artistik dan teknologi fotografi terkini.
                Tim kami terdiri dari fotografer berpengalaman yang memahami setiap detail cahaya, ekspresi, dan emosi untuk menciptakan hasil yang memukau.
            </p>
        </div>
    </section>

    {{-- Portfolio Section --}}
    <section id="portfolio" class="py-20 bg-[#1a1a1a]">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-10 photo-gradient-text">Portofolio Kami</h2>

            <div class="grid md:grid-cols-3 sm:grid-cols-2 gap-8">
                @foreach (['wedding', 'portrait', 'product', 'family', 'outdoor', 'studio'] as $item)
                    <div class="overflow-hidden rounded-2xl hover-lift">
                        <img src="/images/{{ $item }}.jpg" alt="{{ ucfirst($item) }} Photography" 
                             class="w-full h-64 object-cover hover:scale-110 transition-transform duration-500">
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Services Section --}}
    <section id="services" class="py-20 bg-[#121212] text-center">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-10 photo-gradient-text">Layanan Kami</h2>
            <div class="grid md:grid-cols-3 gap-10">
                <div class="bg-[#1f1f1f] p-8 rounded-2xl hover-lift">
                    <h3 class="text-xl font-semibold mb-4">Foto Pernikahan</h3>
                    <p class="text-gray-400">Tangkap keindahan hari spesial Anda dengan gaya dokumenter dan elegan.</p>
                </div>
                <div class="bg-[#1f1f1f] p-8 rounded-2xl hover-lift">
                    <h3 class="text-xl font-semibold mb-4">Potret Pribadi</h3>
                    <p class="text-gray-400">Abadikan diri Anda dengan pencahayaan profesional dan ekspresi natural.</p>
                </div>
                <div class="bg-[#1f1f1f] p-8 rounded-2xl hover-lift">
                    <h3 class="text-xl font-semibold mb-4">Foto Produk</h3>
                    <p class="text-gray-400">Ciptakan tampilan produk yang menarik dan meningkatkan nilai jual visual Anda.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Contact Section --}}
    <section id="contact" class="py-20 photo-gradient-bg text-center text-white">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-6">Hubungi Kami</h2>
            <p class="mb-6">Ingin booking sesi foto atau memiliki pertanyaan? Kami siap membantu Anda!</p>
            <a href="mailto:info@lenscraftstudio.com" 
               class="bg-white text-gray-900 font-semibold px-8 py-3 rounded-full hover:bg-gray-200 transition-all duration-300 hover-lift">
                Kirim Email
            </a>
        </div>
    </section>
@endsection
