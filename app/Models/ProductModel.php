<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table      = 'products';
    protected $primaryKey = 'id';
    
    // ProductModel.php
    protected $allowedFields = [
        'nama_produk', 'deskripsi', 'harga', 'stok', 'gambar', 'kategori'
    ];
    protected $useTimestamps = true;
    protected $updatedField = 'updated_at';

    
    // Fungsi untuk ambil produk terbaru (untuk landing page)
    public function getLatestProducts($limit = 6)
    {
        return $this->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->find();
    }
    
    // Fungsi untuk format harga Rupiah
    public function formatRupiah($angka)
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}