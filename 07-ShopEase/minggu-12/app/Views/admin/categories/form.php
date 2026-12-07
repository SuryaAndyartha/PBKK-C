<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
// Satu form untuk tambah & edit: $category = null (tambah) atau berisi data lama (edit)
$errors   = session('errors') ?? [];
$isEdit   = $category !== null;
$action   = $isEdit ? url_to('admin.categories.update', $category['id']) : url_to('admin.categories.store');
$iconNow  = old('icon', $category['icon'] ?? 'bi-tag');
?>

<h1 class="h3 fw-bold mb-4"><?= $isEdit ? 'Edit Kategori' : 'Tambah Kategori' ?></h1>

<div class="card border-0 shadow-sm" style="max-width: 760px;">
    <div class="card-body p-4">
        <form action="<?= $action ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="name" class="form-label">Nama Kategori</label>
                <input type="text" name="name" id="name" value="<?= esc(old('name', $category['name'] ?? ''), 'attr') ?>"
                       class="form-control <?= isset($errors['name']) || isset($errors['slug']) ? 'is-invalid' : '' ?>">
                <div class="invalid-feedback"><?= esc($errors['name'] ?? $errors['slug'] ?? '') ?></div>
                <div class="form-text">Slug (nama di URL) dibuat otomatis dari nama.</div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" id="description" rows="3"
                          class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= esc(old('description', $category['description'] ?? '')) ?></textarea>
                <div class="invalid-feedback"><?= esc($errors['description'] ?? '') ?></div>
            </div>

            <div class="mb-4">
                <label class="form-label d-block">Ikon</label>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($iconOptions as $icon => $label): ?>
                        <input type="radio" class="btn-check" name="icon" id="icon-<?= esc($icon, 'attr') ?>" value="<?= esc($icon, 'attr') ?>"
                               <?= $iconNow === $icon ? 'checked' : '' ?>>
                        <label class="btn btn-outline-shop icon-option" for="icon-<?= esc($icon, 'attr') ?>" title="<?= esc($label, 'attr') ?>">
                            <i class="bi <?= esc($icon, 'attr') ?>"></i><span class="small d-block"><?= esc($label) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['icon'])): ?>
                    <div class="text-danger small mt-1"><?= esc($errors['icon']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-shop"><i class="bi bi-save me-1"></i>Simpan</button>
            <a href="<?= url_to('admin.categories') ?>" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
