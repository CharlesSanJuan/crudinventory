<?php
class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Order_model');
        $this->load->model('Customer_model');
        $this->load->library('set_views');

    }

    public function orders()
    {   
        $this->load->view($this->set_views->sidebar());
        $orders = $this->Order_model->get_all_orders_with_items();
        $data['orders'] = $orders;
        $this->load->view($this->set_views->orders(), $data);
    }

}
