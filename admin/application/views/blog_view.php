<?php
function check_val($val, $default = '') {
    return (!empty($val)) ? $val : $default;
}
$site_name   = "STORE HSMS"; 
$asset_url   = base_url('../assets/'); 
$default_blog_img = $asset_url . 'blog_stok.jpg'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?= $title ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; padding-top: 90px; background-color: #f8f9fa; }
        .navbar { background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .blog-header { background: #f6a800; color: white; padding: 60px 0; margin-bottom: 50px; }
        .card-blog { border: none; border-radius: 15px; transition: 0.3s; height: 100%; box-shadow: 0 5px 15px rgba(0,0,0,0.05); display: flex; flex-direction: column; }
        .card-blog:hover { transform: translateY(-10px); }
        .card-blog img { height: 200px; object-fit: cover; border-radius: 15px 15px 0 0; }
        footer { background:#f6a800; color:#fff; margin-top: 50px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= site_url('landing') ?>">
            <span class="fw-bold text-warning"><i class="bi bi-shop me-2"></i><?= $site_name ?></span>
        </a>
        <div class="ms-auto">
            <a href="<?= site_url('landing') ?>" class="btn btn-outline-warning btn-sm rounded-pill px-4">Kembali ke Beranda</a>
        </div>
    </div>
</nav>

<header class="blog-header text-center">
    <div class="container">
        <h1 class="fw-bold display-5">Blog & Berita Toko</h1>
        <p class="lead">Tips, trik, dan informasi terbaru seputar manajemen bisnis Anda.</p>
    </div>
</header>

<div class="container mb-5">
    <div class="row g-4">
        <?php if (!empty($blogs)): foreach ($blogs as $b): 
            $bimg = (!empty($b->gambar_header_blog)) ? $asset_url . $b->gambar_header_blog : $default_blog_img;
        ?>
            <div class="col-md-4">
                <div class="card card-blog">
                    <img src="<?= $bimg ?>" class="card-img-top" alt="<?= $b->judul_blog ?>" onerror="this.src='<?= $default_blog_img ?>'">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2 text-warning small">
                            <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($b->tanggal_blog)) ?>
                        </div>
                        <h5 class="card-title fw-bold"><?= htmlentities($b->judul_blog) ?></h5>
                        <p class="card-text text-muted small">
                            <?= word_limiter(strip_tags($b->isi_blog), 20) ?>
                        </p>
                        <div class="mt-auto">
                            <hr>
                            <a href="<?= site_url('blog/detail/' . $b->slug) ?>" class="btn btn-warning btn-sm text-white w-100 rounded-pill">Baca Artikel</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-newspaper display-1 text-muted"></i>
                <p class="mt-3 text-muted">Belum ada artikel yang diterbitkan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<footer class="py-4 text-center">
    <div class="container">
        <small>&copy; <?= date('Y') ?> <?= $site_name ?>. All rights reserved.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>