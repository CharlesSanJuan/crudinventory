<?php 

defined('BASEPATH') or exit('No direct script access allowed'); 
class Set_Views {


    public function home() {
       return 'pages/home';
    }
    public function checkout() {
        return 'playlists/checkout';
    }
    public function profile() {
        return 'pages/profile';
    }
    public function shop() {
        return 'pages/shop';
    }
    public function login() {
        return 'auth/login';
    }
    public function register() {
        return 'auth/signup';
    }
    public function orders() {
        return 'admin/orders';
    }
    public function add() {
        return 'inventory/add';
    }
    public function admin_dashboard() {
        return 'admin/dashboard';
    }
    public function edit() {
        return 'inventory/edit';
    }

    public function sidebar() {
        return 'admin/sidebar';
    }

    public function cart() {
        return 'cart/index';
    }
}

?>