<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

/**
 * Halaman informasi.
 *   GET  /about     -> tentang ShopEase
 *   GET  /contact   -> form kontak
 *   POST /contact   -> proses form kontak
 */
class PageController extends BaseController
{
    public function about()
    {
        return view('frontend/about', [
            'title'         => 'Tentang Kami - ShopEase',
            'totalProducts' => (new ProductModel())->countActive(),
            'totalCategory' => (new CategoryModel())->countAllResults(),
        ]);
    }

    public function contact()
    {
        return view('frontend/contact', [
            'title' => 'Hubungi Kami - ShopEase',
        ]);
    }

    public function sendContact()
    {
        $rules = [
            'name'    => 'required|max_length[100]',
            'email'   => 'required|valid_email',
            'message' => 'required|min_length[10]',
        ];

        $messages = [
            'name'    => ['required' => 'Nama wajib diisi.', 'max_length' => 'Nama maksimal 100 karakter.'],
            'email'   => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.'],
            'message' => ['required' => 'Pesan wajib diisi.', 'min_length' => 'Pesan minimal 10 karakter.'],
        ];

        // Isi form salah -> kembali ke form dengan pesan error & isian lama
        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Minggu 10 belum memakai database, jadi pesan belum disimpan.
        $nama = $this->request->getPost('name');

        return redirect()->to(url_to('contact'))
            ->with('success', 'Terima kasih, ' . $nama . '! Pesanmu sudah kami terima.');
    }
}
