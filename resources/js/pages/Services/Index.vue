<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';
import PublicSiteLayout from '@/components/PublicSiteLayout.vue';
import BlankLayout from '@/layouts/BlankLayout.vue';

defineOptions({ layout: BlankLayout });

interface Service {
    id: number;
    title: string;
    slug: string;
    description: string;
    region?: string | null;
}

defineProps<{
    businessName: string;
    businessService: string;
    whatsappNumber: string;
    services: Service[];
}>();
</script>

<template>
    <Head :title="`Layanan | ${businessName}`" />
    <PublicSiteLayout
        :business-name="businessName"
        :business-service="businessService"
        :whatsapp-number="whatsappNumber"
    >
        <main class="mx-auto max-w-[1380px] px-4 pt-28 pb-12 sm:px-8 lg:px-12">
            <nav
                aria-label="Breadcrumb"
                class="text-xs font-medium text-slate-500"
            >
                <Link href="/" class="hover:text-slate-900">Beranda</Link>
                <span aria-hidden="true" class="px-2">/</span>
                <span class="font-semibold text-slate-900">Layanan</span>
            </nav>

            <header class="mt-6 max-w-3xl border-b border-slate-200 pb-9">
                <p
                    class="text-xs font-semibold uppercase tracking-[0.2em] text-[#98794d]"
                >
                    Layanan
                </p>
                <h1
                    class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-5xl"
                >
                    Perlengkapan untuk setiap acara.
                </h1>
                <p class="mt-4 text-base leading-relaxed text-slate-600">
                    Pilih layanan yang sesuai dengan kebutuhan acara Anda.
                    Hubungi tim kami untuk konfirmasi unit, jadwal, dan
                    pengiriman.
                </p>
            </header>

            <section
                aria-label="Daftar layanan"
                class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3"
            >
                <article
                    v-for="(service, index) in services"
                    :key="service.id"
                    class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-slate-300 hover:shadow-md"
                >
                    <div>
                        <div
                            class="font-mono text-2xl font-bold text-[#98794d]"
                        >
                            {{ String(index + 1).padStart(2, '0') }}
                        </div>
                        <h2 class="mt-3 text-lg font-bold text-slate-900">
                            {{ service.title }}
                        </h2>
                        <p
                            v-if="service.region"
                            class="mt-1 text-xs text-slate-500"
                        >
                            {{ service.region }}
                        </p>
                        <p
                            class="mt-3 text-sm leading-relaxed text-slate-600"
                        >
                            {{ service.description }}
                        </p>
                    </div>
                    <Link
                        :href="`/layanan/${service.slug}`"
                        class="mt-6 inline-flex items-center gap-2 border-t border-slate-100 pt-4 text-sm font-semibold text-slate-900 hover:text-blue-700"
                    >
                        Detail layanan
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </article>

                <div
                    v-if="services.length === 0"
                    class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center md:col-span-2 lg:col-span-3"
                >
                    <p class="font-semibold text-slate-900">
                        Layanan belum tersedia
                    </p>
                    <p class="mt-2 text-sm text-slate-600">
                        Silakan kembali lagi nanti atau hubungi kami untuk
                        konsultasi.
                    </p>
                </div>
            </section>

            <p class="mt-10 border-t border-slate-200 pt-6 text-sm text-slate-600">
                Cari perlengkapan tertentu?
                <Link
                    href="/#catalog"
                    class="font-semibold text-slate-900 underline underline-offset-4 hover:text-blue-700"
                    >Lihat katalog</Link
                >.
            </p>
        </main>
    </PublicSiteLayout>
</template>
