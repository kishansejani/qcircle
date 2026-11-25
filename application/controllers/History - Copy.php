<?php defined('BASEPATH') OR exit('No direct script access allowed');

class History extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('History_Model');
        $this->load->model('History_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("history");
        $data['controller'] = base_url('history');
        $data['page_title'] = "History - Q Circle";
        $data['heading'] = "History";
        $data['button_title'] = "Add New";
        $data["present_array"] = $this->Common->present_array(1, 'array'); 
        // $data["history1_array"] = $this->Common->history1_array(1, 'array'); 
        // $data["history2_array"] = $this->Common->history2_array(1, 'array'); 
        // $data["history3_array"] = $this->Common->history3_array(1, 'array'); 
        $data["diastolic_array"] = $this->Common->diastolic_array(1, 'array'); 
        $data["systolic_array"] = $this->Common->systolic_array(1, 'array'); 
        $data['main_content'] = 'Masters/history';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            // $row[] = $no++; 
            if($category->pa_date == "") $row[] = "";
            else $row[] = date("d-m-Y", strtotime($category->pa_date));

            if($category->s_code == "Qcircle")                
                $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn ">'.$category->s_name.'</a> '; 
            else
                $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn">'.$category->s_name.'</a> ';

            $row[] = $category->s_code; 

            if($category->pa_h_pm_name == "") $row[] = "";
            else $row[] = $category->pa_h_pm_name; 

            // if($category->pa_h_him_name == "") $row[] = "";
            // else $row[] = $category->pa_h_him_name;  

            // if($category->pa_h_hiim_name == "") $row[] = "";
            // else $row[] = $category->pa_h_hiim_name;  

            // if($category->pa_h_hiiim_name == "") $row[] = "";
            // else $row[] = $category->pa_h_hiiim_name;  

            if($category->pa_h_d_name == "") $row[] = "";
            else $row[] = $category->pa_h_d_name;  

            if($category->pa_h_s_name == "") $row[] = "";
            else $row[] = $category->pa_h_s_name;  
            
            $url = base_url();  
            $data[] = $row;
        }
        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->category->count_all(),
                        "recordsFiltered" => $this->category->count_filtered(),
                        "data" => $data,
                ); 
        echo json_encode($output);
    }  

    public function ajax_edit($id)
    {
        $data['l_data'] = $this->category->get_by_id($id);  
        $data['pa_id'] =  $data['l_data']->pa_id;
        $data['pa_h_present'] =  $data['l_data']->pa_h_present;
        // $data['pa_h_history1'] =  $data['l_data']->pa_h_history1; 
        // $data['pa_h_history2'] =  $data['l_data']->pa_h_history2; 
        // $data['pa_h_history3'] =  $data['l_data']->pa_h_history3; 
        $data['pa_h_diastolic'] =  $data['l_data']->pa_h_diastolic; 
        $data['pa_h_systolic'] =  $data['l_data']->pa_h_systolic; 
        echo json_encode($data);
    }

    public function ajax_update()
    {
        $data = array(
            'pa_h_present' => $this->input->post('pa_h_present'),  
            // 'pa_h_history1' => $this->input->post('pa_h_history1'), 
            // 'pa_h_history2' => $this->input->post('pa_h_history2'), 
            // 'pa_h_history3' => $this->input->post('pa_h_history3'), 
            'pa_h_diastolic' => $this->input->post('pa_h_diastolic'), 
            'pa_h_systolic' => $this->input->post('pa_h_systolic'), 

            'pa_h_s_id' => $this->session->userdata('user_id'),
            'pa_h_date' => date("Y-m-d H:i:s"),  
        );

         
        $this->category->update(array('pa_id' => $this->input->post('pa_id')), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "History Update Successfully.");
        echo json_encode($response);
        die;        
    } 
}
