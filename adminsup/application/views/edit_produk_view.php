<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>

        body {
            background-color: #f4f7f6;
            font-family: 'Poppins', sans-serif;
        }


        .main-content {
            margin-left: 250px;
            padding: 40px;
        }

        .card-form {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            background: white;
        }

        .form-label {
            font-weight: 600;
            color: #555;
        }

        .preview-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>



    <div class="main-content">
        <div class="mb-4">
            <a href="<?= site_url('produk') ?>" class="text-decoration-none text-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            <h3 class="fw-bold mt-2">Edit Produk: <?= $produk['nama_produk'] ?></h3>
        </div>

        <div class="card card-form p-4">
            <?= form_open_multipart('produk/update') ?>
            <input type="hidden" name="id_produk" value="<?= $produk['id_produk'] ?>">
            <input type="hidden" name="foto_lama" value="<?= $produk['foto_produk'] ?>">

            <div class="row">
                <div class="col-md-6 border-end">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" value="<?= $produk['nama_produk'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori Produk</label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= $k['id_kategori'] ?>" <?= ($k['id_kategori'] == $produk['id_kategori']) ? 'selected' : '' ?>>
                                    <?= $k['nama_kategori'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Kategori belum ada? <a href="<?= site_url('kategori') ?>">Tambah disini</a></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Satuan</label>
                        <input type="text" name="satuan_produk" class="form-control" value="<?= $produk['satuan_produk'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ganti Foto Produk</label><br>
                        <img src="<?= base_url('assets/img/produk/' . $produk['foto_produk']) ?>" class="preview-img border" alt="old">
                        <input type="file" name="foto_produk" class="form-control">
                    </div>
                </div>

                <div class="col-md-6 ps-md-4">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Harga Modal</label>
                            <input type="number" name="harga_modal" class="form-control" value="<?= $produk['harga_modal'] ?>" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Harga Jual</label>
                            <input type="number" name="harga_jual" class="form-control" value="<?= $produk['harga_jual'] ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Stok Sekarang</label>
                            <input type="number" name="stok_produk" class="form-control" value="<?= $produk['stok_produk'] ?>" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Stok Minimal</label>
                            <input type="number" name="stok_minimal" class="form-control" value="<?= $produk['stok_minimal'] ?>" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 text-white fw-bold mt-4 py-2">Update Produk</button>
                </div>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</body>

</html>