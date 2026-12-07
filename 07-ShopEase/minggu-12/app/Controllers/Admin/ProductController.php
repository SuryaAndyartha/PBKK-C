<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * CRUD produk + upload gambar (admin).
 *   GET  /admin/products              -> daftar      (Read)
 *   GET  /admin/products/create       -> form tambah
 *   POST /admin/products              -> simpan baru (Create)
 *   GET  /admin/products/{id}/edit    -> form ubah
 *   POST /admin/products/{id}/update  -> simpan ubah (Update)
 *   POST /admin/products/{id}/delete  -> hapus       (Delete)
 */
class ProductController extends BaseController
{
    // Folder gambar produk (di dalam folder public)
    private const UPLOAD_DIR = 'uploads/products/';

    private ProductModel $productModel;
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        return view('admin/products/index', [
            'title'    => 'Produk - Admin ShopEase',
            'menu'     => 'products',
            'products' => $this->productModel->adminList()->paginate(10),
            'pager'    => $this->productModel->pager,
        ]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function store()
    {
        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data         = $this->input();
        $data['slug'] = $this->productModel->generateSlug($data['name']);

        $gambar = $this->uploadImage();
        if ($gambar !== null) {
            $data['image'] = $gambar;
        }

        // insert() juga menjalankan aturan validasi di ProductModel
        if ($this->productModel->insert($data) === false) {
            $this->deleteImage($gambar);
            return redirect()->back()->withInput()->with('errors', $this->productModel->errors());
        }

        return redirect()->to(url_to('admin.products'))
            ->with('success', 'Produk "' . $data['name'] . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return $this->form($this->findOr404($id));
    }

    public function update(int $id)
    {
        $produk = $this->findOr404($id);

        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data         = $this->input();
        $data['slug'] = $this->productModel->generateSlug($data['name'], $id);
        $data['id']   = $id;   // untuk aturan is_unique di Model

        $gambarBaru = $this->uploadImage();
        if ($gambarBaru !== null) {
            $data['image'] = $gambarBaru;                       // ganti gambar
        } elseif ($this->request->getPost('remove_image') && ! empty($produk['image'])) {
            $data['image'] = null;                              // hapus gambar tanpa pengganti
        }

        if ($this->productModel->update($id, $data) === false) {
            $this->deleteImage($gambarBaru);
            return redirect()->back()->withInput()->with('errors', $this->productModel->errors());
        }

        // Gambar diganti atau dihapus -> buang file lama dari folder
        if (array_key_exists('image', $data)) {
            $this->deleteImage($produk['image']);
        }

        return redirect()->to(url_to('admin.products'))
            ->with('success', 'Produk "' . $data['name'] . '" berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $produk = $this->findOr404($id);

        $this->productModel->delete($id);
        $this->deleteImage($produk['image']);

        return redirect()->to(url_to('admin.products'))
            ->with('success', 'Produk "' . $produk['name'] . '" berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function form(?array $produk)
    {
        return view('admin/products/form', [
            'title'      => ($produk ? 'Edit' : 'Tambah') . ' Produk - Admin ShopEase',
            'menu'       => 'products',
            'product'    => $produk,
            'categories' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    private function findOr404(int $id): array
    {
        $produk = $this->productModel->find($id);
        if ($produk === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return $produk;
    }

    private function rules(): array
    {
        return [
            'category_id' => 'required|is_not_unique[categories.id]',
            'name'        => 'required|max_length[150]',
            'description' => 'permit_empty|max_length[2000]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'required|is_natural',
            'status'      => 'required|in_list[active,inactive]',
            // Gambar boleh kosong; jika diisi harus gambar JPG/PNG/WEBP maks. 2 MB
            'image'       => 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]|ext_in[image,jpg,jpeg,png,webp]',
        ];
    }

    private function messages(): array
    {
        return [
            'category_id' => ['required' => 'Kategori wajib dipilih.', 'is_not_unique' => 'Kategori tidak ditemukan.'],
            'name'        => ['required' => 'Nama produk wajib diisi.', 'max_length' => 'Nama produk maksimal 150 karakter.'],
            'description' => ['max_length' => 'Deskripsi maksimal 2000 karakter.'],
            'price'       => ['required' => 'Harga wajib diisi.', 'numeric' => 'Harga harus berupa angka.', 'greater_than_equal_to' => 'Harga tidak boleh negatif.'],
            'stock'       => ['required' => 'Stok wajib diisi.', 'is_natural' => 'Stok harus berupa angka bulat 0 atau lebih.'],
            'status'      => ['required' => 'Status wajib dipilih.', 'in_list' => 'Status tidak valid.'],
            'image'       => [
                'max_size' => 'Ukuran gambar maksimal 2 MB.',
                'is_image' => 'File harus berupa gambar.',
                'mime_in'  => 'Format gambar harus JPG, PNG, atau WEBP.',
                'ext_in'   => 'Format gambar harus JPG, PNG, atau WEBP.',
            ],
        ];
    }

    private function input(): array
    {
        return [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
            'price'       => $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'status'      => (string) $this->request->getPost('status'),
        ];
    }

    /**
     * Pindahkan gambar yang diunggah ke public/uploads/products
     * dengan nama acak. Hasil: nama file, atau null jika tidak ada gambar.
     */
    private function uploadImage(): ?string
    {
        $file = $this->request->getFile('image');

        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $nama = $file->getRandomName();
        $file->move(FCPATH . self::UPLOAD_DIR, $nama);

        return $nama;
    }

    // Hapus file gambar dari folder (jika ada)
    private function deleteImage(?string $nama): void
    {
        if (empty($nama)) {
            return;
        }

        $path = FCPATH . self::UPLOAD_DIR . basename($nama);
        if (is_file($path)) {
            unlink($path);
        }
    }
}
