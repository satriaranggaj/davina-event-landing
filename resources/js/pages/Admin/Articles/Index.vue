<template>
    <div>
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900">Daftar Artikel</h2>
            <Link href="/admin/articles/create" class="rounded-lg bg-black px-4 py-2 font-medium text-white hover:bg-gray-800">
                + Tambah Artikel
            </Link>
        </div>

        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="w-full min-w-[700px]">
                <thead class="border-b bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Judul</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Kategori</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Diterbitkan</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="article in articles" :key="article.id" class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ article.title }}</div>
                            <div class="text-sm text-gray-500">{{ article.slug }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ article.category || '—' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ article.published_at || '—' }}</td>
                        <td class="px-6 py-4 text-sm">{{ article.active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="px-6 py-4 text-sm">
                            <Link :href="`/admin/articles/${article.id}/edit`" class="mr-4 font-medium hover:underline">Edit</Link>
                            <button class="font-medium text-red-600 hover:underline" @click="deleteArticle(article.id)">Hapus</button>
                        </td>
                    </tr>
                    <tr v-if="articles.length === 0">
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada artikel.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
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
        router.delete(`/admin/articles/${id}`);
    }
};
</script>
