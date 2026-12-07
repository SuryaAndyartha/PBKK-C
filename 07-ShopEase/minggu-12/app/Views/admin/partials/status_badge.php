<?php /** Label status produk. Data: $status ('active' / 'inactive') */ ?>
<?php if ($status === 'active'): ?>
    <span class="badge text-bg-success">Aktif</span>
<?php else: ?>
    <span class="badge text-bg-secondary">Nonaktif</span>
<?php endif; ?>
