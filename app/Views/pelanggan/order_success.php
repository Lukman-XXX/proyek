<?= $this->include('layout/header') ?>

<div class="flex justify-center mt-24">
    <div class="bg-white shadow-lg rounded-lg p-10 text-center w-[480px]">

        <div class="text-green-500 text-6xl mb-4">
            ✔
        </div>

        <h2 class="text-2xl font-bold text-gray-800 mb-3">
            Pesanan Berhasil Dibuat!
        </h2>

        <p class="text-gray-600 mb-6">
            Terima kasih atas pesanan Anda. Kami akan segera memproses pesanan Anda.
        </p>

        <a href="<?= base_url('pelanggan/orders') ?>" 
           class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-3 rounded-lg font-medium inline-block">
            Lihat Riwayat Pesanan
        </a>

        <p class="text-gray-400 mt-4 text-sm">
            Anda akan dialihkan otomatis...
        </p>

    </div>
</div>

<!-- Redirect otomatis  -->
<script>
    setTimeout(function() {
        window.location.href = "<?= base_url('pelanggan/orders') ?>";
    }, 5000); // 5000 ms = 5 detik
</script>

<?= $this->include('layout/footer') ?>
