<template>
    <section class="space-y-6">
        <header
            class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between"
        >
            <div>
                <p
                    class="text-xs font-semibold tracking-[0.2em] text-[#98794d] uppercase"
                >
                    Inventaris
                </p>
                <h2
                    class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl"
                >
                    Daftar Produk
                </h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                    Kelola perlengkapan sewa, harga, varian, dan ketersediaan
                    stok.
                </p>
            </div>
            <Link
                href="/admin/products/create"
                class="inline-flex min-h-11 items-center justify-center gap-2 self-start rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#98794d] sm:self-auto"
            >
                <Plus :size="18" aria-hidden="true" />
                Tambah Produk
            </Link>
        </header>

        <div class="grid gap-4 sm:grid-cols-3">
            <article
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
            >
                <div class="flex items-center justify-between gap-4">
                    <p class="text-sm font-medium text-slate-600">
                        Total produk
                    </p>
                    <Package
                        :size="19"
                        class="text-[#98794d]"
                        aria-hidden="true"
                    />
                </div>
                <p
                    class="mt-3 text-3xl font-bold tracking-tight text-slate-900 tabular-nums"
                >
                    {{ products.length }}
                </p>
            </article>
            <article
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
            >
                <div class="flex items-center justify-between gap-4">
                    <p class="text-sm font-medium text-slate-600">
                        Total unit tersedia
                    </p>
                    <Boxes
                        :size="19"
                        class="text-[#98794d]"
                        aria-hidden="true"
                    />
                </div>
                <p
                    class="mt-3 text-3xl font-bold tracking-tight text-slate-900 tabular-nums"
                >
                    {{ totalStock.toLocaleString('id-ID') }}
                </p>
            </article>
            <article
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
            >
                <div class="flex items-center justify-between gap-4">
                    <p class="text-sm font-medium text-slate-600">
                        Produk tanpa stok
                    </p>
                    <CircleAlert
                        :size="19"
                        class="text-amber-700"
                        aria-hidden="true"
                    />
                </div>
                <p
                    class="mt-3 text-3xl font-bold tracking-tight text-slate-900 tabular-nums"
                >
                    {{ outOfStockCount }}
                </p>
            </article>
        </div>

        <section
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
            aria-labelledby="product-list-heading"
        >
            <div
                class="flex flex-col gap-4 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5"
            >
                <div>
                    <h3
                        id="product-list-heading"
                        class="font-semibold text-slate-900"
                    >
                        Semua produk
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Menampilkan {{ filteredProducts.length }} dari
                        {{ products.length }} produk
                    </p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <label class="relative block sm:w-64">
                        <span class="sr-only">Cari nama atau kategori produk</span>
                        <Search
                            :size="17"
                            class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-slate-400"
                            aria-hidden="true"
                        />
                        <input
                            v-model="searchQuery"
                            type="search"
                            placeholder="Cari produk..."
                            class="h-10 w-full rounded-lg border border-slate-300 bg-white pr-3 pl-9 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                        />
                    </label>
                    <label>
                        <span class="sr-only">Filter kategori</span>
                        <select
                            v-model="selectedCategory"
                            class="h-10 min-w-40 rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-700 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10 focus:outline-none"
                        >
                            <option value="">Semua kategori</option>
                            <option
                                v-for="category in categories"
                                :key="category"
                                :value="category"
                            >
                                {{ category }}
                            </option>
                        </select>
                    </label>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left">
                    <caption class="sr-only">
                        Daftar produk, kategori, harga, stok, dan tindakan
                    </caption>
                    <thead
                        class="bg-slate-50 text-xs font-semibold tracking-wide text-slate-500 uppercase"
                    >
                        <tr>
                            <th scope="col" class="px-5 py-3">Produk</th>
                            <th scope="col" class="px-5 py-3">Kategori</th>
                            <th scope="col" class="px-5 py-3">Harga sewa</th>
                            <th scope="col" class="px-5 py-3">Stok</th>
                            <th scope="col" class="px-5 py-3 text-right">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr
                            v-for="product in filteredProducts"
                            :key="product.id"
                            class="transition hover:bg-[#fcfaf5]"
                        >
                            <td class="px-5 py-4">
                                <div class="flex min-w-64 items-center gap-3">
                                    <div
                                        class="relative h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-100"
                                    >
                                        <span
                                            class="absolute inset-0 flex items-center justify-center text-slate-400"
                                            aria-hidden="true"
                                        >
                                            <ImageIcon :size="20" />
                                        </span>
                                        <img
                                            v-if="product.image"
                                            :src="product.image"
                                            :alt="`Foto ${product.name}`"
                                            class="relative z-10 h-full w-full object-cover"
                                            @error="
                                                handleImageError($event, product)
                                            "
                                        />
                                    </div>
                                    <div class="min-w-0">
                                        <p
                                            class="truncate font-semibold text-slate-900"
                                        >
                                            {{ product.name }}
                                        </p>
                                        <p
                                            class="mt-1 truncate text-xs text-slate-500"
                                        >
                                            {{ product.slug }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">
                                {{ product.category?.name || 'Tanpa kategori' }}
                            </td>
                            <td
                                class="px-5 py-4 text-sm font-semibold text-slate-900 tabular-nums"
                            >
                                {{ productPriceLabel(product, true) }}
                                <span
                                    class="font-normal text-slate-500"
                                    >/ {{ product.price_unit }}</span
                                >
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-col items-start gap-1">
                                    <span
                                        class="font-semibold text-slate-900 tabular-nums"
                                    >
                                        {{ productStock(product).toLocaleString('id-ID') }}
                                        unit
                                    </span>
                                    <span
                                        class="rounded-full px-2 py-0.5 text-xs font-medium"
                                        :class="
                                            productStock(product) === 0
                                                ? 'bg-red-50 text-red-700'
                                                : productStock(product) <=
                                                    product.minimum_order
                                                  ? 'bg-amber-50 text-amber-800'
                                                  : 'bg-emerald-50 text-emerald-700'
                                        "
                                    >
                                        {{
                                            productStock(product) === 0
                                                ? 'Habis'
                                                : productStock(product) <=
                                                    product.minimum_order
                                                  ? 'Stok menipis'
                                                  : 'Tersedia'
                                        }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div
                                    class="flex items-center justify-end gap-2"
                                >
                                    <Link
                                        :href="`/admin/products/${product.id}/edit`"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 text-sm font-medium text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#98794d]"
                                    >
                                        <Pencil
                                            :size="15"
                                            aria-hidden="true"
                                        />
                                        Edit
                                    </Link>
                                    <button
                                        type="button"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 text-sm font-medium text-red-700 transition hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                                        :aria-label="`Hapus ${product.name}`"
                                        @click="deleteProduct(product.id)"
                                    >
                                        <Trash2
                                            :size="15"
                                            aria-hidden="true"
                                        />
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="filteredProducts.length === 0">
                            <td colspan="5" class="px-5 py-14 text-center">
                                <Package
                                    :size="30"
                                    class="mx-auto text-slate-300"
                                    aria-hidden="true"
                                />
                                <p class="mt-3 font-semibold text-slate-900">
                                    {{
                                        products.length === 0
                                            ? 'Belum ada produk'
                                            : 'Produk tidak ditemukan'
                                    }}
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{
                                        products.length === 0
                                            ? 'Tambahkan produk untuk mulai mengelola katalog.'
                                            : 'Coba kata kunci atau kategori lain.'
                                    }}
                                </p>
                                <button
                                    v-if="
                                        searchQuery || selectedCategory
                                    "
                                    type="button"
                                    class="mt-4 text-sm font-semibold text-[#80643e] underline underline-offset-4"
                                    @click="
                                        searchQuery = '';
                                        selectedCategory = '';
                                    "
                                >
                                    Hapus filter
                                </button>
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
import {
    Boxes,
    CircleAlert,
    Image as ImageIcon,
    Package,
    Pencil,
    Plus,
    Search,
    Trash2,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { productPriceLabel, productStock } from '@/lib/productPricing';
import {
    applyImageFallback,
    referenceProductImage,
} from '@/lib/referenceImages';
import type { ProductVariant } from '@/types/product';

defineOptions({ layout: AdminLayout });

interface Category {
    id: number;
    name: string;
}

interface Product {
    id: number;
    name: string;
    slug: string;
    price_per_unit: number | string;
    price_unit: string;
    minimum_order: number;
    stock: number;
    image?: string;
    category?: Category;
    variants?: ProductVariant[];
}

const props = defineProps<{
    products: Product[];
    categories?: Category[];
}>();

const searchQuery = ref('');
const selectedCategory = ref('');
const categories = computed(() => {
    const names = new Set(props.categories?.map((category) => category.name));

    props.products.forEach((product) => {
        if (product.category?.name) {
            names.add(product.category.name);
        }
    });

    return Array.from(names).sort((a, b) => a.localeCompare(b, 'id'));
});
const filteredProducts = computed(() => {
    const query = searchQuery.value.trim().toLocaleLowerCase('id-ID');

    return props.products.filter((product) => {
        const matchesQuery =
            !query ||
            product.name.toLocaleLowerCase('id-ID').includes(query) ||
            product.slug.toLocaleLowerCase('id-ID').includes(query) ||
            (product.category?.name || '')
                .toLocaleLowerCase('id-ID')
                .includes(query);
        const matchesCategory =
            !selectedCategory.value ||
            product.category?.name === selectedCategory.value;

        return matchesQuery && matchesCategory;
    });
});
const totalStock = computed(() =>
    props.products.reduce((total, product) => total + productStock(product), 0),
);
const outOfStockCount = computed(
    () =>
        props.products.filter((product) => productStock(product) === 0).length,
);

function handleImageError(event: Event, product: Product): void {
    applyImageFallback(event, referenceProductImage(product.name));
}

function deleteProduct(id: number): void {
    if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
        router.delete(`/admin/products/${id}`, { preserveScroll: true });
    }
}
</script>
