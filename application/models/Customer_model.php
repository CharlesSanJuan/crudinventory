
<?php
class Customer_model extends CI_Model {
    public function __construct() {
        parent::__construct();
    }
    public function register($username, $password) {
        $exists = $this->db->get_where('customers', array('customer_username' => $username))->row();
        if ($exists) {
            return 'exists';
        }
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $data = array('customer_username' => $username, 'password' => $hashed);
        if ($this->db->insert('customers', $data)) {
            return true;
        }
        return false;
    }
    public function login($username, $password) {
        $this->db->where('customer_username', $username);
        $query = $this->db->get('customers');
        if ($query->num_rows() == 1) {
            $customer = $query->row();
            if (password_verify($password, $customer->password)) {
                return $customer;
            }
        }
        return false;
    }
    public function exists($username) {
        return $this->db->get_where('customers', array('customer_username' => $username))->row();
    }

    // Get customer by ID
    public function get_customer($customer_id) {
        return $this->db->get_where('customers', array('customer_id' => $customer_id))->row();
    }

    public function update_customer($customer_id, $data) {
        $this->db->where('customer_id', $customer_id);
        return $this->db->update('customers', $data);
    }
}
