<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MonitoringReact extends MX_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('login')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $this->load->view('monitoring_react/index');
    }
}
