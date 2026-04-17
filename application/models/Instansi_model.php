<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Instansi_model extends CI_Model {

    private $table = 'tbl_instansi';

    public function get()
    {
        return $this->db->get($this->table)->row(); // ambil 1 data
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id_instansi', $id);
        return $this->db->update($this->table, $data);
    }

}