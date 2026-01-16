<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    protected $productModel;
    
    public function __construct()
    {
        $this->productModel = new ProductModel();
    }
    
    public function index()
    {
        // Tampilkan landing page
        $data = [
            'title' => 'Perabot Kayu - Furniture Berkualitas',
            'products' => $this->productModel->orderBy('created_at', 'DESC')->limit(6)->findAll()
        ];
        
        return view('home/index', $data);
    }
    
    // METHOD BARU - untuk katalog produk
    public function getCatalog()
    {
        // Ambil semua produk
        $products = $this->productModel->orderBy('created_at', 'DESC')->findAll();
        
        $data = [
            'title' => 'Katalog Produk',
            'products' => $products
        ];
        
        return view('home/catalog', $data);
    }
    
    // METHOD BARU - untuk detail produk
    public function detailProduct($id)
    {
        $product = $this->productModel->find($id);
        
        if (!$product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan');
        }
        
        $data = [
            'title' => $product['nama_produk'],
            'product' => $product
        ];
        
        return view('home/detail_product', $data);
    }
}