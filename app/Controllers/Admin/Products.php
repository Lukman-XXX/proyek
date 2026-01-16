<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Products extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        return view('admin/products/index', [
            'title' => 'Kelola Katalog Produk',
            'products' => $this->productModel->findAll()
        ]);
    }

    // =========================
    // STORE (UPLOAD BARU)
    // =========================
    public function store()
    {
        $file = $this->request->getFile('gambar');
        $namaGambar = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaGambar = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/products', $namaGambar);
        }

        $this->productModel->save([
            'nama_produk' => $this->request->getPost('nama_produk'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok') ?? 0,
            'kategori'    => $this->request->getPost('kategori'),
            'gambar'      => $namaGambar
        ]);

        return redirect()->to('/admin/products')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    // =========================
    // UPDATE (GANTI GAMBAR)
    // =========================
    public function update($id)
    {
        $product = $this->productModel->find($id);
        $file = $this->request->getFile('gambar');

        $data = [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'kategori'    => $this->request->getPost('kategori')
        ];

        if ($file && $file->isValid() && !$file->hasMoved()) {

            // hapus gambar lama
            if (!empty($product['gambar']) &&
                file_exists(ROOTPATH . 'public/uploads/products/' . $product['gambar'])) {
                unlink(ROOTPATH . 'public/uploads/products/' . $product['gambar']);
            }

            $namaGambar = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/products', $namaGambar);
            $data['gambar'] = $namaGambar;
        }

        $this->productModel->update($id, $data);

        return redirect()->to('/admin/products')
            ->with('success', 'Produk berhasil diperbarui');
    }

    // =========================
    // DELETE
    // =========================
    public function delete($id)
    {
        $product = $this->productModel->find($id);

        if (!empty($product['gambar']) &&
            file_exists(ROOTPATH . 'public/uploads/products/' . $product['gambar'])) {
            unlink(ROOTPATH . 'public/uploads/products/' . $product['gambar']);
        }

        $this->productModel->delete($id);

        return redirect()->to('/admin/products')
            ->with('success', 'Produk berhasil dihapus');
    }
}
