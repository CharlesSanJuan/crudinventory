<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_model', 'admin_model');
        $this->load->model('Customer_model', 'customer_model');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->library('set_views');
    }

    public function login()
    {
        if ($this->session->userdata('admin_id')) {
            redirect($this->set_views->admin_dashboard());
            return;
        }
        if ($this->session->userdata('customer_id')) {
            redirect($this->set_views->home());
            return;
        }
        $data = array();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $this->input->post('username', true);
            $password = $this->input->post('password', true);

            // ADMIN LOGIN
            $admin = $this->admin_model->login($username, $password);
            if ($admin) {
                $this->session->set_userdata('admin_id', $admin->ID);
                $this->session->set_userdata('admin_username', $admin->admin_username);
                redirect('inventory');
                return;
            }
            // CUSTOMER LOGIN
            $customer = $this->customer_model->login($username, $password);
            if ($customer) {
                $this->session->set_userdata('customer_id', $customer->customer_id);
                $this->session->set_userdata('customer_username', $customer->customer_username);
                redirect($this->set_views->home());
                return;
            }
            $data['error'] = 'Invalid username or password';
        }
        $this->load->view($this->set_views->login(), $data);
    }

    public function signup()
    {
        $data = array();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->form_validation->set_rules('username', 'Username', 'required|min_length[3]|max_length[50]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
            if ($this->form_validation->run() == FALSE) {
                $data['error'] = validation_errors('<div class="alert alert-danger">', '</div>');
            } else {
                $username = $this->input->post('username', true);
                $password = $this->input->post('password', true);
                $result = $this->customer_model->register($username, $password);
                if ($result === 'exists') {
                    $data['error'] = '<div class="alert alert-danger">Username already exists.</div>';
                } elseif ($result === true) {
                    $this->session->set_flashdata('success', 'Customer account created! You can now log in.');
                    redirect($this->set_views->login());
                    return;
                } else {
                    $data['error'] = '<div class="alert alert-danger">An error occurred. Please try again.</div>';
                }
            }
        }
        $this->load->view($this->set_views->register(), $data);
    }

    public function logout()
    {
        $this->session->unset_userdata('admin_id');
        $this->session->unset_userdata('customer_id');
        redirect($this->set_views->login());
    }
}
