<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_metode extends CI_Model {
    private $table = 'metode_pembayaran';

    public function get_all($id_user) {
        return $this->db->get_where($this->table, ['id_user' => $id_user])->result_array();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $id_user, $data) {
        return $this->db->where(['id_metode' => $id, 'id_user' => $id_user])->update($this->table, $data);
    }

    public function delete($id, $id_user) {
        return $this->db->where(['id_metode' => $id, 'id_user' => $id_user])->delete($this->table);
    }
}