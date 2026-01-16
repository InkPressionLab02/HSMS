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
                    <?php 
                        $omzet = array_sum(array_column($riwayat, 'total_harga'));
                        echo "Rp " . number_format($omzet, 0, ',', '.');
                    ?>
                </h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-white" style="border-left: 5px solid #f6a800; border-radius: 12px;">
                <small class="text-muted fw-bold text-uppercase">Total Laba Bersih</small>
                <h3 class="fw-bold mb-0 text-warning">
                    <?php 
                        $laba = array_sum(array_column($riwayat, 'laba_bersih'));
                        echo "Rp " . number_format($laba, 0, ',', '.');
                    ?>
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
                        <th>Kasir</th>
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
                            <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 fw-bold" style="letter-spacing: 0.5px;">
                                <?= $row->no_invoice; ?>
                            </span>
                        </td>
                        <td><i class="bi bi-person-circle me-1 text-secondary"></i> <?= $row->nama_user; ?></td>
                        <td class="fw-bold">Rp <?= number_format($row->total_harga, 0, ',', '.'); ?></td>
                        <td>
                            <span class="text-success fw-bold">
                                Rp <?= number_format($row->laba_bersih, 0, ',', '.'); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('riwayat/detail/'.$row->id_transaksi); ?>" class="btn btn-sm btn-warning text-white rounded-pill px-3 shadow-sm border-0">
                                <i class="bi bi-search me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-receipt-cutoff text-secondary opacity-25" style="font-size: 3rem;"></i>
                            <p class="text-secondary mt-2">Data transaksi tidak ditemukan untuk periode ini.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        .sidebar, .btn, .nav-header, .sidebar-title, form, .main-content h3 p { display: none !important; }
        .main-content { margin-left: 0 !important; padding: 0 !important; }
        .card { box-shadow: none !important; border: 1px solid #ddd !important; }
        .row { display: flex !important; }
        .col-md-4 { width: 33.33% !important; }
    }
    
    .card-table { transition: 0.3s; }
    .table thead th { border: none; font-size: 0.8rem; text-transform: uppercase; color: #888; letter-spacing: 1px; }
    .btn-primary { background-color: #f6a800; border: none; }
    .btn-primary:hover { background-color: #d69200; }
</style>