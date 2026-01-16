<div class="main-content">
    <div class="page-header mb-4">
        <h3 class="fw-bold">Pusat Notifikasi</h3>
        <p class="text-muted">Informasi sistem dan peringatan inventaris Anda.</p>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <?php if (empty($stok_notif)): ?>
                <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 15px;">
                    <i class="bi bi-bell-slash fs-1 text-muted opacity-25"></i>
                    <h5 class="mt-3 text-muted">Tidak ada notifikasi baru</h5>
                    <p class="small text-secondary">Semua stok produk Anda terpantau aman.</p>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="fw-bold mb-0 text-primary">Peringatan Stok Produk</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Produk</th>
                                        <th>Sisa Stok</th>
                                        <th>Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($stok_notif as $s): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <span class="fw-bold"><?= $s['nama_produk'] ?></span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= ($s['stok_produk'] <= 0) ? 'danger' : 'warning text-dark' ?>">
                                                    <?= $s['stok_produk'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($s['stok_produk'] <= 0): ?>
                                                    <span class="text-danger small fw-bold">Habis Total</span>
                                                <?php else: ?>
                                                    <span class="text-warning small fw-bold">Hampir Habis</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?= site_url('produk') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                    Update Stok
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>