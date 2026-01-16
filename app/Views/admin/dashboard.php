<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Perabot Kayu</title>
    
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">

<div class="flex h-screen overflow-hidden">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg flex flex-col">
        
        <!-- Logo/Brand -->
        <div class="p-6 border-b">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-amber-700 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-gray-800">Admin Panel</p>
                    <p class="text-xs text-gray-500">Karya Perabot</p>
                </div>
            </div>
        </div>
        
        <!-- Navigation Menu -->
        <nav class="flex-1 p-4 overflow-y-auto">
            <ul class="space-y-2">
                <li>
                    <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center space-x-3 px-4 py-3 bg-amber-100 text-amber-800 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span class="font-medium">Dashboard</span>
                    </a>
                </li>
                
                <li>
                    <a href="<?= base_url('admin/orders') ?>" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span class="font-medium">Kelola Pesanan</span>
                    </a>
                </li>
                
                <li>
                    <a href="<?= base_url('admin/raw-materials') ?>" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span class="font-medium">Kelola Stok Bahan Baku</span>
                    </a>
                </li>
                
                <li>
                    <a href="<?= base_url('admin/products') ?>" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        <span class="font-medium">Kelola Katalog Produk</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <!-- User Info & Logout -->
        <div class="p-4 border-t">
            <div class="flex items-center space-x-3 mb-3">
                <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-800 text-sm"><?= esc(session()->get('username')) ?></p>
                    <p class="text-xs text-gray-500">Administrator</p>
                </div>
            </div>
            <a href="<?= base_url('logout') ?>" class="flex items-center justify-center space-x-2 w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span class="font-medium">Logout</span>
            </a>
        </div>
        
    </aside>
    
    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto">
        
        <!-- Header -->
        <header class="bg-white shadow-sm px-6 py-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
                <p class="text-sm text-gray-600">Selamat datang di panel admin Perabot Kayu</p>
            </div>
        </header>
        
        <!-- Content -->
        <div class="p-6">
            
            <!-- Alert Success -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span><?= session()->getFlashdata('success') ?></span>
                </div>
            <?php endif; ?>
            
            <!-- Welcome Card -->
            <div class="bg-gradient-to-r from-amber-700 to-amber-900 rounded-lg shadow-lg p-8 mb-8 text-white">
                <h2 class="text-3xl font-bold mb-2">Selamat Datang, <?= esc(session()->get('username')) ?>! 👋</h2>
                <p class="text-amber-100">Kelola produk, pesanan, dan stok bahan baku dari dashboard ini.</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Card: Total Produk -->
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-800">
                            <?= $totalProducts ?? 0 ?>
                        </span>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">Total Produk</h3>
                    <p class="text-xs text-gray-500">Produk furniture tersedia</p>
                </div>
                
                <!-- Card: Total Pesanan -->
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-800">
                            <?= $totalOrders ?? 0 ?>
                        </span>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">Total Pesanan</h3>
                    <p class="text-xs text-gray-500">Pesanan masuk</p>
                </div>
                
                <!-- Card: Total User -->
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-800">
                            <?= $totalUsers ?? 0 ?>
                        </span>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">Total User</h3>
                    <p class="text-xs text-gray-500">Pengguna terdaftar</p>
                </div>
                
                <!-- Card: Bahan Baku -->
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-800">
                            <?= $totalRawMaterials ?? 0 ?>
                        </span>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">Bahan Baku</h3>
                    <p class="text-xs text-gray-500">Jenis bahan tersedia</p>
                </div>
            </div>

            <!-- Recent Products Table -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold text-gray-800">Produk Terbaru</h3>
                    <a href="<?= base_url('admin/products') ?>" class="text-sm text-amber-700 hover:text-amber-800 font-semibold">
                        Lihat Semua →
                    </a>
                </div>

                <?php if (!empty($recentProducts) && is_array($recentProducts)): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">ID</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Nama Produk</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Harga</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Stok</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Terakhir Update</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentProducts as $product): ?>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-3 px-4 text-sm">#<?= esc($product['id'] ?? '') ?></td>
                                        <td class="py-3 px-4 text-sm font-medium"><?= esc($product['nama_produk'] ?? '') ?></td>
                                        <td class="py-3 px-4 text-sm font-semibold text-green-600">
                                            Rp <?= number_format($product['harga'] ?? 0, 0, ',', '.') ?>
                                        </td>
                                        <td class="py-3 px-4 text-sm">
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                                <?php 
                                                $stok = $product['stok'] ?? 0;
                                                if ($stok > 10): ?>bg-green-100 text-green-800
                                                <?php elseif ($stok > 0): ?>bg-yellow-100 text-yellow-800
                                                <?php else: ?>bg-red-100 text-red-800<?php endif; ?>">
                                                <?= $stok ?> unit
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-sm text-gray-500">
                                            <?php 
                                            $updatedAt = $product['updated_at'] ?? null;
                                            echo $updatedAt ? date('d M Y H:i', strtotime($updatedAt)) : '-';
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <p class="text-gray-500">Belum ada produk</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Recent Orders Table -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold text-gray-800">Pesanan Terbaru</h3>
                    <a href="<?= base_url('admin/orders') ?>" class="text-sm text-amber-700 hover:text-amber-800 font-semibold">
                        Lihat Semua →
                    </a>
                </div>

                <?php if (!empty($recentOrders) && is_array($recentOrders)): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">ID</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Pelanggan</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Total</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Status</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-3 px-4 text-sm">#<?= esc($order['id'] ?? '') ?></td>
                                        <td class="py-3 px-4 text-sm"><?= esc($order['username'] ?? '') ?></td>
                                        <td class="py-3 px-4 text-sm font-semibold">
                                            Rp <?= number_format($order['total_harga'] ?? 0, 0, ',', '.') ?>
                                        </td>
                                        <td class="py-3 px-4">
                                            <?php
                                            $status = $order['status'] ?? '';
                                            $statusClass = [
                                                'pending' => 'bg-yellow-100 text-yellow-800',
                                                'diproses' => 'bg-blue-100 text-blue-800',
                                                'dikirim' => 'bg-purple-100 text-purple-800',
                                                'selesai' => 'bg-green-100 text-green-800',
                                                'dibatalkan' => 'bg-red-100 text-red-800'
                                            ];
                                            ?>
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $statusClass[$status] ?? '' ?>">
                                                <?= ucfirst($status) ?>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-sm text-gray-500">
                                            <?php 
                                            $createdAt = $order['created_at'] ?? null;
                                            echo $createdAt ? date('d M Y', strtotime($createdAt)) : '-';
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p class="text-gray-500">Belum ada pesanan</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>
</body>
</html>