<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_auth');
        if (!$this->session->userdata('logged_in')) redirect('auth/login');
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');
        $data['produk'] = $this->M_auth->get_all_produk($id_user);
        $data['title']  = "Data Produk | STORE HSMS";

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('produk_view', $data);
        $this->load->view('layout/footer');
    }
    // fungsi tambah produk
    public function tambah()
    {
        $id_user = $this->session->userdata('id_user');
        $status = $this->M_auth->get_user_subscription($id_user);
        $jumlah_produk = $this->M_auth->count_produk_user($id_user);

        if ($status == 'training' && $jumlah_produk >= 20) {
            $this->session->set_flashdata('error', 'Limit tercapai! Akun Training maksimal 20 produk.');
            redirect('produk');
        }

        $data['title'] = "Tambah Produk | STORE HSMS";
        $data['kategori'] = $this->db->get_where('kategori_produk', ['id_user' => $id_user])->result_array();

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('tambah_produk_view');
        $this->load->view('layout/footer');
    }

    //fungsi simpan tambah produk
    public function simpan()
    {
        $id_user = $this->session->userdata('id_user');
        $nama_produk = $this->input->post('nama_produk');
        $harga_modal = $this->input->post('harga_modal');
        $harga_jual  = $this->input->post('harga_jual');

        // 1. Validasi Nama Produk Double
        $cek_nama = $this->M_auth->cek_nama_produk($nama_produk, $id_user);
        if ($cek_nama > 0) {
            $this->session->set_flashdata('error', 'Gagal! Nama produk "' . $nama_produk . '" sudah ada.');
            redirect('produk/tambah');
        }

        // 2. Validasi Harga Modal > Harga Jual
        if ($harga_modal > $harga_jual) {
            $this->session->set_flashdata('error', 'Gagal! Harga modal tidak boleh lebih besar dari harga jual.');
            redirect('produk/tambah');
        }

        // Logika limit training tetap ada...
        $status = $this->M_auth->get_user_subscription($id_user);
        $jumlah_produk = $this->M_auth->count_produk_user($id_user);
        if ($status == 'training' && $jumlah_produk >= 20) {
            $this->session->set_flashdata('error', 'Gagal simpan! Kuota produk akun training sudah penuh.');
            redirect('produk');
        }

        // Proses upload dan insert (sama seperti kode sebelumnya)
        $config['upload_path']   = './assets/img/produk/';
        $config['allowed_types'] = 'jpg|png|jpeg|webp';
        $config['max_size']      = 2048;
        $config['file_name']     = 'prod-' . time();
        $this->load->library('upload', $config);

        $foto = 'default.jpg';
        if ($this->upload->do_upload('foto_produk')) {
            $foto = $this->upload->data('file_name');
        }

        $data = [
            'id_user'       => $id_user,
            'id_kategori'   => $this->input->post('id_kategori'),
            'nama_produk'   => $nama_produk,
            'satuan_produk' => $this->input->post('satuan_produk'),
            'harga_modal'   => $harga_modal,
            'harga_jual'    => $harga_jual,
            'stok_produk'   => $this->input->post('stok_produk'),
            'stok_minimal'  => $this->input->post('stok_minimal'),
            'foto_produk'   => $foto
        ];

        $this->M_auth->insert_produk($data);
        $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
        redirect('produk');
    }

    public function edit($id)
    {
        $id_user = $this->session->userdata('id_user');
        $data['produk'] = $this->M_auth->get_produk_by_id($id, $id_user);

        if (!$data['produk']) {
            $this->session->set_flashdata('error', 'Akses dilarang.');
            redirect('produk');
        }

        $data['kategori'] = $this->db->get_where('kategori_produk', ['id_user' => $id_user])->result_array();
        $data['title'] = "Edit Produk | STORE HSMS";

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('edit_produk_view', $data);
        $this->load->view('layout/footer');
    }

    public function update()
    {
        $id_produk   = $this->input->post('id_produk');
        $id_user     = $this->session->userdata('id_user');
        $nama_produk = $this->input->post('nama_produk');
        $harga_modal = $this->input->post('harga_modal');
        $harga_jual  = $this->input->post('harga_jual');
        $foto_lama   = $this->input->post('foto_lama');

        // 1. Validasi Nama Produk Double (Abaikan ID produk sendiri)
        $cek_nama = $this->M_auth->cek_nama_produk($nama_produk, $id_user, $id_produk);
        if ($cek_nama > 0) {
            $this->session->set_flashdata('error', 'Gagal Update! Nama produk sudah digunakan produk lain.');
            redirect('produk/edit/' . $id_produk);
        }

        // 2. Validasi Harga Modal > Harga Jual
        if ($harga_modal > $harga_jual) {
            $this->session->set_flashdata('error', 'Gagal Update! Harga modal tidak boleh lebih besar dari harga jual.');
            redirect('produk/edit/' . $id_produk);
        }

        // Proses upload (sama seperti sebelumnya)
        $config['upload_path']   = './assets/img/produk/';
        $config['allowed_types'] = 'jpg|png|jpeg|webp';
        $config['max_size']      = 2048;
        $config['file_name']     = 'prod-' . time();
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('foto_produk')) {
            $foto_baru = $this->upload->data('file_name');
            if ($foto_lama != 'default.jpg' && file_exists($config['upload_path'] . $foto_lama)) {
                unlink($config['upload_path'] . $foto_lama);
            }
        } else {
            $foto_baru = $foto_lama;
        }

        $data_update = [
            'id_kategori'   => $this->input->post('id_kategori'),
            'nama_produk'   => $nama_produk,
            'satuan_produk' => $this->input->post('satuan_produk'),
            'harga_modal'   => $harga_modal,
            'harga_jual'    => $harga_jual,
            'stok_produk'   => $this->input->post('stok_produk'),
            'stok_minimal'  => $this->input->post('stok_minimal'),
            'foto_produk'   => $foto_baru
        ];

        $this->M_auth->update_produk($id_produk, $id_user, $data_update);
        $this->session->set_flashdata('success', 'Produk berhasil diperbarui.');
        redirect('produk');
    }

    public function hapus($id)
    {
        $id_user = $this->session->userdata('id_user');
        $produk  = $this->M_auth->get_produk_by_id($id, $id_user);
        if ($produk) {
            if ($produk['foto_produk'] != 'default.jpg' && file_exists('./assets/img/produk/' . $produk['foto_produk'])) {
                unlink('./assets/img/produk/' . $produk['foto_produk']);
            }
            $this->M_auth->delete_produk($id, $id_user);
            $this->session->set_flashdata('success', 'Produk dihapus.');
        }
        redirect('produk');
    }
}
