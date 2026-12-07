<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Satpam halaman admin.
 * Dipasang pada grup route 'admin' di app/Config/Routes.php,
 * sehingga dijalankan SEBELUM controller admin mana pun.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Belum login atau bukan admin -> ke halaman login
        if (! $session->get('logged_in') || $session->get('role') !== 'admin') {
            return redirect()->to(url_to('login'))
                ->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada proses setelah controller
    }
}
