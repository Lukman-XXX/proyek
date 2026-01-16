<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Perabot Kayu' ?></title>
    
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-gray-50">

<!-- Navbar -->
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <a href="<?= base_url('/') ?>" class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-amber-700 rounded-lg flex items-center justify-center">
                    <span class="text-white text-xl font-bold">🪵</span>
                </div>
                <div>
                    <div class="text-lg font-semibold text-gray-800">Karya Perabot</div>
                    <div class="text-xs text-gray-500">Furniture Berkualitas</div>
                </div>
            </a>

            <!-- Navigation Menu -->
            <div class="hidden md:flex items-center space-x-8">

                <a href="<?= base_url('/') ?>" class="text-gray-700 hover:text-amber-700 font-medium">Beranda</a>

                <!-- diarahkan scroll ke bawah -->
                <a href="#katalog" class="text-gray-700 hover:text-amber-700 font-medium">Katalog Produk</a>

                <?php if (session()->get('logged_in') && session()->get('role') === 'user'): ?>
                    <a href="<?= base_url('pelanggan/orders') ?>" class="text-gray-700 hover:text-amber-700 font-medium">Riwayat Pesanan</a>

                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-2 text-gray-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="font-medium"><?= esc(session()->get('username')) ?></span>
                        </div>
                        <a href="<?= base_url('logout') ?>" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium transition text-sm">
                            Logout
                        </a>
                    </div>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="bg-amber-700 hover:bg-amber-800 text-white px-6 py-2 rounded-lg font-medium transition">
                        Login
                    </a>
                <?php endif; ?>
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-gray-700" id="mobile-menu-button">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div class="hidden md:hidden pb-4" id="mobile-menu">
            <a href="<?= base_url('/') ?>" class="block py-2 text-gray-700 hover:text-amber-700">Beranda</a>
            <a href="#katalog" class="block py-2 text-gray-700 hover:text-amber-700">Katalog Produk</a>

            <?php if (session()->get('logged_in') && session()->get('role') === 'user'): ?>
                <a href="<?= base_url('pelanggan/orders') ?>" class="block py-2 text-gray-700 hover:text-amber-700">Riwayat Pesanan</a>

                <div class="border-t pt-2 mt-2">
                    <p class="text-sm text-gray-600 mb-2">Halo, <?= esc(session()->get('username')) ?></p>
                    <a href="<?= base_url('logout') ?>" class="block py-2 text-red-600 font-medium">Logout</a>
                </div>
            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="block py-2 text-amber-700 font-medium">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
document.getElementById('mobile-menu-button')?.addEventListener('click', () => {
    document.getElementById('mobile-menu').classList.toggle('hidden');
});
</script>
