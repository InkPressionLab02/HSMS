<div class="main-content">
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

    <?php
    $status = $this->M_auth->get_user_subscription($this->session->userdata('id_user'));
    $transaksi_count = $this->M_auth->count_transaksi_hari_ini($this->session->userdata('id_user'));
    ?>

    <?php if ($status == 'training'): ?>
        <div class="alert alert-warning border-0 shadow-sm mb-4 d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-info-circle-fill me-2"></i>
                Akun Training: Anda telah melakukan <b><?= $transaksi_count ?>/20</b> transaksi hari ini.
            </div>
            <a href="<?= site_url('langganan') ?>" class="btn btn-sm btn-dark rounded-pill">Buka Limit</a>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1">Kasir / POS</h3>
                    <p class="text-secondary small">Klik pada produk untuk menambah ke keranjang.</p>
                </div>
                <div class="input-group" style="max-width: 300px;">
                    <span class="input-group-text bg-white border-end-0 rounded-start-pill"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="searchProduct" class="form-control border-start-0 rounded-end-pill shadow-none" placeholder="Cari nama produk...">
                </div>
            </div>

            <div class="row g-3" id="productList">
                <?php if (!empty($produk)): foreach ($produk as $p): ?>
                        <div class="col-md-4 product-item" data-nama="<?= strtolower($p['nama_produk']) ?>">
                            <div class="card h-100 border-0 shadow-sm p-2 text-center"
                                style="cursor: pointer; transition: 0.3s; border-radius: 12px;"
                                onclick="addToCart(<?= $p['id_produk'] ?>, '<?= $p['nama_produk'] ?>', <?= $p['harga_jual'] ?>)"
                                onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.1)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.05)';">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-1" style="font-size: 0.9rem;"><?= $p['nama_produk'] ?></h6>
                                    <p class="text-primary fw-bold mb-1">Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?></p>
                                    <span class="badge bg-light text-muted fw-normal border" style="font-size: 0.75rem;">Stok: <?= $p['stok_produk'] ?></span>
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
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 20px; border-radius: 15px; z-index: 10;">
                <h5 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i>Keranjang Belanja</h5>

                <form action="<?= site_url('pos/simpan_transaksi') ?>" method="POST" id="transactionForm">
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
                        <select name="id_metode" class="form-select border-0 bg-light shadow-none" style="font-size: 0.9rem;">
                            <?php foreach ($metode as $m): ?>
                                <option value="<?= $m['id_metode'] ?>"><?= $m['nama_metode'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-1">Uang Diterima</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0">Rp</span>
                            <input type="number" name="uang_dibayar" id="bayar" class="form-control form-control-lg border-0 bg-light shadow-none" required onkeyup="hitungKembalian()" placeholder="0">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-4 px-1">
                        <span class="small text-secondary">Kembalian</span>
                        <span class="fw-bold text-success" id="kembalian">Rp 0</span>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 fw-bold text-white py-3 rounded-3 shadow-sm border-0" id="btnSubmit" disabled>
                        SELESAIKAN TRANSAKSI
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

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
            html = '<p class="text-center text-muted py-4 small">Keranjang masih kosong</p>';
            document.getElementById('btnSubmit').disabled = true;
        } else {
            document.getElementById('btnSubmit').disabled = false;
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
                        <button type="button" class="btn btn-sm p-0 text-danger border-0" onclick="removeFromCart(${index})" style="font-size: 0.75rem;">
                            <i class="bi bi-trash me-1"></i>Hapus
                        </button>
                    </div>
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

        let displayKembalian = document.getElementById('kembalian');
        let btnSubmit = document.getElementById('btnSubmit');

        if (total > 0 && bayar >= total) {
            displayKembalian.innerText = 'Rp ' + kembalian.toLocaleString('id-ID');
            displayKembalian.className = 'fw-bold text-success';
            btnSubmit.disabled = false;
        } else if (total > 0 && bayar > 0) {
            displayKembalian.innerText = 'Uang Kurang';
            displayKembalian.className = 'fw-bold text-danger';
            btnSubmit.disabled = true;
        } else {
            displayKembalian.innerText = 'Rp 0';
            btnSubmit.disabled = true;
        }
    }

    document.getElementById('searchProduct').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        document.querySelectorAll('.product-item').forEach(item => {
            let nama = item.getAttribute('data-nama');
            item.style.display = nama.includes(value) ? '' : 'none';
        });
    });
</script>