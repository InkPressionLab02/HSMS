<div class="main-content">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Pilih Paket Premium Anda</h2>
        <p class="text-secondary">Dapatkan akses fitur tanpa batas untuk perkembangan bisnis Anda.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 20px;">
                <h5 class="fw-bold">1 BULAN</h5>
                <h2 class="text-primary fw-bold my-3">Rp 50.000</h2>
                <ul class="list-unstyled text-start mb-4">
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Produk Tanpa Batas</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Transaksi Tanpa Batas</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Laporan Lengkap</li>
                </ul>
                <button class="btn btn-outline-primary w-100 rounded-pill" onclick="pilihPaket(1, 50000)">Pilih Paket</button>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-primary shadow p-4 text-center position-relative" style="border-radius: 20px; border-width: 2px;">
                <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-danger">PALING HEMAT</span>
                <h5 class="fw-bold">12 BULAN</h5>
                <h2 class="text-primary fw-bold my-3">Rp 480.000</h2>
                <p class="text-muted small">Hemat 20% dibanding bulanan</p>
                <ul class="list-unstyled text-start mb-4">
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Produk Tanpa Batas</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Transaksi Tanpa Batas</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Support Prioritas</li>
                </ul>
                <button class="btn btn-primary w-100 rounded-pill" onclick="pilihPaket(12, 480000)">Pilih Paket</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBayar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 20px;">
            <form action="<?= site_url('langganan/proses_bayar') ?>" method="POST">
                <div class="modal-body p-4">
                    <h5 class="fw-bold mb-3">Konfirmasi Pembayaran</h5>
                    <div class="bg-light p-3 rounded-3 mb-3">
                        <small class="text-muted d-block">Paket Dipilih:</small>
                        <span id="txtPaket" class="fw-bold"></span>
                        <input type="hidden" name="paket" id="inPaket">
                    </div>
                    
                    <label class="small fw-bold mb-2">Pilih Metode Pembayaran Digital:</label>
                    <div class="form-check border p-3 rounded-3 mb-2">
                        <input class="form-check-input" type="radio" name="metode" value="Bank Transfer" id="m1" checked>
                        <label class="form-check-label w-100" for="m1">Bank Transfer (BCA/Mandiri)</label>
                    </div>
                    <div class="form-check border p-3 rounded-3 mb-3">
                        <input class="form-check-input" type="radio" name="metode" value="E-Wallet" id="m2">
                        <label class="form-check-label w-100" for="m2">E-Wallet (Dana/Gopay/OVO)</label>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 fw-bold text-white rounded-pill">BAYAR SEKARANG</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function pilihPaket(bulan, harga) {
    document.getElementById('txtPaket').innerText = bulan + ' Bulan - Rp ' + harga.toLocaleString();
    document.getElementById('inPaket').value = bulan;
    new bootstrap.Modal(document.getElementById('modalBayar')).show();
}
</script>