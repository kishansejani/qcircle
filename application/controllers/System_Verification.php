<?php defined('BASEPATH') OR exit('No direct script access allowed');

class System_Verification extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('System_Verification_Model');
        $this->load->model('System_Verification_Model','category');
        // Q13 - System Verification: every field - View: Administrator.
        if(!rule_can_view('Administrator'))
        {
            show_error('You are not allowed to open System Verification.', 403, 'Access denied');
        }
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("system-verification");
        $data['controller'] = base_url('system-verification');
        $data['page_title'] = "System Verification - Q Circle";
        $data['heading'] = "System Verification";
        $data['button_title'] = "Add New";
        $data["stakeholder_array"] = $this->Common->stakeholder_array(1, 'array'); 
        $data['main_content'] = 'Masters/system-verification';
        $this->load->view('main_content', $data); 
	} 

    public function get_credit_data()
    { 
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $start_date = DateTime::createFromFormat($formatInput, $this->input->post('start_date'))->format($formatOutput);
        $end_date = DateTime::createFromFormat($formatInput, $this->input->post('end_date'))->format($formatOutput);

        $response = array("status" => "ok", "credit_amount" => $this->credit_sum($start_date, $end_date)); 
        echo json_encode($response);
        die;
    }

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            $sv_id = (int) $category->sv_id;
            // Q13 - System Verification: Date I, Date II, Credit, Amount, Verification I, Verification II - View: Administrator.
            $row[] = date("d-m-Y", strtotime($category->sv_date_1));
            $row[] = date("d-m-Y", strtotime($category->sv_date_2));
            $row[] = html_escape($category->sv_credit_1);
            $row[] = html_escape($category->sv_amount);
            // Verification I - Application [System Verification: Balance - Amount].
            $row[] = $this->verification_1($category->sv_credit_1, $category->sv_amount);
            // Verification II - Add / Edit: Administrator.
            if($category->sv_verification == "No")
                $row[] = html_escape($category->sv_verification);
            else
                $row[] = date("d-m-Y g:i A", strtotime($category->add_date));

            // Edit (Date I, Date II, Amount, Verification II - Edit: Administrator), Delete - Edit / View: Administrator.
            $action = '';
            if(rule_can_change('Administrator'))
            {
                $action .= '<a href="javascript:void(0);" onclick="edit_data('."'".$sv_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a> ';
                $action .= '<a class="delete_btn" data-id="'.$sv_id.'"><i class="bx bx-trash"></i></a>';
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

    // Lock - System Verification: "All data must be pinned" - Date I, Date II, Amount and Verification are required on add / edit.
    private function require_sv_fields()
    {
        foreach(array('sv_date_1' => 'Date I', 'sv_date_2' => 'Date II', 'sv_amount' => 'Amount', 'sv_verification' => 'Verification') as $field => $label)
        {
            if(trim((string) $this->input->post($field)) === '')
            {
                deny_json($label.' is required.');
            }
        }
        if(!DateTime::createFromFormat('d M, Y', (string) $this->input->post('sv_date_1')))
        {
            deny_json('Date I is not valid.');
        }
        if(!DateTime::createFromFormat('d M, Y', (string) $this->input->post('sv_date_2')))
        {
            deny_json('Date II is not valid.');
        }
        if(!in_array($this->input->post('sv_verification'), array('Yes', 'No'), TRUE))
        {
            deny_json('Verification is not valid.');
        }
    }

    public function ajax_add()
    {
        // Q13 - System Verification: Date I, Date II - Add: User; Amount, Verification II - Add: Administrator.
        if(!rule_can_change('User') || !rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can add System Verification.');
        }
        $this->require_sv_fields();
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $sv_date_1 = DateTime::createFromFormat($formatInput, $this->input->post('sv_date_1'))->format($formatOutput);
        $sv_date_2 = DateTime::createFromFormat($formatInput, $this->input->post('sv_date_2'))->format($formatOutput);

        $data = array(
            'sv_date_1' => $sv_date_1,  
            'sv_date_2' => $sv_date_2,  
            // Credit - Add: Application (sum of Credit between Date I and Date II), never taken from the form.
            'sv_credit_1' => (float) $this->credit_sum($sv_date_1, $sv_date_2),
            'sv_amount' => $this->input->post('sv_amount'),  
            'sv_verification' => $this->input->post('sv_verification'),   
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

    

    // Q13 - System Verification: values for the Edit form (Date I, Date II, Amount, Verification II - Edit: Administrator).
    public function ajax_edit($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can edit System Verification.');
        }
        $row = $this->category->get_by_id((int) $id);
        if(!$row)
        {
            deny_json('Record not found.');
        }
        echo json_encode(array(
            'sv_id' => $row->sv_id,
            'sv_date_1' => date('d M, Y', strtotime($row->sv_date_1)),
            'sv_date_2' => date('d M, Y', strtotime($row->sv_date_2)),
            'sv_credit_1' => $row->sv_credit_1,
            'sv_amount' => $row->sv_amount,
            'sv_verification' => $row->sv_verification,
        ));
        die;
    }

    public function ajax_update()
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can edit System Verification.');
        }
        date_default_timezone_set('Asia/Calcutta');
        $sv_id = (int) $this->input->post('sv_id');
        $row = $this->category->get_by_id($sv_id);
        if(!$row)
        {
            deny_json('Record not found.');
        }
        $this->require_sv_fields();
        $date_1 = DateTime::createFromFormat('d M, Y', (string) $this->input->post('sv_date_1'));
        $date_2 = DateTime::createFromFormat('d M, Y', (string) $this->input->post('sv_date_2'));
        $sv_date_1 = $date_1 ? $date_1->format('Y-m-d') : $row->sv_date_1;
        $sv_date_2 = $date_2 ? $date_2->format('Y-m-d') : $row->sv_date_2;
        $data = array(
            'sv_date_1' => $sv_date_1,
            'sv_date_2' => $sv_date_2,
            // Credit - Edit: Application (recalculated from the dates).
            'sv_credit_1' => (float) $this->credit_sum($sv_date_1, $sv_date_2),
            'sv_amount' => $this->input->post('sv_amount'),
            'sv_verification' => $this->input->post('sv_verification'),
            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('sv_id' => $sv_id), $data);
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        echo json_encode($response);
        die;
    }

    // Sum of Credit amounts dated between the two dates (Y-m-d).
    private function credit_sum($start_date, $end_date)
    {
        $this->db->select_sum("cm_amount");
        $this->db->from(TBL_CREDIT);
        $this->db->where('date >=', $start_date);
        $this->db->where('date <=', $end_date);
        $result = $this->db->get()->result();
        return $result[0]->cm_amount;
    }

    // Verification I: "Yes" when the Credit balance equals the Amount, otherwise "No".
    private function verification_1($credit, $amount)
    {
        return round((float) $credit, 2) == round((float) $amount, 2) ? 'Yes' : 'No';
    }

    // Q13 - System Verification: Delete - Edit / View: Administrator.
    public function ajax_delete($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can delete System Verification.');
        }
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id((int) $id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
