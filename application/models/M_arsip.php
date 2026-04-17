<?php
class M_arsip extends CI_Model {

    public function get_arsip($tahun = null)
{
    // =====================
    // SURAT MASUK
    // =====================
    if ($tahun) {
        $this->db->where('YEAR(tbl_surat_masuk.tgl_surat)', $tahun);
    }

    $this->db->select("
        tbl_surat_masuk.id_surat,
        tbl_surat_masuk.no_surat,
        tbl_surat_masuk.asal_surat AS asal_tujuan,
        tbl_klasifikasi.kode,
        tbl_surat_masuk.tgl_surat,
        tbl_surat_masuk.tgl_diterima,
        COALESCE(tbl_surat_masuk.isi_ringkas, tbl_surat_masuk.isi) AS perihal,
        tbl_klasifikasi.nama,
        'masuk' AS jenis
    ");

    $this->db->from('tbl_surat_masuk');
    $this->db->join(
        'tbl_klasifikasi',
        'tbl_klasifikasi.id_klasifikasi = tbl_surat_masuk.id_klasifikasi',
        'left'
    );

    $masuk = $this->db->get()->result();

    $this->db->reset_query();

    // =====================
    // SURAT KELUAR
    // =====================
    if ($tahun) {
        $this->db->where('YEAR(tbl_surat_keluar.tgl_surat)', $tahun);
    }

    $this->db->select("
        tbl_surat_keluar.id_surat,
        tbl_surat_keluar.no_surat,
        tbl_surat_keluar.tujuan AS asal_tujuan,
        tbl_klasifikasi.kode,
        tbl_surat_keluar.tgl_surat,
        tbl_surat_keluar.tgl_catat AS tgl_diterima,
        tbl_surat_keluar.isi AS perihal,
        tbl_klasifikasi.nama,
        'keluar' AS jenis
    ");

    $this->db->from('tbl_surat_keluar');
    $this->db->join(
        'tbl_klasifikasi',
        'tbl_klasifikasi.id_klasifikasi = tbl_surat_keluar.id_klasifikasi',
        'left'
    );

    // 🔥 WAJIB (soft delete)
    $this->db->where('tbl_surat_keluar.deleted_at', NULL);

    $keluar = $this->db->get()->result();

    // =====================
    // GABUNGKAN
    // =====================
    $data = array_merge($masuk, $keluar);

    // =====================
    // SORTING
    // =====================
    usort($data, function($a, $b) {
        return strtotime($b->tgl_surat) - strtotime($a->tgl_surat);
    });

    return $data;
}
}