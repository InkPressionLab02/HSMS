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
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f9fc;
            color: var(--color-text-dark);
        }

        /* ------------------------------------- */
        /* Sidebar Styling (Kiri) */
        /* ------------------------------------- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--color-primary);
            color: white;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
            padding-top: 20px;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-title {
            padding: 0 20px 10px;
            font-weight: 700;
            font-size: 1.1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 15px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 10px 20px;
            font-size: 0.95rem;
            border-radius: 0;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(0, 0, 0, 0.15);
            color: white;
            border-left: 4px solid var(--color-secondary);
        }

        .nav-header {
            color: var(--color-secondary);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 8px 20px 3px;
            margin-top: 15px;
            text-transform: uppercase;
        }

        .sidebar .collapse .nav-link {
            padding-left: 35px;
            font-size: 0.9rem;
            background-color: rgba(0, 0, 0, 0.05);
        }

        /* ------------------------------------- */
        /* Main Content Styling */
        /* ------------------------------------- */
        .main-content {
            margin-left: var(--sidebar-width);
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
    $foto_profil_path = (empty($profil->foto_profil) || !file_exists(FCPATH . 'assets/img/' . $profil->foto_profil))
        ? $default_avatar
        : $profil->foto_profil;

    // Data dummy untuk Statistik (Untuk menghindari error jika controller belum mengisi data)
    $profil = $profil ?? (object)['nama_user' => 'Owner', 'username' => 'UserHSMS', 'nama_toko' => 'Toko Anda', 'role' => 'Owner', 'foto_profil' => ''];
    $stat = $stat ?? (object)['pendapatan' => 0, 'terjual' => 0, 'transaksi' => 0];

    ?>

</head>

<body>

    <div class="sidebar">
        <div class="sidebar-title text-center text-white fw-bold mb-4">
            <i class="bi bi-shop me-2"></i> STORE HSMS
        </div>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a class="nav-link active" href="<?= site_url('dashboard') ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-header">Manajemen Produk</li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('produk') ?>">
                    <i class="bi bi-box me-2"></i> Data Produk
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="bi bi-tag me-2"></i> Kategori Produk</a>
            </li>

            <li class="nav-header">Manajemen Transaksi</li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#transaksiMenu" role="button" aria-expanded="false" aria-controls="transaksiMenu">
                    <i class="bi bi-receipt me-2"></i> Transaksi <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse" id="transaksiMenu">
                    <ul class="nav flex-column ps-2">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('pos') ?>"> <i class="bi bi-calculator me-2"></i> Kasir/POS
                            </a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-check-circle me-2"></i> Riwayat Penjualan</a></li>
                        <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-credit-card me-2"></i> Pembayaran</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-header">Laporan & Statistik</li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#laporanMenu" role="button" aria-expanded="false" aria-controls="laporanMenu">
                    <i class="bi bi-graph-up me-2"></i> Laporan <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse" id="laporanMenu">
                    <ul class="nav flex-column ps-2">
                        <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-bar-chart-line me-2"></i> Grafik Penjualan</a></li>
                        <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-currency-dollar me-2"></i> Laba Bersih</a></li>
                        <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-star me-2"></i> Produk Terlaris</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-header">Pengaturan Akun</li>
            <li class="nav-item">
                <a class="nav-link" href="#profilSection">
                    <i class="bi bi-person-circle me-2"></i> Profil & Toko
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('auth/logout') ?>">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Dashboard Owner</h5>
            <div class="d-flex align-items-center">
                <span class="me-3 fw-medium small">Halo, <?= $profil->nama_user ?>!</span>
                <img src="<?= base_url('assets/img/' . $foto_profil_path) ?>" class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;">
            </div>
        </div>

        <div class="dashboard-hero">
            <h2 class="fw-bolder mb-1" style="color: var(--color-primary);">Selamat Datang, <?= $profil->username ?>!</h2>
            <p class="text-muted mb-0 small">Toko: **<?= $profil->nama_toko ?>** | Kelola operasional dan pantau performa toko Anda hari ini.</p>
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
                    <div class="card stat-card p-3">
                        <h6 class="fw-bold mb-3" style="color: var(--color-primary);">Grafik Penjualan Harian</h6>
                        <p class="small text-muted mb-3">Total Penjualan: Rp 1.920.000 (Rabu, 12 Oktober 2025)</p>

                        <div class="chart-placeholder">
                            <div class="bar" style="height: 20%;"></div>
                            <div class="bar" style="height: 35%;"></div>
                            <div class="bar" style="height: 50%;"></div>
                            <div class="bar" style="height: 70%;"></div>
                            <div class="bar" style="height: 85%;"></div>
                            <div class="bar" style="height: 95%;"></div>
                            <div class="bar" style="height: 75%;"></div>
                            <div class="bar" style="height: 60%;"></div>
                            <div class="bar" style="height: 45%;"></div>
                            <div class="bar" style="height: 30%;"></div>
                            <div class="bar" style="height: 15%;"></div>
                        </div>
                        <div class="text-center small text-muted mt-2">Waktu Penjualan (08:00 - 18:00)</div>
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
                                    <tr>
                                        <td>1.</td>
                                        <td>Beras Premium</td>
                                        <td class="text-end fw-bold">250</td>
                                    </tr>
                                    <tr>
                                        <td>2.</td>
                                        <td>Gula Pasir 1kg</td>
                                        <td class="text-end fw-bold">180</td>
                                    </tr>
                                    <tr>
                                        <td>3.</td>
                                        <td>Kopi Instan Box</td>
                                        <td class="text-end fw-bold">150</td>
                                    </tr>
                                    <tr>
                                        <td>4.</td>
                                        <td>Mie Goreng</td>
                                        <td class="text-end fw-bold">120</td>
                                    </tr>
                                    <tr>
                                        <td>5.</td>
                                        <td>Minyak Goreng 2L</td>
                                        <td class="text-end fw-bold">90</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row" id="profilSection">
                <div class="col-12">
                    <h5 class="fw-bolder mb-3" style="color: var(--color-primary);">Pengaturan Profil dan Toko</h5>
                    <div class="profile-card">

                        <h6 class="fw-bold mb-3 text-muted">Data Akun & Toko</h6>

                        <?= form_open_multipart('dashboard/update_profile') ?>
                        <div class="row">

                            <div class="col-lg-4 text-center border-end mb-4 mb-lg-0">
                                <img src="<?= base_url('assets/img/' . $foto_profil_path) ?>" id="profileImage" class="rounded-circle mb-3 border border-3 border-secondary" style="width: 120px; height: 120px; object-fit: cover;">
                                <h6 class="fw-bold mb-1 small"><?= $profil->username ?? 'N/A' ?></h6>
                                <p class="small text-muted mb-3 fst-italic">Role: <?= strtoupper($profil->role ?? 'N/A') ?></p>

                                <input type="file" name="foto_profil" id="uploadFoto" class="d-none" accept="image/*">
                                <button type="button" onclick="document.getElementById('uploadFoto').click()" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-camera me-2"></i> Ganti Foto</button>
                            </div>

                            <div class="col-lg-8 ps-lg-4">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-medium">Nama Owner/User</label>
                                        <input type="text" name="nama_user" class="form-control" value="<?= $profil->nama_user ?? '' ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-medium">Nama Toko</label>
                                        <input type="text" name="nama_toko" class="form-control" value="<?= $profil->nama_toko ?? '' ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-medium">Email</label>
                                        <input type="email" name="email_user" class="form-control" value="<?= $profil->email_user ?? '' ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-medium">Nomor HP</label>
                                        <input type="tel" name="nomor_hp" class="form-control" value="<?= $profil->nomor_hp ?? '' ?>">
                                    </div>
                                    <div class="col-12 mb-4">
                                        <label class="form-label small fw-medium">Alamat Toko</label>
                                        <textarea name="alamat_toko" class="form-control" rows="2"><?= $profil->alamat_toko ?? '' ?></textarea>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary-custom rounded-pill px-4 btn-sm">
                                    <i class="bi bi-save me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>

                        <?= form_close() ?>
                    </div>
                </div>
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