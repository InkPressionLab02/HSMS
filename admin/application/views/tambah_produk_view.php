<!DOCTYPE html>
<html lang="id">

<head>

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
            font-size: 0.9rem;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #e0e0e0;
        }

        .btn-save {
            background-color: var(--sidebar-bg);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 700;
            color: white;
        }

        .btn-save:hover {
            background-color: #e09800;
        }
    </style>
</head>

<body>


    <div class="main-content">
        <div class="mb-4">
            <a href="<?= site_url('produk') ?>" class="text-decoration-none text-secondary small"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Produk</a>
            <h3 class="fw-bold mt-2">Tambah Produk Baru</h3>
        </div>

        <div class="card card-form p-4 p-md-5">
            <?= form_open_multipart('produk/simpan') ?>
            <div class="row">
                <div class="col-md-6 border-end pe-md-4">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Beras Pandan Wangi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori Produk</label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?= $k['id_kategori'] ?>">
                                    <?= $k['nama_kategori'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Satuan (Contoh: Pcs, Kg, Dus)</label>
                        <input type="text" name="satuan_produk" class="form-control" placeholder="Pcs" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Produk</label>
                        <input type="file" name="foto_produk" class="form-control">
                        <small class="text-muted">Format: JPG/PNG, Maks: 2MB</small>
                    </div>
                </div>

                <div class="col-md-6 ps-md-4">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Harga Modal (Rp)</label>
                            <input type="number" name="harga_modal" class="form-control" placeholder="0" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Harga Jual (Rp)</label>
                            <input type="number" name="harga_jual" class="form-control" placeholder="0" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Stok Awal</label>
                            <input type="number" name="stok_produk" class="form-control" placeholder="0" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Stok Minimal</label>
                            <input type="number" name="stok_minimal" class="form-control" placeholder="5" required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-save w-100">
                            <i class="bi bi-check-circle me-2"></i> Simpan Produk
                        </button>
                    </div>

                </div>
            </div>
            <?= form_close() ?>
        </div>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>