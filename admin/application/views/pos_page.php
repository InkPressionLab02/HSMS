<div class="main-content">
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php
    $id_user = $this->session->userdata('id_user');
    $status = $this->M_auth->get_user_subscription($id_user);
    $transaksi_count = $this->M_auth->count_transaksi_hari_ini($id_user);
    $limit_harian = 20;
    $is_limit_reached = ($status == 'training' && $transaksi_count >= $limit_harian);
    ?>

    <?php if ($status == 'training'): ?>
        <div class="alert <?= $is_limit_reached ? 'alert-danger' : 'alert-warning' ?> border-0 shadow-sm mb-4 d-flex justify-content-between align-items-center">
            <div>
                <i class="bi <?= $is_limit_reached ? 'bi-exclamation-octagon-fill' : 'bi-info-circle-fill' ?> me-2"></i>
                Status Akun: <b>Training</b>. Transaksi Hari Ini: <b><?= $transaksi_count ?> / <?= $limit_harian ?></b>
            </div>
            <a href="https://wa.me/628123456789" class="btn btn-sm <?= $is_limit_reached ? 'btn-danger' : 'btn-dark' ?> rounded-pill px-3">Upgrade ke Premium</a>
        </div>
    <?php else: ?>
        <div class="alert alert-success border-0 shadow-sm mb-4 py-2" style="background-color: #d1e7dd; color: #0f5132; font-size: 0.9rem;">
            <i class="bi bi-patch-check-fill me-2"></i> Akun Premium: <b>Tanpa Batas Transaksi Harian</b>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="row g-3 mb-4 align-items-center">
                <div class="col-md-4">
                    <h3 class="fw-bold mb-1">Kasir / POS</h3>
                    <p class="text-secondary small mb-0">Klik pada produk untuk menambah ke keranjang.</p>
                </div>
                
                <div class="col-md-3">
                    <select id="filterCategorySelect" class="form-select rounded-pill shadow-none border" onchange="filterProducts()">
                        <option value="all">Semua Kategori</option>
                        <?php foreach ($kategori as $kat): ?>
                            <option value="<?= $kat['id_kategori'] ?>"><?= $kat['nama_kategori'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-pill"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchProduct" class="form-control border-start-0 rounded-end-pill shadow-none" placeholder="Cari nama produk..." onkeyup="filterProducts()">
                    </div>
                </div>
            </div>

            <div class="row g-3" id="productList">
                <?php if (!empty($produk)): foreach ($produk as $p): ?>
                        <div class="col-md-4 product-item" data-nama="<?= strtolower($p['nama_produk']) ?>" data-category="<?= $p['id_kategori'] ?>">
                            <div class="card h-100 border-0 shadow-sm p-2 text-center"
                                 style="cursor: pointer; border-radius: 12px;"
                                 onclick="addToCart(<?= $p['id_produk'] ?>, '<?= $p['nama_produk'] ?>', <?= $p['harga_jual'] ?>)">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-1"><?= $p['nama_produk'] ?></h6>
                                    <p class="text-primary fw-bold mb-1">Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?></p>
                                    <span class="badge bg-light text-muted fw-normal border">Stok: <?= $p['stok_produk'] ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;
                else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-box-seam fs-1 text-muted opacity-25"></i>
                        <p class="text-muted mt-2">Produk tidak tersedia</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 20px; border-radius: 15px;">
                <h5 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i>Keranjang</h5>

                <form action="<?= site_url('pos/simpan_transaksi') ?>" method="POST" id="transactionForm">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <div id="cartItems" class="mb-3" style="max-height: 350px; overflow-y: auto;">
                        <p class="text-center text-muted py-4">Keranjang masih kosong</p>
                    </div>

                    <hr class="text-muted opacity-25">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-secondary small">Total Tagihan</span>
                        <input type="hidden" name="total_harga" id="inputTotal" value="0">
                        <h4 class="fw-bold text-primary mb-0" id="displayTotal">Rp 0</h4>
                    </div>

                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-1">Metode Pembayaran</label>
                        <select name="id_metode" id="id_metode" class="form-select border-0 bg-light shadow-none" onchange="updateMetodeInfo()">
                            <?php foreach ($metode as $m): ?>
                                <option value="<?= $m['id_metode'] ?>"
                                    data-jenis="<?= $m['jenis_metode'] ?>"
                                    data-nomor="<?= $m['nomor_dompet'] ?>"
                                    data-qr="<?= $m['foto_qr'] ?>">
                                    <?= $m['nama_metode'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div id="metode_info_box" class="mt-3 p-3 border rounded-3 bg-white text-center d-none" style="border-style: dashed !important;">
                            <div id="info_text_area">
                                <small class="text-muted d-block" id="label_metode">Nomor Tujuan:</small>
                                <h5 class="fw-bold text-primary mb-0" id="nomor_metode"></h5>
                            </div>
                            <div id="info_qr_area" class="d-none">
                                <img src="" id="img_qr_metode" class="img-fluid rounded border p-1" style="max-height: 180px;">
                                <p class="small text-muted mt-2 mb-0">Tunjukkan QR ke pelanggan</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-1">Uang Diterima</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0">Rp</span>
                            <input type="number" name="uang_dibayar" id="bayar" class="form-control form-control-lg border-0 bg-light shadow-none" required onkeyup="hitungKembalian()" placeholder="0">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-4">
                        <span class="small text-secondary">Kembalian</span>
                        <span class="fw-bold text-success" id="kembalian">Rp 0</span>
                    </div>

                    <?php if ($is_limit_reached): ?>
                        <button type="button" class="btn btn-secondary w-100 fw-bold py-3" disabled>LIMIT TERCAPAI</button>
                    <?php else: ?>
                        <button type="button" class="btn btn-warning w-100 fw-bold text-white py-3 shadow-sm border-0" id="btnSubmit" disabled onclick="cekSebelumSimpan()">
                            SELESAIKAN TRANSAKSI
                        </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let cart = [];
    const isLimitReached = <?= $is_limit_reached ? 'true' : 'false' ?>;

    function filterProducts() {
        let category = document.getElementById('filterCategorySelect').value;
        let search = document.getElementById('searchProduct').value.toLowerCase();

        document.querySelectorAll('.product-item').forEach(item => {
            let matchName = item.getAttribute('data-nama').includes(search);
            let matchCategory = (category === 'all' || item.getAttribute('data-category') === category);

            if (matchName && matchCategory) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }

    function addToCart(id, nama, harga) {
        if (isLimitReached) return alert('Limit transaksi harian akun training telah tercapai.');
        let found = cart.find(item => item.id === id);
        if (found) {
            found.qty++;
        } else {
            cart.push({ id, nama, harga, qty: 1 });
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
        let btnSubmit = document.getElementById('btnSubmit');

        if (cart.length === 0) {
            html = '<p class="text-center text-muted py-4 small">Keranjang masih kosong</p>';
            if (btnSubmit) btnSubmit.disabled = true;
        } else {
            if (btnSubmit && !isLimitReached) btnSubmit.disabled = false;
            cart.forEach((item, index) => {
                let subtotal = item.qty * item.harga;
                total += subtotal;
                html += `
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <div style="width: 65%">
                        <div class="fw-bold" style="font-size: 0.85rem;">${item.nama}</div>
                        <small class="text-muted">${item.qty} x ${item.harga.toLocaleString('id-ID')}</small>
                        <input type="hidden" name="id_produk[]" value="${item.id}">
                        <input type="hidden" name="qty[]" value="${item.qty}">
                    </div>
                    <div class="text-end">
                        <div class="fw-bold small mb-1">Rp ${subtotal.toLocaleString('id-ID')}</div>
                        <button type="button" class="btn btn-sm p-0 text-danger" onclick="removeFromCart(${index})">Hapus</button>
                    </div>
                </div>`;
            });
        }
        document.getElementById('cartItems').innerHTML = html;
        document.getElementById('displayTotal').innerText = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('inputTotal').value = total;
        
        // Update info jika keranjang berubah (terutama untuk set nominal uang pas)
        updateMetodeInfo();
    }

    function updateMetodeInfo() {
        const select = document.getElementById('id_metode');
        if (!select) return;
        
        const opt = select.options[select.selectedIndex];
        const jenis = opt.getAttribute('data-jenis');
        const nomor = opt.getAttribute('data-nomor');
        const qr = opt.getAttribute('data-qr');
        const infoBox = document.getElementById('metode_info_box');
        const totalHarga = document.getElementById('inputTotal').value;

        // Reset tampilan box info
        infoBox.classList.add('d-none');
        document.getElementById('info_text_area').classList.add('d-none');
        document.getElementById('info_qr_area').classList.add('d-none');

        if (jenis === 'tunai') {
            // Biarkan user input manual, tidak menampilkan box info tambahan
        } else {
            // Tampilkan box info untuk non-tunai (Transfer/QRIS Manual)
            infoBox.classList.remove('d-none');
            
            if (jenis === 'qris') {
                document.getElementById('info_qr_area').classList.remove('d-none');
                document.getElementById('img_qr_metode').src = "<?= base_url('assets/img/metode/') ?>" + qr;
            } else {
                document.getElementById('info_text_area').classList.remove('d-none');
                document.getElementById('nomor_metode').innerText = nomor ? nomor : '-';
            }
            
            // Otomatis isi kolom 'Bayar' dengan nominal pas untuk metode non-tunai
            if (totalHarga > 0) {
                document.getElementById('bayar').value = totalHarga;
            }
        }
        hitungKembalian();
    }

    function hitungKembalian() {
        let total = parseInt(document.getElementById('inputTotal').value) || 0;
        let bayar = parseInt(document.getElementById('bayar').value) || 0;
        let display = document.getElementById('kembalian');
        let btn = document.getElementById('btnSubmit');

        if (total > 0 && bayar >= total) {
            display.innerText = 'Rp ' + (bayar - total).toLocaleString('id-ID');
            display.className = 'fw-bold text-success';
            if (btn && !isLimitReached) btn.disabled = false;
        } else {
            display.innerText = (bayar > 0) ? 'Uang Kurang' : 'Rp 0';
            display.className = 'fw-bold text-danger';
            if (btn) btn.disabled = true;
        }
    }

    function cekSebelumSimpan() {
        if (confirm("Selesaikan transaksi?")) {
            document.getElementById('transactionForm').submit();
        }
    }

    window.onload = updateMetodeInfo;
</script>