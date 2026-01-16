<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Manajemen Data Supplier</h3>
            <p class="text-secondary">
                Kelola daftar pemasok barang untuk menjaga ketersediaan stok toko Anda.
            </p>
        </div>

        <a href="<?= site_url('supplier/tambah') ?>" class="btn btn-warning fw-bold text-white rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i> Tambah Supplier
        </a>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <div class="card p-4 bg-white border-0 shadow-sm" style="border-radius: 15px;">
        <form action="<?= site_url('supplier') ?>" method="GET" class="mb-4">
            <div class="input-group" style="max-width: 450px;">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau email supplier..." value="<?= $this->input->get('search') ?>">
                <button class="btn btn-warning text-white" type="submit"><i class="bi bi-search"></i></button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th width="25%">Nama Supplier</th>
                        <th width="20%">Kontak</th>
                        <th width="25%">Alamat</th>
                        <th width="10%">Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($supplier)): foreach ($supplier as $s): ?>
                            <tr>
                                <td>#<?= $s['id_supplier'] ?></td>
                                <td>
                                    <div class="fw-bold"><?= $s['nama_supplier'] ?></div>
                                    <small class="text-muted">ID User: <?= $s['id_user'] ?></small>
                                </td>
                                <td>
                                    <div><i class="bi bi-telephone me-2"></i><?= $s['no_supplier'] ?: '-' ?></div>
                                    <small class="text-muted"><i class="bi bi-envelope me-2"></i><?= $s['email_supplier'] ?: '-' ?></small>
                                </td>
                                <td>
                                    <small><?= $s['alamat_supplier'] ?: '<span class="text-muted italic">Alamat belum diisi</span>' ?></small>
                                </td>
                                <td>
                                    <span class="badge <?= ($s['status_aktif'] == 'aktif') ? 'bg-success' : 'bg-secondary' ?> bg-opacity-10 <?= ($s['status_aktif'] == 'aktif') ? 'text-success' : 'text-secondary' ?> px-3 py-2">
                                        <?= ucfirst($s['status_aktif']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= site_url('supplier/edit/' . $s['id_supplier']) ?>" class="btn btn-sm btn-outline-primary rounded-pill" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= site_url('supplier/hapus/' . $s['id_supplier']) ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Apakah Anda yakin ingin menghapus supplier ini?')" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">Data supplier tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>