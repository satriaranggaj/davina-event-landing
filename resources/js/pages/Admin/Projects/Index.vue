<template>
    <div>
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900">Daftar Proyek</h2>
            <Link href="/admin/projects/create" class="rounded-lg bg-black px-4 py-2 font-medium text-white hover:bg-gray-800">
                + Tambah Proyek
            </Link>
        </div>

        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="w-full min-w-[700px]">
                <thead class="border-b bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Judul</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Lokasi</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Layanan</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="project in projects" :key="project.id" class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ project.title }}</div>
                            <div class="text-sm text-gray-500">{{ project.slug }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ [project.city, project.sub_region].filter(Boolean).join(', ') || '—' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ project.service?.title || '—' }}</td>
                        <td class="px-6 py-4 text-sm">{{ project.active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="px-6 py-4 text-sm">
                            <Link :href="`/admin/projects/${project.id}/edit`" class="mr-4 font-medium hover:underline">Edit</Link>
                            <button class="font-medium text-red-600 hover:underline" @click="deleteProject(project.id)">Hapus</button>
                        </td>
                    </tr>
                    <tr v-if="projects.length === 0">
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada proyek.</td>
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

interface Project {
    id: number;
    title: string;
    slug: string;
    city: string | null;
    sub_region: string | null;
    active: boolean;
    service: { title: string } | null;
}

defineProps<{ projects: Project[] }>();

const deleteProject = (id: number) => {
    if (confirm('Hapus proyek ini?')) {
        router.delete(`/admin/projects/${id}`);
    }
};
</script>
