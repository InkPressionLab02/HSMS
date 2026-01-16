<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?> | STORE HSMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --color-primary: #f6a800;
            --color-secondary: #ffc107;
            --color-bg-light: #fff8e1;
            --color-text-dark: #333;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f9fc;
            color: var(--color-text-dark);
        }

        .main-content {
            padding: 0;
            min-height: 100vh;
        }

        .topbar {
            background-color: white;
            padding: 12px 25px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .dashboard-hero {
            background: var(--color-bg-light);
            padding: 30px 25px;
        }

        .dashboard-hero h2 {
            font-size: 2rem;
            font-weight: 800;
        }

        .stat-card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 18px;
            height: 100%;
        }

        .stat-card .icon-container {
            background-color: var(--color-bg-light);
            color: var(--color-primary);
            padding: 10px;
            border-radius: 0.5rem;
            margin-right: 15px;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-card .card-icon {
            font-size: 1.5rem;
        }

        .stat-card .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--color-primary);
            line-height: 1.2;
        }

        .profile-card {
            background-color: white;
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 25px;
        }

        .btn-primary-custom {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
            color: white;
        }

        .btn-primary-custom:hover {
            background-color: #e09800;
            color: white;
        }
    </style>

    <?php
    $default_avatar = 'default_avatar.png';
    $foto_profil_path = (empty($profil->foto_profil) || !file_exists(FCPATH . 'assets/' . $profil->foto_profil))
        ? $default_avatar
        : $profil->foto_profil;

    $profil = $profil ?? (object)['nama_user' => 'User', 'username' => 'UserHSMS', 'nama_toko' => 'Toko', 'role' => 'owner'];
    $stat = $stat ?? (object)['pendapatan' => 0, 'terjual' => 0, 'transaksi' => 0];
    ?>
</head>

<body>

    <div class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><?= ($this->session->userdata('role') == 'admin') ? 'Dashboard Admin' : 'Dashboard Owner' ?></h5>
            <div class="d-flex align-items-center">
                <span class="me-3 fw-medium small">Halo, <?= $profil->nama_user ?>!</span>
                <img src="<?= base_url('assets/' . $foto_profil_path) ?>" class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;">
            </div>
        </div>

        <div class="dashboard-hero">
            <h2 class="fw-bolder mb-1" style="color: var(--color-primary);">Selamat Datang, <?= $profil->username ?>!</h2>
            <p class="text-muted mb-0 small">
                <?php if ($this->session->userdata('role') == 'admin') : ?>
                    <i class="bi bi-shield-check me-1"></i> Mode Super Admin | Pantau statistik sistem secara global.
                <?php else : ?>
                    <i class="bi bi-shop me-1"></i> Toko: <?= $profil->nama_toko ?> | Kelola operasional dan pantau performa toko Anda.
                <?php endif; ?>
            </p>
        </div>

        <div class="container-fluid p-4">

            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card stat-card">
                        <div class="card-content d-flex align-items-center">
                            <div class="icon-container"><i class="bi bi-currency-dollar card-icon"></i></div>
                            <div>
                                <p class="text-muted mb-0"><?= ($this->session->userdata('role') == 'admin') ? 'Total Omzet Sistem' : 'Total Pendapatan' ?></p>
                                <h5 class="card-title mb-0">Rp <?= number_format($stat->pendapatan, 0, ',', '.') ?></h5>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card stat-card">
                        <div class="card-content d-flex align-items-center">
                            <div class="icon-container"><i class="bi bi-box-seam card-icon"></i></div>
                            <div>
                                <p class="text-muted mb-0">Barang Terjual</p>
                                <h5 class="card-title mb-0"><?= $stat->terjual ?> Item</h5>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card stat-card">
                        <div class="card-content d-flex align-items-center">
                            <div class="icon-container"><i class="bi bi-cart4 card-icon"></i></div>
                            <div>
                                <p class="text-muted mb-0">Total Transaksi</p>
                                <h5 class="card-title mb-0"><?= $stat->transaksi ?> Kali</h5>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card stat-card">
                        <div class="card-content d-flex align-items-center">
                            <div class="icon-container"><i class="bi bi-people card-icon"></i></div>
                            <div>
                                <?php if ($this->session->userdata('role') == 'admin') : ?>
                                    <p class="text-muted mb-0">Total Owner Terdaftar</p>
                                    <h5 class="card-title mb-0 text-success">
                                        <?= number_format($total_owner_terdaftar, 0, ',', '.') ?> Akun
                                    </h5>
                                <?php else : ?>
                                    <p class="text-muted mb-0">Status Langganan</p>
                                    <?php if (empty($profil->subscription_status) || $profil->subscription_status == 'training') : ?>
                                        <h5 class="card-title mb-0 text-secondary">Training</h5>
                                    <?php else : ?>
                                        <h5 class="card-title mb-0 text-success">
                                            <?= ucfirst($profil->subscription_status) ?>
                                        </h5>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-lg-8 mb-3">
                    <div class="card p-3 border-0 shadow-sm" style="border-radius: 15px; background: #fff;">
                        <h6 class="fw-bold mb-1" style="color: #f6a800;">Grafik Penjualan Harian</h6>
                        <p class="small text-muted mb-4">Total Penjualan: <strong>Rp <?= number_format($total_hari_ini, 0, ',', '.') ?></strong> (<?= date('l, d M Y') ?>)</p>
                        <div style="overflow-x: auto; padding-bottom: 10px;">
                            <div style="display: flex; align-items: flex-end; justify-content: space-between; height: 220px; min-width: 650px; border-bottom: 2px solid #f0f0f0; padding: 0 10px;">
                                <?php foreach ($grafik as $jam => $total):
                                    $height = ($total > 0) ? ($total / $max_tinggi) * 100 : 0;
                                    $color = ($total > 0) ? '#f6a800' : '#f8f9fa';
                                ?>
                                    <div style="width: 3.5%; display: flex; flex-direction: column; align-items: center; height: 100%; justify-content: flex-end;">
                                        <div style="width: 100%; height: <?= ($total > 0) ? $height : '2' ?>%; background-color: <?= $color ?>; border-radius: 4px 4px 0 0; transition: all 0.3s; cursor: pointer; min-height: <?= ($total > 0) ? '5px' : '2px' ?>;"
                                            data-bs-toggle="tooltip" title="Jam <?= sprintf('%02d:00', $jam) ?>: Rp <?= number_format($total, 0, ',', '.') ?>">
                                        </div>
                                        <span style="font-size: 10px; color: #adb5bd; margin-top: 8px; font-weight: 500;"><?= sprintf('%02d', $jam) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-3">
                    <div class="card stat-card p-3">
                        <h6 class="fw-bold mb-3" style="color: var(--color-primary);">5 Produk Terlaris</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless table-terlaris mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Produk</th>
                                        <th class="text-end">Terjual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($top_produk)): ?>
                                        <?php $no = 1;
                                        foreach ($top_produk as $p): ?>
                                            <tr>
                                                <td><?= $no++; ?>.</td>
                                                <td><?= htmlspecialchars($p->nama_produk); ?></td>
                                                <td class="text-end fw-bold"><?= number_format($p->total_terjual, 0, ',', '.'); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted small">Belum ada data</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="profile-card">
                <?= form_open_multipart('dashboard/update_profile') ?>
                <div class="row">
                    <div class="col-lg-4 text-center border-end mb-4 mb-lg-0">
                        <img src="<?= base_url('assets/' . $foto_profil_path) ?>" id="profileImage" class="rounded-circle mb-3 border border-3 border-secondary" style="width: 140px; height: 140px; object-fit: cover;">
                        <h5 class="fw-bold mb-0"><?= $profil->username ?></h5>
                        <span class="badge bg-warning text-dark mb-3"><?= strtoupper($this->session->userdata('role')) ?></span>

                        <input type="file" name="foto_profil" id="uploadFoto" class="d-none" accept="image/*">
                        <button type="button" onclick="document.getElementById('uploadFoto').click()" class="btn btn-outline-secondary btn-sm d-block mx-auto rounded-pill mb-4">
                            <i class="bi bi-camera me-2"></i> Ganti Foto Profil
                        </button>
                    </div>

                    <div class="col-lg-8 ps-lg-4">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-person-vcard me-2"></i>Identitas Pengguna</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-medium">Username</label>
                                <input type="text" name="username" class="form-control" value="<?= $profil->username ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-medium">Nama Lengkap</label>
                                <input type="text" name="nama_user" class="form-control" value="<?= $profil->nama_user ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-medium">Email Personal</label>
                                <input type="email" name="email_user" class="form-control" value="<?= $profil->email_user ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-medium">Password Baru (Opsional)</label>
                                <input type="password" name="password_user" class="form-control" placeholder="Isi untuk ganti">
                            </div>
                        </div>

                        <?php if ($this->session->userdata('role') == 'owner') : ?>
                            <hr class="my-4">
                            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-shop me-2"></i>Informasi Toko & Website</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-medium">Nama Toko</label>
                                    <input type="text" name="nama_toko" class="form-control" value="<?= $profil->nama_toko ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-medium">Email Toko</label>
                                    <input type="email" name="email_toko" class="form-control" value="<?= $profil->email_toko ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-medium">Nomor WhatsApp/HP</label>
                                    <input type="tel" name="nomor_hp" class="form-control" value="<?= $profil->nomor_hp ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-medium">Alamat Toko</label>
                                    <input type="text" name="alamat_toko" class="form-control" value="<?= $profil->alamat_toko ?>">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label small fw-medium">Deskripsi Singkat Toko</label>
                                    <textarea name="deskripsi_toko" class="form-control" rows="2"><?= $profil->deskripsi_toko ?></textarea>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="d-grid d-md-block text-end mt-4">
                            <button type="submit" class="btn btn-primary-custom px-5 rounded-pill shadow-sm">
                                <i class="bi bi-check-all me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
                <?= form_close() ?>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('uploadFoto').addEventListener('change', function(event) {
            if (event.target.files && event.target.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profileImage').src = e.target.result;
                };
                reader.readAsDataURL(event.target.files[0]);
            }
        });
    </script>
</body>

</html>