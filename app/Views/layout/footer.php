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
                        <span>082111939990</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span>📧</span>
                        <span>info@perabotkayu.com</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span>📍</span>
                        <span>Kampuang Baru No.16, Sungai Pua, Kec. Sungai Pua, Kabupaten Agam, Sumatera Barat 26181</span>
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
            © <?= date('Y') ?> Karya Perabot. Hak Cipta Dilindungi.
        </div>
    </div>
</footer>

<!-- Mobile Menu Toggle Script -->
<script>
    document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>

<script src="https://unpkg.com/flowbite@latest/dist/flowbite.min.js"></script>

</body>
</html>