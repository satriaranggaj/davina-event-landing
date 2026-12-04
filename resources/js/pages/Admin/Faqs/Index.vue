<template>
    <section class="space-y-6">
        <header class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold tracking-[0.2em] text-[#98794d] uppercase">
                    Bantuan Pelanggan
                </p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Daftar FAQ
                </h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                    Kelola pertanyaan dan jawaban yang membantu pengunjung website.
                </p>
            </div>
            <Link
                href="/admin/faqs/create"
                class="inline-flex min-h-11 items-center justify-center gap-2 self-start rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#98794d] sm:self-auto"
            >
                <Plus :size="18" aria-hidden="true" />
                Tambah FAQ
            </Link>
        </header>

        <section
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
            aria-labelledby="faq-list-heading"
        >
            <div class="border-b border-slate-200 p-4 sm:p-5">
                <h3 id="faq-list-heading" class="font-semibold text-slate-900">
                    Semua pertanyaan
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Menampilkan {{ faqs.length }} pertanyaan
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left">
                    <caption class="sr-only">
                        Daftar pertanyaan, kategori, status, dan tindakan
                    </caption>
                    <thead class="bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase">
                        <tr>
                            <th scope="col" class="px-5 py-3">Pertanyaan</th>
                            <th scope="col" class="px-5 py-3">Kategori</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="sticky right-0 z-20 border-l border-slate-200 bg-slate-50 px-5 py-3 text-right">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr
                            v-for="faq in faqs"
                            :key="faq.id"
                            class="transition hover:bg-[#fcfaf5]"
                        >
                            <td class="max-w-[32rem] px-5 py-4 font-semibold text-slate-900">
                                {{ faq.question }}
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">
                                {{ faq.category || '—' }}
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="
                                        faq.active
                                            ? 'bg-emerald-50 text-emerald-700'
                                            : 'bg-slate-100 text-slate-600'
                                    "
                                >
                                    {{ faq.active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="sticky right-0 z-10 border-l border-slate-200 bg-white px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <Link
                                        :href="`/admin/faqs/${faq.id}/edit`"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 text-sm font-medium text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#98794d]"
                                    >
                                        <Pencil :size="15" aria-hidden="true" />
                                        Edit
                                    </Link>
                                    <button
                                        type="button"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 text-sm font-medium text-red-700 transition hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                                        :aria-label="`Hapus FAQ ${faq.question}`"
                                        @click="deleteFaq(faq.id)"
                                    >
                                        <Trash2 :size="15" aria-hidden="true" />
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="faqs.length === 0">
                            <td colspan="4" class="px-5 py-14 text-center">
                                <p class="font-semibold text-slate-900">
                                    Belum ada FAQ
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Tambahkan pertanyaan umum untuk membantu pelanggan.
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

interface Faq {
  id: number;
  question: string;
  category?: string;
  active: boolean;
}

defineProps<{ faqs: Faq[] }>();

const deleteFaq = (id: number) => {
  if (confirm('Apakah Anda yakin?')) {
    router.delete(`/admin/faqs/${id}`, { preserveScroll: true });
  }
};
</script>
