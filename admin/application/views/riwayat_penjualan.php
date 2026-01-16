<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Riwayat Penjualan</h3>
            <p class="text-secondary">Kelola transaksi dan pantau performa laba toko Anda.</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                <i class="bi bi-printer me-2"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-3 mb-4 bg-white" style="border-radius: 12px;">
        <form action="<?= base_url('riwayat'); ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted text-uppercase">Mulai Tanggal</label>
                <input type="date" name="tgl_mulai" class="form-control border-light-subtle" value="<?= $this->input->get('tgl_mulai') ?? date('Y-m-01'); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted text-uppercase">Sampai Tanggal</label>
                <input type="date" name="tgl_selesai" class="form-control border-light-subtle" value="<?= $this->input->get('tgl_selesai') ?? date('Y-m-d'); ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">
                    <i class="bi bi-filter me-2"></i> Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-white" style="border-left: 5px solid #6c757d; border-radius: 12px;">
                <small class="text-muted fw-bold text-uppercase">Total Transaksi</small>
                <h3 class="fw-bold mb-0"><?= count($riwayat); ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-white" style="border-left: 5px solid #28a745; border-radius: 12px;">
                <small class="text-muted fw-bold text-uppercase">Total Omzet</small>
                <h3 class="fw-bold mb-0 text-success">
                    Rp <?= number_format(array_sum(array_column($riwayat, 'total_harga')), 0, ',', '.'); ?>
                </h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-white" style="border-left: 5px solid #f6a800; border-radius: 12px;">
                <small class="text-muted fw-bold text-uppercase">Total Laba Bersih</small>
                <h3 class="fw-bold mb-0 text-warning">
                    Rp <?= number_format(array_sum(array_column($riwayat, 'laba_bersih')), 0, ',', '.'); ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="card card-table p-4 bg-white border-0 shadow-sm" style="border-radius: 15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Waktu Transaksi</th>
                        <th>No. Invoice</th>
                        <th>Metode Bayar</th>
                        <th>Total Belanja</th>
                        <th>Laba Bersih</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($riwayat)): $no = 1; foreach ($riwayat as $row): ?>
                    <tr>
                        <td class="ps-3 text-secondary fw-bold"><?= $no++; ?></td>
                        <td>
                            <div class="fw-medium text-dark"><?= date('d M Y', strtotime($row->tanggal_transaksi)); ?></div>
                            <small class="text-muted"><?= date('H:i', strtotime($row->tanggal_transaksi)); ?> WIB</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 fw-bold">
                                <?= $row->no_invoice; ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-info-subtle text-info px-3">
                                <i class="bi bi-wallet2 me-1"></i> <?= $row->nama_metode ?? 'Tunai'; ?>
                            </span>
                        </td>
                        <td class="fw-bold">Rp <?= number_format($row->total_harga, 0, ',', '.'); ?></td>
                        <td class="text-success fw-bold">Rp <?= number_format($row->laba_bersih, 0, ',', '.'); ?></td>
                        <td class="text-center">
                            <div class="btn-group gap-1">
                                <a href="<?= base_url('riwayat/detail/' . $row->id_transaksi); ?>" class="btn btn-sm btn-warning text-white rounded-pill px-3">
                                    Detail
                                </a>
                                <a href="<?= base_url('riwayat/cetak_struk/' . $row->id_transaksi); ?>" target="_blank" class="btn btn-sm btn-success rounded-pill px-3">
                                    <i class="bi bi-printer"></i> Struk
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="7" class="text-center py-5">Data tidak ditemukan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    /* CSS UNTUK CETAK LAPORAN (LIST TABEL) */
    @media print {
        aside, .sidebar, nav, .navbar, .btn, form, .main-content h3 p { display: none !important; }
        .main-content { margin: 0 !important; padding: 0 !important; width: 100% !important; left: 0 !important; position: absolute !important; }
        .card { border: none !important; box-shadow: none !important; }
        .card-table { padding: 0 !important; }
        .table { width: 100% !important; border: 1px solid #000 !important; }
    }
    .btn-primary { background-color: #f6a800; border: none; }
</style>