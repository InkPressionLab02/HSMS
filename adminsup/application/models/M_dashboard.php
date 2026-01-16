<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dashboard extends CI_Model {
    public function get_user_profile($id) {
        return $this->db->get_where('user', ['id_user' => $id])->row();
    }
}