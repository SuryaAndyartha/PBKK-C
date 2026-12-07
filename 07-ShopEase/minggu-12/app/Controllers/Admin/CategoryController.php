<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * CRUD kategori (admin).
 *   GET  /admin/categories            -> daftar      (Read)
 *   GET  /admin/categories/create     -> form tambah
 *   POST /admin/categories            -> simpan baru (Create)
 *   GET  /admin/categories/{id}/edit  -> form ubah
 *   POST /admin/categories/{id}/update-> simpan ubah (Update)
 *   POST /admin/categories/{id}/delete-> hapus       (Delete)
 */
class CategoryController extends BaseController
{
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        return view('admin/categories/index', [
            'title'      => 'Kategori - Admin ShopEase',
            'menu'       => 'categories',
            'categories' => $this->categoryModel->withProductCount(),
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
        $data['slug'] = $this->categoryModel->generateSlug($data['name']);

        // insert() juga menjalankan aturan validasi di CategoryModel
        if ($this->categoryModel->insert($data) === false) {
            return redirect()->back()->withInput()->with('errors', $this->categoryModel->errors());
        }

        return redirect()->to(url_to('admin.categories'))
            ->with('success', 'Kategori "' . $data['name'] . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return $this->form($this->findOr404($id));
    }

    public function update(int $id)
    {
        $kategori = $this->findOr404($id);

        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data         = $this->input();
        $data['slug'] = $this->categoryModel->generateSlug($data['name'], $id);
        $data['id']   = $id;   // untuk aturan is_unique di Model

        if ($this->categoryModel->update($id, $data) === false) {
            return redirect()->back()->withInput()->with('errors', $this->categoryModel->errors());
        }

        return redirect()->to(url_to('admin.categories'))
            ->with('success', 'Kategori "' . $kategori['name'] . '" berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $kategori = $this->findOr404($id);

        // Kategori yang masih punya produk tidak boleh dihapus
        $jumlah = (new ProductModel())->countByCategory($id);
        if ($jumlah > 0) {
            return redirect()->to(url_to('admin.categories'))
                ->with('error', 'Kategori "' . $kategori['name'] . '" masih memiliki ' . $jumlah
                    . ' produk. Pindahkan atau hapus produknya terlebih dahulu.');
        }

        $this->categoryModel->delete($id);

        return redirect()->to(url_to('admin.categories'))
            ->with('success', 'Kategori "' . $kategori['name'] . '" berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function form(?array $kategori)
    {
        return view('admin/categories/form', [
            'title'       => ($kategori ? 'Edit' : 'Tambah') . ' Kategori - Admin ShopEase',
            'menu'        => 'categories',
            'category'    => $kategori,
            'iconOptions' => CategoryModel::ICON_OPTIONS,
        ]);
    }

    private function findOr404(int $id): array
    {
        $kategori = $this->categoryModel->find($id);
        if ($kategori === null) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return $kategori;
    }

    private function rules(): array
    {
        return [
            'name'        => 'required|max_length[100]',
            'description' => 'permit_empty|max_length[1000]',
            'icon'        => 'required|in_list[' . implode(',', array_keys(CategoryModel::ICON_OPTIONS)) . ']',
        ];
    }

    private function messages(): array
    {
        return [
            'name'        => ['required' => 'Nama kategori wajib diisi.', 'max_length' => 'Nama kategori maksimal 100 karakter.'],
            'description' => ['max_length' => 'Deskripsi maksimal 1000 karakter.'],
            'icon'        => ['required' => 'Ikon wajib dipilih.', 'in_list' => 'Ikon tidak valid.'],
        ];
    }

    private function input(): array
    {
        return [
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
            'icon'        => (string) $this->request->getPost('icon'),
        ];
    }
}
