<?php
/**
 * Setup Script
 * Jalankan sekali di browser: http://localhost/kim/setup.php
 * Membuat database, tabel, dan data awal
 */

$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Connect without database
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `kim_portal` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `kim_portal`");

    echo "<h2 style='font-family:Inter,sans-serif;color:#1A4B92;'>✅ Database 'kim_portal' berhasil dibuat</h2>";

    // Create tables
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `nama_lengkap` VARCHAR(255) NOT NULL,
            `email` VARCHAR(255) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `no_hp` VARCHAR(20) DEFAULT NULL,
            `provinsi` VARCHAR(100) DEFAULT NULL,
            `kota` VARCHAR(100) DEFAULT NULL,
            `alamat` TEXT DEFAULT NULL,
            `bio` TEXT DEFAULT NULL,
            `foto_profil` VARCHAR(255) DEFAULT NULL,
            `role` ENUM('user','admin') DEFAULT 'user',
            `instagram` VARCHAR(255) DEFAULT NULL,
            `youtube` VARCHAR(255) DEFAULT NULL,
            `twitter` VARCHAR(255) DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<p style='font-family:Inter,sans-serif;'>✅ Tabel 'users' berhasil dibuat</p>";

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `categories` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `nama` VARCHAR(100) NOT NULL,
            `slug` VARCHAR(100) NOT NULL UNIQUE,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<p style='font-family:Inter,sans-serif;'>✅ Tabel 'categories' berhasil dibuat</p>";

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `news` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `judul` VARCHAR(255) NOT NULL,
            `slug` VARCHAR(255) NOT NULL UNIQUE,
            `konten` TEXT NOT NULL,
            `thumbnail` VARCHAR(255) DEFAULT NULL,
            `category_id` INT DEFAULT NULL,
            `author_id` INT NOT NULL,
            `status` ENUM('draft','published') DEFAULT 'draft',
            `views` INT DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
            FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<p style='font-family:Inter,sans-serif;'>✅ Tabel 'news' berhasil dibuat</p>";

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `gallery` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `judul` VARCHAR(255) NOT NULL,
            `deskripsi` TEXT DEFAULT NULL,
            `gambar` VARCHAR(255) NOT NULL,
            `author_id` INT NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<p style='font-family:Inter,sans-serif;'>✅ Tabel 'gallery' berhasil dibuat</p>";

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `settings` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `key_name` VARCHAR(100) NOT NULL UNIQUE,
            `value` TEXT DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "<p style='font-family:Inter,sans-serif;'>✅ Tabel 'settings' berhasil dibuat</p>";

    // Insert default admin
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT IGNORE INTO `users` (`nama_lengkap`, `email`, `password`, `role`, `bio`) VALUES (?, ?, ?, 'admin', ?)");
    $stmt->execute(['Administrator', 'admin@kim.portal', $adminPassword, 'Administrator Portal KIM']);
    echo "<p style='font-family:Inter,sans-serif;'>✅ Admin default dibuat (admin@kim.portal / admin123)</p>";

    // Insert default categories
    $categories = [
        ['Umum', 'umum'],
        ['UMKM', 'umkm'],
        ['Pariwisata', 'pariwisata'],
        ['Teknologi', 'teknologi'],
        ['Pertanian', 'pertanian'],
        ['Pendidikan', 'pendidikan'],
    ];
    $stmt = $pdo->prepare("INSERT IGNORE INTO `categories` (`nama`, `slug`) VALUES (?, ?)");
    foreach ($categories as $cat) {
        $stmt->execute($cat);
    }
    echo "<p style='font-family:Inter,sans-serif;'>✅ 6 kategori default berhasil ditambahkan</p>";

    // Insert sample news
    $adminId = $pdo->query("SELECT id FROM users WHERE email='admin@kim.portal'")->fetchColumn();

    $sampleNews = [
        [
            'Transformasi Digital untuk Masyarakat Indonesia yang Lebih Maju',
            'transformasi-digital-untuk-masyarakat-indonesia-yang-lebih-maju',
            '<p>Program transformasi digital terus digalakkan oleh pemerintah Indonesia sebagai bagian dari visi Indonesia Emas 2045. Melalui berbagai inisiatif, masyarakat di seluruh pelosok nusantara diharapkan dapat merasakan manfaat dari kemajuan teknologi digital.</p><p>Menteri Komunikasi dan Digital menyampaikan bahwa infrastruktur digital telah diperluas hingga mencakup lebih dari 90% wilayah Indonesia. Jaringan internet kini telah menjangkau daerah-daerah terpencil, termasuk wilayah 3T (Terdepan, Terluar, Tertinggal).</p><p>"Kami berkomitmen untuk memastikan bahwa tidak ada satu pun warga negara yang tertinggal dalam revolusi digital ini," ujar Menteri dalam konferensi pers yang digelar di Jakarta.</p><p>Program literasi digital juga menjadi fokus utama, dengan peluncuran berbagai program pelatihan yang menyasar masyarakat umum, UMKM, hingga aparatur pemerintah daerah.</p>',
            1, $adminId, 'published'
        ],
        [
            'UMKM Go Digital: Ribuan Pelaku Usaha Kecil Bertransformasi Online',
            'umkm-go-digital-ribuan-pelaku-usaha-kecil-bertransformasi-online',
            '<p>Ribuan pelaku UMKM di Indonesia kini telah berhasil bertransformasi ke ranah digital. Program "UMKM Go Digital" yang diluncurkan pemerintah berhasil membawa lebih dari 5.000 UMKM ke platform e-commerce dalam kurun waktu satu tahun terakhir.</p><p>Keberhasilan ini tidak lepas dari peran komunitas informasi masyarakat (KIM) yang aktif memberikan bimbingan teknis dan pendampingan kepada para pelaku usaha kecil di berbagai daerah.</p><p>Salah satu peserta program, Ibu Siti dari Yogyakarta, mengungkapkan bahwa omzetnya meningkat hingga 300% sejak memasarkan produk batiknya secara online. "Dulu saya hanya menjual di pasar tradisional, sekarang pesanan datang dari seluruh Indonesia," ujarnya dengan bangga.</p>',
            2, $adminId, 'published'
        ],
        [
            'Potensi Wisata Digital: Mempromosikan Keindahan Nusantara Lewat Teknologi',
            'potensi-wisata-digital-mempromosikan-keindahan-nusantara-lewat-teknologi',
            '<p>Sektor pariwisata Indonesia memasuki era baru dengan pemanfaatan teknologi digital sebagai alat promosi utama. Virtual tour, augmented reality, dan platform booking digital menjadi senjata baru dalam menarik wisatawan domestik maupun mancanegara.</p><p>Kementerian Pariwisata dan Ekonomi Kreatif meluncurkan program "Wonderful Digital Indonesia" yang menampilkan 100 destinasi wisata unggulan dalam format virtual yang dapat diakses dari seluruh dunia.</p><p>Langkah ini juga mendorong masyarakat lokal untuk aktif terlibat dalam pembuatan konten wisata yang autentik dan menarik melalui media sosial dan platform digital lainnya.</p>',
            3, $adminId, 'published'
        ],
        [
            'Inovasi Pertanian Cerdas: Petani Milenial Manfaatkan IoT dan AI',
            'inovasi-pertanian-cerdas-petani-milenial-manfaatkan-iot-dan-ai',
            '<p>Generasi muda Indonesia mulai melirik sektor pertanian dengan pendekatan yang berbeda. Dengan memanfaatkan Internet of Things (IoT), kecerdasan buatan (AI), dan drone, mereka mengubah wajah pertanian tradisional menjadi smart farming yang efisien dan berkelanjutan.</p><p>Di Kabupaten Malang, sekelompok petani milenial berhasil meningkatkan produktivitas padi hingga 40% dengan menggunakan sensor kelembaban tanah dan sistem irigasi otomatis berbasis IoT.</p><p>Program KIM di daerah tersebut turut berperan dalam menyebarkan informasi dan pelatihan tentang teknologi pertanian modern kepada para petani setempat.</p>',
            5, $adminId, 'published'
        ],
        [
            'Forum Literasi Digital Perkuat Peran Masyarakat dalam Komunikasi Publik',
            'forum-literasi-digital-perkuat-peran-masyarakat-dalam-komunikasi-publik',
            '<p>Forum Literasi Digital Nasional 2026 resmi dibuka di Bandung dengan dihadiri lebih dari 2.000 peserta dari seluruh Indonesia. Acara ini bertujuan untuk memperkuat peran masyarakat dalam komunikasi publik melalui peningkatan literasi digital.</p><p>Berbagai workshop dan seminar digelar selama tiga hari, mencakup topik-topik seperti keamanan siber, etika bermedia sosial, verifikasi informasi, hingga pembuatan konten digital yang positif dan informatif.</p><p>"Literasi digital bukan hanya tentang kemampuan menggunakan teknologi, tetapi juga tentang bijak dalam bermedia dan menyebarkan informasi yang benar," kata narasumber dalam sesi pembukaan.</p>',
            6, $adminId, 'published'
        ],
        [
            'Pemerintah Luncurkan Platform Digital Terpadu untuk Layanan Publik',
            'pemerintah-luncurkan-platform-digital-terpadu-untuk-layanan-publik',
            '<p>Pemerintah Indonesia resmi meluncurkan platform digital terpadu yang mengintegrasikan berbagai layanan publik dalam satu ekosistem digital. Platform ini diharapkan dapat mempermudah akses masyarakat terhadap layanan administrasi, kesehatan, pendidikan, dan sosial.</p><p>Platform ini dilengkapi dengan fitur single sign-on (SSO), sehingga masyarakat hanya perlu satu akun untuk mengakses berbagai layanan pemerintah. Keamanan data dijamin dengan enkripsi end-to-end dan standar keamanan internasional.</p><p>Pada tahap awal, platform ini telah terintegrasi dengan 50 layanan dari 15 kementerian dan lembaga. Diharapkan pada akhir tahun 2026, seluruh layanan publik akan tersedia dalam platform ini.</p>',
            4, $adminId, 'published'
        ],
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO `news` (`judul`, `slug`, `konten`, `category_id`, `author_id`, `status`, `views`) VALUES (?, ?, ?, ?, ?, ?, FLOOR(RAND()*500)+50)");
    foreach ($sampleNews as $news) {
        $stmt->execute($news);
    }
    echo "<p style='font-family:Inter,sans-serif;'>✅ 6 berita sample berhasil ditambahkan</p>";

    // Insert default settings
    $settings = [
        ['site_name', 'KIM Portal'],
        ['site_description', 'Komunitas Informasi Masyarakat - Portal Berita & Informasi'],
        ['site_tagline', 'Bersama Masyarakat Indonesia Tingkatkan Reputasi Bangsa'],
    ];
    $stmt = $pdo->prepare("INSERT IGNORE INTO `settings` (`key_name`, `value`) VALUES (?, ?)");
    foreach ($settings as $s) {
        $stmt->execute($s);
    }
    echo "<p style='font-family:Inter,sans-serif;'>✅ Settings default berhasil ditambahkan</p>";

    echo "<br><h3 style='font-family:Inter,sans-serif;color:#28a745;'>🎉 Setup selesai! <a href='/kim/'>Buka Website →</a></h3>";
    echo "<p style='font-family:Inter,sans-serif;color:#666;'>Silakan hapus file setup.php ini setelah selesai setup.</p>";

} catch (PDOException $e) {
    echo "<h2 style='font-family:Inter,sans-serif;color:red;'>❌ Error: " . $e->getMessage() . "</h2>";
}
