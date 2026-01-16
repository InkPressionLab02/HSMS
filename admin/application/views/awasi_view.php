<style>
    /* Mengatasi tampilan agar tidak terpotong sidebar fixed */
    .main-content-monitoring {
        margin-left: 260px; /* Lebar standar sidebar Anda */
        padding: 30px;
        min-height: 100vh;
        background-color: #f8f9fa;
        transition: all 0.3s;
    }

    /* Responsif untuk Tablet/HP */
    @media (max-width: 991.98px) {
        .main-content-monitoring {
            margin-left: 0;
            padding: 15px;
        }
    }

    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .table thead th {
        border-top: none;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>

<div class="main-content-monitoring">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0">Monitoring Langganan</h3>
                <p class="text-muted">Aktivasi atau cabut akses Premium owner secara manual.</p>
            </div>
            <span class="badge bg-white text-dark shadow-sm border px-3 py-2 rounded-pill">
                <i class="bi bi-clock-history me-2"></i><?= date('d M Y') ?>
            </span>
        </div>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                <strong>Berhasil!</strong> <?= $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card card-custom">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0 text-primary">Daftar Akun Owner</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Owner & Toko</th>
                                <th>Status</th>
                                <th>Berlaku Sampai</th>
                                <th>Bukti Bayar</th>
                                <th>Sisa Waktu</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>



                        <tbody>
                            <?php foreach ($owners as $row): 
                                $hari_ini = new DateTime();
                                $tgl_akhir = !empty($row->subscription_until) ? new DateTime($row->subscription_until) : null;
                                
                                $is_active = ($row->subscription_status == 'premium' && $tgl_akhir && $tgl_akhir > $hari_ini);
                                $sisa_hari = $is_active ? $hari_ini->diff($tgl_akhir)->days : 0;
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?= $row->nama_user ?></div>
                                    <small class="text-muted"><i class="bi bi-shop me-1"></i><?= $row->nama_toko ?: 'Nama Toko Belum Diatur' ?></small>
                                </td>
                                <td>
                                    <?php if ($is_active): ?>
                                        <span class="badge bg-success px-3 rounded-pill"><i class="bi bi-check-circle me-1"></i> PREMIUM</span>
                                    <?php elseif ($row->subscription_status == 'premium'): ?>
                                        <span class="badge bg-danger px-3 rounded-pill">EXPIRED</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary px-3 rounded-pill text-uppercase"><?= $row->subscription_status ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <i class="bi bi-calendar3 me-2 text-muted"></i>
                                    <?= $row->subscription_until ? date('d M Y', strtotime($row->subscription_until)) : '<span class="text-muted">Selamanya</span>' ?>
                                </td>

                                <td>
                                    <?php if ($row->bukti_langganan): ?>
                                        <a href="<?= base_url('assets/img/bukti_bayar/'.$row->bukti_langganan) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            Lihat Bukti
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($is_active): ?>
                                        <div class="progress mb-1" style="height: 5px; width: 80px;">
                                            <div class="progress-bar" style="width: <?= ($sisa_hari > 30) ? '100%' : ($sisa_hari*3.3).'%' ?>"></div>
                                        </div>
                                        <span class="text-primary small fw-bold"><?= $sisa_hari ?> Hari Lagi</span>
                                    <?php else: ?>
                                        <span class="text-muted small italic">Belum Upload</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td class="text-center">
                                    <?php if ($row->subscription_status == 'premium'): ?>
                                        <a href="<?= base_url('awasi_langganan/matikan_premium/' . $row->id_user) ?>"
                                           class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                           onclick="return confirm('Cabut akses premium <?= $row->nama_user ?>?')">
                                            Cabut Akses
                                        </a>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm" 
                                                onclick="modalAktifkan('<?= $row->id_user ?>', '<?= $row->nama_user ?>')">
                                            Aktifkan Premium
                                        </button>
                                    <?php endif; ?>
                                </td>

                                
                            </tr>

                            
                            <?php endforeach; ?>
                        </tbody>


                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAktivasi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 20px;">
            <form action="<?= base_url('awasi_langganan/aktifkan_premium') ?>" method="POST">
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-lightning-charge-fill fs-3"></i>
                        </div>
                        <h5 class="fw-bold">Aktivasi Premium</h5>
                        <p class="text-muted small">Target User: <span id="targetNama" class="text-dark fw-bold"></span></p>
                    </div>
                    
                    <input type="hidden" name="id_user" id="targetId">
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Pilih Durasi Langganan:</label>
                        <select name="paket" class="form-select form-select-lg rounded-3 shadow-sm" required style="font-size: 1rem;">
                            <option value="1">1 Bulan (Hemat)</option>
                            <option value="3" selected>3 Bulan (Populer)</option>
                            <option value="12">12 Bulan (Setahun Penuh)</option>
                        </select>
                        <div class="form-text mt-2 italic">Masa aktif dihitung otomatis mulai hari ini.</div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill py-2 shadow">SIMPAN & AKTIFKAN</button>
                        <button type="button" class="btn btn-link text-muted btn-sm text-decoration-none" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function modalAktifkan(id, nama) {
    document.getElementById('targetId').value = id;
    document.getElementById('targetNama').innerText = nama;
    var myModal = new bootstrap.Modal(document.getElementById('modalAktivasi'));
    myModal.show();
}
</script>