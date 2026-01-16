<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Metode extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) redirect('auth/login');
        $this->load->model('M_metode');
        $this->load->library('upload');
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');
        $data['metode'] = $this->M_metode->get_all($id_user);
        $data['title'] = "Metode Pembayaran | STORE HSMS";

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('metode_view', $data);
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        $id_user = $this->session->userdata('id_user');
        $nama_metode = $this->input->post('nama_metode');

        // CEK DUPLIKAT
        $cek = $this->db->get_where('metode_pembayaran', [
            'id_user' => $id_user,
            'nama_metode' => $nama_metode
        ])->num_rows();

        if ($cek > 0) {
            $this->session->set_flashdata('error', 'Metode "' . $nama_metode . '" sudah ada!');
            redirect('metode');
        }

        $file_name = null;
        // ... (Logika upload QR tetap sama)

        $data = [
            'id_user'           => $id_user,
            'nama_metode'       => $nama_metode,
            'jenis_metode'      => $this->input->post('jenis_metode'),
            'nomor_dompet'      => $this->input->post('nomor_dompet'),
            'keterangan_metode' => $this->input->post('keterangan_metode'),
            'foto_qr'           => $file_name,
            'is_active'         => 1
        ];

        $this->M_metode->insert($data);
        $this->session->set_flashdata('success', 'Metode pembayaran berhasil ditambahkan.');
        redirect('metode');
    }

    public function update()
    {
        $id = $this->input->post('id_metode');
        $id_user = $this->session->userdata('id_user');
        $nama_metode = $this->input->post('nama_metode');

        // CEK DUPLIKAT (Kecuali ID milik sendiri)
        $cek = $this->db->where('id_user', $id_user)
            ->where('nama_metode', $nama_metode)
            ->where('id_metode !=', $id)
            ->get('metode_pembayaran')->num_rows();

        if ($cek > 0) {
            $this->session->set_flashdata('error', 'Gagal update! Nama metode "' . $nama_metode . '" sudah digunakan.');
            redirect('metode');
        }
        $foto_lama = $this->input->post('foto_qr_lama');
        $file_name = $foto_lama;

        if (!empty($_FILES['foto_qr']['name'])) {
            $config['upload_path']   = './assets/img/metode/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['file_name']     = 'qr-' . time();
            $this->upload->initialize($config);

            if ($this->upload->do_upload('foto_qr')) {
                $file_name = $this->upload->data('file_name');
                if ($foto_lama && file_exists('./assets/img/metode/' . $foto_lama)) {
                    unlink('./assets/img/metode/' . $foto_lama);
                }
            }
        }

        $data = [
            'nama_metode'       => $this->input->post('nama_metode'),
            'jenis_metode'      => $this->input->post('jenis_metode'),
            'nomor_dompet'      => $this->input->post('nomor_dompet'),
            'keterangan_metode' => $this->input->post('keterangan_metode'),
            'foto_qr'           => $file_name,
            'is_active'         => $this->input->post('is_active')
        ];

        $this->M_metode->update($id, $id_user, $data);
        $this->session->set_flashdata('success', 'Metode pembayaran diperbarui.');
        redirect('metode');
    }

    public function hapus($id)
    {
        $id_user = $this->session->userdata('id_user');
        $metode = $this->db->get_where('metode_pembayaran', ['id_metode' => $id, 'id_user' => $id_user])->row();

        if ($metode && $metode->foto_qr) {
            if (file_exists('./assets/img/metode/' . $metode->foto_qr)) {
                unlink('./assets/img/metode/' . $metode->foto_qr);
            }
        }

        $this->M_metode->delete($id, $id_user);
        $this->session->set_flashdata('success', 'Metode pembayaran dihapus.');
        redirect('metode');
    }
}
