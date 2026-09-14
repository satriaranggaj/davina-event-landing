<script setup lang="ts">
import { Eye, Minus, Plus } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';
import { useCart } from '@/composables/useCart';
import { formatPrice } from '@/lib/formatters';
import type { ProductVariant } from '@/types/product';

const props = defineProps<{
  specifications?: string;
  product: {
    id: number;
    name: string;
    price_per_unit: number | string;
    price_unit: string;
    minimum_order: number;
    stock: number;
    variants: ProductVariant[];
  };
}>();
const showSpecifications = ref(false);
const { cartItems, addToCart } = useCart();
const variants = computed(() => props.product.variants.filter(variant => variant.active !== false));
const selectedId = ref<number | null>(null);
const quantity = ref<number | string>(0);
const feedback = ref('');
const selected = computed(() => variants.value.find(variant => variant.id === selectedId.value));
const remaining = computed(() => {
  if (!selected.value) {
return 0;
}

  const inCart = cartItems.value.find(item => item.id === props.product.id && item.variant_id === selectedId.value)?.quantity ?? 0;

  return Math.max(0, selected.value.stock - inCart);
});
const canAdd = computed(() => !!selected.value && Number.isInteger(Number(quantity.value)) && Number(quantity.value) >= props.product.minimum_order && Number(quantity.value) <= remaining.value);
watch(variants, available => {
  if (!available.some(variant => variant.id === selectedId.value)) {
    selectedId.value = available[0]?.id ?? null;
  }
}, { immediate: true });
watch(selectedId, () => {
 quantity.value = 0; feedback.value = ''; 
});
function selectVariant(id: number | undefined) {
  selectedId.value = id ?? null;
}
function adjustQuantity(direction: number) {
  feedback.value = '';
  const current = Math.max(0, Math.trunc(Number(quantity.value) || 0));
  const next = direction > 0 ? (current < props.product.minimum_order ? props.product.minimum_order : current + 1) : (current <= props.product.minimum_order ? 0 : current - 1);
  quantity.value = Math.min(remaining.value, next);
}
function submit() {
  if (canAdd.value && selected.value && addToCart(props.product, Number(quantity.value), selected.value)) {
    feedback.value = `${quantity.value} ${props.product.price_unit} ${selected.value.name} ditambahkan ke keranjang.`;
    quantity.value = 0;
  }
}
</script>

<template>
  <form class="space-y-3" @submit.prevent="submit">
    <div class="flex flex-wrap gap-2" role="group" :aria-label="`Varian ${product.name}`">
      <button
        v-for="variant in variants" :key="variant.id" type="button"
        :aria-pressed="selectedId === variant.id"
        class="rounded-full border px-3 py-2 text-left text-xs font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black"
        :class="selectedId === variant.id ? 'border-black bg-black text-white' : 'border-gray-300 bg-white text-gray-700 hover:border-black hover:text-black'"
        @click="selectVariant(variant.id)"
      >{{ variant.name }}</button>
    </div>
    <div aria-live="polite">
      <p class="text-lg font-bold text-black">{{ selected ? `Rp ${formatPrice(Number(selected.price))} / ${product.price_unit}` : 'Varian tidak tersedia' }}</p>
      <p class="mt-0.5 text-xs text-gray-500">minimal {{ product.minimum_order }} {{ product.price_unit }}</p>
      <p v-if="selected" class="mt-1 text-xs text-gray-500">Stok {{ selected.stock }} Unit<span v-if="remaining !== selected.stock"> · Sisa dapat ditambahkan {{ remaining }}</span></p>
    </div>
    <button type="button" class="flex w-full items-center justify-center gap-2 rounded-lg border border-black bg-white px-3 py-2.5 text-sm font-medium text-black transition hover:bg-gray-100" @click="showSpecifications = !showSpecifications" :aria-expanded="showSpecifications">
      <Eye :size="16" /> {{ showSpecifications ? 'Tutup Detail' : 'Lihat Detail' }}
    </button>
    <div v-if="showSpecifications" class="rounded-lg bg-gray-100 p-4 text-sm text-gray-700">
      <h3 class="mb-2 font-semibold text-black">Spesifikasi</h3>
      <p class="whitespace-pre-line">{{ specifications || 'Belum ada spesifikasi tambahan.' }}</p>
    </div>
    <div class="flex items-center gap-3">
      <div class="flex shrink-0 items-center gap-1">
        <button type="button" :aria-label="`Kurangi jumlah ${product.name}`" :disabled="Number(quantity) <= 0" class="flex h-9 w-8 items-center justify-center rounded bg-gray-100 text-black hover:bg-gray-200 disabled:cursor-not-allowed disabled:opacity-40" @click="adjustQuantity(-1)"><Minus :size="14" /></button>
        <input v-model="quantity" type="number" min="0" :max="remaining" step="1" :aria-label="`Jumlah ${product.name}`" :disabled="!selected || remaining < product.minimum_order" class="h-9 w-14 rounded border border-black bg-white px-1 text-center text-sm text-black [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" @input="feedback = ''" />
        <button type="button" :aria-label="`Tambah jumlah ${product.name}`" :disabled="!selected || remaining < product.minimum_order || Number(quantity) >= remaining" class="flex h-9 w-8 items-center justify-center rounded bg-gray-100 text-black hover:bg-gray-200 disabled:cursor-not-allowed disabled:opacity-40" @click="adjustQuantity(1)"><Plus :size="14" /></button>
      </div>
      <button type="submit" :disabled="!canAdd" class="h-9 min-w-0 flex-1 rounded-lg bg-black px-3 text-sm font-semibold text-white transition hover:bg-gray-800 disabled:cursor-not-allowed disabled:bg-gray-200 disabled:text-gray-500">Tambah</button>
    </div>
    <p v-if="selected && remaining < product.minimum_order" class="text-xs text-gray-600">Stok tidak cukup untuk pesanan minimum.</p>
    <p v-else-if="Number(quantity) > 0 && !canAdd" class="text-xs text-gray-600">Masukkan jumlah bulat antara {{ product.minimum_order }} dan {{ remaining }}.</p>
    <p v-if="feedback" role="status" class="text-xs text-gray-700">{{ feedback }}</p>
  </form>
</template>
