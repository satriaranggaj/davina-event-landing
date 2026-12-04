<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight } from 'lucide-vue-next';
import PublicSiteLayout from '@/components/PublicSiteLayout.vue';
import { buildWhatsappUrl } from '@/composables/useWhatsApp';
import BlankLayout from '@/layouts/BlankLayout.vue';
import { productPriceLabel } from '@/lib/productPricing';
import { applyImageFallback, referenceProductImage } from '@/lib/referenceImages';

defineOptions({ layout: BlankLayout });

interface Product {
    id: number;
    name: string;
    description: string;
    image?: string | null;
    price_per_unit: number | string;
    price_unit: string;
    minimum_order: number;
    stock: number;
    category?: { name: string } | null;
}

interface Service {
    id: number;
    title: string;
    description: string;
}

defineProps<{
    businessName: string;
    businessService: string;
    whatsappNumber: string;
    service: Service;
    products: Product[];
}>();
</script>

<template>
    <Head :title="`${service.title} | ${businessName}`" />
    <PublicSiteLayout
        :business-name="businessName"
        :business-service="businessService"
        :whatsapp-number="whatsappNumber"
    >
        <main class="mx-auto max-w-[1380px] px-4 pt-28 pb-12 sm:px-8 lg:px-12">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <nav
                    aria-label="Breadcrumb"
                    class="text-xs font-medium text-slate-500"
                >
                    <Link href="/" class="hover:text-slate-900">Beranda</Link>
                    <span aria-hidden="true" class="px-2">/</span>
                    <Link href="/layanan" class="hover:text-slate-900"
                        >Layanan</Link
                    >
                    <span aria-hidden="true" class="px-2">/</span>
                    <span class="font-semibold text-slate-900">{{
                        service.title
                    }}</span>
                </nav>
                <Link
                    href="/layanan"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-slate-950"
                >
                    <ArrowLeft class="h-4 w-4" />
                    Semua layanan
                </Link>
            </div>

            <header class="mt-6 grid gap-8 border-b border-slate-200 pb-10 lg:grid-cols-[1fr_auto] lg:items-end">
                <div class="max-w-3xl">
                    <p
                        class="text-xs font-semibold uppercase tracking-[0.2em] text-[#98794d]"
                    >
                        Layanan {{ businessName }}
                    </p>
                    <h1
                        class="mt-3 text-3xl font-bold leading-tight tracking-tight text-slate-900 sm:text-5xl"
                    >
                        {{ service.title }}
                    </h1>
                    <p class="mt-4 text-base leading-relaxed text-slate-600">
                        {{ service.description }}
                    </p>
                </div>
                <a
                    :href="
                        buildWhatsappUrl(
                            whatsappNumber,
                            `Halo, saya ingin konsultasi tentang ${service.title}.\\n\\nTanggal acara:\\nLokasi acara:\\nKebutuhan:`,
                        )
                    "
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-bold text-white hover:bg-slate-800"
                >
                    Tanya ketersediaan
                    <ArrowRight class="h-4 w-4" />
                </a>
            </header>

            <section class="mt-10">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p
                            class="text-xs font-semibold uppercase tracking-[0.2em] text-[#98794d]"
                        >
                            Katalog
                        </p>
                        <h2 class="mt-1 text-2xl font-bold text-slate-900">
                            Produk yang tersedia
                        </h2>
                    </div>
                    <Link
                        href="/#catalog"
                        class="text-sm font-semibold text-slate-900 underline underline-offset-4 hover:text-blue-700"
                    >
                        Buka katalog lengkap
                    </Link>
                </div>

                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="product in products"
                        :key="product.id"
                        class="overflow-hidden rounded-2xl border border-slate-200 bg-white"
                    >
                        <img
                            :src="
                                product.image ||
                                referenceProductImage(product.name)
                            "
                            :alt="product.name"
                            loading="lazy"
                            class="aspect-[16/10] w-full bg-slate-100 object-cover"
                            @error="
                                applyImageFallback(
                                    $event,
                                    referenceProductImage(product.name),
                                )
                            "
                        />
                        <div class="p-5">
                            <p class="text-xs text-slate-500">
                                {{ product.category?.name || 'Perlengkapan' }}
                            </p>
                            <h3 class="mt-1 font-bold text-slate-900">
                                {{ product.name }}
                            </h3>
                            <p
                                class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600"
                            >
                                {{ product.description }}
                            </p>
                            <p class="mt-4 font-mono text-sm font-bold">
                                {{ productPriceLabel(product, true) }}
                                <span class="font-sans font-normal text-slate-500"
                                    >/ {{ product.price_unit }}</span
                                >
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Minimal {{ product.minimum_order }}
                                {{ product.price_unit }}
                            </p>
                        </div>
                    </article>

                    <div
                        v-if="products.length === 0"
                        class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center sm:col-span-2 lg:col-span-3"
                    >
                        <p class="font-semibold text-slate-900">
                            Produk belum tersedia
                        </p>
                        <p class="mt-2 text-sm text-slate-600">
                            Hubungi kami untuk menanyakan pilihan perlengkapan
                            lainnya.
                        </p>
                    </div>
                </div>
            </section>
        </main>
    </PublicSiteLayout>
</template>
