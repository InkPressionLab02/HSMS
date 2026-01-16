<!DOCTYPE html>
<html lang="id">
<head>
    <style>
        body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }
        .main-content { margin-left: 250px; padding: 40px; }
        .card-form { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); background: white; }
        .form-label { font-weight: 600; color: #555; font-size: 0.9rem; }
        .form-control, .form-select { border-radius: 10px; padding: 10px 15px; border: 1px solid #e0e0e0; }
        .btn-update { background-color: #0d6efd; border: none; border-radius: 10px; padding: 12px; font-weight: 700; color: white; transition: all 0.3s ease; }
        .btn-update:hover { background-color: #0b5ed7; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="mb-4">
            <a href="<?= site_url('supplier') ?>" class="text-decoration-none text-secondary small">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Supplier
            </a>
            <h3 class="fw-bold mt-2">Edit Data Supplier</h3>
            <p class="text-muted">Perbarui informasi untuk supplier: <strong><?= $supplier['nama_supplier'] ?></strong></p>
        </div>

        <div class="card card-form p-4 p-md-5">
            <?= form_open('supplier/update') ?>
            <input type="hidden" name="id_supplier" value="<?= $supplier['id_supplier'] ?>">

            <div class="row">
                <div class="col-md-6 border-end pe-md-4">
                    <div class="mb-3">
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" name="nama_supplier" class="form-control" 
                               value="<?= $supplier['nama_supplier'] ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="no_supplier" class="form-control" 
                               value="<?= $supplier['no_supplier'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Supplier</label>
                        <input type="email" name="email_supplier" class="form-control" 
                               value="<?= $supplier['email_supplier'] ?>">
                    </div>
                </div>

                <div class="col-md-6 ps-md-4">
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat_supplier" class="form-control" rows="4"><?= $supplier['alamat_supplier'] ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Aktif</label>
                        <select name="status_aktif" class="form-select" required>
                            <option value="aktif" <?= ($supplier['status_aktif'] == 'aktif') ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= ($supplier['status_aktif'] == 'nonaktif') ? 'selected' : '' ?>>Non-Aktif</option>
                        </select>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-update w-100 shadow-sm">
                            <i class="bi bi-save me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</body>
</html>