<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }         
		$this->load->helper('url'); 
	}
	
	public function index()
	{
        $this->load->helper('url');     
        $data["extra_js"] = array("coming-soon", "welcome");
        $data['controller'] = base_url('welcome');
        $data['page_title'] = "Welcome - Q Circle";
        $data['main_content'] = 'Masters/welcome';
        $this->load->view('main_content', $data); 
	}

	 
}
