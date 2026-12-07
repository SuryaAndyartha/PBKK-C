<footer class="footer-shop mt-5 pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="fw-bold fs-5 text-white mb-2">Shop<span class="text-shop-light">Ease</span></div>
                <p class="mb-0">Toko online untuk berbagai kebutuhan harian. Belanja mudah, aman, dan cepat dari mana saja.</p>
            </div>
            <div class="col-6 col-lg-3">
                <div class="fw-semibold text-white mb-2">Jelajahi</div>
                <ul class="list-unstyled mb-0">
                    <li><a href="<?= url_to('home') ?>">Beranda</a></li>
                    <li><a href="<?= url_to('catalog') ?>">Katalog</a></li>
                    <li><a href="<?= url_to('about') ?>">Tentang Kami</a></li>
                    <li><a href="<?= url_to('contact') ?>">Kontak</a></li>
                    <li><a href="<?= url_to('login') ?>">Login Admin</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <div class="fw-semibold text-white mb-2">Hubungi Kami</div>
                <ul class="list-unstyled mb-0">
                    <li><i class="bi bi-geo-alt me-2"></i>Surabaya, Jawa Timur</li>
                    <li><i class="bi bi-envelope me-2"></i>halo@shopease.example</li>
                    <li><i class="bi bi-clock me-2"></i>Senin–Sabtu, 08.00–20.00 WIB</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="small text-center">&copy; <?= date('Y') ?> ShopEase &middot; Tugas PBKK dengan CodeIgniter 4</div>
    </div>
</footer>
