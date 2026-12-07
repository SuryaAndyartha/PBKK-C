<?php

namespace App\Libraries;

/**
 * DATA SEMENTARA untuk Minggu 10.
 *
 * Minggu ini fokus pada routing, controller, dan view, jadi data kategori
 * dan produk ditulis sebagai array. Pada Minggu 11 kelas ini digantikan
 * oleh Model (CategoryModel & ProductModel) yang membaca database db_shopease.
 *
 * Nama kolom sengaja dibuat sama dengan rancangan tabel di PRD
 * (name, slug, price, stock, ...) agar view tidak perlu diubah nanti.
 */
class Katalog
{
    private array $kategori = [
        ['slug' => 'elektronik', 'name' => 'Elektronik', 'icon' => 'bi-headphones', 'description' => 'Gadget dan perangkat pendukung aktivitas harian.'],
        ['slug' => 'fashion', 'name' => 'Fashion', 'icon' => 'bi-bag', 'description' => 'Tas, sepatu, dan gaya kasual untuk sehari-hari.'],
        ['slug' => 'aksesoris', 'name' => 'Aksesoris', 'icon' => 'bi-watch', 'description' => 'Pelengkap penampilan yang praktis.'],
        ['slug' => 'rumah-dapur', 'name' => 'Rumah & Dapur', 'icon' => 'bi-house-heart', 'description' => 'Perlengkapan rumah yang fungsional.'],
    ];

    private array $produk = [
        ['slug' => 'wireless-headphone', 'category' => 'elektronik', 'name' => 'Wireless Headphone', 'icon' => 'bi-headphones', 'price' => 299000, 'stock' => 20, 'sold' => 152, 'created_at' => '2026-11-02', 'description' => 'Headphone Bluetooth dengan baterai tahan hingga 30 jam dan bantalan telinga yang empuk.'],
        ['slug' => 'smart-watch', 'category' => 'elektronik', 'name' => 'Smart Watch', 'icon' => 'bi-smartwatch', 'price' => 450000, 'stock' => 10, 'sold' => 98, 'created_at' => '2026-11-20', 'description' => 'Jam tangan pintar untuk memantau langkah, detak jantung, dan notifikasi ponsel.'],
        ['slug' => 'speaker-bluetooth-mini', 'category' => 'elektronik', 'name' => 'Speaker Bluetooth Mini', 'icon' => 'bi-speaker', 'price' => 189000, 'stock' => 25, 'sold' => 210, 'created_at' => '2026-10-15', 'description' => 'Speaker portabel tahan cipratan air dengan suara jernih untuk di mana saja.'],
        ['slug' => 'keyboard-mekanikal', 'category' => 'elektronik', 'name' => 'Keyboard Mekanikal', 'icon' => 'bi-keyboard', 'price' => 520000, 'stock' => 8, 'sold' => 45, 'created_at' => '2026-12-01', 'description' => 'Keyboard mekanikal 75% dengan switch yang nyaman untuk mengetik dan bermain gim.'],
        ['slug' => 'sneakers-casual', 'category' => 'fashion', 'name' => 'Sneakers Casual', 'icon' => 'bi-bag-heart', 'price' => 350000, 'stock' => 15, 'sold' => 130, 'created_at' => '2026-11-10', 'description' => 'Sepatu kasual ringan dengan sol empuk, cocok untuk kuliah maupun jalan santai.'],
        ['slug' => 'ransel-kanvas', 'category' => 'fashion', 'name' => 'Ransel Kanvas', 'icon' => 'bi-backpack', 'price' => 220000, 'stock' => 12, 'sold' => 87, 'created_at' => '2026-11-25', 'description' => 'Ransel kanvas dengan slot laptop 14 inci dan banyak kantong.'],
        ['slug' => 'kacamata-hitam', 'category' => 'fashion', 'name' => 'Kacamata Hitam', 'icon' => 'bi-sunglasses', 'price' => 125000, 'stock' => 30, 'sold' => 64, 'created_at' => '2026-09-28', 'description' => 'Kacamata hitam dengan lensa UV400 dan bingkai ringan.'],
        ['slug' => 'tas-selempang', 'category' => 'fashion', 'name' => 'Tas Selempang', 'icon' => 'bi-handbag', 'price' => 175000, 'stock' => 0, 'sold' => 51, 'created_at' => '2026-10-05', 'description' => 'Tas selempang ringkas untuk membawa barang-barang penting.'],
        ['slug' => 'jam-tangan-analog', 'category' => 'aksesoris', 'name' => 'Jam Tangan Analog', 'icon' => 'bi-watch', 'price' => 275000, 'stock' => 9, 'sold' => 40, 'created_at' => '2026-11-30', 'description' => 'Jam tangan analog bergaya klasik dengan tali kulit sintetis.'],
        ['slug' => 'dompet-kulit', 'category' => 'aksesoris', 'name' => 'Dompet Kulit', 'icon' => 'bi-wallet2', 'price' => 150000, 'stock' => 18, 'sold' => 77, 'created_at' => '2026-10-20', 'description' => 'Dompet lipat dari kulit dengan banyak slot kartu.'],
        ['slug' => 'payung-lipat', 'category' => 'aksesoris', 'name' => 'Payung Lipat', 'icon' => 'bi-umbrella', 'price' => 65000, 'stock' => 40, 'sold' => 120, 'created_at' => '2026-09-15', 'description' => 'Payung lipat otomatis yang muat di dalam tas.'],
        ['slug' => 'gelang-manik', 'category' => 'aksesoris', 'name' => 'Gelang Manik', 'icon' => 'bi-gem', 'price' => 45000, 'stock' => 35, 'sold' => 58, 'created_at' => '2026-12-03', 'description' => 'Gelang manik buatan tangan dengan pilihan warna lembut.'],
        ['slug' => 'tumbler-stainless', 'category' => 'rumah-dapur', 'name' => 'Tumbler Stainless', 'icon' => 'bi-cup-hot', 'price' => 89000, 'stock' => 50, 'sold' => 230, 'created_at' => '2026-10-10', 'description' => 'Tumbler stainless 500 ml yang menjaga minuman tetap panas atau dingin.'],
        ['slug' => 'lampu-meja-led', 'category' => 'rumah-dapur', 'name' => 'Lampu Meja LED', 'icon' => 'bi-lamp', 'price' => 159000, 'stock' => 14, 'sold' => 33, 'created_at' => '2026-11-15', 'description' => 'Lampu meja LED dengan tiga tingkat kecerahan untuk belajar.'],
        ['slug' => 'keranjang-anyaman', 'category' => 'rumah-dapur', 'name' => 'Keranjang Anyaman', 'icon' => 'bi-basket', 'price' => 99000, 'stock' => 20, 'sold' => 28, 'created_at' => '2026-09-20', 'description' => 'Keranjang anyaman serbaguna untuk merapikan barang di rumah.'],
    ];

    // Semua kategori
    public function categories(): array
    {
        return $this->kategori;
    }

    // Satu kategori berdasarkan slug (null jika tidak ada)
    public function findCategory(string $slug): ?array
    {
        foreach ($this->kategori as $k) {
            if ($k['slug'] === $slug) {
                return $k;
            }
        }

        return null;
    }

    // Semua produk (ditambah nama kategori, seperti hasil JOIN nanti)
    public function products(?string $categorySlug = null): array
    {
        $hasil = [];

        foreach ($this->produk as $p) {
            if ($categorySlug !== null && $p['category'] !== $categorySlug) {
                continue;
            }
            $kategori             = $this->findCategory($p['category']);
            $p['category_name']   = $kategori['name'];
            $hasil[]              = $p;
        }

        return $hasil;
    }

    // Satu produk berdasarkan slug (null jika tidak ada)
    public function findProduct(string $slug): ?array
    {
        foreach ($this->products() as $p) {
            if ($p['slug'] === $slug) {
                return $p;
            }
        }

        return null;
    }

    // Produk terbaru (berdasarkan tanggal ditambahkan)
    public function latest(int $jumlah = 4): array
    {
        $produk = $this->products();
        usort($produk, static fn ($a, $b) => strcmp($b['created_at'], $a['created_at']));

        return array_slice($produk, 0, $jumlah);
    }

    // Produk terlaris (berdasarkan jumlah terjual)
    public function bestSellers(int $jumlah = 4): array
    {
        $produk = $this->products();
        usort($produk, static fn ($a, $b) => $b['sold'] <=> $a['sold']);

        return array_slice($produk, 0, $jumlah);
    }

    // Produk lain dari kategori yang sama
    public function related(array $produk, int $jumlah = 4): array
    {
        $lain = array_filter(
            $this->products($produk['category']),
            static fn ($p) => $p['slug'] !== $produk['slug']
        );

        return array_slice(array_values($lain), 0, $jumlah);
    }
}
