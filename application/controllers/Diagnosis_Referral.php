<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Diagnosis_Referral extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Diagnosis_Referral_Model');
        $this->load->model('Diagnosis_Referral_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("diagnosis-referral");
        $data['controller'] = base_url('diagnosis-referral');
        $data['page_title'] = "Diagnosis - Referral - Q Circle";
        $data['heading'] = "Diagnosis - Referral";
        $data['button_title'] = "Add New";
        $data["diagnosis_array"] = $this->Common->diagnosis_array(1, 'array'); 
        $data["doctor_array"] = $this->Common->new_doctor_array(1, 'array'); 
        $data['main_content'] = 'Masters/diagnosis-referral';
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
            if($category->pa_d1_date == "")
                $row[] = "";
            else
                $row[] = date("d-m-Y", strtotime($category->pa_d1_date));
            
            $row[] = $category->shname; 
            $row[] = $category->s_code; 
            $row[] = $category->d_name; 
            $row[] = $category->doctor_name;   
            $url = base_url();  
            // if($category->status == '1')
            //     $row[] = '<a class="active-btn" href="javascript:void(0)" onclick="status_deactive('."'".$category->dr_id."'".')"><span class="badge badge-success">Active</span></a>';   
            // else
            //     $row[] = '<a class="deactive-btn" href="javascript:void(0)" onclick="status_active('."'".$category->dr_id."'".')"><span class="badge badge-danger">Deactive</span></a>';
          
            $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>';
            // $row[] = '<a class="delete_btn" data-id="'.$category->cg_id.'"><i class="bx bx-trash"></i></a>';  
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
        $dr_d_id = $this->input->post('dr_d_id');
        $dr_d_r_id = $this->input->post('dr_d_r_id');
        $fetch_details = "";
        $sql_query = $this->db->query("select cg_id, dr_d_id, dr_d_r_id from ". TBL_COUNSELLING ." where dr_d_id='$dr_d_id' AND dr_d_r_id='$dr_d_r_id'")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->cg_id;  
        }

        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Add", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'dr_d_id' => $this->input->post('dr_d_id'),  
                'dr_d_r_id' => $this->input->post('dr_d_r_id'), 
                'add_uid' => $this->session->userdata('user_id'),
                'add_date' => date("Y-m-d H:i:s"),
                'date' => date("Y-m-d"),
                'time' => date("H:i:s"), 
            );
            $insert = $this->category->save($data);   
                  
            $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully.");
        } 
        echo json_encode($response);
        die;
    } 

    public function ajax_edit($id)
    {
        $data['cg_data'] = $this->category->get_by_id($id); 
        $data['cg_id'] =  $data['cg_data']->pa_id; 
        $data['dr_d_id'] =  $data['cg_data']->pa_dr_d_id;   
        $data['dr_d_r_id'] =  $data['cg_data']->pa_dr_d_r_id;   
        echo json_encode($data);
    }

    public function ajax_update()
    {        
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        
        $data = array(
            // 'pa_dr_d_id' => $this->input->post('dr_d_id'),  
            'pa_dr_d_r_id' => $this->input->post('dr_d_r_id'), 
            // 'add_uid' => $this->session->userdata('user_id'),
            'pa_dr_date' => date("Y-m-d H:i:s"),
            // 'date' => date("Y-m-d"),
            // 'time' => date("H:i:s"), 
        );

        $this->category->update(array('pa_id' => $this->input->post('cg_id')), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully."); 
        echo json_encode($response);
        die;
    }

    public function ajax_delete($id)
    {     
        $gedr_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        echo json_encode($response);  
        die;
    } 
	 
}
