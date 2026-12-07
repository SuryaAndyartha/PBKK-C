<?php

/**
 * Helper kecil ShopEase. Dimuat otomatis lewat BaseController ($helpers).
 */

if (! function_exists('rupiah')) {
    /**
     * Format angka menjadi rupiah, misalnya 299000 -> "Rp 299.000".
     */
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}
