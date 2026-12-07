<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('admin/templates/header'); ?>

<!-- Satu form dipakai untuk dua keperluan:
     - Tambah: $produk = NULL, semua kolom kosong
     - Edit  : $produk berisi data lama, kolom terisi -->

<div class="d-sm-flex align-items-center justify-content-between mb-4">
	<h1 class="h3 mb-0 text-gray-800"><?= html_escape($judul) ?></h1>
</div>

<div class="card shadow mb-4">
	<div class="card-body">

		<!-- form_open_multipart: form yang bisa mengirim file -->
		<?= form_open_multipart($aksi) ?>

			<!-- Nama produk -->
			<div class="form-group">
				<label for="nama">Nama Produk</label>
				<input type="text" name="nama" id="nama"
					   class="form-control <?= form_error('nama') ? 'is-invalid' : '' ?>"
					   value="<?= set_value('nama', $produk ? $produk->nama : '') ?>">
				<?= form_error('nama', '<div class="invalid-feedback">', '</div>') ?>
			</div>

			<div class="form-row">
				<!-- Harga -->
				<div class="form-group col-md-6">
					<label for="harga">Harga (Rp)</label>
					<input type="number" name="harga" id="harga"
						   class="form-control <?= form_error('harga') ? 'is-invalid' : '' ?>"
						   value="<?= set_value('harga', $produk ? $produk->harga : '') ?>"
						   placeholder="Contoh: 75000">
					<?= form_error('harga', '<div class="invalid-feedback">', '</div>') ?>
				</div>

				<!-- Stok -->
				<div class="form-group col-md-6">
					<label for="stok">Stok</label>
					<input type="number" name="stok" id="stok"
						   class="form-control <?= form_error('stok') ? 'is-invalid' : '' ?>"
						   value="<?= set_value('stok', $produk ? $produk->stok : '') ?>">
					<?= form_error('stok', '<div class="invalid-feedback">', '</div>') ?>
				</div>
			</div>

			<!-- Deskripsi -->
			<div class="form-group">
				<label for="deskripsi">Deskripsi</label>
				<textarea name="deskripsi" id="deskripsi" rows="4"
						  class="form-control"><?= set_value('deskripsi', $produk ? $produk->deskripsi : '') ?></textarea>
			</div>

			<!-- Gambar produk -->
			<div class="form-group">
				<label for="gambar">Gambar Produk</label>

				<?php if ($produk && $produk->gambar): ?>
					<!-- Saat edit: tampilkan gambar yang sekarang -->
					<div class="mb-2">
						<img src="<?= base_url('assets/uploads/produk/' . html_escape($produk->gambar)) ?>"
							 alt="Gambar saat ini" class="img-thumbnail" style="max-height: 150px;">
						<small class="form-text text-muted">Gambar saat ini. Pilih file baru jika ingin menggantinya.</small>
						<div class="custom-control custom-checkbox mt-1">
							<input type="checkbox" class="custom-control-input" name="hapus_gambar" id="hapus_gambar" value="1" <?= set_checkbox('hapus_gambar', '1') ?>>
							<label class="custom-control-label text-danger small" for="hapus_gambar">Hapus gambar ini</label>
						</div>
					</div>
				<?php endif; ?>

				<input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png"
					   class="form-control-file <?= $error_upload ? 'is-invalid' : '' ?>">
				<?php if ($error_upload): ?>
					<div class="invalid-feedback"><?= html_escape($error_upload) ?></div>
				<?php endif; ?>
				<small class="form-text text-muted">Format JPG atau PNG, maksimal 2 MB. Boleh dikosongkan.</small>
			</div>

			<button type="submit" class="btn btn-primary">
				<i class="fas fa-save"></i> Simpan
			</button>
			<a href="<?= site_url('admin/produk') ?>" class="btn btn-secondary">Batal</a>

		<?= form_close() ?>

	</div>
</div>

<?php $this->load->view('admin/templates/footer'); ?>
