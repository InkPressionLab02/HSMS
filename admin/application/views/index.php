<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Blog - <?= $site_name ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; padding-top: 80px; }
        .card-img-top { height: 200px; object-fit: cover; }
    </style>
</head>
<body>

<div class="container mb-5">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">Semua Artikel Blog</h2>
            <p class="text-muted">Informasi dan berita terbaru dari <?= $site_name ?></p>
        </div>
    </div>

    <div class="row g-4">
        <?php if (!empty($blogs)): foreach ($blogs as $b): 
            $url_detail = site_url('admin/blog/detail/' . $b->slug);
            $img = !empty($b->gambar_header_blog) ? base_url('../assets/' . $b->gambar_header_blog) : base_url('../assets/blog_stok.jpg');
        ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="<?= $img ?>" class="card-img-top" alt="<?= htmlentities($b->judul_blog) ?>">
                    <div class="card-body">
                        <small class="text-warning fw-bold"><?= date('d M Y', strtotime($b->tanggal_blog)) ?></small>
                        <h5 class="card-title fw-bold mt-2"><?= htmlentities($b->judul_blog) ?></h5>
                        <p class="card-text text-muted small">
                            <?= substr(strip_tags($b->isi_blog), 0, 100) ?>...
                        </p>
                        <a href="<?= $url_detail ?>" class="btn btn-warning btn-sm rounded-pill px-4">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        <?php endforeach; else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada artikel yang diterbitkan.</p>
                <a href="<?= site_url('landing') ?>" class="btn btn-outline-secondary">Kembali ke Beranda</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>