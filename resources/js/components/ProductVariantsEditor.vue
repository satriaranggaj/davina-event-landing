<script setup lang="ts">
import type { Variant } from '@/types/product';
const variants = defineModel<Variant[]>({ required: true });
defineProps<{ errors: Record<string, string | undefined>; processing: boolean }>();
function addVariant() {
  variants.value = [...variants.value, { name: '', price: 0, stock: 0, active: true }];
}
function removeVariant(index: number) {
  variants.value = variants.value.filter((_, i) => i !== index);
}
</script>

<template>
  <fieldset :disabled="processing" class="mb-6 space-y-4 disabled:opacity-60">
    <div class="flex items-center justify-between gap-3">
      <h3 class="font-semibold text-gray-900">Varian Produk</h3>
      <button type="button" class="rounded-lg bg-black px-3 py-2 text-sm text-white" @click="addVariant">+ Tambah Varian</button>
    </div>
    <p class="text-sm text-gray-500">Tanpa varian, harga dan stok produk di atas digunakan. Jika ada varian, pelanggan memilih varian aktif.</p>
    <p v-if="errors.variants" class="text-sm text-red-600">{{ errors.variants }}</p>
    <div v-for="(variant, index) in variants" :key="index" class="space-y-3 rounded-lg border border-gray-200 p-4">
      <div class="flex justify-between"><h4 class="font-medium text-gray-900">Varian {{ index + 1 }}</h4><button type="button" class="text-sm text-red-600" @click="removeVariant(index)">Hapus</button></div>
      <div class="grid gap-4 sm:grid-cols-2">
        <label v-for="field in (['name', 'price', 'stock'] as const)" :key="field" class="block text-sm text-gray-900">
          {{ { name: 'Nama Varian', price: 'Harga', stock: 'Stok' }[field] }}
          <input v-if="field === 'price' || field === 'stock'" v-model.number="variant[field]" type="number" min="0" :step="field === 'price' ? '0.01' : '1'" class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-2" />
          <input v-else v-model="variant[field]" type="text" maxlength="255" class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-2" />
          <span v-if="errors[`variants.${index}.${field}`]" class="mt-1 block text-red-600">{{ errors[`variants.${index}.${field}`] }}</span>
        </label>
      </div>
      <label class="flex items-center gap-2 text-sm text-gray-900"><input v-model="variant.active" type="checkbox" /> Aktif</label>
      <p v-if="errors[`variants.${index}.active`]" class="text-sm text-red-600">{{ errors[`variants.${index}.active`] }}</p>
    </div>
  </fieldset>
</template>
