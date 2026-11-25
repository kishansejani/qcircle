<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Personnel  extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Personnel_Model');
        $this->load->model('Personnel_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("personnel");
        $data['controller'] = base_url('personnel');
        $data['page_title'] = "Personnel - Q Circle";
        $data['heading'] = "Personnel";
        $data['button_title'] = "Add New";
        $data['main_content'] = 'Masters/personnel';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            $row[] = '<a type="button" data-id="'.$category->s_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.$category->s_code.'</a> ';
            $row[] = ucwords($category->s_name); 
            $row[] = $category->s_personnel_ratio; 
            // $row[] = "+".$category->phonecode." ".$category->s_mobile1;   
            // $row[] = date("d-m-Y", strtotime($category->s_dob));
            // $row[] = $category->city;  
            // $row[] = $category->s_pincode;     
            $url = base_url();  
            $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->s_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>';  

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
        // $data = $this->category->get_by_id($id);
        // echo json_encode($data);
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $data['s_data'] = $this->category->get_by_id($id);
        if(!empty($data['s_data']->s_dob))  { $s_dob = date("d M, Y", strtotime($data['s_data']->s_dob));  }
        $data['s_id'] =  $data['s_data']->s_id;
        $data['s_name'] =  $data['s_data']->s_name;
        $data['s_mobile1'] =  $data['s_data']->s_mobile1;
        $data['s_mobile2'] =  $data['s_data']->s_mobile2;
        $data['s_type'] =  $data['s_data']->s_type;
        $data['s_address'] =  $data['s_data']->s_address;
        $data['s_pincode'] =  $data['s_data']->s_pincode; 
        $data['s_personnel_ratio'] =  $data['s_data']->s_personnel_ratio; 
        $data['s_dob'] = $s_dob; 
        echo json_encode($data); 
    }

    public function ajax_update()
    {
        $user_id = $this->session->userdata('user_id');
        $id = $this->input->post('s_id');
         
        $data = array(
            's_personnel_ratio' => $this->input->post('s_personnel_ratio'), 
            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),  
        );
        $this->category->update(array('s_id' => $id), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
    
        echo json_encode($response);
        die;        
    } 

    function get_details() 
    {
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 

            $heading = $quality_services_info->s_name." Details"; 

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Identification</th><td>:</td><td>' . $quality_services_info->s_code . '</td><th>Name</th><td>:</td><td>' . $quality_services_info->s_name . '</td></tr>';   

            $get_cg = "";
            $sql_query = $this->db->query("select cg_id, add_uid, cg_qp_id, cg_accept, cg_rate from ". TBL_COUNSELLING ." where add_uid='$id'")->row();
            if (isset($sql_query)) 
            {
                $get_cg =  $sql_query->cg_rate;  
            } 

            if($get_cg > 89999)
                $s_business2 = "Yes";
            else
                $s_business2 = "No";

            $html .= '<tr><th>Business I</th><td>:</td><td>' . $quality_services_info->s_business1 . '</td><th>Business II</th><td>:</td><td>' . $s_business2 . '</td></tr>';   
            $html .= '<tr><th>Contact</th><td>:</td><td>' . $quality_services_info->s_mobile1 . '</td><th>Designation</th><td>:</td><td>' . $quality_services_info->s_type . '</td></tr>';    
            $html .= '<tr><th>Country </th><td>:</td><td>' . $quality_services_info->country . '</td><th>State </th><td>:</td><td>' . $quality_services_info->state . '</td></tr>';  
            $html .= '<tr><th>City </th><td>:</td><td>' . $quality_services_info->city . '</td><th>Pin </th><td>:</td><td>' . $quality_services_info->s_pincode . '</td></tr>';  
            $html .= '<tr><th>Birth Date </th><td>:</td><td>' . date("d-m-Y", strtotime($quality_services_info->s_dob)) . '</td><th>Password</th><td>:</td><td>' . $quality_services_info->s_p_v . '</td></tr>';  
            $html .= '<tr><th>Personnel Ratio</th><td>:</td><td>' . $quality_services_info->s_personnel_ratio . '</td><th></th><td></td><td></td></tr>';      
            if($quality_services_info->s_type == "Customer" OR $quality_services_info->s_type == "Supplier")
            {
                $html .= '<tr><th>Good Service Tax</th><td>:</td><td>' . $quality_services_info->s_gst . '</td><th></th><td></td><td></td></tr>';      
            }

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }  
	 
}
