<?= $this->include('layout/header') ?>

<div class="container mx-auto px-4 py-8 max-w-2xl">
    
    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="flex items-center mb-6">
            <div class="bg-orange-100 p-2 rounded-lg mr-3">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Detail Pesanan</h2>
        </div>
        
        <p class="text-gray-600 mb-6">Pastikan semua informasi yang Anda masukkan sudah benar</p>
        
        <form action="<?= base_url('pelanggan/orders/store') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            
            <!-- Informasi Pelanggan -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pelanggan</h3>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Nama Lengkap *</label>
                    <input type="text" 
                           value="<?= session()->get('username') ?? 'pelanggan' ?>" 
                           readonly
                           class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Nomor Telepon *</label>
                    <input type="tel" 
                        name="nomor_telepon"
                        value="<?= old('nomor_telepon') ?>"
                            placeholder="08xx-xxxx-xxxx"
                            required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Alamat Lengkap *</label>
                    <textarea name="alamat_pengiriman" 
                              rows="3" 
                              placeholder="Masukkan alamat lengkap untuk pengiriman"
                              required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"><?= old('alamat_pengiriman') ?></textarea>
                </div>
            </div>
            
            <!-- Detail Produk -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Detail Produk</h3>
                
                <div class="bg-gray-50 p-4 rounded-lg mb-4">
                    <div class="flex items-center">
                        <?php if (!empty($product['gambar'])): ?>
                            <img src="<?= base_url('uploads/products/' . $product['gambar']) ?>" 
                                 alt="<?= esc($product['nama_produk']) ?>" 
                                 class="w-20 h-20 object-cover rounded-lg mr-4">
                        <?php else: ?>
                            <div class="w-20 h-20 bg-gray-200 rounded-lg mr-4"></div>
                        <?php endif; ?>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-800"><?= esc($product['nama_produk']) ?></h4>
                            <p class="text-orange-600 font-bold text-lg">Rp <?= number_format($product['harga'], 0, ',', '.') ?></p>
                            <p class="text-sm text-gray-500">Stok tersedia: <?= $product['stok'] ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Pilih Produk *</label>
                    <input type="text" 
                           value="<?= esc($product['nama_produk']) ?>" 
                           readonly
                           class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Jumlah *</label>
                    <input type="number" 
                           name="jumlah" 
                           min="1" 
                           max="<?= $product['stok'] ?>"
                           value="<?= old('jumlah', 1) ?>"
                           required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                           id="jumlah"
                           onchange="hitungTotal()">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Catatan Tambahan</label>
                    <textarea name="catatan" 
                              rows="3" 
                              placeholder="Catatan khusus untuk pesanan Anda (opsional)"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"><?= old('catatan') ?></textarea>
                </div>
            </div>
            
            <!-- Total Harga -->
            <div class="bg-orange-50 p-4 rounded-lg mb-6">
                <div class="flex justify-between items-center">
                    <span class="text-gray-700 font-medium">Total Harga:</span>
                    <span class="text-2xl font-bold text-orange-600" id="total-harga">
                        Rp <?= number_format($product['harga'], 0, ',', '.') ?>
                    </span>
                </div>
            </div>
            
            <!-- Catatan -->
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                <p class="text-sm text-blue-700">
                    <strong>Catatan:</strong> Setelah pesanan dikirim, tim kami akan menghubungi Anda untuk konfirmasi dan pembahasan detail lebih lanjut.
                </p>
            </div>
            
            <!-- Buttons -->
            <div class="flex gap-4">
                <a href="<?= base_url('catalog') ?>" 
                   class="flex-1 bg-white border-2 border-gray-300 text-gray-700 font-medium py-3 px-6 rounded-lg hover:bg-gray-50 transition-colors text-center">
                    Batal
                </a>
                <button type="submit" 
                        class="flex-1 bg-orange-600 hover:bg-orange-700 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                    Order
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const hargaSatuan = <?= $product['harga'] ?>;

function hitungTotal() {
    const jumlah = document.getElementById('jumlah').value || 1;
    const total = hargaSatuan * jumlah;
    document.getElementById('total-harga').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>

<?= $this->include('layout/footer') ?>