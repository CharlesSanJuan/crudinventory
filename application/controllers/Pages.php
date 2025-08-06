<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pages extends CI_Controller
{

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function profile_index()
	{
		$this->load->view('templates/header');
		$this->load->view('templates/footer');
		$this->load->view('pages/profile');
	}

	public function home()
	{
		$this->load->model('Inventory_model');
		$this->load->model('Cart_model');
		$products = $this->Inventory_model->get_all();
		foreach ($products as &$product) {
			if (isset($product['sizes']) && $product['sizes'] !== null && $product['sizes'] !== '') {
				if (is_array($product['sizes'])) {
					$product['sizes'] = implode(',', $product['sizes']);
				}
			} else {
				$product['sizes'] = '';
			}
			if (isset($product['color']) && $product['color'] !== null && $product['color'] !== '') {
				if (is_array($product['color'])) {
					$product['color'] = implode(',', $product['color']);
				}
			} else {
				$product['color'] = '';
			}
		}
		unset($product);

		$this->load->model('Hot_model');
		$hot_products = $this->Hot_model->get_hot_products(10); // threshold 10

		$data = [
			'products' => $products,
			'customer_id' => $this->session->userdata('customer_id'),
			'customer_username' => $this->session->userdata('customer_username'),
			'hot_products' => array_keys($hot_products)
		];

		$this->load->view('templates/header', $data);
		$this->load->view('pages/home', $data);
		$this->load->view('templates/footer', $data);
	}

	public function shop()
	{	
		
		$this->load->model('Inventory_model');
		$this->load->model('Cart_model');
		$products = $this->Inventory_model->get_all();
		$this->load->model('Hot_model');
		$hot_products = $this->Hot_model->get_hot_products(10);
		$this->load->view('pages/shop', [
			'products' => $products,
			'hot_products' => array_keys($hot_products)
		]);

		
	}

	public function profile()
	{
		$this->load->model('Customer_model');
		$this->load->model('Cart_model');
		$customer_id = $this->session->userdata('customer_id');
		if (!$customer_id) {
			redirect('auth/login');
		}

		if ($this->input->server('REQUEST_METHOD') == 'POST') {
			$update_data = array(
				'first_name'        => $this->input->post('first_name'),
				'last_name'         => $this->input->post('last_name'),
				'email'             => $this->input->post('email'),
				'phone'             => $this->input->post('phone'),
				'address'           => $this->input->post('address'),
				'customer_username' => $this->input->post('customer_username'),
			);
			$this->Customer_model->update_customer($customer_id, $update_data);
			$this->session->set_flashdata('success', 'Profile updated successfully.');
			redirect('profile');
		}

		$customer = $this->Customer_model->get_customer($customer_id);

		$this->load->view('templates/header');
		$this->load->view('pages/profile', ['customer' => $customer]);
		$this->load->view('templates/footer');
	}

	public function index() {
        $this->load->library('pagination');
        $per_page = 5;
        $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
        $offset = ($page - 1) * $per_page;
        $filters = [
            'name' => $this->input->get('name', true),
            'status' => $this->input->get('status', true)
        ];
        $start_date = $this->input->get('start_date', true);
        $end_date = $this->input->get('end_date', true);
        $result = $this->inventory_model->get_page($per_page, $offset, $filters);
        $data['products'] = $result['products'];
        $data['product_sales'] = $this->inventory_model->get_product_sales_counts($start_date, $end_date);
        $config['base_url'] = site_url('inventory') . '?' . http_build_query(array_filter([
            'name' => $filters['name'],
            'status' => $filters['status']
        ]));

        $config['total_rows'] = $result['total'];
        $config['per_page'] = $per_page;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['full_tag_open'] = '<nav><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['attributes'] = ['class' => 'page-link'];
        $this->pagination->initialize($config);
        $data['pagination'] = $this->pagination->create_links();
        $this->load->view('inventory/admin_dashboard', $data);
    }
}
