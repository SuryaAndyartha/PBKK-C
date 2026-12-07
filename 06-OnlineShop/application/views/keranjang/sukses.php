<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('templates/header'); ?>

<div class="container py-5" style="max-width: 760px;">

	<div class="text-center mb-4">
		<h1 class="h3 text-success">Pesanan Berhasil Dibuat</h1>
		<p class="text-muted mb-0">Terima kasih! Simpan nomor pesanan berikut.</p>
	</div>

	<!-- Nota pesanan -->
	<div class="card shadow-sm">
		<div class="card-body">
			<div class="d-flex justify-content-between flex-wrap mb-3">
				<div>
					<div class="text-muted small">Nomor Pesanan</div>
					<div class="fs-4 fw-bold">#<?= (int) $pesanan->id ?></div>
				</div>
				<div class="text-end">
					<div class="text-muted small">Tanggal</div>
					<div><?= date('d-m-Y H:i', strtotime($pesanan->tanggal)) ?> WIB</div>
					<span class="badge text-bg-warning"><?= html_escape($pesanan->status) ?></span>
				</div>
			</div>

			<div class="mb-3">
				<div class="text-muted small">Dikirim kepada</div>
				<div class="fw-semibold"><?= html_escape($pesanan->nama_pembeli) ?> (<?= html_escape($pesanan->no_hp) ?>)</div>
				<div><?= nl2br(html_escape($pesanan->alamat)) ?></div>
			</div>

			<table class="table mb-0">
				<thead class="table-light">
					<tr>
						<th>Produk</th>
						<th class="text-end">Harga</th>
						<th class="text-center">Jumlah</th>
						<th class="text-end">Subtotal</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($detail as $d): ?>
					<tr>
						<td><?= html_escape($d->nama_produk) ?></td>
						<td class="text-end">Rp <?= number_format($d->harga, 0, ',', '.') ?></td>
						<td class="text-center"><?= (int) $d->qty ?></td>
						<td class="text-end">Rp <?= number_format($d->subtotal, 0, ',', '.') ?></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
				<tfoot>
					<tr>
						<th colspan="3" class="text-end">Total</th>
						<th class="text-end text-primary fs-5">Rp <?= number_format($pesanan->total, 0, ',', '.') ?></th>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>

	<div class="text-center mt-4">
		<a href="<?= site_url() ?>" class="btn btn-primary">Kembali ke Beranda</a>
	</div>

</div>

<?php $this->load->view('templates/footer'); ?>
