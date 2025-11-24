<?php
 class Auth extends CI_Controller
 {

    public function login()
    {
        $this->form_validation->set_rules('username','Username','required');
            $this->form_validation->set_rules('password','Password','required|min_length[5]');
            if ($this->form_validation->run()  == TRUE) {
        
            $username = $_POST['username'];
            $password = md5($_POST['password']);

            //check user in database
            $this->db->select('*');
            $this->db->from('users');
            $this->db->where(array('username'=> $username, 'password' => $password));
            $query = $this->db->get();

            $user = $query->row();
            // if user exists
            if ($user->email) {

            // temporary message
            $this->session->session_set_flashdata("success", "You are logged in");


                //set session variables

                $_SESSION['user_logged'] = TRUE;
                $_SESSION['username'] = $user->username;        
                
                // redirect to profile page

                redirect("user/profile", "refresh");
            } else {
                $this->session->set_flashdata("error", "No such account exists in database");
                redirect("auth/login", "refresh");
            }
        }
        $this->load->view('login');
    }
    public function register()
    {

        if (isset ($_POST['register'])) {
            $this->form_validation->set_rules('username','Username','required');
            $this->form_validation->set_rules('password','Password','required|min_length[5]');
            if ($this->form_validation->run()  == TRUE) {
                // check user in database

                $data = array(
                    'username' => $_POST['username'],
                    'email' => $_POST['email'],
                    'password' => $_POST['password'],
                    'created_data' => date('Y-m-d'),
                );
                $this->db->insert('users', $data);

                $this->session->set_flashdata("succes", "Your account has been registired. You can login now");
                redirect("auth/register", "refresh");
             }
         }
        //load view
        $this->load->view('register');
    }
 }
 
