<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Credit_Master extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Credit_Master_Model');
        $this->load->model('Credit_Master_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("credit-master");
        $data['controller'] = base_url('credit-master');
        $data['page_title'] = "Credit - Q Circle";
        $data['heading'] = "Credit";
        $data['button_title'] = "Add New";
        // $data["product_array"] = $this->Common->product_array(1, 'array'); 
        $data["vertical_array"] = $this->Common->vertical_array(1, 'array'); 
        $data['main_content'] = 'Masters/credit-master';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        foreach ($list as $category) {
            $row = array();
            $row[] = html_escape($category->s_name);
            $row[] = html_escape($category->s_code);
            $row[] = html_escape($category->v_name);
            $row[] = html_escape($category->cm_amount);
            $row[] = html_escape($category->cm_p_mode);
            $row[] = date("d-m-Y", strtotime($category->add_date));

            // Credit: employees Q2_CREDIT_TEAM add / edit; they and the Administrator see it (Q2 - Credit).
            if(is_credit_team() || is_admin_user())
            {
                if($category->cm_credit_id == NULL && !is_credit_team())
                    $row[] = '<span class="badge badge-secondary">No</span>';
                elseif($category->cm_credit_id == NULL)
                     $row[] = '<div class="">
                        <div class="square-switch ">
                            <input type="checkbox" id="square-switch2'.$category->cm_id.'" switch="bool" onclick="credit_by('."'".$category->cm_id."'".')"/>
                            <label for="square-switch2'.$category->cm_id.'" data-off-label="No"></label>
                        </div>
                    </div>';
                else
                    $row[] = html_escape($category->credit_by)."<br/>".date("d-m-Y", strtotime($category->cm_credit_date_time));
            }

            // Verification: Administrator only (Q2 - Credit).
            if(is_admin_user())
            {
                if($category->verified == 'Yes')
                    $row[] = '<div class="">
                    <div class="square-switch disable_div">
                        <input type="checkbox" id="square-switch1'.$category->cm_id.'" switch="bool" checked />
                        <label for="square-switch1'.$category->cm_id.'" data-on-label="Yes"></label>
                    </div>
                </div>';
                elseif($category->cm_credit_id == NULL)
                    // Lock - Credit step 3: Verification only after Credit.
                    $row[] = '<div class="" title="Verification is possible only after Credit.">
                    <div class="square-switch disable_div">
                        <input type="checkbox" id="square-switch1'.$category->cm_id.'" switch="bool" disabled />
                        <label for="square-switch1'.$category->cm_id.'" data-off-label="No"></label>
                    </div>
                </div>';
                else
                 $row[] = '<div class="">
                    <div class="square-switch ">
                        <input type="checkbox" id="square-switch1'.$category->cm_id.'" switch="bool" onclick="verified_yes('."'".$category->cm_id."'".')"/>
                        <label for="square-switch1'.$category->cm_id.'" data-off-label="No"></label>
                    </div>
                </div>';
            }

            // Action: Edit (owner until verified, Administrator any), Delete (Administrator only).
            $action = '';
            if(can_edit_credit($category))
            {
                $action .= '<a href="javascript:void(0);" onclick="edit_data('."'".$category->cm_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a> ';
            }
            if(is_admin_user())
            {
                $action .= '<a class="delete_btn" data-id="'.$category->cm_id.'"><i class="bx bx-trash"></i></a>';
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

    // Lock - Credit step 1: all data except Credit and Verification - Product, Amount and Mode are required.
    // Returns the first missing field, or '' when step 1 is complete (from the form or from a saved credit row).
    private function missing_step_1($values)
    {
        foreach(array('cm_p_id' => 'Product', 'cm_amount' => 'Amount', 'cm_p_mode' => 'Mode') as $field => $label)
        {
            if(!isset($values[$field]) || trim((string) $values[$field]) === '')
            {
                return $label;
            }
        }
        return '';
    }

    public function ajax_add()
    {        
        date_default_timezone_set('Asia/Calcutta');
        $missing = $this->missing_step_1($this->input->post(array('cm_p_id', 'cm_amount', 'cm_p_mode')));
        if($missing !== '')
        {
            echo json_encode(array("status" => "not", "heading" => "Not Add", "message" => $missing." is required."));
            die;
        }
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
        // $t_start_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_start_dt'))->format($formatOutput);
        // $t_end_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_end_dt'))->format($formatOutput);

        $data = array(
            'cm_p_id' => $this->input->post('cm_p_id'),  
            'cm_amount' => $this->input->post('cm_amount'),  
            'cm_p_mode' => $this->input->post('cm_p_mode'),   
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

    // Product, Amount, Mode of one credit for the Edit form (Q2 - Credit: owner until verified, Administrator any).
    public function ajax_edit($id)
    {
        $credit = $this->category->get_by_id((int) $id);
        if(!can_edit_credit($credit))
        {
            $this->output->set_status_header(403);
            echo json_encode(array("status" => "not", "message" => "You are not allowed to edit this credit."));
            die;
        }
        echo json_encode(array(
            'cm_id' => $credit->cm_id,
            'cm_p_id' => $credit->cm_p_id,
            'cm_amount' => $credit->cm_amount,
            'cm_p_mode' => $credit->cm_p_mode,
        ));
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        $cm_id = (int) $this->input->post('cm_id');
        $credit = $this->category->get_by_id($cm_id);
        if(!can_edit_credit($credit))
        {
            echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => "You are not allowed to edit this credit."));
            die;
        }
        $missing = $this->missing_step_1($this->input->post(array('cm_p_id', 'cm_amount', 'cm_p_mode')));
        if($missing !== '')
        {
            echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => $missing." is required."));
            die;
        }
        // Identification and Name stay the user who added the credit (Edit: Application); only Product, Amount, Mode change.
        $data = array(
            'cm_p_id' => $this->input->post('cm_p_id'),
            'cm_amount' => $this->input->post('cm_amount'),
            'cm_p_mode' => $this->input->post('cm_p_mode'),
            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('cm_id' => $cm_id), $data);
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        echo json_encode($response);
        die;
    }


    // Verification: Administrator only (Q2 - Credit).
    public function verified_yes($id)
    {
        if(!is_admin_user())
        {
            $this->output->set_status_header(403);
            die(json_encode(array("not allowed")));
        }
        // Lock - Credit step 3: Verification only after Credit (cm_credit_id is set).
        $credit = $this->category->get_by_id((int) $id);
        if(!$credit)
        {
            deny_json('Credit not found.');
        }
        if($credit->cm_credit_id == NULL)
        {
            deny_json('Verification is possible only after Credit.');
        }
        $this->db->where('cm_id', (int) $id)->where('cm_credit_id IS NOT NULL', NULL, FALSE)
            ->update(TBL_CREDIT, array('verified' => 'Yes', 'verified_date' => date("Y-m-d")));
        die(json_encode(array("sucess")));
    }


    // Credit: employees Q2_CREDIT_TEAM only; a credit is marked once (Q2 - Credit).
    public function credit_by($id)
    {
        if(!is_credit_team())
        {
            $this->output->set_status_header(403);
            die(json_encode(array("not allowed")));
        }
        // Lock - Credit step 2: Credit only after step 1 (Product, Amount, Mode) is complete.
        $credit = $this->category->get_by_id((int) $id);
        if(!$credit)
        {
            deny_json('Credit not found.');
        }
        $missing = $this->missing_step_1((array) $credit);
        if($missing !== '')
        {
            deny_json('Credit is possible only after '.$missing.' is filled.');
        }
        date_default_timezone_set('Asia/Calcutta');
        $this->db->where('cm_id', (int) $id)->where('cm_credit_id IS NULL', NULL, FALSE)
            ->update(TBL_CREDIT, array('cm_credit_id' => $this->session->userdata('user_id'), 'cm_credit_date_time' => date("Y-m-d H:i:s")));
        die(json_encode(array("sucess")));
    }

    // Delete: Administrator only (Q2 - Credit).
    public function ajax_delete($id)
    {
        if(!is_admin_user())
        {
            echo json_encode(array("status" => "not", "tbl_name" => "", "message" => "Only the Administrator can delete a credit."));
            die;
        }
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id((int) $id);
        echo json_encode($response);
        die;
    }
 

	 
}
