<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_auth');
    }

    public function index()
    {
        if ($this->session->userdata('login')) {
            redirect('dashboard');
        }

        $this->load->view('auth/login');
    }

    public function proses()
{
    $username = $this->input->post('username');
    $password = $this->input->post('password');

    $user = $this->M_auth->login($username);

    if ($user) {

        // =========================
        // 1. CEK PASSWORD HASH (BARU)
        // =========================
        if (password_verify($password, $user['password'])) {

            $this->set_session($user);
            redirect('dashboard');

        } 
        // =========================
        // 2. FALLBACK MD5 (LAMA)
        // =========================
        elseif ($user['password'] == md5($password)) {

            // 🔥 AUTO UPGRADE KE HASH
            $new_hash = password_hash($password, PASSWORD_DEFAULT);

            $this->db->update('tbl_user', [
                'password' => $new_hash
            ], [
                'id_user' => $user['id_user']
            ]);

            $this->set_session($user);
            redirect('dashboard');

        } 
        else {
            $this->session->set_flashdata('error', 'Password salah');
            redirect('auth');
        }

    } else {
        $this->session->set_flashdata('error', 'Username tidak ditemukan');
        redirect('auth');
    }
}
private function set_session($user)
{
    $data = [
        'id_user' => $user['id_user'],
        'nama'    => $user['nama'],
        'role'    => $user['role'],
        'login'   => true
    ];

    $this->session->set_userdata($data);
}

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}