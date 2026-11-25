<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Milk_Quality extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Milk_Quality_Model');
        $this->load->model('Milk_Quality_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("milk-quality");
        $data['controller'] = base_url('milk-quality');
        $data['page_title'] = "Milk Quality - Q Circle";
        $data['heading'] = "Milk Quality";
        $data['button_title'] = "Add New";
        $data['main_content'] = 'Masters/milk-quality';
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
            $row[] = date("d-m-Y", strtotime($category->add_date));   
            $row[] = round($category->mq_fat, 1);
            $row[] = $category->mq_taste;  
            $row[] = $category->mq_smell;  
            $row[] = $category->mq_colour;  
            $row[] = $category->mq_viscosity;  
            $row[] = $category->mq_clean;  
            $row[] = $category->mq_seal;  
            $url = base_url();   

            $l_substitute_details = "";
            if($category->update_uid != null)
            {
                $s_id = $category->update_uid;
                $l_substitute_details = $this->db->query("SELECT s_id, s_name from ". TBL_STAKEHOLDER ." where s_id='$s_id'")->row()->s_name; 
            }

            if($category->mq_verification == 'Yes')   
                $row[] = '<div class="d-fex disable_div"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->mq_id.'" switch="bool" checked onclick="l_warning_1_deactive('."'".$category->mq_id."'".')"/>
                    <label for="square-switch1'.$category->mq_id.'" data-on-label="Yes"></label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span>'.$l_substitute_details.'</span></div>
            </div>';   
            else 
            $row[] = '<div class="d-flex enable_div "> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->mq_id.'" switch="bool" onclick="mq_verification('."'".$category->mq_id."'".')"/>                    <label for="square-switch1'.$category->mq_id.'" data-off-label="No"></label>
                </div>
            </div>';   

            $row[] = '<a class="delete_btn" data-id="'.$category->mq_id.'"><i class="bx bx-trash"></i></a>'; 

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

     public function mq_verification($id)
    {
        $user_id = $this->session->userdata('user_id');
        $data = array();
        $sql = "update ". TBL_MILK_QUALITY ." set mq_verification='Yes', update_uid='".$user_id."' where mq_id ='".$id."'";
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }


    public function ajax_add()
    {        
        date_default_timezone_set('Asia/Calcutta'); 

        $data = array(
            'mq_fat' => $this->input->post('mq_fat'),  
            'mq_taste' => $this->input->post('mq_taste'),  
            'mq_smell' => $this->input->post('mq_smell'),  
            'mq_colour' => $this->input->post('mq_colour'),  
            'mq_viscosity' => $this->input->post('mq_viscosity'),  
            'mq_clean' => $this->input->post('mq_clean'),  
            'mq_seal' => $this->input->post('mq_seal'),  
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );
        $insert = $this->category->save($data);         
        $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die;
    } 

    public function ajax_delete($id)
    {     
        $get_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
