<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'Dashboard Owner' ?> | STORE HSMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --color-primary: #f6a800;
            /* Kuning/Orange Utama */
            --color-secondary: #ffc107;
            --color-bg-light: #fff8e1;
            --color-text-dark: #333;

        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f9fc;
            color: var(--color-text-dark);
        }

        .nav-header {
            color: var(--color-secondary);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 8px 20px 3px;
            margin-top: 15px;
            text-transform: uppercase;
        }

        /* ------------------------------------- */
        /* Main Content Styling */
        /* ------------------------------------- */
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

        /* CSS Card Statistik */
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

        .stat-value-small {
            font-size: 1.1rem !important;
            font-weight: 700;
        }


        .stat-card .text-muted {
            line-height: 1;
            font-size: 0.75rem;
            font-weight: 500;
            margin-bottom: 3px;
        }

        /* CSS Feature Card */
        .feature-card {
            border: 1px solid #f0f0f0;
            background-color: white;
            border-radius: 0.75rem;
            padding: 20px;
            height: 100%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .feature-card i {
            font-size: 2.2rem;
            color: var(--color-primary);
            margin-bottom: 10px;
        }

        .feature-card h6 {
            font-weight: 700;
            font-size: 1rem;
        }

        /* CSS Grafik Placeholder */
        .chart-placeholder {
            height: 250px;
            background-color: white;
            border-radius: 0.5rem;
            padding: 15px;
            display: flex;
            align-items: flex-end;
            /* Batang mulai dari bawah */
            justify-content: space-around;
        }

        .bar {
            width: 8%;
            background-color: var(--color-primary);
            border-radius: 5px 5px 0 0;
            transition: height 0.5s;
            position: relative;
        }

        .bar:nth-child(even) {
            background-color: var(--color-secondary);
        }

        /* CSS Tabel Produk Terlaris */
        .table-terlaris th,
        .table-terlaris td {
            font-size: 0.85rem;
            padding: 0.5rem;
            vertical-align: middle;
        }

        .table-terlaris th {
            font-weight: 600;
            background-color: #f8f9fa;
        }

        .table-terlaris tbody tr:hover {
            background-color: var(--color-bg-light);
        }

        .profile-card {
            background-color: white;
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 25px;
        }

        .profile-card .form-label {
            font-size: 0.8rem;
        }

        .profile-card .form-control {
            font-size: 0.9rem;
        }

        .btn-primary-custom {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
        }

        .btn-primary-custom:hover {
            background-color: #e09800;
            border-color: #e09800;
        }
    </style>

    <?php
    $default_avatar = 'default_avatar.png';
    $foto_profil_path = (empty($profil->foto_profil) || !file_exists(FCPATH . 'assets/' . $profil->foto_profil))
        ? $default_avatar
        : $profil->foto_profil;

    // Data dummy untuk Statistik (Untuk menghindari error jika controller belum mengisi data)
    $profil = $profil ?? (object)['nama_user' => 'Owner', 'username' => 'UserHSMS', 'nama_toko' => 'Toko Anda', 'role' => 'Owner', 'foto_profil' => ''];
    $stat = $stat ?? (object)['pendapatan' => 0, 'terjual' => 0, 'transaksi' => 0];

    ?>

</head>

<body>

    <div class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Dashboard Owner</h5>
            <div class="d-flex align-items-center">
                <span class="me-3 fw-medium small">Halo, <?= $profil->nama_user ?>!</span>
                <img src="<?= base_url('assets/' . $foto_profil_path) ?>" class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;">
            </div>
        </div>

        <div class="dashboard-hero">
            <h2 class="fw-bolder mb-1" style="color: var(--color-primary);">Selamat Datang, <?= $profil->username ?>!</h2>
            <p class="text-muted mb-0 small">Toko: <?= $profil->nama_toko ?> | Kelola operasional dan pantau performa toko Anda hari ini.</p>
        </div>

        <div class="container-fluid p-4">

            <div class="row mb-4">

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card stat-card">
                        <div class="card-content d-flex align-items-center">
                            <div class="icon-container">
                                <i class="bi bi-currency-dollar card-icon"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0">Total Pendapatan</p>
                                <h5 class="card-title mb-0">Rp <?= number_format($stat->pendapatan, 0, ',', '.') ?></h5>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card stat-card">
                        <div class="card-content d-flex align-items-center">
                            <div class="icon-container">
                                <i class="bi bi-box-seam card-icon"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0">Total Barang Terjual</p>
                                <h5 class="card-title mb-0"><?= $stat->terjual ?> Item</h5>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card stat-card">
                        <div class="card-content d-flex align-items-center">
                            <div class="icon-container">
                                <i class="bi bi-cart4 card-icon"></i>
                            </div>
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
                            <div class="icon-container">
                                <i class="bi bi-graph-up-arrow card-icon"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0">Pertumbuhan Bulan Ini</p>
                                <h5 class="card-title mb-0 text-success" style="font-size: 1.3rem;">+12.5%</h5>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


            <div class="row mb-5">

                <div class="col-lg-8 mb-3">
                    <div class="card p-3 border-0 shadow-sm" style="border-radius: 15px; background: #fff;">
                        <h6 class="fw-bold mb-1" style="color: #f6a800;">Grafik Penjualan Harian</h6>
                        <p class="small text-muted mb-4">
                            Total Penjualan: <strong>Rp <?= number_format($total_hari_ini, 0, ',', '.') ?></strong>
                            (<?= date('l, d M Y') ?>)
                        </p>

                        <div style="overflow-x: auto; padding-bottom: 10px;">
                            <div style="display: flex; align-items: flex-end; justify-content: space-between; height: 220px; min-width: 650px; border-bottom: 2px solid #f0f0f0; padding: 0 10px;">

                                <?php foreach ($grafik as $jam => $total):
                                    // Hitung persentase tinggi batang
                                    $height = ($total > 0) ? ($total / $max_tinggi) * 100 : 0;
                                    // Warna batang: Kuning jika ada data, abu-abu sangat muda jika kosong
                                    $color = ($total > 0) ? '#f6a800' : '#f8f9fa';
                                ?>
                                    <div style="width: 3.5%; display: flex; flex-direction: column; align-items: center; height: 100%; justify-content: flex-end;">

                                        <div style="width: 100%; 
                                    height: <?= ($total > 0) ? $height : '2' ?>%; 
                                    background-color: <?= $color ?>; 
                                    border-radius: 4px 4px 0 0; 
                                    transition: all 0.3s; 
                                    cursor: pointer;
                                    min-height: <?= ($total > 0) ? '5px' : '2px' ?>;"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Jam <?= sprintf('%02d:00', $jam) ?>: Rp <?= number_format($total, 0, ',', '.') ?>">
                                        </div>

                                        <span style="font-size: 10px; color: #adb5bd; margin-top: 8px; font-weight: 500;">
                                            <?= sprintf('%02d', $jam) ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>

                            </div>
                        </div>

                        <div class="text-center small text-muted mt-3">
                            <i class="bi bi-info-circle me-1"></i> Data diperbarui berdasarkan waktu transaksi (00:00 - 22:00)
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
                                            <td colspan="3" class="text-center text-muted small">Belum ada data penjualan</td>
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
                        <span class="badge bg-warning text-dark mb-3"><?= strtoupper($profil->role) ?></span>

                        <input type="file" name="foto_profil" id="uploadFoto" class="d-none" accept="image/*">
                        <button type="button" onclick="document.getElementById('uploadFoto').click()" class="btn btn-outline-secondary btn-sm d-block mx-auto rounded-pill mb-4">
                            <i class="bi bi-camera me-2"></i> Ganti Foto Profil
                        </button>

                        <div class="alert alert-info py-2 small text-start">
                            <i class="bi bi-info-circle me-1"></i> Biarkan <b>Password</b> kosong jika tidak ingin mengubahnya.
                        </div>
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
                            <div class="col-md-12 mb-4">
                                <label class="form-label small fw-medium">SEO / Deskripsi Website</label>
                                <textarea name="deskripsi_website" class="form-control" rows="2" placeholder="Deskripsi untuk pencarian Google"><?= $profil->deskripsi_website ?></textarea>
                            </div>
                        </div>

                        <div class="d-grid d-md-block text-end">
                            <button type="submit" class="btn btn-primary-custom px-5 rounded-pill shadow-sm">
                                <i class="bi bi-check-all me-2"></i> Simpan Semua Perubahan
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

        // Script untuk placeholder animasi bar chart (opsional)
        document.addEventListener('DOMContentLoaded', function() {
            const bars = document.querySelectorAll('.chart-placeholder .bar');
            bars.forEach(bar => {
                // Set random initial height for visual variety
                const randomHeight = Math.floor(Math.random() * 80) + 15; // 15% to 95%
                bar.style.height = `${randomHeight}%`;
            });
        });
    </script>

</body>

</html>