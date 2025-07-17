<?php
class Admin_model extends CI_Model {
    public function __construct() {
        parent::__construct();
    }

    public function login($username, $password) {
        $this->db->where('username', $username);
        $query = $this->db->get('admin');
        if ($query->num_rows() == 1) {
            $admin = $query->row();
            // Use password_verify if you hash passwords
            if ($admin->password === $password) {
                return $admin;
            }
        }
        return false;
    }
}
