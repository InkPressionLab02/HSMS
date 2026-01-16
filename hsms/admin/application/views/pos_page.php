<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir POS | STORE HSMS</title>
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

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
        }

        .product-card {
            cursor: pointer;
            transition: 0.3s;
            border: none;
            border-radius: 12px;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .cart-container {
            position: sticky;
            top: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .btn-warning {
            background-color: var(--color-primary);
            border: none;
        }

        .btn-warning:hover {
            background-color: #e59a00;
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
                <a class="nav-link" href="<?= site_url('produk') ?>"><i class="bi bi-box me-2"></i> Data Produk</a>
            </li>

            <li class="nav-header">Manajemen Transaksi</li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#transaksiMenu" role="button" aria-expanded="true">
                    <i class="bi bi-receipt me-2"></i> Transaksi <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse show" id="transaksiMenu">
                    <ul class="nav flex-column ps-2">
                        <li class="nav-item">
                            <a class="nav-link active" href="<?= site_url('pos') ?>">
                                <i class="bi bi-calculator me-2"></i> Kasir/POS
                            </a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-check-circle me-2"></i> Riwayat Penjualan</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-header">Pengaturan</li>
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('auth/logout') ?>">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-md-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold">Kasir / POS</h3>
                    <div class="input-group w-50">
                        <span class="input-group-text bg-white border-end-0 rounded-start-pill"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchProduct" class="form-control border-start-0 rounded-end-pill" placeholder="Cari nama produk...">
                    </div>
                </div>

                <div class="row g-3" id="productList">
                    <?php if (!empty($produk)): foreach ($produk as $p): ?>
                            <div class="col-md-4 product-item" data-nama="<?= strtolower($p['nama_produk']) ?>">
                                <div class="card h-100 product-card shadow-sm p-2 text-center" onclick="addToCart(<?= $p['id_produk'] ?>, '<?= $p['nama_produk'] ?>', <?= $p['harga_jual'] ?>)">
                                    <div class="card-body">
                                        <h6 class="fw-bold mb-1"><?= $p['nama_produk'] ?></h6>
                                        <p class="text-primary fw-bold mb-1">Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?></p>
                                        <small class="text-muted">Stok: <?= $p['stok_produk'] ?></small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach;
                    else: ?>
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-box-seam fs-1 text-muted opacity-50"></i>
                            <p class="text-muted">Produk tidak tersedia</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-4">
                <div class="cart-container p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i>Keranjang</h5>

                    <form action="<?= site_url('pos/simpan_transaksi') ?>" method="POST">
                        <div id="cartItems" class="mb-3" style="max-height: 300px; overflow-y: auto; overflow-x: hidden;">
                            <p class="text-center text-muted py-4">Keranjang kosong</p>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Total Harga</span>
                            <input type="hidden" name="total_harga" id="inputTotal" value="0">
                            <h4 class="fw-bold text-primary" id="displayTotal">Rp 0</h4>
                        </div>

                        <div class="mb-3">
                            <label class="small fw-bold mb-1">Metode Pembayaran</label>
                            <select name="id_metode" class="form-select bg-light border-0">
                                <?php if (!empty($metode)): ?>
                                    <?php foreach ($metode as $m): ?>
                                        <option value="<?= $m['id_metode'] ?>"><?= $m['nama_metode'] ?></option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option disabled selected>-- Tidak ada metode aktif --</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="small fw-bold mb-1 text-danger">Uang Dibayar (Tunai)</label>
                            <input type="number" name="uang_dibayar" id="bayar" class="form-control form-control-lg border-2 border-primary" required onkeyup="hitungKembalian()" placeholder="0">
                        </div>

                        <div class="d-flex justify-content-between mb-4">
                            <span>Kembalian</span>
                            <span class="fw-bold text-success" id="kembalian">Rp 0</span>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 fw-bold text-white py-3 rounded-3 shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> SELESAIKAN TRANSAKSI
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let cart = [];

        function addToCart(id, nama, harga) {
            let found = cart.find(item => item.id === id);
            if (found) {
                found.qty++;
            } else {
                cart.push({
                    id,
                    nama,
                    harga,
                    qty: 1
                });
            }
            renderCart();
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            renderCart();
        }

        function renderCart() {
            let html = '';
            let total = 0;
            if (cart.length === 0) {
                html = '<p class="text-center text-muted py-4">Keranjang kosong</p>';
            } else {
                cart.forEach((item, index) => {
                    let subtotal = item.qty * item.harga;
                    total += subtotal;
                    html += `
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div style="width: 60%">
                                <div class="fw-bold small">${item.nama}</div>
                                <small class="text-muted">${item.qty} x ${item.harga.toLocaleString('id-ID')}</small>
                            </div>
                            <div class="fw-bold small text-end">Rp ${subtotal.toLocaleString('id-ID')}</div>
                            <button type="button" class="btn btn-sm text-danger" onclick="removeFromCart(${index})"><i class="bi bi-x-circle"></i></button>
                        </div>`;
                });
            }
            document.getElementById('cartItems').innerHTML = html;
            document.getElementById('displayTotal').innerText = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('inputTotal').value = total;
            hitungKembalian();
        }

        function hitungKembalian() {
            let total = parseInt(document.getElementById('inputTotal').value) || 0;
            let bayar = parseInt(document.getElementById('bayar').value) || 0;
            let kembalian = bayar - total;
            document.getElementById('kembalian').innerText = 'Rp ' + (kembalian > 0 ? kembalian.toLocaleString('id-ID') : 0);
        }

        // Pencarian Real-time
        document.getElementById('searchProduct').addEventListener('keyup', function() {
            let value = this.value.toLowerCase();
            document.querySelectorAll('.product-item').forEach(item => {
                let nama = item.getAttribute('data-nama');
                item.style.display = nama.includes(value) ? '' : 'none';
            });
        });
    </script>
</body>

</html>