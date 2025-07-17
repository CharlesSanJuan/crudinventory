<?php
class Inventory extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('inventory_model');
        $this->load->helper('url');
        $this->load->library('session');
        // Restrict access to logged-in admins
        if (!$this->session->userdata('admin_id')) {
            redirect('admin/login');
        }
    }

    public function index() {
        $data['products'] = $this->inventory_model->get_all();
        $this->load->view('inventory/index', $data);
    }

    public function add() {
        if ($this->input->post()) {
            $data = $this->input->post();
            $this->inventory_model->insert($data);
            redirect('inventory');
        }
        $this->load->view('inventory/add');
    }

    public function edit($id) {
        if ($this->input->post()) {
            $data = $this->input->post();
            $this->inventory_model->update($id, $data);
            redirect('inventory');
        }
        $data['product'] = $this->inventory_model->get($id);
        $this->load->view('inventory/edit', $data);
    }

    public function delete($id) {
        $this->inventory_model->delete($id);
        redirect('inventory');
    }

    public function check_thresholds() {
        $products = $this->inventory_model->get_all();
        foreach ($products as $product) {
            if ($product['quantity'] < $product['min_threshold']) {
            }
        }
    }
}
