<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table      = 'orders';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'status',
        'alamat_pengiriman',
        'nomor_telepon',
        'catatan',
        'total_harga',
    ];

    protected $useTimestamps = true;

    // Admin: ambil pesanan + info user
    public function getOrdersWithUser()
    {
        return $this->select('orders.*, users.username, users.email')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->orderBy('orders.created_at', 'DESC')
            ->findAll();
    }
}
