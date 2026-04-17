<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once FCPATH . 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Shared\Date;
class Surat_keluar extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model(['M_surat_keluar','M_klasifikasi']);
    }

    // =========================
    // INDEX
    // =========================
    public function index()
{
    $this->load->library('pagination');

    // konfigurasi
    $config['base_url'] = site_url('surat_keluar/index');
    $config['total_rows'] = $this->M_surat_keluar->count_all();
    $config['per_page'] = 10;
    $config['uri_segment'] = 3;

    // styling bootstrap (biar cakep)
    $config['full_tag_open'] = '<nav><ul class="pagination justify-content-center">';
    $config['full_tag_close'] = '</ul></nav>';

    $config['first_link'] = 'First';
    $config['last_link'] = 'Last';

    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';

    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';

    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';

    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';

    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link">';
    $config['cur_tag_close'] = '</a></li>';

    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';

    $config['attributes'] = ['class' => 'page-link'];

    // inisialisasi
    $this->pagination->initialize($config);

    $offset = $this->uri->segment(3);

    $data['title'] = 'Surat Keluar';
    $data['data'] = $this->M_surat_keluar->get_limit($config['per_page'], $offset);
    $data['pagination'] = $this->pagination->create_links();

    $this->load->view('templates/header',$data);
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('surat_keluar/index',$data);
    $this->load->view('templates/footer');
}

    // =========================
    // TAMBAH
    // =========================
    public function tambah()
    {
        if ($this->db->count_all('tbl_klasifikasi') == 0) {
            $this->session->set_flashdata('error','Isi klasifikasi dulu!');
            redirect('klasifikasi');
        }

        $data['title'] = 'Tambah Surat Keluar';
        $data['klasifikasi'] = $this->M_klasifikasi->get_all();
        $data['no_agenda'] = $this->M_surat_keluar->generate_agenda();

        $this->load->view('templates/header',$data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('surat_keluar/tambah',$data);
        $this->load->view('templates/footer');
    }

    // =========================
    // SIMPAN
    // =========================
    public function simpan()
    {
        $no_agenda = $this->input->post('no_agenda');

        if (empty($no_agenda)) {
            $no_agenda = $this->M_surat_keluar->generate_agenda();
        }

        // upload file
        $file = '';
        if (!empty($_FILES['file']['name'])) {

            $config['upload_path'] = './uploads/surat_keluar/';
            $config['allowed_types'] = 'pdf|doc|docx';
            $config['max_size'] = 2048;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('file')) {
                $file = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('surat_keluar/tambah');
            }
        }

        $data = [
            'no_agenda' => $no_agenda,
            'tujuan' => $this->input->post('tujuan'),
            'no_surat' => $this->input->post('no_surat'),
            'isi' => $this->input->post('isi'),
            'id_klasifikasi' => $this->input->post('id_klasifikasi'),
            'tgl_surat' => $this->input->post('tgl_surat'),
            'tgl_catat' => date('Y-m-d'),
            'file' => $file,
            'keterangan' => $this->input->post('keterangan'),
            'status' => 'keluar',
            'id_user' => $this->session->userdata('id_user')
        ];

        $this->M_surat_keluar->insert($data);

        redirect('surat_keluar');
    }

    // =========================
    // DETAIL
    // =========================
    public function detail($id)
    {
        $data['row'] = $this->M_surat_keluar->get_by_id($id);
        $data['title'] = 'Detail Surat Keluar';

        $this->load->view('templates/header',$data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('surat_keluar/detail',$data);
        $this->load->view('templates/footer');
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $data['row'] = $this->M_surat_keluar->get_by_id($id);
        $data['klasifikasi'] = $this->M_klasifikasi->get_all(); // 🔥 WAJIB
        $data['title'] = 'Edit Surat Keluar';

        $this->load->view('templates/header',$data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('surat_keluar/edit',$data);
        $this->load->view('templates/footer');
    }

    // =========================
    // UPDATE
    // =========================
    public function update($id)
    {
        $surat = $this->M_surat_keluar->get_by_id($id);

        $file = $surat->file;

        if (!empty($_FILES['file']['name'])) {

            $config['upload_path'] = './uploads/surat_keluar/';
            $config['allowed_types'] = 'pdf|doc|docx';
            $config['max_size'] = 2048;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('file')) {

                // hapus file lama
                if ($surat->file && file_exists('./uploads/surat_keluar/'.$surat->file)) {
                    unlink('./uploads/surat_keluar/'.$surat->file);
                }

                $file = $this->upload->data('file_name');
            }
        }

        $data = [
            'no_agenda' => $this->input->post('no_agenda'),
            'tujuan' => $this->input->post('tujuan'),
            'no_surat' => $this->input->post('no_surat'),
            'isi' => $this->input->post('isi'),
            'id_klasifikasi' => $this->input->post('id_klasifikasi'),
            'tgl_surat' => $this->input->post('tgl_surat'),
            'file' => $file,
            'keterangan' => $this->input->post('keterangan'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->M_surat_keluar->update($id, $data);

        redirect('surat_keluar');
    }

    // =========================
    // HAPUS
    // =========================
    public function hapus($id)
    {
        $this->M_surat_keluar->delete($id);
        redirect('surat_keluar');
    }
    // =========================
// AGENDA
// =========================
public function agenda()
{
    $data['title'] = 'Agenda Surat Keluar';
    $data['data'] = $this->M_surat_keluar->get_agenda();

    $this->load->view('templates/header',$data);
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('surat_keluar/agenda',$data);
    $this->load->view('templates/footer');
}

// =========================
// EXPORT EXCEL
// =========================
public function export_excel()
{
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=agenda_surat_keluar.xls");

    $data['data'] = $this->M_surat_keluar->get_agenda();
    $this->load->view('surat_keluar/export_excel', $data);
}

// =========================
// EXPORT PDF
// =========================
public function export_pdf()
{
    $this->load->library('pdf');

    $data['data'] = $this->db
        ->select('
            tbl_surat_keluar.*,
            CONCAT(tbl_klasifikasi.kode, " - ", tbl_klasifikasi.nama) as klasifikasi
        ')
        ->from('tbl_surat_keluar')
        ->join('tbl_klasifikasi','tbl_klasifikasi.id_klasifikasi = tbl_surat_keluar.id_klasifikasi','left')
        ->order_by('id_surat','DESC')
        ->limit(100) // 🔥 biar ringan
        ->get()
        ->result();

    $html = $this->load->view('surat_keluar/export_pdf', $data, true);

    $this->pdf->generate($html, 'agenda_surat_keluar');
}

public function import_excel()
{
    if(isset($_FILES["file"]["name"])){

        $path = $_FILES["file"]["tmp_name"];
        $object = IOFactory::load($path);

        foreach($object->getWorksheetIterator() as $worksheet){

            $highestRow = $worksheet->getHighestRow();

            for($row=2; $row <= $highestRow; $row++){

                $no_agenda = $worksheet->getCellByColumnAndRow(1,$row)->getValue();
                $tujuan = $worksheet->getCellByColumnAndRow(2,$row)->getValue();
                $no_surat = $worksheet->getCellByColumnAndRow(3,$row)->getValue();
                $isi = $worksheet->getCellByColumnAndRow(4,$row)->getValue();
                $kode = $worksheet->getCellByColumnAndRow(5,$row)->getValue();
                $tgl_surat_excel = $worksheet->getCellByColumnAndRow(6,$row)->getValue();

                if (is_numeric($tgl_surat_excel)) {
                    $tgl_surat = date('Y-m-d', Date::excelToTimestamp($tgl_surat_excel));
                } else {
                    $tgl_surat = date('Y-m-d', strtotime($tgl_surat_excel));
                }
                $keterangan = $worksheet->getCellByColumnAndRow(7,$row)->getValue();

                // 🔥 MAPPING KODE → ID
                $klasifikasi = $this->db
                    ->get_where('tbl_klasifikasi', ['kode' => $kode])
                    ->row();

                if(!$klasifikasi){
                    continue; // skip kalau kode tidak ditemukan
                }

                // 🔥 AUTO AGENDA
                if(empty($no_agenda)){
                    $no_agenda = $this->M_surat_keluar->generate_agenda();
                }

                $data = [
                    'no_agenda' => $no_agenda,
                    'tujuan' => $tujuan,
                    'no_surat' => $no_surat,
                    'isi' => $isi,
                    'id_klasifikasi' => $klasifikasi->id_klasifikasi,
                    'tgl_surat' => $tgl_surat,
                    'tgl_catat' => date('Y-m-d'),
                    'keterangan' => $keterangan,
                    'status' => 'keluar',
                    'id_user' => $this->session->userdata('id_user')
                ];

                // 🔥 VALIDASI MINIMAL
                if(!$no_surat || !$tujuan) continue;

                $this->db->insert('tbl_surat_keluar', $data);
            }
        }

        $this->session->set_flashdata('success','Import berhasil');
        redirect('surat_keluar');
    }
}
public function download_template()
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // HEADER
    $sheet->setCellValue('A1', 'no_agenda');
    $sheet->setCellValue('B1', 'tujuan');
    $sheet->setCellValue('C1', 'no_surat');
    $sheet->setCellValue('D1', 'isi');
    $sheet->setCellValue('E1', 'kode_klasifikasi'); // 🔥 pakai kode
    $sheet->setCellValue('F1', 'tgl_surat');
    $sheet->setCellValue('G1', 'keterangan');

    // CONTOH DATA
    $sheet->setCellValue('A2', '001');
    $sheet->setCellValue('B2', 'Dinas Pendidikan');
    $sheet->setCellValue('C2', '001/SMKN1/2026');
    $sheet->setCellValue('D2', 'Undangan Rapat');
    $sheet->setCellValue('E2', 'KU.01'); // 🔥 kode bukan ID
    $sheet->setCellValue('F2', '2026-01-10');
    $sheet->setCellValue('G2', 'Penting');

    $filename = 'template_import_surat_keluar.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"$filename\"");

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
}
}