<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Diagnosis_II extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Diagnosis_II_Model');
        $this->load->model('Diagnosis_II_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("diagnosis-ii");
        $data['controller'] = base_url('diagnosis-ii');
        $data['page_title'] = "Manage Diagnosis II - Q Circle";
        $data['heading'] = "Manage Diagnosis II";
        $data['button_title'] = "Add New";
        $data['main_content'] = 'Masters/diagnosis-ii';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();

            if(empty($category->pa_d2_date))
                $row[] = date("d-m-Y", strtotime($category->pa_d1_date));   
            else
                $row[] = date("d-m-Y", strtotime($category->pa_d2_date));   
            // $row[] = $category->s_name;   
            // QA9 - Diagnosis II: the name opens the Note editor only for users who may add / edit it.
            if($this->_can_change($category))
                $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn ">'.$category->s_name.'</a> '; 
            else
                $row[] = $category->s_name;
            $row[] = $category->s_code; 
            $row[] = $category->pa_d2_details; 
            // QA9 - Diagnosis II: Delete (clears the Note) - Administrator.
            if(rule_can_view('Administrator'))
                $row[] = rule_can_change('Administrator') && !empty($category->pa_d2_date) ? '<a class="delete_btn" data-id="'.$category->pa_id.'"><i class="bx bx-trash"></i></a>' : '';
            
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

    // QA9 - Diagnosis II: Note - Add by Doctor (no Note saved yet), Edit by 21.
    private function _can_change($pa)
    {
        if(!$pa) return FALSE;
        return empty($pa->pa_d2_date) ? rule_can_change('Doctor') : rule_can_change('21');
    }

    public function ajax_edit($id)
    {
        $data['l_data'] = $this->category->get_by_id((int) $id);
        if(!$this->_can_change($data['l_data']))
        {
            deny_json('You are not allowed to change Diagnosis II.');
        }
        $data['pa_id'] =  $data['l_data']->pa_id;
        $data['pa_d2_details'] =  $data['l_data']->pa_d2_details; 
        unset($data['l_data']); // the whole appointment row is not sent to the browser
        echo json_encode($data);
    }

    public function ajax_update()
    {
        $pa = $this->category->get_by_id((int) $this->input->post('pa_id'));
        if(!$this->_can_change($pa))
        {
            deny_json('You are not allowed to change Diagnosis II.');
        }
        // Lock - Diagnosis II: all data must be pinned - the Note is required (an empty editor counts as empty).
        $note_text = trim(str_replace(chr(0xC2).chr(0xA0), ' ', html_entity_decode(strip_tags((string) $this->input->post('pa_d2_details')), ENT_QUOTES, 'UTF-8')));
        if($note_text === '')
        {
            echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => "Please write the Note before saving."));
            die;
        }
        $data = array(
            'pa_d2_details' => $this->input->post('pa_d2_details'),           
            'pa_d2_id' => $this->session->userdata('user_id'),
            'pa_d2_date' => date("Y-m-d H:i:s"),  
        );
         
        $this->category->update(array('pa_id' => $pa->pa_id), $data);
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully."); 
        echo json_encode($response);
        die;        
    }

    // QA9 - Diagnosis II: Delete - Administrator. Removes the Note only (the appointment stays).
    public function ajax_delete($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can delete a Diagnosis II note.');
        }
        $pa = $this->category->get_by_id((int) $id);
        if(!$pa || empty($pa->pa_d2_date))
        {
            echo json_encode(array("status" => "not", "heading" => "Not found", "message" => "No Diagnosis II note to delete."));
            die;
        }
        $this->category->update(array('pa_id' => $pa->pa_id), array('pa_d2_details' => NULL, 'pa_d2_id' => NULL, 'pa_d2_date' => NULL));
        echo json_encode(array("status" => "ok", "heading" => "Deleted", "message" => "Diagnosis II note deleted."));
        die;
    }
 

	 
}
