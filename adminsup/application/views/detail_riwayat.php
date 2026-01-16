<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-0">Rincian Transaksi</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('riwayat'); ?>" class="text-decoration-none">Riwayat</a></li>
                        <li class="breadcrumb-item active"><?= $transaksi->no_invoice; ?></li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-outline-primary border-2 fw-bold">
                    <i class="bi bi-printer me-2"></i>Cetak Struk
                </button>
                <a href="<?= base_url('riwayat'); ?>" class="btn btn-secondary fw-bold">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <i class="bi bi-receipt-cutoff text-warning" style="font-size: 3rem;"></i>
                            <h5 class="fw-bold mt-2"><?= $transaksi->no_invoice; ?></h5>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">Selesai</span>
                        </div>

                        <div class="mb-3">
                            <label class="small text-muted d-block">Tanggal Transaksi</label>
                            <span class="fw-semibold"><?= date('d F Y, H:i', strtotime($transaksi->tanggal_transaksi)); ?></span>
                        </div>

                        <div class="mb-3">
                            <label class="small text-muted d-block">Metode Pembayaran</label>
                            <span class="badge bg-light text-dark border fw-medium">
                                <i class="bi bi-credit-card me-1"></i> <?= isset($transaksi->nama_metode) ? $transaksi->nama_metode : 'Tunai'; ?>
                            </span>
                        </div>

                        <div class="mb-0">
                            <label class="small text-muted d-block">Kasir</label>
                            <span class="fw-semibold"><i class="bi bi-person-circle me-1"></i> <?= $this->session->userdata('username'); ?></span>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm bg-primary text-white" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold opacity-75 mb-3">Ringkasan Pembayaran</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Belanja</span>
                            <span class="fw-bold">Rp <?= number_format($transaksi->total_harga, 0, ',', '.'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Uang Bayar</span>
                            <span>Rp <?= number_format($transaksi->uang_dibayar, 0, ',', '.'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2 mt-2">
                            <span class="fw-bold">Kembalian</span>
                            <span class="fw-bold text-warning">Rp <?= number_format($transaksi->kembalian_transaksi, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-header bg-white py-3 border-0">
                        <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-box-seam me-2 text-primary"></i>Item yang Dibeli</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-secondary">
                                    <tr>
                                        <th class="ps-4 py-3 small text-uppercase fw-bold">Produk</th>
                                        <th class="py-3 small text-uppercase fw-bold text-center">Qty</th>
                                        <th class="py-3 small text-uppercase fw-bold">Harga Satuan</th>
                                        <th class="py-3 small text-uppercase fw-bold">Subtotal</th>
                                        <th class="pe-4 py-3 small text-uppercase fw-bold text-end">Estimasi Laba</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($detail as $d): ?>
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark"><?= $d->nama_produk; ?></div>
                                                <small class="text-muted">ID: #<?= $d->id_produk; ?></small>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-light text-dark border px-3"><?= $d->qty; ?></span>
                                            </td>
                                            <td>Rp <?= number_format($d->harga_jual_beli, 0, ',', '.'); ?></td>
                                            <td class="fw-semibold">Rp <?= number_format($d->subtotal_transaksi, 0, ',', '.'); ?></td>
                                            <td class="pe-4 text-end">
                                                <span class="text-success fw-medium">+Rp <?= number_format($d->laba_subtotal, 0, ',', '.'); ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="bg-warning bg-opacity-10">
                                    <tr>
                                        <td colspan="4" class="ps-4 py-3 fw-bold text-dark text-end">Total Laba Bersih Transaksi:</td>
                                        <td class="pe-4 py-3 text-end">
                                            <h5 class="fw-bold text-success mb-0">Rp <?= number_format($transaksi->laba_bersih, 0, ',', '.'); ?></h5>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="mt-3 p-3 bg-light rounded-3 border border-dashed text-center">
                    <p class="small text-muted mb-0 italic">"Laba bersih dihitung dari (Harga Jual - Harga Modal) x Quantity"</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {

        .sidebar,
        .btn,
        .breadcrumb,
        .main-content {
            margin-left: 0 !important;
            padding: 0 !important;
        }

        .btn,
        nav {
            display: none !important;
        }

        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
    }

    .border-dashed {
        border-style: dashed !important;
    }
</style>