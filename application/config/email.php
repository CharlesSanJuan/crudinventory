<?php
// Email configuration for CodeIgniter
defined('BASEPATH') OR exit('No direct script access allowed');

$config['protocol'] = 'mail'; // or 'smtp' for SMTP
$config['mailtype'] = 'html';
$config['charset']  = 'utf-8';
$config['wordwrap'] = TRUE;

// For SMTP, uncomment and set the following:
// $config['smtp_host'] = 'smtp.example.com';
// $config['smtp_user'] = 'your@email.com';
// $config['smtp_pass'] = 'yourpassword';
// $config['smtp_port'] = 587;
// $config['smtp_crypto'] = 'tls';
