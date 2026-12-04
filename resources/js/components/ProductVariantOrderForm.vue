<script setup lang="ts">
import { Eye, Minus, Plus } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';
import { useCart } from '@/composables/useCart';
import { formatPrice } from '@/lib/formatters';
import type { ProductVariant } from '@/types/product';

const props = defineProps<{
    specifications?: string | null;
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
const variants = computed(() =>
    props.product.variants.filter((variant) => variant.active !== false),
);
const selectedId = ref<number | null>(null);
const quantity = ref<number | string>(0);
const feedback = ref('');
const selected = computed(() =>
    variants.value.find((variant) => variant.id === selectedId.value),
);
const remaining = computed(() => {
    if (!selected.value) {
        return 0;
    }

    const inCart =
        cartItems.value.find(
            (item) =>
                item.id === props.product.id &&
                item.variant_id === selectedId.value,
        )?.quantity ?? 0;

    return Math.max(0, selected.value.stock - inCart);
});
const canAdd = computed(
    () =>
        !!selected.value &&
        Number.isInteger(Number(quantity.value)) &&
        Number(quantity.value) >= props.product.minimum_order &&
        Number(quantity.value) <= remaining.value,
);
watch(
    variants,
    (available) => {
        if (!available.some((variant) => variant.id === selectedId.value)) {
            selectedId.value = available[0]?.id ?? null;
        }
    },
    { immediate: true },
);
watch(selectedId, () => {
    quantity.value = 0;
    feedback.value = '';
});
function selectVariant(id: number | undefined) {
    selectedId.value = id ?? null;
}
function adjustQuantity(direction: number) {
    feedback.value = '';
    const current = Math.max(0, Math.trunc(Number(quantity.value) || 0));
    const next =
        direction > 0
            ? current < props.product.minimum_order
                ? props.product.minimum_order
                : current + 1
            : current <= props.product.minimum_order
              ? 0
              : current - 1;
    quantity.value = Math.min(remaining.value, next);
}
function submit() {
    if (
        canAdd.value &&
        selected.value &&
        addToCart(props.product, Number(quantity.value), selected.value)
    ) {
        feedback.value = `${quantity.value} ${props.product.price_unit} ${selected.value.name} ditambahkan ke keranjang.`;
        quantity.value = 0;
    }
}
</script>

<template>
    <form
        data-landing-card="variant-form"
        class="space-y-4"
        @submit.prevent="submit"
    >
        <div
            class="flex flex-wrap gap-2"
            role="group"
            :aria-label="`Varian ${product.name}`"
        >
            <button
                v-for="variant in variants"
                :key="variant.id"
                type="button"
                :aria-pressed="selectedId === variant.id"
                class="variant-pill focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--landing-gold)]"
                :class="selectedId === variant.id ? 'is-active' : ''"
                @click="selectVariant(variant.id)"
            >
                {{ variant.name }}
            </button>
        </div>

        <div class="variant-price-panel" aria-live="polite">
            <p
                class="text-lg font-bold tracking-tight break-words text-[var(--landing-ink)]"
            >
                {{
                    selected
                        ? `Rp ${formatPrice(Number(selected.price))} / ${product.price_unit}`
                        : 'Varian tidak tersedia'
                }}
            </p>
            <p class="mt-1 text-xs text-[var(--landing-brown)]/62">
                minimal {{ product.minimum_order }} {{ product.price_unit }}
            </p>
            <p
                v-if="selected"
                class="mt-1 text-xs text-[var(--landing-brown)]/62"
            >
                Stok {{ selected.stock }} Unit<span
                    v-if="remaining !== selected.stock"
                >
                    · Sisa dapat ditambahkan {{ remaining }}</span
                >
            </p>
        </div>

        <button
            type="button"
            class="variant-disclosure"
            @click="showSpecifications = !showSpecifications"
            :aria-expanded="showSpecifications"
        >
            <Eye :size="16" />
            {{ showSpecifications ? 'Tutup Detail' : 'Lihat Detail' }}
        </button>

        <div v-if="showSpecifications" class="variant-specifications">
            <h3 class="mb-2 font-semibold text-[var(--landing-ink)]">
                Spesifikasi
            </h3>
            <p class="break-words whitespace-pre-line">
                {{ specifications || 'Belum ada spesifikasi tambahan.' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="flex shrink-0 items-center gap-1">
                <button
                    type="button"
                    :aria-label="`Kurangi jumlah ${product.name}`"
                    :disabled="Number(quantity) <= 0"
                    class="quantity-button"
                    @click="adjustQuantity(-1)"
                >
                    <Minus :size="14" />
                </button>
                <input
                    v-model="quantity"
                    type="number"
                    min="0"
                    :max="remaining"
                    step="1"
                    :aria-label="`Jumlah ${product.name}`"
                    :disabled="!selected || remaining < product.minimum_order"
                    class="quantity-input"
                    @input="feedback = ''"
                />
                <button
                    type="button"
                    :aria-label="`Tambah jumlah ${product.name}`"
                    :disabled="
                        !selected ||
                        remaining < product.minimum_order ||
                        Number(quantity) >= remaining
                    "
                    class="quantity-button"
                    @click="adjustQuantity(1)"
                >
                    <Plus :size="14" />
                </button>
            </div>
            <button type="submit" :disabled="!canAdd" class="variant-submit">
                Tambah
            </button>
        </div>

        <p
            v-if="selected && remaining < product.minimum_order"
            class="text-xs text-red-600"
        >
            Stok tidak cukup untuk pesanan minimum.
        </p>
        <p
            v-else-if="Number(quantity) > 0 && !canAdd"
            class="text-xs text-[var(--landing-brown)]/72"
        >
            Masukkan jumlah bulat antara {{ product.minimum_order }} dan
            {{ remaining }}.
        </p>
        <p
            v-if="feedback"
            role="status"
            class="text-xs text-[var(--landing-brown)]/72"
        >
            {{ feedback }}
        </p>
    </form>
</template>

<style scoped>
.variant-pill {
    min-height: 40px;
    border: 1px solid var(--landing-line);
    border-radius: 999px;
    background: #ffffff;
    padding: 0.55rem 0.9rem;
    color: rgb(76 64 48 / 78%);
    font-size: 0.75rem;
    font-weight: 600;
    text-align: left;
    transition: 160ms ease;
}

.variant-pill:hover {
    border-color: var(--landing-gold);
    color: var(--landing-ink);
}

.variant-pill.is-active {
    border-color: var(--landing-ink);
    background: var(--landing-ink);
    color: #ffffff;
}

.variant-price-panel {
    border-radius: 16px;
    border: 1px solid var(--landing-line);
    background: var(--landing-cream);
    padding: 1rem;
}

.variant-disclosure {
    display: flex;
    width: 100%;
    min-height: 44px;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    border: 1px solid var(--landing-line);
    border-radius: 14px;
    background: #ffffff;
    color: var(--landing-ink);
    font-size: 0.875rem;
    font-weight: 600;
    transition: 160ms ease;
}

.variant-disclosure:hover {
    border-color: var(--landing-gold);
    background: var(--landing-ivory);
}

.variant-specifications {
    border-radius: 16px;
    background: var(--landing-cream);
    padding: 1rem;
    color: rgb(76 64 48 / 78%);
    font-size: 0.875rem;
    line-height: 1.6;
}

.quantity-button {
    display: flex;
    width: 40px;
    height: 40px;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: var(--landing-cream);
    color: var(--landing-ink);
    transition: 160ms ease;
}

.quantity-button:hover:not(:disabled) {
    background: var(--landing-line);
}

.quantity-button:disabled {
    cursor: not-allowed;
    opacity: 0.4;
}

.quantity-input {
    width: 64px;
    height: 40px;
    border: 1px solid var(--landing-line);
    border-radius: 12px;
    background: #ffffff;
    padding-inline: 0.35rem;
    color: var(--landing-ink);
    text-align: center;
    font-size: 0.875rem;
    appearance: textfield;
}

.quantity-input::-webkit-inner-spin-button,
.quantity-input::-webkit-outer-spin-button {
    appearance: none;
}

.variant-submit {
    min-height: 40px;
    min-width: 0;
    flex: 1;
    border-radius: 14px;
    background: var(--landing-ink);
    padding-inline: 1rem;
    color: #ffffff;
    font-size: 0.875rem;
    font-weight: 700;
    transition: 160ms ease;
}

.variant-submit:hover:not(:disabled) {
    background: var(--landing-night);
}

.variant-submit:disabled {
    cursor: not-allowed;
    background: var(--landing-line);
    color: rgb(76 64 48 / 55%);
}
</style>
