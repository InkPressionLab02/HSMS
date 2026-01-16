<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Manajemen Data Produk</h3>
            <p class="text-secondary">
                <?php
                $id_user = $this->session->userdata('id_user');
                $status = $this->M_auth->get_user_subscription($id_user);
                $total = $this->M_auth->count_produk_user($id_user);
                ?>
                Status Akun: <span class="badge <?= ($status == 'premium') ? 'bg-primary' : 'bg-secondary' ?>"><?= ucfirst($status) ?></span>
                <?php if ($status == 'training'): ?>
                    <br><small class="text-danger">Kuota Produk: <?= $total ?> / 20</small>
                <?php endif; ?>
            </p>
        </div>

        <a href="<?= site_url('produk/tambah') ?>" class="btn btn-warning fw-bold text-white rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i> Tambah Produk
        </a>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <div class="card p-4 bg-white border-0 shadow-sm" style="border-radius: 15px;">
        <form action="<?= site_url('produk') ?>" method="GET" class="mb-4">
            <div class="input-group" style="max-width: 450px;">
                <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="<?= $this->input->get('search') ?>">
                <button class="btn btn-warning text-white" type="submit"><i class="bi bi-search"></i></button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Stok</th>
                        <th>Harga Jual</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($produk)): foreach ($produk as $p): ?>
                            <tr>
                                <td>#<?= $p['id_produk'] ?></td>
                                <td><img src="<?= base_url('assets/img/produk/' . $p['foto_produk']) ?>" width="50" class="rounded"></td>
                                <td>
                                    <div class="fw-bold"><?= $p['nama_produk'] ?></div>
                                    <small class="text-muted">Modal: Rp <?= number_format($p['harga_modal'] ?? 0, 0, ',', '.') ?></small>
                                </td>
                                <td>
                                    <?php $stok_min = $p['stok_minimal'] ?? 0; ?>
                                    <span class="badge <?= ($p['stok_produk'] <= $stok_min) ? 'bg-danger' : 'bg-success' ?> bg-opacity-10 <?= ($p['stok_produk'] <= $stok_min) ? 'text-danger' : 'text-success' ?> px-3 py-2">
                                        <?= $p['stok_produk'] ?> <?= $p['satuan_produk'] ?>
                                    </span>
                                </td>
                                <td class="fw-bold text-primary">Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <a href="<?= site_url('produk/edit/' . $p['id_produk']) ?>" class="btn btn-sm btn-outline-primary rounded-pill"><i class="bi bi-pencil"></i></a>
                                    <a href="<?= site_url('produk/hapus/' . $p['id_produk']) ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Hapus?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>