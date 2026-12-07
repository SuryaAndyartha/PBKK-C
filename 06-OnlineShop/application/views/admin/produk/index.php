<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('admin/templates/header'); ?>

<!-- Judul halaman + tombol tambah -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
	<h1 class="h3 mb-0 text-gray-800">Produk</h1>
	<a href="<?= site_url('admin/produk/tambah') ?>" class="btn btn-primary btn-sm shadow-sm">
		<i class="fas fa-plus fa-sm"></i> Tambah Produk
	</a>
</div>

<!-- Pesan sukses (flashdata): hanya tampil sekali setelah tambah/edit/hapus -->
<?php if ($this->session->flashdata('pesan')): ?>
	<div class="alert alert-success alert-dismissible fade show" role="alert">
		<?= html_escape($this->session->flashdata('pesan')) ?>
		<button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
			<span aria-hidden="true">&times;</span>
		</button>
	</div>
<?php endif; ?>

<!-- Tabel daftar produk -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-primary">Daftar Produk</h6>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered table-hover mb-0">
				<thead class="thead-light">
					<tr>
						<th style="width: 60px;">No</th>
						<th style="width: 90px;">Gambar</th>
						<th>Nama</th>
						<th style="width: 150px;">Harga</th>
						<th style="width: 110px;">Stok</th>
						<th style="width: 170px;">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($produk)): ?>
						<tr>
							<td colspan="6" class="text-center text-muted">Belum ada produk.</td>
						</tr>
					<?php else: ?>
						<?php $no = 1; foreach ($produk as $p): ?>
						<tr>
							<td><?= $no++ ?></td>
							<td>
								<?php if ($p->gambar): ?>
									<img src="<?= base_url('assets/uploads/produk/' . html_escape($p->gambar)) ?>"
										 alt="" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
								<?php else: ?>
									<span class="text-muted small">-</span>
								<?php endif; ?>
							</td>
							<td><?= html_escape($p->nama) ?></td>
							<td>Rp <?= number_format($p->harga, 0, ',', '.') ?></td>
							<td>
								<?php if ($p->stok > 0): ?>
									<?= (int) $p->stok ?>
								<?php else: ?>
									<span class="badge badge-danger">Habis</span>
								<?php endif; ?>
							</td>
							<td>
								<a href="<?= site_url('admin/produk/edit/' . $p->id) ?>" class="btn btn-warning btn-sm">
									<i class="fas fa-edit"></i> Edit
								</a>

								<!-- Hapus memakai form POST + konfirmasi, bukan link biasa -->
								<?= form_open('admin/produk/hapus/' . $p->id, array(
									'class'    => 'd-inline',
									'onsubmit' => "return confirm('Yakin ingin menghapus produk ini?');"
								)) ?>
									<button type="submit" class="btn btn-danger btn-sm">
										<i class="fas fa-trash"></i> Hapus
									</button>
								<?= form_close() ?>
							</td>
						</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<?php $this->load->view('admin/templates/footer'); ?>
