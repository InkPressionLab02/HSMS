<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Metode Pembayaran</h3>
            <p class="text-secondary small">Kelola QRIS dan nomor e-wallet owner.</p>
        </div>
        <button class="btn btn-warning fw-bold text-white rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-2"></i> Tambah Metode
        </button>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Metode</th>
                        <th>No. Rek/Dompet</th>
                        <th>Foto</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($metode)): foreach ($metode as $m): ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-bold"><?= $m['nama_metode'] ?></div>
                                    <small class="text-uppercase text-muted" style="font-size: 10px;"><?= $m['jenis_metode'] ?></small>
                                </td>
                                <td class="fw-bold text-primary"><?= $m['nomor_dompet'] ?: '-' ?></td>
                                <td>
                                    <?php if ($m['foto_qr']): ?>
                                        <img src="<?= base_url('assets/img/metode/' . $m['foto_qr']) ?>" class="rounded border" style="width: 40px; height: 40px; object-fit: cover; cursor:pointer;" onclick="window.open(this.src)">
                                    <?php else: ?>
                                        <span class="text-muted small">No QR</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= $m['is_active'] ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-danger">Non-aktif</span>' ?>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-light border btn-edit"
                                        data-id="<?= $m['id_metode'] ?>" data-nama="<?= $m['nama_metode'] ?>"
                                        data-jenis="<?= $m['jenis_metode'] ?>" data-nomor="<?= $m['nomor_dompet'] ?>"
                                        data-ket="<?= $m['keterangan_metode'] ?>" data-active="<?= $m['is_active'] ?>"
                                        data-qr="<?= $m['foto_qr'] ?>" data-bs-toggle="modal" data-bs-target="#modalEdit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="<?= site_url('metode/hapus/' . $m['id_metode']) ?>" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Hapus metode ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">Belum ada data.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <?= form_open_multipart('metode/simpan', ['class' => 'modal-content border-0 shadow', 'style' => 'border-radius:20px;']) ?>
        <div class="modal-body p-4">
            <h5 class="fw-bold mb-4">Tambah Metode</h5>
            <div class="mb-3">
                <label class="small fw-bold">Nama Metode (BCA / DANA / QRIS)</label>
                <input type="text" name="nama_metode" class="form-control" required placeholder="Contoh: QRIS Toko">
            </div>
            <div class="mb-3">
                <label class="small fw-bold">Jenis</label>
                <select name="jenis_metode" class="form-select">
                    <option value="tunai">Tunai</option>
                    <option value="qris">QRIS</option>
                    <option value="e-wallet">E-Wallet</option>
                    <option value="transfer">Transfer Bank</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="small fw-bold">No. HP / Rekening</label>
                <input type="text" name="nomor_dompet" class="form-control" placeholder="Kosongkan jika tunai">
            </div>
            <div class="mb-3">
                <label class="small fw-bold">Upload Barcode QRIS (Jika ada)</label>
                <input type="file" name="foto_qr" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn btn-warning w-100 text-white fw-bold">SIMPAN</button>
        </div>
        <?= form_close() ?>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <?= form_open_multipart('metode/update', ['class' => 'modal-content border-0 shadow', 'style' => 'border-radius:20px;']) ?>
        <input type="hidden" name="id_metode" id="edit_id">
        <input type="hidden" name="foto_qr_lama" id="edit_qr_lama">



        <div class="modal-body p-4">
            <h5 class="fw-bold mb-4">Edit Metode</h5>
            <div class="mb-3">
                <label class="small fw-bold">Nama Metode</label>
                <input type="text" name="nama_metode" id="edit_nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold">Status</label>
                <select name="is_active" id="edit_active" class="form-select">
                    <option value="1">Aktif</option>
                    <option value="0">Non-Aktif</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="small fw-bold">Jenis</label>
                <select name="jenis_metode" id="edit_jenis" class="form-select">
                    <option value="tunai">Tunai</option>
                    <option value="qris">QRIS</option>
                    <option value="e-wallet">E-Wallet</option>
                    <option value="transfer">Transfer Bank</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="small fw-bold">No. HP / Rekening</label>
                <input type="text" name="nomor_dompet" id="edit_nomor" class="form-control">
            </div>
            <div class="mb-3">
                <label class="small fw-bold">Ganti Barcode QRIS</label>
                <input type="file" name="foto_qr" class="form-control">
                <small class="text-muted">Biarkan kosong jika tidak ingin ganti.</small>
            </div>
            <button type="submit" class="btn btn-warning w-100 text-white fw-bold">UPDATE</button>
        </div>
        <?= form_close() ?>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_nama').value = this.dataset.nama;
            document.getElementById('edit_nomor').value = this.dataset.nomor;
            document.getElementById('edit_active').value = this.dataset.active;
            document.getElementById('edit_qr_lama').value = this.dataset.qr;
        });
    });
</script>