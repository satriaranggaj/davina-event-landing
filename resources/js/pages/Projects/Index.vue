<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { MapPin, ArrowRight } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import PublicSiteLayout from '@/components/PublicSiteLayout.vue';
import BlankLayout from '@/layouts/BlankLayout.vue';
import {
    applyImageFallback,
    referenceGalleryImage,
} from '@/lib/referenceImages';

defineOptions({ layout: BlankLayout });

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
    image?: string | null;
}

const props = defineProps<{
    businessName: string;
    businessService: string;
    whatsappNumber: string;
    projects: Project[];
}>();

const selectedCity = ref('Semua');
const cities = computed(() => [
    'Semua',
    ...new Set(props.projects.map((project) => project.city).filter(Boolean)),
]);
const filteredProjects = computed(() =>
    selectedCity.value === 'Semua'
        ? props.projects
        : props.projects.filter(
              (project) => project.city === selectedCity.value,
          ),
);
</script>

<template>
    <Head :title="`Proyek | ${businessName}`" />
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
                <span class="font-semibold text-slate-900">Proyek</span>
            </nav>

            <header
                class="mt-6 flex flex-col gap-6 border-b border-slate-200 pb-8 lg:flex-row lg:items-end lg:justify-between"
            >
                <div class="max-w-3xl">
                    <p
                        class="text-xs font-semibold uppercase tracking-[0.2em] text-[#98794d]"
                    >
                        Portofolio
                    </p>
                    <h1
                        class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-5xl"
                    >
                        Proyek di balik setiap acara.
                    </h1>
                    <p class="mt-4 text-base leading-relaxed text-slate-600">
                        Dokumentasi pekerjaan dan perlengkapan yang digunakan
                        untuk berbagai kebutuhan acara.
                    </p>
                </div>
                <div
                    class="flex flex-wrap items-center gap-4"
                    role="group"
                    aria-label="Filter kota proyek"
                >
                    <span class="font-mono text-2xl font-bold tabular-nums">{{
                        filteredProjects.length
                    }}</span>
                    <button
                        v-for="city in cities"
                        :key="city"
                        type="button"
                        :aria-pressed="selectedCity === city"
                        class="rounded-lg px-3 py-2 text-xs font-semibold transition"
                        :class="
                            selectedCity === city
                                ? 'bg-slate-900 text-white'
                                : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'
                        "
                        @click="selectedCity = city"
                    >
                        {{ city }}
                    </button>
                </div>
            </header>

            <section
                aria-label="Daftar proyek"
                class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3"
            >
                <article
                    v-for="project in filteredProjects"
                    :key="project.id"
                    class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:border-slate-300 hover:shadow-md"
                >
                    <Link
                        :href="`/proyek/${project.slug}`"
                        class="block aspect-[16/10] overflow-hidden bg-slate-100"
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
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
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
                    </Link>
                    <div class="p-5">
                        <p class="text-xs font-medium text-[#98794d]">
                            {{ project.date_label || project.event_date }}
                            <span v-if="project.event_category">
                                · {{ project.event_category }}</span
                            >
                        </p>
                        <h2 class="mt-2 text-lg font-bold text-slate-900">
                            <Link
                                :href="`/proyek/${project.slug}`"
                                class="hover:text-blue-700"
                            >
                                {{ project.title }}
                            </Link>
                        </h2>
                        <p class="mt-2 flex items-center gap-1.5 text-xs text-slate-500">
                            <MapPin class="h-3.5 w-3.5" />
                            {{ project.area || project.sub_region }}
                        </p>
                        <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-slate-600">
                            {{ project.description }}
                        </p>
                        <Link
                            :href="`/proyek/${project.slug}`"
                            class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-slate-900 hover:text-blue-700"
                        >
                            Detail proyek
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                    </div>
                </article>

                <div
                    v-if="filteredProjects.length === 0"
                    class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center md:col-span-2 lg:col-span-3"
                >
                    <p class="font-semibold text-slate-900">
                        Belum ada proyek untuk ditampilkan
                    </p>
                    <p class="mt-2 text-sm text-slate-600">
                        {{ selectedCity === 'Semua' ? 'Dokumentasi proyek akan ditampilkan di sini.' : `Tidak ada proyek di ${selectedCity}.` }}
                    </p>
                    <button
                        v-if="selectedCity !== 'Semua'"
                        type="button"
                        class="mt-4 text-sm font-semibold underline underline-offset-4"
                        @click="selectedCity = 'Semua'"
                    >
                        Hapus filter
                    </button>
                </div>
            </section>
        </main>
    </PublicSiteLayout>
</template>
