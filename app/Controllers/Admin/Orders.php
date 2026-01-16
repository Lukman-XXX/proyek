<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\UserModel;

class Orders extends BaseController
{
    protected $orderModel;
    protected $userModel;
    
    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->userModel  = new UserModel();
    }

    public function index()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Anda bukan admin');
        }

        // ambil pesanan join user
        $db = \Config\Database::connect();

        $orders = $db->table('orders')
            ->select('orders.*, users.username')
            ->join('users', 'users.id = orders.user_id')
            ->orderBy('orders.id','DESC')
            ->get()
            ->getResultArray();

        $data = [
            'title'  => 'Kelola Pesanan',
            'orders' => $orders
        ];

        return view('admin/orders/index', $data);
    }
    
    public function update($id = null)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $status = $this->request->getPost('status');

        $db = \Config\Database::connect();

        $db->table('orders')
        ->where('id', $id)
        ->update(['status' => $status]);  // <-- aman & tidak pakai bind key integer

        return redirect()->to('/admin/orders')->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function delete($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $this->orderModel->delete($id);

        return redirect()->to('/admin/orders')->with('success', 'Pesanan berhasil dihapus!');
    }
}
