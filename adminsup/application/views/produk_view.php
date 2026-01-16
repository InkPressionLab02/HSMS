<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Manajemen Data Produk</h3>
            <p class="text-secondary">Kelola stok dan harga barang toko Anda secara real-time.</p>
        </div>
        <a href="<?= site_url('produk/tambah') ?>" class="btn btn-warning fw-bold text-white rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i> Tambah Produk
        </a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php
    $id_user = $this->session->userdata('id_user');
    $status = $this->M_auth->get_user_subscription($id_user);
    $total_produk = $this->M_auth->count_produk_user($id_user);
    ?>

    <?php if ($status == 'training'): ?>
        <div class="alert alert-info border-0 shadow-sm d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-info-circle-fill me-2"></i>
                Status Akun: <b>Training</b> (Terbatas). Produk: <b><?= $total_produk ?>/50</b>
            </span>
            <a href="<?= site_url('langganan') ?>" class="btn btn-sm btn-primary rounded-pill">Upgrade Premium</a>
        </div>
    <?php endif; ?>

    <div class="card card-table p-4 bg-white border-0 shadow-sm" style="border-radius: 15px;">

        <form action="<?= site_url('produk') ?>" method="GET" class="mb-4">
            <div class="input-group" style="max-width: 450px;">
                <input type="text" name="search" class="form-control border-end-0" placeholder="Cari nama produk atau ID..." value="<?= $this->input->get('search') ?>" style="border-radius: 10px 0 0 10px;">
                <button class="btn btn-warning text-white px-3" type="submit" style="border-radius: 0 10px 10px 0;">
                    <i class="bi bi-search"></i>
                </button>
                <?php if ($this->input->get('search')): ?>
                    <a href="<?= site_url('produk') ?>" class="btn btn-light ms-2 rounded-pill shadow-sm border"><i class="bi bi-x-lg"></i> Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="font-size: 0.85rem; text-transform: uppercase; color: #6c757d;">ID</th>
                        <th style="font-size: 0.85rem; text-transform: uppercase; color: #6c757d;">Gambar</th>
                        <th style="font-size: 0.85rem; text-transform: uppercase; color: #6c757d;">Nama Produk</th>
                        <th style="font-size: 0.85rem; text-transform: uppercase; color: #6c757d;">Satuan</th>
                        <th style="font-size: 0.85rem; text-transform: uppercase; color: #6c757d;">Stok</th>
                        <th style="font-size: 0.85rem; text-transform: uppercase; color: #6c757d;">Harga Jual</th>
                        <th class="text-center" style="font-size: 0.85rem; text-transform: uppercase; color: #6c757d;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($produk)): foreach ($produk as $p): ?>
                            <tr>
                                <td class="ps-3"><span class="text-secondary small fw-bold">#<?= $p['id_produk'] ?></span></td>
                                <td>
                                    <img src="<?= base_url('assets/img/produk/' . $p['foto_produk']) ?>"
                                        alt="produk"
                                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 0.95rem;"><?= $p['nama_produk'] ?></div>
                                    <small class="text-muted">Modal: Rp <?= number_format($p['harga_modal'], 0, ',', '.') ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= $p['satuan_produk'] ?></span></td>
                                <td>
                                    <?php if ($p['stok_produk'] <= $p['stok_minimal']): ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-2">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Sisa <?= $p['stok_produk'] ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-2">
                                            <?= $p['stok_produk'] ?> Tersedia
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-primary">Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <a href="<?= site_url('produk/edit/' . $p['id_produk']) ?>" class="btn btn-sm btn-outline-primary rounded-pill me-1" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= site_url('produk/hapus/' . $p['id_produk']) ?>"
                                        class="btn btn-sm btn-outline-danger rounded-pill"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-box-seam text-secondary opacity-25" style="font-size: 3rem;"></i>
                                <p class="text-secondary mt-2">Ups! Produk tidak ditemukan.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>