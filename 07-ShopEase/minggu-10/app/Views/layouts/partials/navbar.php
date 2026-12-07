<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= url_to('home') ?>">
            <span class="brand-mark"><i class="bi bi-bag-check-fill"></i></span>
            <span>Shop<span class="text-shop">Ease</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
                aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            <!-- url_is() mengecek URL yang sedang dibuka, untuk menandai menu aktif -->
            <ul class="navbar-nav ms-auto gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link <?= url_is('/') ? 'active' : '' ?>" href="<?= url_to('home') ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (url_is('catalog*') || url_is('product*')) ? 'active' : '' ?>" href="<?= url_to('catalog') ?>">Katalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('about') ? 'active' : '' ?>" href="<?= url_to('about') ?>">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('contact') ? 'active' : '' ?>" href="<?= url_to('contact') ?>">Kontak</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
