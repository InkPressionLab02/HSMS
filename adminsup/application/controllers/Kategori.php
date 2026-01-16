<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('id_user')) {
            redirect('auth');
        }
        $this->load->model('M_kategori');
    }

    public function index() {
        $id_user = $this->session->userdata('id_user');
        $data['kategori'] = $this->M_kategori->get_kategori($id_user);
        $data['title'] = "Kategori Produk";

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('kategori_view', $data);
        $this->load->view('layout/footer');
    }

    public function simpan() {
        $data = [
            'id_user' => $this->session->userdata('id_user'),
            'nama_kategori' => $this->input->post('nama_kategori'),
            'keterangan_kategori' => $this->input->post('keterangan_kategori')
        ];
        $this->M_kategori->insert($data);
        $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan!');
        redirect('kategori');
    }

    public function edit() {
        $id_kategori = $this->input->post('id_kategori');
        $id_user = $this->session->userdata('id_user');
        $data = [
            'nama_kategori' => $this->input->post('nama_kategori'),
            'keterangan_kategori' => $this->input->post('keterangan_kategori')
        ];
        $this->M_kategori->update($id_kategori, $id_user, $data);
        $this->session->set_flashdata('success', 'Kategori berhasil diperbarui!');
        redirect('kategori');
    }

    public function hapus($id) {
        $id_user = $this->session->userdata('id_user');
        $this->M_kategori->delete($id, $id_user);
        $this->session->set_flashdata('success', 'Kategori berhasil dihapus!');
        redirect('kategori');
    }
}