<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('templates/header'); ?>

<div class="container py-5">
	<h1 class="h3 mb-4">Checkout</h1>

	<?php if ($error): ?>
		<div class="alert alert-danger"><?= html_escape($error) ?></div>
	<?php endif; ?>

	<div class="row g-4">

		<!-- Kiri: data pembeli -->
		<div class="col-lg-7">
			<div class="card shadow-sm">
				<div class="card-body">
					<h2 class="h5 mb-3">Data Pembeli</h2>

					<?= form_open('keranjang/checkout') ?>

						<div class="mb-3">
							<label for="nama_pembeli" class="form-label">Nama</label>
							<input type="text" name="nama_pembeli" id="nama_pembeli"
								   class="form-control <?= form_error('nama_pembeli') ? 'is-invalid' : '' ?>"
								   value="<?= set_value('nama_pembeli') ?>">
							<?= form_error('nama_pembeli', '<div class="invalid-feedback">', '</div>') ?>
						</div>

						<div class="mb-3">
							<label for="no_hp" class="form-label">No. HP</label>
							<input type="tel" name="no_hp" id="no_hp" placeholder="Contoh: 081234567890"
								   class="form-control <?= form_error('no_hp') ? 'is-invalid' : '' ?>"
								   value="<?= set_value('no_hp') ?>">
							<?= form_error('no_hp', '<div class="invalid-feedback">', '</div>') ?>
						</div>

						<div class="mb-3">
							<label for="alamat" class="form-label">Alamat Pengiriman</label>
							<textarea name="alamat" id="alamat" rows="3"
									  class="form-control <?= form_error('alamat') ? 'is-invalid' : '' ?>"><?= set_value('alamat') ?></textarea>
							<?= form_error('alamat', '<div class="invalid-feedback">', '</div>') ?>
						</div>

						<div class="d-flex justify-content-between">
							<a href="<?= site_url('keranjang') ?>" class="btn btn-outline-secondary">&larr; Kembali ke Keranjang</a>
							<button type="submit" class="btn btn-primary">Buat Pesanan</button>
						</div>

					<?= form_close() ?>
				</div>
			</div>
		</div>

		<!-- Kanan: ringkasan belanja -->
		<div class="col-lg-5">
			<div class="card shadow-sm">
				<div class="card-body">
					<h2 class="h5 mb-3">Ringkasan Pesanan</h2>
					<ul class="list-group list-group-flush mb-3">
						<?php foreach ($isi as $item): ?>
						<li class="list-group-item d-flex justify-content-between px-0">
							<span><?= html_escape($item['name']) ?> &times; <?= (int) $item['qty'] ?></span>
							<span>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
						</li>
						<?php endforeach; ?>
					</ul>
					<div class="d-flex justify-content-between fw-bold fs-5">
						<span>Total</span>
						<span class="text-primary">Rp <?= number_format($this->cart->total(), 0, ',', '.') ?></span>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

<?php $this->load->view('templates/footer'); ?>
