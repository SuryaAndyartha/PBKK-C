<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('admin/templates/header'); ?>

<?php
// Warna label untuk setiap status
$warna_status = array('Baru' => 'warning', 'Diproses' => 'info', 'Selesai' => 'success');
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
	<h1 class="h3 mb-0 text-gray-800">Pesanan</h1>
</div>

<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-primary">Daftar Pesanan</h6>
	</div>
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-bordered table-hover mb-0">
				<thead class="thead-light">
					<tr>
						<th style="width: 110px;">No. Pesanan</th>
						<th style="width: 150px;">Tanggal</th>
						<th>Pembeli</th>
						<th style="width: 150px;">Total</th>
						<th style="width: 110px;">Status</th>
						<th style="width: 100px;">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($pesanan)): ?>
						<tr>
							<td colspan="6" class="text-center text-muted">Belum ada pesanan.</td>
						</tr>
					<?php else: ?>
						<?php foreach ($pesanan as $p): ?>
						<tr>
							<td>#<?= (int) $p->id ?></td>
							<td><?= date('d-m-Y H:i', strtotime($p->tanggal)) ?></td>
							<td><?= html_escape($p->nama_pembeli) ?></td>
							<td>Rp <?= number_format($p->total, 0, ',', '.') ?></td>
							<td>
								<span class="badge badge-<?= isset($warna_status[$p->status]) ? $warna_status[$p->status] : 'secondary' ?>">
									<?= html_escape($p->status) ?>
								</span>
							</td>
							<td>
								<a href="<?= site_url('admin/pesanan/detail/' . $p->id) ?>" class="btn btn-primary btn-sm">
									<i class="fas fa-eye"></i> Detail
								</a>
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
