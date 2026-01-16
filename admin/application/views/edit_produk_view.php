<div class="main-content">
    <div class="mb-4">
        <a href="<?= site_url('produk') ?>" class="text-decoration-none text-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        <h3 class="fw-bold mt-2">Edit Produk: <?= $produk['nama_produk'] ?></h3>
    </div>

    <div class="card p-4 border-0 shadow-sm" style="border-radius: 20px;">
        <?= form_open_multipart('produk/update') ?>
        <input type="hidden" name="id_produk" value="<?= $produk['id_produk'] ?>">
        <input type="hidden" name="foto_lama" value="<?= $produk['foto_produk'] ?>">

        <div class="row">
            <div class="col-md-6 border-end">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="<?= $produk['nama_produk'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Kategori Produk</label>
                    <select name="id_kategori" class="form-select" required>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id_kategori'] ?>" <?= ($k['id_kategori'] == $produk['id_kategori']) ? 'selected' : '' ?>>
                                <?= $k['nama_kategori'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Satuan</label>
                    <input type="text" name="satuan_produk" class="form-control" value="<?= $produk['satuan_produk'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Ganti Foto</label><br>
                    <img src="<?= base_url('assets/img/produk/' . $produk['foto_produk']) ?>" width="80" class="rounded border mb-2">
                    <input type="file" name="foto_produk" class="form-control">
                </div>
            </div>

            <div class="col-md-6 ps-md-4">
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Harga Modal</label>
                        <input type="number" name="harga_modal" class="form-control" value="<?= $produk['harga_modal'] ?>" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control" value="<?= $produk['harga_jual'] ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Stok Sekarang</label>
                        <input type="number" name="stok_produk" class="form-control" value="<?= $produk['stok_produk'] ?>" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Stok Minimal</label>
                        <input type="number" name="stok_minimal" class="form-control" value="<?= $produk['stok_minimal'] ?>" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-warning w-100 text-white fw-bold mt-4 py-2 rounded-pill">Update Produk</button>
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