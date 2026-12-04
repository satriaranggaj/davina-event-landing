<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, MapPin } from 'lucide-vue-next';
import PublicSiteLayout from '@/components/PublicSiteLayout.vue';
import { buildWhatsappUrl } from '@/composables/useWhatsApp';
import BlankLayout from '@/layouts/BlankLayout.vue';
import {
    applyImageFallback,
    referenceGalleryImage,
} from '@/lib/referenceImages';

defineOptions({ layout: BlankLayout });

interface EquipmentItem {
    name: string;
    quantity: string;
}

interface Project {
    id: number;
    title: string;
    slug: string;
    city: string;
    sub_region: string;
    event_category: string;
    area: string;
    date_label?: string | null;
    event_date?: string | null;
    equipment: string;
    description: string;
    overview_paragraphs?: string[] | null;
    equipment_breakdown?: EquipmentItem[] | null;
    service_area_districts?: string | null;
    image?: string | null;
}

defineProps<{
    businessName: string;
    businessService: string;
    whatsappNumber: string;
    project: Project;
    relatedProjects: Project[];
}>();
</script>

<template>
    <Head :title="`${project.title} | ${businessName}`" />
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
                    <Link href="/proyek" class="hover:text-slate-900"
                        >Proyek</Link
                    >
                    <span aria-hidden="true" class="px-2">/</span>
                    <span class="font-semibold text-slate-900">{{
                        project.sub_region
                    }}</span>
                </nav>
                <Link
                    href="/proyek"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-slate-950"
                >
                    <ArrowLeft class="h-4 w-4" />
                    Semua proyek
                </Link>
            </div>

            <header class="mt-6 border-b border-slate-200 pb-8">
                <p
                    class="text-xs font-semibold uppercase tracking-[0.2em] text-[#98794d]"
                >
                    Dokumentasi Proyek
                </p>
                <h1
                    class="mt-3 max-w-4xl text-3xl font-bold leading-tight tracking-tight text-slate-900 sm:text-5xl"
                >
                    {{ project.title }}
                </h1>
                <div
                    class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-slate-600"
                >
                    <span class="inline-flex items-center gap-1.5">
                        <MapPin class="h-4 w-4 text-[#98794d]" />
                        {{ project.area || project.sub_region }}
                    </span>
                    <span>{{ project.date_label || project.event_date }}</span>
                    <span>{{ project.event_category }}</span>
                </div>
            </header>

            <section
                class="mt-8 overflow-hidden rounded-3xl border border-slate-200 bg-white p-2.5 shadow-sm"
            >
                <img
                    :src="
                        project.image ||
                        referenceGalleryImage(
                            project.title,
                            project.event_category || '',
                        )
                    "
                    :alt="project.title"
                    class="max-h-[520px] w-full rounded-2xl bg-slate-100 object-cover"
                    @error="
                        applyImageFallback(
                            $event,
                            referenceGalleryImage(
                                project.title,
                                project.event_category || '',
                            ),
                        )
                    "
                />
            </section>

            <div class="mt-10 grid gap-10 lg:grid-cols-[1.4fr_0.8fr]">
                <section>
                    <p
                        class="text-xs font-semibold uppercase tracking-[0.2em] text-[#98794d]"
                    >
                        Ringkasan
                    </p>
                    <h2 class="mt-2 text-2xl font-bold text-slate-900">
                        Detail di balik acara
                    </h2>
                    <div class="mt-4 space-y-4">
                        <p
                            v-for="paragraph in project.overview_paragraphs?.length
                                ? project.overview_paragraphs
                                : [project.description]"
                            :key="paragraph"
                            class="text-base leading-relaxed text-slate-600"
                        >
                            {{ paragraph }}
                        </p>
                    </div>
                </section>

                <aside
                    class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8"
                >
                    <p
                        class="text-xs font-semibold uppercase tracking-[0.2em] text-[#98794d]"
                    >
                        Data Proyek
                    </p>
                    <dl class="mt-4 divide-y divide-slate-100">
                        <div class="py-3">
                            <dt class="text-xs text-slate-500">Jenis acara</dt>
                            <dd class="mt-1 text-sm font-semibold">
                                {{ project.event_category }}
                            </dd>
                        </div>
                        <div class="py-3">
                            <dt class="text-xs text-slate-500">Wilayah</dt>
                            <dd class="mt-1 text-sm font-semibold">
                                {{ project.sub_region }}
                            </dd>
                        </div>
                        <div class="py-3">
                            <dt class="text-xs text-slate-500">Perlengkapan</dt>
                            <dd class="mt-1 text-sm font-semibold">
                                {{ project.equipment }}
                            </dd>
                        </div>
                    </dl>
                </aside>
            </div>

            <section
                v-if="project.equipment_breakdown?.length"
                class="mt-10 rounded-3xl border border-slate-200 bg-white p-6 sm:p-8"
            >
                <p
                    class="text-xs font-semibold uppercase tracking-[0.2em] text-[#98794d]"
                >
                    Rincian Perlengkapan
                </p>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead>
                            <tr
                                class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500"
                            >
                                <th class="py-3 pr-4">Perlengkapan</th>
                                <th class="py-3 text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr
                                v-for="item in project.equipment_breakdown"
                                :key="item.name"
                            >
                                <td class="py-3.5 pr-4 font-medium">
                                    {{ item.name }}
                                </td>
                                <td class="py-3.5 text-right font-mono">
                                    {{ item.quantity }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p
                    v-if="project.service_area_districts"
                    class="mt-5 border-t border-slate-100 pt-4 text-sm leading-relaxed text-slate-600"
                >
                    Area layanan: {{ project.service_area_districts }}
                </p>
            </section>

            <section
                class="mt-12 flex flex-col gap-5 rounded-3xl bg-slate-950 px-6 py-9 text-white sm:flex-row sm:items-center sm:justify-between sm:px-10"
            >
                <div>
                    <h2 class="text-2xl font-bold">
                        Ada acara yang sedang direncanakan?
                    </h2>
                    <p class="mt-2 max-w-xl text-sm text-slate-300">
                        Konsultasikan tanggal, lokasi, dan perlengkapan yang
                        dibutuhkan.
                    </p>
                </div>
                <a
                    :href="
                        buildWhatsappUrl(
                            whatsappNumber,
                            `Halo, saya ingin konsultasi perlengkapan untuk acara seperti ${project.title}.\\n\\nTanggal acara:\\nLokasi acara:\\nKebutuhan:`,
                        )
                    "
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#e9d8b4] px-5 py-3 text-sm font-bold text-slate-950 hover:bg-[#f2e5c9]"
                >
                    Konsultasi via WhatsApp
                    <ArrowRight class="h-4 w-4" />
                </a>
            </section>

            <section v-if="relatedProjects.length" class="mt-12">
                <h2 class="text-2xl font-bold text-slate-900">
                    Proyek lainnya
                </h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <Link
                        v-for="related in relatedProjects"
                        :key="related.id"
                        :href="`/proyek/${related.slug}`"
                        class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-slate-300 hover:shadow-sm"
                    >
                        <p
                            class="text-xs font-semibold uppercase tracking-wider text-[#98794d]"
                        >
                            {{ related.sub_region }}
                        </p>
                        <h3 class="mt-2 font-bold text-slate-900">
                            {{ related.title }}
                        </h3>
                        <p class="mt-2 text-sm text-slate-600">
                            {{ related.area }}
                        </p>
                    </Link>
                </div>
            </section>
        </main>
    </PublicSiteLayout>
</template>
