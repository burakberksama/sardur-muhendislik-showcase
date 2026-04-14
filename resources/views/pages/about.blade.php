@extends('layouts.app')

@section('title', 'Hakkımızda - Sardur Mühendislik')
@section('meta_description', 'Sardur Mühendislik olarak 13 yılı aşkın deneyimimizle Antalya\'da endüstriyel baca ve yağlı kanal temizliği yapıyoruz. Uzman kadro, güvenilir hizmet.')

@section('content')
<!-- Page Header -->
<section class="relative py-20 bg-dark">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/about-header.jpg') }}"
            alt="Hakkımızda"
            class="w-full h-full object-cover opacity-30">
    </div>
    <div class="container mx-auto px-4 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Hakkımızda</h1>
        <nav class="flex justify-center" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2 text-gray-300">
                <li><a href="{{ route('home') }}" class="hover:text-primary-400">Anasayfa</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-primary-400">Hakkımızda</li>
            </ol>
        </nav>
    </div>
</section>

<!-- About Content -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Image -->
            <div class="relative">
                <img src="{{ asset('images/hero-bg.jpg') }}"
                    alt="Sardur Mühendislik Ekibi"
                    class="rounded-xl shadow-lg w-full">
                <div class="absolute -bottom-6 -right-6 bg-primary-500 text-white p-6 rounded-xl shadow-lg hidden md:block">
                    <div class="text-4xl font-bold">13+</div>
                    <div class="text-sm">Yıllık Deneyim</div>
                </div>
            </div>

            <!-- Content -->
            <div>
                <span class="text-primary-500 font-semibold">Bizi Tanıyın</span>
                <h2 class="text-3xl md:text-4xl font-bold text-dark mt-2 mb-6">
                    Sardur Mühendislik
                </h2>
                <p class="text-gray-600 mb-4">
                    Sardur Mühendislik olarak 13 yılı aşkın deneyimimizle yağlı kanal ve kuru baca temizliğinizi yapmaktayız.
                    Alanında deneyimli personellerimiz, mühendis ve uzman kadromuzla firmanıza ait yağlı kanal ve
                    bacalarınızın temizliğini yaparken işletmenizin güvenliğini çevresel gereksinimlerle harmanlayarak
                    yapılan işe farkındalık katmaktadır.
                </p>
                <p class="text-gray-600 mb-4">
                    Yapılan işin sadece yağlı kanal ve baca temizliği olmadığı bilincinde olan firmamız, buz dağının
                    görünmeyen yüzüne odaklanmaktadır. Müşteri memnuniyetini ilke edinen firmamız temizlik yapılan
                    yerdeki tüm iş güvenliği ve çevre alanındaki danışmanlık ihtiyaçlarınızı siz söylemeden karşılamaktadır.
                </p>
                <p class="text-gray-600 mb-6">
                    Çevre ve İnsan Sağlığına saygılı olan SARDUR MÜHENDİSLİK olarak; kullanılan tüm kimyasalların
                    seçiminde dikkatli davranılarak çevre ve insan sağlığına zarar vermemesine dikkat edilmektedir.
                </p>

                <!-- Features -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-primary-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">Uzman Kadro</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-primary-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">Kaliteli Hizmet</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-primary-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">Güvenilir Çözümler</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-primary-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">7/24 Destek</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Mission -->
            <div class="bg-white p-8 rounded-xl shadow-sm">
                <div class="w-14 h-14 bg-primary-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-dark mb-4">Misyonumuz</h3>
                <p class="text-gray-600">
                    Endüstriyel tesislerin baca ve havalandırma sistemlerini en yüksek standartlarda temizleyerek,
                    yangın riskini minimize etmek ve işletmelerin güvenliğini sağlamak. Müşteri memnuniyetini
                    ön planda tutarak, çevre dostu uygulamalarla hizmet vermek.
                </p>
            </div>

            <!-- Vision -->
            <div class="bg-white p-8 rounded-xl shadow-sm">
                <div class="w-14 h-14 bg-secondary-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-dark mb-4">Vizyonumuz</h3>
                <p class="text-gray-600">
                    Türkiye'nin en güvenilir ve tercih edilen endüstriyel baca temizleme firması olmak.
                    Sektörde öncü teknolojileri kullanarak, sürdürülebilir ve çevre dostu çözümler sunmak.
                    Müşterilerimizle uzun vadeli iş ortaklıkları kurmak.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <span class="text-primary-500 font-semibold">Neden Biz?</span>
            <h2 class="text-3xl md:text-4xl font-bold text-dark mt-2">Bizi Tercih Etmeniz İçin Nedenler</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Reason 1 -->
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-dark mb-2">Sertifikalı Hizmet</h3>
                <p class="text-gray-600 text-sm">Antalya Büyükşehir Belediyesi İtfaiye Daire Başkanlığı yetkili firma</p>
            </div>

            <!-- Reason 2 -->
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-dark mb-2">Hızlı Hizmet</h3>
                <p class="text-gray-600 text-sm">Zamanında ve hızlı müdahale ile işlerinizi aksatmadan tamamlıyoruz</p>
            </div>

            <!-- Reason 3 -->
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-dark mb-2">Güvenlik Odaklı</h3>
                <p class="text-gray-600 text-sm">İş güvenliği standartlarına tam uyum ile çalışıyoruz</p>
            </div>

            <!-- Reason 4 -->
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-dark mb-2">Çevre Dostu</h3>
                <p class="text-gray-600 text-sm">Çevre ve insan sağlığına zarar vermeyen kimyasallar kullanıyoruz</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-primary-500">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
            Profesyonel Hizmet İçin Bizi Arayın
        </h2>
        <p class="text-primary-100 mb-8 max-w-2xl mx-auto">
            Ücretsiz keşif ve fiyat teklifi için hemen iletişime geçin.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:+905353191123" class="inline-flex items-center justify-center bg-white hover:bg-gray-100 text-primary-500 px-8 py-4 rounded-lg font-semibold transition">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                </svg>
                0535 319 11 23
            </a>
            <a href="tel:+905431470007" class="inline-flex items-center justify-center bg-white hover:bg-gray-100 text-primary-500 px-8 py-4 rounded-lg font-semibold transition">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                </svg>
                0543 147 00 07
            </a>
        </div>
</section>
@endsection