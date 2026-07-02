<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-xl-3 mb-4">
                <div class="footer-brand">
                    <div class="brand-logo mb-3">
                        <iconify-icon icon="mdi:newspaper-variant-outline" class="brand-icon"></iconify-icon>
                        <span class="brand-text">KIM<span class="brand-accent">Portal</span></span>
                    </div>
                    <p class="footer-desc">Bersama Masyarakat Indonesia Tingkatkan Reputasi Bangsa melalui informasi yang terpercaya dan berkualitas.</p>
                </div>
            </div>
            <div class="col-6 col-lg-2 offset-xl-1 mb-4">
                <h6 class="footer-title">Menu</h6>
                <ul class="footer-links">
                    <li><a href="<?= BASE_URL ?>/">Beranda</a></li>
                    <li><a href="<?= BASE_URL ?>/berita/">Berita</a></li>
                    <li><a href="<?= BASE_URL ?>/galeri/">Galeri</a></li>
                    <li><a href="<?= BASE_URL ?>/tentang.php">Tentang</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2 mb-4">
                <h6 class="footer-title">Kategori</h6>
                <ul class="footer-links">
                    <li><a href="<?= BASE_URL ?>/berita/?kategori=umum">Umum</a></li>
                    <li><a href="<?= BASE_URL ?>/berita/?kategori=umkm">UMKM</a></li>
                    <li><a href="<?= BASE_URL ?>/berita/?kategori=pariwisata">Pariwisata</a></li>
                    <li><a href="<?= BASE_URL ?>/berita/?kategori=teknologi">Teknologi</a></li>
                    <li><a href="<?= BASE_URL ?>/berita/?kategori=pertanian">Pertanian</a></li>
                    <li><a href="<?= BASE_URL ?>/berita/?kategori=pendidikan">Pendidikan</a></li>
                </ul>
            </div>
            <div class="col-lg-4 mb-4">
                <h6 class="footer-title">Ikuti Kami</h6>
                <p class="footer-desc">Ikuti kanal resmi KIM Portal untuk informasi terbaru.</p>
                <div class="footer-social">
                    <a href="#" class="social-link" aria-label="Facebook">
                        <iconify-icon icon="mdi:facebook" class="iconify"></iconify-icon>
                    </a>
                    <a href="#" class="social-link" aria-label="Instagram">
                        <iconify-icon icon="mdi:instagram" class="iconify"></iconify-icon>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <iconify-icon icon="mdi:twitter" class="iconify"></iconify-icon>
                    </a>
                    <a href="#" class="social-link" aria-label="YouTube">
                        <iconify-icon icon="mdi:youtube" class="iconify"></iconify-icon>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?= date('Y') ?> KIM Portal. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
