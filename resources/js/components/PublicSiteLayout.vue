<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronDown, Menu, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { buildWhatsappUrl } from '@/composables/useWhatsApp';

const props = withDefaults(
    defineProps<{
        businessName: string;
        businessService?: string;
        whatsappNumber?: string;
        activeSection?: string;
        hideFooter?: boolean;
    }>(),
    {
        businessService: 'Sewa Perlengkapan Event',
        whatsappNumber: '',
        hideFooter: false,
    },
);

const menuOpen = ref(false);
const moreMenuOpen = ref(false);
const mobileMoreOpen = ref(false);
const page = usePage();
const currentPath = computed(
    () => page.url.split(/[?#]/)[0].replace(/\/+$/, '') || '/',
);
const currentHash = computed(() => page.url.split('#')[1]?.split('?')[0] ?? '');
const moreLinks = [
    { label: 'Galeri Instalasi', href: '/#gallery', section: 'gallery' },
    { label: 'Tentang Kami', href: '/#tentang-kami', section: 'tentang-kami' },
    { label: 'Testimoni', href: '/#testimonial', section: 'testimonial' },
    { label: 'FAQ', href: '/#faq', section: 'faq' },
    { label: 'Lokasi Kami', href: '/#maps', section: 'maps' },
];

const isLandingPage = computed(
    () => currentPath.value === '/' && props.activeSection !== undefined,
);

function isCurrentPage(href: string): boolean {
    const [hrefPath = '/', hrefHash] = href.split('#');
    const path = hrefPath.split('?')[0].replace(/\/+$/, '') || '/';

    if (hrefHash) {
        return currentPath.value === path && currentHash.value === hrefHash;
    }

    return path === '/'
        ? currentPath.value === '/'
        : currentPath.value === path || currentPath.value.startsWith(`${path}/`);
}

function isNavigationActive(section: string, href: string): boolean {
    return isLandingPage.value
        ? props.activeSection === section
        : isCurrentPage(href);
}

function desktopNavigationClass(section: string, href: string): string {
    return isNavigationActive(section, href)
        ? 'text-blue-700 underline underline-offset-8'
        : 'text-slate-700 hover:text-blue-700';
}

function mobileNavigationClass(section: string, href: string): string {
    return isNavigationActive(section, href)
        ? 'bg-blue-50 text-blue-700'
        : 'text-slate-700 hover:bg-slate-50';
}

function navigationCurrent(
    section: string,
    href: string,
): 'location' | 'page' | undefined {
    if (!isNavigationActive(section, href)) {
        return undefined;
    }

    return isLandingPage.value ? 'location' : 'page';
}

function isMoreLinkActive(item: (typeof moreLinks)[number]): boolean {
    return isLandingPage.value
        ? props.activeSection === item.section
        : isCurrentPage(item.href);
}

const isMoreActive = computed(() =>
    isLandingPage.value
        ? moreLinks.some((item) => props.activeSection === item.section)
        : moreLinks.some((item) => isCurrentPage(item.href)),
);

function closeMenus(): void {
    menuOpen.value = false;
    moreMenuOpen.value = false;
    mobileMoreOpen.value = false;
}

function navigateToHomeTop(): void {
    closeMenus();

    if (isLandingPage.value) {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function navigateToSection(section: string): void {
    closeMenus();

    if (isLandingPage.value) {
        document
            .getElementById(section)
            ?.scrollIntoView({ behavior: 'smooth' });
    }
}
</script>

<template>
    <div class="min-h-screen bg-[#fcfaf5] text-slate-900">
        <header
            class="fixed inset-x-0 top-0 z-40 h-20 border-b border-slate-200/90 bg-white/90 shadow-sm backdrop-blur-xl"
        >
            <div
                class="mx-auto flex h-full max-w-[1440px] items-center justify-between gap-4 px-4 sm:px-8 lg:px-12"
            >
                <button
                    v-if="isLandingPage"
                    type="button"
                    class="flex min-w-0 flex-1 items-center gap-2.5 text-left text-slate-900"
                    @click="navigateToHomeTop"
                >
                    <img
                        src="/favicon_io/apple-touch-icon.png"
                        alt=""
                        class="h-10 w-10 shrink-0 rounded-full object-cover"
                    />
                    <span class="flex min-w-0 flex-col">
                        <span
                            class="truncate text-sm font-bold tracking-tight sm:text-base"
                        >
                            {{ businessName }}
                        </span>
                        <span
                            class="max-w-[200px] break-words text-[10px] leading-tight text-slate-500 sm:max-w-[260px] sm:text-xs lg:max-w-[320px]"
                        >
                            {{ businessService || 'Sewa Perlengkapan Event' }}
                        </span>
                    </span>
                </button>
                <Link
                    v-else
                    href="/"
                    class="flex min-w-0 flex-1 items-center gap-2.5 text-slate-900"
                >
                    <img
                        src="/favicon_io/apple-touch-icon.png"
                        alt=""
                        class="h-10 w-10 shrink-0 rounded-full object-cover"
                    />
                    <span class="flex min-w-0 flex-col">
                        <span
                            class="truncate text-sm font-bold tracking-tight sm:text-base"
                        >
                            {{ businessName }}
                        </span>
                        <span
                            class="max-w-[200px] break-words text-[10px] leading-tight text-slate-500 sm:max-w-[260px] sm:text-xs lg:max-w-[320px]"
                        >
                            {{ businessService || 'Sewa Perlengkapan Event' }}
                        </span>
                    </span>
                </Link>

                <nav
                    aria-label="Menu utama"
                    class="hidden items-center gap-5 lg:flex"
                >
                    <button
                        v-if="isLandingPage"
                        type="button"
                        :aria-current="navigationCurrent('hero', '/')"
                        :class="desktopNavigationClass('hero', '/')"
                        class="text-sm font-medium"
                        @click="navigateToHomeTop"
                    >
                        Beranda
                    </button>
                    <Link
                        v-else
                        href="/"
                        :aria-current="navigationCurrent('hero', '/')"
                        :class="desktopNavigationClass('hero', '/')"
                        class="text-sm font-medium"
                        @click="closeMenus"
                    >
                        Beranda
                    </Link>
                    <Link
                        href="/layanan"
                        :aria-current="navigationCurrent('services', '/layanan')"
                        :class="desktopNavigationClass('services', '/layanan')"
                        class="text-sm font-medium"
                        @click="closeMenus"
                        >Layanan</Link
                    >
                    <button
                        v-if="isLandingPage"
                        type="button"
                        :aria-current="
                            navigationCurrent('catalog', '/#catalog')
                        "
                        :class="
                            desktopNavigationClass('catalog', '/#catalog')
                        "
                        class="text-sm font-medium"
                        @click="navigateToSection('catalog')"
                    >
                        Katalog
                    </button>
                    <Link
                        v-else
                        href="/#catalog"
                        :aria-current="navigationCurrent('catalog', '/#catalog')"
                        :class="desktopNavigationClass('catalog', '/#catalog')"
                        class="text-sm font-medium"
                        @click="closeMenus"
                        >Katalog</Link
                    >
                    <Link
                        href="/proyek"
                        :aria-current="navigationCurrent('projects', '/proyek')"
                        :class="desktopNavigationClass('projects', '/proyek')"
                        class="text-sm font-medium"
                        @click="closeMenus"
                        >Proyek</Link
                    >
                    <button
                        v-if="isLandingPage"
                        type="button"
                        :aria-current="navigationCurrent('artikel', '/artikel')"
                        :class="desktopNavigationClass('artikel', '/artikel')"
                        class="text-sm font-medium"
                        @click="navigateToSection('artikel')"
                    >
                        Artikel
                    </button>
                    <Link
                        v-else
                        href="/artikel"
                        :aria-current="navigationCurrent('artikel', '/artikel')"
                        :class="desktopNavigationClass('artikel', '/artikel')"
                        class="text-sm font-medium"
                        @click="closeMenus"
                        >Artikel</Link
                    >
                    <div class="relative">
                        <button
                            type="button"
                            :aria-expanded="moreMenuOpen"
                            :aria-current="
                                isMoreActive
                                    ? isLandingPage
                                        ? 'location'
                                        : 'page'
                                    : undefined
                            "
                            aria-haspopup="menu"
                            :class="
                                isMoreActive
                                    ? 'text-blue-700 underline underline-offset-8'
                                    : 'text-slate-700 hover:text-blue-700'
                            "
                            class="inline-flex items-center gap-1 text-sm font-medium"
                            @click="moreMenuOpen = !moreMenuOpen"
                        >
                            Lainnya
                            <ChevronDown
                                class="h-4 w-4 transition-transform"
                                :class="moreMenuOpen ? 'rotate-180' : ''"
                                aria-hidden="true"
                            />
                        </button>
                        <div
                            v-if="moreMenuOpen"
                            role="menu"
                            class="absolute top-10 right-0 z-50 w-52 rounded-xl border border-slate-200 bg-white p-1.5 shadow-xl"
                        >
                            <template
                                v-for="item in moreLinks"
                                :key="item.href"
                            >
                                <button
                                    v-if="isLandingPage"
                                    type="button"
                                    role="menuitem"
                                    :aria-current="
                                        isMoreLinkActive(item)
                                            ? 'location'
                                            : undefined
                                    "
                                    :class="
                                        isMoreLinkActive(item)
                                            ? 'bg-blue-50 text-blue-700'
                                            : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700'
                                    "
                                    class="block w-full rounded-lg px-3 py-2 text-left text-sm font-medium"
                                    @click="
                                        navigateToSection(item.section);
                                        moreMenuOpen = false;
                                    "
                                >
                                    {{ item.label }}
                                </button>
                                <Link
                                    v-else
                                    :href="item.href"
                                    role="menuitem"
                                    :aria-current="
                                        isMoreLinkActive(item)
                                            ? 'page'
                                            : undefined
                                    "
                                    :class="
                                        isMoreLinkActive(item)
                                            ? 'bg-blue-50 text-blue-700'
                                            : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700'
                                    "
                                    class="block rounded-lg px-3 py-2 text-sm font-medium"
                                    @click="closeMenus"
                                >
                                    {{ item.label }}
                                </Link>
                            </template>
                        </div>
                    </div>
                    <button
                        v-if="isLandingPage"
                        type="button"
                        :aria-current="navigationCurrent('contact', '/#contact')"
                        :class="desktopNavigationClass('contact', '/#contact')"
                        class="text-sm font-medium"
                        @click="navigateToSection('contact')"
                    >
                        Kontak
                    </button>
                    <Link
                        v-else
                        href="/#contact"
                        :aria-current="navigationCurrent('contact', '/#contact')"
                        :class="desktopNavigationClass('contact', '/#contact')"
                        class="text-sm font-medium"
                        @click="closeMenus"
                        >Kontak</Link
                    >
                </nav>

                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 lg:hidden"
                    :aria-label="menuOpen ? 'Tutup menu' : 'Buka menu'"
                    :aria-expanded="menuOpen"
                    @click="menuOpen = !menuOpen"
                >
                    <X v-if="menuOpen" class="h-5 w-5" />
                    <Menu v-else class="h-5 w-5" />
                </button>
            </div>

            <nav
                v-if="menuOpen"
                aria-label="Menu seluler"
                class="absolute inset-x-0 top-full flex max-h-[calc(100vh-5rem)] flex-col gap-1 overflow-y-auto overscroll-contain border-b border-slate-200 bg-white px-4 py-4 shadow-lg lg:hidden"
            >
                <button
                    v-if="isLandingPage"
                    type="button"
                    :aria-current="navigationCurrent('hero', '/')"
                    :class="mobileNavigationClass('hero', '/')"
                    class="rounded-lg px-3 py-2.5 text-left text-sm font-semibold"
                    @click="navigateToHomeTop"
                >
                    Beranda
                </button>
                <Link
                    v-else
                    href="/"
                    :aria-current="navigationCurrent('hero', '/')"
                    :class="mobileNavigationClass('hero', '/')"
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    @click="closeMenus"
                >
                    Beranda
                </Link>
                <Link
                    href="/layanan"
                    :aria-current="navigationCurrent('services', '/layanan')"
                    :class="mobileNavigationClass('services', '/layanan')"
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    @click="closeMenus"
                >
                    Layanan
                </Link>
                <button
                    v-if="isLandingPage"
                    type="button"
                    :aria-current="navigationCurrent('catalog', '/#catalog')"
                    :class="mobileNavigationClass('catalog', '/#catalog')"
                    class="rounded-lg px-3 py-2.5 text-left text-sm font-semibold"
                    @click="navigateToSection('catalog')"
                >
                    Katalog
                </button>
                <Link
                    v-else
                    href="/#catalog"
                    :aria-current="navigationCurrent('catalog', '/#catalog')"
                    :class="mobileNavigationClass('catalog', '/#catalog')"
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    @click="closeMenus"
                >
                    Katalog
                </Link>
                <Link
                    href="/proyek"
                    :aria-current="navigationCurrent('projects', '/proyek')"
                    :class="mobileNavigationClass('projects', '/proyek')"
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    @click="closeMenus"
                >
                    Proyek
                </Link>
                <button
                    v-if="isLandingPage"
                    type="button"
                    :aria-current="navigationCurrent('artikel', '/artikel')"
                    :class="mobileNavigationClass('artikel', '/artikel')"
                    class="rounded-lg px-3 py-2.5 text-left text-sm font-semibold"
                    @click="navigateToSection('artikel')"
                >
                    Artikel
                </button>
                <Link
                    v-else
                    href="/artikel"
                    :aria-current="navigationCurrent('artikel', '/artikel')"
                    :class="mobileNavigationClass('artikel', '/artikel')"
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    @click="closeMenus"
                >
                    Artikel
                </Link>
                <button
                    type="button"
                    :aria-expanded="mobileMoreOpen"
                    :aria-current="
                        isMoreActive
                            ? isLandingPage
                                ? 'location'
                                : 'page'
                            : undefined
                    "
                    aria-haspopup="menu"
                    :class="
                        isMoreActive
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-slate-700 hover:bg-slate-50'
                    "
                    class="flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-left text-sm font-semibold"
                    @click="
                        mobileMoreOpen = !mobileMoreOpen;
                        moreMenuOpen = false;
                    "
                >
                    Lainnya
                    <ChevronDown
                        class="h-4 w-4 transition-transform"
                        :class="mobileMoreOpen ? 'rotate-180' : ''"
                        aria-hidden="true"
                    />
                </button>
                <div
                    v-if="mobileMoreOpen"
                    role="menu"
                    class="ml-3 flex flex-col border-l border-slate-200 pl-2"
                >
                    <template
                        v-for="item in moreLinks"
                        :key="item.href"
                    >
                        <button
                            v-if="isLandingPage"
                            type="button"
                            role="menuitem"
                            :aria-current="
                                isMoreLinkActive(item) ? 'location' : undefined
                            "
                            :class="
                                isMoreLinkActive(item)
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'text-slate-700 hover:bg-slate-50'
                            "
                            class="rounded-lg px-3 py-2 text-left text-sm font-medium"
                            @click="navigateToSection(item.section)"
                        >
                            {{ item.label }}
                        </button>
                        <Link
                            v-else
                            :href="item.href"
                            role="menuitem"
                            :aria-current="
                                isMoreLinkActive(item) ? 'page' : undefined
                            "
                            :class="
                                isMoreLinkActive(item)
                                    ? 'bg-blue-50 text-blue-700'
                                    : 'text-slate-700 hover:bg-slate-50'
                            "
                            class="rounded-lg px-3 py-2 text-sm font-medium"
                            @click="closeMenus"
                        >
                            {{ item.label }}
                        </Link>
                    </template>
                </div>
                <button
                    v-if="isLandingPage"
                    type="button"
                    :aria-current="navigationCurrent('contact', '/#contact')"
                    :class="mobileNavigationClass('contact', '/#contact')"
                    class="rounded-lg px-3 py-2.5 text-left text-sm font-semibold"
                    @click="navigateToSection('contact')"
                >
                    Kontak
                </button>
                <Link
                    v-else
                    href="/#contact"
                    :aria-current="navigationCurrent('contact', '/#contact')"
                    :class="mobileNavigationClass('contact', '/#contact')"
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    @click="closeMenus"
                >
                    Kontak
                </Link>
            </nav>
        </header>

        <slot />

        <footer v-if="!hideFooter" class="mt-16 border-t border-slate-200 bg-white">
            <div
                class="mx-auto flex max-w-[1380px] flex-col gap-4 px-4 py-8 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-12"
            >
                <p>&copy; {{ new Date().getFullYear() }} {{ businessName }}</p>
                <div class="flex flex-wrap gap-4">
                    <Link href="/" class="hover:text-slate-950">Beranda</Link>
                    <Link href="/layanan" class="hover:text-slate-950"
                        >Layanan</Link
                    >
                    <a
                        v-if="whatsappNumber"
                        :href="buildWhatsappUrl(whatsappNumber)"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="font-semibold text-emerald-700 hover:text-emerald-800"
                    >
                        Hubungi via WhatsApp
                    </a>
                </div>
            </div>
        </footer>
    </div>
</template>
