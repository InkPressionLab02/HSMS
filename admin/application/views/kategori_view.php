<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Kategori Produk</h3>
            <p class="text-secondary">Kelompokkan produk Anda untuk mempermudah pencarian.</p>
        </div>
        <button type="button" class="btn btn-warning fw-bold text-white rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-2"></i> Tambah Kategori
        </button>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm mb-4"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <div class="card card-table p-4 bg-white border-0 shadow-sm" style="border-radius: 15px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" width="10%">No</th>
                        <th width="30%">Nama Kategori</th>
                        <th width="40%">Keterangan</th>
                        <th class="text-center" width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($kategori)): $no = 1;
                        foreach ($kategori as $k): ?>
                            <tr>
                                <td class="ps-3 text-secondary">#<?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= $k['nama_kategori'] ?></div>
                                </td>
                                <td><span class="text-muted small"><?= $k['keterangan_kategori'] ?: '-' ?></span></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary rounded-pill me-1 btn-edit"
                                        data-id="<?= $k['id_kategori'] ?>"
                                        data-nama="<?= $k['nama_kategori'] ?>"
                                        data-ket="<?= $k['keterangan_kategori'] ?>"
                                        data-bs-toggle="modal" data-bs-target="#modalEdit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <a href="<?= site_url('kategori/hapus/' . $k['id_kategori']) ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Hapus kategori ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Belum ada kategori.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= site_url('kategori/simpan') ?>" method="POST" class="modal-content border-0" style="border-radius: 15px;">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Makanan, Alat Tulis" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Keterangan (Opsional)</label>
                    <textarea name="keterangan_kategori" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" class="btn btn-warning text-white fw-bold px-4 rounded-pill">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= site_url('kategori/edit') ?>" method="POST" class="modal-content border-0" style="border-radius: 15px;">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_kategori" id="edit_id">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="edit_nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Keterangan</label>
                    <textarea name="keterangan_kategori" id="edit_ket" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" class="btn btn-warning text-white fw-bold px-4 rounded-pill">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Script untuk memasukkan data ke Modal Edit
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_nama').value = this.dataset.nama;
            document.getElementById('edit_ket').value = this.dataset.ket;
        });
    });
</script>