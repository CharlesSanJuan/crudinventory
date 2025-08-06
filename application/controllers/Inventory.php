<?php
class Inventory extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('inventory_model');
        $this->load->helper('url');
        $this->load->library('session');
        if (!$this->session->userdata('admin_id')) {
            redirect($this->set_views->login());
        }
    }

    public function index()
    {
        $this->load->library('pagination');

        $per_page = 5;
        $page = $this->input->get('page');
        if (empty($page) || !is_numeric($page) || $page < 1) {
            $page = 1;
        } else {
            $page = (int)$page;
        }
        $offset = ($page - 1) * $per_page;

        $filters = [];
        $name = $this->input->get('name', true);
        $status = $this->input->get('status', true);

        if (!empty($name)) {
            $filters['name'] = $name;
        }
        if (!empty($status)) {
            $filters['status'] = $status;
        }

        $start_date = $this->input->get('start_date', true);
        $end_date = $this->input->get('end_date', true);

        $result = $this->inventory_model->get_page($per_page, $offset, $filters);
        $data['products'] = $result['products'];
        $data['product_sales'] = $this->inventory_model->get_product_sales_counts($start_date, $end_date);
        // For the sales chart, get all valid products (not paginated)
        $data['all_products'] = $this->inventory_model->get_all();

        $config['base_url'] = site_url('inventory');
        $config['reuse_query_string'] = TRUE;

        $config['total_rows'] = $result['total'];
        $config['per_page'] = $per_page;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['use_page_numbers'] = TRUE;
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


    public function add()
    {
        $this->load->library('form_validation');

        $this->form_validation->set_rules('product_name', 'Product Name', 'required|trim');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric');
        $this->form_validation->set_rules('min_threshold', 'Minimum Threshold', 'required|integer');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('inventory/add');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload', $config);

            $image = null;
            if (!empty($_FILES['image']['name'])) {
                if ($this->upload->do_upload('image')) {
                    $upload_data = $this->upload->data();
                    $image = $upload_data['file_name'];
                } else {
                    $data['error'] = $this->upload->display_errors();
                    $this->load->view($this->set_views->add(), $data);
                    return;
                }
            }

            $data = [
                'product_name' => $this->input->post('product_name'),
                'quantity' => 0,
                'price' => $this->input->post('price'),
                'min_threshold' => $this->input->post('min_threshold'),
                'image' => $image
            ];

            $this->inventory_model->insert($data);
            $this->session->set_flashdata('success', 'Product added successfully!');
            redirect('inventory');
        }

        $this->load->view('inventory/add');
    }



    public function edit($id)
    {
        $product = $this->inventory_model->get($id);
        if ($this->input->post()) {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }
            $this->load->library('upload', $config);

            $image = $product['image'];
            if (!empty($_FILES['image']['name'])) {
                if ($this->upload->do_upload('image')) {
                    $upload_data = $this->upload->data();
                    $image = $upload_data['file_name'];
                } else {
                    $data['error'] = $this->upload->display_errors();
                    $data['product'] = $product;
                    $this->load->view('inventory/edit', $data);
                    return;
                }
            }

            $data = [
                'product_name' => $this->input->post('product_name'),
                'quantity' => $this->input->post('quantity'),
                'price' => $this->input->post('price'),
                'min_threshold' => $this->input->post('min_threshold'),
                'image' => $image
            ];
            $this->inventory_model->update($id, $data);
            $this->session->set_flashdata('success', 'Updated Successfully');
            redirect('inventory');
        }
        $data['product'] = $product;
        $this->load->view('inventory/edit', $data);
    }

    public function delete($id)
    {
        $this->inventory_model->delete($id);
        redirect('inventory');
    }

    public function check_thresholds()
    {
        $products = $this->inventory_model->get_all();
        foreach ($products as $product) {
            if ($product['quantity'] < $product['min_threshold']) {
            }
        }
    }

    public function update_details($id)
    {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $details = $this->input->post('details');
            $matrix_qty = $this->input->post('matrix_qty');

            $data = [];

            if (isset($details[$id])) {
                $data['details'] = $details[$id];
            }

            if (isset($matrix_qty[$id])) {
                $matrix = $matrix_qty[$id];
                $size_qty = [];
                $color_qty = [];
                $total_qty = 0;

                foreach ($matrix as $size => $colors) {
                    foreach ($colors as $color => $qty) {
                        $qty = (int)$qty;
                        $size_qty[$size] = ($size_qty[$size] ?? 0) + $qty;
                        $color_qty[$color] = ($color_qty[$color] ?? 0) + $qty;
                        $total_qty += $qty;
                    }
                }

                $data['matrix_qty'] = json_encode($matrix_qty[$id]);
                $data['size_qty'] = json_encode($size_qty);
                $data['color_qty'] = json_encode($color_qty);
                $data['quantity'] = $total_qty;
            }

            if (!empty($data)) {
                $this->inventory_model->update($id, $data);
                $this->session->set_flashdata('success', 'Product details updated successfully.');
            }
        }

        redirect('inventory');
    }
}
