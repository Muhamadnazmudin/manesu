<?php
class M_surat_masuk extends CI_Model {

    public function get_all()
{
    return $this->db
        ->where('tbl_surat_masuk.deleted_at', NULL)
        ->join('tbl_klasifikasi','tbl_klasifikasi.id_klasifikasi = tbl_surat_masuk.id_klasifikasi','left')
        ->order_by('id_surat','DESC')
        ->get('tbl_surat_masuk')
        ->result();
}

    public function insert($data)
    {
        return $this->db->insert('tbl_surat_masuk',$data);
    }

    public function get_by_id($id)
    {
        return $this->db
            ->join('tbl_klasifikasi','tbl_klasifikasi.id_klasifikasi = tbl_surat_masuk.id_klasifikasi','left')
            ->where('id_surat',$id)
            ->get('tbl_surat_masuk')
            ->row();
    }
public function update($id, $data)
{
    return $this->db->update('tbl_surat_masuk', $data, ['id_surat' => $id]);
}
    public function delete($id)
{
    return $this->db->update('tbl_surat_masuk', [
        'deleted_at' => date('Y-m-d H:i:s')
    ], ['id_surat'=>$id]);
}

    public function generate_agenda()
{
    $this->db->select_max('no_agenda');
    $hasil = $this->db->get('tbl_surat_masuk')->row();

    if (!$hasil->no_agenda) {
        return '001';
    }

    return str_pad($hasil->no_agenda + 1, 3, '0', STR_PAD_LEFT);
}
public function get_agenda()
{
    $this->db->select("
        tbl_surat_masuk.*,
        CONCAT(tbl_klasifikasi.kode, ' - ', tbl_klasifikasi.nama) as klasifikasi
    ");
    $this->db->from('tbl_surat_masuk');
    $this->db->join(
        'tbl_klasifikasi',
        'tbl_klasifikasi.id_klasifikasi = tbl_surat_masuk.id_klasifikasi',
        'left'
    );
    $this->db->where('tbl_surat_masuk.deleted_at', NULL);
    $this->db->order_by('id_surat','DESC');

    return $this->db->get()->result();
}
}