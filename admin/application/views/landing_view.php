<?php
// ==========================================
// 1. DEFINISI VARIABEL & LOGIKA FALLBACK (PHP 5.6 COMPATIBLE)
// ==========================================

// Helper function sederhana untuk cek data agar kode lebih rapi (Kompatibel PHP 5.6)
function check_val($val, $default = '')
{
    // Memastikan $val adalah object atau array sebelum isset/empty
    if (is_object($val) || is_array($val)) {
        return (isset($val) && !empty($val)) ? $val : $default;
    }
    // Untuk string/null
    return (!empty($val)) ? $val : $default;
}

// Data Profil & Settings
$site_name   = check_val($settings->site_name, check_val($profil->nama_toko, 'HSMS'));
$tagline     = check_val($settings->site_tagline);
$desc        = check_val($settings->site_description, check_val($profil->deskripsi_website));
$footer_desc = check_val($settings->footer_description, 'Sistem manajemen toko terbaik.');

// Kontak & Deskripsi Toko
$email_toko  = check_val($profil->email_toko, 'hsmshubungi@gmail.com');
$hp_toko     = check_val($profil->nomor_hp, '0829-2345-2121');
$alamat_toko = check_val($profil->alamat_toko, 'Jalan Kabupaten Kronggahan II, Sleman, Yogyakarta');
$desc_toko   = check_val($profil->deskripsi_toko, 'Urusan toko jadi mulus tanpa kendala! Stok, transaksi, dan laporan kini terpusat dan terkelola dalam satu sistem.');

// ==========================================
// 2. PENGATURAN GAMBAR (SEMUA DI FOLDER ASSETS/)
// ==========================================

// Base URL Assets (Diubah agar konsisten dengan base_url() CodeIgniter)
$asset_url = base_url('../assets/');

// Logic Logo
$logo_file = !empty($settings->logo) ? $settings->logo : (!empty($profil->foto_profil) ? $profil->foto_profil : 'default_logo.png');
$logo = $asset_url . $logo_file;

// Logic Favicon
$favicon_file = !empty($settings->favicon) ? $settings->favicon : 'default_favicon.ico';
$favicon = $asset_url . $favicon_file;

// Logic Hero Image (Background Besar di Atas) - Sesuai visual dari toko/gudang
// Mengambil dari hero_image settings, atau fallback ke gambar visual yang dimuat
$hero_file = !empty($settings->hero_image) ? $settings->hero_image : 'hero_default.jpg';
$hero = $asset_url . $hero_file;

// Logic Gambar Tentang Kami (Di bawah Hero, gambar orang belanja/grocer)
$about_file = !empty($profil->gambar_about) ? $profil->gambar_about : 'grocer1.jpg'; // Mengganti dengan nama file di assets/
$about_img = $asset_url . $about_file;

// Variabel default gambar untuk Blog (Pastikan file ini ada di assets/)
$default_blog_img = $asset_url . 'blog_stok.jpg';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title><?= htmlentities($site_name . ' - ' . $tagline) ?></title>
    <meta name="description" content="<?= htmlentities($desc) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href="<?= $favicon ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            color: #222;
            padding-top: 76px;
        }

        /* Hero Section Dynamic Background (Menggunakan warna khas template: Oranye) */
        .hero {
            /* Gambar hero_default.jpg di assets/ */
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('<?= $hero ?>') center/cover no-repeat;
            min-height: 520px;
            display: flex;
            align-items: center;
            color: #fff;
        }

        .hero h1 {
            font-weight: 800;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .features .card {
            border-radius: 12px;
            overflow: hidden;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .features .card:hover {
            transform: translateY(-5px);
        }

        .feature-card-img {
            height: 170px;
            object-fit: cover;
        }

        /* Footer Styling */
        footer {
            background: #f6a800;
            color: #fff;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.95);
            text-decoration: none;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        /* Blog Card Styling */
        .blog-card {
            border: 1px solid #eee;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }

        .blog-card img {
            height: 180px;
            object-fit: cover;
        }

        /* Navbar Image */
        .navbar-brand img {
            object-fit: cover;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= site_url('landing') ?>">
                <img src="<?= $logo ?>" alt="logo" height="42" width="42" class="me-2 rounded-circle">
                <div class="d-none d-lg-block">
                    <div style="font-weight:800; color:#333; line-height: 1.2;"><?= htmlentities($site_name) ?></div>
                    <small style="color:#666; font-size: 0.75rem;"><?= htmlentities($tagline) ?></small>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a href="#home" class="nav-link">Beranda</a></li>
                    <li class="nav-item"><a href="#fitur" class="nav-link">Fitur</a></li>
                    <li class="nav-item"><a href="#blog" class="nav-link">Blog</a></li>
                    <li class="nav-item"><a href="#tentang" class="nav-link">Tentang Kami</a></li>
                    <li class="nav-item"><a href="<?= site_url('registrasi') ?>" class="btn btn-primary text-white btn-sm ms-3 rounded-pill px-4">REGISTRASI</a></li>
                    <li class="nav-item"><a href="<?= site_url('login') ?>" class="btn btn-warning text-white btn-sm ms-3 rounded-pill px-4">LOGIN</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header id="home" class="hero">
        <div class="container text-center">
            <h1 class="display-4 mb-3"><?= htmlentities($site_name) ?></h1>
            <p class="lead mb-4"><?= htmlentities($desc) ?></p>
            <a href="<?= site_url('registrasi') ?>" class="btn btn-warning btn-lg rounded-pill text-white px-5 shadow-lg">Coba Gratis</a>
        </div>
    </header>

    <main class="mt-5">

        <section id="tentang" class="py-5">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <img src="<?= $about_img ?>" class="img-fluid rounded-4 shadow-lg" alt="Kelola Toko Lebih Mudah">
                    </div>
                    <div class="col-lg-6">
                        <h3 class="fw-bold mb-3">Kelola Toko Lebih Mudah, Tanpa Ribet!</h3>
                        <p class="text-muted mb-4"><?= htmlentities($desc_toko) ?></p>

                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex">
                                <i class="bi bi-check-circle-fill text-warning me-2 fs-5"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Toko Lebih Rapi, Keuntungan Lebih Terpantau</h6>
                                    <small class="text-muted">Bisnis yang menggunakan HSMS terbukti lebih efisien dan hemat waktu dalam pengelolaan stok serta laporan keuangan.</small>
                                </div>
                            </li>

                            <li class="mb-3 d-flex">
                                <i class="bi bi-check-circle-fill text-warning me-2 fs-5"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Catat Penjualan Harian Otomatis, Laporan Langsung Jadi!</h6>
                                    <small class="text-muted">Tidak perlu lagi hitung manual, semua transaksi langsung tersimpan dan bisa diakses kapan saja.</small>
                                </div>
                            </li>

                            <li class="mb-3 d-flex">
                                <i class="bi bi-check-circle-fill text-warning me-2 fs-5"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Semua Operasional Toko dalam Satu Sistem.</h6>
                                    <small class="text-muted">Dari pencatatan stok hingga laporan laba rugi, semuanya otomatis dan mudah digunakan bahkan untuk pemilik toko kecil.</small>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section id="fitur" class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Fitur Unggulan</h2>
                    <p class="text-muted">Apa yang bisa HSMS lakukan untuk Anda?</p>
                </div>

                <div class="row g-4 features">
                    <?php
                    // Array Fitur Statis. Nama file ini harus ada di folder assets/
                    $features = [
                        ['img' => 'blog_stok.jpg',       'title' => 'Manajemen Barang',    'desc' => 'Mengatur & memantau persediaan barang di sistem dan gudang.'],
                        ['img' => 'blog_qris.jpg',       'title' => 'Pembayaran Digital',  'desc' => 'Terima pembayaran QRIS, E-Wallet, dan Transfer dengan mudah.'],
                        ['img' => 'blog_keuangan.jpg',   'title' => 'Laporan Toko',         'desc' => 'Analisa laba rugi dan laporan keuangan real-time kapan saja.'],
                        ['img' => 'blog_pengeluaran.jpg', 'title' => 'Riwayat Pengeluaran', 'desc' => 'Catat operasional dan pantau pengeluaran toko agar hemat.']
                    ];

                    foreach ($features as $f):
                        $f_img = $asset_url . $f['img'];
                    ?>
                        <div class="col-md-6 col-lg-3">
                            <div class="card h-100">
                                <img src="<?= $f_img ?>" class="feature-card-img card-img-top" alt="<?= $f['title'] ?>" onerror="this.onerror=null;this.src='<?= $asset_url ?>default_feature.jpg';">
                                <div class="card-body">
                                    <h6 class="card-title fw-bold"><?= $f['title'] ?></h6>
                                    <p class="card-text small text-muted"><?= $f['desc'] ?></p>
                                    <a href="#" class="text-decoration-none small text-warning fw-bold">Selengkapnya →</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center mt-4">
                    <a href="#blog" class="btn btn-lg btn-outline-warning rounded-pill px-5 fw-bold">Kunjungi Blog</a>
                </div>
            </div>
        </section>

        <section id="blog" class="py-5">
            <div class="container">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <h4 class="fw-bold mb-0">Blog & Berita Terbaru</h4>
                    <a href="<?= site_url('blog') ?>" class="small text-warning text-decoration-none fw-bold">Lihat Semua Artikel »</a>
                </div>

                <div class="row g-4">
                    <?php if (!empty($blogs)): foreach ($blogs as $b):
                            // Logika Gambar
                            $img_name = isset($b->gambar_header_blog) ? $b->gambar_header_blog : '';
                            $bimg = (!empty($img_name)) ? $asset_url . $img_name : $default_blog_img;

                            // Membuat link detail menggunakan slug (asumsi ada kolom slug di tabel blog)
                            // Jika tidak ada slug, ganti $b->slug menjadi $b->id_blog
                            $url_detail = site_url('blog/detail/' . $b->slug);
                    ?>
                            <div class="col-md-4">
                                <div class="card blog-card h-100">
                                    <a href="<?= $url_detail ?>">
                                        <img src="<?= $bimg ?>" class="card-img-top" alt="<?= htmlentities($b->judul_blog) ?>" onerror="this.onerror=null;this.src='<?= $default_blog_img ?>';">
                                    </a>
                                    <div class="card-body d-flex flex-column">
                                        <small class="text-warning fw-bold mb-2">
                                            <i class="bi bi-calendar-check me-1"></i> <?= date('d M Y', strtotime($b->tanggal_blog)) ?>
                                        </small>
                                        <h5 class="card-title fs-6 fw-bold">
                                            <a href="<?= $url_detail ?>" class="text-decoration-none text-dark"><?= htmlentities($b->judul_blog) ?></a>
                                        </h5>
                                        <p class="small text-muted flex-grow-1">
                                            <?= word_limiter(strip_tags($b->isi_blog), 15) ?>
                                        </p>
                                        <a href="<?= $url_detail ?>" class="btn btn-outline-warning btn-sm w-100 mt-2">Baca Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach;
                    else: ?>
                        <div class="col-12 text-center py-5">
                            <div class="mb-3"><i class="bi bi-journal-x fs-1 text-muted"></i></div>
                            <p class="text-muted">Belum ada artikel berita saat ini.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

    </main>

    <footer class="pt-5 pb-4">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-4">
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?= $logo ?>" alt="logo" height="40" class="me-2 bg-white rounded-circle p-1">
                        <h5 class="mb-0 fw-bold"><?= htmlentities($site_name) ?></h5>
                    </div>
                    <p class="small opacity-75">
                        <?= htmlentities($footer_desc) ?>
                    </p>
                </div>

                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Layanan</h6>
                    <ul class="list-unstyled small opacity-75 footer-links">
                        <li class="mb-2"><a href="#">Point of Sale</a></li>
                        <li class="mb-2"><a href="#">Manajemen Barang</a></li>
                        <li class="mb-2"><a href="#">Laporan Keuangan</a></li>
                        <li class="mb-2"><a href="#">Transaksi Digital</a></li>
                        <li class="mb-2"><a href="#">Laporan Bisnis</a></li>
                        <li class="mb-2"><a href="#">Laporan Pengeluaran</a></li>
                    </ul>
                </div>

                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Hubungi Kami</h6>
                    <p class="small mb-1"><i class="bi bi-envelope me-2"></i> <?= htmlentities($email_toko) ?></p>
                    <p class="small mb-1"><i class="bi bi-whatsapp me-2"></i> <?= htmlentities($hp_toko) ?></p>
                    <p class="small opacity-75 mt-2"><?= htmlentities($alamat_toko) ?></p>

                    <div class="mt-3 social-icons">
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', htmlentities($hp_toko)) ?>" target="_blank" class="me-3 text-white fs-4" title="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="#" target="_blank" class="me-3 text-white fs-4" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" target="_blank" class="me-3 text-white fs-4" title="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-top border-warning mt-4 pt-4 text-center small opacity-75">
                &copy; <?= date('Y') ?> <strong><?= htmlentities($site_name) ?></strong>. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>