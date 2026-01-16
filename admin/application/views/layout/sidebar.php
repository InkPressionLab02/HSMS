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

        <?php if ($this->session->userdata('role') == 'admin') : ?>
            <li class="nav-header text-warning">Panel Super Admin</li>
            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(1) == 'awasi_langganan') ? 'active' : '' ?>" href="<?= base_url('awasi_langganan') ?>">
                    <i class="bi bi-shield-check me-2"></i> Pengawasan Langganan
                </a>
            </li>
        <?php endif; ?>


        <?php if ($this->session->userdata('role') == 'owner') : ?>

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
            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(1) == 'supplier') ? 'active' : '' ?>" href="<?= base_url('supplier') ?>">
                    <i class="bi bi-truck me-2"></i> Data Supplier
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(1) == 'notifikasi') ? 'active' : '' ?>" href="<?= base_url('notifikasi') ?>">
                    <i class="bi bi-bell me-2"></i> Notifikasi
                    <?php
                    // Mengambil instance CI untuk meload model langsung di view
                    $ci = &get_instance();
                    $ci->load->model('M_notifikasi');
                    $count_notif = $ci->M_notifikasi->count_total_notif($this->session->userdata('id_user'));

                    if ($count_notif > 0):
                    ?>
                        <span class="badge bg-danger rounded-pill ms-auto"><?= $count_notif ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <li class="nav-header">Manajemen Transaksi</li>
            <li class="nav-item">
                <a class="nav-link <?= in_array($this->uri->segment(1), ['pos', 'riwayat', 'metode', 'langganan']) ? '' : 'collapsed' ?>"
                    data-bs-toggle="collapse" href="#transaksiMenu" role="button"
                    aria-expanded="<?= in_array($this->uri->segment(1), ['pos', 'riwayat', 'metode', 'langganan']) ? 'true' : 'false' ?>">
                    <i class="bi bi-receipt me-2"></i> Transaksi <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div class="collapse <?= in_array($this->uri->segment(1), ['pos', 'riwayat', 'metode', 'langganan']) ? 'show' : '' ?>" id="transaksiMenu">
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
                                <i class="bi bi-credit-card me-2"></i> Metode Pembayaran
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
        <?php endif; ?>

        <li class="nav-header">Pengaturan</li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('auth/logout') ?>">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>
    </ul>
</div>