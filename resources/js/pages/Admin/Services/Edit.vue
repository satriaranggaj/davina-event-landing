<template>
    <div>
        <h2 class="mb-6 text-xl font-semibold text-gray-900">Edit Layanan</h2>
        <form
            class="max-w-3xl rounded-lg bg-white p-6 shadow"
            @submit.prevent="submitForm"
        >
            <fieldset
                :disabled="form.processing"
                class="space-y-5 disabled:opacity-60"
            >
                <div class="space-y-1">
                    <label for="service-title" class="block text-sm font-medium text-gray-800">
                        Nama layanan
                    </label>
                    <input
                        id="service-title"
                        v-model="form.title"
                        class="input"
                        required
                        maxlength="255"
                    />
                    <p v-if="form.errors.title" class="text-sm text-red-600">
                        {{ form.errors.title }}
                    </p>
                </div>

                <div class="space-y-1">
                    <label for="service-description" class="block text-sm font-medium text-gray-800">
                        Deskripsi
                    </label>
                    <textarea
                        id="service-description"
                        v-model="form.description"
                        class="input"
                        rows="5"
                        required
                    />
                    <p v-if="form.errors.description" class="text-sm text-red-600">
                        {{ form.errors.description }}
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-1">
                        <label for="service-icon" class="block text-sm font-medium text-gray-800">
                            Nama ikon (opsional)
                        </label>
                        <input
                            id="service-icon"
                            v-model="form.icon"
                            class="input"
                            maxlength="100"
                            placeholder="Contoh: Package"
                        />
                        <p v-if="form.errors.icon" class="text-sm text-red-600">
                            {{ form.errors.icon }}
                        </p>
                    </div>
                    <div class="space-y-1">
                        <label for="service-sort-order" class="block text-sm font-medium text-gray-800">
                            Urutan tampil
                        </label>
                        <input
                            id="service-sort-order"
                            v-model.number="form.sort_order"
                            class="input"
                            type="number"
                            required
                        />
                        <p v-if="form.errors.sort_order" class="text-sm text-red-600">
                            {{ form.errors.sort_order }}
                        </p>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="flex items-center gap-2 text-sm font-medium text-gray-800">
                        <input v-model="form.active" type="checkbox" />
                        Aktif dan tampilkan di website
                    </label>
                    <p v-if="form.errors.active" class="text-sm text-red-600">
                        {{ form.errors.active }}
                    </p>
                </div>

                <div class="flex gap-3">
                    <button
                        type="submit"
                        class="rounded-lg bg-black px-6 py-2 font-medium text-white hover:bg-gray-800"
                    >
                        Simpan perubahan
                    </button>
                    <Link
                        href="/admin/services"
                        class="rounded-lg bg-gray-200 px-6 py-2 font-medium text-gray-900 hover:bg-gray-300"
                    >
                        Batal
                    </Link>
                </div>
            </fieldset>
        </form>
    </div>
</template>

<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

interface Service {
    id: number;
    title: string;
    description: string;
    icon: string | null;
    sort_order: number;
    active: boolean;
}

const props = defineProps<{ service: Service }>();

const form = useForm({
    title: props.service.title,
    description: props.service.description,
    icon: props.service.icon ?? '',
    sort_order: props.service.sort_order,
    active: props.service.active,
});

function submitForm(): void {
    form.put(`/admin/services/${props.service.id}`, { preserveScroll: true });
}
</script>

<style scoped>
.input {
    width: 100%;
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
    padding: 0.5rem 0.75rem;
}
</style>
