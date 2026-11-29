<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_I extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Expense_I_Model');
        $this->load->model('Expense_I_Model','category');
        // Q9 - Expense I: every field is viewed by "6 - 7" (and the Administrator).
        if(!rule_can_view('6 - 7'))
        {
            show_error('You are not allowed to open Expense I.', 403, 'Access denied');
        }
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("expense-i");
        $data['controller'] = base_url('expense-i');
        $data['page_title'] = "Expense I - Q Circle";
        $data['heading'] = "Expense I";
        $data['button_title'] = "Add New";
        $data["vertical_array"] = $this->Common->vertical_array(1, 'array'); 
        $data["exp_head_array"] = $this->Common->exp_head_array(1, 'array'); 
        $data["supplier_array"] = $this->Common->supplier_array(1, 'array');
        // Q9 - Expense I: Vertical ... Amount Add / Edit: 7, Verification Add / Edit: 6, Paid and Delete: Administrator.
        $data['can_edit_record'] = rule_can_change('7 - Administrator');
        $data['can_edit_verification'] = rule_can_change('6 - Administrator');
        $data['can_delete'] = rule_can_change('Administrator');
        $data['main_content'] = 'Masters/expense-i';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            // $row[] = date("d-m-Y", strtotime($category->add_date));   

            $em1_id = (int) $category->em1_id;
            // Q9 - Expense I: Date ... Paid - View: 6 - 7 (checked in the constructor).
            $row[] = '<a type="button" data-id="'.$em1_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.date("d-m-Y", strtotime($category->add_date)).'</a> ';
            $row[] = html_escape($category->v_name);
            $row[] = html_escape($category->eh_name);
            $row[] = html_escape($category->esh_name);
            // $row[] = $category->em1_p_mode;
            $row[] = html_escape($category->s_name);
            if(!empty($category->em1_bill))
            {
                $row[] = '<a target="_blank" href="assets/docs/'.html_escape($category->em1_bill).'">View</a>';
            }
            else
            {
                $row[] = '---';
            }

            $row[] = html_escape($category->em1_amount);
            $row[] = html_escape($category->em1_verification);
            // Paid - Add / Edit: Administrator (switch); others see the value.
            if(!rule_can_change('Administrator'))
                $row[] = html_escape($category->em1_paid);
            elseif($category->em1_paid == 'Yes')
                $row[] = '<div class=" disable_div">
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$em1_id.'" switch="bool" checked onclick="l_warning_1_deactive('."'".$em1_id."'".')"/>
                    <label for="square-switch1'.$em1_id.'" data-on-label="Yes"></label>
                </div>
            </div>';
            elseif($category->em1_verification !== 'Yes')
            // Lock - Expense I step 3: Paid only after Verification.
            $row[] = '<div class=" disable_div" title="Paid is possible only after Verification.">
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$em1_id.'" switch="bool" disabled />
                    <label for="square-switch1'.$em1_id.'" data-off-label="No"></label>
                </div>
            </div>';
            else
            $row[] = '<div class=" ">
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$em1_id.'" switch="bool" onclick="paid('."'".$em1_id."'".')"/>
                    <label for="square-switch1'.$em1_id.'" data-off-label="No"></label>
                </div>
            </div>';
            // Last column: Edit (7: record fields, 6: Verification), Delete - View / Edit: Administrator.
            if(rule_can_change('7 - Administrator') || rule_can_change('6 - Administrator') || rule_can_change('Administrator'))
            {
                $action = '';
                if(rule_can_change('7 - Administrator') || rule_can_change('6 - Administrator'))
                {
                    $action .= '<a href="javascript:void(0);" onclick="edit_data('."'".$em1_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a> ';
                }
                if(rule_can_change('Administrator'))
                {
                    $action .= '<a class="delete_btn" data-id="'.$em1_id.'"><i class="bx bx-trash"></i></a>';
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

    public function getProduct()
    {
        $products = array();
        $em1_p_id = $this->input->post('em1_p_id'); 
        if($em1_p_id){
            $con['conditions'] = array('v_id'=>$em1_p_id);
            $products = $this->category->getProduct($con);
        }
        
        echo json_encode($products); 
    }

    public function getSubHead()
    {
        $sub_head = array();
        $em1_eh_id = $this->input->post('em1_eh_id'); 
        if($em1_eh_id){
            $con['conditions'] = array('eh_id'=>$em1_eh_id);
            $sub_head = $this->category->getSubHead($con);
        }
        
        echo json_encode($sub_head); 
    }

    public function get_data($id)
    { 
        $data['t_data'] = $this->category->get_product_data($id);  
        $data['em1_rate'] =  $data['t_data']->p_price; 
        $data['em1_gst'] =  $data['t_data']->p_gst; 
        echo json_encode($data);
    }

    // Lock - Expense I step 1: all data except Paid and Verification must be pinned.
    private function step_1_fields()
    {
        return array('em1_p_id' => 'Vertical', 'em1_eh_id' => 'Head I', 'em1_esh_id' => 'Head II', 'em1_s_id' => 'Supplier',
            'em1_sp_id' => 'Product', 'em1_rate' => 'Rate', 'em1_qty' => 'Quantity', 'em1_amount' => 'Amount',
            'em1_p_mode' => 'Mode', 'em1_exp_date' => 'Expiry', 'em1_bill' => 'Bill');
    }

    // First step-1 field that is empty in $values (form post or saved row), or '' when step 1 is complete.
    private function missing_step_1($values, $skip = array())
    {
        foreach($this->step_1_fields() as $field => $label)
        {
            if(in_array($field, $skip, TRUE)) continue;
            if(!isset($values[$field]) || trim((string) $values[$field]) === '')
            {
                return $label;
            }
        }
        return '';
    }

    // Step-1 values posted by the form (Bill is a file, checked separately).
    private function posted_step_1()
    {
        $values = array();
        foreach(array_keys($this->step_1_fields()) as $field)
        {
            if($field !== 'em1_bill') $values[$field] = $this->input->post($field);
        }
        if(!DateTime::createFromFormat('d M, Y', (string) $values['em1_exp_date'])) $values['em1_exp_date'] = '';
        return $values;
    }

    private function has_bill_file()
    {
        return !empty($_FILES['em1_bill']['name']) && count(array_filter((array) $_FILES['em1_bill']['name'])) > 0;
    }

    public function ajax_add()
    {
        // Q9 - Expense I: Vertical, Head I, Mode, Supplier, Bill, Product, Expiry, Quantity, Rate, Amount - Add: 7.
        if(!rule_can_change('7 - Administrator'))
        {
            deny_json('Only employee 0007 can add Expense I.');
        }
        $missing = $this->missing_step_1($this->posted_step_1(), array('em1_bill'));
        if($missing !== '')
        {
            deny_json($missing.' is required.');
        }
        if(!$this->has_bill_file())
        {
            deny_json('Bill is required.');
        }
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
        $em1_exp_date = DateTime::createFromFormat($formatInput, $this->input->post('em1_exp_date'))->format($formatOutput);

        $em1_bill = $this->upload_bill();
        if($em1_bill == '')
        {
            deny_json('Bill could not be uploaded.');
        }

        $data = array(
            'em1_p_id' => $this->input->post('em1_p_id'),  
            'em1_eh_id' => $this->input->post('em1_eh_id'),  
            'em1_esh_id' => $this->input->post('em1_esh_id'),  
            'em1_p_mode' => $this->input->post('em1_p_mode'),   
            'em1_s_id' => $this->input->post('em1_s_id'),   
            'em1_bill' => $em1_bill,   
            'em1_sp_id' => $this->input->post('em1_sp_id'),     
            'em1_exp_date' => $em1_exp_date,     
            'em1_order' => $this->input->post('em1_order'),     
            'em1_qty' => $this->input->post('em1_qty'),     
            'em1_rate' => $this->input->post('em1_rate'),     
            'em1_gst' => $this->input->post('em1_gst'),     
            'em1_amount' => $this->input->post('em1_amount'),     
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"),
        );
        // Verification - Add: 6 (otherwise the table default "No").
        if(rule_can_change('6 - Administrator') && in_array($this->input->post('em1_verification'), array('Yes', 'No'), TRUE))
        {
            $data['em1_verification'] = $this->input->post('em1_verification');
        }
        $insert = $this->category->save($data);
        $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully.");
        echo json_encode($response);
        die;
    }

    // Q9 - Expense I: values for the Edit form (7: Vertical ... Amount, 6: Verification).
    public function ajax_edit($id)
    {
        if(!rule_can_change('7 - Administrator') && !rule_can_change('6 - Administrator'))
        {
            deny_json('You are not allowed to edit Expense I.');
        }
        $row = $this->category->get_by_id((int) $id);
        if(!$row)
        {
            deny_json('Record not found.');
        }
        $products = $this->category->getProduct(array('conditions' => array('v_id' => $row->em1_p_id)));
        $sub_heads = $this->category->getSubHead(array('conditions' => array('eh_id' => $row->em1_eh_id)));
        echo json_encode(array(
            'em1_id' => $row->em1_id,
            'em1_p_id' => $row->em1_p_id,
            'em1_eh_id' => $row->em1_eh_id,
            'em1_esh_id' => $row->em1_esh_id,
            'em1_p_mode' => $row->em1_p_mode,
            'em1_s_id' => $row->em1_s_id,
            'em1_bill' => $row->em1_bill,
            'em1_sp_id' => $row->em1_sp_id,
            'em1_exp_date' => date('d M, Y', strtotime($row->em1_exp_date)),
            'em1_order' => $row->em1_order,
            'em1_qty' => $row->em1_qty,
            'em1_rate' => $row->em1_rate,
            'em1_gst' => $row->em1_gst,
            'em1_amount' => $row->em1_amount,
            'em1_verification' => $row->em1_verification,
            'products' => $products ? $products : array(),
            'sub_heads' => $sub_heads ? $sub_heads : array(),
        ));
        die;
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        if(!rule_can_change('7 - Administrator') && !rule_can_change('6 - Administrator'))
        {
            deny_json('You are not allowed to edit Expense I.');
        }
        $em1_id = (int) $this->input->post('em1_id');
        $row = $this->category->get_by_id($em1_id);
        if(!$row)
        {
            deny_json('Record not found.');
        }
        // Date - Edit: Application (never changed); Paid - Edit: Administrator (paid switch only).
        $data = array();
        // Lock - Expense I step 1: employee 7 must fill every step-1 field (Bill: a saved Bill or a new file).
        if(rule_can_change('7 - Administrator'))
        {
            $missing = $this->missing_step_1($this->posted_step_1(), array('em1_bill'));
            if($missing === '' && trim((string) $row->em1_bill) === '' && !$this->has_bill_file())
            {
                $missing = 'Bill';
            }
            if($missing !== '')
            {
                deny_json($missing.' is required.');
            }
        }
        // Lock - Expense I step 2: Verification is required for employee 6, and only after step 1 is complete.
        if(rule_can_change('6 - Administrator'))
        {
            if(!in_array($this->input->post('em1_verification'), array('Yes', 'No'), TRUE))
            {
                deny_json('Verification is required.');
            }
            $saved = (array) $row;
            if(rule_can_change('7 - Administrator'))
            {
                $saved = array_merge($saved, $this->posted_step_1());
                if($this->has_bill_file()) $saved['em1_bill'] = 'new';
            }
            $missing = $this->missing_step_1($saved);
            if($missing !== '')
            {
                deny_json('Verification is possible only after all data is filled ('.$missing.' is missing).');
            }
        }
        // Vertical, Head I, Head II, Mode, Supplier, Bill, Product, Expiry, Quantity, Rate, Amount - Edit: 7.
        if(rule_can_change('7 - Administrator'))
        {
            $data['em1_p_id'] = $this->input->post('em1_p_id');
            $data['em1_eh_id'] = $this->input->post('em1_eh_id');
            $data['em1_esh_id'] = $this->input->post('em1_esh_id');
            $data['em1_p_mode'] = $this->input->post('em1_p_mode');
            $data['em1_s_id'] = $this->input->post('em1_s_id');
            $data['em1_sp_id'] = $this->input->post('em1_sp_id');
            $data['em1_order'] = $this->input->post('em1_order');
            $data['em1_qty'] = $this->input->post('em1_qty');
            $data['em1_rate'] = $this->input->post('em1_rate');
            $data['em1_gst'] = $this->input->post('em1_gst');
            $data['em1_amount'] = $this->input->post('em1_amount');
            $exp_date = DateTime::createFromFormat('d M, Y', (string) $this->input->post('em1_exp_date'));
            if($exp_date)
            {
                $data['em1_exp_date'] = $exp_date->format('Y-m-d');
            }
            // Bill: a new file replaces the old one; no file keeps the old one.
            $em1_bill = $this->upload_bill();
            if($em1_bill != '')
            {
                $data['em1_bill'] = $em1_bill;
            }
        }
        // Verification - Edit: 6.
        if(rule_can_change('6 - Administrator') && in_array($this->input->post('em1_verification'), array('Yes', 'No'), TRUE))
        {
            $data['em1_verification'] = $this->input->post('em1_verification');
        }
        $data['update_uid'] = $this->session->userdata('user_id');
        $data['update_date'] = date("Y-m-d H:i:s");
        $this->category->update(array('em1_id' => $em1_id), $data);
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        echo json_encode($response);
        die;
    }

    // Uploads the Bill file(s) of the form; returns the stored file name or "".
    private function upload_bill()
    {
        $this->load->library('upload');
        $em1_bill = "";
        if(!empty($_FILES['em1_bill']['name']) && count(array_filter($_FILES['em1_bill']['name'])) > 0)
        {
            for($i = 0; $i < count($_FILES['em1_bill']['name']); $i++)
            {
                $_FILES['file1']['name']     = $_FILES['em1_bill']['name'][$i];
                $_FILES['file1']['type']     = $_FILES['em1_bill']['type'][$i];
                $_FILES['file1']['tmp_name'] = $_FILES['em1_bill']['tmp_name'][$i];
                $_FILES['file1']['error']     = $_FILES['em1_bill']['error'][$i];
                $_FILES['file1']['size']     = $_FILES['em1_bill']['size'][$i];

                $this->upload->initialize($this->set_upload_options());
                if($this->upload->do_upload('file1'))
                {
                    $em1_bill_Data = $this->upload->data();
                    $em1_bill = $em1_bill_Data['file_name'];
                }
            }
        }
        return $em1_bill;
    }

    private function set_upload_options()
    {   
        $config = array();
        $config['upload_path'] = DOC_PATH; 
        $config['allowed_types'] = 'jpeg|jpg|png|pdf|pptx';
        $config['max_width'] = 0;
        $config['max_height'] = 0;
        $config['max_size'] = '20000';
        $config['encrypt_name'] = TRUE; 
        return $config;
    }

    // Q9 - Expense I: Paid - Add / Edit: Administrator.
    public function paid($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can mark Expense I as paid.');
        }
        // Lock - Expense I step 3: Paid only after Verification = Yes.
        $row = $this->category->get_by_id((int) $id);
        if(!$row)
        {
            deny_json('Record not found.');
        }
        if($row->em1_verification !== 'Yes')
        {
            deny_json('Paid is possible only after Verification.');
        }
        date_default_timezone_set('Asia/Calcutta');
        $update_date = date("Y-m-d H:i:s");
        $user_id = $this->session->userdata('user_id');
        $this->db->where('em1_id', (int) $id)->where('em1_verification', 'Yes')->update(TBL_EXPENSE_1, array('em1_paid' => 'Yes', 'update_uid' => $user_id, 'update_date' => $update_date));

        $response = array("status" => "ok", "heading" => "Update.", "message" => "Data Update Successfully.");
        echo json_encode($response);  
        die;
    }

    // Q9 - Expense I: Delete - Edit / View: Administrator.
    public function ajax_delete($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can delete Expense I.');
        }
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id((int) $id);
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

            $heading = html_escape($quality_services_info->eh_name)." Expense Details"; 

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Vertical</th><td>:</td><td>' . html_escape($quality_services_info->v_name) . '</td><th>Head I</th><td>:</td><td>' . html_escape($quality_services_info->eh_name) . '</td></tr>';   
  
            $html .= '<tr><th>Head II</th><td>:</td><td>' . html_escape($quality_services_info->esh_name) . '</td><th>Supplier</th><td>:</td><td>' . html_escape($quality_services_info->s_name) . '</td></tr>';   
            $html .= '<tr><th>Product</th><td>:</td><td>' . html_escape($quality_services_info->p_name) . '</td><th>Rate </th><td>:</td><td>' . html_escape($quality_services_info->em1_rate) . '</td></tr>';    
            $html .= '<tr><th>Quantity </th><td>:</td><td>' . html_escape($quality_services_info->em1_qty) . '</td><th>Amount </th><td>:</td><td>' . html_escape($quality_services_info->em1_amount) . '</td></tr>';  
            $html .= '<tr><th>Mode </th><td>:</td><td>' . html_escape($quality_services_info->em1_p_mode) . '</td><th>Expiry </th><td>:</td><td>' . date("d-m-Y", strtotime($quality_services_info->em1_exp_date)) . '</td></tr>';  
            $html .= '<tr><th>Verification </th><td>:</td><td colspan="4">' . html_escape($quality_services_info->em1_verification) . '</td></tr>'; 
            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
 

	 
}
