<?php defined('BASEPATH') OR exit('No direct script access allowed');

class System_Verification extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('System_Verification_Model');
        $this->load->model('System_Verification_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("system-verification");
        $data['controller'] = base_url('system-verification');
        $data['page_title'] = "System Verification - Q Circle";
        $data['heading'] = "System Verification";
        $data['button_title'] = "Add New";
        $data["stakeholder_array"] = $this->Common->stakeholder_array(1, 'array'); 
        $data['main_content'] = 'Masters/system-verification';
        $this->load->view('main_content', $data); 
	} 

    public function get_credit_data()
    { 
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $start_date = DateTime::createFromFormat($formatInput, $this->input->post('start_date'))->format($formatOutput);
        $end_date = DateTime::createFromFormat($formatInput, $this->input->post('end_date'))->format($formatOutput);

        $this->db->select_sum("cm_amount");
        $this->db->from(TBL_CREDIT);
        $this->db->where('date >=', $start_date);
        $this->db->where('date <=', $end_date);
        $result = $this->db->get()->result();
  
        $response = array("status" => "ok", "credit_amount" => $result[0]->cm_amount); 
        echo json_encode($response);
        die;
    }

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            $row[] = date("d-m-Y", strtotime($category->sv_date_1));
            $row[] = date("d-m-Y", strtotime($category->sv_date_2));
            $row[] = $category->sv_credit_1;
            $row[] = $category->sv_amount;

            if($category->sv_verification == "No")        
                $row[] = $category->sv_verification;           
            else
                $row[] = date("d-m-Y g:i A", strtotime($category->add_date)); 
            
            $row[] = '<a class="delete_btn" data-id="'.$category->sv_id.'"><i class="bx bx-trash"></i></a>';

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

    public function ajax_add()
    {        
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $sv_date_1 = DateTime::createFromFormat($formatInput, $this->input->post('sv_date_1'))->format($formatOutput);
        $sv_date_2 = DateTime::createFromFormat($formatInput, $this->input->post('sv_date_2'))->format($formatOutput);

        $data = array(
            'sv_date_1' => $sv_date_1,  
            'sv_date_2' => $sv_date_2,  
            'sv_credit_1' => $this->input->post('sv_credit_1'),  
            'sv_amount' => $this->input->post('sv_amount'),  
            'sv_verification' => $this->input->post('sv_verification'),   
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
