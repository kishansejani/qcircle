<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Preference extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Preference_Model');
        $this->load->model('Preference_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("preference");
        $data['controller'] = base_url('preference');
        $data['page_title'] = "Preference - Q Circle";
        $data['heading'] = "Preference";
        $data['button_title'] = "Add New";
        $data["location_array"] = $this->Common->location_array(1, 'array'); 
        $data["flight_array"] = $this->Common->flight_array(1, 'array'); 
        $data["drive_array"] = $this->Common->drive_array(1, 'array'); 
        $data["car_array"] = $this->Common->car_array(1, 'array'); 
        $data["stay_array"] = $this->Common->stay_array(1, 'array'); 

        $u_type = $this->session->userdata('u_type');
        if($u_type == "Admin")
        {
            $data['main_content'] = 'Masters/preference';    
        }
        else
        {
            $data['main_content'] = 'Masters/preference-feedback';    
        }        
        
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
            $row[] = date("d-m-Y", strtotime($category->add_date));   
            // QD1 - Preference: Date, Name, Identification, Location, Date I, Date II, Presentation, Personnel, Amount are View "All".
            $row[] = '<a type="button" data-id="'.$category->t_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.html_escape($category->shname).'</a> ';

            $row[] = html_escape($category->s_code); 
            $row[] = html_escape($category->p_name); 
            $row[] = date("d-m-Y", strtotime($category->t_date_1));   
            $row[] = date("d-m-Y", strtotime($category->t_date_2));   
            // $row[] = $category->f_name;  
            // $row[] = $category->d_name;  
            // $row[] = $category->c_name;  
            // $row[] = $category->s_name;  
            if(!empty($category->t_present))
            {
                $row[] = '<a target="_blank" href="assets/docs/'.html_escape($category->t_present).'">View</a>';
            }
            else
            {
                $row[] = '---';
            }
 
            $row[] = html_escape($category->t_personnel);  
            $row[] = html_escape($category->t_amount);  
            // Feedback: View "Administrator" (QD1 - Preference).
            if(rule_can_view('Administrator'))
            {
                $row[] = html_escape($category->t_feedback);  
            }
            
            $url = base_url();   
            // Edit: own record ("All" fields), Administrator any. Delete: the sheet gives no rule, so it stays as before.
            $action = '';
            if($this->can_edit_travel($category))
            {
                $action .= '<a href="javascript:void(0);" onclick="edit_data('."'".$category->t_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a> ';
            }
            $action .= '<a class="delete_btn" data-id="'.$category->t_id.'"><i class="bx bx-trash"></i></a>';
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

    // Lock (Application - Lock): the fields every user pins first, in form order.
    private $travel_fields = array('t_l_id' => 'Location', 't_date_1' => 'Date I', 't_date_2' => 'Date II', 't_f_id' => 'Flight', 't_d_id' => 'Drive', 't_c_id' => 'Car', 't_s_id' => 'Stay', 't_personnel' => 'Personnel');

    // Lock checks for a save, before anything is uploaded or written.
    // All data must be pinned; Amount / Presentation (Administrator) only once Location ... Personnel are filled;
    // Accept only after the Amount is presented. $current_present is the stored Presentation (empty on Add).
    private function _check_travel_lock($current_present, $check_accept)
    {
        $missing = array();
        foreach($this->travel_fields as $field => $label)
        {
            $value = trim((string) $this->input->post($field));
            if($value === '' || (($field === 't_date_1' || $field === 't_date_2') && !DateTime::createFromFormat('d M, Y', $value)))
            {
                $missing[] = $label;
            }
        }
        $is_admin = rule_can_change('Administrator');
        if($missing)
        {
            deny_json('Please fill all fields: ' . implode(', ', $missing) . '.' . ($is_admin ? ' Amount can be given only after these are filled.' : ''));
        }

        $t_amount = $is_admin ? trim((string) $this->input->post('t_amount')) : '';
        $t_accept = trim((string) $this->input->post('t_accept'));
        if($check_accept && $t_accept !== '' && $t_amount === '')
        {
            deny_json('Accept is possible only after the Amount is given.');
        }
        if(!$is_admin) return;

        if($t_amount === '' || !is_numeric($t_amount))
        {
            deny_json('Please fill all fields: Amount.');
        }
        if($this->input->post('p_img_doc') !== 'Old' && trim((string) $current_present) === '' && (empty($_FILES['p_img']['name']) || count(array_filter((array) $_FILES['p_img']['name'])) == 0))
        {
            deny_json('Please fill all fields: Presentation.');
        }
        if(!in_array($t_accept, array('Yes', 'No'), TRUE))
        {
            deny_json('Please fill all fields: Accept.');
        }
    }

    public function ajax_add()
    {
        date_default_timezone_set('Asia/Calcutta');
        $this->_check_travel_lock('', TRUE);
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $t_date_1 = DateTime::createFromFormat($formatInput, $this->input->post('t_date_1'))->format($formatOutput);
        $t_date_2 = DateTime::createFromFormat($formatInput, $this->input->post('t_date_2'))->format($formatOutput);

        // QD1 - Preference, Add: Location, Date I, Date II, Flight, Drive, Car, Stay, Personnel "User";
        // Presentation, Amount "Administrator" (others leave them empty until the Administrator edits the record).
        $p_img_doc_get = "";
        if(rule_can_change('Administrator'))
        {
            $p_img_doc_get = $this->presentation_from_post("");
            if($p_img_doc_get == "")
            {
                deny_json('Presentation could not be saved. Please choose a valid document.');
            }
        }
        $t_amount = rule_can_change('Administrator') ? $this->input->post('t_amount') : '';

        $data = array(
            't_l_id' => $this->input->post('t_l_id'),  
            't_f_id' => $this->input->post('t_f_id'),  
            't_d_id' => $this->input->post('t_d_id'),  
            't_c_id' => $this->input->post('t_c_id'),   
            't_s_id' => $this->input->post('t_s_id'),   
            't_personnel' => $this->input->post('t_personnel'),   
            't_amount' => $t_amount,     
            't_accept' => $this->input->post('t_accept'),     
            't_date_1' => $t_date_1,
            't_date_2' => $t_date_2,
            't_present' => $p_img_doc_get, 
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );
        $insert = $this->category->save($data);    

        $im_unique_id = $this->db->query('SELECT t_id FROM '. TBL_TRAVEL .' WHERE publish="1" order by t_id desc')->row()->t_id;

        $income_data = array(  
            'im_unique_id' => $im_unique_id, 
            'im_vertical_short_code' => "TL", 
            // 'im_p_id' => "11", 
            'im_p_id' => $this->input->post('t_l_id'),  
            'im_pa_qty' => "1",  
            'im_pa_rate' => (float) $t_amount,   
            'im_pa_gst' => "0",   
            'im_pa_amount' => (float) $t_amount, 
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );
        $this->category->save_income($income_data);

        $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die;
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

    // QD1 - Preference, Presentation ("Administrator"): a new upload, the latest old document ("Old"), or $current when nothing new is given.
    private function presentation_from_post($current)
    {
        $this->load->library('upload');
        $p_img = "";
        if(!empty($_FILES['p_img']['name']) && count(array_filter($_FILES['p_img']['name'])) > 0)
        {
            for($i = 0; $i < count($_FILES['p_img']['name']); $i++)
            {
                $_FILES['file1']['name']     = $_FILES['p_img']['name'][$i];
                $_FILES['file1']['type']     = $_FILES['p_img']['type'][$i];
                $_FILES['file1']['tmp_name'] = $_FILES['p_img']['tmp_name'][$i];
                $_FILES['file1']['error']     = $_FILES['p_img']['error'][$i];
                $_FILES['file1']['size']     = $_FILES['p_img']['size'][$i];

                $this->upload->initialize($this->set_upload_options());
                if($this->upload->do_upload('file1'))
                {
                    $p_img_Data = $this->upload->data();
                    $p_img = $p_img_Data['file_name'];
                }
            }
        }

        $p_img_doc = $this->input->post('p_img_doc');
        if($p_img_doc == "Old")
        {
            $old = $this->db->query('SELECT t_present FROM '. TBL_TRAVEL .' WHERE t_present!="" order by t_id desc')->row();
            return $old ? $old->t_present : $current;
        }
        return ($p_img != "") ? $p_img : $current;
    }

    // QD1 - Preference, Edit "All": the user who added the record edits it; the Administrator edits any record.
    private function can_edit_travel($travel)
    {
        if(!$travel) return FALSE;
        if(is_admin_user()) return TRUE;
        return rule_can_change('All') && (int) $travel->add_uid === (int) $this->session->userdata('user_id');
    }

    public function ajax_edit($id)
    {
        $travel = $this->category->get_by_id((int) $id);
        if(!$this->can_edit_travel($travel))
        {
            deny_json('You can only edit your own record.');
        }
        // Location, Date I, Date II, Flight, Drive, Car, Stay, Personnel: Edit "All".
        $data = array(
            't_id' => $travel->t_id,
            't_l_id' => $travel->t_l_id,
            't_date_1' => date("d M, Y", strtotime($travel->t_date_1)),
            't_date_2' => date("d M, Y", strtotime($travel->t_date_2)),
            't_f_id' => $travel->t_f_id,
            't_d_id' => $travel->t_d_id,
            't_c_id' => $travel->t_c_id,
            't_s_id' => $travel->t_s_id,
            't_personnel' => $travel->t_personnel,
        );
        // Amount (Presentation is a file): Edit "Administrator". Accept is not in the sheet; it stays on the Administrator's form as before.
        if(rule_can_change('Administrator'))
        {
            $data['t_amount'] = $travel->t_amount;
            $data['t_accept'] = $travel->t_accept;
            $data['t_has_present'] = (trim((string) $travel->t_present) !== '');
        }
        echo json_encode($data);
        die;
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        $t_id = (int) $this->input->post('t_id');
        $travel = $this->category->get_by_id($t_id);
        // Edit / Feedback: Edit "All" - the user who added the record (the Administrator any).
        if(!$this->can_edit_travel($travel))
        {
            deny_json('You can only change your own record.');
        }

        // The feedback form (form1) posts only the rating; everything else is the Edit form.
        if($this->input->post('t_feedback') !== NULL)
        {
            $t_feedback = $this->input->post('t_feedback');
            if($t_feedback > 0)
            {
                $data = array(
                    't_feedback' => $this->input->post('t_feedback'),
                    't_feedback_date_time' => date("Y-m-d H:i:s"),
                );
                $this->category->update(array('t_id' => $t_id), $data);
                $response = array("status" => "ok", "heading" => "Update", "message" => "Feedback Update Successfully.");
            }
            else
            {
                $response = array("status" => "not", "heading" => "Error", "message" => "Give Rating 0 to 5.");
            }
            echo json_encode($response);
            die;
        }

        // Lock: all data must be pinned; Amount after Location ... Personnel; Accept after Amount.
        $this->_check_travel_lock($travel->t_present, rule_can_change('Administrator'));

        // Date, Identification, Name: "Application" - never taken from the form.
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
        $data = array(
            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),
        );
        // Location, Date I, Date II, Flight, Drive, Car, Stay, Personnel: Edit "All" (owner; the Administrator any).
        if(rule_can_change('All'))
        {
            $data['t_l_id'] = $this->input->post('t_l_id');
            $data['t_date_1'] = DateTime::createFromFormat($formatInput, $this->input->post('t_date_1'))->format($formatOutput);
            $data['t_date_2'] = DateTime::createFromFormat($formatInput, $this->input->post('t_date_2'))->format($formatOutput);
            $data['t_f_id'] = $this->input->post('t_f_id');
            $data['t_d_id'] = $this->input->post('t_d_id');
            $data['t_c_id'] = $this->input->post('t_c_id');
            $data['t_s_id'] = $this->input->post('t_s_id');
            $data['t_personnel'] = $this->input->post('t_personnel');
        }
        // Presentation, Amount: Edit "Administrator".
        if(rule_can_change('Administrator'))
        {
            $data['t_amount'] = $this->input->post('t_amount');
            $data['t_present'] = $this->presentation_from_post($travel->t_present);
            if($data['t_present'] == "")
            {
                deny_json('Presentation could not be saved. Please choose a valid document.');
            }
            if($this->input->post('t_accept') !== NULL) $data['t_accept'] = $this->input->post('t_accept');
        }
        $this->category->update(array('t_id' => $t_id), $data);

        // Keep the income entry made on Add in step with the record (same values ajax_add writes).
        $income = array('update_uid' => $this->session->userdata('user_id'), 'update_date' => date("Y-m-d H:i:s"));
        if(isset($data['t_l_id'])) $income['im_p_id'] = $data['t_l_id'];
        if(isset($data['t_amount']))
        {
            $income['im_pa_rate'] = $data['t_amount'];
            $income['im_pa_amount'] = $data['t_amount'];
        }
        $this->category->update_income($t_id, $income);

        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        echo json_encode($response);
        die;
    }

    // public function category_active($id)
    // {
    //     $data = array();
    //     $sql = "update ". TBL_LEAVE ." set status='1' where l_id ='".$id."'";       
    //     $res = $this->db->query($sql);
    //     $data[] = "sucess";
    //     die(json_encode($data));
    // }

    // public function category_deactive($id)
    // {
    //     $data = array();
    //     $sql = "update ". TBL_LEAVE ." set status='0' where l_id ='".$id."'";       
    //     $res = $this->db->query($sql);
    //     $data[] = "sucess";
    //     die(json_encode($data));
    // }

    function get_details() 
    {
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 

            $f_date = date("d-m-Y", strtotime($quality_services_info->add_date)); 
            $heading = $f_date." ".html_escape($quality_services_info->p_name)." Details"; 

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . html_escape($quality_services_info->s_code) . '</td></tr>';   

            $html .= '<tr><th>Customer</th><td>:</td><td>' . html_escape($quality_services_info->shname) . '</td><th>Location</th><td>:</td><td>' . html_escape($quality_services_info->p_name) . '</td></tr>';   

            $html .= '<tr><th>Date I</th><td>:</td><td>' . date("d-m-Y", strtotime($quality_services_info->t_date_1)) . '</td><th>Date II</th><td>:</td><td>' . date("d-m-Y", strtotime($quality_services_info->t_date_2)) . '</td></tr>';   


            $html .= '<tr><th>Flight</th><td>:</td><td>' . html_escape($quality_services_info->f_name) . '</td><th>Drive</th><td>:</td><td>' . html_escape($quality_services_info->d_name) . '</td></tr>';    
            $html .= '<tr><th>Car </th><td>:</td><td>' . html_escape($quality_services_info->c_name) . '</td><th>Stay </th><td>:</td><td>' . html_escape($quality_services_info->s_name) . '</td></tr>';  

            $t_present = '<a target="_blank" href="assets/docs/'.html_escape($quality_services_info->t_present).'">View</a>';


            $html .= '<tr><th>Presentation </th><td>:</td><td>' . $t_present . '</td><th>Personnel </th><td>:</td><td>' . html_escape($quality_services_info->t_personnel) . '</td></tr>';

            $html .= '<tr><th>Amount </th><td>:</td><td>' . html_escape($quality_services_info->t_amount) . '</td><th>Quantity</th><td>:</td><td>' . html_escape($quality_services_info->t_quantity) . '</td></tr>';   
            $html .= '<tr><th>Accept </th><td>:</td><td>' . html_escape($quality_services_info->t_accept) . '</td><th> </th><td></td><td></td></tr>';   

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }


    public function ajax_delete($id)
    {     
        $gel_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        $this->category->delete_income_by_id($id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
