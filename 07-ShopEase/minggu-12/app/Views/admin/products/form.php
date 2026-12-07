<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
// Satu form untuk tambah & edit: $product = null (tambah) atau berisi data lama (edit)
$errors    = session('errors') ?? [];
$isEdit    = $product !== null;
$action    = $isEdit ? url_to('admin.products.update', $product['id']) : url_to('admin.products.store');
$catNow    = (string) old('category_id', $product['category_id'] ?? '');
$statusNow = old('status', $product['status'] ?? 'active');
$price     = old('price', isset($product['price']) ? (float) $product['price'] : '');
?>

<h1 class="h3 fw-bold mb-4"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk' ?></h1>

<div class="card border-0 shadow-sm" style="max-width: 860px;">
    <div class="card-body p-4">
        <!-- enctype multipart: wajib agar file gambar ikut terkirim -->
        <form action="<?= $action ?>" method="post" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="name" class="form-label">Nama Produk</label>
                    <input type="text" name="name" id="name" value="<?= esc(old('name', $product['name'] ?? ''), 'attr') ?>"
                           class="form-control <?= isset($errors['name']) || isset($errors['slug']) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= esc($errors['name'] ?? $errors['slug'] ?? '') ?></div>
                </div>

                <div class="col-md-4">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select name="category_id" id="category_id" class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>">
                        <option value="">-- Pilih --</option>
                        <?php foreach ($categories as $k): ?>
                            <option value="<?= (int) $k['id'] ?>" <?= $catNow === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= esc($errors['category_id'] ?? '') ?></div>
                </div>

                <div class="col-md-4">
                    <label for="price" class="form-label">Harga (Rp)</label>
                    <input type="number" name="price" id="price" min="0" step="1" value="<?= esc((string) $price, 'attr') ?>"
                           class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" placeholder="Contoh: 299000">
                    <div class="invalid-feedback"><?= esc($errors['price'] ?? '') ?></div>
                </div>

                <div class="col-md-4">
                    <label for="stock" class="form-label">Stok</label>
                    <input type="number" name="stock" id="stock" min="0" step="1" value="<?= esc((string) old('stock', $product['stock'] ?? ''), 'attr') ?>"
                           class="form-control <?= isset($errors['stock']) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= esc($errors['stock'] ?? '') ?></div>
                </div>

                <div class="col-md-4">
                    <label class="form-label d-block">Status</label>
                    <div class="btn-group w-100" role="group" aria-label="Status produk">
                        <input type="radio" class="btn-check" name="status" id="status-active" value="active" <?= $statusNow === 'active' ? 'checked' : '' ?>>
                        <label class="btn btn-outline-success" for="status-active">Aktif</label>
                        <input type="radio" class="btn-check" name="status" id="status-inactive" value="inactive" <?= $statusNow === 'inactive' ? 'checked' : '' ?>>
                        <label class="btn btn-outline-secondary" for="status-inactive">Nonaktif</label>
                    </div>
                    <div class="form-text">Produk nonaktif tidak tampil di toko.</div>
                </div>

                <div class="col-12">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" id="description" rows="4"
                              class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
                    <div class="invalid-feedback"><?= esc($errors['description'] ?? '') ?></div>
                </div>

                <div class="col-12">
                    <label for="image" class="form-label">Gambar Produk</label>

                    <?php if ($isEdit && ! empty($product['image'])): ?>
                        <!-- Saat edit: tampilkan gambar yang sekarang -->
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <img src="<?= base_url('uploads/products/' . esc($product['image'], 'url')) ?>" alt="Gambar saat ini" class="admin-thumb admin-thumb-lg">
                            <div>
                                <div class="small text-muted">Gambar saat ini. Pilih file baru untuk menggantinya.</div>
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1">
                                    <label class="form-check-label small text-danger" for="remove_image">Hapus gambar ini</label>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp"
                           class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= esc($errors['image'] ?? '') ?></div>
                    <div class="form-text">Format JPG, PNG, atau WEBP, maksimal 2 MB. Boleh dikosongkan.</div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-shop"><i class="bi bi-save me-1"></i>Simpan</button>
                <a href="<?= url_to('admin.products') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
