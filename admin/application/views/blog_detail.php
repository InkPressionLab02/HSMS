<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?= $blog->judul_blog ?> - STORE HSMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary-color: #f6a800; --dark-color: #212529; }
        
        body { font-family: 'Poppins', sans-serif; background-color: #fff; color: #444; line-height: 1.8; }
        
        /* Navbar */
        .navbar { background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 15px 0; }
        .navbar-brand { font-weight: 700; color: var(--primary-color) !important; }

        /* Blog Header */
        .blog-header { padding-top: 120px; padding-bottom: 40px; background: #fdfdfd; }
        .breadcrumb-item a { color: var(--primary-color); text-decoration: none; font-size: 0.9rem; }
        .blog-title { font-weight: 800; font-size: 2.5rem; color: var(--dark-color); line-height: 1.2; }
        .blog-meta { font-size: 0.9rem; color: #888; display: flex; align-items: center; gap: 15px; }
        .blog-meta i { color: var(--primary-color); }

        /* Image */
        .main-img-container { margin-bottom: 40px; border-radius: 24px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .main-img { width: 100%; max-height: 500px; object-fit: cover; }

        /* Content Formatting */
        .blog-content { font-size: 1.1rem; color: #333; }
        .blog-content p { margin-bottom: 1.5rem; }
        .blog-content img { max-width: 100%; border-radius: 12px; margin: 20px 0; }
        .blog-content blockquote { 
            border-left: 5px solid var(--primary-color); 
            padding: 20px; 
            background: #fff9eb; 
            font-style: italic; 
            border-radius: 0 12px 12px 0;
            margin: 30px 0;
        }

        /* Sidebar & Extra */
        .share-box { border-top: 1px solid #eee; border-bottom: 1px solid #eee; padding: 20px 0; margin-top: 50px; }
        .footer-simple { background: #f8f9fa; padding: 40px 0; margin-top: 80px; border-top: 1px solid #eee; }

        @media (max-width: 768px) {
            .blog-title { font-size: 1.8rem; }
            .blog-header { padding-top: 100px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('landing') ?>">
            <i class="bi bi-shop me-2"></i>STORE HSMS
        </a>
        <div class="ms-auto">
            <a href="<?= site_url('blog') ?>" class="btn btn-outline-warning rounded-pill px-4 btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Blog
            </a>
        </div>
    </div>
</nav>

<article>
    <header class="blog-header">
        <div class="container" style="max-width: 900px;">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="<?= site_url('landing') ?>">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('blog') ?>">Blog</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Artikel</li>
                </ol>
            </nav>
            <h1 class="blog-title mb-4"><?= $blog->judul_blog ?></h1>
            <div class="blog-meta mb-4">
                <span><i class="bi bi-calendar3 me-2"></i><?= date('d F Y', strtotime($blog->tanggal_blog)) ?></span>
                <span><i class="bi bi-person me-2"></i>Admin HSMS</span>
                <span><i class="bi bi-clock me-2"></i>5 Menit Baca</span>
            </div>
        </div>
    </header>

    <div class="container" style="max-width: 900px;">
        <?php if(!empty($blog->gambar_header_blog)): ?>
            <div class="main-img-container">
                <img src="<?= base_url('../assets/' . $blog->gambar_header_blog) ?>" class="main-img" alt="<?= $blog->judul_blog ?>">
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="blog-content">
                    <?= $blog->isi_blog ?>
                </div>

                <div class="share-box d-flex align-items-center justify-content-between">
                    <span class="fw-bold small text-uppercase">Bagikan Artikel:</span>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-light btn-sm rounded-circle"><i class="bi bi-facebook text-primary"></i></a>
                        <a href="#" class="btn btn-light btn-sm rounded-circle"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="btn btn-light btn-sm rounded-circle"><i class="bi bi-whatsapp text-success"></i></a>
                        <a href="#" class="btn btn-light btn-sm rounded-circle"><i class="bi bi-link-45deg"></i></a>
                    </div>
                </div>

                <div class="mt-5 d-flex justify-content-between align-items-center p-4 bg-light rounded-4">
                    <div>
                        <small class="text-muted d-block">Ingin tahu lebih banyak?</small>
                        <a href="<?= site_url('blog') ?>" class="fw-bold text-dark text-decoration-none">Lihat Artikel Menarik Lainnya →</a>
                    </div>
                    <i class="bi bi-newspaper fs-1 text-warning opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</article>

<footer class="footer-simple text-center">
    <div class="container">
        <p class="mb-2 fw-bold text-warning">STORE HSMS</p>
        <p class="text-muted small mb-0">&copy; <?= date('Y') ?> Solusi Manajemen Toko Terbaik. Semua Hak Dilindungi.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>