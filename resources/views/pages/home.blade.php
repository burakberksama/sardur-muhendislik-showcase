@extends('layouts.app')

@section('title', 'Sardur Mühendislik - Antalya Endüstriyel Baca Temizleme')
@section('meta_description', 'Antalya\'da 13 yılı aşkın tecrübemizle endüstriyel baca temizleme, yağlı kanal temizleme, davlumbaz temizleme ve havalandırma sistemleri hizmeti sunuyoruz. 7/24 destek.')

@section('content')
<!-- Hero Section -->
<section class="relative h-[600px] md:h-[700px] flex items-center">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero-bg.jpg') }}"
            alt="Baca Temizleme"
            class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-dark/70"></div>
    </div>

    <!-- ... rest of content ... -->

    <!-- Content -->
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-3xl">
            <span class="inline-block bg-primary-500 text-white px-4 py-2 rounded-full text-sm font-medium mb-6">
                Sardur Mühendislik
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
                Antalya Baca Temizleme
            </h1>
            <p class="text-xl text-gray-300 mb-8">
                13 yılı aşkın tecrübemizle endüstriyel tesisler için güvenli, profesyonel ve mevzuata uygun çözümler sunuyoruz.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('contact') }}" class="bg-primary-500 hover:bg-primary-600 text-white px-8 py-4 rounded-lg font-semibold text-center transition">
                    Teklif Alın
                </a>
                <a href="{{ route('services') }}" class="bg-white/10 hover:bg-white/20 text-white border border-white/30 px-8 py-4 rounded-lg font-semibold text-center transition">
                    Hizmetlerimiz
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-dark mb-4">Hizmetlerimiz</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Endüstriyel tesisler için kapsamlı baca temizleme ve bakım hizmetleri sunuyoruz.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service Card 1 -->
            <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition group">
                <div class="w-14 h-14 bg-primary-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary-500 transition">
                    <svg class="w-7 h-7 text-primary-500 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-dark mb-2">Temizlik Hizmetleri</h3>
                <p class="text-gray-600">Yağlı kanal, davlumbaz ve baca temizliklerini profesyonel olarak yapıyoruz.</p>
            </div>

            <!-- Service Card 2 -->
            <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition group">
                <div class="w-14 h-14 bg-primary-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary-500 transition">
                    <svg class="w-7 h-7 text-primary-500 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-dark mb-2">Havalandırma Sistemlerinin İmalatı</h3>
                <p class="text-gray-600">Havalandırma sistemlerinin kurulum ve bakımını sağlıyoruz.</p>
            </div>

            <!-- Service Card 3 -->
            <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition group">
                <div class="w-14 h-14 bg-primary-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary-500 transition">
                    <svg class="w-7 h-7 text-primary-500 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-dark mb-2">Bitkisel Atık Yağ Toplanması</h3>
                <p class="text-gray-600">Bitkisel atık yağlarınızı çevreye duyarlı şekilde topluyoruz.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-primary-500">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center text-white">
            <div>
                <div class="text-4xl md:text-5xl font-bold mb-2">13+</div>
                <div class="text-primary-100">Yıllık Deneyim</div>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-bold mb-2">500+</div>
                <div class="text-primary-100">Tamamlanan Proje</div>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-bold mb-2">%100</div>
                <div class="text-primary-100">Müşteri Memnuniyeti</div>
            </div>
            <div>
                <div class="text-4xl md:text-5xl font-bold mb-2">7/24</div>
                <div class="text-primary-100">Destek</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-dark mb-4">
            Ücretsiz Keşif ve Teklif İçin
        </h2>
        <p class="text-gray-600 mb-8 max-w-2xl mx-auto">
            Uzman ekibimiz sizin için en uygun çözümü sunmak için hazır. Hemen iletişime geçin.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:+905353191123" class="inline-flex items-center justify-center bg-primary-500 hover:bg-primary-600 text-white px-8 py-4 rounded-lg font-semibold transition">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                </svg>
                0535 319 11 23
            </a>
            <a href="tel:+905431470007" class="inline-flex items-center justify-center bg-primary-500 hover:bg-primary-600 text-white px-8 py-4 rounded-lg font-semibold transition">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                </svg>
                0543 147 00 07
            </a>
        </div>
    </div>
</section>
@endsection