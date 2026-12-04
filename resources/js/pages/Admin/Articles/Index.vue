<template>
    <section class="space-y-6">
        <header class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold tracking-[0.2em] text-[#98794d] uppercase">
                    Konten Website
                </p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Daftar Artikel
                </h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                    Kelola artikel, jadwal publikasi, dan status tayang.
                </p>
            </div>
            <Link
                href="/admin/articles/create"
                class="inline-flex min-h-11 items-center justify-center gap-2 self-start rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#98794d] sm:self-auto"
            >
                <Plus :size="18" aria-hidden="true" />
                Tambah Artikel
            </Link>
        </header>

        <section
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
            aria-labelledby="article-list-heading"
        >
            <div class="border-b border-slate-200 p-4 sm:p-5">
                <h3 id="article-list-heading" class="font-semibold text-slate-900">
                    Semua artikel
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Menampilkan {{ articles.length }} artikel
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left">
                    <caption class="sr-only">
                        Daftar artikel, kategori, tanggal publikasi, status, dan tindakan
                    </caption>
                    <thead class="bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                        <tr>
                            <th scope="col" class="px-5 py-3">Artikel</th>
                            <th scope="col" class="px-5 py-3">Kategori</th>
                            <th scope="col" class="px-5 py-3">Diterbitkan</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="sticky right-0 z-20 border-l border-slate-200 bg-slate-50 px-5 py-3 text-right">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr
                            v-for="article in articles"
                            :key="article.id"
                            class="transition hover:bg-[#fcfaf5]"
                        >
                            <td class="px-5 py-4">
                                <div class="min-w-52">
                                    <p class="font-semibold text-slate-900">
                                        {{ article.title }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ article.slug }}
                                    </p>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">
                                {{ article.category || '—' }}
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">
                                {{ article.published_at || '—' }}
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        article.active
                                            ? 'bg-emerald-50 text-emerald-700'
                                            : 'bg-slate-100 text-slate-600'
                                    "
                                >
                                    {{ article.active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="sticky right-0 z-10 border-l border-slate-200 bg-white px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <Link
                                        :href="`/admin/articles/${article.id}/edit`"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 text-sm font-medium text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#98794d]"
                                    >
                                        <Pencil :size="15" aria-hidden="true" />
                                        Edit
                                    </Link>
                                    <button
                                        type="button"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 text-sm font-medium text-red-700 transition hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                                        :aria-label="`Hapus ${article.title}`"
                                        @click="deleteArticle(article.id)"
                                    >
                                        <Trash2 :size="15" aria-hidden="true" />
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="articles.length === 0">
                            <td colspan="5" class="px-5 py-14 text-center">
                                <p class="font-semibold text-slate-900">
                                    Belum ada artikel
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Tambahkan artikel untuk mulai mengelola konten website.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </section>
</template>

<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from 'lucide-vue-next';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

interface Article {
    id: number;
    title: string;
    slug: string;
    category: string | null;
    published_at: string | null;
    active: boolean;
}

defineProps<{ articles: Article[] }>();

const deleteArticle = (id: number) => {
    if (confirm('Hapus artikel ini?')) {
        router.delete(`/admin/articles/${id}`, { preserveScroll: true });
    }
};
</script>
