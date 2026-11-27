<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Leave_Master extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Leave_Master_Model');
        $this->load->model('Leave_Master_Model','category'); 
        // Q4 - Leave: Personnel and Doctor (and the Administrator, who sets the warnings).
        if(!can_access_leave())
        {
            show_error('You are not allowed to open Leave.', 403, 'Access denied');
        }
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("leave-master");
        $data['controller'] = base_url('leave-master');
        $data['page_title'] = "Leave - Q Circle";
        $data['heading'] = "Leave";
        $data['button_title'] = "Add New";
        $data["stakeholder_array"] = $this->Common->stakeholder_array(1, 'array'); 
        $data['main_content'] = 'Masters/leave-master';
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
            $row[] = date("d-m-Y", strtotime($category->l_dt));
            $row[] = html_escape($category->s_name);
            // $row[] = $category->l_substitute_id;
            // $row[] = $category->l_warning_1;
            // $row[] = $category->l_warning_2;
            // $row[] = $category->l_warning_3; 
            
            $url = base_url(); 
            $div_status_sub = "";
            // $div_status_actoin = "";
            $div_w1_status = "";
            $div_w2_status = "";
            $div_w3_status = "";
            $l_substitute_details = "";
            $user_id = $this->session->userdata('user_id');
            $u_type = $this->session->userdata('u_type'); 
            
            $current_date = strtotime(date("Y-m-d"));
            $leave_date = strtotime('0 day', strtotime($category->l_dt));

            if($category->l_substitute_id != null)
            {
                $l_substitute_id = $category->l_substitute_id;
                $l_substitute_details = $this->db->query("SELECT s_id, s_name from ". TBL_STAKEHOLDER ." where s_id='$l_substitute_id'")->row()->s_name; 
            }

            if($category->add_uid != $user_id && $category->l_substitute_status == 'Not Coming' && $leave_date > $current_date)
            {
                $div_status_sub = "enable_div";                
            }
            else
            {
                $div_status_sub = "disable_div";
            } 
            // $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->l_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a><a class="delete_btn" data-id="'.$category->l_id.'"><i class="bx bx-trash"></i></a>';

            if($category->l_substitute_status == 'Coming')   
                $row[] = '<div class=" '.$div_status_sub.'"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch'.$category->l_id.'" switch="bool" checked/>
                    <label for="square-switch'.$category->l_id.'" class="l_substitute_coming" data-on-label="Coming"></label><span>
                '.html_escape($l_substitute_details)."</span></div>";   
            else 
            $row[] = '<div class=" '.$div_status_sub.'"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch'.$category->l_id.'" switch="bool" onclick="l_substitute('."'".$category->l_id."'".')"/>
                    <label for="square-switch'.$category->l_id.'" class="l_substitute_not_coming" data-off-label="Not Coming"></label>
                </div>
            </div>';
            

            if($u_type == "Admin" && $category->l_warning_1 == 'No' && $leave_date > $current_date)
            {
                $div_w1_status = "enable_div";                
            } 
            else
            {
                $div_w1_status = "disable_div";
            }

            if($u_type == "Admin" && $category->l_warning_2 == 'No' && $category->l_warning_1 == 'Yes' && $leave_date > $current_date)
            {
                $div_w2_status = "enable_div";                
            } 
            else
            {
                $div_w2_status = "disable_div";
            }

            if($u_type == "Admin" && $category->l_warning_3 == 'No' && $category->l_warning_2 == 'Yes' && $leave_date > $current_date)
            {
                $div_w3_status = "enable_div";                
            } 
            else
            {
                $div_w3_status = "disable_div";
            }

            if($category->l_warning_1 == 'Yes')   
                $row[] = '<div class=" '.$div_w1_status.'"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->l_id.'" switch="bool" checked onclick="l_warning_1_deactive('."'".$category->l_id."'".')"/>
                    <label for="square-switch1'.$category->l_id.'" data-on-label="Yes"></label>
                </div>
            </div>';   
            else 
            $row[] = '<div class=" '.$div_w1_status.'"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->l_id.'" switch="bool" onclick="l_warning_1_active('."'".$category->l_id."'".')"/>
                    <label for="square-switch1'.$category->l_id.'" data-off-label="No"></label>
                </div>
            </div>';

            if($category->l_warning_2 == 'Yes')   
                $row[] = '<div class=" '.$div_w2_status.'"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch2'.$category->l_id.'" switch="bool" checked onclick="l_warning_2_deactive('."'".$category->l_id."'".')"/>
                    <label for="square-switch2'.$category->l_id.'" data-on-label="Yes"></label>
                </div>
            </div>';   
            else 
            $row[] = '<div class="'.$div_w2_status.'"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch2'.$category->l_id.'" switch="bool" onclick="l_warning_2_active('."'".$category->l_id."'".')"/>
                    <label for="square-switch2'.$category->l_id.'" data-off-label="No"></label>
                </div>
            </div>';

            if($category->l_warning_3 == 'Yes')   
                $row[] = '<div class=" '.$div_w3_status.'"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch3'.$category->l_id.'" switch="bool" checked onclick="l_warning_3_deactive('."'".$category->l_id."'".')"/>
                    <label for="square-switch3'.$category->l_id.'" data-on-label="Yes"></label>
                </div>
            </div>';   
            else 
            $row[] = '<div class=" '.$div_w3_status.'"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch3'.$category->l_id.'" switch="bool" onclick="l_warning_3_active('."'".$category->l_id."'".')"/>
                    <label for="square-switch3'.$category->l_id.'" data-off-label="No"></label>
                </div>
            </div>'; 

            
            // Edit Date / Delete: Personnel or Doctor, own upcoming leave (Q4 - Leave).
            $action = '';
            if (can_change_own_leave($category))
            {
                $action .= '<a href="javascript:void(0);" onclick="edit_data('."'".$category->l_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a> ';
                $action .= '<a class="delete_btn" data-id="'.$category->l_id.'"><i class="bx bx-trash"></i></a>';
            }
            $row[] = $action;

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
        $l_dt = DateTime::createFromFormat($formatInput, $this->input->post('l_dt'))->format($formatOutput);

        $l_s_id = $this->session->userdata('user_id');
        $l_warning_1 = "No";
        $l_warning_2 = "No";
        $l_warning_3 = "No";
        $current_date = strtotime(date("Y-m-d"));
        $leave_date = strtotime('0 day', strtotime($l_dt));
        if ($leave_date > $current_date)
        { 
            $doc_profile = "select l_id, l_s_id, l_warning_1, l_warning_2, l_warning_3, status from ". TBL_LEAVE ." where l_s_id='$l_s_id' and status='1' and (l_warning_1='Yes' OR l_warning_2='Yes' OR l_warning_3='Yes') order by l_id desc limit 1"; 
            $res_doc_profile = $this->db->query($doc_profile);
            foreach ($res_doc_profile->result_array() as $doc_profile_row)
            {
                $l_warning_1 = $doc_profile_row['l_warning_1'];
                $l_warning_2 = $doc_profile_row['l_warning_2'];
                $l_warning_3 = $doc_profile_row['l_warning_3'];
            }

            $data = array(
                'l_s_id' => $l_s_id,  
                'l_substitute_status' => "Not Coming",  
                'l_dt' => $l_dt,
                'l_warning_1' => $l_warning_1,
                'l_warning_2' => $l_warning_2,
                'l_warning_3' => $l_warning_3,
                'add_uid' => $this->session->userdata('user_id'),
                'add_date' => date("Y-m-d H:i:s"),
                'date' => date("Y-m-d"),
                'time' => date("H:i:s"), 
            );
            $insert = $this->category->save($data);         
            $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully."); 
        }
        else
        {
            $response = array("status" => "alert", "heading" => "Not Add", "message" => "Same day leave not allowed.");
        }  

        
        echo json_encode($response);
        die;
    }

    public function ajax_edit($id)
    {
        $data['l_data'] = $this->category->get_by_id((int) $id);
        if(!can_change_own_leave($data['l_data']))
        {
            $this->output->set_status_header(403);
            echo json_encode(array("status" => "not", "message" => "You can only edit your own upcoming leave."));
            die;
        }
        if(!empty($data['l_data']->l_dt))  { $l_dt = date("d M, Y", strtotime($data['l_data']->l_dt));  }
        $data['l_id'] =  $data['l_data']->l_id;
        $data['l_dt'] =  $l_dt;
        echo json_encode($data);
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $l_dt = DateTime::createFromFormat($formatInput, $this->input->post('l_dt'))->format($formatOutput);

        // Edit Date: Personnel or Doctor, own upcoming leave (Q4 - Leave).
        $leave = $this->category->get_by_id((int) $this->input->post('l_id'));
        if(!can_change_own_leave($leave))
        {
            echo json_encode(array("status" => "alert", "heading" => "Not Update", "message" => "You can only edit your own upcoming leave."));
            die;
        }
        
        $current_date = strtotime(date("Y-m-d"));
        $leave_date = strtotime('0 day', strtotime($l_dt));
        if ($leave_date > $current_date)
        {  
            

            $data = array(
                'l_substitute_status' => "Not Coming",  
                'l_dt' => $l_dt,
                'update_uid' => $this->session->userdata('user_id'),
                'update_date' => date("Y-m-d H:i:s"),  
            );
            $this->category->update(array('l_id' => (int) $leave->l_id), $data); 
            $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        }
        else
        {
            $response = array("status" => "alert", "heading" => "Not Add", "message" => "Same day leave not allowed.");
        }
        echo json_encode($response);
        die;        
    }

    public function l_substitute($id)
    {
        $user_id = $this->session->userdata('user_id');
        $data = array();
        // Substitute: another user, on an upcoming leave that has no substitute yet (Q4 - Leave).
        $leave = $this->category->get_by_id((int) $id);
        if(!$leave || (int) $leave->add_uid === (int) $user_id || $leave->l_substitute_status !== 'Not Coming' || !is_upcoming_leave($leave))
        {
            $this->output->set_status_header(403);
            die(json_encode(array("not allowed")));
        }
        $this->db->where('l_id', (int) $id)->update(TBL_LEAVE, array('l_substitute_status' => 'Coming', 'l_substitute_id' => $user_id));
        $data[] = "sucess";
        die(json_encode($data));
    }
 
    public function l_warning_1_active($id)
    {
        // Warning I: Administrator only (Q4 - Leave).
        if(!is_admin_user())
        {
            $this->output->set_status_header(403);
            die(json_encode(array("not allowed")));
        }
        $data = array();
        $this->db->where('l_id', (int) $id)->update(TBL_LEAVE, array('l_warning_1' => 'Yes'));
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function l_warning_1_deactive($id)
    {
        // Warning I: Administrator only (Q4 - Leave).
        if(!is_admin_user())
        {
            $this->output->set_status_header(403);
            die(json_encode(array("not allowed")));
        }
        $data = array();
        $this->db->where('l_id', (int) $id)->update(TBL_LEAVE, array('l_warning_1' => 'No'));
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function l_warning_2_active($id)
    {
        // Warning II: Administrator only (Q4 - Leave).
        if(!is_admin_user())
        {
            $this->output->set_status_header(403);
            die(json_encode(array("not allowed")));
        }
        $data = array();
        $this->db->where('l_id', (int) $id)->update(TBL_LEAVE, array('l_warning_2' => 'Yes'));
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function l_warning_2_deactive($id)
    {
        // Warning II: Administrator only (Q4 - Leave).
        if(!is_admin_user())
        {
            $this->output->set_status_header(403);
            die(json_encode(array("not allowed")));
        }
        $data = array();
        $this->db->where('l_id', (int) $id)->update(TBL_LEAVE, array('l_warning_2' => 'No'));
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function l_warning_3_active($id)
    {
        // Warning III: Administrator only (Q4 - Leave).
        if(!is_admin_user())
        {
            $this->output->set_status_header(403);
            die(json_encode(array("not allowed")));
        }
        $data = array();
        $this->db->where('l_id', (int) $id)->update(TBL_LEAVE, array('l_warning_3' => 'Yes'));
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function l_warning_3_deactive($id)
    {
        // Warning III: Administrator only (Q4 - Leave).
        if(!is_admin_user())
        {
            $this->output->set_status_header(403);
            die(json_encode(array("not allowed")));
        }
        $data = array();
        $this->db->where('l_id', (int) $id)->update(TBL_LEAVE, array('l_warning_3' => 'No'));
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function ajax_delete($id)
    {     
        // Delete: Personnel or Doctor, own upcoming leave (Q4 - Leave).
        if(!can_change_own_leave($this->category->get_by_id((int) $id)))
        {
            echo json_encode(array("status" => "not", "tbl_name" => "", "message" => "You can only delete your own upcoming leave."));
            die;
        }
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id((int) $id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
