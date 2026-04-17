<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Cek login
        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model('User_model');
        $this->load->model('Instansi_model');
    }

    // =======================
    // LIST DATA
    // =======================
    public function index()
    {
        $data['title']     = 'Data User';
        $data['instansi']  = $this->Instansi_model->get();
        $data['users']     = $this->User_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('user/index', $data);
        $this->load->view('templates/footer');
    }

    // =======================
    // TAMBAH USER
    // =======================
    public function tambah()
    {
        $data['title']    = 'Tambah User';
        $data['instansi'] = $this->Instansi_model->get();

        if ($this->input->post()) {

            $password = $this->input->post('password');

            if (!$password) {
                $this->session->set_flashdata('error', 'Password wajib diisi!');
                redirect('user/tambah');
            }

            $data_insert = [
                'username'   => $this->input->post('username'),
                'password'   => password_hash($password, PASSWORD_DEFAULT),
                'nama'       => $this->input->post('nama'),
                'nip'        => $this->input->post('nip'),
                'role'       => $this->input->post('role'),
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->User_model->insert($data_insert);

            $this->session->set_flashdata('success', 'User berhasil ditambahkan');
            redirect('user');
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('user/form', $data);
        $this->load->view('templates/footer');
    }

    // =======================
    // EDIT USER
    // =======================
    public function edit($id)
    {
        $data['title']    = 'Edit User';
        $data['instansi'] = $this->Instansi_model->get();
        $data['user']     = $this->User_model->get_by_id($id);

        if (!$data['user']) {
            show_404();
        }

        if ($this->input->post()) {

            $data_update = [
                'username'   => $this->input->post('username'),
                'nama'       => $this->input->post('nama'),
                'nip'        => $this->input->post('nip'),
                'role'       => $this->input->post('role'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // jika password diisi → update
            if ($this->input->post('password')) {
                $data_update['password'] = password_hash(
                    $this->input->post('password'),
                    PASSWORD_DEFAULT
                );
            }

            $this->User_model->update($id, $data_update);

            $this->session->set_flashdata('success', 'User berhasil diupdate');
            redirect('user');
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('user/form', $data);
        $this->load->view('templates/footer');
    }

    // =======================
    // HAPUS
    // =======================
    public function delete($id)
    {
        $this->User_model->delete($id);

        $this->session->set_flashdata('success', 'User berhasil dihapus');
        redirect('user');
    }
}