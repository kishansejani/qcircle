<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Pulses_Quality extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Pulses_Quality_Model');
        $this->load->model('Pulses_Quality_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("pulses-quality");
        $data['controller'] = base_url('pulses-quality');
        $data['page_title'] = "Pulses Quality - Q Circle";
        $data['heading'] = "Pulses Quality";
        $data['button_title'] = "Add New";
        $data['main_content'] = 'Masters/pulses-quality';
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
            $row[] = $category->pq_clean;  
            $row[] = $category->pq_seal;  
            $row[] = $category->pq_colour;  
            // $row[] = $category->pq_verification;  
            $url = base_url();   

            $l_substitute_details = "";
            if($category->update_uid != null)
            {
                $s_id = $category->update_uid;
                $l_substitute_details = $this->db->query("SELECT s_id, s_name from ". TBL_STAKEHOLDER ." where s_id='$s_id'")->row()->s_name; 
            }

            if($category->pq_verification == 'Yes')   
                $row[] = '<div class="d-flex disable_div"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->pq_id.'" switch="bool" checked onclick="l_warning_1_deactive('."'".$category->pq_id."'".')"/>
                    <label for="square-switch1'.$category->pq_id.'" data-on-label="Yes"></label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span>'.$l_substitute_details.'</span></div>
            </div>';   
            else 
            $row[] = '<div class="d-flex enable_div "> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->pq_id.'" switch="bool" onclick="pq_verification('."'".$category->pq_id."'".')"/>
                    <label for="square-switch1'.$category->pq_id.'" data-off-label="No"></label>
                </div>
            </div>';

            $row[] = '<a class="delete_btn" data-id="'.$category->pq_id.'"><i class="bx bx-trash"></i></a>'; 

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

    public function pq_verification($id)
    {
        $user_id = $this->session->userdata('user_id');
        $data = array();
        $sql = "update ". TBL_PULSES_QUALITY ." set pq_verification='Yes', update_uid='".$user_id."' where pq_id ='".$id."'";
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function ajax_add()
    {        
        date_default_timezone_set('Asia/Calcutta'); 

        $data = array(
            'pq_clean' => $this->input->post('pq_clean'),  
            'pq_seal' => $this->input->post('pq_seal'),  
            'pq_colour' => $this->input->post('pq_colour'),  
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
        $gel_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
