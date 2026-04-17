<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once FCPATH . 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Surat_masuk extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model(['M_surat_masuk','M_klasifikasi']);
    }

    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $data['title'] = 'Surat Masuk';
        $data['data'] = $this->M_surat_masuk->get_all();

        $this->load->view('templates/header',$data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('surat_masuk/index',$data);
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

        $data['title'] = 'Tambah Surat Masuk';
        $data['klasifikasi'] = $this->M_klasifikasi->get_all();
        $data['no_agenda'] = $this->M_surat_masuk->generate_agenda();

        $this->load->view('templates/header',$data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('surat_masuk/tambah',$data);
        $this->load->view('templates/footer');
    }

    // =========================
    // SIMPAN
    // =========================
    public function simpan()
    {
        $no_agenda = $this->input->post('no_agenda');

        if (empty($no_agenda)) {
            $no_agenda = $this->M_surat_masuk->generate_agenda();
        }

        // upload file
        $file = '';
        if (!empty($_FILES['file']['name'])) {
            $config['upload_path'] = './uploads/surat_masuk/';
            $config['allowed_types'] = 'pdf';
            $config['max_size'] = 2048;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('file')) {
                $file = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('surat_masuk/tambah');
            }
        }

        $data = [
            'no_agenda' => $no_agenda,
            'no_surat' => $this->input->post('no_surat'),
            'asal_surat' => $this->input->post('asal_surat'),
            'isi_ringkas' => $this->input->post('isi_ringkas'),
            'id_klasifikasi' => $this->input->post('id_klasifikasi'),
            'indeks' => 'Surat Masuk',
            'tgl_surat' => $this->input->post('tgl_surat'),
            'tgl_diterima' => $this->input->post('tgl_diterima'),
            'file' => $file,
            'keterangan' => $this->input->post('keterangan'),
            'id_user' => $this->session->userdata('id_user')
        ];

        $this->M_surat_masuk->insert($data);

        redirect('surat_masuk');
    }

    // =========================
    // DETAIL
    // =========================
    public function detail($id)
    {
        $data['row'] = $this->M_surat_masuk->get_by_id($id);
        $data['title'] = 'Detail Surat';

        $this->load->view('templates/header',$data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('surat_masuk/detail',$data);
        $this->load->view('templates/footer');
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $data['row'] = $this->M_surat_masuk->get_by_id($id);
        $data['klasifikasi'] = $this->M_klasifikasi->get_all();
        $data['title'] = 'Edit Surat Masuk';

        $this->load->view('templates/header',$data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('surat_masuk/edit',$data);
        $this->load->view('templates/footer');
    }

    // =========================
    // UPDATE
    // =========================
    public function update($id)
    {
        $surat = $this->M_surat_masuk->get_by_id($id);

        $file = $surat->file;

        if (!empty($_FILES['file']['name'])) {
            $config['upload_path'] = './uploads/surat_masuk/';
            $config['allowed_types'] = 'pdf';
            $config['max_size'] = 2048;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('file')) {

                if ($surat->file && file_exists('./uploads/surat_masuk/'.$surat->file)) {
                    unlink('./uploads/surat_masuk/'.$surat->file);
                }

                $file = $this->upload->data('file_name');
            }
        }

        $data = [
            'no_agenda' => $this->input->post('no_agenda'),
            'no_surat' => $this->input->post('no_surat'),
            'asal_surat' => $this->input->post('asal_surat'),
            'isi_ringkas' => $this->input->post('isi_ringkas'),
            'id_klasifikasi' => $this->input->post('id_klasifikasi'),
            'tgl_surat' => $this->input->post('tgl_surat'),
            'tgl_diterima' => $this->input->post('tgl_diterima'),
            'file' => $file,
            'keterangan' => $this->input->post('keterangan')
        ];

        $this->M_surat_masuk->update($id, $data);

        redirect('surat_masuk');
    }

    // =========================
    // HAPUS
    // =========================
    public function hapus($id)
    {
        $this->M_surat_masuk->delete($id);
        redirect('surat_masuk');
    }
    // =========================
// AGENDA
// =========================
public function agenda()
{
    $data['title'] = 'Agenda Surat Masuk';
    $data['data'] = $this->M_surat_masuk->get_agenda();

    $this->load->view('templates/header',$data);
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('surat_masuk/agenda',$data);
    $this->load->view('templates/footer');
}

// =========================
// EXPORT EXCEL
// =========================
public function export_excel()
{
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=agenda_surat_masuk.xls");

    $data['data'] = $this->M_surat_masuk->get_agenda();

    $this->load->view('surat_masuk/export_excel', $data);
}
public function export_pdf()
{
    $this->load->library('pdf'); // nanti kita buat

    $data['data'] = $this->M_surat_masuk->get_agenda();

    $html = $this->load->view('surat_masuk/export_pdf', $data, true);

    $this->pdf->generate($html, 'agenda_surat_masuk');
}
public function import_excel()
{
    if(isset($_FILES["file"]["name"])){

        $path = $_FILES["file"]["tmp_name"];
        $object = IOFactory::load($path);

        foreach($object->getWorksheetIterator() as $worksheet){

            $highestRow = $worksheet->getHighestRow();

            for($row=2; $row <= $highestRow; $row++){

                $no_agenda   = $worksheet->getCellByColumnAndRow(1,$row)->getValue();
                $no_surat    = $worksheet->getCellByColumnAndRow(2,$row)->getValue();
                $asal_surat  = $worksheet->getCellByColumnAndRow(3,$row)->getValue();
                $isi_ringkas = $worksheet->getCellByColumnAndRow(4,$row)->getValue();
                $kode        = $worksheet->getCellByColumnAndRow(5,$row)->getValue();
                $tgl_surat_excel   = $worksheet->getCellByColumnAndRow(6,$row)->getValue();
                $tgl_terima_excel  = $worksheet->getCellByColumnAndRow(7,$row)->getValue();
                $keterangan = $worksheet->getCellByColumnAndRow(8,$row)->getValue();

                // 🔥 CONVERT TANGGAL (ANTI 1970)
                $tgl_surat = is_numeric($tgl_surat_excel)
                    ? date('Y-m-d', Date::excelToTimestamp($tgl_surat_excel))
                    : (!empty($tgl_surat_excel) ? date('Y-m-d', strtotime($tgl_surat_excel)) : NULL);

                $tgl_terima = is_numeric($tgl_terima_excel)
                    ? date('Y-m-d', Date::excelToTimestamp($tgl_terima_excel))
                    : (!empty($tgl_terima_excel) ? date('Y-m-d', strtotime($tgl_terima_excel)) : NULL);

                // 🔥 MAPPING KODE → ID KLASIFIKASI
                $klasifikasi = $this->db
                    ->get_where('tbl_klasifikasi', ['kode' => $kode])
                    ->row();

                if(!$klasifikasi) continue;

                // 🔥 AUTO AGENDA
                if(empty($no_agenda)){
                    $no_agenda = $this->M_surat_masuk->generate_agenda();
                }

                // 🔥 VALIDASI MINIMAL
                if(!$no_surat || !$asal_surat) continue;

                $data = [
                    'no_agenda' => $no_agenda,
                    'no_surat' => $no_surat,
                    'asal_surat' => $asal_surat,
                    'isi_ringkas' => $isi_ringkas,
                    'id_klasifikasi' => $klasifikasi->id_klasifikasi,
                    'indeks' => 'Surat Masuk',
                    'tgl_surat' => $tgl_surat,
                    'tgl_diterima' => $tgl_terima,
                    'keterangan' => $keterangan,
                    'status' => 'baru',
                    'id_user' => $this->session->userdata('id_user')
                ];

                $this->db->insert('tbl_surat_masuk', $data);
            }
        }

        $this->session->set_flashdata('success','Import surat masuk berhasil');
        redirect('surat_masuk');
    }
}
public function download_template()
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // HEADER
    $sheet->setCellValue('A1', 'no_agenda');
    $sheet->setCellValue('B1', 'no_surat');
    $sheet->setCellValue('C1', 'asal_surat');
    $sheet->setCellValue('D1', 'isi_ringkas');
    $sheet->setCellValue('E1', 'kode_klasifikasi');
    $sheet->setCellValue('F1', 'tgl_surat');
    $sheet->setCellValue('G1', 'tgl_diterima');
    $sheet->setCellValue('H1', 'keterangan');

    // CONTOH
    $sheet->setCellValue('A2', '001');
    $sheet->setCellValue('B2', '001/SMKN1/2026');
    $sheet->setCellValue('C2', 'Dinas Pendidikan');
    $sheet->setCellValue('D2', 'Undangan Rapat');
    $sheet->setCellValue('E2', 'KU.01');
    $sheet->setCellValue('F2', '2026-01-10');
    $sheet->setCellValue('G2', '2026-01-11');
    $sheet->setCellValue('H2', 'Penting');

    $filename = 'template_surat_masuk.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"$filename\"");

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
}
}