<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_surat_keluar extends CI_Model {

    private $table = 'tbl_surat_keluar';

    // =========================
    // GET ALL (JOIN KLASIFIKASI)
    // =========================
    public function get_all()
    {
        return $this->db
            ->select('tbl_surat_keluar.*, tbl_klasifikasi.kode, tbl_klasifikasi.nama')
            ->from($this->table)
            ->join('tbl_klasifikasi', 'tbl_klasifikasi.id_klasifikasi = tbl_surat_keluar.id_klasifikasi', 'left')
            ->where('tbl_surat_keluar.deleted_at', NULL)
            ->order_by('tbl_surat_keluar.id_surat','DESC')
            ->get()
            ->result();
    }

    // =========================
    // GET BY ID
    // =========================
    public function get_by_id($id)
    {
        return $this->db
            ->select('tbl_surat_keluar.*, tbl_klasifikasi.kode, tbl_klasifikasi.nama')
            ->from($this->table)
            ->join('tbl_klasifikasi', 'tbl_klasifikasi.id_klasifikasi = tbl_surat_keluar.id_klasifikasi', 'left')
            ->where('tbl_surat_keluar.id_surat', $id)
            ->get()
            ->row();
    }

    // =========================
    // INSERT
    // =========================
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // =========================
    // UPDATE
    // =========================
    public function update($id, $data)
    {
        return $this->db->update($this->table, $data, ['id_surat' => $id]);
    }

    // =========================
    // DELETE (SOFT DELETE)
    // =========================
    public function delete($id)
    {
        return $this->db->update($this->table, [
            'deleted_at' => date('Y-m-d H:i:s')
        ], ['id_surat' => $id]);
    }

    // =========================
    // GENERATE NOMOR AGENDA
    // =========================
    public function generate_agenda()
    {
        $this->db->select_max('no_agenda');
        $row = $this->db->get($this->table)->row();

        if ($row && $row->no_agenda) {
            return str_pad($row->no_agenda + 1, 3, '0', STR_PAD_LEFT);
        }

        return '001';
    }
public function get_agenda()
{
    $this->db->select("
        tbl_surat_keluar.*,
        CONCAT(tbl_klasifikasi.kode, ' - ', tbl_klasifikasi.nama) as klasifikasi
    ");
    $this->db->from('tbl_surat_keluar');
    $this->db->join(
        'tbl_klasifikasi',
        'tbl_klasifikasi.id_klasifikasi = tbl_surat_keluar.id_klasifikasi',
        'left'
    );

    // 🔥 WAJIB INI
    $this->db->where('tbl_surat_keluar.deleted_at', NULL);

    $this->db->order_by('id_surat','DESC');

    return $this->db->get()->result();
}
public function get_agenda_limit($limit = 100)
{
    $this->db->where('tbl_surat_keluar.deleted_at', NULL);
    return $this->db
        ->select('
            tbl_surat_keluar.*,
            tbl_klasifikasi.nama as nama_klasifikasi
        ')
        ->from('tbl_surat_keluar')
        ->join('tbl_klasifikasi','tbl_klasifikasi.id_klasifikasi = tbl_surat_keluar.id_klasifikasi','left')
        ->order_by('id_surat','DESC')
        ->limit($limit)
        ->get()
        ->result();
}
public function count_all()
{
    return $this->db
        ->where('deleted_at', NULL)
        ->count_all_results('tbl_surat_keluar');
}

public function get_limit($limit, $start)
{
    $this->db->select('
        tbl_surat_keluar.*,
        tbl_klasifikasi.kode,
        tbl_klasifikasi.nama
    ');
    $this->db->from('tbl_surat_keluar');
    $this->db->join('tbl_klasifikasi','tbl_klasifikasi.id_klasifikasi = tbl_surat_keluar.id_klasifikasi','left');
    
    // 🔥 WAJIB INI
    $this->db->where('tbl_surat_keluar.deleted_at', NULL);

    $this->db->order_by('id_surat','DESC');
    $this->db->limit($limit, $start);

    return $this->db->get()->result();
}
}