<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Task_Master extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Task_Master_Model');
        $this->load->model('Task_Master_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("task-master");
        $data['controller'] = base_url('task-master');
        $data['page_title'] = "Task - Q Circle";
        $data['heading'] = "Task";
        $data['button_title'] = "Add New";
        $data["stakeholder_array"] = $this->Common->stakeholder_array(1, 'array'); 
        $data['main_content'] = 'Masters/task-master';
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
            $row[] = $category->t_name;  
            $row[] = $category->s_name;  
            $row[] = $category->frequency;  
            $row[] = date("d-m-Y", strtotime($category->t_start_dt));
            if($category->t_end_dt == '')
                $row[] = "";
            else
                $row[] = date("d-m-Y", strtotime($category->t_end_dt));  
            $url = base_url();  
            if($category->status == 'Complete')
                $row[] = '<a class="active-btn" href="javascript:void(0)" onclick="status_pending('."'".$category->t_id."'".')"><span class="badge badge-success">Complete</span></a>';   
            else
                $row[] = '<a class="deactive-btn" href="javascript:void(0)" onclick="status_complete('."'".$category->t_id."'".')"><span class="badge badge-danger">Pending</span></a>';
            
            if($category->verified == 'Yes')   
                $row[] = '<div class=""> 
                <div class="square-switch disable_div">
                    <input type="checkbox" id="square-switch1'.$category->t_id.'" switch="bool" checked />
                    <label for="square-switch1'.$category->t_id.'" data-on-label="Yes"></label>
                </div>
            </div>';   
            elseif($category->verified == 'No' AND $u_type == 'Admin') 
             $row[] = '<div class=""> 
                <div class="square-switch ">
                    <input type="checkbox" id="square-switch1'.$category->t_id.'" switch="bool" onclick="t_verified_yes('."'".$category->t_id."'".')"/>
                    <label for="square-switch1'.$category->t_id.'" data-off-label="No"></label>
                </div>
            </div>';  
            else 
            $row[] = '<div class=""> 
                <div class="square-switch disable_div">
                    <input type="checkbox" id="square-switch1'.$category->t_id.'" switch="bool"/>
                    <label for="square-switch1'.$category->t_id.'" data-off-label="No"></label>
                </div>
            </div>';
            
            $row[] = '<a class="delete_btn" data-id="'.$category->t_id.'"><i class="bx bx-trash"></i></a>';
            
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
        $t_start_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_start_dt'))->format($formatOutput);
        // $t_end_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_end_dt'))->format($formatOutput);

        $data = array(
            't_s_id' => $this->input->post('t_s_id'),  
            't_name' => ucwords(strtolower($this->input->post('t_name'))),   
            't_start_dt' => $t_start_dt, 
            // 't_end_dt' => $t_end_dt, 
            'frequency' => $this->input->post('frequency'), 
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

    public function ajax_edit($id)
    {
        $data['t_data'] = $this->category->get_by_id($id);
        if(!empty($data['t_data']->t_start_dt))  { $t_start_dt = date("d M, Y", strtotime($data['t_data']->t_start_dt));  }
        if(!empty($data['t_data']->t_end_dt))  { $t_end_dt = date("d M, Y", strtotime($data['t_data']->t_end_dt));  }
        $data['t_id'] =  $data['t_data']->t_id;
        $data['t_s_id'] =  $data['t_data']->t_s_id;
        $data['t_name'] =  $data['t_data']->t_name;
        $data['t_start_dt'] =  $t_start_dt;
        $data['t_end_dt'] =  $t_end_dt;
        $data['t_remarks'] =  $data['t_data']->t_remarks; 
        echo json_encode($data);
    }

    public function ajax_update()
    {
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
        $t_start_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_start_dt'))->format($formatOutput);
        $t_end_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_end_dt'))->format($formatOutput);
        
        $data = array(
            't_s_id' => $this->input->post('t_s_id'),  
            't_name' => $this->input->post('t_name'),   
            't_start_dt' => $t_start_dt, 
            't_end_dt' => $t_end_dt, 
            't_remarks' => $this->input->post('t_remarks'), 
            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),  
        );
        $this->category->update(array('t_id' => $this->input->post('t_id')), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        echo json_encode($response);
        die;        
    }

    public function status_pending($id)
    {
        $data = array();
        $sql = "update ". TBL_TASK ." set status='Complete' where t_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function status_complete($id)
    {
        $data = array();
        $sql = "update ". TBL_TASK ." set status='Pending' where t_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function t_verified_yes($id)
    {
        $t_end_dt = date("Y-m-d");
        $data = array();
        $sql = "update ". TBL_TASK ." set verified='Yes', t_end_dt='".$t_end_dt."' where t_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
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
