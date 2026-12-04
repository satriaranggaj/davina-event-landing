<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronDown, Menu, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { buildWhatsappUrl } from '@/composables/useWhatsApp';

withDefaults(
    defineProps<{
        businessName: string;
        businessService?: string;
        whatsappNumber?: string;
    }>(),
    {
        businessService: 'Sewa Perlengkapan Event',
        whatsappNumber: '',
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
    { label: 'Galeri Instalasi', href: '/#gallery' },
    { label: 'Tentang Kami', href: '/#tentang-kami' },
    { label: 'Testimoni', href: '/#testimonial' },
    { label: 'FAQ', href: '/#faq' },
    { label: 'Lokasi Kami', href: '/#maps' },
];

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

const isMoreActive = computed(() =>
    moreLinks.some((item) => isCurrentPage(item.href)),
);
</script>

<template>
    <div class="min-h-screen bg-[#fcfaf5] text-slate-900">
        <header
            class="fixed inset-x-0 top-0 z-40 h-20 border-b border-slate-200/90 bg-white/90 shadow-sm backdrop-blur-xl"
        >
            <div
                class="mx-auto flex h-full max-w-[1440px] items-center justify-between gap-4 px-4 sm:px-8 lg:px-12"
            >
                <Link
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
                    <Link
                        href="/"
                        :aria-current="isCurrentPage('/') ? 'page' : undefined"
                        :class="
                            isCurrentPage('/')
                                ? 'text-blue-700 underline underline-offset-8'
                                : 'text-slate-700 hover:text-blue-700'
                        "
                        class="text-sm font-medium"
                        >Beranda</Link
                    >
                    <Link
                        href="/layanan"
                        :aria-current="
                            isCurrentPage('/layanan') ? 'page' : undefined
                        "
                        :class="
                            isCurrentPage('/layanan')
                                ? 'text-blue-700 underline underline-offset-8'
                                : 'text-slate-700 hover:text-blue-700'
                        "
                        class="text-sm font-medium"
                        >Layanan</Link
                    >
                    <Link
                        href="/#catalog"
                        :aria-current="
                            isCurrentPage('/#catalog') ? 'page' : undefined
                        "
                        :class="
                            isCurrentPage('/#catalog')
                                ? 'text-blue-700 underline underline-offset-8'
                                : 'text-slate-700 hover:text-blue-700'
                        "
                        class="text-sm font-medium"
                        >Katalog</Link
                    >
                    <Link
                        href="/proyek"
                        :aria-current="
                            isCurrentPage('/proyek') ? 'page' : undefined
                        "
                        :class="
                            isCurrentPage('/proyek')
                                ? 'text-blue-700 underline underline-offset-8'
                                : 'text-slate-700 hover:text-blue-700'
                        "
                        class="text-sm font-medium"
                        >Proyek</Link
                    >
                    <Link
                        href="/artikel"
                        :aria-current="
                            isCurrentPage('/artikel') ? 'page' : undefined
                        "
                        :class="
                            isCurrentPage('/artikel')
                                ? 'text-blue-700 underline underline-offset-8'
                                : 'text-slate-700 hover:text-blue-700'
                        "
                        class="text-sm font-medium"
                        >Artikel</Link
                    >
                    <div class="relative">
                        <button
                            type="button"
                            :aria-expanded="moreMenuOpen"
                            :aria-current="
                                isMoreActive ? 'page' : undefined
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
                            <Link
                                v-for="item in moreLinks"
                                :key="item.href"
                                :href="item.href"
                                role="menuitem"
                                :aria-current="
                                    isCurrentPage(item.href)
                                        ? 'page'
                                        : undefined
                                "
                                :class="
                                    isCurrentPage(item.href)
                                        ? 'bg-blue-50 text-blue-700'
                                        : 'text-slate-700 hover:bg-slate-50 hover:text-blue-700'
                                "
                                class="block rounded-lg px-3 py-2 text-sm font-medium"
                                @click="moreMenuOpen = false"
                            >
                                {{ item.label }}
                            </Link>
                        </div>
                    </div>
                    <Link
                        href="/#contact"
                        :aria-current="
                            isCurrentPage('/#contact') ? 'page' : undefined
                        "
                        :class="
                            isCurrentPage('/#contact')
                                ? 'text-blue-700 underline underline-offset-8'
                                : 'text-slate-700 hover:text-blue-700'
                        "
                        class="text-sm font-medium"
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
                class="absolute inset-x-0 top-full flex flex-col gap-1 border-b border-slate-200 bg-white px-4 py-4 shadow-lg lg:hidden"
            >
                <Link
                    href="/"
                    :aria-current="isCurrentPage('/') ? 'page' : undefined"
                    :class="
                        isCurrentPage('/')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-slate-700 hover:bg-slate-50'
                    "
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    @click="menuOpen = false"
                >
                    Beranda
                </Link>
                <Link
                    href="/layanan"
                    :aria-current="
                        isCurrentPage('/layanan') ? 'page' : undefined
                    "
                    :class="
                        isCurrentPage('/layanan')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-slate-700 hover:bg-slate-50'
                    "
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    @click="menuOpen = false"
                >
                    Layanan
                </Link>
                <Link
                    href="/#catalog"
                    :aria-current="
                        isCurrentPage('/#catalog') ? 'page' : undefined
                    "
                    :class="
                        isCurrentPage('/#catalog')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-slate-700 hover:bg-slate-50'
                    "
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    @click="menuOpen = false"
                >
                    Katalog
                </Link>
                <Link
                    href="/proyek"
                    :aria-current="
                        isCurrentPage('/proyek') ? 'page' : undefined
                    "
                    :class="
                        isCurrentPage('/proyek')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-slate-700 hover:bg-slate-50'
                    "
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    @click="menuOpen = false"
                >
                    Proyek
                </Link>
                <Link
                    href="/artikel"
                    :aria-current="
                        isCurrentPage('/artikel') ? 'page' : undefined
                    "
                    :class="
                        isCurrentPage('/artikel')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-slate-700 hover:bg-slate-50'
                    "
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    @click="menuOpen = false"
                >
                    Artikel
                </Link>
                <button
                    type="button"
                    :aria-expanded="mobileMoreOpen"
                    :aria-current="isMoreActive ? 'page' : undefined"
                    aria-haspopup="menu"
                    :class="
                        isMoreActive
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-slate-700 hover:bg-slate-50'
                    "
                    class="flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-left text-sm font-semibold"
                    @click="mobileMoreOpen = !mobileMoreOpen"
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
                    <Link
                        v-for="item in moreLinks"
                        :key="item.href"
                        :href="item.href"
                        role="menuitem"
                        :aria-current="
                            isCurrentPage(item.href) ? 'page' : undefined
                        "
                        :class="
                            isCurrentPage(item.href)
                                ? 'bg-blue-50 text-blue-700'
                                : 'text-slate-700 hover:bg-slate-50'
                        "
                        class="rounded-lg px-3 py-2 text-sm font-medium"
                        @click="
                            menuOpen = false;
                            mobileMoreOpen = false;
                        "
                    >
                        {{ item.label }}
                    </Link>
                </div>
                <Link
                    href="/#contact"
                    :aria-current="
                        isCurrentPage('/#contact') ? 'page' : undefined
                    "
                    :class="
                        isCurrentPage('/#contact')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-slate-700 hover:bg-slate-50'
                    "
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    @click="menuOpen = false"
                >
                    Kontak
                </Link>
            </nav>
        </header>

        <slot />

        <footer class="mt-16 border-t border-slate-200 bg-white">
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
