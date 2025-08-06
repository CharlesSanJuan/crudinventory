<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Customer_model');
    if (!$this->session->userdata('customer_id')) {
      redirect('auth/login');
    }
  }

  public function index() {
    $data['title'] = 'My Profile';
    $data['customer'] = $this->Customer_model->get_customer($this->session->userdata('customer_id'));
    $this->load->view('templates/header', $data);
    $this->load->view('profile/index', $data);
    $this->load->view('templates/footer');
  }

  public function update() {
    $id = $this->session->userdata('customer_id');

    $first_name = $this->input->post('first_name');
    $last_name = $this->input->post('last_name');
    $full_name = trim($first_name . ' ' . $last_name);

    $update_data = array(
      'first_name' => $first_name,
      'last_name' => $last_name,
      'email' => $this->input->post('email'),
      'phone' => $this->input->post('phone'),
      'address' => $this->input->post('address'),
      'customer_username' => $this->input->post('customer_username'),
    );

    $this->Customer_model->update_customer($id, $update_data);
    $this->session->set_flashdata('success', 'Profile updated successfully!');
    redirect('profile');
  }
}
