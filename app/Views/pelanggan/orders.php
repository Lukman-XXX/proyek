<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Riwayat Pesanan' ?></title>
    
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

<!-- Navbar -->
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="<?= base_url('/pelanggan/dashboard') ?>" class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-amber-700 rounded-lg flex items-center justify-center">
                    <span class="text-white text-xl font-bold">🪵</span>
                </div>
                <div>
                    <div class="text-lg font-semibold text-gray-800">Perabot Kayu</div>
                    <div class="text-xs text-gray-500">Furniture Berkualitas</div>
                </div>
            </a>
            
            <!-- Navigation Menu -->
            <div class="flex items-center space-x-8">
                <a href="<?= base_url('/pelanggan/dashboard') ?>" class="text-gray-700 hover:text-amber-700 font-medium">Beranda</a>
                <a href="<?= base_url('/pelanggan/catalog') ?>" class="text-gray-700 hover:text-amber-700 font-medium">Katalog Produk</a>
                <a href="<?= base_url('/pelanggan/orders') ?>" class="text-amber-700 font-medium border-b-2 border-amber-700">Riwayat Pesanan</a>
                
                <!-- User Info -->
                <div class="flex items-center space-x-2 text-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="font-medium">pelanggan</span>
                </div>
                
                <a href="<?= base_url('logout') ?>" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium transition text-sm">
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container mx-auto px-4 py-8">
    
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Riwayat Pesanan</h1>
        <p class="text-gray-600">Lihat dan pantau status pesanan Anda, pelanggan</p>
    </div>
    
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <!-- Total Pesanan -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <span class="text-gray-600 text-sm font-medium">Total Pesanan</span>
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-gray-800"><?= $totalPesanan ?></p>
        </div>
        
        <!-- Selesai -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <span class="text-gray-600 text-sm font-medium">Selesai</span>
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-gray-800"><?= $selesai ?></p>
        </div>
        
        <!-- Diproses -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <span class="text-gray-600 text-sm font-medium">Diproses</span>
                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-gray-800"><?= $diproses ?></p>
        </div>
        
        <!-- Menunggu -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <span class="text-gray-600 text-sm font-medium">Menunggu</span>
                <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-gray-800"><?= $menunggu ?></p>
        </div>
    </div>
    
    <!-- Orders Table -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-800">Daftar Pesanan</h2>
            <p class="text-sm text-gray-600">Riwayat lengkap pesanan Anda</p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID Pesanan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (!empty($orders)): ?>
                        <?php foreach ($orders as $order): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">ORD-<?= str_pad($order['id'], 3, '0', STR_PAD_LEFT) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= date('d/m/Y', strtotime($order['created_at'])) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <?php
                                    $productNames = array_column($order['items'], 'nama_produk');
                                    echo !empty($productNames) ? esc(implode(', ', $productNames)) : '-';
                                    ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <?= array_sum(array_column($order['items'], 'jumlah')) ?>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></td>
                                <td class="px-6 py-4">
                                    <?php
                                    $statusClass = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'diproses' => 'bg-blue-100 text-blue-800',
                                        'selesai' => 'bg-green-100 text-green-800',
                                    ];
                                    $statusText = [
                                        'pending' => 'Pending',
                                        'diproses' => 'Proses',
                                        'selesai' => 'Selesai',
                                    ];
                                    ?>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full <?= $statusClass[$order['status']] ?? 'bg-gray-100 text-gray-800' ?>">
                                        <?= $statusText[$order['status']] ?? ucfirst($order['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Belum ada pesanan
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Status Legend -->
    <div class="bg-white rounded-lg shadow p-6 mt-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Keterangan Status</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="flex items-start space-x-3">
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-2xl">📦</span>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Pending</h4>
                    <p class="text-sm text-gray-600">Pesanan menunggu konfirmasi</p>
                </div>
            </div>
            
            <div class="flex items-start space-x-3">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-2xl">⏱️</span>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Proses</h4>
                    <p class="text-sm text-gray-600">Pesanan sedang diproduksi</p>
                </div>
            </div>
            
            <div class="flex items-start space-x-3">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-2xl">✅</span>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Selesai</h4>
<p class="text-sm text-gray-600">Pesanan telah selesai</p>
</div>
</div>
</div>
</div>
</div>
</body>
</html>