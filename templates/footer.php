<!-- File ini berfungsi sebagai bagian "kaki" atau bagian paling bawah dari website. 
Informasi yang ada di sini, seperti alamat dan kontak, akan muncul di setiap halaman. -->

<!-- Footer -->
    <footer class="footer"> 
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>RW 07 Kelurahan Temas</h3>
                    <p>Komunitas bersih, berbudaya, dan berdaya di Kota Batu, Jawa Timur.</p>
                    <div class="social-links">
                        <a href="https://facebook.com/groups/811546825674934/" class="social-link">📘 Facebook</a>
                        <a href="https://www.instagram.com/wong_glonggong?igsh=MTRjaXJhcm9xbXY2Ng==" class="social-link">📷 Instagram</a>
                        <a href="https://wa.me/6285100015490" class="social-link">💬 WhatsApp</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Navigasi</h4>
                    <ul>
                        <li><a href="tentang.php">Tentang RW 07</a></li>
                        <li><a href="umkm.php">UMKM</a></li>
                        <li><a href="berita.php">Berita</a></li>
                        <li><a href="sarana.php">Sarana & Pra</a></li>
                        <li><a href="kontak.php">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Kontak</h4>
                    <p>📍 RW 07, Kelurahan Temas<br>
                    Kecamatan Batu, Kota Batu<br>
                    Provinsi Jawa Timur</p>
                    <p>📱 +62 851-0001-5490</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> RW 07 Kelurahan Temas - Komunitas Bersih, Berbudaya, dan Berdaya</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/scripts.js"></script>
    
    <!-- Additional Scripts -->
    <?php if (isset($additional_scripts)): ?>
        <?php echo $additional_scripts; ?>
    <?php endif; ?>
</body>
</html>