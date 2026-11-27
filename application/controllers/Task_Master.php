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
        // Q5 - Task: every field is viewed by Personnel (and the Administrator).
        if(!rule_can_view('Personnel'))
        {
            show_error('You are not allowed to open Task.', 403, 'Access denied');
        }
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
        $list = $this->category->get_datatables();
        $data = array();
        foreach ($list as $category) {
            $row = array();
            // Q5 - Task: View row - Task, Personnel, Frequency, Date I, Date II, Status, Verified: Personnel; Delete: Administrator.
            if(rule_can_view('Personnel')) $row[] = html_escape($category->t_name);
            if(rule_can_view('Personnel')) $row[] = html_escape($category->s_name);
            if(rule_can_view('Personnel')) $row[] = html_escape($category->frequency);
            if(rule_can_view('Personnel')) $row[] = date("d-m-Y", strtotime($category->t_start_dt));
            if(rule_can_view('Personnel'))
            {
                if($category->t_end_dt == '')
                    $row[] = "";
                else
                    $row[] = date("d-m-Y", strtotime($category->t_end_dt));
            }

            // Status - Edit: Personnel (their own task).
            if(rule_can_view('Personnel'))
            {
                $can_status = $this->can_change_status($category);
                if($category->status == 'Complete')
                    $row[] = $can_status
                        ? '<a class="active-btn" href="javascript:void(0)" onclick="status_pending('."'".$category->t_id."'".')"><span class="badge badge-success">Complete</span></a>'
                        : '<span class="badge badge-success">Complete</span>';
                else
                    $row[] = $can_status
                        ? '<a class="deactive-btn" href="javascript:void(0)" onclick="status_complete('."'".$category->t_id."'".')"><span class="badge badge-danger">Pending</span></a>'
                        : '<span class="badge badge-danger">Pending</span>';
            }

            // Verified - Edit: Administrator.
            if(rule_can_view('Personnel'))
            {
                if($category->verified == 'Yes')
                    $row[] = '<div class="">
                <div class="square-switch disable_div">
                    <input type="checkbox" id="square-switch1'.$category->t_id.'" switch="bool" checked />
                    <label for="square-switch1'.$category->t_id.'" data-on-label="Yes"></label>
                </div>
            </div>';
                elseif(rule_can_change('Administrator'))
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
            }

            // Action - Edit (Task, Frequency, Date I, Personnel): Administrator; Delete: Administrator (seen by the Administrator).
            if(rule_can_view('Administrator'))
            {
                $action = '';
                if(rule_can_change('Administrator'))
                {
                    $action .= '<a href="javascript:void(0);" onclick="edit_data('."'".$category->t_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a> ';
                }
                if(rule_can_change('Administrator'))
                {
                    $action .= '<a class="delete_btn" data-id="'.$category->t_id.'"><i class="bx bx-trash"></i></a>';
                }
                $row[] = $action;
            }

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

    // Q5 - Task: Status - Edit: Personnel; a Personnel user changes the status of a task given to them.
    private function can_change_status($task)
    {
        return $task && rule_can_change('Personnel') && (int) $task->t_s_id === (int) $this->session->userdata('user_id');
    }

    // Lock - Task: "All data must be pinned" - Task, Frequency, Date I and Personnel are required on add / edit.
    private function require_task_fields()
    {
        foreach(array('t_name' => 'Task', 'frequency' => 'Frequency', 't_start_dt' => 'Date I', 't_s_id' => 'Personnel') as $field => $label)
        {
            if(trim((string) $this->input->post($field)) === '')
            {
                deny_json($label.' is required.');
            }
        }
        if(!DateTime::createFromFormat('d M, Y', (string) $this->input->post('t_start_dt')))
        {
            deny_json('Date I is not valid.');
        }
    }

    public function ajax_add()
    {
        // Q5 - Task: Add - Task, Date I, Personnel: Administrator (Status starts Pending, Verified No, Date II is set on verification).
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can add a task.');
        }
        $this->require_task_fields();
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

    // Q5 - Task: Edit - Task, Frequency, Date I, Personnel: Administrator.
    public function ajax_edit($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can edit a task.');
        }
        $task = $this->category->get_by_id((int) $id);
        if(!$task)
        {
            deny_json('Task not found.');
        }
        echo json_encode(array(
            't_id' => $task->t_id,
            't_s_id' => $task->t_s_id,
            't_name' => $task->t_name,
            'frequency' => $task->frequency,
            't_start_dt' => date("d M, Y", strtotime($task->t_start_dt)),
        ));
    }

    public function ajax_update()
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can edit a task.');
        }
        date_default_timezone_set('Asia/Calcutta');
        $t_id = (int) $this->input->post('t_id');
        $task = $this->category->get_by_id($t_id);
        if(!$task)
        {
            deny_json('Task not found.');
        }
        $this->require_task_fields();
        // Date II (Application [Task: Verified]), Status and Verified are not taken from the form.
        $data = array(
            't_s_id' => $this->input->post('t_s_id'),
            't_name' => ucwords(strtolower($this->input->post('t_name'))),
            'frequency' => $this->input->post('frequency'),
            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),
        );
        $start = DateTime::createFromFormat('d M, Y', (string) $this->input->post('t_start_dt'));
        if($start) $data['t_start_dt'] = $start->format('Y-m-d');
        $this->category->update(array('t_id' => $t_id), $data);
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        echo json_encode($response);
        die;
    }

    // Status -> Complete (Q5 - Task: Edit Personnel, own task).
    public function status_pending($id)
    {
        $task = $this->category->get_by_id((int) $id);
        if(!$this->can_change_status($task))
        {
            deny_json('You are not allowed to change the status of this task.');
        }
        $this->db->where('t_id', (int) $id)->update(TBL_TASK, array('status' => 'Complete'));
        die(json_encode(array("sucess")));
    }

    // Status -> Pending (Q5 - Task: Edit Personnel, own task).
    public function status_complete($id)
    {
        $task = $this->category->get_by_id((int) $id);
        if(!$this->can_change_status($task))
        {
            deny_json('You are not allowed to change the status of this task.');
        }
        $this->db->where('t_id', (int) $id)->update(TBL_TASK, array('status' => 'Pending'));
        die(json_encode(array("sucess")));
    }

    // Verified: Administrator; Date II - Application [Task: Verified] (set to the verification day).
    public function t_verified_yes($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can verify a task.');
        }
        $this->db->where('t_id', (int) $id)->update(TBL_TASK, array('verified' => 'Yes', 't_end_dt' => date("Y-m-d")));
        die(json_encode(array("sucess")));
    }

    // Delete: Administrator (Q5 - Task).
    public function ajax_delete($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can delete a task.');
        }
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id((int) $id);
        echo json_encode($response);
        die;
    }
 

	 
}
