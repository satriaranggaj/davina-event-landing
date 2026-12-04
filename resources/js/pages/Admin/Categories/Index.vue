<template>
    <section class="space-y-6">
        <header class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold tracking-[0.2em] text-[#98794d] uppercase">
                    Katalog
                </p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Daftar Kategori
                </h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                    Atur kategori untuk mengelompokkan produk yang tersedia.
                </p>
            </div>
            <Link
                href="/admin/categories/create"
                class="inline-flex min-h-11 items-center justify-center gap-2 self-start rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#98794d] sm:self-auto"
            >
                <Plus :size="18" aria-hidden="true" />
                Tambah Kategori
            </Link>
        </header>

        <section
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
            aria-labelledby="category-list-heading"
        >
            <div class="border-b border-slate-200 p-4 sm:p-5">
                <h3 id="category-list-heading" class="font-semibold text-slate-900">
                    Semua kategori
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Menampilkan {{ categories.length }} kategori
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left">
                    <caption class="sr-only">
                        Daftar kategori, urutan tampil, dan tindakan
                    </caption>
                    <thead class="bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                        <tr>
                            <th scope="col" class="px-5 py-3">Nama kategori</th>
                            <th scope="col" class="px-5 py-3">Urutan tampil</th>
                            <th scope="col" class="sticky right-0 z-20 border-l border-slate-200 bg-slate-50 px-5 py-3 text-right">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr
                            v-for="category in categories"
                            :key="category.id"
                            class="transition hover:bg-[#fcfaf5]"
                        >
                            <td class="px-5 py-4 font-semibold text-slate-900">
                                {{ category.name }}
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600 tabular-nums">
                                {{ category.sort_order }}
                            </td>
                            <td class="sticky right-0 z-10 border-l border-slate-200 bg-white px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <Link
                                        :href="`/admin/categories/${category.id}/edit`"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 text-sm font-medium text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#98794d]"
                                    >
                                        <Pencil :size="15" aria-hidden="true" />
                                        Edit
                                    </Link>
                                    <button
                                        type="button"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 text-sm font-medium text-red-700 transition hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                                        :aria-label="`Hapus ${category.name}`"
                                        @click="deleteCategory(category.id)"
                                    >
                                        <Trash2 :size="15" aria-hidden="true" />
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="categories.length === 0">
                            <td colspan="3" class="px-5 py-14 text-center">
                                <p class="font-semibold text-slate-900">
                                    Belum ada kategori
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Tambahkan kategori untuk mulai mengelompokkan produk.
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

defineOptions({
    layout: AdminLayout,
});

interface Category {
  id: number;
  name: string;
  sort_order: number;
}

interface Props {
  categories: Category[];
}

defineProps<Props>();

const deleteCategory = (id: number) => {
  if (confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
    router.delete(`/admin/categories/${id}`, { preserveScroll: true });
  }
};
</script>
