<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RawMaterialModel;

class RawMaterials extends BaseController
{
    protected $rawMaterialModel;
    
    public function __construct()
    {
        $this->rawMaterialModel = new RawMaterialModel();
    }
    
    public function index()
    {
        // Cek apakah sudah login dan role admin
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak!');
        }
        
        // Ambil semua bahan baku
        $rawMaterials = $this->rawMaterialModel->orderBy('created_at', 'DESC')->findAll();
        
        $data = [
            'title' => 'Kelola Stok Bahan Baku',
            'rawMaterials' => $rawMaterials
        ];
        
        return view('admin/raw_materials/index', $data);
    }
    
    public function create()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $data = [
            'title' => 'Tambah Bahan Baku'
        ];
        
        return view('admin/raw_materials/create', $data);
    }
    
    public function store()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $rules = [
            'nama_bahan' => 'required|min_length[3]',
            'stok' => 'required|numeric',
            'satuan' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $this->rawMaterialModel->save([
            'nama_bahan' => $this->request->getPost('nama_bahan'),
            'stok' => $this->request->getPost('stok'),
            'satuan' => $this->request->getPost('satuan'),
            'harga_beli' => $this->request->getPost('harga_beli') ?? 0,
            'supplier' => $this->request->getPost('supplier'),
            'keterangan' => $this->request->getPost('keterangan')
        ]);
        
        return redirect()->to('/admin/raw-materials')->with('success', 'Bahan baku berhasil ditambahkan!');
    }
    
    public function edit($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $rawMaterial = $this->rawMaterialModel->find($id);
        
        if (!$rawMaterial) {
            return redirect()->to('/admin/raw-materials')->with('error', 'Bahan baku tidak ditemukan!');
        }
        
        $data = [
            'title' => 'Edit Bahan Baku',
            'rawMaterial' => $rawMaterial
        ];
        
        return view('admin/raw_materials/edit', $data);
    }
    
    public function update($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $rules = [
            'nama_bahan' => 'required|min_length[3]',
            'stok' => 'required|numeric',
            'satuan' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $this->rawMaterialModel->update($id, [
            'nama_bahan' => $this->request->getPost('nama_bahan'),
            'stok' => $this->request->getPost('stok'),
            'satuan' => $this->request->getPost('satuan'),
            'harga_beli' => $this->request->getPost('harga_beli') ?? 0,
            'supplier' => $this->request->getPost('supplier'),
            'keterangan' => $this->request->getPost('keterangan')
        ]);
        
        return redirect()->to('/admin/raw-materials')->with('success', 'Bahan baku berhasil diupdate!');
    }
    
    public function delete($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $this->rawMaterialModel->delete($id);
        
        return redirect()->to('/admin/raw-materials')->with('success', 'Bahan baku berhasil dihapus!');
    }
}