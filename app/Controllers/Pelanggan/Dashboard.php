<?php

namespace App\Controllers\Pelanggan;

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
        if (!session()->get('logged_in') || session()->get('role') !== 'user') {
            return redirect()->to('/login')->with('error', 'Silakan login sebagai pelanggan!');
        }
        
        // Ambil produk terbaru
        $products = $this->productModel->orderBy('created_at', 'DESC')->limit(6)->findAll();
        
        $data = [
            'title' => 'Dashboard Pelanggan',
            'products' => $products
        ];
        
        return view('pelanggan/dashboard', $data);
    }
}