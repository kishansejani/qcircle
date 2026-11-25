<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Set_Schedule extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		// if($this->session->userdata('validated') != true)            
  //       {
  //           redirect('login');
  //       }         
		$this->load->helper('url'); 
	}
	
	public function index()
	{
        $this->load->helper('url');     
        $data["extra_js"] = array("coming-soon");   
        $data['controller'] = base_url('set-schedule');
        $data['page_title'] = "Set Schedule - Q Circle";
        // $data['main_content'] = 'Masters/auto-schedule';
        $this->load->view('Masters/auto-schedule', $data); 
	}

	 
}
