<template>
    <div>
        <h2 class="mb-6 text-xl font-semibold text-gray-900">Edit Proyek</h2>
        <form class="max-w-4xl rounded-lg bg-white p-6 shadow" @submit.prevent="submitForm">
            <fieldset :disabled="form.processing" class="space-y-5 disabled:opacity-60">
                <div class="grid gap-5 md:grid-cols-2">
                    <Field label="Judul" :error="form.errors.title">
                        <input v-model="form.title" class="input" required />
                    </Field>
                    <Field label="Slug" :error="form.errors.slug">
                        <input v-model="form.slug" class="input" required />
                    </Field>
                    <Field label="Kota" :error="form.errors.city">
                        <input v-model="form.city" class="input" />
                    </Field>
                    <Field label="Sub-wilayah" :error="form.errors.sub_region">
                        <input v-model="form.sub_region" class="input" />
                    </Field>
                    <Field label="Kategori acara" :error="form.errors.event_category">
                        <input v-model="form.event_category" class="input" />
                    </Field>
                    <Field label="Area" :error="form.errors.area">
                        <input v-model="form.area" class="input" />
                    </Field>
                    <Field label="Tanggal acara" :error="form.errors.event_date">
                        <input v-model="form.event_date" type="date" class="input" />
                    </Field>
                    <Field label="Label tanggal (opsional)" :error="form.errors.date_label">
                        <input v-model="form.date_label" class="input" />
                    </Field>
                    <Field label="Layanan terkait" :error="form.errors.service_id">
                        <select v-model="form.service_id" class="input">
                            <option value="">Tidak ada</option>
                            <option v-for="service in services" :key="service.id" :value="service.id">{{ service.title }}</option>
                        </select>
                    </Field>
                    <Field label="Urutan tampil" :error="form.errors.sort_order">
                        <input v-model.number="form.sort_order" type="number" class="input" />
                    </Field>
                </div>

                <Field label="Gambar" :error="form.errors.image">
                    <input type="file" accept="image/*" class="input" @change="selectImage" />
                    <img v-if="imagePreview || project.image" :src="imagePreview || project.image || ''" alt="Gambar proyek" class="mt-3 h-32 rounded object-cover" />
                </Field>
                <Field label="Peralatan" :error="form.errors.equipment">
                    <textarea v-model="form.equipment" class="input" rows="3" />
                </Field>
                <Field label="Deskripsi" :error="form.errors.description">
                    <textarea v-model="form.description" class="input" rows="4" />
                </Field>
                <Field label="Paragraf ringkasan (satu paragraf per baris)" :error="form.errors.overview_paragraphs">
                    <textarea v-model="form.overview_paragraphs" class="input" rows="4" />
                </Field>
                <Field label="Rincian peralatan (satu item per baris)" :error="form.errors.equipment_breakdown">
                    <textarea v-model="form.equipment_breakdown" class="input" rows="4" />
                </Field>
                <Field label="Kecamatan/cakupan layanan (satu per baris)" :error="form.errors.service_area_districts">
                    <textarea v-model="form.service_area_districts" class="input" rows="4" />
                </Field>

                <label class="flex items-center gap-2 text-sm"><input v-model="form.active" type="checkbox" /> Aktif</label>
                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-black px-6 py-2 font-medium text-white hover:bg-gray-800">Simpan perubahan</button>
                    <Link href="/admin/projects" class="rounded-lg bg-gray-200 px-6 py-2 font-medium text-gray-900 hover:bg-gray-300">Batal</Link>
                </div>
            </fieldset>
        </form>
    </div>
</template>

<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { defineComponent, h, ref } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

const Field = defineComponent({
    props: { label: { type: String, required: true }, error: String },
    setup(props, { slots }) {
        return () => h('div', { class: 'space-y-1' }, [
            h('label', { class: 'block text-sm font-medium text-gray-800' }, props.label),
            h('div', slots.default?.()),
            props.error ? h('p', { class: 'text-sm text-red-600' }, props.error) : null,
        ]);
    },
});

interface ServiceOption {
    id: number;
    title: string;
}

interface Project {
    id: number;
    title: string;
    slug: string;
    city: string | null;
    sub_region: string | null;
    event_category: string | null;
    area: string | null;
    event_date: string | null;
    date_label: string | null;
    equipment: string | null;
    description: string | null;
    overview_paragraphs: string[] | null;
    equipment_breakdown: string[] | null;
    service_area_districts: string[] | null;
    service_id: number | null;
    image: string | null;
    active: boolean;
    sort_order: number;
}

const props = defineProps<{ project: Project; services: ServiceOption[] }>();

interface ProjectForm {
    title: string;
    slug: string;
    city: string;
    sub_region: string;
    event_category: string;
    area: string;
    event_date: string;
    date_label: string;
    equipment: string;
    description: string;
    overview_paragraphs: string;
    equipment_breakdown: string;
    service_area_districts: string;
    service_id: number | '';
    image: File | null;
    active: boolean;
    sort_order: number;
}

const form = useForm<ProjectForm>({
    title: props.project.title,
    slug: props.project.slug,
    city: props.project.city ?? '',
    sub_region: props.project.sub_region ?? '',
    event_category: props.project.event_category ?? '',
    area: props.project.area ?? '',
    event_date: props.project.event_date?.slice(0, 10) ?? '',
    date_label: props.project.date_label ?? '',
    equipment: props.project.equipment ?? '',
    description: props.project.description ?? '',
    overview_paragraphs: (props.project.overview_paragraphs ?? []).join('\n'),
    equipment_breakdown: (props.project.equipment_breakdown ?? []).join('\n'),
    service_area_districts: (props.project.service_area_districts ?? []).join('\n'),
    service_id: props.project.service_id ?? '',
    image: null,
    active: props.project.active,
    sort_order: props.project.sort_order,
});
const imagePreview = ref('');

const selectImage = (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0];

    if (!file) {
return;
}

    form.image = file;
    imagePreview.value = URL.createObjectURL(file);
};

const lines = (value: string) => value.split(/\r?\n/).map((line) => line.trim()).filter(Boolean);

const submitForm = () => {
    form.transform((data) => ({
        ...data,
        overview_paragraphs: lines(data.overview_paragraphs),
        equipment_breakdown: lines(data.equipment_breakdown),
        service_area_districts: lines(data.service_area_districts),
        _method: 'PUT',
    })).post(`/admin/projects/${props.project.id}`, { forceFormData: true, preserveScroll: true });
};
</script>

<style scoped>
.input {
    width: 100%;
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
    padding: 0.5rem 0.75rem;
}
</style>

