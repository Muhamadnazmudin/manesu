<?php
class M_auth extends CI_Model {

    public function login($username)
    {
        return $this->db->get_where('tbl_user', [
            'username' => $username
        ])->row_array();
    }

}