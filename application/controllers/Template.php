<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Template extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model('Template_model');
        $this->load->helper('download');
    }

    public function index()
    {
        $data['title'] = 'Template Surat';
        $data['template'] = $this->Template_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('template/index', $data);
        $this->load->view('templates/footer');
    }

    public function create()
    {
        $data['title'] = 'Tambah Template';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('template/create');
        $this->load->view('templates/footer');
    }

    public function store()
    {
        $config['upload_path']   = './uploads/template/';
        $config['allowed_types'] = 'doc|docx|pdf';
        $config['max_size']      = 2048;
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file_template')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('template/create');
        } else {
            $file = $this->upload->data();

            $data = [
                'nama_template' => $this->input->post('nama_template'),
                'file_template' => $file['file_name']
            ];

            $this->Template_model->insert($data);

            $this->session->set_flashdata('success', 'Template berhasil ditambahkan');
            redirect('template');
        }
    }

    public function download($id)
    {
        $row = $this->Template_model->get_by_id($id);

        if (!$row) {
            show_404();
        }

        $file = './uploads/template/' . $row->file_template;

        if (!file_exists($file)) {
            show_404();
        }

        force_download($file, NULL);
    }

    public function delete($id)
    {
        $row = $this->Template_model->get_by_id($id);

        if ($row) {
            $file = './uploads/template/' . $row->file_template;

            if (file_exists($file)) {
                unlink($file); // hapus file dari folder
            }

            $this->Template_model->delete($id);
        }

        $this->session->set_flashdata('success', 'Template berhasil dihapus');
        redirect('template');
    }
    public function lihat($id)
{
    $row = $this->Template_model->get_by_id($id);

    if (!$row) {
        show_404();
    }

    $file = base_url('uploads/template/' . $row->file_template);

    // kirim ke view preview
    $data['title'] = 'Lihat Template';
    $data['file'] = $file;
    $data['ext'] = pathinfo($row->file_template, PATHINFO_EXTENSION);

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('template/lihat', $data);
    $this->load->view('templates/footer');
}
public function edit($id)
{
    $data['title'] = 'Edit Template';
    $data['row'] = $this->Template_model->get_by_id($id);

    if (!$data['row']) {
        show_404();
    }

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('template/edit', $data);
    $this->load->view('templates/footer');
}
public function update($id)
{
    $row = $this->Template_model->get_by_id($id);

    $config['upload_path']   = './uploads/template/';
    $config['allowed_types'] = 'doc|docx|pdf';
    $config['max_size']      = 2048;
    $config['encrypt_name']  = TRUE;

    $this->load->library('upload', $config);

    if (!empty($_FILES['file_template']['name'])) {

        if ($this->upload->do_upload('file_template')) {

            $file = $this->upload->data();

            // hapus file lama
            if (file_exists('./uploads/template/'.$row->file_template)) {
                unlink('./uploads/template/'.$row->file_template);
            }

            $file_name = $file['file_name'];

        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('template/edit/'.$id);
        }

    } else {
        $file_name = $row->file_template;
    }

    $data = [
        'nama_template' => $this->input->post('nama_template'),
        'file_template' => $file_name
    ];

    $this->db->update('tbl_template', $data, ['id_template' => $id]);

    $this->session->set_flashdata('success', 'Template berhasil diupdate');
    redirect('template');
}
}