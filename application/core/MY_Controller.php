<?php
class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    
    }

    public function render($view, $data = [])
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        $this->load->view('templates/header', $data);
        $this->load->view($view, $data);
        $this->load->view('templates/footer');
    }
}
