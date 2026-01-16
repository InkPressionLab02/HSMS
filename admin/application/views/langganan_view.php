<div class="main-content">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Pilih Paket Premium Anda</h2>
        <p class="text-secondary">Akses fitur penuh HSMS dan hapus batasan transaksi sekarang juga.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center card-paket" style="border-radius: 20px;">
                <h5 class="fw-bold text-uppercase">1 Bulan</h5>
                <h2 class="text-primary fw-bold my-3">Rp 16.000</h2>
                <ul class="list-unstyled text-start mb-4 small">
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Transaksi Tanpa Batas</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Manajemen Produk Tanpa Batas</li>
                </ul>
                <button class="btn btn-outline-primary w-100 rounded-pill fw-bold" onclick="pilihMetode(1, 16000)">Pilih Paket</button>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center card-paket" style="border-radius: 20px;">
                <h5 class="fw-bold text-uppercase">3 Bulan</h5>
                <h2 class="text-primary fw-bold my-3">Rp 40.000</h2>
                <p class="text-success small fw-bold">Hemat Rp 8.000</p>
                <ul class="list-unstyled text-start mb-4 small">
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Transaksi Tanpa Batas</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Manajemen Produk Tanpa Batas</li>
                </ul>
                <button class="btn btn-outline-primary w-100 rounded-pill fw-bold" onclick="pilihMetode(3, 40000)">Pilih Paket</button>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-primary shadow p-4 text-center position-relative card-paket" style="border-radius: 20px; border-width: 2px;">
                <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-danger">PALING HEMAT</span>
                <h5 class="fw-bold text-uppercase">12 Bulan</h5>
                <h2 class="text-primary fw-bold my-3">Rp 177.000</h2>
                <p class="text-success small fw-bold">Hemat Rp 15.000</p>
                <ul class="list-unstyled text-start mb-4 small">
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Transaksi Tanpa Batas</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Manajemen Produk Tanpa Batas</li>
                </ul>
                <button class="btn btn-primary w-100 rounded-pill fw-bold" onclick="pilihMetode(12, 177000)">Pilih Paket</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMetode" tabindex="-1" aria-labelledby="modalMetodeLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 20px;">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <h5 class="fw-bold mb-4" id="modalMetodeLabel">Pilih Metode Pembayaran</h5>

                <div class="card mb-3 border-1 border-primary btn-pilih-metode" onclick="bayarOtomatis()" style="cursor: pointer; transition: 0.3s;">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="bi bi-lightning-charge-fill text-primary"></i>
                        </div>
                        <div class="text-start">
                            <h6 class="mb-0 fw-bold">Otomatis (QRIS, VA, E-Wallet)</h6>
                            <small class="text-muted">Langsung aktif tanpa upload bukti.</small>
                        </div>
                        <i class="bi bi-chevron-right ms-auto"></i>
                    </div>
                </div>

                <div class="card border-1 btn-pilih-metode" onclick="bayarManual()" style="cursor: pointer; transition: 0.3s;">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-secondary bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="bi bi-bank text-secondary"></i>
                        </div>
                        <div class="text-start">
                            <h6 class="mb-0 fw-bold">Transfer Bank Manual</h6>
                            <small class="text-muted">Perlu upload bukti & verifikasi admin.</small>
                        </div>
                        <i class="bi bi-chevron-right ms-auto"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="formManual" action="<?= site_url('langganan/proses_bayar_manual') ?>" method="POST" style="display: none;">
    <input type="hidden" name="paket" id="manualPaket">
    <input type="hidden" name="metode" value="Transfer Manual (BCA)">
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-xxxxxxxxxxxx"></script>

<script>
    let paketTerpilih = 0;
    let modalMetodeObj = null;

    $(document).ready(function() {
        // Inisialisasi modal saat halaman siap
        const modalElement = document.getElementById('modalMetode');
        if (modalElement) {
            modalMetodeObj = new bootstrap.Modal(modalElement);
        }
    });

    function pilihMetode(bulan, harga) {
        paketTerpilih = bulan;
        console.log("Pilihan: " + bulan + " bulan");
        if (modalMetodeObj) {
            modalMetodeObj.show();
        } else {
            // Fallback jika inisialisasi gagal
            $('#modalMetode').modal('show');
        }
    }

    function bayarOtomatis() {
        if (modalMetodeObj) modalMetodeObj.hide();

        // Memanggil Controller untuk dapat Token Midtrans
        $.ajax({
            url: "<?= site_url('langganan/token_midtrans') ?>",
            type: "POST",
            data: {
                paket: paketTerpilih
            },
            dataType: "JSON",
            success: function(response) {
                if (response.token) {
                    window.snap.pay(response.token, {
                        onSuccess: function(result) {
                            // Arahkan ke fungsi sukses_bayar yang baru kita buat
                            window.location.href = "<?= site_url('langganan/sukses_bayar/') ?>" + result.order_id;
                        },
                        onPending: function(result) {
                            alert("Pesanan dibuat. Silakan selesaikan pembayaran.");
                            window.location.reload();
                        },
                        onError: function(result) {
                            alert("Maaf, pembayaran gagal diproses.");
                        }
                    });
                } else {
                    alert("Gagal mendapatkan token transaksi.");
                }
            },
            error: function() {
                alert("Gagal terhubung ke server. Pastikan Server Key Midtrans sudah benar.");
            }
        });
    }

    function bayarManual() {
        document.getElementById('manualPaket').value = paketTerpilih;
        document.getElementById('formManual').submit();
    }
</script>

<style>
    .card-paket {
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .card-paket:hover {
        transform: translateY(-10px);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, .175) !important;
    }

    .btn-pilih-metode:hover {
        background-color: #f8f9fa;
        transform: scale(1.02);
        border-color: #0d6efd !important;
    }
</style>