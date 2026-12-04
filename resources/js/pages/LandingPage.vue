<template>
    <div
        ref="landingRootElement"
        class="landing-page min-h-screen"
        data-landing-root
    >
        <Head :title="head?.title" />
        <!-- Navigation -->
        <header
            class="fixed top-0 left-0 z-50 h-20 w-full border-b border-slate-200/90 bg-white/90 shadow-sm backdrop-blur-xl"
        >
            <div
                class="mx-auto flex h-full w-full max-w-[1440px] items-center justify-between gap-3 px-4 sm:gap-8 sm:px-8 lg:px-12"
            >
                <button
                    type="button"
                    class="flex min-w-0 shrink cursor-pointer items-center gap-2.5 rounded-lg text-left focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600 sm:shrink-0 sm:gap-3"
                    @click="scrollToTop"
                    aria-label="Kembali ke Beranda"
                >
                    <img
                        src="/favicon_io/apple-touch-icon.png"
                        alt=""
                        class="h-10 w-10 shrink-0 rounded-full object-cover"
                    />
                    <span class="flex min-w-0 flex-col">
                        <span
                            class="truncate text-sm font-bold tracking-tight whitespace-nowrap text-slate-900 sm:text-base"
                        >
                            {{ businessName }}
                        </span>
                        <span
                            class="max-w-[200px] text-[10px] leading-tight break-words text-slate-500 sm:max-w-[260px] sm:text-xs lg:max-w-[320px]"
                        >
                            {{ businessService || 'Sewa Perlengkapan Event' }}
                        </span>
                    </span>
                </button>

                <nav
                    aria-label="Menu utama"
                    class="hidden items-center gap-6 lg:flex"
                >
                    <button
                        type="button"
                        class="shrink-0 cursor-pointer text-sm font-medium whitespace-nowrap transition-colors"
                        :class="
                            activeSection === 'hero'
                                ? 'text-blue-700 underline underline-offset-8'
                                : 'text-slate-700 hover:text-blue-700'
                        "
                        :aria-current="
                            activeSection === 'hero' ? 'location' : undefined
                        "
                        @click="scrollToTop"
                    >
                        Beranda
                    </button>
                    <Link
                        href="/layanan"
                        class="shrink-0 cursor-pointer text-sm font-medium whitespace-nowrap transition-colors"
                        :class="
                            activeSection === 'services'
                                ? 'text-blue-700 underline underline-offset-8'
                                : 'text-slate-700 hover:text-blue-700'
                        "
                        :aria-current="
                            activeSection === 'services'
                                ? 'location'
                                : undefined
                        "
                    >
                        Layanan
                    </Link>
                    <button
                        type="button"
                        class="shrink-0 cursor-pointer text-sm font-medium whitespace-nowrap transition-colors"
                        :class="
                            activeSection === 'catalog'
                                ? 'text-blue-700 underline underline-offset-8'
                                : 'text-slate-700 hover:text-blue-700'
                        "
                        :aria-current="
                            activeSection === 'catalog' ? 'location' : undefined
                        "
                        @click="scrollToSection('catalog')"
                    >
                        Katalog
                    </button>
                    <Link
                        href="/proyek"
                        class="shrink-0 cursor-pointer text-sm font-medium whitespace-nowrap transition-colors"
                        :class="
                            activeSection === 'projects'
                                ? 'text-blue-700 underline underline-offset-8'
                                : 'text-slate-700 hover:text-blue-700'
                        "
                    >
                        Proyek
                    </Link>
                    <button
                        type="button"
                        class="shrink-0 cursor-pointer text-sm font-medium whitespace-nowrap transition-colors"
                        :class="
                            activeSection === 'artikel'
                                ? 'text-blue-700 underline underline-offset-8'
                                : 'text-slate-700 hover:text-blue-700'
                        "
                        :aria-current="
                            activeSection === 'artikel' ? 'location' : undefined
                        "
                        @click="scrollToSection('artikel')"
                    >
                        Artikel
                    </button>
                    <div class="relative">
                        <button
                            type="button"
                            class="flex shrink-0 cursor-pointer items-center gap-1 text-sm font-medium whitespace-nowrap transition-colors"
                            :class="
                                isMoreSectionActive
                                    ? 'text-blue-700 underline underline-offset-8'
                                    : 'text-slate-700 hover:text-blue-700'
                            "
                            :aria-expanded="isLainnyaOpen"
                            :aria-current="
                                isMoreSectionActive ? 'location' : undefined
                            "
                            aria-haspopup="menu"
                            @click="isLainnyaOpen = !isLainnyaOpen"
                        >
                            Lainnya
                            <ChevronDown
                                class="h-4 w-4 transition-transform duration-200"
                                :class="isLainnyaOpen ? 'rotate-180' : ''"
                                aria-hidden="true"
                            />
                        </button>
                        <div
                            v-if="isLainnyaOpen"
                            role="menu"
                            class="absolute top-10 right-0 w-52 rounded-xl border border-slate-200 bg-white p-1.5 shadow-xl"
                        >
                            <button
                                type="button"
                                role="menuitem"
                                class="block w-full cursor-pointer rounded-lg px-3 py-2 text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-700"
                                @click="
                                    scrollToSection('gallery');
                                    isLainnyaOpen = false;
                                "
                            >
                                Galeri Instalasi
                            </button>
                            <button
                                type="button"
                                role="menuitem"
                                class="block w-full cursor-pointer rounded-lg px-3 py-2 text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-700"
                                @click="
                                    scrollToSection('tentang-kami');
                                    isLainnyaOpen = false;
                                "
                            >
                                Tentang Kami
                            </button>
                            <button
                                type="button"
                                role="menuitem"
                                class="block w-full cursor-pointer rounded-lg px-3 py-2 text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-700"
                                @click="
                                    scrollToSection('testimonial');
                                    isLainnyaOpen = false;
                                "
                            >
                                Testimoni
                            </button>
                            <button
                                type="button"
                                role="menuitem"
                                class="block w-full cursor-pointer rounded-lg px-3 py-2 text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-700"
                                @click="
                                    scrollToSection('faq');
                                    isLainnyaOpen = false;
                                "
                            >
                                FAQ
                            </button>
                            <button
                                type="button"
                                role="menuitem"
                                class="block w-full cursor-pointer rounded-lg px-3 py-2 text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-700"
                                @click="
                                    scrollToSection('maps');
                                    isLainnyaOpen = false;
                                "
                            >
                                Lokasi Kami
                            </button>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="shrink-0 cursor-pointer text-sm font-medium whitespace-nowrap transition-colors"
                        :class="
                            activeSection === 'contact'
                                ? 'text-blue-700 underline underline-offset-8'
                                : 'text-slate-700 hover:text-blue-700'
                        "
                        :aria-current="
                            activeSection === 'contact' ? 'location' : undefined
                        "
                        @click="scrollToSection('contact')"
                    >
                        Kontak
                    </button>
                </nav>

                <div class="shrink-0 lg:hidden">
                    <button
                        type="button"
                        aria-label="Buka menu navigasi"
                        :aria-expanded="mobileMenuOpen"
                        aria-controls="landing-mobile-menu"
                        class="cursor-pointer p-1"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                    >
                        <svg
                            stroke="currentColor"
                            fill="currentColor"
                            stroke-width="0"
                            viewBox="0 0 20 20"
                            aria-hidden="true"
                            class="h-7 w-7"
                            height="1em"
                            width="1em"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                fill-rule="evenodd"
                                d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                                clip-rule="evenodd"
                            ></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu Backdrop -->
            <div
                v-if="mobileMenuOpen"
                class="fixed inset-0 z-[55] bg-black/40 lg:hidden"
                aria-hidden="true"
                @click="mobileMenuOpen = false"
            ></div>

            <!-- Mobile Menu -->
            <div
                id="landing-mobile-menu"
                class="fixed top-0 right-0 z-[60] flex h-full w-[85%] max-w-xs flex-col border-l border-gray-200 bg-white/95 shadow-2xl backdrop-blur-xl transition-transform duration-300 lg:hidden"
                :class="mobileMenuOpen ? 'translate-x-0' : 'translate-x-full'"
                :aria-hidden="!mobileMenuOpen"
            >
                <div
                    class="flex shrink-0 items-center justify-between border-b p-5"
                >
                    <p class="text-lg font-semibold">Menu</p>
                    <button
                        type="button"
                        aria-label="Tutup menu"
                        class="p-1"
                        @click="mobileMenuOpen = false"
                    >
                        <svg
                            stroke="currentColor"
                            fill="currentColor"
                            stroke-width="0"
                            viewBox="0 0 20 20"
                            aria-hidden="true"
                            class="h-7 w-7"
                            height="1em"
                            width="1em"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"
                            ></path>
                        </svg>
                    </button>
                </div>
                <nav
                    aria-label="Menu seluler"
                    class="flex-1 overflow-y-auto overscroll-contain px-5 pt-4 pb-10"
                >
                    <div class="flex flex-col gap-1">
                        <button
                            type="button"
                            class="block w-full rounded-lg px-3 py-3 text-left font-semibold transition hover:bg-blue-50"
                            :class="
                                activeSection === 'hero'
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'text-gray-800'
                            "
                            :aria-current="
                                activeSection === 'hero' ? 'location' : undefined
                            "
                            @click="
                                scrollToTop();
                                mobileMenuOpen = false;
                            "
                        >
                            Beranda
                        </button>
                        <Link
                            href="/layanan"
                            :aria-current="
                                activeSection === 'services'
                                    ? 'location'
                                    : undefined
                            "
                            :class="
                                activeSection === 'services'
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'text-gray-800'
                            "
                            class="block w-full rounded-lg px-3 py-3 text-left font-semibold transition hover:bg-blue-50"
                            >Layanan</Link
                        >
                        <button
                            type="button"
                            class="block w-full rounded-lg px-3 py-3 text-left font-semibold transition hover:bg-blue-50"
                            :class="
                                activeSection === 'catalog'
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'text-gray-800'
                            "
                            :aria-current="
                                activeSection === 'catalog'
                                    ? 'location'
                                    : undefined
                            "
                            @click="
                                scrollToSection('catalog');
                                mobileMenuOpen = false;
                            "
                        >
                            Katalog
                        </button>
                        <Link
                            href="/proyek"
                            class="block w-full rounded-lg px-3 py-3 text-left font-semibold text-gray-800 transition hover:bg-blue-50"
                            >Proyek</Link
                        >
                        <button
                            type="button"
                            class="block w-full rounded-lg px-3 py-3 text-left font-semibold transition hover:bg-blue-50"
                            :class="
                                activeSection === 'artikel'
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'text-gray-800'
                            "
                            :aria-current="
                                activeSection === 'artikel'
                                    ? 'location'
                                    : undefined
                            "
                            @click="
                                scrollToSection('artikel');
                                mobileMenuOpen = false;
                            "
                        >
                            Artikel
                        </button>
                        <button
                            type="button"
                            class="block w-full rounded-lg px-3 py-3 text-left font-semibold transition hover:bg-blue-50"
                            :class="
                                activeSection === 'gallery'
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'text-gray-800'
                            "
                            :aria-current="
                                activeSection === 'gallery'
                                    ? 'location'
                                    : undefined
                            "
                            @click="
                                scrollToSection('gallery');
                                mobileMenuOpen = false;
                            "
                        >
                            Galeri
                        </button>
                        <button
                            type="button"
                            class="block w-full rounded-lg px-3 py-3 text-left font-semibold transition hover:bg-blue-50"
                            :class="
                                activeSection === 'tentang-kami'
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'text-gray-800'
                            "
                            :aria-current="
                                activeSection === 'tentang-kami'
                                    ? 'location'
                                    : undefined
                            "
                            @click="
                                scrollToSection('tentang-kami');
                                mobileMenuOpen = false;
                            "
                        >
                            Tentang Kami
                        </button>
                        <button
                            type="button"
                            class="block w-full rounded-lg px-3 py-3 text-left font-semibold transition hover:bg-blue-50"
                            :class="
                                activeSection === 'testimonial'
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'text-gray-800'
                            "
                            :aria-current="
                                activeSection === 'testimonial'
                                    ? 'location'
                                    : undefined
                            "
                            @click="
                                scrollToSection('testimonial');
                                mobileMenuOpen = false;
                            "
                        >
                            Testimoni
                        </button>
                        <button
                            type="button"
                            class="block w-full rounded-lg px-3 py-3 text-left font-semibold transition hover:bg-blue-50"
                            :class="
                                activeSection === 'faq'
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'text-gray-800'
                            "
                            :aria-current="
                                activeSection === 'faq' ? 'location' : undefined
                            "
                            @click="
                                scrollToSection('faq');
                                mobileMenuOpen = false;
                            "
                        >
                            FAQ
                        </button>
                        <button
                            type="button"
                            class="block w-full rounded-lg px-3 py-3 text-left font-semibold transition hover:bg-blue-50"
                            :class="
                                activeSection === 'maps'
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'text-gray-800'
                            "
                            :aria-current="
                                activeSection === 'maps'
                                    ? 'location'
                                    : undefined
                            "
                            @click="
                                scrollToSection('maps');
                                mobileMenuOpen = false;
                            "
                        >
                            Lokasi Kami
                        </button>
                    </div>
                    <p
                        class="mt-6 mb-1 px-3 text-xs font-semibold tracking-wide text-gray-400 uppercase"
                    >
                        Informasi
                    </p>
                    <div class="flex flex-col gap-1">
                        <button
                            type="button"
                            class="block w-full rounded-lg px-3 py-3 text-left font-medium font-semibold transition hover:bg-blue-50"
                            :class="
                                activeSection === 'contact'
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'text-gray-800'
                            "
                            :aria-current="
                                activeSection === 'contact'
                                    ? 'location'
                                    : undefined
                            "
                            @click="
                                scrollToSection('contact');
                                mobileMenuOpen = false;
                            "
                        >
                            Kontak
                        </button>
                    </div>
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <section
            id="top"
            data-landing-section="hero"
            class="landing-section px-3 pt-24 pb-8 sm:px-6 lg:px-8"
        >
            <div
                class="relative mx-auto max-w-[1380px] overflow-hidden rounded-3xl bg-[#0d0f16] shadow-2xl"
            >
                <img
                    :key="`hero-bg-${currentProductSlideIndex}-${heroBackgroundImage}`"
                    :src="heroBackgroundImage"
                    :alt="currentHeroProduct?.name || 'Setup perlengkapan event'"
                    class="absolute inset-0 h-full w-full object-cover object-center opacity-55 transition-opacity duration-500"
                    @error="handleHeroBackgroundError"
                />
                <div
                    aria-hidden="true"
                    class="absolute inset-0 bg-gradient-to-r from-[#0d0f16]/90 via-[#0d0f16]/65 to-[#0d0f16]/45"
                ></div>

                <div
                    class="relative z-10 mx-auto max-w-[1600px] px-4 pt-4 pb-10 sm:px-6 sm:pt-6 sm:pb-14 lg:px-16"
                >
                    <div
                        class="grid grid-cols-1 items-center gap-10 md:grid-cols-2"
                    >
                        <div class="flex flex-col gap-5">
                            <span
                                class="w-fit rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs text-white"
                            >
                                Sewa Perlengkapan Event Profesional · Bekasi &amp;
                                Jabodetabek
                            </span>
                            <h1
                                class="max-w-3xl bg-linear-to-r from-[#f6e7d4] via-white to-[#dcc7a1] bg-clip-text text-3xl leading-tight font-extrabold text-transparent text-balance sm:text-4xl lg:text-5xl"
                            >
                                Sewa Blower, Kursi, AC, Genset &amp;
                                Perlengkapan Event Bekasi
                            </h1>
                            <p
                                class="max-w-xl text-sm text-white/90 sm:text-base sm:leading-7"
                            >
                                {{
                                    businessService ||
                                    'Perlengkapan terawat, pengiriman tepat waktu, dan instalasi profesional untuk wedding, gathering, konser, serta berbagai acara.'
                                }}
                            </p>
                            <div class="flex flex-wrap gap-3">
                                <button
                                    type="button"
                                    @click="scrollToSection('contact')"
                                    class="rounded-full bg-linear-to-r from-[#f5e6d3] to-[#e8d5b5] px-6 py-3 font-semibold text-gray-900 shadow-lg transition hover:scale-[1.03]"
                                >
                                    Konsultasi Gratis
                                </button>
                                <Link
                                    href="/layanan"
                                    class="rounded-full border border-white/20 px-4 py-3 text-sm text-white transition hover:bg-white/10"
                                >
                                    Lihat Layanan
                                </Link>
                            </div>
                        </div>

                        <div class="relative">
                            <div
                                v-if="featuredProducts.length > 0"
                                class="rounded-3xl border border-white/10 bg-[#10121b]/90 p-4 shadow-xl backdrop-blur sm:p-5"
                            >
                                <div
                                    class="mt-1 grid grid-cols-2 gap-2 sm:hidden"
                                >
                                    <button
                                        v-for="product in heroPreviewProducts"
                                        :key="`mobile-${product.id}`"
                                        type="button"
                                        class="relative aspect-square w-full overflow-hidden rounded-xl"
                                        :aria-label="`Lihat ${product.name}`"
                                        @click="openProduct(product)"
                                    >
                                        <img
                                            :src="
                                                product.image ||
                                                referenceProductImage(
                                                    product.name,
                                                )
                                            "
                                            :alt="product.name"
                                            class="object-cover object-center"
                                            style="
                                                position: absolute;
                                                height: 100%;
                                                width: 100%;
                                                left: 0;
                                                top: 0;
                                                right: 0;
                                                bottom: 0;
                                                color: transparent;
                                            "
                                            @error="
                                                handleProductImageError(
                                                    $event,
                                                    product,
                                                )
                                            "
                                        />
                                    </button>
                                </div>
                                <div
                                    v-if="featuredProducts.length > 0"
                                    class="hidden auto-rows-[7vw] grid-cols-3 gap-3 sm:grid"
                                >
                                    <button
                                        v-for="product in heroPreviewProducts"
                                        :key="product.id"
                                        type="button"
                                        :aria-label="`Lihat ${product.name}`"
                                        class="group relative aspect-4/3 overflow-hidden rounded-xl"
                                        @click="openProduct(product)"
                                    >
                                        <img
                                            :src="
                                                product.image ||
                                                referenceProductImage(
                                                    product.name,
                                                )
                                            "
                                            :alt="product.name"
                                            class="object-cover object-center transition-transform duration-300 group-hover:scale-105"
                                            style="
                                                position: absolute;
                                                height: 100%;
                                                width: 100%;
                                                left: 0;
                                                top: 0;
                                                right: 0;
                                                bottom: 0;
                                                color: transparent;
                                            "
                                            sizes="(min-width: 1024px) 15vw, 25vw"
                                            @error="
                                                handleProductImageError(
                                                    $event,
                                                    product,
                                                )
                                            "
                                        />
                                        <div
                                            class="absolute inset-0 bg-black/20 opacity-0 transition group-hover:opacity-100"
                                        ></div>
                                    </button>
                                </div>

                                <div class="mt-8 px-1">
                                    <button
                                        v-if="featuredProducts.length > 1"
                                        type="button"
                                        aria-label="Produk sebelumnya"
                                        @click="prevProductSlide"
                                        class="absolute top-1/2 left-4 z-20 h-10 w-10 -translate-y-1/2 rounded-full border border-white/20 bg-black/25 text-white opacity-0 backdrop-blur-md transition-opacity group-hover:opacity-100 focus-visible:opacity-100"
                                    >
                                        <ChevronUp
                                            :size="20"
                                            class="-rotate-90"
                                        />
                                    </button>

                                    <button
                                        v-if="featuredProducts.length > 1"
                                        type="button"
                                        aria-label="Produk berikutnya"
                                        @click="nextProductSlide"
                                        class="absolute top-1/2 right-4 z-20 h-10 w-10 -translate-y-1/2 rounded-full border border-white/20 bg-black/25 text-white opacity-0 backdrop-blur-md transition-opacity group-hover:opacity-100 focus-visible:opacity-100"
                                    >
                                        <ChevronUp
                                            :size="20"
                                            class="rotate-90"
                                        />
                                    </button>
                                    <h2
                                        class="text-sm font-semibold text-white"
                                    >
                                        Preview Perlengkapan
                                    </h2>
                                    <p class="mt-1 text-xs text-white/80">
                                        Klik gambar untuk memperbesar. Cocok
                                        untuk wedding, konser, dan event
                                        outdoor.
                                    </p>
                                    <div class="mt-3 grid grid-cols-1 gap-2.5">
                                        <div
                                            class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/6 px-3 py-2.5"
                                        >
                                            <span class="text-base">❄️</span>
                                            <p
                                                class="text-xs font-medium text-white sm:text-sm"
                                            >
                                                Sewa AC & Blower
                                            </p>
                                        </div>
                                        <div
                                            class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/6 px-3 py-2.5"
                                        >
                                            <span class="text-base">⚡</span>
                                            <p
                                                class="text-xs font-medium text-white sm:text-sm"
                                            >
                                                Lighting & Sound
                                            </p>
                                        </div>
                                        <div
                                            class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/6 px-3 py-2.5"
                                        >
                                            <span class="text-base">🛠️</span>
                                            <p
                                                class="text-xs font-medium text-white sm:text-sm"
                                            >
                                                Instalasi Profesional
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Services Preview -->
        <section
            id="services"
            data-landing-section="services"
            class="mx-auto w-full max-w-7xl px-4 py-16 sm:px-8 lg:px-12"
        >
            <div
                class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"
            >
                <div class="max-w-3xl">
                    <p
                        class="text-xs font-semibold tracking-[0.2em] text-[#98794d] uppercase"
                    >
                        Layanan Utama
                    </p>
                    <h2
                        class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"
                    >
                        Sewa Perlengkapan Event Bekasi
                    </h2>
                    <p class="mt-3 text-base leading-relaxed text-slate-600">
                        Pilih perlengkapan event yang kamu butuhkan untuk
                        wedding, gathering, acara indoor, outdoor, dan berbagai
                        kebutuhan lainnya di Bekasi dan Jabodetabek.
                    </p>
                </div>

                <Link
                    href="/layanan"
                    class="inline-flex shrink-0 items-center gap-2 self-start text-sm font-semibold text-slate-900 underline underline-offset-4 transition hover:text-blue-700 sm:self-auto"
                >
                    <span>Lihat semua halaman layanan</span>
                    <ArrowRight class="h-4 w-4" />
                </Link>
            </div>

            <div class="mt-10">
                <div
                    class="mb-4 flex items-center justify-between border-b border-slate-200 pb-3"
                >
                    <h3 class="text-lg font-semibold text-slate-900">
                        Layanan Utama Kami
                    </h3>
                    <span class="text-xs font-medium text-slate-500">
                        {{ services.length }} Layanan Aktif
                    </span>
                </div>

                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    <Link
                        v-for="(service, idx) in services"
                        :key="service.id"
                        :href="`/layanan/${service.slug}`"
                        data-landing-card="service"
                        class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-slate-300 hover:shadow-md"
                    >
                        <div>
                            <div
                                class="flex items-baseline justify-between gap-4"
                            >
                                <span
                                    class="font-mono text-2xl font-bold text-[#98794d] tabular-nums"
                                >
                                    {{ String(idx + 1).padStart(2, '0') }}
                                </span>
                                <span
                                    v-if="service.region"
                                    class="text-xs text-slate-500 tabular-nums"
                                >
                                    {{ service.region }}
                                </span>
                            </div>
                            <h3
                                class="mt-3 text-lg font-bold text-slate-900 transition-colors group-hover:text-blue-700"
                            >
                                {{ service.title }}
                            </h3>
                            <p
                                class="mt-2.5 text-sm leading-relaxed text-slate-600"
                            >
                                {{ service.description }}
                            </p>
                        </div>

                        <div
                            class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4"
                        >
                            <span
                                class="inline-flex items-center gap-2 text-sm font-semibold text-slate-900 transition-colors group-hover:text-blue-700"
                            >
                                <span>Lihat Selengkapnya</span>
                                <ArrowRight
                                    class="h-4 w-4 shrink-0 transition-transform group-hover:translate-x-0.5"
                                />
                            </span>
                        </div>
                    </Link>

                    <div
                        class="flex flex-col justify-between rounded-2xl border border-slate-900 bg-slate-900 p-6 text-white"
                    >
                        <div>
                            <span
                                class="font-mono text-sm font-medium text-amber-300"
                            >
                                PAKET LENGKAP SATU VENDOR
                            </span>
                            <h3 class="mt-3 text-xl leading-snug font-bold">
                                Butuh kombinasi Blower, Kursi Futura, AC dan
                                Genset sekaligus?
                            </h3>
                            <p
                                class="mt-2.5 text-sm leading-relaxed text-slate-300"
                            >
                                Koordinasi pengiriman dan instalasi jauh lebih
                                praktis karena seluruh perlengkapan utama event
                                tersedia dalam satu tim teknis.
                            </p>
                        </div>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <button
                                type="button"
                                class="inline-flex shrink-0 cursor-pointer items-center gap-2 rounded-xl bg-[#e9d8b4] px-5 py-2.5 text-sm font-bold whitespace-nowrap text-slate-950 transition hover:bg-[#f2e5c9]"
                                @click="scrollToSection('catalog')"
                            >
                                <span>Buka Katalog Lengkap</span>
                                <ArrowRight class="h-4 w-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Catalog Section -->
        <section
            id="catalog"
            data-landing-section="catalog"
            class="mx-auto max-w-[1380px] px-4 py-14 sm:px-8 lg:px-12"
        >
            <div class="max-w-3xl">
                <p
                    class="text-xs font-semibold tracking-[0.2em] text-[#98794d] uppercase"
                >
                    Katalog {{ businessName }}
                </p>
                <h2
                    class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"
                >
                    Sewa Kipas Blower & Perlengkapan Event di Bekasi
                </h2>
                <p class="mt-3 text-base leading-relaxed text-slate-600">
                    Temukan kipas blower embun (misty fan), AC standing, kursi
                    futura, genset, sound system, dan perlengkapan event untuk
                    wedding, gathering, serta acara outdoor maupun indoor.
                </p>
            </div>

            <!-- Filter & Search Bar -->
            <div class="mt-8 space-y-4">
                <div
                    class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between"
                >
                    <div class="relative w-full md:max-w-md">
                        <Search
                            aria-hidden="true"
                            class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-slate-400"
                        />
                        <label for="catalog-search" class="sr-only">
                            Cari perlengkapan event
                        </label>
                        <input
                            id="catalog-search"
                            type="text"
                            v-model="catalogSearchQuery"
                            placeholder="Cari blower, AC, kursi, sound system..."
                            class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pr-4 pl-10 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                        />
                    </div>

                    <div
                        class="flex items-center gap-3 self-start md:self-auto"
                    >
                        <label
                            for="catalog-sort"
                            class="text-sm font-medium whitespace-nowrap text-slate-600"
                        >
                            Urutkan:
                        </label>
                        <select
                            id="catalog-sort"
                            v-model="catalogSortBy"
                            class="cursor-pointer rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-900 focus:border-slate-900 focus:outline-none"
                        >
                            <option value="rekomendasi">Rekomendasi</option>
                            <option value="termurah">Termurah</option>
                            <option value="terpopuler">Terpopuler</option>
                            <option value="terbaru">Terbaru</option>
                        </select>
                    </div>
                </div>

                <!-- Category Segmented Controls -->
                <div
                    class="flex flex-wrap items-center gap-1.5"
                    role="group"
                    aria-label="Filter kategori produk"
                >
                    <button
                        type="button"
                        :aria-pressed="selectedCategory === null"
                        @click="selectedCategory = null"
                        class="cursor-pointer rounded-lg px-3.5 py-2 text-xs font-semibold whitespace-nowrap transition-colors"
                        :class="
                            selectedCategory === null
                                ? 'bg-slate-900 text-white shadow-xs'
                                : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'
                        "
                    >
                        Semua Kategori
                    </button>
                    <button
                        v-for="category in categories"
                        :key="category.id"
                        type="button"
                        :aria-pressed="selectedCategory === category.id"
                        @click="selectedCategory = category.id"
                        class="cursor-pointer rounded-lg px-3.5 py-2 text-xs font-semibold whitespace-nowrap transition-colors"
                        :class="
                            selectedCategory === category.id
                                ? 'bg-slate-900 text-white shadow-xs'
                                : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'
                        "
                    >
                        {{ category.name }}
                    </button>
                </div>
            </div>

            <!-- Count & Divider -->
            <div
                class="mt-6 flex items-center justify-between border-b border-slate-200 pb-3 text-sm text-slate-600"
            >
                <p>
                    Menampilkan
                    <strong class="font-bold text-slate-900 tabular-nums">
                        {{ filteredProducts.length }}
                    </strong>
                    produk
                </p>
                <p class="text-xs text-slate-500 tabular-nums">
                    Halaman {{ catalogPage }} dari {{ totalCatalogPages }}
                </p>
            </div>

            <!-- Product Grid -->
            <div
                v-if="paginatedProducts.length > 0"
                class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3"
            >
                <article
                    v-for="product in paginatedProducts"
                    :key="product.id"
                    data-landing-card="product"
                    class="flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:border-slate-300 hover:shadow-md"
                >
                    <div>
                        <div
                            class="relative aspect-[4/3] w-full overflow-hidden border-b border-slate-100 bg-slate-100"
                        >
                            <span
                                class="absolute inset-0 z-0 flex items-center justify-center"
                                aria-hidden="true"
                            >
                                <Image :size="52" class="text-[#e8d5b5]/30" />
                            </span>
                            <img
                                :src="
                                    product.image ||
                                    referenceProductImage(product.name)
                                "
                                :alt="product.name"
                                class="relative z-10 h-full w-full object-cover"
                                @error="
                                    handleProductImageError($event, product)
                                "
                            />
                        </div>

                        <div class="p-5">
                            <p class="text-xs font-medium text-slate-500">
                                {{ catalogCategoryName(product.category_id) }}
                            </p>
                            <h3 class="mt-1 text-lg font-bold text-slate-900">
                                {{ product.name }}
                            </h3>
                            <p
                                class="mt-1 text-sm leading-relaxed text-slate-600"
                            >
                                {{ product.description }}
                            </p>

                            <!-- Variant buttons -->
                            <div
                                v-if="catalogVariants(product).length"
                                role="group"
                                :aria-label="`Pilihan varian ${product.name}`"
                                class="mt-3.5 flex flex-wrap gap-1.5"
                            >
                                <button
                                    v-for="variant in catalogVariants(product)"
                                    :key="variant.id ?? variant.name"
                                    type="button"
                                    :aria-pressed="
                                        catalogVariant(product)?.name ===
                                        variant.name
                                    "
                                    :aria-label="`Pilih varian ${variant.name} untuk ${product.name}`"
                                    class="cursor-pointer rounded-md border px-2.5 py-1.5 text-xs font-medium transition"
                                    :class="
                                        catalogVariant(product)?.name ===
                                        variant.name
                                            ? 'border-slate-900 bg-slate-900 text-white'
                                            : 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100'
                                    "
                                    @click="
                                        selectCatalogVariant(product, variant)
                                    "
                                >
                                    {{ variant.name }}
                                </button>
                            </div>

                            <!-- Price & Min Order -->
                            <div
                                class="mt-4 flex items-baseline justify-between gap-3 border-y border-slate-100 py-3"
                            >
                                <span
                                    class="font-mono text-lg font-bold text-slate-900 tabular-nums"
                                >
                                    {{
                                        catalogPriceLabel(product)
                                    }}
                                    /
                                    {{ product.price_unit }}
                                </span>
                                <span
                                    class="text-xs font-medium text-slate-500 tabular-nums"
                                >
                                    Minimal {{ product.minimum_order }}
                                    {{ product.price_unit }}
                                </span>
                            </div>

                            <!-- Detail modal trigger -->
                            <button
                                type="button"
                                @click="openProduct(product)"
                                :aria-label="`Lihat detail produk: ${product.name}`"
                                class="mt-3 inline-flex cursor-pointer items-center gap-1.5 text-xs font-semibold text-blue-700 hover:text-blue-800"
                            >
                                <Eye class="h-3.5 w-3.5" />
                                <span>Lihat Detail & Spesifikasi</span>
                            </button>

                            <!-- Key Specs preview -->
                            <div class="mt-3 rounded-xl bg-slate-50 p-3">
                                <p class="text-xs font-semibold text-slate-700">
                                    Spesifikasi {{ product.name }}
                                </p>
                                <ul
                                    class="mt-1.5 space-y-1 text-xs text-slate-600"
                                >
                                    <li
                                        v-for="(
                                            sp, sidx
                                        ) in product.specifications
                                            ? product.specifications
                                                  .split('\n')
                                                  .slice(0, 4)
                                            : []"
                                        :key="sidx"
                                        class="flex items-start gap-1.5"
                                    >
                                        <span aria-hidden="true">•</span>
                                        <span>{{ sp }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Quantity Stepper + Add to Cart -->
                    <div
                        class="flex items-center gap-2.5 border-t border-slate-100 bg-slate-50/70 p-4"
                    >
                        <div
                            role="group"
                            :aria-label="`Jumlah ${product.name}`"
                            class="flex items-center rounded-xl border border-slate-300 bg-white"
                        >
                            <button
                                type="button"
                                class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center text-slate-700 hover:bg-slate-50"
                                :disabled="
                                    (catalogQuantities[product.id] ?? 0) === 0
                                "
                                :aria-label="`Kurangi jumlah ${product.name}`"
                                @click.prevent="catalogUpdateQty(product, -1)"
                            >
                                <Minus :size="16" />
                            </button>
                            <span
                                class="px-2 text-sm font-medium text-slate-900"
                            >
                                {{
                                    catalogQuantities[product.id] ?? 0
                                }}
                            </span>
                            <button
                                type="button"
                                class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center text-slate-700 hover:bg-slate-50"
                                :disabled="!catalogCanIncrease(product)"
                                :aria-label="`Tambah jumlah ${product.name}`"
                                @click.prevent="catalogUpdateQty(product, 1)"
                            >
                                <Plus :size="16" />
                            </button>
                        </div>
                        <button
                            type="button"
                            @click="catalogAddToCart(product)"
                            :disabled="!catalogCanAdd(product)"
                            :class="
                                catalogJustAddedProductId === product.id
                                    ? 'bg-emerald-700 hover:bg-emerald-700'
                                    : 'bg-slate-900 hover:bg-slate-800'
                            "
                            class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold text-white transition disabled:cursor-not-allowed disabled:opacity-50"
                            :aria-label="`Tambah ${product.name} ke keranjang`"
                        >
                            <ShoppingCart :size="18" />
                            <span>
                                {{
                                    catalogJustAddedProductId === product.id
                                        ? 'Ditambahkan'
                                        : 'Tambah ke Keranjang'
                                }}
                            </span>
                        </button>
                    </div>
                </article>
            </div>

            <div
                v-if="filteredProducts.length === 0"
                class="mt-8 rounded-2xl border border-slate-200 bg-white p-12 text-center"
            >
                <p class="text-base font-semibold text-slate-900">
                    Perlengkapan tidak ditemukan
                </p>
                <p class="mt-1 text-sm text-slate-600">
                    Coba kata kunci lain atau kembalikan ke Semua Kategori.
                </p>
                <button
                    type="button"
                    @click="
                        catalogSearchQuery = '';
                        selectedCategory = null;
                    "
                    class="mt-4 cursor-pointer rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800"
                >
                    Reset Filter
                </button>
            </div>

            <nav
                v-if="totalCatalogPages > 1"
                aria-label="Halaman katalog"
                class="mt-10 flex flex-wrap items-center justify-center gap-2"
            >
                <button
                    type="button"
                    aria-label="Halaman sebelumnya"
                    :disabled="catalogPage === 1"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40"
                    @click="catalogPage--"
                >
                    Sebelumnya
                </button>
                <button
                    v-for="page in totalCatalogPages"
                    :key="page"
                    type="button"
                    :aria-label="`Halaman ${page}`"
                    :aria-current="page === catalogPage ? 'page' : undefined"
                    class="h-10 w-10 rounded-lg text-sm font-semibold tabular-nums transition"
                    :class="
                        page === catalogPage
                            ? 'bg-slate-900 text-white'
                            : 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50'
                    "
                    @click="catalogPage = page"
                >
                    {{ page }}
                </button>
                <button
                    type="button"
                    aria-label="Halaman berikutnya"
                    :disabled="catalogPage === totalCatalogPages"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40"
                    @click="catalogPage++"
                >
                    Berikutnya
                </button>
            </nav>
        </section>

        <!-- Gallery Section -->
        <section
            id="gallery"
            data-landing-section="gallery"
            class="landing-section px-4 py-10 sm:px-6 lg:px-12"
        >
            <div
                class="landing-shell-light mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-12"
            >
                <div class="landing-section-heading mx-auto max-w-2xl">
                    <p class="landing-eyebrow mb-4">Dokumentasi Event</p>
                    <h2 class="landing-section-title">Galeri Kami</h2>
                    <p class="landing-section-copy">
                        Koleksi dokumentasi instalasi dan event profesional.
                    </p>
                </div>

                <div
                    class="mt-10 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:mt-14 lg:grid-cols-4"
                >
                    <button
                        v-for="(gallery, idx) in visibleGalleries"
                        :key="gallery.id"
                        type="button"
                        data-landing-card="gallery"
                        :aria-label="`Buka galeri ${gallery.title}`"
                        class="group relative aspect-3/4 overflow-hidden rounded-2xl border border-[var(--landing-line)] bg-[linear-gradient(145deg,#efe5d4,#ddc8a5)] text-left shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_rgba(41,38,31,0.12)]"
                        @click="openGalleryLightbox(idx)"
                    >
                        <span
                            class="absolute inset-0 z-0 flex items-center justify-center"
                            aria-hidden="true"
                        >
                            <Image
                                :size="52"
                                class="text-[var(--landing-brown)]/28"
                            />
                        </span>
                        <img
                            :src="
                                gallery.image ||
                                referenceGalleryImage(
                                    gallery.title,
                                    gallery.category || '',
                                )
                            "
                            :alt="gallery.title"
                            class="relative z-10 h-full w-full object-cover transition duration-500 group-hover:scale-[1.05]"
                            @error="handleGalleryImageError($event, gallery)"
                        />
                        <span
                            class="absolute inset-x-0 bottom-0 z-20 translate-y-full bg-[linear-gradient(180deg,transparent,rgba(13,15,22,0.88))] px-4 pt-12 pb-4 text-sm font-semibold text-white transition-transform duration-300 group-hover:translate-y-0 group-focus-visible:translate-y-0"
                        >
                            {{ gallery.title }}
                        </span>
                    </button>
                </div>

                <div
                    v-if="totalGalleryPages > 1"
                    class="mt-9 flex items-center justify-center gap-4"
                >
                    <button
                        type="button"
                        @click="prevGalleryPage"
                        class="landing-icon-button"
                        aria-label="Galeri halaman sebelumnya"
                    >
                        <ChevronUp :size="22" class="-rotate-90" />
                    </button>

                    <div class="flex items-center gap-2">
                        <button
                            v-for="page in totalGalleryPages"
                            :key="page"
                            type="button"
                            @click="currentGalleryPageIndex = page - 1"
                            :class="
                                page - 1 === currentGalleryPageIndex
                                    ? 'landing-slider-dot is-active'
                                    : 'landing-slider-dot'
                            "
                            :aria-label="`Ke halaman galeri ${page}`"
                        ></button>
                    </div>

                    <div
                        class="min-w-14 text-center text-sm font-semibold text-[var(--landing-brown)]"
                    >
                        {{ currentGalleryPageIndex + 1 }} /
                        {{ totalGalleryPages }}
                    </div>

                    <button
                        type="button"
                        @click="nextGalleryPage"
                        class="landing-icon-button"
                        aria-label="Galeri halaman berikutnya"
                    >
                        <ChevronUp :size="22" class="rotate-90" />
                    </button>
                </div>
            </div>
        </section>

        <!-- Gallery Lightbox Modal -->
        <div
            v-if="showGalleryLightbox"
            ref="galleryDialogElement"
            role="dialog"
            aria-modal="true"
            aria-labelledby="gallery-dialog-title"
            tabindex="-1"
            data-landing-overlay="gallery"
            class="landing-lightbox fixed inset-0 z-50 flex items-center justify-center px-4 py-5 sm:px-8 sm:py-8"
            @click.self="closeGalleryLightbox"
        >
            <h2 id="gallery-dialog-title" class="sr-only">Galeri event</h2>
            <button
                type="button"
                aria-label="Tutup galeri"
                data-overlay-initial-focus
                @click="closeGalleryLightbox"
                class="landing-icon-button absolute top-4 right-4 z-20 border-white/20 bg-black/25 text-white backdrop-blur-md sm:top-6 sm:right-6"
            >
                <X :size="26" />
            </button>

            <!-- Main Image -->
            <div
                class="relative flex h-full w-full items-center justify-center pb-28 sm:pb-32"
            >
                <img
                    :src="
                        currentGalleryImage.image ||
                        referenceGalleryImage(
                            currentGalleryImage.title,
                            currentGalleryImage.category || '',
                        )
                    "
                    :alt="currentGalleryImage.title"
                    class="relative z-10 max-h-[72vh] max-w-full rounded-[18px] object-contain shadow-[0_30px_100px_rgba(0,0,0,0.45)]"
                    @error="
                        handleGalleryImageError($event, currentGalleryImage)
                    "
                />

                <!-- Navigation Buttons -->
                <button
                    v-if="galleries.length > 1"
                    type="button"
                    aria-label="Galeri sebelumnya"
                    @click="prevGalleryImage"
                    class="landing-icon-button absolute top-1/2 left-3 z-20 border-white/20 bg-black/25 text-white backdrop-blur-md sm:left-6"
                >
                    <ChevronUp :size="24" class="-rotate-90" />
                </button>

                <button
                    v-if="galleries.length > 1"
                    type="button"
                    aria-label="Galeri berikutnya"
                    @click="nextGalleryImage"
                    class="landing-icon-button absolute top-1/2 right-3 z-20 border-white/20 bg-black/25 text-white backdrop-blur-md sm:right-6"
                >
                    <ChevronUp :size="24" class="rotate-90" />
                </button>
            </div>

            <!-- Image Info & Counter -->
            <div
                class="absolute inset-x-3 bottom-3 z-20 rounded-[20px] border border-white/12 bg-black/35 px-5 py-4 text-white backdrop-blur-xl sm:inset-x-8 sm:bottom-6 sm:px-7"
            >
                <div
                    class="mx-auto flex max-w-6xl items-end justify-between gap-5"
                >
                    <div class="min-w-0">
                        <h3
                            class="text-lg font-semibold break-words sm:text-xl"
                        >
                            {{ currentGalleryImage.title }}
                        </h3>
                        <p
                            v-if="currentGalleryImage.description"
                            class="mt-1 text-sm leading-6 break-words text-white/65"
                        >
                            {{ currentGalleryImage.description }}
                        </p>
                    </div>
                    <div
                        class="shrink-0 rounded-full border border-white/15 px-3 py-1.5 text-xs font-semibold text-[var(--landing-gold-soft)] sm:text-sm"
                    >
                        {{ currentGalleryIndex + 1 }} / {{ galleries.length }}
                    </div>
                </div>
            </div>
        </div>

        <!-- About Section -->
        <section
            id="tentang-kami"
            data-landing-section="about"
            class="landing-section px-4 py-10 sm:px-6 lg:px-12"
        >
            <div
                class="landing-shell-light mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-12"
            >
                <div class="landing-section-heading mx-auto max-w-3xl">
                    <p class="landing-eyebrow mb-4">Profil Layanan</p>
                    <h2 class="landing-section-title">
                        Tentang {{ businessName }}
                    </h2>
                </div>

                <div
                    class="mt-10 grid gap-5 sm:grid-cols-2 lg:mt-14 lg:grid-cols-4"
                >
                    <article
                        data-landing-card="feature"
                        class="landing-feature-card"
                    >
                        <div class="landing-icon-well">
                            <Zap :size="26" aria-hidden="true" />
                        </div>
                        <h3
                            class="mt-6 text-lg font-semibold tracking-tight text-[var(--landing-ink)]"
                        >
                            Respon Sangat Cepat
                        </h3>
                        <p
                            class="mt-2 text-sm leading-6 text-[var(--landing-brown)]/75"
                        >
                            Penawaran diproses dalam hitungan menit. Siap
                            melayani kebutuhan event mendadak.
                        </p>
                    </article>

                    <article
                        data-landing-card="feature"
                        class="landing-feature-card"
                    >
                        <div class="landing-icon-well">
                            <Gem :size="26" aria-hidden="true" />
                        </div>
                        <h3
                            class="mt-6 text-lg font-semibold tracking-tight text-[var(--landing-ink)]"
                        >
                            Peralatan Berkualitas
                        </h3>
                        <p
                            class="mt-2 text-sm leading-6 text-[var(--landing-brown)]/75"
                        >
                            Semua unit terawat, bersih, dan dicek sebelum
                            pengiriman agar performanya optimal.
                        </p>
                    </article>

                    <article
                        data-landing-card="feature"
                        class="landing-feature-card"
                    >
                        <div class="landing-icon-well">
                            <Users :size="26" aria-hidden="true" />
                        </div>
                        <h3
                            class="mt-6 text-lg font-semibold tracking-tight text-[var(--landing-ink)]"
                        >
                            Tim Profesional
                        </h3>
                        <p
                            class="mt-2 text-sm leading-6 text-[var(--landing-brown)]/75"
                        >
                            Teknisi berpengalaman memastikan pemasangan rapi,
                            aman, dan sesuai standar event.
                        </p>
                    </article>

                    <article
                        data-landing-card="feature"
                        class="landing-feature-card"
                    >
                        <div class="landing-icon-well">
                            <Truck :size="26" aria-hidden="true" />
                        </div>
                        <h3
                            class="mt-6 text-lg font-semibold tracking-tight text-[var(--landing-ink)]"
                        >
                            Pengiriman Tepat Waktu
                        </h3>
                        <p
                            class="mt-2 text-sm leading-6 text-[var(--landing-brown)]/75"
                        >
                            Armada siap kirim ke area Jabodebek dengan ketepatan
                            waktu tinggi.
                        </p>
                    </article>
                </div>

                <div id="tentang-kami" class="landing-about-panel mt-6 lg:mt-8">
                    <div>
                        <p class="landing-eyebrow mb-4">Tentang Kami</p>
                        <h3
                            class="text-2xl font-semibold tracking-tight text-[var(--landing-ink)] sm:text-3xl"
                        >
                            Tentang {{ businessName }}
                        </h3>
                    </div>
                    <div
                        class="space-y-4 text-sm leading-7 text-[var(--landing-brown)]/78 sm:text-base"
                    >
                        <p>
                            Kami menyediakan layanan sewa perlengkapan event
                            lengkap dan terpercaya dengan harga yang terjangkau.
                            Fokus utama kami adalah kecepatan, kerapian, dan
                            profesionalitas dalam memberikan layanan terbaik
                            untuk berbagai skala acara.
                        </p>
                        <p>
                            Cocok untuk pernikahan, ulang tahun, sunatan,
                            wisuda, gathering, konser, festival, hingga event
                            kantor dengan layanan yang kami berikan selalu
                            memastikan acara Anda berjalan lancar dan sukses.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section
            id="testimonial"
            data-landing-section="testimonials"
            class="landing-section px-4 py-10 sm:px-6 lg:px-12"
        >
            <div
                class="landing-shell-dark mx-auto max-w-7xl rounded-3xl bg-linear-to-b from-[#0c0b1b] via-[#201f38] to-[#13112a] px-4 py-16 sm:px-8 sm:py-20 lg:px-12 lg:py-28"
            >
                <div class="landing-section-heading mx-auto max-w-2xl">
                    <p class="landing-eyebrow mb-4">Testimoni</p>
                    <h2 class="landing-section-title">Apa Kata Klien Kami</h2>
                    <p class="landing-section-copy">
                        Klien kami percaya pada kualitas dan layanan profesional
                        yang kami berikan.
                    </p>
                </div>

                <div v-if="testimonials.length > 0">
                    <div
                        class="mt-10 mb-8 grid grid-cols-1 gap-5 md:grid-cols-2 lg:mt-14 lg:grid-cols-3"
                    >
                        <article
                            v-for="(testimonial, idx) in visibleTestimonials"
                            :key="`${currentTestimonialIndex}-${testimonial.id}`"
                            data-landing-card="testimonial"
                            class="landing-testimonial-card landing-testimonial-enter transition-all duration-700"
                            :style="{
                                animationDelay: `${idx * 100}ms`,
                                animationFillMode: 'forwards',
                            }"
                        >
                            <div
                                class="mb-5 flex gap-1"
                                role="img"
                                :aria-label="`Rating testimonial: ${testimonial.rating} dari 5`"
                            >
                                <Star
                                    v-for="star in testimonial.rating"
                                    :key="star"
                                    :size="16"
                                    class="fill-[var(--landing-gold)] text-[var(--landing-gold)]"
                                    aria-hidden="true"
                                />
                            </div>
                            <blockquote
                                class="text-base leading-7 break-words text-[var(--landing-brown)]/82"
                            >
                                “{{ testimonial.content }}”
                            </blockquote>
                            <footer
                                class="mt-6 border-t border-[var(--landing-line)] pt-4"
                            >
                                <p
                                    class="font-semibold break-words text-[var(--landing-ink)]"
                                >
                                    — {{ testimonial.client_name }}
                                </p>
                                <p
                                    v-if="testimonial.client_role"
                                    class="mt-1 text-sm break-words text-[var(--landing-brown)]/80"
                                >
                                    {{ testimonial.client_role }}
                                </p>
                            </footer>
                        </article>
                    </div>

                    <div
                        v-if="testimonials.length > 6"
                        class="flex items-center justify-center gap-4"
                    >
                        <button
                            type="button"
                            @click="prevTestimonial()"
                            class="landing-icon-button"
                            aria-label="Testimoni sebelumnya"
                        >
                            <ChevronUp :size="22" class="-rotate-90" />
                        </button>

                        <div
                            class="min-w-28 text-center text-sm font-semibold text-[var(--landing-brown)]"
                        >
                            {{ currentTestimonialIndex + 1 }} -
                            {{
                                Math.min(
                                    currentTestimonialIndex + 6,
                                    testimonials.length,
                                )
                            }}
                            dari {{ testimonials.length }}
                        </div>

                        <button
                            type="button"
                            @click="nextTestimonial()"
                            class="landing-icon-button"
                            aria-label="Testimoni berikutnya"
                        >
                            <ChevronUp :size="22" class="rotate-90" />
                        </button>
                    </div>
                </div>

                <div v-else class="landing-empty-state">
                    <MessageCircle
                        :size="42"
                        class="mx-auto text-[var(--landing-brown)]/35"
                        aria-hidden="true"
                    />
                    <p class="mt-3 font-semibold text-[var(--landing-ink)]">
                        Belum ada testimoni
                    </p>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section
            id="faq"
            data-landing-section="faq"
            class="landing-section px-4 py-10 sm:px-6 lg:px-12"
        >
            <div
                class="landing-shell-faq mx-auto max-w-6xl rounded-3xl bg-[#0f0c29] px-4 py-16 sm:px-8 sm:py-20"
            >
                <div class="landing-section-heading mx-auto max-w-2xl">
                    <p class="landing-eyebrow mb-4">FAQ</p>
                    <h2 class="landing-section-title">
                        Pertanyaan yang Sering Diajukan
                    </h2>
                    <p class="landing-section-copy">
                        Temukan jawaban untuk pertanyaan umum Anda.
                    </p>
                </div>

                <div class="mt-10 space-y-3 lg:mt-14">
                    <article
                        v-for="(faq, idx) in faqs"
                        :key="faq.id"
                        class="landing-faq-item"
                        :class="openFaqIdx === idx ? 'is-open' : ''"
                    >
                        <button
                            type="button"
                            :aria-expanded="openFaqIdx === idx"
                            :aria-controls="`faq-answer-${faq.id}`"
                            @click="openFaqIdx = openFaqIdx === idx ? -1 : idx"
                            class="flex w-full items-center justify-between gap-5 px-5 py-5 text-left sm:px-6"
                        >
                            <span
                                class="landing-faq-question text-base font-semibold break-words text-[var(--landing-ink)] sm:text-lg"
                                >{{ faq.question }}</span
                            >
                            <span class="landing-faq-icon" aria-hidden="true">
                                <ChevronUp
                                    v-if="openFaqIdx === idx"
                                    :size="19"
                                />
                                <ChevronDown v-else :size="19" />
                            </span>
                        </button>
                        <div
                            v-if="openFaqIdx === idx"
                            :id="`faq-answer-${faq.id}`"
                            class="landing-faq-answer px-5 pb-5 text-sm leading-7 break-words text-[var(--landing-brown)]/78 sm:px-6 sm:pb-6 sm:text-base"
                        >
                            {{ faq.answer }}
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Artikel Section -->
        <section
            id="artikel"
            data-landing-section="artikel"
            class="landing-section px-4 py-8 sm:px-6"
        >
            <div class="mx-auto max-w-6xl">
                <div class="landing-section-heading mx-auto max-w-2xl">
                    <p class="landing-eyebrow mb-4">Artikel</p>
                    <h2 class="landing-section-title">
                        Panduan Sewa Perlengkapan Event
                    </h2>
                    <p class="landing-section-copy">
                        Tips praktis memilih perlengkapan event, dari AC
                        standing sampai kursi futura.
                    </p>
                </div>

                <div class="mt-8 flex justify-center">
                    <Link
                        href="/artikel"
                        class="landing-button landing-button-outline"
                    >
                        Lihat semua artikel
                    </Link>
                </div>

                <div
                    v-if="articles.length > 0"
                    class="mt-10 grid gap-6 md:grid-cols-2 lg:mt-12 lg:grid-cols-3"
                >
                    <article
                        v-for="article in articles"
                        :key="article.id"
                        data-landing-card="article"
                        class="landing-article-card overflow-hidden"
                    >
                        <div
                            class="relative aspect-[16/10] overflow-hidden bg-[var(--landing-cream)]"
                        >
                            <img
                                :src="
                                    article.image ||
                                    referenceProductImage(
                                        article.title,
                                    )
                                "
                                :alt="article.title"
                                class="h-full w-full object-cover transition duration-500 hover:scale-105"
                                @error="
                                    handleReferenceImageError(
                                        $event,
                                        referenceProductImage(
                                            article.title,
                                        ),
                                    )
                                "
                            />
                        </div>
                        <div class="p-6">
                            <span class="landing-card-index">
                                {{ article.category || 'Panduan' }}
                            </span>
                            <h3
                                class="mt-3 text-lg leading-snug font-semibold text-[var(--landing-ink)]"
                            >
                                <Link
                                    :href="`/artikel/${article.slug}`"
                                    class="transition hover:text-[var(--landing-brown)]"
                                >
                                    {{ article.title }}
                                </Link>
                            </h3>
                            <p
                                class="mt-3 line-clamp-3 text-sm leading-6 text-[var(--landing-brown)]/80"
                            >
                                {{ article.excerpt }}
                            </p>
                            <div
                                class="mt-5 flex items-center justify-between gap-3 border-t border-[var(--landing-line)] pt-4"
                            >
                                <time
                                    v-if="article.published_at"
                                    :datetime="article.published_at"
                                    class="text-xs text-[var(--landing-brown)]/70"
                                >
                                    {{
                                        formatArticleDate(article.published_at)
                                    }}
                                </time>
                                <Link
                                    :href="`/artikel/${article.slug}`"
                                    class="text-sm font-semibold text-[var(--landing-ink)] transition hover:text-[var(--landing-brown)]"
                                >
                                    Baca artikel
                                </Link>
                            </div>
                        </div>
                    </article>
                </div>

                <div v-else class="landing-empty-state mt-10">
                    <Image
                        :size="42"
                        class="mx-auto text-[var(--landing-brown)]/35"
                        aria-hidden="true"
                    />
                    <p class="mt-3 font-semibold text-[var(--landing-ink)]">
                        Belum ada artikel
                    </p>
                </div>
            </div>
        </section>

        <!-- Maps Section -->
        <section
            id="maps"
            data-landing-section="map"
            class="landing-section px-4 py-10 sm:px-6 lg:px-12"
        >
            <div
                class="landing-shell-light mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-12"
            >
                <div class="landing-section-heading mx-auto max-w-2xl">
                    <p class="landing-eyebrow mb-4">Lokasi</p>
                    <h2 class="landing-section-title">Lokasi Kami</h2>
                </div>
                <div
                    class="landing-map-shell mt-9 aspect-video overflow-hidden lg:mt-12"
                >
                    <iframe
                        :src="mapEmbedUrl"
                        title="Peta lokasi Davina Event"
                        class="h-full w-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer
            id="contact"
            data-landing-section="contact"
            class="landing-section px-4 py-10 sm:px-6 lg:px-12"
        >
            <div
                class="landing-shell-light mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-12"
            >
                <div
                    class="grid grid-cols-1 gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-20"
                >
                    <!-- Consultation Form -->
                    <div>
                        <p class="landing-eyebrow mb-4">Hubungi Kami</p>
                        <h2
                            class="text-2xl font-semibold tracking-tight text-[var(--landing-ink)] sm:text-3xl"
                        >
                            Konsultasi Gratis
                        </h2>
                        <form
                            @submit.prevent="submitConsultation"
                            class="mt-7 space-y-4"
                        >
                            <div>
                                <label
                                    for="consultation-name"
                                    class="mb-2 block text-sm font-medium text-[var(--landing-brown)]/80"
                                    >Nama Lengkap</label
                                >
                                <input
                                    id="consultation-name"
                                    v-model="consultationForm.nama"
                                    type="text"
                                    autocomplete="name"
                                    required
                                    class="landing-input"
                                    placeholder="Masukkan nama Anda"
                                />
                            </div>
                            <div>
                                <label
                                    for="consultation-message"
                                    class="mb-2 block text-sm font-medium text-[var(--landing-brown)]/80"
                                    >Pesan</label
                                >
                                <textarea
                                    id="consultation-message"
                                    v-model="consultationForm.pesan"
                                    required
                                    rows="5"
                                    class="landing-input resize-none"
                                    placeholder="Tulis pesan Anda di sini..."
                                />
                            </div>
                            <button
                                type="submit"
                                class="landing-button landing-button-success w-full"
                            >
                                <MessageCircle :size="18" />
                                Kirim ke WhatsApp
                            </button>
                        </form>
                    </div>

                    <!-- Contact Information -->
                    <div>
                        <h3
                            class="mb-6 text-2xl font-bold text-[var(--landing-ink)]"
                        >
                            Informasi Kontak
                        </h3>
                        <div class="space-y-4">
                            <div
                                v-if="props.phone"
                                class="flex items-start gap-4"
                            >
                                <Phone
                                    :size="24"
                                    class="mt-1 shrink-0 text-blue-600"
                                />
                                <div>
                                    <p
                                        class="text-sm font-medium text-[var(--landing-brown)]/70"
                                    >
                                        Telepon
                                    </p>
                                    <a
                                        :href="`tel:${props.phone.replace(/\D/g, '')}`"
                                        class="text-[var(--landing-ink)] transition hover:text-blue-600"
                                    >
                                        {{ props.phone }}
                                    </a>
                                </div>
                            </div>

                            <div
                                v-if="props.whatsappNumber"
                                class="flex items-start gap-4"
                            >
                                <MessageCircle
                                    :size="24"
                                    class="mt-1 shrink-0 text-green-600"
                                />
                                <div>
                                    <p
                                        class="text-sm font-medium text-[var(--landing-brown)]/70"
                                    >
                                        WhatsApp
                                    </p>
                                    <a
                                        :href="
                                            buildWhatsappUrl(
                                                props.whatsappNumber,
                                            )
                                        "
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-[var(--landing-ink)] transition hover:text-green-600"
                                    >
                                        +{{ props.whatsappNumber }}
                                    </a>
                                </div>
                            </div>

                            <div
                                v-if="props.email"
                                class="flex items-start gap-4"
                            >
                                <Mail
                                    :size="24"
                                    class="mt-1 shrink-0 text-red-600"
                                />
                                <div>
                                    <p
                                        class="text-sm font-medium text-[var(--landing-brown)]/70"
                                    >
                                        Email
                                    </p>
                                    <a
                                        :href="`mailto:${props.email}`"
                                        class="text-[var(--landing-ink)] transition hover:text-red-600"
                                    >
                                        {{ props.email }}
                                    </a>
                                </div>
                            </div>

                            <div
                                v-if="props.locationLink"
                                class="flex items-start gap-4"
                            >
                                <MapPin
                                    :size="24"
                                    class="mt-1 shrink-0 text-orange-600"
                                />
                                <div>
                                    <p
                                        class="text-sm font-medium text-[var(--landing-brown)]/70"
                                    >
                                        Lokasi
                                    </p>
                                    <a
                                        :href="props.locationLink"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-[var(--landing-ink)] transition hover:text-orange-600"
                                    >
                                        Lihat di Google Maps
                                    </a>
                                </div>
                            </div>

                            <!-- Social Media -->
                            <div class="border-t border-[#e9e2d4] pt-6">
                                <p
                                    class="mb-4 text-sm font-medium text-[var(--landing-brown)]/70"
                                >
                                    Ikuti Kami
                                </p>
                                <div class="flex flex-wrap gap-4">
                                    <a
                                        v-if="props.instagram"
                                        :href="props.instagram"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-sm font-semibold text-[var(--landing-ink)] transition hover:text-pink-600"
                                    >
                                        Instagram
                                    </a>
                                    <a
                                        v-if="props.facebook"
                                        :href="props.facebook"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-sm font-semibold text-[var(--landing-ink)] transition hover:text-blue-600"
                                    >
                                        Facebook
                                    </a>
                                    <a
                                        v-if="props.tiktok"
                                        :href="props.tiktok"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-sm font-semibold text-[var(--landing-ink)] transition hover:text-[var(--landing-ink)]"
                                    >
                                        TikTok
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="mt-12 border-t border-[#e9e2d4] pt-8 text-center text-sm text-[var(--landing-brown)]/60"
                >
                    <p>
                        &copy; {{ new Date().getFullYear() }}
                        {{ businessName }}. Hak cipta dilindungi.
                    </p>
                </div>
            </div>
        </footer>

        <!-- Product Detail Modal -->
        <div
            v-if="showProductDetail && selectedProduct"
            class="landing-modal-backdrop fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6"
            @click.self="showProductDetail = false"
        >
            <div
                ref="productDialogElement"
                class="landing-modal-panel max-h-[92dvh] w-full overflow-y-auto p-5 sm:p-7"
                :class="
                    selectedProduct.variants?.length ? 'max-w-xl' : 'max-w-3xl'
                "
                role="dialog"
                aria-modal="true"
                aria-labelledby="product-dialog-title"
                tabindex="-1"
                data-landing-overlay="product"
            >
                <div class="mb-6 flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="landing-eyebrow mb-2">Detail Produk</p>
                        <h2
                            id="product-dialog-title"
                            class="text-2xl font-semibold tracking-tight break-words text-[var(--landing-ink)] sm:text-3xl"
                        >
                            {{ selectedProduct.name }}
                        </h2>
                    </div>
                    <button
                        type="button"
                        aria-label="Tutup detail produk"
                        data-overlay-initial-focus
                        @click="showProductDetail = false"
                        class="landing-icon-button shrink-0 border-[var(--landing-line)] bg-white text-[var(--landing-ink)]"
                    >
                        <X :size="22" />
                    </button>
                </div>

                <div v-if="selectedProduct.variants?.length" class="space-y-5">
                    <div
                        class="relative aspect-[16/9] overflow-hidden rounded-[20px] border border-[var(--landing-line)] bg-[linear-gradient(145deg,#f2e9da,#e4d4b8)]"
                    >
                        <span
                            class="absolute inset-0 flex items-center justify-center"
                            aria-hidden="true"
                            ><Image
                                :size="72"
                                class="text-[var(--landing-brown)]/28"
                        /></span>
                        <img
                            v-if="selectedProduct.image"
                            :src="
                                selectedProduct.image ||
                                referenceProductImage(selectedProduct.name)
                            "
                            :alt="selectedProduct.name"
                            class="relative z-10 h-full w-full object-cover"
                            @error="
                                handleProductImageError(
                                    $event,
                                    selectedProduct,
                                )
                            "
                        />
                        <button
                            v-if="canNavigateProductDetail"
                            type="button"
                            aria-label="Produk detail sebelumnya"
                            @click="navigateSelectedProduct(-1)"
                            class="landing-icon-button absolute top-1/2 left-3 z-20 -translate-y-1/2 border-white/20 bg-black/35 text-white backdrop-blur-md"
                        >
                            <ChevronUp :size="22" class="-rotate-90" />
                        </button>
                        <button
                            v-if="canNavigateProductDetail"
                            type="button"
                            aria-label="Produk detail berikutnya"
                            @click="navigateSelectedProduct(1)"
                            class="landing-icon-button absolute top-1/2 right-3 z-20 -translate-y-1/2 border-white/20 bg-black/35 text-white backdrop-blur-md"
                        >
                            <ChevronUp :size="22" class="rotate-90" />
                        </button>
                        <span
                            v-if="canNavigateProductDetail"
                            class="absolute right-3 bottom-3 z-20 rounded-full bg-black/50 px-3 py-1 text-xs font-semibold text-white"
                            aria-live="polite"
                        >
                            {{ selectedProductSlideIndex + 1 }} /
                            {{ featuredProducts.length }}
                        </span>
                    </div>
                    <p
                        class="text-sm leading-6 break-words text-[var(--landing-brown)]/78"
                    >
                        {{ selectedProduct.description }}
                    </p>
                    <ProductVariantOrderForm
                        :key="selectedProduct.id"
                        :product="selectedProduct"
                        :specifications="selectedProduct.specifications"
                    />
                </div>
                <div
                    v-else
                    class="grid grid-cols-1 gap-6 sm:grid-cols-[0.9fr_1.1fr]"
                >
                    <div
                        class="relative aspect-[4/3] overflow-hidden rounded-[20px] border border-[var(--landing-line)] bg-[linear-gradient(145deg,#f2e9da,#e4d4b8)] lg:aspect-auto lg:min-h-full"
                    >
                        <span
                            class="absolute inset-0 flex items-center justify-center"
                            aria-hidden="true"
                            ><Image
                                :size="72"
                                class="text-[var(--landing-brown)]/28"
                        /></span>
                        <img
                            v-if="selectedProduct.image"
                            :src="
                                selectedProduct.image ||
                                referenceProductImage(selectedProduct.name)
                            "
                            :alt="selectedProduct.name"
                            class="relative z-10 h-full w-full object-cover"
                            @error="
                                handleProductImageError(
                                    $event,
                                    selectedProduct,
                                )
                            "
                        />
                        <button
                            v-if="canNavigateProductDetail"
                            type="button"
                            aria-label="Produk detail sebelumnya"
                            @click="navigateSelectedProduct(-1)"
                            class="landing-icon-button absolute top-1/2 left-3 z-20 -translate-y-1/2 border-white/20 bg-black/35 text-white backdrop-blur-md"
                        >
                            <ChevronUp :size="22" class="-rotate-90" />
                        </button>
                        <button
                            v-if="canNavigateProductDetail"
                            type="button"
                            aria-label="Produk detail berikutnya"
                            @click="navigateSelectedProduct(1)"
                            class="landing-icon-button absolute top-1/2 right-3 z-20 -translate-y-1/2 border-white/20 bg-black/35 text-white backdrop-blur-md"
                        >
                            <ChevronUp :size="22" class="rotate-90" />
                        </button>
                        <span
                            v-if="canNavigateProductDetail"
                            class="absolute right-3 bottom-3 z-20 rounded-full bg-black/50 px-3 py-1 text-xs font-semibold text-white"
                            aria-live="polite"
                        >
                            {{ selectedProductSlideIndex + 1 }} /
                            {{ featuredProducts.length }}
                        </span>
                    </div>

                    <div>
                        <p
                            class="mb-5 text-sm leading-6 break-words text-[var(--landing-brown)]/78"
                        >
                            {{ selectedProduct.description }}
                        </p>

                        <div
                            class="mb-5 rounded-[18px] border border-[var(--landing-line)] bg-[var(--landing-cream)] p-4"
                        >
                            <h3
                                class="mb-2 font-semibold text-[var(--landing-ink)]"
                            >
                                Spesifikasi:
                            </h3>
                            <p
                                class="text-sm leading-6 break-words whitespace-pre-line text-[var(--landing-brown)]/78"
                            >
                                {{ selectedProduct.specifications }}
                            </p>
                        </div>

                        <div
                            class="mb-5 grid gap-2 text-sm text-[var(--landing-brown)]/78 sm:grid-cols-2"
                        >
                            <p>
                                <strong class="text-[var(--landing-ink)]"
                                    >Minimal Pesanan:</strong
                                >
                                {{ selectedProduct.minimum_order }}
                                {{ selectedProduct.price_unit }}
                            </p>
                            <p>
                                <strong class="text-[var(--landing-ink)]"
                                    >Stok Tersedia:</strong
                                >
                                {{ selectedProduct.stock }} unit
                            </p>
                        </div>

                        <div
                            class="mb-5 text-2xl font-bold tracking-tight break-words text-[var(--landing-brown)]"
                        >
                            {{ productPriceLabel(selectedProduct) }}
                            <span
                                class="text-sm font-medium text-[var(--landing-brown)]/60"
                                >/ {{ selectedProduct.price_unit }}</span
                            >
                        </div>

                        <button
                            type="button"
                            @click="addSelectedProduct"
                            :disabled="!canAddSelected"
                            class="landing-button landing-button-dark w-full"
                        >
                            <ShoppingCart :size="19" />
                            Tambah ke Keranjang
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Floating Cart Button -->
        <button
            v-if="cartCount > 0"
            ref="cartTriggerElement"
            type="button"
            :aria-label="`Buka keranjang, ${cartCount} produk`"
            class="landing-floating-cart fixed right-4 bottom-4 z-50 flex items-center gap-2 rounded-full px-4 py-3 text-sm font-semibold shadow-[0_18px_45px_rgba(13,15,22,0.3)] transition sm:right-6"
            @click="openCart"
        >
            <ShoppingCart :size="20" />
            <span class="landing-floating-cart-label">Keranjang</span>
            <span
                class="flex h-6 min-w-6 items-center justify-center rounded-full bg-red-600 px-1.5 text-[11px] font-bold text-white ring-2 ring-white"
                >{{ cartCount }}</span
            >
        </button>

        <!-- Cart Sidebar -->
        <div
            v-if="showCart"
            class="fixed inset-0 z-50 bg-[var(--landing-night)]/58 backdrop-blur-[2px] transition"
            @click="showCart = false"
        ></div>
        <div
            v-if="showCart"
            ref="cartDialogElement"
            role="dialog"
            aria-modal="true"
            aria-labelledby="cart-dialog-title"
            tabindex="-1"
            data-landing-overlay="cart"
            class="landing-cart-drawer fixed top-0 right-0 bottom-0 z-50 w-full max-w-md overflow-y-auto"
        >
            <div
                class="sticky top-0 z-10 flex items-center justify-between border-b border-[var(--landing-line)] bg-white/92 px-5 py-5 backdrop-blur-xl sm:px-6"
            >
                <div>
                    <p class="landing-eyebrow mb-1">Pesanan Anda</p>
                    <h2
                        id="cart-dialog-title"
                        class="text-2xl font-semibold tracking-tight text-[var(--landing-ink)]"
                    >
                        Keranjang Belanja
                    </h2>
                </div>
                <button
                    type="button"
                    aria-label="Tutup keranjang"
                    data-overlay-initial-focus
                    @click="showCart = false"
                    class="landing-icon-button border-[var(--landing-line)] bg-white text-[var(--landing-ink)]"
                >
                    <X :size="22" />
                </button>
            </div>

            <div class="p-5 sm:p-6">
                <div
                    v-if="cartItems.length === 0"
                    class="landing-empty-state py-16"
                >
                    <ShoppingCart
                        :size="48"
                        class="mx-auto text-[var(--landing-brown)]/32"
                        aria-hidden="true"
                    />
                    <p class="mt-3 font-semibold text-[var(--landing-ink)]">
                        Keranjang belanja kosong
                    </p>
                </div>

                <div v-else class="mb-6 space-y-3">
                    <article
                        v-for="item in cartItems"
                        :key="`${item.id}-${item.variant_id ?? 'base'}`"
                        class="rounded-[18px] border border-[var(--landing-line)] bg-[var(--landing-ivory)] p-4"
                    >
                        <div
                            class="mb-3 flex items-start justify-between gap-3"
                        >
                            <div class="min-w-0">
                                <h3
                                    class="font-semibold break-words text-[var(--landing-ink)]"
                                >
                                    {{ item.name }}
                                </h3>
                                <p
                                    class="mt-1 text-sm break-words text-[var(--landing-brown)]/68"
                                >
                                    Rp {{ formatPrice(item.price_per_unit) }} /
                                    {{ item.price_unit }}
                                </p>
                            </div>
                            <button
                                type="button"
                                :aria-label="`Hapus ${item.name} dari keranjang`"
                                @click="
                                    removeFromCart(item.id, item.variant_id)
                                "
                                class="landing-icon-button !h-9 !w-9 shrink-0 border-transparent bg-transparent text-red-600 hover:bg-red-50"
                            >
                                <Trash2 :size="18" />
                            </button>
                        </div>

                        <div
                            class="flex flex-wrap items-center justify-between gap-3"
                        >
                            <div
                                class="flex items-center overflow-hidden rounded-xl border border-[var(--landing-line)] bg-white"
                            >
                                <button
                                    type="button"
                                    :aria-label="`Kurangi jumlah ${item.name}`"
                                    @click="
                                        updateQuantity(
                                            item.id,
                                            item.quantity - 1,
                                            item.variant_id,
                                        )
                                    "
                                    class="flex h-10 w-10 items-center justify-center text-[var(--landing-brown)] transition hover:bg-[var(--landing-cream)]"
                                >
                                    <Minus :size="16" />
                                </button>
                                <span
                                    class="min-w-10 px-2 text-center font-semibold text-[var(--landing-ink)]"
                                    >{{ item.quantity }}</span
                                >
                                <button
                                    type="button"
                                    :aria-label="`Tambah jumlah ${item.name}`"
                                    @click="
                                        updateQuantity(
                                            item.id,
                                            item.quantity + 1,
                                            item.variant_id,
                                        )
                                    "
                                    class="flex h-10 w-10 items-center justify-center text-[var(--landing-brown)] transition hover:bg-[var(--landing-cream)]"
                                >
                                    <Plus :size="16" />
                                </button>
                            </div>
                            <span
                                class="font-semibold break-words text-[var(--landing-ink)]"
                                >Rp
                                {{
                                    formatPrice(
                                        item.price_per_unit * item.quantity,
                                    )
                                }}</span
                            >
                        </div>
                    </article>
                </div>

                <div
                    v-if="cartItems.length > 0"
                    class="space-y-4 border-t border-[var(--landing-line)] pt-5"
                >
                    <div
                        class="flex justify-between gap-4 text-base font-bold text-[var(--landing-ink)]"
                    >
                        <span>Subtotal:</span>
                        <span class="text-right break-words"
                            >Rp {{ formatPrice(cartTotal) }}</span
                        >
                    </div>
                    <div
                        class="flex justify-between gap-4 text-base font-bold text-red-600"
                    >
                        <span>DP Minimal (30%):</span>
                        <span class="text-right break-words"
                            >Rp {{ formatPrice(dpAmount) }}</span
                        >
                    </div>
                    <button
                        type="button"
                        @click="
                            showCheckoutForm = true;
                            showCart = false;
                        "
                        class="landing-button landing-button-dark w-full"
                    >
                        Lanjut ke Checkout
                    </button>
                    <button
                        type="button"
                        @click="
                            clearCart();
                            showCart = false;
                        "
                        class="landing-button landing-button-outline w-full"
                    >
                        Kosongkan Keranjang
                    </button>
                </div>
            </div>
        </div>

        <!-- Checkout Form Modal -->
        <div
            v-if="showCheckoutForm"
            class="landing-modal-backdrop fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6"
            @click.self="showCheckoutForm = false"
        >
            <div
                ref="checkoutDialogElement"
                role="dialog"
                aria-modal="true"
                aria-labelledby="checkout-dialog-title"
                tabindex="-1"
                data-landing-overlay="checkout"
                class="landing-modal-panel max-h-[94dvh] w-full max-w-3xl overflow-y-auto p-5 sm:p-8"
            >
                <div class="mb-7 flex items-start justify-between gap-4">
                    <div>
                        <p class="landing-eyebrow mb-2">Checkout</p>
                        <h2
                            id="checkout-dialog-title"
                            class="text-2xl font-semibold tracking-tight text-[var(--landing-ink)] sm:text-3xl"
                        >
                            Form Checkout
                        </h2>
                    </div>
                    <button
                        type="button"
                        aria-label="Tutup checkout"
                        data-overlay-initial-focus
                        @click="showCheckoutForm = false"
                        class="landing-icon-button shrink-0 border-[var(--landing-line)] bg-white text-[var(--landing-ink)]"
                    >
                        <X :size="22" />
                    </button>
                </div>

                <form @submit.prevent="submitCheckout" class="space-y-4">
                    <!-- Data Pemesan Section -->
                    <div class="checkout-section">
                        <h3
                            class="mb-4 text-lg font-semibold text-[var(--landing-ink)]"
                        >
                            Data Pemesan
                        </h3>

                        <div class="mb-4">
                            <label for="checkout-name" class="checkout-label"
                                >Nama Lengkap *</label
                            >
                            <input
                                id="checkout-name"
                                v-model="checkoutForm.nama"
                                type="text"
                                autocomplete="name"
                                required
                                class="landing-input"
                                placeholder="Masukkan nama lengkap"
                            />
                        </div>

                        <div class="mb-4">
                            <label for="checkout-phone" class="checkout-label"
                                >Nomor HP *</label
                            >
                            <input
                                id="checkout-phone"
                                v-model="checkoutForm.nomorHp"
                                type="tel"
                                autocomplete="tel"
                                required
                                class="landing-input"
                                placeholder="Contoh: 08123456789"
                            />
                        </div>

                        <div class="mb-4">
                            <label for="checkout-purpose" class="checkout-label"
                                >Keperluan Acara *</label
                            >
                            <input
                                id="checkout-purpose"
                                v-model="checkoutForm.keperluan"
                                type="text"
                                required
                                class="landing-input"
                                placeholder="Contoh: Pernikahan, Gathering, dll"
                            />
                        </div>
                    </div>

                    <!-- Detail Acara Section -->
                    <div class="checkout-section">
                        <h3
                            class="mb-4 text-lg font-semibold text-[var(--landing-ink)]"
                        >
                            Detail Acara
                        </h3>

                        <div class="mb-4">
                            <label for="checkout-date" class="checkout-label"
                                >Tanggal Acara *</label
                            >
                            <input
                                id="checkout-date"
                                v-model="checkoutForm.tanggalAcara"
                                type="date"
                                required
                                class="landing-input"
                            />
                        </div>

                        <div class="mb-4">
                            <label for="checkout-time" class="checkout-label"
                                >Jam Acara *</label
                            >
                            <input
                                id="checkout-time"
                                v-model="checkoutForm.jamAcara"
                                type="time"
                                required
                                class="landing-input"
                            />
                        </div>

                        <div class="mb-4">
                            <label for="checkout-address" class="checkout-label"
                                >Alamat Acara *</label
                            >
                            <textarea
                                id="checkout-address"
                                v-model="checkoutForm.alamatAcara"
                                autocomplete="street-address"
                                required
                                rows="3"
                                class="landing-input resize-none"
                                placeholder="Masukkan alamat lengkap acara"
                            />
                        </div>

                        <div class="mb-4">
                            <label
                                for="checkout-location"
                                class="checkout-label"
                                >Link Lokasi Acara (Google Maps, dll)</label
                            >
                            <input
                                id="checkout-location"
                                v-model="checkoutForm.linkLokasi"
                                type="url"
                                class="landing-input"
                                placeholder="https://maps.google.com/..."
                            />
                        </div>

                        <div class="mb-4">
                            <label for="checkout-notes" class="checkout-label"
                                >Catatan Tambahan (Opsional)</label
                            >
                            <textarea
                                id="checkout-notes"
                                v-model="checkoutForm.catatan"
                                rows="3"
                                class="landing-input resize-none"
                                placeholder="Catatan khusus untuk pesanan Anda"
                            />
                        </div>
                    </div>

                    <!-- Order Summary Section -->
                    <div class="checkout-summary mb-4">
                        <h3
                            class="mb-3 text-lg font-semibold text-[var(--landing-ink)]"
                        >
                            Ringkasan Pesanan
                        </h3>
                        <div
                            class="mb-3 max-h-32 space-y-2 overflow-y-auto border-b border-[var(--landing-line)] pb-3"
                        >
                            <div
                                v-for="item in cartItems"
                                :key="`${item.id}-${item.variant_id ?? 'base'}`"
                                class="flex justify-between gap-4 text-sm"
                            >
                                <span
                                    class="break-words text-[var(--landing-brown)]/75"
                                    >{{ item.name }} ({{ item.quantity }}
                                    {{ item.price_unit }})</span
                                >
                                <span
                                    class="shrink-0 font-semibold text-[var(--landing-ink)]"
                                    >Rp
                                    {{
                                        formatPrice(
                                            item.price_per_unit * item.quantity,
                                        )
                                    }}</span
                                >
                            </div>
                        </div>
                        <div class="mb-2 flex justify-between gap-4">
                            <span class="text-[var(--landing-brown)]/75"
                                >Total Pesanan:</span
                            >
                            <span
                                class="font-bold break-words text-[var(--landing-ink)]"
                                >Rp {{ formatPrice(cartTotal) }}</span
                            >
                        </div>
                        <div
                            class="flex justify-between gap-4 font-bold text-red-600"
                        >
                            <span>DP Minimal (30%):</span>
                            <span class="text-right break-words"
                                >Rp {{ formatPrice(dpAmount) }}</span
                            >
                        </div>
                    </div>

                    <!-- Payment Info Section -->
                    <div class="checkout-payment mb-4">
                        <h3
                            class="mb-2 text-sm font-semibold text-[var(--landing-ink)]"
                        >
                            Informasi Pembayaran
                        </h3>
                        <p
                            class="text-sm leading-6 break-words text-[var(--landing-brown)]/78"
                        >
                            DP Minimal 30%. Transfer ke
                            {{ props.ownerBankName }}
                            <strong>{{ props.ownerBankAccount }}</strong> a/n
                            <strong>{{ props.ownerName }}</strong>
                        </p>
                        <p
                            class="mt-2 text-xs leading-5 text-[var(--landing-brown)]/65"
                        >
                            Pesanan Anda akan diproses setelah kami menerima DP.
                            Sisanya dapat dibayar sebelum pengiriman atau hari H
                            acara.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col-reverse gap-3 sm:flex-row">
                        <button
                            type="button"
                            @click="showCheckoutForm = false"
                            class="landing-button landing-button-outline flex-1"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="landing-button landing-button-success flex-1"
                        >
                            <MessageCircle :size="19" />
                            Kirim ke WhatsApp
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    MessageCircle,
    Image,
    Star,
    ChevronUp,
    ChevronDown,
    Zap,
    Gem,
    Users,
    Truck,
    MapPin,
    Phone,
    Mail,
    X,
    ShoppingCart,
    Trash2,
    Plus,
    Minus,
} from 'lucide-vue-next';
import { computed, ref, onMounted, onUnmounted, watch, nextTick } from 'vue';
import ProductVariantOrderForm from '@/components/ProductVariantOrderForm.vue';
import { useCart } from '@/composables/useCart';
import { useOverlayFocus } from '@/composables/useOverlayFocus';
import { buildWhatsappUrl } from '@/composables/useWhatsApp';
import BlankLayout from '@/layouts/BlankLayout.vue';
import { formatPrice } from '@/lib/formatters';
import { activeVariants, productPriceLabel } from '@/lib/productPricing';
import {
    REFERENCE_IMAGES,
    applyImageFallback,
    referenceGalleryImage,
    referenceProductImage,
} from '@/lib/referenceImages';
import type { ProductVariant } from '@/types/product';

defineOptions({
    layout: BlankLayout,
});

interface Category {
    id: number;
    name: string;
    slug: string;
}

interface Product {
    variants: ProductVariant[];
    id: number;
    name: string;
    description: string | null;
    price_per_unit: number | string;
    price_unit: string;
    minimum_order: number;
    specifications: string | null;
    stock: number;
    category_id: number;
    sort_order?: number;
    image?: string;
}

interface Testimonial {
    id: number;
    content: string;
    client_name: string;
    client_role?: string;
    rating: number;
}

interface Faq {
    id: number;
    question: string;
    answer: string;
    category?: string;
}

interface Gallery {
    id: number;
    title: string;
    image: string;
    description?: string;
    category?: string;
}

interface Service {
    id: number;
    title: string;
    slug: string;
    description: string;
    icon?: string;
    region?: string | null;
}

interface Article {
    id: number;
    title: string;
    slug: string;
    excerpt?: string | null;
    content?: string | null;
    image?: string | null;
    author?: string | null;
    category?: string | null;
    published_at?: string | null;
}

interface Props {
    head?: { title?: string };
    businessName: string;
    businessService: string;
    categories: Category[];
    featuredProducts: Product[];
    services: Service[];
    galleries: Gallery[];
    testimonials: Testimonial[];
    faqs: Faq[];
    articles?: Article[];
    whatsappNumber: string;
    ownerName: string;
    ownerBankAccount: string;
    ownerBankName: string;
    email?: string;
    phone?: string;
    instagram?: string;
    tiktok?: string;
    facebook?: string;
    locationLink?: string;
    mapEmbedUrl?: string | null;
}

const props = defineProps<Props>();

const {
    cartItems,
    cartCount,
    cartTotal,
    dpAmount,
    addToCart,
    removeFromCart,
    updateQuantity,
    clearCart,
} = useCart();

const mobileMenuOpen = ref(false);
const isLainnyaOpen = ref(false);
const selectedProduct = ref<Product | null>(null);
const showProductDetail = ref(false);
const canAddSelected = computed(() => {
    const product = selectedProduct.value;

    if (!product) {
        return false;
    }

    const stock = product.stock;
    const quantity =
        cartItems.value.find(
            (item) => item.id === product.id && item.variant_id === undefined,
        )?.quantity ?? 0;

    return stock >= quantity + product.minimum_order;
});
function openProduct(product: Product) {
    selectedProduct.value = product;
    const productIndex = featuredProducts.value.findIndex(
        (featuredProduct) => featuredProduct.id === product.id,
    );

    if (productIndex >= 0) {
        currentProductSlideIndex.value = productIndex;
    }

    showProductDetail.value = true;
}
function addSelectedProduct() {
    if (
        selectedProduct.value &&
        canAddSelected.value &&
        addToCart(selectedProduct.value, selectedProduct.value.minimum_order)
    ) {
        showProductDetail.value = false;
    }
}

const CATALOG_PAGE_SIZE = 6;
const catalogPage = ref(1);
const selectedCatalogVariants = ref<Record<number, string>>({});
const catalogJustAddedProductId = ref<number | null>(null);
let catalogAddedTimer: ReturnType<typeof setTimeout> | null = null;

function catalogVariants(product: Product): ProductVariant[] {
    return activeVariants(product);
}

function catalogVariant(product: Product): ProductVariant | undefined {
    const variants = catalogVariants(product);
    const selectedName = selectedCatalogVariants.value[product.id];

    return variants.find((variant) => variant.name === selectedName) ?? variants[0];
}

function selectCatalogVariant(
    product: Product,
    variant: ProductVariant,
): void {
    selectedCatalogVariants.value[product.id] = variant.name;
    catalogQuantities.value[product.id] = 0;
}

function catalogPriceLabel(product: Product): string {
    const variant = catalogVariant(product);

    if (product.variants.length > 0 && !variant) {
        return 'Varian tidak tersedia';
    }

    return `Rp ${formatPrice(Number(variant?.price ?? product.price_per_unit))}`;
}

function catalogRemainingStock(product: Product): number {
    const variant = catalogVariant(product);

    if (product.variants.length > 0 && !variant) {
        return 0;
    }

    const inCart =
        cartItems.value.find(
            (item) =>
                item.id === product.id && item.variant_id === variant?.id,
        )?.quantity ?? 0;

    return Math.max(0, Number(variant?.stock ?? product.stock) - inCart);
}

function catalogCanAdd(product: Product): boolean {
    const variant = catalogVariant(product);
    const quantity = catalogQuantities.value[product.id] ?? 0;

    return (
        (product.variants.length === 0 || !!variant) &&
        catalogRemainingStock(product) >= product.minimum_order &&
        (quantity === 0 ||
            (quantity >= product.minimum_order &&
                quantity <= catalogRemainingStock(product)))
    );
}

function catalogCanIncrease(product: Product): boolean {
    const quantity = catalogQuantities.value[product.id] ?? 0;
    const remaining = catalogRemainingStock(product);

    return (
        remaining >= product.minimum_order &&
        (quantity === 0
            ? remaining >= product.minimum_order
            : quantity < remaining)
    );
}

function catalogUpdateQty(product: Product, delta: number): void {
    const current = catalogQuantities.value[product.id] ?? 0;
    const remaining = catalogRemainingStock(product);

    if (remaining < product.minimum_order) {
        catalogQuantities.value[product.id] = 0;

        return;
    }

    const next =
        delta > 0
            ? current < product.minimum_order
                ? product.minimum_order
                : current + 1
            : current <= product.minimum_order
              ? 0
              : current - 1;

    catalogQuantities.value[product.id] = Math.min(next, remaining);
}

function catalogAddToCart(product: Product): void {
    const variant = catalogVariant(product);
    const qty = Math.max(
        catalogQuantities.value[product.id] ?? 0,
        product.minimum_order,
    );

    if (!catalogCanAdd(product) || qty > catalogRemainingStock(product)) {
        return;
    }

    if (!addToCart(product, qty, variant)) {
        return;
    }

    catalogQuantities.value[product.id] = 0;
    catalogJustAddedProductId.value = product.id;

    if (catalogAddedTimer) {
        clearTimeout(catalogAddedTimer);
    }

    catalogAddedTimer = setTimeout(() => {
        catalogJustAddedProductId.value = null;
        catalogAddedTimer = null;
    }, 1400);
}
const openFaqIdx = ref(-1);
const activeSection = ref('hero');
const isMoreSectionActive = computed(() =>
    ['gallery', 'tentang-kami', 'testimonial', 'faq', 'maps'].includes(
        activeSection.value,
    ),
);
const showCart = ref(false);
const showCheckoutForm = ref(false);
const showGalleryLightbox = ref(false);
const currentGalleryIndex = ref(0);
const currentGalleryPageIndex = ref(0);
const currentTestimonialIndex = ref(0);
const currentProductSlideIndex = ref(0);
let productAutoSlideInterval: ReturnType<typeof setInterval> | null = null;
let testimonialAutoSlideInterval: ReturnType<typeof setInterval> | null = null;

const landingRootElement = ref<HTMLElement | null>(null);
const productDialogElement = ref<HTMLElement | null>(null);
const galleryDialogElement = ref<HTMLElement | null>(null);
const cartDialogElement = ref<HTMLElement | null>(null);
const checkoutDialogElement = ref<HTMLElement | null>(null);
const cartTriggerElement = ref<HTMLElement | null>(null);
let landingImageObserver: MutationObserver | null = null;
let landingSectionObserver: IntersectionObserver | null = null;
let removeLandingListeners: (() => void) | null = null;

const { handleOverlayKeydown } = useOverlayFocus({
    product: {
        element: productDialogElement,
        isOpen: showProductDetail,
        onEscape: () => {
            showProductDetail.value = false;
        },
    },
    gallery: {
        element: galleryDialogElement,
        isOpen: showGalleryLightbox,
        onEscape: () => {
            closeGalleryLightbox();
        },
    },
    cart: {
        element: cartDialogElement,
        isOpen: showCart,
        onEscape: () => {
            showCart.value = false;
        },
    },
    checkout: {
        element: checkoutDialogElement,
        isOpen: showCheckoutForm,
        onEscape: () => {
            showCheckoutForm.value = false;
        },
        restoreFocus: () => cartTriggerElement.value,
    },
});

// Form data for checkout
const checkoutForm = ref({
    nama: '',
    nomorHp: '',
    keperluan: '',
    tanggalAcara: '',
    jamAcara: '',
    alamatAcara: '',
    linkLokasi: '',
    catatan: '',
});

// Consultation form data
const consultationForm = ref({
    nama: '',
    pesan: '',
});

// Computed properties from database (not hardcoded)
const services = computed(() => props.services || []);
const galleries = computed(() => props.galleries || []);
const testimonials = computed(() => props.testimonials || []);
const faqs = computed(() => props.faqs || []);
const featuredProducts = computed(() => props.featuredProducts || []);
const articles = computed(() => props.articles || []);
const selectedProductSlideIndex = computed(() => {
    if (!selectedProduct.value) {
        return -1;
    }

    return featuredProducts.value.findIndex(
        (product) => product.id === selectedProduct.value?.id,
    );
});
const canNavigateProductDetail = computed(
    () =>
        featuredProducts.value.length > 1 &&
        selectedProductSlideIndex.value >= 0,
);
const currentHeroProduct = computed(
    () =>
        featuredProducts.value[currentProductSlideIndex.value] ??
        featuredProducts.value[0] ??
        null,
);
const heroBackgroundImage = computed(() => {
    const product = currentHeroProduct.value;

    return product
        ? product.image || referenceProductImage(product.name)
        : REFERENCE_IMAGES.hero;
});
const heroPreviewProducts = computed(() => {
    const products = featuredProducts.value;
    const previewCount = Math.min(3, products.length);

    return Array.from({ length: previewCount }, (_, index) => {
        const productIndex =
            (currentProductSlideIndex.value + index) % products.length;

        return products[productIndex];
    }).filter((product): product is Product => product !== undefined);
});

function formatArticleDate(value: string): string {
    return new Date(value).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
}

const currentGalleryImage = computed(() => {
    return galleries.value[currentGalleryIndex.value] || galleries.value[0];
});

const visibleTestimonials = computed(() => {
    const total = testimonials.value.length;

    if (total <= 6) {
        return testimonials.value;
    }

    // Show 6 testimonials at a time, sliding through all
    const startIdx = currentTestimonialIndex.value;
    const visibleCount = 6;
    const result = [];

    for (let i = 0; i < visibleCount; i++) {
        const idx = (startIdx + i) % total;
        result.push(testimonials.value[idx]);
    }

    return result;
});

const catalogSearchQuery = ref('');
const catalogSortBy = ref('rekomendasi');
const selectedCategory = ref<number | null>(null);
const catalogQuantities = ref<Record<number, number>>({});

function catalogUnitPrice(product: Product): number {
    const prices = catalogVariants(product).map((variant) =>
        Number(variant.price),
    );

    return prices.length
        ? Math.min(...prices)
        : Number(product.price_per_unit);
}

const filteredProducts = computed(() => {
    let list = (props.featuredProducts || []).filter(
        (p: Product) =>
            selectedCategory.value === null ||
            p.category_id === selectedCategory.value,
    );
    const q = catalogSearchQuery.value.trim().toLowerCase();

    if (q) {
        list = list.filter(
            (p) =>
                p.name.toLowerCase().includes(q) ||
                (p.description || '').toLowerCase().includes(q) ||
                (p.specifications || '').toLowerCase().includes(q) ||
                catalogCategoryName(p.category_id).toLowerCase().includes(q),
        );
    }

    return list.slice().sort((a, b) => {
        switch (catalogSortBy.value) {
            case 'termurah':
                return catalogUnitPrice(a) - catalogUnitPrice(b);
            case 'terbaru':
                return b.id - a.id;
            case 'terpopuler':
                return (
                    Number(a.sort_order ?? 0) -
                        Number(b.sort_order ?? 0) ||
                    a.id - b.id
                );
            case 'rekomendasi':
            default:
                return a.id - b.id;
        }
    });
});

const totalCatalogPages = computed(() =>
    Math.max(1, Math.ceil(filteredProducts.value.length / CATALOG_PAGE_SIZE)),
);
const paginatedProducts = computed(() => {
    const start = (catalogPage.value - 1) * CATALOG_PAGE_SIZE;

    return filteredProducts.value.slice(start, start + CATALOG_PAGE_SIZE);
});

watch(filteredProducts, () => {
    catalogPage.value = 1;
});

function catalogCategoryName(categoryId: number): string {
    return (
        props.categories?.find((c) => c.id === categoryId)?.name ??
        'Perlengkapan'
    );
}

const GALLERY_ITEMS_PER_PAGE = 12;

const mapEmbedUrl = computed(
    () =>
        props.mapEmbedUrl ||
        'https://www.google.com/maps?q=Bekasi%2C%20Indonesia&output=embed',
);

const visibleGalleries = computed(() => {
    const total = galleries.value.length;

    if (total <= GALLERY_ITEMS_PER_PAGE) {
        return galleries.value;
    }

    const startIdx = currentGalleryPageIndex.value * GALLERY_ITEMS_PER_PAGE;
    const endIdx = startIdx + GALLERY_ITEMS_PER_PAGE;

    return galleries.value.slice(startIdx, endIdx);
});

const totalGalleryPages = computed(() => {
    return Math.ceil(galleries.value.length / GALLERY_ITEMS_PER_PAGE);
});

// Helper function to convert icon string to component

function scrollToSection(id: string): void {
    const element = document.getElementById(id);

    if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
    }
}

function scrollToTop(): void {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function openCart(event: MouseEvent): void {
    if (event.currentTarget instanceof HTMLButtonElement) {
        cartTriggerElement.value = event.currentTarget;
    }

    showCart.value = true;
}

function hideBrokenImage(event: Event): void {
    const target = event.currentTarget;

    if (target instanceof HTMLImageElement) {
        target.hidden = true;
    }
}

function handleReferenceImageError(
    event: Event,
    fallbackSrc: string,
): void {
    applyImageFallback(event, fallbackSrc);
}

function handleProductImageError(event: Event, product: Product): void {
    handleReferenceImageError(
        event,
        referenceProductImage(product.name),
    );
}

function handleHeroBackgroundError(event: Event): void {
    const product = currentHeroProduct.value;

    if (product) {
        handleProductImageError(event, product);
    } else {
        hideBrokenImage(event);
    }
}

function handleGalleryImageError(event: Event, gallery: Gallery): void {
    handleReferenceImageError(
        event,
        referenceGalleryImage(gallery.title, gallery.category || ''),
    );
}

function hideBrokenImages(): void {
    const root = landingRootElement.value;

    if (!root) {
        return;
    }

    root.querySelectorAll('img').forEach((image) => {
        if (image.complete && image.naturalWidth === 0) {
            const failedSrc = image.getAttribute('src');
            image.dispatchEvent(new Event('error'));

            if (image.getAttribute('src') === failedSrc) {
                image.hidden = true;
            }
        }
    });
}

function submitCheckout(): void {
    // Validate form
    if (
        !checkoutForm.value.nama ||
        !checkoutForm.value.nomorHp ||
        !checkoutForm.value.alamatAcara
    ) {
        alert('Mohon lengkapi data pemesan (nama, nomor HP, alamat acara)');

        return;
    }

    if (cartItems.value.length === 0) {
        alert('Keranjang belanja kosong');

        return;
    }

    // Build order message
    const orderDetails = cartItems.value
        .map(
            (item) =>
                `• ${item.name} - ${item.quantity} ${item.price_unit} - Rp ${(item.price_per_unit * item.quantity).toLocaleString('id-ID')}`,
        )
        .join('\n');

    const message = `
*PESANAN BARU DARI LANDING PAGE*

*Data Pemesan:*
Nama: ${checkoutForm.value.nama}
Nomor HP: ${checkoutForm.value.nomorHp}
Keperluan: ${checkoutForm.value.keperluan}
Tanggal Acara: ${checkoutForm.value.tanggalAcara}
Jam Acara: ${checkoutForm.value.jamAcara}
Alamat: ${checkoutForm.value.alamatAcara}
Link Lokasi: ${checkoutForm.value.linkLokasi || '-'}
Catatan: ${checkoutForm.value.catatan || '-'}

*Detail Pesanan:*
${orderDetails}

*TOTAL: Rp ${cartTotal.value.toLocaleString('id-ID')}*
*DP (30%): Rp ${dpAmount.value.toLocaleString('id-ID')}*

Transfer ke ${props.ownerBankName} ${props.ownerBankAccount} a/n ${props.ownerName}
`;

    window.open(
        buildWhatsappUrl(props.whatsappNumber, message.trim()),
        '_blank',
    );

    // Clear cart and form
    clearCart();
    checkoutForm.value = {
        nama: '',
        nomorHp: '',
        keperluan: '',
        tanggalAcara: '',
        jamAcara: '',
        alamatAcara: '',
        linkLokasi: '',
        catatan: '',
    };
    showCheckoutForm.value = false;
    showCart.value = false;
}

function submitConsultation(): void {
    // Validate form
    if (!consultationForm.value.nama || !consultationForm.value.pesan) {
        alert('Mohon lengkapi nama dan pesan');

        return;
    }

    const message = `
Nama: ${consultationForm.value.nama}
Pesan: ${consultationForm.value.pesan}
`;

    window.open(
        buildWhatsappUrl(props.whatsappNumber, message.trim()),
        '_blank',
    );

    // Clear form
    consultationForm.value = {
        nama: '',
        pesan: '',
    };
}

// Gallery Lightbox Functions
function openGalleryLightbox(index: number): void {
    // Calculate the actual index in the full galleries array
    const actualIndex =
        currentGalleryPageIndex.value * GALLERY_ITEMS_PER_PAGE + index;
    currentGalleryIndex.value = actualIndex;
    showGalleryLightbox.value = true;
}

function closeGalleryLightbox(): void {
    showGalleryLightbox.value = false;
}

function prevGalleryImage(): void {
    if (currentGalleryIndex.value === 0) {
        currentGalleryIndex.value = galleries.value.length - 1;
    } else {
        currentGalleryIndex.value--;
    }
}

function nextGalleryImage(): void {
    if (currentGalleryIndex.value === galleries.value.length - 1) {
        currentGalleryIndex.value = 0;
    } else {
        currentGalleryIndex.value++;
    }
}

// Gallery Page Navigation Functions
function prevGalleryPage(): void {
    if (currentGalleryPageIndex.value === 0) {
        currentGalleryPageIndex.value = totalGalleryPages.value - 1;
    } else {
        currentGalleryPageIndex.value--;
    }
}

function nextGalleryPage(): void {
    if (currentGalleryPageIndex.value === totalGalleryPages.value - 1) {
        currentGalleryPageIndex.value = 0;
    } else {
        currentGalleryPageIndex.value++;
    }
}

// Product Slider Functions
function prevProductSlide(): void {
    if (currentProductSlideIndex.value === 0) {
        currentProductSlideIndex.value = featuredProducts.value.length - 1;
    } else {
        currentProductSlideIndex.value--;
    }
}

function nextProductSlide(): void {
    if (currentProductSlideIndex.value === featuredProducts.value.length - 1) {
        currentProductSlideIndex.value = 0;
    } else {
        currentProductSlideIndex.value++;
    }
}

function navigateSelectedProduct(direction: -1 | 1): void {
    const products = featuredProducts.value;
    const currentIndex = selectedProductSlideIndex.value;

    if (currentIndex < 0 || products.length < 2) {
        return;
    }

    const nextIndex = (currentIndex + direction + products.length) % products.length;
    const nextProduct = products[nextIndex];

    if (nextProduct) {
        selectedProduct.value = nextProduct;
        currentProductSlideIndex.value = nextIndex;
    }
}

function startProductAutoSlide(): void {
    stopProductAutoSlide();
    productAutoSlideInterval = setInterval(() => {
        nextProductSlide();
    }, 5000);
}
function stopProductAutoSlide(): void {
    if (productAutoSlideInterval) {
        clearInterval(productAutoSlideInterval);
        productAutoSlideInterval = null;
    }
}

// Testimonial Slider Functions
function prevTestimonial(): void {
    const total = testimonials.value.length;

    if (total <= 6) {
        return;
    }

    if (currentTestimonialIndex.value === 0) {
        currentTestimonialIndex.value = total - 1;
    } else {
        currentTestimonialIndex.value--;
    }
}

function nextTestimonial(): void {
    const total = testimonials.value.length;

    if (total <= 6) {
        return;
    }

    if (currentTestimonialIndex.value === total - 1) {
        currentTestimonialIndex.value = 0;
    } else {
        currentTestimonialIndex.value++;
    }
}

function startTestimonialAutoSlide(): void {
    const total = testimonials.value.length;

    if (total <= 6) {
        return;
    }

    stopTestimonialAutoSlide();
    testimonialAutoSlideInterval = setInterval(() => {
        nextTestimonial();
    }, 5000);
}

function stopTestimonialAutoSlide(): void {
    if (testimonialAutoSlideInterval) {
        clearInterval(testimonialAutoSlideInterval);
        testimonialAutoSlideInterval = null;
    }
}

// Initialize with all products (null = show all)

onMounted(() => {
    const sections = [
        'top',
        'services',
        'catalog',
        'gallery',
        'tentang-kami',
        'testimonial',
        'faq',
        'artikel',
        'maps',
        'contact',
    ];

    // Intersection Observer
    landingSectionObserver! = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    activeSection.value =
                        entry.target.id === 'top'
                            ? 'hero'
                            : entry.target.id;
                }
            });
        },
        {
            threshold: 0.3,
        },
    );

    sections.forEach((id) => {
        const el = document.getElementById(id);

        if (el) {
            landingSectionObserver!.observe(el);
        }
    });

    // Scroll event sebagai fallback
    const handleScroll = () => {
        let currentSection = 'hero';

        for (const sectionId of sections) {
            const el = document.getElementById(sectionId);

            if (el && el.getBoundingClientRect().top < window.innerHeight / 2) {
                currentSection = sectionId === 'top' ? 'hero' : sectionId;
            }
        }

        activeSection.value = currentSection;
    };

    // Keyboard navigation untuk gallery lightbox dan overlay
    const handleKeyDown = (e: KeyboardEvent) => {
        handleOverlayKeydown(e);

        if (!showGalleryLightbox.value) {
            return;
        }

        if (e.key === 'ArrowLeft') {
            prevGalleryImage();
        } else if (e.key === 'ArrowRight') {
            nextGalleryImage();
        }
    };

    const handleResize = () => {
        if (window.innerWidth >= 1024) {
            mobileMenuOpen.value = false;
        }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('resize', handleResize);
    window.addEventListener('keydown', handleKeyDown);

    const root = landingRootElement.value;

    if (root) {
        landingImageObserver = new MutationObserver(() => {
            hideBrokenImages();
        });
        landingImageObserver.observe(root, {
            childList: true,
            subtree: true,
            attributeFilter: ['src'],
            attributes: true,
        });
    }

    void nextTick(hideBrokenImages);

    removeLandingListeners = () => {
        window.removeEventListener('scroll', handleScroll);
        window.removeEventListener('resize', handleResize);
        window.removeEventListener('keydown', handleKeyDown);
    };
});

// Clean up on unmount
onUnmounted(() => {
    stopProductAutoSlide();
    stopTestimonialAutoSlide();

    if (catalogAddedTimer) {
        clearTimeout(catalogAddedTimer);
    }

    landingImageObserver?.disconnect();
    landingImageObserver = null;
    landingSectionObserver?.disconnect();
    landingSectionObserver = null;
    removeLandingListeners?.();
    removeLandingListeners = null;
});

// Watch testimonials length to start auto-slide when data loads
watch(
    () => props.testimonials?.length,
    (length) => {
        if (length && length > 6) {
            stopTestimonialAutoSlide();

            // Reset index jika melebihi range
            if (currentTestimonialIndex.value >= length) {
                currentTestimonialIndex.value = 0;
            }

            startTestimonialAutoSlide();
        } else if (length && length <= 6) {
            stopTestimonialAutoSlide();
        }
    },
    { immediate: true },
);
// Watch featured products length to start auto-slide when data loads
watch(
    () => props.featuredProducts?.length,
    (length) => {
        if (length && length > 1) {
            stopProductAutoSlide();

            // Reset index jika melebihi range
            if (currentProductSlideIndex.value >= length) {
                currentProductSlideIndex.value = 0;
            }

            // Selalu mulai dari slide pertama setelah data dimuat
            currentProductSlideIndex.value = 0;

            if (!showProductDetail.value) {
                startProductAutoSlide();
            }
        } else {
            stopProductAutoSlide();
        }
    },
    { immediate: true },
);
watch(showProductDetail, (isOpen) => {
    if (isOpen) {
        stopProductAutoSlide();
    } else if (featuredProducts.value.length > 1) {
        startProductAutoSlide();
    }
});
</script>

<style scoped>
.landing-page {
    --landing-ink: #29261f;
    --landing-night: #0d0f16;
    --landing-gold: #caa86a;
    --landing-gold-soft: #e8d4a7;
    --landing-cream: #f7f3eb;
    --landing-ivory: #faf7f2;
    --landing-paper: #ffffff;
    --landing-brown: #4c4030;
    --landing-line: #e8e1d5;
    overflow-x: clip;
    background: linear-gradient(180deg, #fcfaf5 0%, #f9f6ee 55%, #f3ede3 100%);
    color: var(--landing-ink);
    overflow-wrap: anywhere;
}

.landing-page :where(button, a, input, textarea, select):focus-visible {
    outline: 2px solid var(--landing-gold);
    outline-offset: 3px;
}

.landing-section,
.landing-page [data-landing-section] {
    position: relative;
    scroll-margin-top: 6rem;
}

.landing-eyebrow {
    color: rgb(76 64 48 / 82%);
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    line-height: 1.4;
    text-transform: uppercase;
}

.landing-eyebrow-light {
    color: var(--landing-gold-soft);
}

.landing-section-heading {
    text-align: center;
}

.landing-section-title {
    color: var(--landing-ink);
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 600;
    letter-spacing: -0.035em;
    line-height: 1.08;
}

.landing-section-copy {
    margin-top: 1rem;
    color: rgb(76 64 48 / 80%);
    font-size: 0.95rem;
    line-height: 1.75;
}

.landing-nav-link {
    min-height: 44px;
    padding: 0.65rem 0.35rem;
    color: rgb(31 41 55 / 90%);
    font-size: 0.9rem;
    font-weight: 500;
    white-space: nowrap;
    transition: 160ms ease;
}

.landing-nav-link:hover,
.landing-nav-link.is-active {
    background: transparent;
    color: #2563eb;
}

.landing-button {
    display: inline-flex;
    min-height: 46px;
    align-items: center;
    justify-content: center;
    gap: 0.55rem;
    border-radius: 999px;
    padding: 0.72rem 1.4rem;
    font-size: 0.875rem;
    font-weight: 700;
    line-height: 1.2;
    transition: 180ms ease;
}

.landing-button:not(:disabled):hover {
    transform: translateY(-2px);
}

.landing-button:disabled {
    cursor: not-allowed;
    opacity: 0.45;
}

.landing-button-gold {
    background: var(--landing-gold);
    color: var(--landing-night);
    box-shadow: 0 12px 30px rgb(202 168 106 / 22%);
}

.landing-button-gold:hover {
    background: var(--landing-gold-soft);
}

.landing-button-dark {
    background: var(--landing-ink);
    color: #ffffff;
    box-shadow: 0 12px 28px rgb(41 38 31 / 18%);
}

.landing-button-dark:hover {
    background: var(--landing-night);
}

.landing-button-light {
    background: #ffffff;
    color: var(--landing-ink);
}

.landing-button-outline {
    border: 1px solid var(--landing-gold);
    background: #fffaf2;
    color: #8a6b35;
}

.landing-button-outline:hover {
    border-color: var(--landing-gold);
    background: var(--landing-cream);
}

.landing-button-success {
    background: #16794b;
    color: #ffffff;
    box-shadow: 0 12px 28px rgb(22 121 75 / 18%);
}

.landing-button-success:hover {
    background: #11633d;
}

.landing-icon-button {
    display: inline-flex;
    width: 44px;
    height: 44px;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--landing-line);
    border-radius: 999px;
    background: #ffffff;
    color: var(--landing-ink);
    transition: 160ms ease;
}

.landing-icon-button:hover {
    border-color: var(--landing-gold);
    background: var(--landing-cream);
}

.landing-hero {
    isolation: isolate;
    background:
        radial-gradient(
            circle at 18% 15%,
            rgb(202 168 106 / 15%),
            transparent 28%
        ),
        linear-gradient(
            135deg,
            #161922 0%,
            var(--landing-night) 48%,
            #11131a 100%
        );
}

.landing-hero::after {
    position: absolute;
    inset: 0 auto 0 0;
    width: 4px;
    background: linear-gradient(180deg, var(--landing-gold), transparent 82%);
    content: '';
}

.landing-hero-glow {
    position: absolute;
    top: -18%;
    right: -12%;
    width: 520px;
    height: 520px;
    border-radius: 50%;
    background: radial-gradient(
        circle,
        rgb(202 168 106 / 22%),
        transparent 66%
    );
    filter: blur(8px);
    pointer-events: none;
}

.landing-hero-grid {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgb(255 255 255 / 3%) 1px, transparent 1px),
        linear-gradient(90deg, rgb(255 255 255 / 3%) 1px, transparent 1px);
    background-size: 54px 54px;
    mask-image: linear-gradient(90deg, transparent, #000 45%, #000);
    pointer-events: none;
}

.landing-warm-shell {
    border: 1px solid var(--landing-line);
    border-radius: 30px;
    background:
        radial-gradient(
            circle at 8% 0%,
            rgb(232 212 167 / 36%),
            transparent 28%
        ),
        linear-gradient(145deg, var(--landing-cream), #efe7da);
    box-shadow: 0 24px 70px rgb(76 64 48 / 9%);
}

.landing-service-card,
.landing-feature-card,
.landing-product-card,
.landing-article-card,
.landing-testimonial-card {
    border: 1px solid var(--landing-line);
    background: rgb(255 255 255 / 92%);
    box-shadow: 0 12px 36px rgb(41 38 31 / 6%);
    transition: 220ms ease;
}

.landing-article-card {
    border-color: #e5e7eb;
    border-radius: 24px;
    background: #ffffff;
    box-shadow: 0 1px 2px rgb(0 0 0 / 5%);
}

.landing-article-card:hover {
    transform: translateY(-4px);
    border-color: rgb(202 168 106 / 65%);
    box-shadow: 0 20px 46px rgb(41 38 31 / 10%);
}

.landing-service-card {
    border-radius: 22px;
    padding: 1.6rem;
}

.landing-service-card:hover,
.landing-feature-card:hover,
.landing-testimonial-card:hover {
    transform: translateY(-4px);
    border-color: rgb(202 168 106 / 70%);
    box-shadow: 0 20px 46px rgb(41 38 31 / 10%);
}

.landing-feature-card {
    border-radius: 16px;
    padding: 1.5rem;
}

.landing-testimonial-card {
    border-radius: 20px;
    padding: 1.5rem;
}

@keyframes landing-fade-in {
    from {
        opacity: 0;
        transform: translateY(12px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.landing-testimonial-enter {
    animation: landing-fade-in 700ms ease-out forwards;
}

@media (prefers-reduced-motion: reduce) {
    .landing-testimonial-enter {
        animation: none;
    }
}

.landing-product-card {
    overflow: hidden;
    border-radius: 20px;
}

.landing-product-card:hover {
    transform: translateY(-4px);
    border-color: rgb(202 168 106 / 65%);
    box-shadow: 0 20px 46px rgb(41 38 31 / 11%);
}

.landing-icon-well {
    display: flex;
    width: 52px;
    height: 52px;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    border: 1px solid rgb(202 168 106 / 34%);
    border-radius: 16px;
    background: linear-gradient(
        145deg,
        rgb(232 212 167 / 62%),
        rgb(247 243 235)
    );
    color: var(--landing-brown);
}

.landing-card-index {
    color: rgb(76 64 48 / 78%);
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.16em;
}

.landing-filter-pill {
    min-height: 42px;
    border: 1px solid var(--landing-line);
    border-radius: 999px;
    background: rgb(255 255 255 / 76%);
    padding: 0.6rem 1.1rem;
    color: var(--landing-brown);
    font-size: 0.82rem;
    font-weight: 650;
    transition: 160ms ease;
}

.landing-filter-pill:hover {
    border-color: var(--landing-gold);
    background: #ffffff;
    color: var(--landing-ink);
}

.landing-filter-pill.is-active {
    border-color: transparent;
    background: linear-gradient(
        135deg,
        var(--landing-gold),
        var(--landing-gold-soft)
    );
    color: #2d2417;
}

.landing-empty-state {
    border: 1px dashed rgb(202 168 106 / 48%);
    border-radius: 22px;
    background: rgb(255 255 255 / 52%);
    padding: 3rem 1.5rem;
    text-align: center;
}

.landing-about-panel {
    display: grid;
    gap: 1.5rem;
    border: 1px solid var(--landing-line);
    border-left: 4px solid var(--landing-gold);
    border-radius: 24px;
    background: linear-gradient(135deg, var(--landing-cream), #efe5d5);
    padding: 1.7rem;
}

.landing-faq-item {
    overflow: hidden;
    border: 1px solid var(--landing-line);
    border-radius: 18px;
    background: #ffffff;
    box-shadow: 0 8px 24px rgb(41 38 31 / 4%);
    transition: 180ms ease;
}

.landing-faq-item.is-open {
    border-color: rgb(202 168 106 / 70%);
    background: var(--landing-cream);
}

.landing-faq-icon {
    display: flex;
    width: 36px;
    height: 36px;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    background: var(--landing-cream);
    color: var(--landing-brown);
    transition: 180ms ease;
}

.landing-faq-item.is-open .landing-faq-icon {
    background: var(--landing-gold);
    color: var(--landing-night);
}

.landing-map-shell {
    border: 1px solid var(--landing-line);
    border-radius: 16px;
    background: var(--landing-cream);
    box-shadow: 0 20px 60px rgb(41 38 31 / 10%);
}

.landing-footer {
    border-top: 1px solid rgb(232 212 167 / 14%);
    background:
        radial-gradient(
            circle at 90% 0%,
            rgb(202 168 106 / 12%),
            transparent 32%
        ),
        linear-gradient(145deg, #171921, var(--landing-night));
}

.landing-shell-light {
    border: 1px solid rgb(233 226 212 / 60%);
    border-radius: 24px;
    background: linear-gradient(135deg, #faf7f2 0%, #ffffff 50%, #f3efe7 100%);
    box-shadow: 0 0 25px rgb(0 0 0 / 6%);
}

.landing-shell-dark .landing-eyebrow {
    color: var(--landing-gold-soft);
}

.landing-shell-dark .landing-section-title {
    color: #ffffff;
}

.landing-shell-dark .landing-section-copy {
    color: rgb(255 255 255 / 72%);
}

.landing-shell-dark .landing-testimonial-card {
    border-color: rgb(255 255 255 / 20%);
    border-radius: 24px;
    background: rgb(255 255 255 / 10%);
    backdrop-filter: blur(16px);
    box-shadow: 0 22px 50px rgb(0 0 0 / 32%);
}

.landing-shell-dark .landing-testimonial-card blockquote,
.landing-shell-dark .landing-testimonial-card footer p {
    color: rgb(255 255 255 / 84%);
}

.landing-shell-dark .landing-testimonial-card footer {
    border-color: rgb(255 255 255 / 18%);
}

.landing-shell-faq .landing-eyebrow {
    color: var(--landing-gold-soft);
}

.landing-shell-faq .landing-section-title {
    color: #ffffff;
}

.landing-shell-faq .landing-section-copy {
    color: rgb(255 255 255 / 72%);
}

.landing-shell-faq .landing-faq-item {
    border-color: rgb(255 255 255 / 20%);
    background: rgb(255 255 255 / 10%);
    backdrop-filter: blur(16px);
    box-shadow: none;
}

.landing-shell-faq .landing-faq-item.is-open {
    border-color: rgb(255 255 255 / 34%);
    background: rgb(255 255 255 / 16%);
}

.landing-shell-faq .landing-faq-question {
    color: rgb(255 255 255 / 92%);
}

.landing-shell-faq .landing-faq-answer {
    color: rgb(255 255 255 / 74%);
}

.landing-shell-faq .landing-faq-icon {
    background: rgb(255 255 255 / 12%);
    color: var(--landing-gold-soft);
}

.landing-input-dark {
    width: 100%;
    min-height: 46px;
    border: 1px solid rgb(255 255 255 / 14%);
    border-radius: 14px;
    background: rgb(255 255 255 / 6%);
    padding: 0.75rem 1rem;
    color: #ffffff;
    transition: 160ms ease;
}

.landing-input-dark::placeholder {
    color: rgb(255 255 255 / 34%);
}

.landing-input-dark:focus {
    border-color: var(--landing-gold);
    background: rgb(255 255 255 / 9%);
    outline: none;
    box-shadow: 0 0 0 3px rgb(202 168 106 / 16%);
}

.landing-contact-row {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    border: 1px solid rgb(255 255 255 / 9%);
    border-radius: 16px;
    background: rgb(255 255 255 / 4%);
    padding: 1rem;
}

.landing-contact-icon {
    flex: 0 0 auto;
    color: var(--landing-gold);
}

.landing-contact-link {
    display: inline-block;
    margin-top: 0.2rem;
    color: #ffffff;
    font-weight: 600;
    transition: 160ms ease;
}

.landing-contact-link:hover {
    color: var(--landing-gold-soft);
}

.landing-social-link {
    display: inline-flex;
    min-height: 38px;
    align-items: center;
    border: 1px solid rgb(255 255 255 / 12%);
    border-radius: 999px;
    background: rgb(255 255 255 / 5%);
    padding: 0.5rem 0.9rem;
    color: rgb(255 255 255 / 78%);
    font-size: 0.8rem;
    font-weight: 600;
    transition: 160ms ease;
}

.landing-social-link:hover {
    border-color: var(--landing-gold);
    color: var(--landing-gold-soft);
}

.landing-lightbox {
    background: rgb(13 15 22 / 93%);
    backdrop-filter: blur(18px);
}

.landing-modal-backdrop {
    background: rgb(13 15 22 / 68%);
    backdrop-filter: blur(8px);
}

.landing-modal-panel {
    border: 1px solid rgb(232 225 213 / 92%);
    border-radius: 26px;
    background: linear-gradient(145deg, #ffffff, var(--landing-ivory));
    box-shadow: 0 32px 110px rgb(13 15 22 / 38%);
}

.landing-floating-cart {
    background: #2563eb;
    color: #ffffff;
}

.landing-floating-cart:hover {
    transform: translateY(-3px);
    background: #1d4ed8;
    box-shadow: 0 22px 55px rgb(13 15 22 / 38%);
}

.landing-cart-drawer {
    border-left: 1px solid var(--landing-line);
    background: var(--landing-ivory);
    box-shadow: -28px 0 80px rgb(13 15 22 / 25%);
    animation: cartDrawerIn 220ms ease-out;
}

.landing-input {
    width: 100%;
    min-height: 46px;
    border: 1px solid var(--landing-line);
    border-radius: 14px;
    background: #ffffff;
    padding: 0.72rem 0.9rem;
    color: var(--landing-ink);
    transition: 160ms ease;
}

.landing-input:focus {
    border-color: var(--landing-gold);
    outline: none;
    box-shadow: 0 0 0 3px rgb(202 168 106 / 16%);
}

.checkout-section {
    margin-bottom: 1.25rem;
    border-bottom: 1px solid var(--landing-line);
    padding-bottom: 1.25rem;
}

.checkout-section h3 {
    margin-bottom: 1rem;
    color: var(--landing-ink);
    font-size: 1.05rem;
    font-weight: 650;
}

.checkout-label {
    margin-bottom: 0.35rem;
    display: block;
    color: rgb(76 64 48 / 82%);
    font-size: 0.8rem;
    font-weight: 600;
}

.checkout-summary,
.checkout-payment {
    border: 1px solid var(--landing-line);
    border-radius: 18px;
    padding: 1rem;
}

.checkout-summary {
    background: var(--landing-cream);
}

.checkout-payment {
    border-color: rgb(202 168 106 / 40%);
    background: linear-gradient(
        135deg,
        rgb(232 212 167 / 32%),
        rgb(255 255 255 / 70%)
    );
}

.landing-slider-dot {
    position: relative;
    width: 24px;
    height: 24px;
    border-radius: 999px;
    background: transparent;
    transition: 160ms ease;
}

.landing-slider-dot::after {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 8px;
    height: 8px;
    border-radius: 999px;
    background: var(--landing-line);
    content: '';
    transform: translate(-50%, -50%);
    transition: 160ms ease;
}

.landing-slider-dot.is-active::after {
    width: 20px;
    background: var(--landing-ink);
}

.landing-hero .landing-slider-dot::after {
    background: rgb(255 255 255 / 38%);
}

.landing-hero .landing-slider-dot.is-active::after {
    background: var(--landing-gold-soft);
}

@keyframes cartDrawerIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}
</style>
