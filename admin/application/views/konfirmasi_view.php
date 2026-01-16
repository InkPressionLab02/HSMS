<div class="main-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                    <h4 class="fw-bold text-center mb-4">Selesaikan Pembayaran</h4>
                    
                    <?php if($this->session->flashdata('success')): ?>
                        <div class="alert alert-success border-0 rounded-3 small"><?= $this->session->flashdata('success') ?></div>
                    <?php endif; ?>
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger border-0 rounded-3 small"><?= $this->session->flashdata('error') ?></div>
                    <?php endif; ?>

                    <div class="bg-light p-3 rounded-3 mb-4">
                        <p class="mb-1 small text-muted">Total Pembayaran:</p>
                        <h3 class="fw-bold text-primary">Rp <?= number_format($bayar->total_harga, 0, ',', '.') ?></h3>
                        <hr>
                        <p class="mb-0 small text-dark">Metode: <strong><?= $bayar->metode_bayar ?></strong></p>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold">Instruksi Transfer:</h6>
                        <p class="small text-secondary">Silakan transfer tepat sesuai nominal ke rekening berikut:</p>
                        <div class="border p-3 rounded-3">
                            <p class="mb-1 fw-bold">BANK BCA</p>
                            <p class="mb-1 text-primary h5 fw-bold">1234 567 890</p>
                            <p class="mb-0 small">a.n. HSMS Solusi UMKM</p>
                        </div>
                    </div>

                    <?php if (!$bayar->bukti_langganan): ?>
                        <form action="<?= site_url('langganan/upload_bukti') ?>" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id_bayar" value="<?= $bayar->id_bayar ?>">
                            <div class="mb-3">
                                <label class="small fw-bold mb-2">Unggah Bukti Pembayaran:</label>
                                <input type="file" name="bukti_langganan" class="form-control" required>
                                <small class="text-muted">Format: JPG, PNG, JPEG (Maks. 2MB)</small>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold">KIRIM BUKTI PEMBAYARAN</button>
                        </form>
                    <?php else: ?>
                        <div class="text-center p-3 bg-success bg-opacity-10 rounded-3">
                            <i class="fas fa-check-circle text-success mb-2" style="font-size: 2rem;"></i>
                            <p class="mb-1 fw-bold text-success">Bukti Berhasil Diupload</p>
                            <p class="small text-secondary mb-3">Mohon tunggu tim kami melakukan verifikasi maksimal 1x24 jam.</p>
                            <img src="<?= base_url('assets/img/bukti_bayar/'.$bayar->bukti_langganan) ?>" class="img-fluid rounded-3 border" style="max-height: 200px;">
                        </div>
                        <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary w-100 mt-3 rounded-pill">KEMBALI KE DASHBOARD</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>