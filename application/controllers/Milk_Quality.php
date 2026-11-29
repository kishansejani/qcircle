<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Milk_Quality extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Milk_Quality_Model');
        $this->load->model('Milk_Quality_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("milk-quality");
        $data['controller'] = base_url('milk-quality');
        $data['page_title'] = "Milk Quality - Q Circle";
        $data['heading'] = "Milk Quality";
        $data['button_title'] = "Add New";
        $data['main_content'] = 'Masters/milk-quality';
        $this->load->view('main_content', $data); 
	} 

    // Lock (Application - Lock): all data must be pinned. Quality fields and their names, in form order.
    private $quality_fields = array('mq_fat' => 'Fat', 'mq_taste' => 'Taste', 'mq_smell' => 'Smell', 'mq_colour' => 'Colour', 'mq_viscosity' => 'Viscosity', 'mq_clean' => 'Clean', 'mq_seal' => 'Seal');

    // Names of the quality fields that are empty in $values (an array or a record object).
    private function _empty_quality_fields($values)
    {
        $values = (array) $values;
        $missing = array();
        foreach($this->quality_fields as $field => $label)
        {
            if(!isset($values[$field]) || trim((string) $values[$field]) === '')
            {
                $missing[] = $label;
            }
        }
        return $missing;
    }

    // Refuse a save when any quality field is empty (Lock: all data must be pinned).
    private function _require_quality_fields()
    {
        $missing = $this->_empty_quality_fields($this->input->post(array_keys($this->quality_fields)));
        if($missing)
        {
            deny_json('Please fill all fields: ' . implode(', ', $missing) . '.');
        }
    }

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            // $row[] = $no++;
            $row[] = date("d-m-Y", strtotime($category->add_date));   
            $row[] = round($category->mq_fat, 1);
            $row[] = html_escape($category->mq_taste);  
            $row[] = html_escape($category->mq_smell);  
            $row[] = html_escape($category->mq_colour);  
            $row[] = html_escape($category->mq_viscosity);  
            $row[] = html_escape($category->mq_clean);  
            $row[] = html_escape($category->mq_seal);  
            $url = base_url();   

            // Verification: View / Add / Edit by employee 4 (QB3 - Milk - Quality; the Administrator views it).
            if(rule_can_view('4'))
            {
                $l_substitute_details = "";
                if($category->update_uid != null)
                {
                    $verifier = $this->db->query("SELECT s_name from ". TBL_STAKEHOLDER ." where s_id = ?", array((int) $category->update_uid))->row();
                    $l_substitute_details = $verifier ? $verifier->s_name : "";
                }

                if($category->mq_verification == 'Yes')
                    $row[] = '<div class="d-flex disable_div">
                    <div class="square-switch">
                        <input type="checkbox" id="square-switch1'.$category->mq_id.'" switch="bool" checked />
                        <label for="square-switch1'.$category->mq_id.'" data-on-label="Yes"></label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span>'.html_escape($l_substitute_details).'</span></div>
                </div>';
                elseif(rule_can_change('4') && !$this->_empty_quality_fields($category)) // Lock: verify only once all quality fields are filled
                $row[] = '<div class="d-flex enable_div ">
                    <div class="square-switch">
                        <input type="checkbox" id="square-switch1'.$category->mq_id.'" switch="bool" onclick="mq_verification('."'".$category->mq_id."'".')"/>
                        <label for="square-switch1'.$category->mq_id.'" data-off-label="No"></label>
                    </div>
                </div>';
                else
                $row[] = '<div class="d-flex disable_div ">
                    <div class="square-switch">
                        <input type="checkbox" id="square-switch1'.$category->mq_id.'" switch="bool" />
                        <label for="square-switch1'.$category->mq_id.'" data-off-label="No"></label>
                    </div>
                </div>';
            }

            // Action: Edit by employee 30, Delete by the Administrator (QB3 - Milk - Quality).
            if(rule_can_change('30') || rule_can_view('Administrator'))
            {
                $action = '';
                if(rule_can_change('30'))
                {
                    $action .= '<a href="javascript:void(0);" onclick="edit_data('."'".$category->mq_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a> ';
                }
                if(rule_can_change('Administrator'))
                {
                    $action .= '<a class="delete_btn" data-id="'.$category->mq_id.'"><i class="bx bx-trash"></i></a>';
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

    // Verification: employee 4 only (QB3 - Milk - Quality).
    public function mq_verification($id)
    {
        if(!rule_can_change('4'))
        {
            deny_json('Only employee 0004 can verify.');
        }
        // Lock: Verification can happen only after the rest of the data is sorted.
        $record = $this->category->get_by_id((int) $id);
        if(!$record)
        {
            deny_json('Record not found.');
        }
        if($this->_empty_quality_fields($record))
        {
            deny_json('Verification is possible only after all quality fields are filled.');
        }
        $user_id = $this->session->userdata('user_id');
        $data = array();
        $this->db->where('mq_id', (int) $id)->update(TBL_MILK_QUALITY, array('mq_verification' => 'Yes', 'update_uid' => $user_id));
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function ajax_add()
    {        
        date_default_timezone_set('Asia/Calcutta'); 
        // QB3 - Milk - Quality: Add Fat / Taste / Smell / Colour / Viscosity / Clean / Seal: Producer.
        if(!rule_can_change('Producer - Administrator'))
        {
            deny_json('Only a Producer can add this.');
        }
        $this->_require_quality_fields();

        $data = array(
            'mq_fat' => $this->input->post('mq_fat'),  
            'mq_taste' => $this->input->post('mq_taste'),  
            'mq_smell' => $this->input->post('mq_smell'),  
            'mq_colour' => $this->input->post('mq_colour'),  
            'mq_viscosity' => $this->input->post('mq_viscosity'),  
            'mq_clean' => $this->input->post('mq_clean'),  
            'mq_seal' => $this->input->post('mq_seal'),  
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

    // Fat / Taste / Smell / Colour / Viscosity / Clean / Seal of one record for the Edit form (QB3 - Milk - Quality: Edit by employee 30).
    public function ajax_edit($id)
    {
        if(!rule_can_change('30'))
        {
            deny_json('You are not allowed to edit this.');
        }
        $item = $this->category->get_by_id((int) $id);
        if(!$item)
        {
            deny_json('Record not found.');
        }
        echo json_encode(array(
            'mq_id' => $item->mq_id,
            'mq_fat' => $item->mq_fat,
            'mq_taste' => $item->mq_taste,
            'mq_smell' => $item->mq_smell,
            'mq_colour' => $item->mq_colour,
            'mq_viscosity' => $item->mq_viscosity,
            'mq_clean' => $item->mq_clean,
            'mq_seal' => $item->mq_seal,
        ));
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        // QB3 - Milk - Quality: Edit Fat / Taste / Smell / Colour / Viscosity / Clean / Seal: employee 30. Date and Verification are not changed here.
        if(!rule_can_change('30'))
        {
            deny_json('You are not allowed to edit this.');
        }
        $mq_id = (int) $this->input->post('mq_id');
        if(!$this->category->get_by_id($mq_id))
        {
            deny_json('Record not found.');
        }
        $this->_require_quality_fields();
        // update_uid is left alone: the list shows it as the name of the verifier.
        $data = array(
            'mq_fat' => $this->input->post('mq_fat'),
            'mq_taste' => $this->input->post('mq_taste'),
            'mq_smell' => $this->input->post('mq_smell'),
            'mq_colour' => $this->input->post('mq_colour'),
            'mq_viscosity' => $this->input->post('mq_viscosity'),
            'mq_clean' => $this->input->post('mq_clean'),
            'mq_seal' => $this->input->post('mq_seal'),
            'update_date' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('mq_id' => $mq_id), $data);
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        echo json_encode($response);
        die;
    }

    public function ajax_delete($id)
    {
        // QB3 - Milk - Quality: Delete: Administrator.
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can delete this.');
        }
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id((int) $id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
