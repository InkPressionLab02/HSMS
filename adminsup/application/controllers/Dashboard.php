<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('M_auth'); // Pastikan M_auth dimuat
        $this->load->helper('url');

        // PENGAMAN DASHBOARD: Cek Sesi
        if ($this->session->userdata('logged_in') != TRUE) {
            $this->session->set_flashdata('error', 'Silahkan login untuk mengakses Dashboard.');
            redirect(site_url('login'));
        }
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');
        $data['profil'] = $this->M_auth->get_user_by_id($id_user);

        $data['stat'] = (object)[
            'pendapatan' => $this->M_auth->get_total_pendapatan($id_user),
            'terjual'    => $this->M_auth->get_total_terjual($id_user),
            'transaksi'  => $this->M_auth->get_total_transaksi($id_user),
            'growth'     => $this->M_auth->get_growth_persentase($id_user)
        ];

        $data['top_produk'] = $this->M_auth->get_top_produk($id_user);

        // --- PERBAIKAN LOGIKA GRAFIK ---
        $raw_grafik = $this->M_auth->get_grafik_harian($id_user);
        $jam_grafik = [];
        $max_val = 1;

        // Ubah ke 0 - 23 agar transaksi subuh (jam 03:00 & 04:00) tertangkap
        for ($i = 0; $i <= 23; $i++) {
            $jam_grafik[$i] = 0;
            foreach ($raw_grafik as $rg) {
                if ($rg['jam'] == $i) {
                    $jam_grafik[$i] = (int)$rg['total'];
                    if ($rg['total'] > $max_val) $max_val = $rg['total'];
                    break;
                }
            }
        }

        // Hitung total dari seluruh jam (00-23) agar angka Rp 233.000 muncul
        $data['total_hari_ini'] = array_sum($jam_grafik);

        // Kirim data jam (kita filter untuk tampilan grafik saja, misal jam 00 sampai 22)
        $data['grafik'] = array_intersect_key($jam_grafik, array_flip(range(0, 22)));
        $data['max_tinggi'] = $max_val;

        $data['title'] = "Dashboard Owner";
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('dashboard_view', $data);
        $this->load->view('layout/footer');
    }

    public function update_profile()
    {
        $id_user = $this->session->userdata('id_user');
        $this->load->library('upload');

        // Ambil data lama untuk referensi file foto
        $user_lama = $this->db->get_where('user', ['id_user' => $id_user])->row();

        // Mapping semua kolom sesuai database db_hsms
        $data = [
            'username'          => $this->input->post('username'),
            'nama_user'         => $this->input->post('nama_user'),
            'email_user'        => $this->input->post('email_user'),
            'nama_toko'         => $this->input->post('nama_toko'),
            'alamat_toko'       => $this->input->post('alamat_toko'),
            'deskripsi_toko'    => $this->input->post('deskripsi_toko'),
            'deskripsi_website' => $this->input->post('deskripsi_website'),
            'email_toko'        => $this->input->post('email_toko'),
            'nomor_hp'          => $this->input->post('nomor_hp'),
        ];

        // Logika Password: Hanya update jika password baru diisi
        $password_baru = $this->input->post('password_user');
        if (!empty($password_baru)) {
            $data['password_user'] = password_hash($password_baru, PASSWORD_DEFAULT);
        }

        // Logika Upload Foto
        if (!empty($_FILES['foto_profil']['name'])) {
            $config['upload_path']   = './assets/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['file_name']     = 'user_' . $id_user . '_' . time();

            $this->upload->initialize($config);

            if ($this->upload->do_upload('foto_profil')) {
                $data['foto_profil'] = $this->upload->data('file_name');
                // Hapus foto lama jika bukan default
                if ($user_lama->foto_profil && $user_lama->foto_profil != 'default_avatar.png') {
                    @unlink('./assets/' . $user_lama->foto_profil);
                }
            }
        }

        $this->db->where('id_user', $id_user);
        if ($this->db->update('user', $data)) {
            $this->session->set_flashdata('success', 'Profil dan data toko berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Terjadi kesalahan saat memperbarui data.');
        }

        redirect('dashboard');
    }
}
