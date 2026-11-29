<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_II extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Expense_II_Model');
        $this->load->model('Expense_II_Model','category');
        // Q10 - Expense II: every field is viewed by "6 - 7" (and the Administrator).
        if(!rule_can_view('6 - 7'))
        {
            show_error('You are not allowed to open Expense II.', 403, 'Access denied');
        }
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("expense-ii");
        $data['controller'] = base_url('expense-ii');
        $data['page_title'] = "Expense II - Q Circle";
        $data['heading'] = "Expense II";
        $data['button_title'] = "Add New";
        $data["vertical_array"] = $this->Common->vertical_array(1, 'array'); 
        $data["exp_head_array"] = $this->Common->exp_head_array(1, 'array'); 
        $data["supplier_array"] = $this->Common->supplier_array(1, 'array');
        // Q10 - Expense II: Vertical ... Amount Add / Edit: 7, Verification Add / Edit: 6, Paid and Delete: Administrator.
        $data['can_edit_record'] = rule_can_change('7 - Administrator');
        $data['can_edit_verification'] = rule_can_change('6 - Administrator');
        $data['can_delete'] = rule_can_change('Administrator');
        $data['main_content'] = 'Masters/expense-ii';
        $this->load->view('main_content', $data); 
    } 

    public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            $em2_id = (int) $category->em2_id;
            // Q10 - Expense II: Date ... Paid - View: 6 - 7 (checked in the constructor).
            $row[] = date("d-m-Y", strtotime($category->add_date));
            $row[] = html_escape($category->v_name);
            $row[] = html_escape($category->eh_name);
            $row[] = html_escape($category->esh_name);
            $row[] = html_escape($category->s_name);
            if(!empty($category->em2_bill))
            {
                $row[] = '<a target="_blank" href="assets/docs/'.html_escape($category->em2_bill).'">View</a>';
            }
            else
            {
                $row[] = '---';
            }

            $row[] = html_escape($category->em2_amount);
            $row[] = html_escape($category->em2_p_mode);
            $row[] = html_escape($category->em2_verification);
            // Paid - Add / Edit: Administrator (switch); others see the value.
            if(!rule_can_change('Administrator'))
                $row[] = html_escape($category->em2_paid);
            elseif($category->em2_paid == 'Yes')
                $row[] = '<div class=" disable_div">
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$em2_id.'" switch="bool" checked onclick="l_warning_1_deactive('."'".$em2_id."'".')"/>
                    <label for="square-switch1'.$em2_id.'" data-on-label="Yes"></label>
                </div>
            </div>';
            elseif($category->em2_verification !== 'Yes')
            // Lock - Expense II step 3: Paid only after Verification.
            $row[] = '<div class=" disable_div" title="Paid is possible only after Verification.">
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$em2_id.'" switch="bool" disabled />
                    <label for="square-switch1'.$em2_id.'" data-off-label="No"></label>
                </div>
            </div>';
            else
            $row[] = '<div class=" ">
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$em2_id.'" switch="bool" onclick="paid('."'".$em2_id."'".')"/>
                    <label for="square-switch1'.$em2_id.'" data-off-label="No"></label>
                </div>
            </div>';
            // Last column: Edit (7: record fields, 6: Verification), Delete - View / Edit: Administrator.
            if(rule_can_change('7 - Administrator') || rule_can_change('6 - Administrator') || rule_can_change('Administrator'))
            {
                $action = '';
                if(rule_can_change('7 - Administrator') || rule_can_change('6 - Administrator'))
                {
                    $action .= '<a href="javascript:void(0);" onclick="edit_data('."'".$em2_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a> ';
                }
                if(rule_can_change('Administrator'))
                {
                    $action .= '<a class="delete_btn" data-id="'.$em2_id.'"><i class="bx bx-trash"></i></a>';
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

    public function getSubHead()
    {
        $sub_head = array();
        $em2_eh_id = $this->input->post('em2_eh_id'); 
        if($em2_eh_id){
            $con['conditions'] = array('eh_id'=>$em2_eh_id);
            $sub_head = $this->category->getSubHead($con);
        }
        
        echo json_encode($sub_head); 
    } 

    // Lock - Expense II step 1: all data except Paid and Verification must be pinned.
    private function step_1_fields()
    {
        return array('em2_p_id' => 'Vertical', 'em2_eh_id' => 'Head I', 'em2_esh_id' => 'Head II', 'em2_s_id' => 'Supplier',
            'em2_amount' => 'Amount', 'em2_p_mode' => 'Mode', 'em2_bill' => 'Bill');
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
            if($field !== 'em2_bill') $values[$field] = $this->input->post($field);
        }
        return $values;
    }

    private function has_bill_file()
    {
        return !empty($_FILES['em2_bill']['name']) && count(array_filter((array) $_FILES['em2_bill']['name'])) > 0;
    }

    public function ajax_add()
    {
        // Q10 - Expense II: Vertical, Head I, Mode, Supplier, Bill, Amount - Add: 7.
        if(!rule_can_change('7 - Administrator'))
        {
            deny_json('Only employee 0007 can add Expense II.');
        }
        $missing = $this->missing_step_1($this->posted_step_1(), array('em2_bill'));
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
        // $em2_exp_date = DateTime::createFromFormat($formatInput, $this->input->post('em2_exp_date'))->format($formatOutput);

        $em2_bill = $this->upload_bill();
        if($em2_bill == '')
        {
            deny_json('Bill could not be uploaded.');
        }

        $data = array(
            'em2_p_id' => $this->input->post('em2_p_id'),  
            'em2_eh_id' => $this->input->post('em2_eh_id'),  
            'em2_esh_id' => $this->input->post('em2_esh_id'),  
            'em2_p_mode' => $this->input->post('em2_p_mode'),   
            'em2_s_id' => $this->input->post('em2_s_id'),   
            'em2_bill' => $em2_bill,       
            'em2_amount' => $this->input->post('em2_amount'),     
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"),
        );
        // Verification - Add: 6 (otherwise the table default "No").
        if(rule_can_change('6 - Administrator') && in_array($this->input->post('em2_verification'), array('Yes', 'No'), TRUE))
        {
            $data['em2_verification'] = $this->input->post('em2_verification');
        }
        $insert = $this->category->save($data);          
        $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die;
    }
 
    // Q10 - Expense II: values for the Edit form (7: Vertical ... Amount, 6: Verification).
    public function ajax_edit($id)
    {
        if(!rule_can_change('7 - Administrator') && !rule_can_change('6 - Administrator'))
        {
            deny_json('You are not allowed to edit Expense II.');
        }
        $row = $this->category->get_by_id((int) $id);
        if(!$row)
        {
            deny_json('Record not found.');
        }
        $sub_heads = $this->category->getSubHead(array('conditions' => array('eh_id' => $row->em2_eh_id)));
        echo json_encode(array(
            'em2_id' => $row->em2_id,
            'em2_p_id' => $row->em2_p_id,
            'em2_eh_id' => $row->em2_eh_id,
            'em2_esh_id' => $row->em2_esh_id,
            'em2_p_mode' => $row->em2_p_mode,
            'em2_s_id' => $row->em2_s_id,
            'em2_bill' => $row->em2_bill,
            'em2_amount' => $row->em2_amount,
            'em2_verification' => $row->em2_verification,
            'sub_heads' => $sub_heads ? $sub_heads : array(),
        ));
        die;
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        if(!rule_can_change('7 - Administrator') && !rule_can_change('6 - Administrator'))
        {
            deny_json('You are not allowed to edit Expense II.');
        }
        $em2_id = (int) $this->input->post('em2_id');
        $row = $this->category->get_by_id($em2_id);
        if(!$row)
        {
            deny_json('Record not found.');
        }
        // Date - Edit: Application (never changed); Paid - Edit: Administrator (paid switch only).
        $data = array();
        // Lock - Expense II step 1: employee 7 must fill every step-1 field (Bill: a saved Bill or a new file).
        if(rule_can_change('7 - Administrator'))
        {
            $missing = $this->missing_step_1($this->posted_step_1(), array('em2_bill'));
            if($missing === '' && trim((string) $row->em2_bill) === '' && !$this->has_bill_file())
            {
                $missing = 'Bill';
            }
            if($missing !== '')
            {
                deny_json($missing.' is required.');
            }
        }
        // Lock - Expense II step 2: Verification is required for employee 6, and only after step 1 is complete.
        if(rule_can_change('6 - Administrator'))
        {
            if(!in_array($this->input->post('em2_verification'), array('Yes', 'No'), TRUE))
            {
                deny_json('Verification is required.');
            }
            $saved = (array) $row;
            if(rule_can_change('7 - Administrator'))
            {
                $saved = array_merge($saved, $this->posted_step_1());
                if($this->has_bill_file()) $saved['em2_bill'] = 'new';
            }
            $missing = $this->missing_step_1($saved);
            if($missing !== '')
            {
                deny_json('Verification is possible only after all data is filled ('.$missing.' is missing).');
            }
        }
        // Vertical, Head I, Head II, Mode, Supplier, Bill, Amount - Edit: 7.
        if(rule_can_change('7 - Administrator'))
        {
            $data['em2_p_id'] = $this->input->post('em2_p_id');
            $data['em2_eh_id'] = $this->input->post('em2_eh_id');
            $data['em2_esh_id'] = $this->input->post('em2_esh_id');
            $data['em2_p_mode'] = $this->input->post('em2_p_mode');
            $data['em2_s_id'] = $this->input->post('em2_s_id');
            $data['em2_amount'] = $this->input->post('em2_amount');
            // Bill: a new file replaces the old one; no file keeps the old one.
            $em2_bill = $this->upload_bill();
            if($em2_bill != '')
            {
                $data['em2_bill'] = $em2_bill;
            }
        }
        // Verification - Edit: 6.
        if(rule_can_change('6 - Administrator') && in_array($this->input->post('em2_verification'), array('Yes', 'No'), TRUE))
        {
            $data['em2_verification'] = $this->input->post('em2_verification');
        }
        $data['update_uid'] = $this->session->userdata('user_id');
        $data['update_date'] = date("Y-m-d H:i:s");
        $this->category->update(array('em2_id' => $em2_id), $data);
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        echo json_encode($response);
        die;
    }

    // Uploads the Bill file(s) of the form; returns the stored file name or "".
    private function upload_bill()
    {
        $this->load->library('upload');
        $em2_bill = "";
        if(!empty($_FILES['em2_bill']['name']) && count(array_filter($_FILES['em2_bill']['name'])) > 0)
        {
            for($i = 0; $i < count($_FILES['em2_bill']['name']); $i++)
            {
                $_FILES['file1']['name']     = $_FILES['em2_bill']['name'][$i];
                $_FILES['file1']['type']     = $_FILES['em2_bill']['type'][$i];
                $_FILES['file1']['tmp_name'] = $_FILES['em2_bill']['tmp_name'][$i];
                $_FILES['file1']['error']     = $_FILES['em2_bill']['error'][$i];
                $_FILES['file1']['size']     = $_FILES['em2_bill']['size'][$i];

                $this->upload->initialize($this->set_upload_options());
                if($this->upload->do_upload('file1'))
                {
                    $em2_bill_Data = $this->upload->data();
                    $em2_bill = $em2_bill_Data['file_name'];
                }
            }
        }
        return $em2_bill;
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

    // Q10 - Expense II: Paid - Add / Edit: Administrator.
    public function paid($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can mark Expense II as paid.');
        }
        // Lock - Expense II step 3: Paid only after Verification = Yes.
        $row = $this->category->get_by_id((int) $id);
        if(!$row)
        {
            deny_json('Record not found.');
        }
        if($row->em2_verification !== 'Yes')
        {
            deny_json('Paid is possible only after Verification.');
        }
        date_default_timezone_set('Asia/Calcutta');
        $update_date = date("Y-m-d H:i:s");
        $user_id = $this->session->userdata('user_id');
        $this->db->where('em2_id', (int) $id)->where('em2_verification', 'Yes')->update(TBL_EXPENSE_2, array('em2_paid' => 'Yes', 'update_uid' => $user_id, 'update_date' => $update_date));

        $response = array("status" => "ok", "heading" => "Update.", "message" => "Data Update Successfully.");
        echo json_encode($response);  
        die;
    }

    // Q10 - Expense II: Delete - Edit / View: Administrator.
    public function ajax_delete($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can delete Expense II.');
        }
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id((int) $id);
        echo json_encode($response);  
        die;
    }
 

     
}
