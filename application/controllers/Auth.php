<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library('session');
    }

    public function index() {
        $this->load->view('login_view');
    }

    public function login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        // ambil data dari model
        $user = $this->Auth_model->get_user_by_username($username);

        if ($user && password_verify($password, $user->password)) {

            // set session user
            $this->session->set_userdata('username', $user->username);

            redirect('Dashboard');

        } else {
            echo "<script>alert('Login gagal! Username atau password salah.');window.location='" . base_url('Auth') . "';</script>";
        }
    }

    public function register() {
        if ($this->input->post()) {

            $data = [
                'fullname' => $this->input->post('fullname'),
                'username' => $this->input->post('username'),
                'email'    => $this->input->post('email'),

               
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
            ];

            $this->Auth_model->register($data);

            echo "<script>alert('Registrasi Berhasil! Silakan login.');window.location='" . base_url('Auth') . "';</script>";
        }

        $this->load->view('register_view');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('Auth');
    }
}
?>
