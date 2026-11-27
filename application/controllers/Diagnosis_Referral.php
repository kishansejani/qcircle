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
            // QA12 - Diagnosis - Referral: Diagnosis viewed by 21 only (the Administrator views everything).
            if(rule_can_view('21')) $row[] = html_escape($category->d_name);
            $row[] = html_escape($category->doctor_name);   
            $url = base_url();  
            // if($category->status == '1')
            //     $row[] = '<a class="active-btn" href="javascript:void(0)" onclick="status_deactive('."'".$category->dr_id."'".')"><span class="badge badge-success">Active</span></a>';   
            // else
            //     $row[] = '<a class="deactive-btn" href="javascript:void(0)" onclick="status_active('."'".$category->dr_id."'".')"><span class="badge badge-danger">Deactive</span></a>';
          
            // QA12 - Diagnosis - Referral: Edit column - 21 (and the Doctor, who adds the Personnel).
            if($this->_show_edit_column())
                $row[] = $this->_can_change($category->dr_personnel) ? '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>' : '';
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

    // QA12 - Diagnosis - Referral: Personnel - Add by Doctor (not chosen yet), Edit by 21. Diagnosis - Application on edit.
    private function _can_change($personnel)
    {
        return empty($personnel) ? rule_can_change('Doctor') : rule_can_change('21');
    }

    private function _show_edit_column()
    {
        return rule_can_view('21') || rule_can_change('Doctor');
    }

    // Personnel currently saved for an appointment (diagnosis_referral row), FALSE when there is no referral row.
    private function _personnel($pa_id)
    {
        $ref = $this->db->query('SELECT pa_dr_d_r_id FROM ' . TBL_DIAGNOSIS_REFERRAL . ' WHERE pa_id = ?', array((int) $pa_id))->row();
        return $ref ? $ref->pa_dr_d_r_id : FALSE;
    }

    public function ajax_add()
    {
        // QA12 - Diagnosis - Referral: Diagnosis / Personnel - Add by Doctor.
        if(!rule_can_change('Doctor'))
        {
            deny_json('You are not allowed to add a Diagnosis - Referral.');
        }
        date_default_timezone_set('Asia/Calcutta');
        // Lock - Diagnosis - Referral: all data must be pinned (Diagnosis and Personnel).
        if(trim((string) $this->input->post('dr_d_id')) === '' || trim((string) $this->input->post('dr_d_r_id')) === '')
        {
            echo json_encode(array("status" => "not", "heading" => "Not Add", "message" => "Please fill all fields: Diagnosis and Personnel."));
            die;
        }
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
        $data['cg_data'] = $this->category->get_by_id((int) $id);
        $personnel = $data['cg_data'] ? $this->_personnel($data['cg_data']->pa_id) : FALSE;
        if($personnel === FALSE || !$this->_can_change($personnel))
        {
            deny_json('You are not allowed to change this Diagnosis - Referral.');
        }
        $data['cg_id'] =  $data['cg_data']->pa_id;
        // QA12 - Diagnosis - Referral: Diagnosis viewed by 21 only.
        $data['dr_d_id'] =  rule_can_view('21') ? $data['cg_data']->pa_dr_d_id : '';
        $data['dr_d_r_id'] =  $data['cg_data']->pa_dr_d_r_id;
        unset($data['cg_data']); // the whole appointment row is not sent to the browser
        echo json_encode($data);
    }

    public function ajax_update()
    {
        // QA12 - Diagnosis - Referral: Personnel - Add by Doctor, Edit by 21 (Diagnosis is never taken from the form).
        $personnel = $this->_personnel($this->input->post('cg_id'));
        if($personnel === FALSE || !$this->_can_change($personnel))
        {
            deny_json('You are not allowed to change this Diagnosis - Referral.');
        }
        // Lock - Diagnosis - Referral: all data must be pinned (Personnel; Diagnosis is Application on edit).
        if(trim((string) $this->input->post('dr_d_r_id')) === '')
        {
            echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => "Please choose the Personnel."));
            die;
        }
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

        $this->category->update(array('pa_id' => (int) $this->input->post('cg_id')), $data); 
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
