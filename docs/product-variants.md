# Product variants dan perbaikan edit produk

## Perubahan

File baru:
- app/Models/ProductVariant.php
- database/migrations/2026_09_14_000000_create_product_variants_table.php
- resources/js/components/ProductVariantsEditor.vue
- resources/js/components/ProductVariantOrderForm.vue
- resources/js/types/product.ts
- resources/js/lib/productPricing.ts
- tests/Feature/ProductVariantsTest.php
- tests/frontend/productVariants.test.mjs
- docs/product-variants.md

File diubah:
- app/Models/Product.php
- app/Http/Controllers/Admin/ProductController.php
- app/Http/Controllers/LandingPageController.php
- resources/js/pages/Admin/Products/Create.vue
- resources/js/pages/Admin/Products/Edit.vue
- resources/js/pages/Admin/Products/Index.vue
- resources/js/pages/LandingPage.vue
- resources/js/composables/useCart.ts
- public/build/manifest.json dan aset hasil build (direktori ini sudah dilacak repository).

## Cara kerja

Edit sebelumnya mengirim PUT multipart langsung. Parsing upload multipart pada PHP/Laravel tidak selalu mengisi request untuk PUT, sehingga input terlihat terisi tetapi validator menerima field kosong. Edit sekarang mengirim POST dengan _method=PUT, forceFormData, dan preserveScroll. Route resource tidak berubah. Create menggunakan useForm dan serialisasi nested FormData Inertia, menggantikan serialisasi manual.

Produk memiliki banyak varian, diurutkan berdasarkan sort_order lalu id. Harga decimal(15,2), stok unsigned integer, status aktif, dan urutan disimpan di product_variants. Store/update memakai transaksi database. Update mengganti semua varian; penghapusan produk menghapus varian melalui foreign key cascade.

Tanpa varian, harga/stok lama tetap dipakai. Dengan varian, tombol Keranjang pada kartu membuka popup pemesanan bertema hitam putih. Popup menampilkan pilihan varian, harga varian, minimum pesanan, stok, tombol detail spesifikasi, kontrol jumlah, dan tombol Tambah. Jumlah awal 0; tombol plus mengikuti minimum pesanan. Harga ringkasan menggunakan varian aktif termurah. Kartu produk tetap menampilkan harga ringkasan dan tombol Keranjang seperti sebelumnya. Semua varian nonaktif berarti tidak tersedia, bukan kembali ke harga lama. Admin dapat melihat harga termurah dari seluruh varian; stok admin adalah total stok varian aktif. Keranjang memisahkan product_id dan variant_id, membawa nama/harga varian ke ringkasan WhatsApp, serta membatasi jumlah berdasarkan stok dan minimum_order.

Image lama dipertahankan bila tidak ada upload baru. Nama file upload menggunakan hash agar tidak berbenturan. Kolom description/image existing yang non-null diisi string kosong ketika create tanpa deskripsi/image; migration production lama tidak diubah.

## Deployment

Jalankan setelah kode diperbarui, dari root repository:

```sh
composer install --no-dev --optimize-autoloader
npm ci
php artisan migrate --force
npm run build
php artisan optimize:clear
php artisan optimize
```

Jika public/storage belum terhubung, jalankan `php artisan storage:link` sekali. Migration baru harus dijalankan sebelum kode yang membaca relasi variants menerima traffic. Tidak ada dependency baru.

## Verifikasi

- php artisan test --compact: 45 lulus, 2 skipped, 217 assertions. Registrasi dinonaktifkan oleh konfigurasi Fortify.
- node --test tests/frontend/productVariants.test.mjs: 3 lulus.
- npm run types:check: lulus.
- npm run build: lulus.
- php artisan migrate --force: lulus pada SQLite :memory:; database aplikasi tidak dimigrasikan dalam sesi ini.
- Rollback dan menjalankan ulang migration varian: diuji dalam feature test.
- Create tanpa/satu/banyak varian, update POST spoofing, image baru/image lama, tambah/hapus varian, validasi harga negatif, cascade delete, dan rollback transaksi: diuji dalam feature test.

## Batasan dan kompatibilitas

- SKU tidak digunakan pada form, request, maupun penyimpanan varian. Kolom nullable pada migration tetap dipertahankan agar kompatibel dengan database yang sudah menjalankannya.

- Belum melakukan pengujian interaktif browser end-to-end atau pengujian di server production/MySQL. Test HTTP Laravel tidak mereplikasi parsing multipart mentah oleh web server.
- price_per_unit dan stock tetap ada. Menghapus semua varian mengaktifkan kembali nilai legacy tersebut.
- ID varian berubah setiap update. Jangan menghubungkan varian ke order permanen sebelum strategi sinkronisasi diganti ke updateOrCreate berbasis ID.
- Keranjang adalah state sisi browser, bukan reservasi stok server.
- Seperti perilaku sebelumnya, file image lama tidak otomatis dihapus. Transaksi database tidak mencakup filesystem; kegagalan database setelah upload dapat meninggalkan file upload yang tidak direferensikan.
- Rollback migration menghapus tabel dan data varian; kolom produk lama tetap tersedia.
