<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Dashboard extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        // Cek apakah role admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak!');
        }

        // Ambil produk terbaru untuk ditampilkan di dashboard
        $recentProducts = $this->productModel->orderBy('updated_at', 'DESC')->findAll(5);

        $data = [
            'title' => 'Dashboard Admin',
            'recentProducts' => $recentProducts
        ];

        return view('admin/dashboard', $data);
    }
}
