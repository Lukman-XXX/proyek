<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Kelola Katalog Produk' ?> - Admin Panel</title>
    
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
                    <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition">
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
                    <a href="<?= base_url('admin/products') ?>" class="flex items-center space-x-3 px-4 py-3 bg-amber-100 text-amber-800 rounded-lg">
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
                    <p class="font-semibold text-gray-800 text-sm">Administrator</p>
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
                <h1 class="text-2xl font-bold text-gray-800">Kelola Katalog Produk</h1>
                <p class="text-sm text-gray-600">Kelola dan pantau katalog produk</p>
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

            <!-- Alert Error -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span><?= session()->getFlashdata('error') ?></span>
                </div>
            <?php endif; ?>
            
            <!-- Table Card -->
            <div class="bg-white rounded-lg shadow">
                
                <!-- Table Header with Button -->
                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">Katalog Produk</h2>
                    <button onclick="openCreateModal()" class="flex items-center space-x-2 bg-amber-700 hover:bg-amber-800 text-white px-4 py-2 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="font-medium">Tambah Produk</span>
                    </button>
                </div>
                
                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Gambar</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Deskripsi</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Harga</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Stok</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if (!empty($products)): ?>
                                <?php 
                                $no = 1;
                                foreach ($products as $product): 
                                ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= $no++ ?></td>
                                    <td class="px-6 py-4">
                                        <?php if (!empty($product['gambar'])): ?>
                                            <img src="<?= base_url('uploads/products/' . $product['gambar']) ?>"
                                                class="w-16 h-16 object-cover rounded">
                                        <?php else: ?>
                                            <div class="w-16 h-16 bg-gray-200 flex items-center justify-center rounded">
                                                🖼
                                            </div>
                                        <?php endif; ?>
                                        </td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900"><?= esc($product['nama_produk']) ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <?= $product['deskripsi'] ? (strlen($product['deskripsi']) > 40 ? substr(esc($product['deskripsi']), 0, 40) . '...' : esc($product['deskripsi'])) : '-' ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">Rp <?= number_format($product['harga'], 0, ',', '.') ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= $product['stok'] ?? 0 ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600"><?= esc($product['kategori']) ?: '-' ?></td>
                                    <td class="px-6 py-4 text-sm flex items-center space-x-2">
                                        <!-- Edit Button -->
                                        <button onclick='openEditModal(<?= json_encode($product) ?>)' class="text-blue-600 hover:text-blue-800 p-1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        
                                        <!-- Delete Button -->
                                        <button onclick="confirmDelete(<?= $product['id'] ?>)" class="text-red-600 hover:text-red-800 p-1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                        Belum ada produk
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
            </div>
            
        </div>
        
    </main>
    
</div>

<!-- Modal Tambah Produk -->
<div id="createModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Tambah Produk</h3>
                <p class="text-sm text-gray-600">Tambahkan produk baru ke katalog</p>
            </div>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <form action="<?= base_url('admin/products/store') ?>"
            method="POST"
            enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold mb-2">Nama Produk *</label>
                    <input type="text" name="nama_produk" required
                        class="w-full border rounded px-4 py-2">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                            class="w-full border rounded px-4 py-2"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Harga *</label>
                    <input type="number" name="harga" min="0" required
                        class="w-full border rounded px-4 py-2">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Stok</label>
                    <input type="number" name="stok" min="0" value="0"
                        class="w-full border rounded px-4 py-2">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Kategori</label>
                    <input type="text" name="kategori"
                        class="w-full border rounded px-4 py-2">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Gambar Produk</label>
                    <input type="file" name="gambar" accept="image/*"
                        class="w-full border rounded px-4 py-2">
                </div>

            </div>
            
            <!-- Buttons -->
            <div class="flex space-x-2 mt-6">
                <button type="button" onclick="closeCreateModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-medium transition">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-amber-700 hover:bg-amber-800 text-white px-4 py-2 rounded-lg font-medium transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Produk -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Edit Produk</h3>
                <p class="text-sm text-gray-600">Ubah data produk</p>
            </div>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <form id="editForm" method="POST">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Nama Produk -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Produk <span class="text-red-500">*</span></label>
                    <input 
                        type="text" 
                        id="edit_nama_produk"
                        name="nama_produk" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                        required
                    >
                </div>
                
                <!-- Deskripsi -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                    <textarea 
                        id="edit_deskripsi"
                        name="deskripsi" 
                        rows="3"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
></textarea>
</div>
            <!-- Harga -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Harga <span class="text-red-500">*</span></label>
                <input 
                    type="number" 
                    id="edit_harga"
                    name="harga" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                    required
                    min="0"
                >
            </div>
            
            <!-- Stok -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Stok</label>
                <input 
                    type="number" 
                    id="edit_stok"
                    name="stok" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                    min="0"
                >
            </div>
            
            <!-- Kategori -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                <input 
                    type="text" 
                    id="edit_kategori"
                    name="kategori" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                >
            </div>
            
            <!-- URL Gambar -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">URL Gambar</label>
                <input 
                    type="text" 
                    id="edit_gambar"
                    name="gambar" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                >
            </div>
        </div>
        
        <!-- Buttons -->
        <div class="flex space-x-2 mt-6">
            <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-medium transition">
                Batal
            </button>
            <button type="submit" class="flex-1 bg-amber-700 hover:bg-amber-800 text-white px-4 py-2 rounded-lg font-medium transition">
                Update
            </button>
        </div>
    </form>
</div>
</div>
<script>
// Modal Create
function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
}

function closeCreateModal() {
    document.getElementById('createModal').classList.add('hidden');
}

// Modal Edit
function openEditModal(product) {
    document.getElementById('editForm').action = '<?= base_url('admin/products/update/') ?>' + product.id;
    document.getElementById('edit_nama_produk').value = product.nama_produk;
    document.getElementById('edit_deskripsi').value = product.deskripsi || '';
    document.getElementById('edit_harga').value = product.harga;
    document.getElementById('edit_stok').value = product.stok || 0;
    document.getElementById('edit_kategori').value = product.kategori || '';
    document.getElementById('edit_gambar').value = product.gambar || '';
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

// Delete Confirmation
function confirmDelete(id) {
    if (confirm('Yakin ingin menghapus produk ini?')) {
        window.location.href = '<?= base_url('admin/products/delete/') ?>' + id;
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    const createModal = document.getElementById('createModal');
    const editModal = document.getElementById('editModal');
    if (event.target == createModal) {
        closeCreateModal();
    }
    if (event.target == editModal) {
        closeEditModal();
    }
}
</script>
</body>
</html>