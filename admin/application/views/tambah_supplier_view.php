<!DOCTYPE html>
<html lang="id">

<head>
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Poppins', sans-serif;
        }

        .main-content {
            margin-left: 250px; /* Sesuaikan dengan lebar sidebar Anda */
            padding: 40px;
        }

        .card-form {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            background: white;
        }

        .form-label {
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #e0e0e0;
        }

        .btn-save {
            background-color: #ffc107; /* Menggunakan warna warning/kuning sesuai tema HSMS */
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 700;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-save:hover {
            background-color: #e09800;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

    <div class="main-content">
        <div class="mb-4">
            <a href="<?= site_url('supplier') ?>" class="text-decoration-none text-secondary small">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Supplier
            </a>
            <h3 class="fw-bold mt-2">Tambah Supplier Baru</h3>
            <p class="text-muted">Masukkan informasi pemasok barang untuk mempermudah manajemen stok.</p>
        </div>

        <div class="card card-form p-4 p-md-5">
            <?= form_open('supplier/simpan') ?>
            <div class="row">
                <div class="col-md-6 border-end pe-md-4">
                    <div class="mb-3">
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" name="nama_supplier" class="form-control" placeholder="Contoh: PT. Sumber Makmur" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="no_supplier" class="form-control" placeholder="Contoh: 08123456789" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Supplier (Opsional)</label>
                        <input type="email" name="email_supplier" class="form-control" placeholder="supplier@email.com">
                    </div>
                </div>

                <div class="col-md-6 ps-md-4">
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat_supplier" class="form-control" rows="4" placeholder="Jl. Raya Industri No. 123, Jakarta"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Hubungan Kerja</label>
                        <select name="status_aktif" class="form-select" required>
                            <option value="aktif">Aktif (Bisa Transaksi)</option>
                            <option value="nonaktif">Non-Aktif (Arsip)</option>
                        </select>
                        <small class="text-muted">Supplier non-aktif tidak akan muncul di modul restock.</small>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-save w-100 shadow-sm">
                            <i class="bi bi-check-circle me-2"></i> Simpan Data Supplier
                        </button>
                    </div>
                </div>
            </div>
            <?= form_close() ?>
        </div>
    </div>

</body>

</html>