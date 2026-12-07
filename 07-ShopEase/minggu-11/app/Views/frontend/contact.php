<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $errors = session('errors') ?? []; ?>

<section class="container py-5">
    <div class="text-center mb-5">
        <h1 class="h2 fw-bold">Hubungi Kami</h1>
        <p class="text-muted mb-0">Punya pertanyaan tentang produk atau pesanan? Kirimkan pesan melalui form di bawah.</p>
    </div>

    <div class="row g-4">
        <!-- Informasi kontak -->
        <div class="col-lg-4">
            <div class="contact-info mb-3">
                <i class="bi bi-geo-alt"></i>
                <div><div class="fw-semibold">Alamat</div><div class="text-muted small">Jl. Contoh No. 10, Surabaya</div></div>
            </div>
            <div class="contact-info mb-3">
                <i class="bi bi-envelope"></i>
                <div><div class="fw-semibold">Email</div><div class="text-muted small">halo@shopease.example</div></div>
            </div>
            <div class="contact-info">
                <i class="bi bi-clock"></i>
                <div><div class="fw-semibold">Jam Layanan</div><div class="text-muted small">Senin–Sabtu, 08.00–20.00 WIB</div></div>
            </div>
        </div>

        <!-- Form kontak -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <?php if (session('success')): ?>
                        <div class="alert alert-success"><i class="bi bi-check-circle me-1"></i><?= esc(session('success')) ?></div>
                    <?php endif; ?>

                    <form action="<?= url_to('contact.send') ?>" method="post" novalidate>
                        <!-- Token CSRF: wajib karena filter csrf aktif -->
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" name="name" id="name" value="<?= esc(old('name'), 'attr') ?>"
                                   class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>">
                            <div class="invalid-feedback"><?= esc($errors['name'] ?? '') ?></div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" value="<?= esc(old('email'), 'attr') ?>"
                                   class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>">
                            <div class="invalid-feedback"><?= esc($errors['email'] ?? '') ?></div>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Pesan</label>
                            <textarea name="message" id="message" rows="5"
                                      class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>"><?= esc(old('message')) ?></textarea>
                            <div class="invalid-feedback"><?= esc($errors['message'] ?? '') ?></div>
                        </div>

                        <button type="submit" class="btn btn-shop"><i class="bi bi-send me-1"></i> Kirim Pesan</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
