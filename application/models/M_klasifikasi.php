<?php
class M_klasifikasi extends CI_Model {

    public function get_all()
    {
        return $this->db->order_by('id_klasifikasi','DESC')
                        ->get('tbl_klasifikasi')
                        ->result();
    }

    public function insert($data)
    {
        return $this->db->insert('tbl_klasifikasi', $data);
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('tbl_klasifikasi', [
            'id_klasifikasi' => $id
        ])->row();
    }

    public function update($id, $data)
    {
        return $this->db->where('id_klasifikasi', $id)
                        ->update('tbl_klasifikasi', $data);
    }

    public function delete($id)
    {
        return $this->db->delete('tbl_klasifikasi', [
            'id_klasifikasi' => $id
        ]);
    }

    public function cek_kode($kode)
    {
        return $this->db->get_where('tbl_klasifikasi', [
            'kode' => $kode
        ])->row();
    }
}