<template>
    <div>
        <h2 class="mb-6 text-xl font-semibold text-gray-900">Edit Artikel</h2>
        <form class="max-w-4xl rounded-lg bg-white p-6 shadow" @submit.prevent="submitForm">
            <fieldset :disabled="form.processing" class="space-y-5 disabled:opacity-60">
                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-1">
                        <label class="label">Judul</label>
                        <input v-model="form.title" class="input" required />
                        <p v-if="form.errors.title" class="error">{{ form.errors.title }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="label">Slug</label>
                        <input v-model="form.slug" class="input" required />
                        <p v-if="form.errors.slug" class="error">{{ form.errors.slug }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="label">Kategori</label>
                        <input v-model="form.category" class="input" />
                        <p v-if="form.errors.category" class="error">{{ form.errors.category }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="label">Penulis</label>
                        <input v-model="form.author" class="input" />
                        <p v-if="form.errors.author" class="error">{{ form.errors.author }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="label">Waktu terbit</label>
                        <input v-model="form.published_at" type="datetime-local" class="input" />
                        <p v-if="form.errors.published_at" class="error">{{ form.errors.published_at }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="label">Urutan tampil</label>
                        <input v-model.number="form.sort_order" type="number" class="input" />
                        <p v-if="form.errors.sort_order" class="error">{{ form.errors.sort_order }}</p>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="label">Gambar</label>
                    <input type="file" accept="image/*" class="input" @change="selectImage" />
                    <img v-if="imagePreview || article.image" :src="imagePreview || article.image || ''" alt="Gambar artikel" class="mt-3 h-32 rounded object-cover" />
                    <p v-if="form.errors.image" class="error">{{ form.errors.image }}</p>
                </div>
                <div class="space-y-1">
                    <label class="label">Ringkasan</label>
                    <textarea v-model="form.excerpt" class="input" rows="3" />
                    <p v-if="form.errors.excerpt" class="error">{{ form.errors.excerpt }}</p>
                </div>
                <div class="space-y-1">
                    <label class="label">Konten</label>
                    <textarea v-model="form.content" class="input" rows="10" />
                    <p v-if="form.errors.content" class="error">{{ form.errors.content }}</p>
                </div>

                <section class="space-y-4 rounded-lg border border-gray-200 p-4">
                    <h3 class="font-semibold text-gray-900">Fitur pembaca</h3>
                    <div class="space-y-1">
                        <label class="label">Kalkulator</label>
                        <select v-model="form.calculator_type" class="input">
                            <option value="">Tidak ada</option>
                            <option value="ac-btu">Kapasitas AC (BTU)</option>
                            <option value="wedding-chairs">Kursi pernikahan</option>
                        </select>
                        <p v-if="form.errors.calculator_type" class="error">{{ form.errors.calculator_type }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="label">Judul checklist</label>
                        <input v-model="form.checklist_heading" class="input" />
                        <p v-if="form.errors.checklist_heading" class="error">{{ form.errors.checklist_heading }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="label">Item checklist (satu per baris)</label>
                        <textarea v-model="form.checklist_items" class="input" rows="5" />
                        <p v-if="form.errors.checklist_items" class="error">{{ form.errors.checklist_items }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="label">FAQ (format JSON array question/answer)</label>
                        <textarea v-model="form.faqs" class="input font-mono text-sm" rows="8" />
                        <p class="text-xs text-gray-500">Gunakan JSON array seperti [{"question":"...","answer":"..."}]</p>
                        <p v-if="form.errors.faqs" class="error">{{ form.errors.faqs }}</p>
                    </div>
                </section>

                <section class="space-y-4 rounded-lg border border-gray-200 p-4">
                    <h3 class="font-semibold text-gray-900">Call to action</h3>
                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-1">
                            <label class="label">Judul CTA</label>
                            <input v-model="form.cta_heading" class="input" />
                            <p v-if="form.errors.cta_heading" class="error">{{ form.errors.cta_heading }}</p>
                        </div>
                        <div class="space-y-1">
                            <label class="label">Teks tombol</label>
                            <input v-model="form.cta_button" class="input" />
                            <p v-if="form.errors.cta_button" class="error">{{ form.errors.cta_button }}</p>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="label">Teks CTA</label>
                        <textarea v-model="form.cta_text" class="input" rows="3" />
                        <p v-if="form.errors.cta_text" class="error">{{ form.errors.cta_text }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="label">Pesan WhatsApp</label>
                        <textarea v-model="form.whatsapp_message" class="input" rows="3" />
                        <p v-if="form.errors.whatsapp_message" class="error">{{ form.errors.whatsapp_message }}</p>
                    </div>
                </section>

                <label class="flex items-center gap-2 text-sm"><input v-model="form.active" type="checkbox" /> Aktif</label>
                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-black px-6 py-2 font-medium text-white hover:bg-gray-800">Simpan perubahan</button>
                    <Link href="/admin/articles" class="rounded-lg bg-gray-200 px-6 py-2 font-medium text-gray-900 hover:bg-gray-300">Batal</Link>
                </div>
            </fieldset>
        </form>
    </div>
</template>

<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

defineOptions({ layout: AdminLayout });

interface Article {
    id: number;
    title: string;
    slug: string;
    category: string | null;
    excerpt: string | null;
    content: string | null;
    image: string | null;
    author: string | null;
    published_at: string | null;
    calculator_type: string | null;
    checklist_heading: string | null;
    checklist_items: string[] | null;
    faqs: { question: string; answer: string }[] | null;
    cta_heading: string | null;
    cta_text: string | null;
    cta_button: string | null;
    whatsapp_message: string | null;
    active: boolean;
    sort_order: number;
}

const props = defineProps<{ article: Article }>();

interface ArticleForm {
    title: string;
    slug: string;
    category: string;
    excerpt: string;
    content: string;
    image: File | null;
    author: string;
    published_at: string;
    calculator_type: string;
    checklist_heading: string;
    checklist_items: string;
    faqs: string;
    cta_heading: string;
    cta_text: string;
    cta_button: string;
    whatsapp_message: string;
    active: boolean;
    sort_order: number;
}

const form = useForm<ArticleForm>({
    title: props.article.title,
    slug: props.article.slug,
    category: props.article.category ?? '',
    excerpt: props.article.excerpt ?? '',
    content: props.article.content ?? '',
    image: null,
    author: props.article.author ?? '',
    published_at: props.article.published_at?.replace(' ', 'T').slice(0, 16) ?? '',
    calculator_type: props.article.calculator_type ?? '',
    checklist_heading: props.article.checklist_heading ?? '',
    checklist_items: (props.article.checklist_items ?? []).join('\n'),
    faqs: JSON.stringify(props.article.faqs ?? [], null, 2),
    cta_heading: props.article.cta_heading ?? '',
    cta_text: props.article.cta_text ?? '',
    cta_button: props.article.cta_button ?? '',
    whatsapp_message: props.article.whatsapp_message ?? '',
    active: props.article.active,
    sort_order: props.article.sort_order,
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

const parseFaqs = (value: string): { question: string; answer: string }[] | null => {
    try {
        const parsed: unknown = JSON.parse(value || '[]');

        if (!Array.isArray(parsed) || !parsed.every((item) =>
            typeof item === 'object' && item !== null &&
            typeof item.question === 'string' && typeof item.answer === 'string'
        )) {
return null;
}

        return parsed as { question: string; answer: string }[];
    } catch {
        return null;
    }
};

const submitForm = () => {
    const faqs = parseFaqs(form.faqs);

    if (!faqs) {
        form.setError('faqs', 'Masukkan JSON array berisi question dan answer.');

        return;
    }

    form.transform((data) => ({
        ...data,
        checklist_items: data.checklist_items.split(/\r?\n/).map((line) => line.trim()).filter(Boolean),
        faqs,
        _method: 'PUT',
    })).post(`/admin/articles/${props.article.id}`, { forceFormData: true, preserveScroll: true });
};
</script>

<style scoped>
.input {
    width: 100%;
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
    padding: 0.5rem 0.75rem;
}
.label {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    color: #1f2937;
}
.error {
    font-size: 0.875rem;
    color: #dc2626;
}
</style>
