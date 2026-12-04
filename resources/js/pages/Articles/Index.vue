<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';
import PublicSiteLayout from '@/components/PublicSiteLayout.vue';
import BlankLayout from '@/layouts/BlankLayout.vue';
import {
    applyImageFallback,
    referenceGalleryImage,
} from '@/lib/referenceImages';

defineOptions({ layout: BlankLayout });

interface Article {
    id: number;
    title: string;
    slug: string;
    category?: string | null;
    excerpt?: string | null;
    image?: string | null;
    author?: string | null;
    published_at?: string | null;
}

defineProps<{
    businessName: string;
    businessService: string;
    whatsappNumber: string;
    articles: Article[];
}>();

function formatArticleDate(value?: string | null): string {
    if (!value) {
        return '';
    }

    const date = new Date(value);

    return Number.isNaN(date.getTime())
        ? ''
        : date.toLocaleDateString('id-ID', {
              day: 'numeric',
              month: 'long',
              year: 'numeric',
          });
}
</script>

<template>
    <Head :title="`Artikel | ${businessName}`" />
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
                <span class="font-semibold text-slate-900">Artikel</span>
            </nav>

            <header class="mt-6 max-w-3xl border-b border-slate-200 pb-8">
                <p
                    class="text-xs font-semibold uppercase tracking-[0.2em] text-[#98794d]"
                >
                    Artikel
                </p>
                <h1
                    class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-5xl"
                >
                    Panduan dan inspirasi acara
                </h1>
                <p class="mt-4 text-base leading-relaxed text-slate-600">
                    Informasi seputar perencanaan acara dan pemilihan
                    perlengkapan yang tepat.
                </p>
            </header>

            <section
                aria-label="Daftar artikel"
                class="mt-8 grid gap-6 md:grid-cols-2"
            >
                <article
                    v-for="article in articles"
                    :key="article.id"
                    class="overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:border-slate-300 hover:shadow-md"
                >
                    <Link
                        :href="`/artikel/${article.slug}`"
                        class="block aspect-[16/9] overflow-hidden bg-slate-100"
                    >
                        <img
                            :src="
                                article.image ||
                                referenceGalleryImage(
                                    article.title,
                                    article.category || '',
                                )
                            "
                            :alt="article.title"
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-300 hover:scale-105"
                            @error="
                                applyImageFallback(
                                    $event,
                                    referenceGalleryImage(
                                        article.title,
                                        article.category || '',
                                    ),
                                )
                            "
                        />
                    </Link>
                    <div class="p-6">
                        <p
                            class="text-xs font-semibold uppercase tracking-wider text-[#98794d]"
                        >
                            {{ article.category || 'Panduan' }}
                            <span v-if="article.published_at">
                                · {{ formatArticleDate(article.published_at) }}
                            </span>
                        </p>
                        <h2 class="mt-2 text-xl font-bold leading-snug">
                            <Link
                                :href="`/artikel/${article.slug}`"
                                class="hover:text-blue-700"
                            >
                                {{ article.title }}
                            </Link>
                        </h2>
                        <p
                            v-if="article.excerpt"
                            class="mt-3 text-sm leading-relaxed text-slate-600"
                        >
                            {{ article.excerpt }}
                        </p>
                        <Link
                            :href="`/artikel/${article.slug}`"
                            class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-slate-900 hover:text-blue-700"
                        >
                            Baca artikel
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                    </div>
                </article>

                <div
                    v-if="articles.length === 0"
                    class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center md:col-span-2"
                >
                    <p class="font-semibold text-slate-900">
                        Belum ada artikel
                    </p>
                    <p class="mt-2 text-sm text-slate-600">
                        Artikel akan muncul di halaman ini setelah diterbitkan.
                    </p>
                    <Link
                        href="/"
                        class="mt-4 inline-flex text-sm font-semibold underline underline-offset-4"
                    >
                        Kembali ke beranda
                    </Link>
                </div>
            </section>
        </main>
    </PublicSiteLayout>
</template>
