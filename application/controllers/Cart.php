    
<?php
class Cart extends CI_Controller
{

    private $user_id;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Cart_model');
        $this->load->model('Order_model');
        $this->load->library('session');
        $this->load->library('set_views');
        $this->load->helper('url');
        $this->load->helper('form');
        $this->user_id = $this->session->userdata('customer_id');

        if (!$this->user_id) {
            redirect($this->set_views->login());
        }
    }

    public function index()
    {
        $customer_id = $this->session->userdata('customer_id');
        if (!$customer_id) {
            $this->session->set_flashdata('error', 'Please log in to view your cart.');
            redirect($this->set_views->login());
            return;
        }
        $data['cart'] = $this->Cart_model->get_cart($customer_id);
        $this->load->view($this->set_views->cart(), $data);
    }

    public function add($product_id)
    {
        if (!$this->user_id) {
            $this->session->set_flashdata('error', 'Please log in to add items to your cart.');
            redirect($this->set_views->login());
            return;
        }

        $quantity = $this->input->post('quantity') ?: 1;
        $size = $this->input->post('size');
        $color = $this->input->post('color');

        $success = $this->Cart_model->add($this->user_id, $product_id, $quantity, $size, $color);

        if (!$success) {
            $this->session->set_flashdata('error', 'Sorry, this product is out of stock.');
        } else {
            $this->session->set_flashdata('success', 'Item added to cart.');
        }

        redirect($_SERVER['HTTP_REFERER']);
    }

    public function remove($product_id = null, $size = null, $color = null)
    {
        $customer_id = $this->session->userdata('customer_id');
        if (!$customer_id || !$product_id) {
            redirect('cart'); 
        }

        $this->Cart_model->remove($customer_id, $product_id, urldecode($size), urldecode($color));
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function checkout()
    {
        if (!$this->session->userdata('customer_id')) {
            redirect($this->set_views->login());
        }

        $customer_id = $this->session->userdata('customer_id');
        $cart_items = $this->Cart_model->get_cart($customer_id);

        if (empty($cart_items)) {
            $this->session->set_flashdata('error', 'Your cart is empty.');
            redirect($this->set_views->shop());
        }

        $total = 0;
        foreach ($cart_items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $data['cart_items'] = $cart_items;
        $data['total'] = $total;

        $this->load->view('templates/header'); 
        $this->load->view('pages/checkout', $data);
        $this->load->view('templates/footer');
    }

    public function success()
    {
        $this->load->view('cart/success');
    }

    public function place_order()
    {
        $customer_id = $this->session->userdata('customer_id');
        if (!$customer_id) {
            redirect($this->set_views->login());
        }

        $this->load->model('Customer_model');
        $this->load->model('Order_model');

        $customer = $this->Customer_model->get_customer($customer_id);
        if (!$customer || empty($customer->first_name) || empty($customer->last_name) || empty($customer->email) || empty($customer->phone) || empty($customer->address)) {
            $this->session->set_flashdata('error', 'Please complete your profile before placing an order.');
            redirect($this->set_views->profile());
            return;
        }

        $cart_items = $this->Cart_model->get_cart($customer_id);
        if (empty($cart_items)) {
            $this->session->set_flashdata('error', 'Your cart is empty.');
            redirect($this->set_views->shop());
            return;
        }

        $total = 0;
        foreach ($cart_items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order_data = [
            'customer_id' => $customer_id,
            'first_name' => $customer->first_name,
            'last_name' => $customer->last_name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'address' => $customer->address,
            'total' => $total,
            'created_at' => date('m-d-Y H:i:s A'),
        ];

        $order_id = $this->Order_model->create_order($order_data, $cart_items);
        if ($order_id) {
            $this->Cart_model->clear_cart($customer_id);
            $this->session->set_flashdata('success', 'Order placed successfully!');
            redirect('cart/success');
        } else {
            $this->session->set_flashdata('error', 'Failed to place order. Please try again.');
            redirect('cart/checkout');
        }
    }
}
