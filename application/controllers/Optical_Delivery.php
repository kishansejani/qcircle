<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Optical_Delivery extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Optical_Delivery_Model');
        $this->load->model('Optical_Delivery_Model','category'); 
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("optical-delivery");
        $data['controller'] = base_url('optical-delivery');
        $data['page_title'] = "Optical Delivery - Q Circle";
        $data['heading'] = "Optical Delivery";
        $data['button_title'] = "Add New";
        $data["stakeholder_array"] = $this->Common->stakeholder_array(1, 'array');  
        $data['main_content'] = 'Masters/optical-delivery';
        $this->load->view('main_content', $data); 
    } 

    public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            $row[] = date("d-m-Y", strtotime($category->pa_date));   
            $row[] = '<a type="button" data-id="'.$category->pa_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.html_escape($category->s_name).'</a> ';
            $row[] = html_escape($category->s_code);
            // Contact: View "5" (QA15 - Optical Delivery).
            if(rule_can_view('5'))
            {
                $row[] = "+".html_escape($category->phonecode)." ".html_escape($category->s_mobile1);
            }
            $row[] = html_escape($category->p_od_frame);
            // $row[] = $category->p_od_mail2;
            $row[] = html_escape($category->p_od_accept);

            // Delivery II: Add "User", Edit "All", View "5 - All" (QA15 - Optical Delivery).
            // Lock (client answer): Delivery II only when Logistic AND Quality are both "Yes".
            if($category->p_od_accept == "Yes" && $category->p_od_logistic == "Yes" && $category->p_od_quality == "Yes" && $this->field_allowed($category, 'p_od_delivery2'))
            {
                $div_status_sub = "enable_div";                
            }
            else
            {
                $div_status_sub = "disable_div";
            }

            if($category->p_od_delivery2 == "No" || $category->p_od_delivery2 == "")
                $row[] = '<div class="d-flex '.$div_status_sub.'"> 
                    <div class="square-switch">
                        <input type="checkbox" id="p_od_delivery2'.$category->pa_id.'" switch="bool" onclick="p_od_delivery2('."'".$category->pa_id."'".')"/>
                        <label for="p_od_delivery2'.$category->pa_id.'" class="p_od_delivery2" data-off-label="No"></label>
                    </div>
                </div>';
            else
                $row[] = '<div class="d-flex"> 
                <div class="square-switch disable_div">
                    <input type="checkbox" id="square-switch1'.$category->pa_id.'" switch="bool" checked />
                    <label for="square-switch1'.$category->pa_id.'" data-on-label="Yes"></label>
                </div>
            </div>';  ;

            // Feedback: View "Administrator" (QA15 - Optical Delivery).
            if(rule_can_view('Administrator'))
            {
                $row[] = html_escape($category->p_od_feedback);
            }

            // Conversion: Application, View "5" (QA15 - Optical Delivery).
            if(rule_can_view('5'))
            {
                $cg_query = $this->db->query('SELECT * FROM '. TBL_PA .' where p_od_delivery2="Yes"');
                $total_cg = $cg_query->num_rows();

                $dr_query = $this->db->query('SELECT * FROM '. TBL_PA .' where p_od_id!=""');
                $total_dr = $dr_query->num_rows();

                if($total_cg > 0 && $total_dr > 0)
                    $row[] = round((($total_cg / $total_dr) * 100), 2)." %";
                else
                    $row[] =  "0 %";
            }


            // $row[] = "---";

            // Edit: only when the user may change at least one field of the form (QA15 - Optical Delivery).
            $row[] = in_array(TRUE, $this->form_access($category), TRUE) ? '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>' : '';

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

    /*
    | QA15 - Optical Delivery: Add rule (field still empty) and Edit rule (field already filled) of each field.
    | NULL = no Add rule in the sheet (adding stays as before: any user).
    | "Edit: All" = the user who first saved the delivery (p_od_id), the Administrator any.
    | Date, Name, Identification, Contact, Conversion: "Application".
    */
    private $od_rules = array(
        'p_od_frame' => array('5', '5'),          // Frame
        'p_od_lens1' => array('5', '5'),          // Lens I
        'p_od_lens2' => array('Lens', '5'),       // Lens II
        'p_od_fitting' => array('Fitter', '40'),  // Fitting
        'p_od_quality' => array('5', '5'),        // Quality
        'p_od_mail1' => array('User', 'All'),     // Mail I
        'p_od_mail2' => array('Mail', '41'),      // Mail II [Rate]
        'p_od_accept' => array('User', 'All'),    // Accept
        'p_od_logistic' => array(NULL, '41'),     // Logistic
        'p_od_feedback' => array('User', 'All'),  // Feedback
        'p_od_delivery2' => array('User', 'All'), // Delivery II
    );

    private function field_allowed($pa, $field)
    {
        list($add, $edit) = $this->od_rules[$field];
        $value = $pa->$field;
        if($field == 'p_od_delivery2' && $value == 'No') $value = '';
        if($value === NULL || $value === '')
        {
            return $add === NULL ? TRUE : rule_can_change($add);
        }
        if($edit === 'All')
        {
            return rule_can_change('All') && (is_admin_user() || (int) $pa->p_od_id === (int) $this->session->userdata('user_id'));
        }
        return rule_can_change($edit);
    }

    /*
    | Lock (client's "Application - Lock"): the customer accepts first, after the logistic preferences
    | (Mail I, and Logistic when Mail I is Yes); then Frame, and only when the step before is "Yes":
    | Lens I, Lens II, Fitting, Quality. (Delivery II is already open only when Accept is Yes.)
    */
    private $od_chain = array('p_od_frame' => 'p_od_accept', 'p_od_lens1' => 'p_od_frame', 'p_od_lens2' => 'p_od_lens1', 'p_od_fitting' => 'p_od_lens2', 'p_od_quality' => 'p_od_fitting');
    private $od_labels = array('p_od_frame' => 'Frame', 'p_od_lens1' => 'Lens I', 'p_od_lens2' => 'Lens II', 'p_od_fitting' => 'Fitting', 'p_od_quality' => 'Quality',
        'p_od_mail1' => 'Mail I', 'p_od_mail2' => 'Mail II [Rate]', 'p_od_accept' => 'Accept', 'p_od_logistic' => 'Logistic');

    // Whether a field is open (its earlier steps done) for the given values.
    private function od_open($v, $field)
    {
        if($field == 'p_od_accept')
        {
            return $v['p_od_mail1'] !== '' && ($v['p_od_mail1'] != 'Yes' || $v['p_od_logistic'] !== '');
        }
        if(isset($this->od_chain[$field]))
        {
            $before = $this->od_chain[$field];
            return $this->od_open($v, $before) && $v[$before] == 'Yes';
        }
        return TRUE;
    }

    private function od_lock_message($field)
    {
        if($field == 'p_od_accept') return 'Accept can be set only after Mail I (and Logistic, when Mail I is Yes) is set.';
        return $this->od_labels[$field] . ' can be set only after ' . $this->od_labels[$this->od_chain[$field]] . ' is Yes.';
    }

    // Saved values of the form fields, as strings.
    private function od_values($pa)
    {
        $v = array();
        foreach(array_keys($this->od_labels) as $field)
        {
            $v[$field] = trim((string) $pa->$field);
        }
        return $v;
    }

    // "All data must be pinned": the fields this user must fill now (may change it, and it is open at the saved step).
    private function od_required($pa, $values)
    {
        $saved = $this->od_values($pa);
        $required = array();
        foreach($this->form_access($pa) as $field => $allowed)
        {
            $need = $allowed && $this->od_open($saved, $field);
            if(in_array($field, array('p_od_mail2', 'p_od_logistic'))) $need = $need && $values['p_od_mail1'] == 'Yes';
            $required[$field] = $need;
        }
        return $required;
    }

    // Lock refusal in the JSON shape the page's script shows.
    private function od_refuse($message)
    {
        echo json_encode(array('status' => 'not', 'heading' => 'Not allowed', 'message' => $message));
        exit;
    }

    // Fields of the Edit form and whether the user may change each one.
    private function form_access($pa)
    {
        $access = array();
        foreach(array('p_od_frame','p_od_lens1','p_od_lens2','p_od_fitting','p_od_quality','p_od_mail1','p_od_mail2','p_od_accept','p_od_logistic') as $field)
        {
            $access[$field] = $this->field_allowed($pa, $field);
        }
        return $access;
    }

    public function ajax_edit($id)
    {
        $data['get_data'] = $this->category->get_by_id((int) $id);
        if(!$data['get_data'] || !in_array(TRUE, $this->form_access($data['get_data']), TRUE))
        {
            deny_json('You are not allowed to edit this optical delivery.');
        }
        $data['access'] = $this->form_access($data['get_data']);
        // Lock: the fields this user must fill at the saved step.
        $data['required'] = $this->od_required($data['get_data'], $this->od_values($data['get_data']));
        $data['pa_id'] =  $data['get_data']->pa_id;
        $data['p_od_frame'] =  $data['get_data']->p_od_frame; 
        $data['p_od_lens1'] =  $data['get_data']->p_od_lens1; 
        $data['p_od_lens2'] =  $data['get_data']->p_od_lens2; 
        $data['p_od_fitting'] =  $data['get_data']->p_od_fitting; 
        $data['p_od_quality'] =  $data['get_data']->p_od_quality; 
        $data['p_od_mail1'] =  $data['get_data']->p_od_mail1; 
        $data['p_od_mail2'] =  $data['get_data']->p_od_mail2;   
        $data['p_od_accept'] =  $data['get_data']->p_od_accept;   
        // $data['p_od_delivery1'] =  $data['get_data']->p_od_delivery1;   
        $data['p_od_logistic'] =  $data['get_data']->p_od_logistic;   
        // $data['p_od_delivery2'] =  $data['get_data']->p_od_delivery2;   
        // Feedback: View "Administrator".
        if(rule_can_view('Administrator')) $data['p_od_feedback'] =  $data['get_data']->p_od_feedback;
        $data['p_od_id'] =  $data['get_data']->p_od_id;
        $data['p_od_date'] =  $data['get_data']->p_od_date;
        unset($data['get_data']);

        echo json_encode($data);
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');

        // QA15 - Optical Delivery: each field is checked on the server against its Add / Edit rule.
        $pa = $this->category->get_by_id((int) $this->input->post('pa_id'));
        if(!$pa)
        {
            deny_json('You are not allowed to edit this optical delivery.');
        }
        $labels = $this->od_labels;
        $access = $this->form_access($pa);
        $saved = $this->od_values($pa);
        $values = $saved; // the values after this save
        $changed = array();
        $sent = array();
        foreach($access as $field => $allowed)
        {
            $posted = $this->input->post($field);
            if($allowed)
            {
                // A field left out of the form (closed by the lock) keeps its saved value.
                if($posted !== NULL) { $values[$field] = trim((string) $posted); $sent[] = $field; }
                if($values[$field] !== $saved[$field]) $changed[] = $field;
            }
            elseif($posted !== NULL && (string) $posted !== (string) $pa->$field)
            {
                deny_json('You are not allowed to change ' . $labels[$field] . '.');
            }
        }
        // Lock: a step can be set only after the steps before it ...
        foreach($changed as $field)
        {
            if(!$this->od_open($values, $field)) $this->od_refuse($this->od_lock_message($field));
        }
        // ... and an earlier step cannot be undone once a later one is set.
        foreach(array_merge(array('p_od_accept'), array_keys($this->od_chain)) as $field)
        {
            if($values[$field] !== '' && $this->od_open($saved, $field) && !$this->od_open($values, $field))
            {
                $this->od_refuse('The earlier steps cannot be changed while ' . $labels[$field] . ' is set.');
            }
        }
        // Lock: all data must be pinned (only the fields this user fills at this step).
        foreach($this->od_required($pa, $values) as $field => $need)
        {
            if($need && $values[$field] === '') $this->od_refuse($labels[$field] . ' is required.');
        }
        $data = array();
        foreach($access as $field => $allowed)
        {
            if($allowed && in_array($field, $sent)) $data[$field] = $values[$field];
        }
        // Feedback is given from Delivery II (feedback()), not from this form, so it keeps its saved value.
        $data['p_od_id'] = !empty($pa->p_od_id) ? $pa->p_od_id : $this->session->userdata('user_id'); // the user who first saved the delivery stays its owner
        $data['p_od_date'] = date("Y-m-d H:i:s");
        $this->category->update(array('pa_id' => (int) $pa->pa_id), $data);
        $response = array("status" => "ok", "heading" => "Update", "message" => "Details Update Successfully.");
        echo json_encode($response);
        die;         
    } 

    public function p_od_delivery2($id)
    {
        date_default_timezone_set('Asia/Calcutta');
        $user_id = $this->session->userdata('user_id');
        $data = array();
        // Delivery II: Add "User", Edit "All"; only on an accepted delivery, as the list shows it (QA15 - Optical Delivery).
        $pa = $this->category->get_by_id((int) $id);
        if(!$pa || $pa->p_od_accept != "Yes" || !$this->field_allowed($pa, 'p_od_delivery2'))
        {
            deny_json('You are not allowed to set Delivery II.');
        }
        if($pa->p_od_logistic != "Yes" || $pa->p_od_quality != "Yes")
        {
            deny_json('Delivery II can be set only when Logistic and Quality are both Yes.');
        }
        $id = (int) $pa->pa_id;
        $this->db->where('pa_id', $id)->update(TBL_PA, array('p_od_delivery2' => 'Yes'));
        $response = array("status" => "ok", "pa_id" => $id, "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die;        
    }

    public function feedback()
    { 
        date_default_timezone_set('Asia/Calcutta');  
        // Feedback: Add "User", Edit "All" (QA15 - Optical Delivery).
        $pa = $this->category->get_by_id((int) $this->input->post('pa_id_2'));
        if(!$pa || !$this->field_allowed($pa, 'p_od_feedback'))
        {
            deny_json('You are not allowed to give this feedback.');
        }
        $data = array(
            'p_od_feedback' => $this->input->post('pa_feedback'),
            'p_od_feedback_date_time' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('pa_id' => (int) $pa->pa_id), $data);
        $response = array("status" => "ok", "heading" => "Update", "message" => "Feedback Update Successfully.");
         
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

            $f_date = date("d-m-Y", strtotime($quality_services_info->pa_date)); 
            $heading = $f_date." ".html_escape($quality_services_info->s_name)." Details";

            $contact_1 = "+".html_escape($quality_services_info->phonecode)." ".html_escape($quality_services_info->s_mobile1);
            $e = function($v) { return html_escape($v); };

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">';
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . $e($quality_services_info->s_code) . '</td></tr>';

            // Contact: View "5" (QA15 - Optical Delivery).
            if(rule_can_view('5'))
                $html .= '<tr><th>Name</th><td>:</td><td>' . $e($quality_services_info->s_name) . '</td><th>Contact</th><td>:</td><td>' . $contact_1 . '</td></tr>';
            else
                $html .= '<tr><th>Name</th><td>:</td><td>' . $e($quality_services_info->s_name) . '</td><th></th><td></td><td></td></tr>';
            $html .= '<tr><th>Frame</th><td>:</td><td>' . $e($quality_services_info->p_od_frame) . '</td><th>Lens I</th><td>:</td><td>' . $e($quality_services_info->p_od_lens1) . '</td></tr>';
            $html .= '<tr><th>Lens II</th><td>:</td><td>' . $e($quality_services_info->p_od_lens2) . '</td><th>Fitting</th><td>:</td><td>' . $e($quality_services_info->p_od_fitting) . '</td></tr>';
            $html .= '<tr><th>Quality</th><td>:</td><td>' . $e($quality_services_info->p_od_quality) . '</td><th>Mail I</th><td>:</td><td>' . $e($quality_services_info->p_od_mail1) . '</td></tr>';
            $html .= '<tr><th>Mail II</th><td>:</td><td>' . $e($quality_services_info->p_od_mail2) . '</td><th>Accept</th><td>:</td><td>' . $e($quality_services_info->p_od_accept) . '</td></tr>';
            // Feedback: View "Administrator".
            if(rule_can_view('Administrator'))
                $html .= '<tr><th>Logistic</th><td>:</td><td>' . $e($quality_services_info->p_od_logistic) . '</td><th>Feedback</th><td>:</td><td>' . $e($quality_services_info->p_od_feedback) . '</td></tr>';
            else
                $html .= '<tr><th>Logistic</th><td>:</td><td>' . $e($quality_services_info->p_od_logistic) . '</td><th></th><td></td><td></td></tr>';

            // Conversion: View "5".
            $conversion = "" ;
            if(rule_can_view('5'))
                $html .= '<tr><th>Conversion</th><td>:</td><td>' . $conversion . '</td><th></th><td></td><td></td></tr>';

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
     
}
