<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Surgery_Schedule extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Surgery_Schedule_Model');
        $this->load->model('Surgery_Schedule_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("surgery-schedule");
        $data['controller'] = base_url('surgery-schedule');
        $data['page_title'] = "Surgery Schedule Master - Q Circle";
        $data['heading'] = "Surgery Schedule Master";
        $data['button_title'] = "Add New";
        $data["stakeholder_array"] = $this->Common->stakeholder_array(1, 'array'); 
        $data['main_content'] = 'Masters/opd-surgery-schedule';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list()
    {
        $u_type = $this->session->userdata('u_type'); 
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            // $row[] = $no++;  
            $row[] = date("d-m-Y", strtotime($category->sm_date));
            $row[] = $category->sm_name;
            if($u_type == "Admin")
            {  
                $row[] = $category->s_name;  
            }  
            $row[] = date("g:i A", strtotime($category->sm_time_start));  
            $row[] = date("g:i A", strtotime($category->sm_time_end));    
            $row[] = $category->sm_type;   

            $url = base_url();  
            if($category->sm_work_status == '')   
                $row[] = '<div class=" "> 
                            <div class="square-switch">
                                <input type="checkbox" id="square-switch'.$category->sm_id.'" switch="bool" onclick="sm_work_status('."'".$category->sm_id."'".')"/>
                                <label for="square-switch'.$category->sm_id.'" class="sm_work_status" data-off-label="Pending "></label>
                            </div>
                        </div>'; 
            else 
            $row[] = date("d-m-Y g:i A", strtotime($category->sm_work_status));
          
                $row[] = '<a class="delete_btn" data-id="'.$category->sm_id.'"><i class="bx bx-trash"></i></a>'; 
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

    public function sm_work_status($id)
    {
        $data = array();
        $date_time = date("Y-m-d H:i:s");
        $sql = "update ". TBL_QCIRCLE_SCHEDULE ." set sm_work_status='".$date_time."' where sm_id  ='".$id."'";        
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    // public function ajax_edit($id)
    // {
    //     $data['t_data'] = $this->category->get_by_id($id);
    //     if(!empty($data['t_data']->t_start_dt))  { $t_start_dt = date("d M, Y", strtotime($data['t_data']->t_start_dt));  }
    //     if(!empty($data['t_data']->t_end_dt))  { $t_end_dt = date("d M, Y", strtotime($data['t_data']->t_end_dt));  }
    //     $data['sm_id'] =  $data['t_data']->sm_id;
    //     $data['t_s_id'] =  $data['t_data']->t_s_id;
    //     $data['t_name'] =  $data['t_data']->t_name;
    //     $data['t_start_dt'] =  $t_start_dt;
    //     $data['t_end_dt'] =  $t_end_dt;
    //     $data['t_remarks'] =  $data['t_data']->t_remarks; 
    //     echo json_encode($data);
    // }

    // public function ajax_update()
    // {
    //     $formatInput = 'd M, Y';
    //     $formatOutput = 'Y-m-d';
    //     $t_start_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_start_dt'))->format($formatOutput);
    //     $t_end_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_end_dt'))->format($formatOutput);
        
    //     $data = array(
    //         't_s_id' => $this->input->post('t_s_id'),  
    //         't_name' => $this->input->post('t_name'),   
    //         't_start_dt' => $t_start_dt, 
    //         't_end_dt' => $t_end_dt, 
    //         't_remarks' => $this->input->post('t_remarks'), 
    //         'update_uid' => $this->session->userdata('user_id'),
    //         'update_date' => date("Y-m-d H:i:s"),  
    //     );
    //     $this->category->update(array('sm_id' => $this->input->post('sm_id')), $data); 
    //     $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
    //     echo json_encode($response);
    //     die;        
    // }

    public function status_pending($id)
    {
        $data = array();
        $sql = "update ". TBL_QCIRCLE_SCHEDULE ." set status='Active' where sm_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function status_complete($id)
    {
        $data = array();
        $sql = "update ". TBL_QCIRCLE_SCHEDULE ." set status='Deactive' where sm_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function ajax_delete($id)
    {     
        $gesm_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
