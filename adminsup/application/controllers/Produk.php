<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_auth');

        // Proteksi Halaman: Wajib login
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('auth/login');
        }
    }

    /**
     * Menampilkan daftar produk milik user yang login
     */
    public function index()
    {
        $id_user = $this->session->userdata('id_user');

        // Ambil DATA PRODUK (Bukan riwayat)
        $data['produk'] = $this->M_auth->get_all_produk($id_user);
        $data['title']  = "Data Produk | STORE HSMS";

        // Panggil layout secara berurutan
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar'); // Pastikan file sidebar.php sudah ada di folder layout
        $this->load->view('produk_view', $data); // Ini file isi produk Anda
        $this->load->view('layout/footer');
    }

    /**
     * Form Tambah Produk
     */
    public function tambah()
    {
        $data['title'] = "Tambah Produk Baru | STORE HSMS";
        $this->load->view('tambah_produk_view', $data);

        // PANGGIL LAYOUT LENGKAP DISINI
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('tambah_produk_view', $data);
        $this->load->view('layout/footer');
    }

    /**
     * Proses Simpan Produk Baru
     */
    public function simpan()
    {


        $id_user = $this->session->userdata('id_user');

        // --- START VALIDASI SUBSCRIPTION ---
        $status = $this->M_auth->get_user_subscription($id_user);
        $total_produk = $this->M_auth->count_produk_user($id_user);

        if ($status == 'training' && $total_produk >= 50) {
            $this->session->set_flashdata('error', 'Batas maksimal 50 produk tercapai. Silakan upgrade ke Premium!');
            redirect('produk');
        }
        // --- END VALIDASI SUBSCRIPTION ---

        // (Lanjutkan kode upload foto dan simpan data seperti semula)
        $config['upload_path']   = './assets/img/produk/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $config['max_size']      = 2048;
        $config['file_name']     = 'prod-' . time();

        // 1. Konfigurasi Upload
        $config['upload_path']   = './assets/img/produk/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $config['max_size']      = 2048; // 2MB
        $config['file_name']     = 'prod-' . time();

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('foto_produk')) {
            $file_name = $this->upload->data('file_name');
        } else {
            // Jika gagal upload, gunakan default (opsional: bisa tambahkan error message)
            $file_name = 'default.jpg';
        }

        $data_produk = [
            'id_user'       => $id_user,
            'id_kategori'   => $this->input->post('id_kategori'),
            'nama_produk'   => $this->input->post('nama_produk'),
            'harga_modal'   => $this->input->post('harga_modal'),
            'harga_jual'    => $this->input->post('harga_jual'),
            'stok_produk'   => $this->input->post('stok_produk'),
            'stok_minimal'  => $this->input->post('stok_minimal'),
            'satuan_produk' => $this->input->post('satuan_produk'),
            'foto_produk'   => $file_name
        ];

        if ($this->M_auth->insert_produk($data_produk)) {
            $this->session->set_flashdata('success', 'Produk berhasil disimpan!');
            redirect('produk');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data ke database.');
            redirect('produk/tambah');
        }
    }

    /**
     * Form Edit Produk (Proteksi id_user)
     */
    public function edit($id)
    {
        $id_user = $this->session->userdata('id_user');
        $data['produk'] = $this->M_auth->get_produk_by_id($id, $id_user);

        if (!$data['produk']) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan atau akses dilarang.');
            redirect('produk');
        }

        // TAMBAHKAN INI: Ambil semua kategori milik user tersebut
        // Pastikan Anda sudah meload model M_kategori atau gunakan $this->db langsung
        $data['kategori'] = $this->db->get_where('kategori_produk', ['id_user' => $id_user])->result_array();

        $data['title'] = "Edit Produk | STORE HSMS";
        $this->load->view('edit_produk_view', $data);

        // PANGGIL LAYOUT LENGKAP DISINI
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('edit_produk_view', $data);
        $this->load->view('layout/footer');
    }

    public function update()
    {
        // ... (kode upload foto tetap sama seperti sebelumnya) ...
        $id_produk = $this->input->post('id_produk');
        $id_user   = $this->session->userdata('id_user');

        // ... (logic upload foto) ...

        // 3. Update ke Database (Tambahkan id_kategori)
        $data_update = [
            'id_kategori'   => $this->input->post('id_kategori'), // TAMBAHKAN INI
            'nama_produk'   => $this->input->post('nama_produk'),
            'satuan_produk' => $this->input->post('satuan_produk'),
            'harga_modal'   => $this->input->post('harga_modal'),
            'harga_jual'    => $this->input->post('harga_jual'),
            'stok_produk'   => $this->input->post('stok_produk'),
            'stok_minimal'  => $this->input->post('stok_minimal'),
            'foto_produk'   => $foto_baru
        ];

        if ($this->M_auth->update_produk($id_produk, $id_user, $data_update)) {
            $this->session->set_flashdata('success', 'Produk berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui database.');
        }
        redirect('produk');
    }

    /**
     * Proses Hapus Produk (Proteksi File & id_user)
     */
    public function hapus($id)
    {
        $id_user = $this->session->userdata('id_user');
        $produk  = $this->M_auth->get_produk_by_id($id, $id_user);

        if ($produk) {
            // Hapus file gambar fisik
            if ($produk['foto_produk'] != 'default.jpg' && file_exists('./assets/img/produk/' . $produk['foto_produk'])) {
                unlink('./assets/img/produk/' . $produk['foto_produk']);
            }

            $this->M_auth->delete_produk($id, $id_user);
            $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Akses ditolak atau data tidak ditemukan.');
        }

        redirect('produk');
    }
}
