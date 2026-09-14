import { ref, computed } from 'vue';

export interface CartItem {
  id: number;
  variant_id?: number;
  stock: number;
  minimum_order: number;
  name: string;
  price_per_unit: number;
  price_unit: string;
  quantity: number;
}

const cartItems = ref<CartItem[]>([]);

export function useCart() {
  const addToCart = (product: { id: number; name: string; price_per_unit: number | string; price_unit: string; stock: number; minimum_order: number }, quantity: number = 1, variant?: { id?: number; name: string; price: number | string; stock: number }) => {
    const existingItem = cartItems.value.find(item => item.id === product.id && item.variant_id === variant?.id);
    
    const stock = variant?.stock ?? product.stock;

    if (quantity < product.minimum_order || quantity + (existingItem?.quantity ?? 0) > stock) {
return false;
}

    if (existingItem) {
      existingItem.quantity += quantity;
    } else {
      cartItems.value.push({
        id: product.id,
        variant_id: variant?.id,
        stock,
        minimum_order: product.minimum_order,
        name: variant ? `${product.name}  -  ${variant.name}` : product.name,
        price_per_unit: Number(variant?.price ?? product.price_per_unit),
        price_unit: product.price_unit,
        quantity,
      });
    }

    return true;
  };

  const removeFromCart = (productId: number, variantId?: number) => {
    cartItems.value = cartItems.value.filter(item => item.id !== productId || item.variant_id !== variantId);
  };

  const updateQuantity = (productId: number, quantity: number, variantId?: number) => {
    const item = cartItems.value.find(item => item.id === productId && item.variant_id === variantId);

    if (item) {
      if (quantity <= 0) {
        removeFromCart(productId, variantId);
      } else if (quantity >= item.minimum_order && quantity <= item.stock) {
        item.quantity = quantity;
      }
    }
  };

  const clearCart = () => {
    cartItems.value = [];
  };

  const cartCount = computed(() => {
    return cartItems.value.reduce((total, item) => total + item.quantity, 0);
  });

  const cartTotal = computed(() => {
    return cartItems.value.reduce((total, item) => total + (item.price_per_unit * item.quantity), 0);
  });

  const dpAmount = computed(() => {
    return Math.ceil(cartTotal.value * 0.3); // 30% DP
  });

  return {
    cartItems,
    addToCart,
    removeFromCart,
    updateQuantity,
    clearCart,
    cartCount,
    cartTotal,
    dpAmount,
  };
}
