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
        // Q6 - Schedule: View - Task, Time I, Time II, Status: Personnel; Personnel: Administrator.
        if(!rule_can_view('Personnel') && !rule_can_view('Administrator'))
        {
            show_error('You are not allowed to open Schedule.', 403, 'Access denied');
        }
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
            $row[] = html_escape($category->sm_name);
            if(rule_can_view('Administrator')) // Q6 - Schedule: Personnel - View Administrator
            {
                $row[] = html_escape($category->s_name);
            }
            $row[] = date("g:i A", strtotime($category->sm_time_start));  
            $row[] = date("g:i A", strtotime($category->sm_time_end));    
            $row[] = html_escape($category->sm_type);   

            $url = base_url();  
            // Q6 - Schedule: Status - Edit Personnel (their own schedule).
            if($category->sm_work_status == '' && !$this->can_set_work_status($category))
                $row[] = '<span class="badge badge-danger">Pending</span>';
            elseif($category->sm_work_status == '')
                $row[] = '<div class=" "> 
                            <div class="square-switch">
                                <input type="checkbox" id="square-switch'.$category->sm_id.'" switch="bool" onclick="sm_work_status('."'".$category->sm_id."'".')"/>
                                <label for="square-switch'.$category->sm_id.'" class="sm_work_status" data-off-label="Pending "></label>
                            </div>
                        </div>'; 
            else 
            $row[] = date("d-m-Y g:i A", strtotime($category->sm_work_status));
          
            if(rule_can_change('Administrator')) // Q6 - Schedule: Delete - Administrator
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

    // Q6 - Schedule: Status - Edit Personnel; a Personnel user marks their own schedule as done.
    private function can_set_work_status($schedule)
    {
        return $schedule && rule_can_change('Personnel') && (int) $schedule->sm_s_id === (int) $this->session->userdata('user_id');
    }

    public function sm_work_status($id)
    {
        $schedule = $this->category->get_by_id((int) $id);
        if(!$this->can_set_work_status($schedule))
        {
            deny_json('You are not allowed to change the status of this schedule.');
        }
        $date_time = date("Y-m-d H:i:s");
        $this->db->where('sm_id', (int) $id)->update(TBL_QCIRCLE_SCHEDULE, array('sm_work_status' => $date_time));
        die(json_encode(array("sucess")));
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

    // Active / Deactive of a day's schedule: not in the sheet, the Administrator only (Q6 - Schedule).
    public function status_pending($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can change this.');
        }
        $this->db->where('sm_id', (int) $id)->update(TBL_QCIRCLE_SCHEDULE, array('status' => 'Active'));
        die(json_encode(array("sucess")));
    }

    public function status_complete($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can change this.');
        }
        $this->db->where('sm_id', (int) $id)->update(TBL_QCIRCLE_SCHEDULE, array('status' => 'Deactive'));
        die(json_encode(array("sucess")));
    }

    // Delete: Administrator (Q6 - Schedule).
    public function ajax_delete($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can delete a schedule.');
        }
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id((int) $id);
        echo json_encode($response);
        die;
    }
 

	 
}
