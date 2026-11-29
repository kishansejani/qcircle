<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Schedule_Master extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Schedule_Master_Model');
        $this->load->model('Schedule_Master_Model','category');
        // Q6 - Schedule: this is where the Administrator adds the schedules (Add - Task, Time I, Time II: Administrator);
        // Personnel see their schedule on the Schedule page (employee-schedule).
        if(!rule_can_change('Administrator'))
        {
            show_error('You are not allowed to open Schedule.', 403, 'Access denied');
        }
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("schedule-master");
        $data['controller'] = base_url('schedule-master');
        $data['page_title'] = "Schedule - Q Circle";
        $data['heading'] = "Schedule";
        $data['button_title'] = "Add New";
        $data["stakeholder_array"] = $this->Common->stakeholder_array(1, 'array'); 
        $data['main_content'] = 'Masters/schedule-master';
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
            $row[] = html_escape($category->t_name);
            $row[] = html_escape($category->s_name);
            $row[] = date("g:i A", strtotime($category->t_time_start));  
            $row[] = date("g:i A", strtotime($category->t_time_end));    
            $row[] = html_escape($category->t_type);

            $url = base_url();  
            if($category->status == 'Active')
                $row[] = '<a class="active-btn" href="javascript:void(0)" onclick="status_pending('."'".$category->t_id."'".')"><span class="badge badge-success">Active</span></a>';   
            else
                $row[] = '<a class="deactive-btn" href="javascript:void(0)" onclick="status_complete('."'".$category->t_id."'".')"><span class="badge badge-danger">Deactive</span></a>';
          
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
        // Q6 - Schedule: Add - Task, Time I, Time II: Administrator.
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can add a schedule.');
        }
        require_fields(array('t_s_id' => 'Personnel', 't_type' => 'Type', 't_name' => 'Task', 't_time_start' => 'Time I', 't_time_end' => 'Time II')); // Lock (client answer): every Master field is mandatory
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
        // $t_start_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_start_dt'))->format($formatOutput);
        // $t_end_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_end_dt'))->format($formatOutput);

        $data = array(
            't_s_id' => $this->input->post('t_s_id'),  
            // 't_s_id' => "8",  
            't_type' => ucwords(strtolower($this->input->post('t_type'))),   
            't_name' => ucwords(strtolower($this->input->post('t_name'))),   
            't_time_start' => date("H:i:s", strtotime($this->input->post('t_time_start'))), 
            't_time_end' => date("H:i:s", strtotime($this->input->post('t_time_end'))), 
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
        // Q6 - Schedule: Edit - Task, Time I, Time II, Personnel: Application (nobody edits).
        deny_json('A schedule cannot be edited.');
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
        // Q6 - Schedule: Edit - Task, Time I, Time II, Personnel: Application (nobody edits).
        deny_json('A schedule cannot be edited.');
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
        $sql = "update ". TBL_SCHEDULE ." set status='Active' where t_id ='".(int) $id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function status_complete($id)
    {
        $data = array();
        $sql = "update ". TBL_SCHEDULE ." set status='Deactive' where t_id ='".(int) $id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function ajax_delete($id)
    {
        // Q6 - Schedule: Delete - Administrator.
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can delete a schedule.');
        }
        $get_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id((int) $id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
