import type { ProductVariant } from '@/types/product';
import { formatPrice } from './formatters';
interface PricedProduct { price_per_unit: number | string; stock: number; variants?: ProductVariant[] }
export const activeVariants = (product: PricedProduct) => (product.variants ?? []).filter(v => v.active !== false);
export function productPriceLabel(product: PricedProduct, admin = false): string {
  if (!product.variants?.length) {
return `Rp ${formatPrice(Number(product.price_per_unit))}`;
}

  const variants = admin ? product.variants : activeVariants(product);

  if (!variants.length) {
return 'Varian tidak tersedia';
}

  return `${admin ? 'Mulai' : 'Mulai dari'} Rp${formatPrice(Math.min(...variants.map(v => Number(v.price))))}`;
}
export function productStock(product: PricedProduct): number {
  return product.variants?.length ? activeVariants(product).reduce((sum, v) => sum + v.stock, 0) : product.stock;
}
