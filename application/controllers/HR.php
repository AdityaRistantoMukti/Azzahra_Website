<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class HR extends CI_Controller {
    public function __construct() {
        parent::__construct();
        // Check if user is logged in and has 'HR' level
        if (!$this->session->userdata('masuk') || $this->session->userdata('level') != 'HR') {
            redirect('Auth');
        }
    }

    public function index() {
        // HR dashboard - initially empty or basic
        $data['title'] = 'HR Dashboard';
        $this->load->view('Template/header', $data);
        $this->load->view('HR/dashboard');
        $this->load->view('Template/footer');
    }

    // Add other methods as HR features are added
}