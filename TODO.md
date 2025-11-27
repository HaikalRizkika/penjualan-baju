# TODO: Add Product Photo to Product Table and Sales Management

## Information Gathered
- Produk model currently has fillable: nama, harga, stok, jenis_id. Need to add 'foto'.
- Existing migration added deskripsi, ukuran, warna to produk_models.
- Product views: index, create, edit, show need foto field.
- Sales views: penjualan/create.blade.php (product selection), penjualan/show.blade.php (detail table) need to display foto.

## Plan
1. Create migration to add 'foto' column (string, nullable) to produk_models table.
2. Update Produk model to include 'foto' in fillable array.
3. Update ProdukController to handle file upload for foto (store in storage/app/public/produk).
4. Update produk/create.blade.php to include file input for foto.
5. Update produk/edit.blade.php to include file input for foto and display current foto.
6. Update produk/index.blade.php to display foto column with image.
7. Update produk/show.blade.php to display foto.
8. Update penjualan/create.blade.php to show foto next to product name in select.
9. Update penjualan/show.blade.php to show foto in detail produk table.

## Dependent Files
- database/migrations/[new]_add_foto_to_produk_models_table.php
- app/Models/Produk.php
- app/Http/Controllers/ProdukController.php
- resources/views/produk/create.blade.php
- resources/views/produk/edit.blade.php
- resources/views/produk/index.blade.php
- resources/views/produk/show.blade.php
- resources/views/penjualan/create.blade.php
- resources/views/penjualan/show.blade.php

## Followup Steps
- Run php artisan migrate to apply migration.
- Run php artisan storage:link to link storage for public access.
- Test creating, editing, viewing products with foto.
- Test sales creation and viewing with foto display.
