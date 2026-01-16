<div class="sidebar">
    <div class="sidebar-title text-center text-white fw-bold mb-4">
        <i class="bi bi-shop me-2"></i> STORE HSMS
    </div>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-header">Manajemen Produk</li>
        <li class="nav-item">
            <a class="nav-link <?= ($this->uri->segment(1) == 'produk') ? 'active' : '' ?>" href="<?= base_url('produk') ?>">
                <i class="bi bi-box me-2"></i> Data Produk
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= ($this->uri->segment(1) == 'kategori') ? 'active' : '' ?>" href="<?= base_url('kategori') ?>">
                <i class="bi bi-tag me-2"></i> Kategori Produk
            </a>
        </li>


        <li class="nav-header">Manajemen Transaksi</li>
        <li class="nav-item">
            <a class="nav-link <?= ($this->uri->segment(1) == 'pos' || $this->uri->segment(1) == 'riwayat') ? '' : 'collapsed' ?>"
                data-bs-toggle="collapse" href="#transaksiMenu" role="button"
                aria-expanded="<?= ($this->uri->segment(1) == 'pos' || $this->uri->segment(1) == 'riwayat') ? 'true' : 'false' ?>">
                <i class="bi bi-receipt me-2"></i> Transaksi <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <div class="collapse <?= ($this->uri->segment(1) == 'pos' || $this->uri->segment(1) == 'riwayat') ? 'show' : '' ?>" id="transaksiMenu">
                <ul class="nav flex-column ps-2">

                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == 'pos') ? 'active' : '' ?>" href="<?= base_url('pos') ?>">
                            <i class="bi bi-calculator me-2"></i> Kasir/POS
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == 'riwayat') ? 'active' : '' ?>" href="<?= base_url('riwayat') ?>">
                            <i class="bi bi-check-circle me-2"></i> Riwayat Penjualan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == 'metode') ? 'active' : '' ?>" href="<?= base_url('metode') ?>">
                            <i class="bi bi-check-circle me-2"></i> Metode Pembayaran
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($this->uri->segment(1) == 'langganan') ? 'active' : '' ?>" href="<?= base_url('langganan') ?>">
                            <i class="bi bi-gem me-2"></i> Langganan Premium
                        </a>
                    </li>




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