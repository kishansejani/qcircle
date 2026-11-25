<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Coming_Soon extends CI_Controller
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
        $data["extra_js"] = array("coming-soon");
        $data['controller'] = base_url('coming_soon');
        $data['page_title'] = "Coming Soon - Talent Healthcare";
        $data['main_content'] = 'Login/After/coming-soon';
        $this->load->view('main_content', $data); 
	}

	 
}
