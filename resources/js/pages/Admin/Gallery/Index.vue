<template>
    <section class="space-y-6">
        <header class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold tracking-[0.2em] text-[#98794d] uppercase">
                    Dokumentasi
                </p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Daftar Galeri
                </h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                    Kelola foto dokumentasi acara yang ditampilkan di website.
                </p>
            </div>
            <Link
                href="/admin/gallery/create"
                class="inline-flex min-h-11 items-center justify-center gap-2 self-start rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#98794d] sm:self-auto"
            >
                <Plus :size="18" aria-hidden="true" />
                Tambah Galeri
            </Link>
        </header>

        <section
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
            aria-labelledby="gallery-list-heading"
        >
            <div class="border-b border-slate-200 p-4 sm:p-5">
                <h3 id="gallery-list-heading" class="font-semibold text-slate-900">
                    Semua foto
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Menampilkan {{ galleries.length }} foto
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left">
                    <caption class="sr-only">
                        Daftar foto galeri, kategori, status, dan tindakan
                    </caption>
                    <thead class="bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                        <tr>
                            <th scope="col" class="px-5 py-3">Gambar</th>
                            <th scope="col" class="px-5 py-3">Judul</th>
                            <th scope="col" class="px-5 py-3">Kategori</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="sticky right-0 z-20 border-l border-slate-200 bg-slate-50 px-5 py-3 text-right">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr
                            v-for="gallery in galleries"
                            :key="gallery.id"
                            class="transition hover:bg-[#fcfaf5]"
                        >
                            <td class="px-5 py-4">
                                <div class="relative h-14 w-14 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                                    <span class="absolute inset-0 flex items-center justify-center text-slate-400" aria-hidden="true">
                                        <ImageIcon :size="20" />
                                    </span>
                                    <img
                                        :src="gallery.image || referenceGalleryImage(gallery.title, gallery.category || '')"
                                        :alt="gallery.title"
                                        loading="lazy"
                                        class="relative z-10 h-full w-full object-cover"
                                        @error="applyImageFallback($event, referenceGalleryImage(gallery.title, gallery.category || ''))"
                                    />
                                </div>
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-900">
                                {{ gallery.title }}
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">
                                {{ gallery.category || '—' }}
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        gallery.active
                                            ? 'bg-emerald-50 text-emerald-700'
                                            : 'bg-slate-100 text-slate-600'
                                    "
                                >
                                    {{ gallery.active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="sticky right-0 z-10 border-l border-slate-200 bg-white px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <Link
                                        :href="`/admin/gallery/${gallery.id}/edit`"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 text-sm font-medium text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#98794d]"
                                    >
                                        <Pencil :size="15" aria-hidden="true" />
                                        Edit
                                    </Link>
                                    <button
                                        type="button"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 text-sm font-medium text-red-700 transition hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                                        :aria-label="`Hapus ${gallery.title}`"
                                        @click="deleteGallery(gallery.id)"
                                    >
                                        <Trash2 :size="15" aria-hidden="true" />
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="galleries.length === 0">
                            <td colspan="5" class="px-5 py-14 text-center">
                                <p class="font-semibold text-slate-900">
                                    Belum ada foto galeri
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Tambahkan dokumentasi acara untuk ditampilkan di website.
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
import { Image as ImageIcon, Pencil, Plus, Trash2 } from 'lucide-vue-next';
import AdminLayout from '@/layouts/AdminLayout.vue';
import {
  applyImageFallback,
  referenceGalleryImage,
} from '@/lib/referenceImages';

defineOptions({
    layout: AdminLayout,
});

interface Gallery {
  id: number;
  title: string;
  image?: string;
  category?: string;
  active: boolean;
}

defineProps<{ galleries: Gallery[] }>();

const deleteGallery = (id: number) => {
  if (confirm('Apakah Anda yakin?')) {
    router.delete(`/admin/gallery/${id}`, { preserveScroll: true });
  }
};
</script>
