<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard Pelanggan' ?></title>
    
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
                    <div class="text-lg font-semibold text-gray-800">Karya Perabot</div>
                    <div class="text-xs text-gray-500">Furniture Berkualitas</div>
                </div>
            </a>
            
            <!-- Navigation Menu -->
            <div class="flex items-center space-x-8">
                <a href="<?= base_url('/pelanggan/dashboard') ?>" class="text-gray-700 hover:text-amber-700 font-medium">Beranda</a>
                <a href="<?= base_url('/pelanggan/catalog') ?>" class="text-gray-700 hover:text-amber-700 font-medium">Katalog Produk</a>
                <a href="<?= base_url('/pelanggan/orders') ?>" class="text-gray-700 hover:text-amber-700 font-medium">Riwayat Pesanan</a>
                
                <!-- User Dropdown -->
                <div class="relative">
                    <button class="flex items-center space-x-2 text-gray-700 hover:text-amber-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="font-medium">pelanggan</span>
                    </button>
                </div>
                
                <a href="<?= base_url('logout') ?>" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium transition">
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- HERO CAROUSEL -->
<section class="relative h-[520px] overflow-hidden">

    <!-- SLIDES -->
    <div class="absolute inset-0">
        <img src="<?= base_url('images/1.jpg') ?>" class="hero-slide active">
        <img src="<?= base_url('images/2.jpg') ?>" class="hero-slide">
        <img src="<?= base_url('images/3.jpg') ?>" class="hero-slide">
    </div>

    <!-- OVERLAY -->
    <div class="absolute inset-0 bg-black/50 z-10"></div>

    <!-- CONTENT -->
    <div class="relative z-20 flex items-center justify-center h-full text-center px-4">
        <div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                Furniture Kayu Berkualitas Tinggi
            </h1>
            <p class="text-lg md:text-xl text-amber-100 mb-8 max-w-3xl mx-auto">
                Kami menyediakan berbagai pilihan furniture kayu dengan desain modern dan klasik,
                dibuat dari bahan berkualitas dengan pengerjaan terbaik.
            </p>
            <a href="<?= base_url('/pelanggan/catalog') ?>"
               class="inline-block bg-white text-amber-800 px-8 py-3 rounded-lg font-semibold hover:bg-amber-50 transition">
                Lihat Katalog
            </a>
        </div>
    </div>

    <!-- CONTROLS -->
    <button id="prevBtn"
        class="absolute top-1/2 left-4 z-30 -translate-y-1/2 bg-white/40 hover:bg-white/70 w-10 h-10 rounded-full">
        ‹
    </button>

    <button id="nextBtn"
        class="absolute top-1/2 right-4 z-30 -translate-y-1/2 bg-white/40 hover:bg-white/70 w-10 h-10 rounded-full">
        ›
    </button>

</section>


<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="text-center p-6">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-4xl">✓</span>
                </div>
                <h3 class="text-xl font-semibold mb-2">Kualitas Terjamin</h3>
                <p class="text-gray-600">Menggunakan kayu pilihan berkualitas tinggi</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="text-center p-6">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-4xl">⚡</span>
                </div>
                <h3 class="text-xl font-semibold mb-2">Pengerjaan Cepat</h3>
                <p class="text-gray-600">Proses produksi efisien dan tepat waktu</p>
            </div>
            
            <!-- Feature 3 -->
            <div class="text-center p-6">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-4xl">🎨</span>
                </div>
                <h3 class="text-xl font-semibold mb-2">Desain Custom</h3>
                <p class="text-gray-600">Dapat disesuaikan dengan kebutuhan Anda</p>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Produk Terbaru</h2>
            <p class="text-gray-600">Jelajahi koleksi furniture kayu kami</p>
        </div>
        
        <!-- Product Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <!-- Product Image -->
                        <div class="relative h-64 bg-gray-200">
                            <?php if ($product['gambar']): ?>
                                <img src="<?= esc($product['gambar']) ?>" 
                                     alt="<?= esc($product['nama_produk']) ?>"
                                     class="w-full h-full object-cover"
                                     onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <span class="text-6xl">🪑</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">
                                <?= esc($product['nama_produk']) ?>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                <?= esc($product['deskripsi']) ?>
                            </p>
                            <div class="flex items-center justify-between">
                                <span class="text-xl font-bold text-amber-700">
                                    Rp <?= number_format($product['harga'], 0, ',', '.') ?>
                                </span>
                                <button class="bg-amber-700 hover:bg-amber-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500 text-lg">Belum ada produk tersedia.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-800 text-white mt-20">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Company Info -->
            <div>
                <h3 class="text-xl font-bold mb-4">Perabot Kayu</h3>
                <p class="text-gray-400 text-sm">
                    Produsen furniture kayu berkualitas tinggi dengan desain modern dan elegan.
                </p>
            </div>
            
            <!-- Contact -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Kontak Kami</h3>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li class="flex items-center space-x-2">
                        <span>📞</span>
                        <span>+62 812-3456-7890</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span>📧</span>
                        <span>info@perabotkayu.com</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span>📍</span>
                        <span>Jl. Furniture No. 123, Jakarta</span>
                    </li>
                </ul>
            </div>
            
            <!-- Operating Hours -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Jam Operasional</h3>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li>Senin - Jumat: 08:00 - 17:00</li>
                    <li>Sabtu: 08:00 - 14:00</li>
                    <li>Minggu: Tutup</li>
                </ul>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400 text-sm">
            © <?= date('Y') ?> Perabot Kayu. Hak Cipta Dilindungi.
        </div>
    </div>
</footer>

</body>
</html>