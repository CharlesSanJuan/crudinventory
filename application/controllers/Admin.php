<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Admin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Admin_model');
        $this->load->helper(array('form', 'url'));
    }

    public function login() {
        if ($this->session->userdata('admin_id')) {
            redirect('inventory');
        }
        $data = array();
        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $admin = $this->Admin_model->login($username, $password);
            if ($admin) {
                $this->session->set_userdata('admin_id', $admin->ID);
                redirect('inventory');
            } else {
                $data['error'] = 'Invalid username or password';
            }
        }
        $this->load->view('admin/login', $data);
    }

    public function logout() {
        $this->session->unset_userdata('admin_id');
        redirect('admin/login');
    }
}
