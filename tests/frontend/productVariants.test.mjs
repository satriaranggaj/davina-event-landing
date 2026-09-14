import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import { resolve, dirname } from 'node:path';
import test from 'node:test';
import ts from 'typescript';
const require = createRequire(import.meta.url);
function load(file) {
  const path = resolve(file);
  const source = ts.transpileModule(readFileSync(path, 'utf8'), { compilerOptions: { module: ts.ModuleKind.CommonJS } }).outputText;
  const module = { exports: {} };
  new Function('require', 'module', 'exports', source)(id => id.startsWith('.') ? load(resolve(dirname(path), `${id}.ts`)) : require(id), module, module.exports);
  return module.exports;
}
const pricing = load('resources/js/lib/productPricing.ts');
const { useCart } = load('resources/js/composables/useCart.ts');
const product = { id: 1, name: 'Blower', price_per_unit: '250000.00', price_unit: 'hari', minimum_order: 1, stock: 10, variants: [] };
const variants = [
  { id: 1, name: 'Large', price: '350000.00', stock: 2, active: true },
  { id: 2, name: 'Standard', price: '300000.00', stock: 3, active: true },
  { id: 3, name: 'Hidden', price: '100.00', stock: 9, active: false },
];
test('legacy price and stock remain available', () => {
  assert.equal(pricing.productPriceLabel(product), 'Rp 250.000');
  assert.equal(pricing.productStock(product), 10);
});
test('public price uses cheapest active variant and never falls back for inactive variants', () => {
  assert.equal(pricing.productPriceLabel({ ...product, variants }), 'Mulai dari Rp300.000');
  assert.equal(pricing.productStock({ ...product, variants }), 5);
  assert.equal(pricing.productPriceLabel({ ...product, variants: [variants[2]] }), 'Varian tidak tersedia');
  assert.equal(pricing.productStock({ ...product, variants: [variants[2]] }), 0);
});
test('cart separates variants, uses variant prices, and enforces stock', () => {
  const cart = useCart();
  cart.clearCart();
  cart.addToCart(product, 1, variants[0]);
  cart.addToCart(product, 1, variants[1]);
  assert.equal(cart.cartItems.value.length, 2);
  assert.equal(cart.cartTotal.value, 650000);
  assert.match(cart.cartItems.value[0].name, /Large/);
  assert.equal(cart.addToCart(product, 2, variants[0]), false);
  cart.updateQuantity(1, 2, 1);
  assert.equal(cart.cartTotal.value, 1000000);
  cart.removeFromCart(1, 1);
  assert.equal(cart.cartItems.value[0].variant_id, 2);
  cart.clearCart();
  cart.addToCart(product);
  assert.equal(cart.cartTotal.value, 250000);
});
