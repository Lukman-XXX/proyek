<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class Orders extends BaseController
{
    protected $productModel;
    protected $orderModel;
    protected $orderItemModel;

    public function __construct()
    {
        $this->productModel   = new ProductModel();
        $this->orderModel     = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
    }

    public function create($productId)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'user') {
            return redirect()->to('/login')->with('error','Silakan login terlebih dahulu');
        }

        $product = $this->productModel->find($productId);

        if (!$product) {
            return redirect()->to('/')->with('error','Produk tidak ditemukan');
        }

        return view('pelanggan/create_order', [
            'title' => 'Form Pesanan Produk',
            'product' => $product
        ]);
    }

    public function store()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'user') {
            return redirect()->to('/login');
        }

        $productId = $this->request->getPost('product_id');
        $jumlah    = $this->request->getPost('jumlah');
        $alamat    = $this->request->getPost('alamat_pengiriman');
        $nomorTelepon = trim($this->request->getPost('nomor_telepon'));
        $catatan   = $this->request->getPost('catatan');

        $product = $this->productModel->find($productId);

        if (!$product) {
            return redirect()->back()->with('error','Produk tidak ditemukan');
        }

        if ($jumlah > $product['stok']) {
            return redirect()->back()->with('error','Stok produk tidak mencukupi');
        }

        // hitung subtotal
        $subtotal = $jumlah * $product['harga'];

        // insert order
        $dataOrder = [
            'user_id'           => (int) session()->get('user_id'),
            'status'            => 'pending',
            'alamat_pengiriman' => $alamat,
            'nomor_telepon'     => $nomorTelepon,
            'catatan'           => $catatan,
            'total_harga'       => $subtotal,
        ];

        $this->orderModel->insert((array) $dataOrder, false);
        $orderId = $this->orderModel->getInsertID();


        // insert order items
        $this->orderItemModel->insert([
            'order_id'     => $orderId,
            'product_id'   => $productId,
            'jumlah'       => $jumlah,
            'harga_satuan' => $product['harga'],
            'subtotal'     => $subtotal,
        ]);

        // kurangi stok
        $this->productModel->update($productId, [
            'stok' => $product['stok'] - $jumlah
        ]);

        return redirect()->to('/pelanggan/orders')->with('success','Pesanan berhasil dibuat');
    }


    public function index()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'user') {
            return redirect()->to('/login');
        }

        $userId = session()->get('user_id');
        $db     = \Config\Database::connect();

        // ambil semua orders user
        $orders = $db->table('orders')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        // statistik
        $totalPesanan = count($orders);
        $selesai  = count(array_filter($orders, fn($o) => $o['status'] === 'selesai'));
        $diproses = count(array_filter($orders, fn($o) => $o['status'] === 'diproses'));
        $menunggu = count(array_filter($orders, fn($o) => $o['status'] === 'pending'));


        // ambil item pesanan
        foreach ($orders as &$order) {

            $items = $db->table('order_items')
                ->select('order_items.*, products.nama_produk')
                ->join('products','products.id = order_items.product_id')
                ->where('order_id', $order['id'])
                ->get()
                ->getResultArray();

            $order['items'] = $items;

            $order['total_harga'] = array_sum(array_column($items,'subtotal'));
        }

        return view('pelanggan/orders', [
            'title' => 'Riwayat Pesanan',
            'orders' => $orders,
            'totalPesanan' => $totalPesanan,
            'selesai' => $selesai,
            'diproses' => $diproses,
            'menunggu' => $menunggu,
        ]);
    }
}
