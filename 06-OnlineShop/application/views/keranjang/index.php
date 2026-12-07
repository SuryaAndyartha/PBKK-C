<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('templates/header'); ?>

<div class="container py-5">
	<h1 class="h3 mb-4">Keranjang Belanja</h1>

	<!-- Pesan sukses / peringatan -->
	<?php if ($this->session->flashdata('pesan')): ?>
		<div class="alert alert-success"><?= html_escape($this->session->flashdata('pesan')) ?></div>
	<?php endif; ?>
	<?php if ($this->session->flashdata('error')): ?>
		<div class="alert alert-warning"><?= html_escape($this->session->flashdata('error')) ?></div>
	<?php endif; ?>
	<?php foreach ($peringatan as $p): ?>
		<div class="alert alert-warning"><?= html_escape($p) ?></div>
	<?php endforeach; ?>

	<?php if (empty($isi)): ?>

		<div class="alert alert-info">
			Keranjang masih kosong. <a href="<?= site_url() ?>" class="alert-link">Mulai belanja</a>
		</div>

	<?php else: ?>

		<!-- Satu form untuk mengubah jumlah semua produk sekaligus -->
		<?= form_open('keranjang/ubah') ?>
			<div class="table-responsive">
				<table class="table align-middle bg-white shadow-sm">
					<thead class="table-light">
						<tr>
							<th>Produk</th>
							<th style="width: 150px;">Harga</th>
							<th style="width: 120px;">Jumlah</th>
							<th style="width: 160px;">Subtotal</th>
							<th style="width: 90px;"></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($isi as $item): ?>
						<tr>
							<td>
								<a href="<?= site_url('produk/detail/' . $item['id']) ?>"><?= html_escape($item['name']) ?></a>
							</td>
							<td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
							<td>
								<!-- name="qty[rowid]": jumlah setiap baris dikirim sebagai daftar -->
								<input type="number" name="qty[<?= $item['rowid'] ?>]" value="<?= (int) $item['qty'] ?>"
									   min="0" class="form-control form-control-sm">
							</td>
							<td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
							<td>
								<!-- form="...": tombol ini milik form hapus kecil di bawah, bukan form jumlah -->
								<button type="submit" class="btn btn-sm btn-outline-danger"
										form="hapus-<?= $item['rowid'] ?>">Hapus</button>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
					<tfoot>
						<tr>
							<th colspan="3" class="text-end">Total (<?= (int) $this->cart->total_items() ?> barang)</th>
							<th colspan="2" class="fs-5 text-primary">Rp <?= number_format($this->cart->total(), 0, ',', '.') ?></th>
						</tr>
					</tfoot>
				</table>
			</div>

			<div class="d-flex flex-wrap gap-2 justify-content-between">
				<div class="d-flex gap-2">
					<a href="<?= site_url() ?>" class="btn btn-outline-secondary">&larr; Lanjut Belanja</a>
					<button type="submit" class="btn btn-outline-primary">Perbarui Keranjang</button>
				</div>
				<a href="<?= site_url('keranjang/checkout') ?>" class="btn btn-primary">Checkout &rarr;</a>
			</div>
		<?= form_close() ?>

		<!-- Form hapus (satu per produk), dipicu oleh tombol "Hapus" di tabel -->
		<?php foreach ($isi as $item): ?>
			<?= form_open('keranjang/hapus/' . $item['rowid'], array('id' => 'hapus-' . $item['rowid'])) ?><?= form_close() ?>
		<?php endforeach; ?>

		<p class="text-muted small mt-3">Ubah jumlah lalu klik <strong>Perbarui Keranjang</strong>. Isi 0 untuk mengeluarkan produk.</p>

	<?php endif; ?>
</div>

<?php $this->load->view('templates/footer'); ?>
