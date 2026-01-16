<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Produk | STORE HSMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar-bg: #f6a800;
            --sidebar-width: 260px;
            --color-primary: #f6a800;
            --color-secondary: #ffc107;
            --text-dark: #333;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
        }

        /* Sidebar Style */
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
            transition: all 0.3s;
        }

        .sidebar-title {
            padding: 0 20px 10px;
            font-weight: 700;
            font-size: 1.2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 15px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.9);
            padding: 12px 20px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(0, 0, 0, 0.1);
            color: white;
            border-left: 4px solid white;
        }

        .nav-header {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.7rem;
            font-weight: 700;
            padding: 20px 20px 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Main Content Style */
        .main-content {
            margin-left: var(--sidebar-width);
            /* Memberi ruang agar tidak tertutup sidebar */
            padding: 40px;
            min-height: 100vh;
            transition: all 0.3s;
        }

        /* Style Tabel & Gambar */
        .img-product {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .card-table {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .badge-stok {
            border-radius: 8px;
            padding: 6px 12px;
        }

        .search-box {
            border-radius: 10px 0 0 10px;
            border: 1px solid #dee2e6;
        }

        .btn-search {
            border-radius: 0 10px 10px 0;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .sidebar.active {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-title text-center text-white fw-bold mb-4">
            <i class="bi bi-shop me-2"></i> STORE HSMS
        </div>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('dashboard') ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-header">Manajemen Produk</li>
            <li class="nav-item">
                <a class="nav-link active" href="#"><i class="bi bi-box me-2"></i> Data Produk</a>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">Manajemen Data Produk</h3>
                <p class="text-secondary">Kelola stok dan harga barang toko Anda secara real-time.</p>
            </div>
            <a href="<?= site_url('produk/tambah') ?>" class="btn btn-warning fw-bold text-white rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i> Tambah Produk
            </a>
        </div>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card card-table p-4 bg-white">
            <form action="<?= site_url('produk') ?>" method="GET" class="mb-4">
                <div class="input-group" style="max-width: 450px;">
                    <input type="text" name="search" class="form-control search-box" placeholder="Cari nama produk atau ID..." value="<?= $this->input->get('search') ?>">
                    <button class="btn btn-warning text-white btn-search" type="submit"><i class="bi bi-search"></i></button>
                    <?php if ($this->input->get('search')): ?>
                        <a href="<?= site_url('produk') ?>" class="btn btn-light ms-2 rounded-pill shadow-sm"><i class="bi bi-x-lg"></i> Reset</a>
                    <?php endif; ?>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Satuan</th>
                            <th>Stok</th>
                            <th>Harga Jual</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($produk)): foreach ($produk as $p): ?>
                                <tr>
                                    <td class="ps-3"><span class="text-secondary small fw-bold">#<?= $p['id_produk'] ?></span></td>
                                    <td>
                                        <img src="<?= base_url('assets/img/produk/' . $p['foto_produk']) ?>" class="img-product" alt="img">
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= $p['nama_produk'] ?></div>
                                        <small class="text-muted">Modal: Rp <?= number_format($p['harga_modal'], 0, ',', '.') ?></small>
                                    </td>
                                    <td><span class="badge bg-light text-dark border"><?= $p['satuan_produk'] ?></span></td>
                                    <td>
                                        <?php if ($p['stok_produk'] <= $p['stok_minimal']): ?>
                                            <span class="badge bg-danger badge-stok"><i class="bi bi-exclamation-triangle-fill"></i> Sisa <?= $p['stok_produk'] ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-success badge-stok"><?= $p['stok_produk'] ?> Tersedia</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold text-primary">Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <a href="<?= site_url('produk/edit/' . $p['id_produk']) ?>" class="btn btn-sm btn-outline-primary rounded-pill me-1" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= site_url('produk/hapus/' . $p['id_produk']) ?>"
                                            class="btn btn-sm btn-outline-danger rounded-pill"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-box-seam text-secondary opacity-25" style="font-size: 3rem;"></i>
                                    <p class="text-secondary mt-2">Ups! Produk tidak ditemukan.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>