<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Supplier extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Memuat model M_auth untuk fungsi database dan proteksi login
        $this->load->model('M_auth');
        if (!$this->session->userdata('logged_in')) redirect('auth/login');
    }

    // Menampilkan daftar supplier
    // --- Private helper untuk cek duplikat ---
    private function _is_duplicate($nama, $id_user, $id_supplier = null)
    {
        $this->db->where('nama_supplier', $nama);
        $this->db->where('id_user', $id_user);

        // Jika sedang update, abaikan ID milik supplier itu sendiri
        if ($id_supplier) {
            $this->db->where('id_supplier !=', $id_supplier);
        }

        $query = $this->db->get('supplier');
        return $query->num_rows() > 0;
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');
        $search = $this->input->get('search');

        $this->db->where('id_user', $id_user);
        if ($search) {
            $this->db->group_start();
            $this->db->like('nama_supplier', $search);
            $this->db->or_like('email_supplier', $search);
            $this->db->group_end();
        }
        $data['supplier'] = $this->db->get('supplier')->result_array();
        $data['title'] = "Data Supplier | STORE HSMS";

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('supplier_view', $data);
        $this->load->view('layout/footer');
    }

    public function tambah()
    {
        $data['title'] = "Tambah Supplier | STORE HSMS";
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('tambah_supplier_view');
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        $id_user = $this->session->userdata('id_user');
        $nama_supplier = $this->input->post('nama_supplier');

        // VALIDASI DUPLIKAT
        if ($this->_is_duplicate($nama_supplier, $id_user)) {
            $this->session->set_flashdata('error', 'Gagal! Nama supplier "' . $nama_supplier . '" sudah terdaftar.');
            redirect('supplier/tambah');
        }

        $data = [
            'id_user'         => $id_user,
            'nama_supplier'   => $nama_supplier,
            'alamat_supplier' => $this->input->post('alamat_supplier'),
            'no_supplier'     => $this->input->post('no_supplier'),
            'email_supplier'  => $this->input->post('email_supplier'),
            'status_aktif'    => $this->input->post('status_aktif')
        ];

        $this->db->insert('supplier', $data);
        $this->session->set_flashdata('success', 'Supplier berhasil ditambahkan.');
        redirect('supplier');
    }

    public function update()
    {
        $id_supplier = $this->input->post('id_supplier');
        $id_user     = $this->session->userdata('id_user');
        $nama_supplier = $this->input->post('nama_supplier');

        // VALIDASI DUPLIKAT (Kecuali ID ini sendiri)
        if ($this->_is_duplicate($nama_supplier, $id_user, $id_supplier)) {
            $this->session->set_flashdata('error', 'Gagal! Nama supplier "' . $nama_supplier . '" sudah digunakan oleh supplier lain.');
            redirect('supplier/edit/' . $id_supplier);
        }

        $data_update = [
            'nama_supplier'   => $nama_supplier,
            'alamat_supplier' => $this->input->post('alamat_supplier'),
            'no_supplier'     => $this->input->post('no_supplier'),
            'email_supplier'  => $this->input->post('email_supplier'),
            'status_aktif'    => $this->input->post('status_aktif')
        ];

        $this->db->where('id_supplier', $id_supplier);
        $this->db->where('id_user', $id_user);
        $this->db->update('supplier', $data_update);

        $this->session->set_flashdata('success', 'Data supplier berhasil diperbarui.');
        redirect('supplier');
    }

    // Menampilkan form edit supplier
    public function edit($id)
    {
        $id_user = $this->session->userdata('id_user');

        // Memastikan supplier yang diedit adalah milik user tersebut
        $data['supplier'] = $this->db->get_where('supplier', [
            'id_supplier' => $id,
            'id_user' => $id_user
        ])->row_array();

        if (!$data['supplier']) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan atau akses dilarang.');
            redirect('supplier');
        }

        $data['title'] = "Edit Supplier | STORE HSMS";

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('edit_supplier_view', $data);
        $this->load->view('layout/footer');
    }


    // Menghapus data supplier
    public function hapus($id)
    {
        $id_user = $this->session->userdata('id_user');

        // Cek keberadaan data
        $supplier = $this->db->get_where('supplier', [
            'id_supplier' => $id,
            'id_user' => $id_user
        ])->row_array();

        if ($supplier) {
            $this->db->delete('supplier', ['id_supplier' => $id, 'id_user' => $id_user]);
            $this->session->set_flashdata('success', 'Supplier berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus atau data tidak ditemukan.');
        }

        redirect('supplier');
    }
}
