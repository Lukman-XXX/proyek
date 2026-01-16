<?= $this->include('layout/header') ?>

<section class="relative h-[520px] overflow-hidden">

    <!-- CAROUSEL (BACKGROUND ONLY) -->
    <div id="hero-carousel"
         class="absolute inset-0 z-0"
         data-carousel="slide"
         data-carousel-interval="5000">

        <!-- Slide 1 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
            <img src="<?= base_url('images/1.jpg') ?>"
                 class="w-full h-full object-cover"
                 alt="Furniture Kayu">
        </div>

        <!-- Slide 2 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item>
            <img src="<?= base_url('images/2.jpg') ?>"
                 class="w-full h-full object-cover"
                 alt="Furniture Modern">
        </div>

        <!-- Slide 3 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item>
            <img src="<?= base_url('images/3.jpg') ?>"
                 class="w-full h-full object-cover"
                 alt="Furniture Klasik">
        </div>
    </div>

    <!-- OVERLAY -->
    <div class="absolute inset-0 bg-black/50 z-10"></div>

    <!-- CONTENT (PALING ATAS & STABIL) -->
    <div class="relative z-20 flex items-center justify-center h-full text-center px-4">
        <div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 drop-shadow-lg">
                Furniture Kayu Berkualitas Tinggi
            </h1>

            <p class="text-lg md:text-xl text-amber-100 mb-8 max-w-3xl mx-auto drop-shadow">
                Kami menyediakan berbagai pilihan furniture kayu dengan desain modern dan klasik,
                dibuat dari bahan berkualitas dengan pengerjaan terbaik.
            </p>

            <a href="#katalog"
               class="inline-block bg-white text-amber-800 px-8 py-3 rounded-lg font-semibold hover:bg-amber-50 transition">
                Lihat Katalog
            </a>
        </div>
    </div>

    <!-- CONTROLS -->
    <button type="button"
        class="absolute top-1/2 left-4 z-30 -translate-y-1/2 bg-white/30 hover:bg-white/50 rounded-full w-10 h-10"
        data-carousel-prev>
        ‹
    </button>

    <button type="button"
        class="absolute top-1/2 right-4 z-30 -translate-y-1/2 bg-white/30 hover:bg-white/50 rounded-full w-10 h-10"
        data-carousel-next>
        ›
    </button>

</section>


<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-6">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-4xl">✓</span>
                </div>
                <h3 class="text-xl font-semibold mb-2">Kualitas Terjamin</h3>
                <p class="text-gray-600">Menggunakan kayu pilihan berkualitas tinggi</p>
            </div>

            <div class="text-center p-6">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-4xl">⚡</span>
                </div>
                <h3 class="text-xl font-semibold mb-2">Pengerjaan Cepat</h3>
                <p class="text-gray-600">Proses produksi efisien dan tepat waktu</p>
            </div>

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

<!-- Products Section / Katalog -->
<section id="katalog" class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Katalog Produk</h2>
            <p class="text-gray-600">Jelajahi koleksi furniture berkualitas terbaik</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">

                        <div class="relative h-64 bg-gray-200">
                            <?php if (!empty($product['gambar'])): ?>
                                <img src="<?= base_url('uploads/products/' . $product['gambar']) ?>"
                                    alt="<?= esc($product['nama_produk']) ?>"
                                    class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <span class="text-6xl">🪑</span>
                                </div>
                            <?php endif; ?>
                            <div class="absolute top-3 right-3 bg-white px-3 py-1 rounded-full shadow-md">
                                ⭐ 4.8
                            </div>

                            <?php if ($product['stok'] < 5): ?>
                                <div class="absolute top-3 left-3 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    Stok Terbatas!
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">
                                <?= esc($product['nama_produk']) ?>
                            </h3>

                            <p class="text-gray-600 text-sm line-clamp-2 mb-3">
                                <?= esc($product['deskripsi']) ?>
                            </p>

                            <div class="flex justify-between items-center mb-3">
                                <span class="text-xs bg-gray-100 px-2 py-1 rounded">
                                    <?= esc($product['kategori']) ?>
                                </span>
                                <span class="text-xs text-gray-600">
                                    Stok: <strong><?= $product['stok'] ?></strong>
                                </span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-xl font-bold text-amber-700">
                                    Rp <?= number_format($product['harga'],0,',','.') ?>
                                </span>
                                
                                <a href="<?= session()->get('logged_in') ? base_url('pelanggan/orders/create/' . $product['id']) : base_url('login') ?>" 
                                   class="bg-amber-700 hover:bg-amber-800 text-white px-4 py-2 rounded-lg transition">
                                    Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-3 text-center text-gray-500">Belum ada produk</div>
            <?php endif; ?>
        </div>

    </div>
</section>

<!-- CTA -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Siap Memesan?</h2>
        <p class="text-gray-600 mb-8">
            Login terlebih dahulu untuk melakukan pemesanan
        </p>

        <a href="<?= base_url('login') ?>" 
           class="inline-block bg-amber-700 hover:bg-amber-800 text-white px-8 py-3 rounded-lg font-semibold transition">
            Login
        </a>
    </div>
</section>

<?= $this->include('layout/footer') ?>

<style>
/* smooth scroll */
html {
    scroll-behavior: smooth;
}
</style>
