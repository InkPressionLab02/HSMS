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
        $data['produk'] = $this->M_auth->get_all_produk($id_user);
        $data['title'] = "Data Produk | STORE HSMS";
        
        $this->load->view('produk_view', $data);
    }

    /**
     * Form Tambah Produk
     */
    public function tambah()
    {
        $data['title'] = "Tambah Produk Baru | STORE HSMS";
        $this->load->view('tambah_produk_view', $data);
    }

    /**
     * Proses Simpan Produk Baru
     */
    public function simpan()
    {
        $id_user = $this->session->userdata('id_user');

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

        $data['title'] = "Edit Produk | STORE HSMS";
        $this->load->view('edit_produk_view', $data);
    }

    /**
     * Proses Update Data (Perbaikan Utama pada Upload & Flashdata)
     */
    public function update()
    {
        $id_produk = $this->input->post('id_produk');
        $id_user   = $this->session->userdata('id_user');
        $foto_lama = $this->input->post('foto_lama');

        // 1. Konfigurasi Upload
        $config['upload_path']   = './assets/img/produk/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $config['max_size']      = 2048; // 2MB
        $config['file_name']     = 'prod-' . time();

        $this->load->library('upload', $config);

        // 2. Cek apakah ada file baru yang diunggah
        if (!empty($_FILES['foto_produk']['name'])) {
            if ($this->upload->do_upload('foto_produk')) {
                // Upload Berhasil
                $gbr = $this->upload->data();
                $foto_baru = $gbr['file_name'];

                // Hapus foto lama di folder (kecuali default.jpg)
                if ($foto_lama && $foto_lama != 'default.jpg' && file_exists('./assets/img/produk/' . $foto_lama)) {
                    unlink('./assets/img/produk/' . $foto_lama);
                }
            } else {
                // Upload Gagal: Berhenti dan beri tahu user alasannya
                $error = $this->upload->display_errors();
                $this->session->set_flashdata('error', 'Gagal Update Foto: ' . $error);
                redirect('produk/edit/' . $id_produk);
                return;
            }
        } else {
            // Tidak ada file baru, tetap gunakan nama file lama
            $foto_baru = $foto_lama;
        }

        // 3. Update ke Database
        $data_update = [
            'nama_produk'   => $this->input->post('nama_produk'),
            'satuan_produk' => $this->input->post('satuan_produk'),
            'harga_modal'   => $this->input->post('harga_modal'),
            'harga_jual'    => $this->input->post('harga_jual'),
            'stok_produk'   => $this->input->post('stok_produk'),
            'stok_minimal'  => $this->input->post('stok_minimal'),
            'foto_produk'   => $foto_baru
        ];

        if ($this->M_auth->update_produk($id_produk, $id_user, $data_update)) {
            $this->session->set_flashdata('success', 'Produk "' . $data_update['nama_produk'] . '" berhasil diperbarui.');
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