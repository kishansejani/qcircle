<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Diagnosis_II extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Diagnosis_II_Model');
        $this->load->model('Diagnosis_II_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("diagnosis-ii");
        $data['controller'] = base_url('diagnosis-ii');
        $data['page_title'] = "Manage Diagnosis II - Q Circle";
        $data['heading'] = "Manage Diagnosis II";
        $data['button_title'] = "Add New";
        $data['main_content'] = 'Masters/diagnosis-ii';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();

            if(empty($category->pa_d2_date))
                $row[] = date("d-m-Y", strtotime($category->pa_d1_date));   
            else
                $row[] = date("d-m-Y", strtotime($category->pa_d2_date));   
            // $row[] = $category->s_name;   
            $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn ">'.$category->s_name.'</a> '; 
            $row[] = $category->s_code; 
            $row[] = $category->pa_d2_details; 
            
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
        $data['pa_d2_details'] =  $data['l_data']->pa_d2_details; 
        echo json_encode($data);
    }

    public function ajax_update()
    {
        $data = array(
            'pa_d2_details' => $this->input->post('pa_d2_details'),           
            'pa_d2_id' => $this->session->userdata('user_id'),
            'pa_d2_date' => date("Y-m-d H:i:s"),  
        );
         
        $this->category->update(array('pa_id' => $this->input->post('pa_id')), $data);
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully."); 
        echo json_encode($response);
        die;        
    }
 

	 
}
