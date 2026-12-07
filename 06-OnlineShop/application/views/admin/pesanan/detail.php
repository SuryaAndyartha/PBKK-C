<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('admin/templates/header'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
	<h1 class="h3 mb-0 text-gray-800">Pesanan #<?= (int) $pesanan->id ?></h1>
	<a href="<?= site_url('admin/pesanan') ?>" class="btn btn-secondary btn-sm">
		<i class="fas fa-arrow-left fa-sm"></i> Kembali
	</a>
</div>

<?php if ($this->session->flashdata('pesan')): ?>
	<div class="alert alert-success alert-dismissible fade show" role="alert">
		<?= html_escape($this->session->flashdata('pesan')) ?>
		<button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
			<span aria-hidden="true">&times;</span>
		</button>
	</div>
<?php endif; ?>

<div class="row">

	<!-- Kiri: data pembeli + ubah status -->
	<div class="col-lg-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3">
				<h6 class="m-0 font-weight-bold text-primary">Data Pembeli</h6>
			</div>
			<div class="card-body">
				<p class="mb-1 text-muted small">Nama</p>
				<p><?= html_escape($pesanan->nama_pembeli) ?></p>
				<p class="mb-1 text-muted small">No. HP</p>
				<p><?= html_escape($pesanan->no_hp) ?></p>
				<p class="mb-1 text-muted small">Alamat</p>
				<p><?= nl2br(html_escape($pesanan->alamat)) ?></p>
				<p class="mb-1 text-muted small">Tanggal Pesan</p>
				<p class="mb-0"><?= date('d-m-Y H:i', strtotime($pesanan->tanggal)) ?> WIB</p>
			</div>
		</div>

		<div class="card shadow mb-4">
			<div class="card-header py-3">
				<h6 class="m-0 font-weight-bold text-primary">Status Pesanan</h6>
			</div>
			<div class="card-body">
				<?= form_open('admin/pesanan/status/' . $pesanan->id) ?>
					<div class="form-group">
						<select name="status" class="form-control">
							<?php foreach ($daftar_status as $s): ?>
								<option value="<?= html_escape($s) ?>" <?= $s === $pesanan->status ? 'selected' : '' ?>><?= html_escape($s) ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<button type="submit" class="btn btn-primary btn-block">
						<i class="fas fa-save"></i> Simpan Status
					</button>
				<?= form_close() ?>
			</div>
		</div>
	</div>

	<!-- Kanan: isi pesanan -->
	<div class="col-lg-8">
		<div class="card shadow mb-4">
			<div class="card-header py-3">
				<h6 class="m-0 font-weight-bold text-primary">Isi Pesanan</h6>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-bordered mb-0">
						<thead class="thead-light">
							<tr>
								<th>Produk</th>
								<th class="text-right" style="width: 140px;">Harga</th>
								<th class="text-center" style="width: 90px;">Jumlah</th>
								<th class="text-right" style="width: 150px;">Subtotal</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($detail as $d): ?>
							<tr>
								<td><?= html_escape($d->nama_produk) ?></td>
								<td class="text-right">Rp <?= number_format($d->harga, 0, ',', '.') ?></td>
								<td class="text-center"><?= (int) $d->qty ?></td>
								<td class="text-right">Rp <?= number_format($d->subtotal, 0, ',', '.') ?></td>
							</tr>
							<?php endforeach; ?>
						</tbody>
						<tfoot>
							<tr>
								<th colspan="3" class="text-right">Total</th>
								<th class="text-right text-primary">Rp <?= number_format($pesanan->total, 0, ',', '.') ?></th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>

</div>

<?php $this->load->view('admin/templates/footer'); ?>
