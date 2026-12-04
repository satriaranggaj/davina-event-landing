<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Check } from 'lucide-vue-next';
import ArticleCalculator from '@/components/ArticleCalculator.vue';
import PublicSiteLayout from '@/components/PublicSiteLayout.vue';
import { buildWhatsappUrl } from '@/composables/useWhatsApp';
import BlankLayout from '@/layouts/BlankLayout.vue';
import {
    applyImageFallback,
    referenceGalleryImage,
} from '@/lib/referenceImages';

defineOptions({ layout: BlankLayout });

interface ArticleFaq {
    question: string;
    answer: string;
}

interface Article {
    id: number;
    title: string;
    slug: string;
    category?: string | null;
    excerpt?: string | null;
    content?: string | null;
    image?: string | null;
    author?: string | null;
    published_at?: string | null;
    checklist_heading?: string | null;
    checklist_items?: string[] | null;
    faqs?: ArticleFaq[] | null;
    cta_heading?: string | null;
    cta_text?: string | null;
    cta_button?: string | null;
    whatsapp_message?: string | null;
    calculator_type?: 'ac-btu' | 'wedding-chairs' | null;
}

const props = defineProps<{
    businessName: string;
    businessService: string;
    whatsappNumber: string;
    article: Article;
    relatedArticles: Article[];
}>();

const paragraphs = (props.article.content || '')
    .split(/\r?\n\s*\r?\n/)
    .map((paragraph) => paragraph.trim())
    .filter(Boolean);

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
    <Head :title="`${article.title} | ${businessName}`" />
    <PublicSiteLayout
        :business-name="businessName"
        :business-service="businessService"
        :whatsapp-number="whatsappNumber"
    >
        <main class="mx-auto max-w-4xl px-4 pt-28 pb-12 sm:px-8">
            <Link
                href="/artikel"
                class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-slate-950"
            >
                <ArrowLeft class="h-4 w-4" />
                Semua artikel
            </Link>

            <header class="mt-6">
                <p
                    class="text-xs font-semibold uppercase tracking-[0.18em] text-[#98794d]"
                >
                    {{ article.category || 'Panduan' }}
                    <span v-if="article.published_at">
                        · {{ formatArticleDate(article.published_at) }}
                    </span>
                </p>
                <h1
                    class="mt-3 text-3xl font-bold leading-tight tracking-tight text-slate-900 sm:text-5xl"
                >
                    {{ article.title }}
                </h1>
                <p
                    v-if="article.excerpt"
                    class="mt-4 text-lg leading-relaxed text-slate-600"
                >
                    {{ article.excerpt }}
                </p>
                <p v-if="article.author" class="mt-4 text-sm text-slate-500">
                    Oleh {{ article.author }}
                </p>
            </header>

            <div
                class="mt-8 overflow-hidden rounded-3xl border border-slate-200 bg-white p-2.5 shadow-sm"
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
                    class="max-h-[440px] w-full rounded-2xl object-cover"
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
            </div>

            <div class="prose prose-slate mt-8 max-w-none">
                <p
                    v-for="(paragraph, index) in paragraphs"
                    :key="index"
                    class="text-base leading-8 text-slate-700"
                >
                    {{ paragraph }}
                </p>
            </div>

            <ArticleCalculator
                v-if="article.calculator_type"
                :type="article.calculator_type"
            />

            <section
                v-if="article.checklist_items?.length"
                class="mt-10"
            >
                <h2 class="text-2xl font-bold text-slate-900">
                    {{ article.checklist_heading || 'Hal yang perlu disiapkan' }}
                </h2>
                <ul class="mt-4 space-y-2.5">
                    <li
                        v-for="item in article.checklist_items"
                        :key="item"
                        class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 text-sm text-slate-700"
                    >
                        <Check
                            class="mt-0.5 h-4 w-4 shrink-0 text-emerald-700"
                        />
                        <span>{{ item }}</span>
                    </li>
                </ul>
            </section>

            <section
                v-if="article.cta_heading || article.cta_text"
                class="mt-12 rounded-3xl bg-slate-950 px-6 py-10 text-center text-white"
            >
                <h2 class="text-2xl font-bold">
                    {{ article.cta_heading || 'Butuh bantuan untuk acara Anda?' }}
                </h2>
                <p
                    v-if="article.cta_text"
                    class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-slate-300"
                >
                    {{ article.cta_text }}
                </p>
                <a
                    :href="
                        buildWhatsappUrl(
                            whatsappNumber,
                            article.whatsapp_message || `Halo, saya ingin bertanya tentang ${article.title}.`,
                        )
                    "
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-6 inline-flex rounded-xl bg-[#e9d8b4] px-6 py-3 text-sm font-bold text-slate-950 hover:bg-[#f2e5c9]"
                >
                    {{ article.cta_button || 'Konsultasi via WhatsApp' }}
                </a>
            </section>

            <section v-if="article.faqs?.length" class="mt-12">
                <h2 class="text-2xl font-bold text-slate-900">
                    Pertanyaan umum
                </h2>
                <div class="mt-4 space-y-3">
                    <article
                        v-for="faq in article.faqs"
                        :key="faq.question"
                        class="rounded-2xl border border-slate-200 bg-white p-5"
                    >
                        <h3 class="font-semibold text-slate-900">
                            {{ faq.question }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            {{ faq.answer }}
                        </p>
                    </article>
                </div>
            </section>

            <section
                v-if="relatedArticles.length"
                class="mt-12 border-t border-slate-200 pt-8"
            >
                <h2 class="text-xl font-bold text-slate-900">
                    Artikel lainnya
                </h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <Link
                        v-for="related in relatedArticles"
                        :key="related.id"
                        :href="`/artikel/${related.slug}`"
                        class="rounded-2xl border border-slate-200 bg-white p-5 hover:bg-slate-50"
                    >
                        <p class="text-xs text-[#98794d]">
                            {{ related.category || 'Panduan' }}
                        </p>
                        <h3 class="mt-1 font-bold text-slate-900">
                            {{ related.title }}
                        </h3>
                        <p
                            v-if="related.excerpt"
                            class="mt-2 line-clamp-2 text-sm text-slate-600"
                        >
                            {{ related.excerpt }}
                        </p>
                        <span
                            class="mt-3 inline-flex items-center gap-1 text-sm font-semibold"
                        >
                            Baca
                            <ArrowRight class="h-4 w-4" />
                        </span>
                    </Link>
                </div>
            </section>
        </main>
    </PublicSiteLayout>
</template>
