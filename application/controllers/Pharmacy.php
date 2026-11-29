<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Pharmacy extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Pharmacy_Model');
        $this->load->model('Pharmacy_Model','category');
    }

    /*
    | QA18 - Pharmacy: Add rule (entry not saved yet, or the field still empty) and Edit rule of each field.
    | "Edit: All" = the user who first saved the pharmacy entry (p_ph_id), the Administrator any.
    | Date, Name, Identification, Rate, Amount, Conversion: "Application".
    | Reminder: Add "Application [Pharmacy: Day]" (worked out from Day), Edit "5".
    */
    private $ph_rules = array(
        'p_ph_p_id' => array('1', 'Application'),     // Product
        'p_ph_freq' => array('1', 'Application'),     // Frequency
        'p_ph_day' => array('1', 'Application'),      // Day
        'p_ph_pei' => array('5', 'Application'),      // Product - Eye - Instil
        'p_ph_eye' => array('1', 'Application'),      // Eye
        'p_ph_subscribe' => array('User', 'All'),     // Subscribe
        'p_ph_reminder' => array('Application', '5'), // Reminder
        'p_ph_check' => array('5', '5'),              // Check
        'p_ph_p_qty' => array('User', 'All'),         // Quantity
        'p_ph_doctor' => array('User', 'Application'), // Doctor
        'p_ph_mail1' => array('User', 'All'),         // Mail I
        'p_ph_mail2' => array('Logistic', '41'),      // Mail II [Rate]
        'p_ph_accept' => array('User', 'All'),        // Accept
        'p_ph_logistic' => array('Logistic', '41'),   // Logistic
    );
    private $ph_other_rules = array(
        'p_ph_feedback' => array('User', 'All'),      // Feedback
        'p_ph_delivery2' => array('User', 'All'),     // Delivery II
    );

    private function ph_field_allowed($pa, $field)
    {
        $rules = $this->ph_rules + $this->ph_other_rules;
        list($add, $edit) = $rules[$field];
        $value = $pa->$field;
        if($field == 'p_ph_delivery2' && $value == 'No') $value = '';
        if(empty($pa->p_ph_id) || $value === NULL || $value === '')
        {
            return rule_can_change($add);
        }
        if($edit === 'All')
        {
            return rule_can_change('All') && (is_admin_user() || (int) $pa->p_ph_id === (int) $this->session->userdata('user_id'));
        }
        return rule_can_change($edit);
    }

    // Fields of the Edit form and whether the user may change each one.
    private function ph_access($pa)
    {
        $access = array();
        foreach(array_keys($this->ph_rules) as $field)
        {
            $access[$field] = $this->ph_field_allowed($pa, $field);
        }
        return $access;
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("pharmacy");
        $data['controller'] = base_url('pharmacy');
        $data['page_title'] = "Pharmacy - Q Circle";
        $data['heading'] = "Pharmacy";
        $data['button_title'] = "Add New";
        $data["doctor_array"] = $this->Common->new_doctor_array(1, 'array'); 
        $data["pharmacy_product_array"] = $this->Common->ph_product_array(1, 'array'); 
        $data['main_content'] = 'Masters/pharmacy';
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
            $row[] = html_escape($category->p_name);
            // $row[] = $category->p_ph_check;
            $row[] = html_escape($category->p_ph_p_amount);

            $row[] = html_escape($category->p_ph_accept);

            // Delivery II: Add "User", Edit "All" (QA18 - Pharmacy).
            if($category->p_ph_accept == "Yes" && $this->ph_field_allowed($category, 'p_ph_delivery2'))
            {
                $div_status_sub = "enable_div";                
            }
            else
            {
                $div_status_sub = "disable_div";
            }

            if($category->p_ph_delivery2 == "No" || $category->p_ph_delivery2 == "")
                $row[] = '<div class="d-flex '.$div_status_sub.'"> 
                    <div class="square-switch">
                        <input type="checkbox" id="p_ph_delivery2'.$category->pa_id.'" switch="bool" onclick="p_ph_delivery2('."'".$category->pa_id."'".')"/>
                        <label for="p_ph_delivery2'.$category->pa_id.'" class="p_ph_delivery2" data-off-label="No"></label>
                    </div>
                </div>';
            else
                $row[] = '<div class="d-flex"> 
                <div class="square-switch disable_div">
                    <input type="checkbox" id="square-switch1'.$category->pa_id.'" switch="bool" checked />
                    <label for="square-switch1'.$category->pa_id.'" data-on-label="Yes"></label>
                </div>
            </div>';  ;
            // Feedback: View "Administrator" (QA18 - Pharmacy).
            if(rule_can_view('Administrator'))
            {
                $row[] = html_escape($category->p_ph_feedback);
            }
            // Conversion: Application, View "5" (QA18 - Pharmacy).
            if(rule_can_view('5'))
            {
                $cg_query = $this->db->query('SELECT * FROM '. TBL_PA .' where p_ph_accept="Yes"');
                $total_cg = $cg_query->num_rows();
                $dr_query = $this->db->query('SELECT * FROM '. TBL_PA .' where p_ph_id!=""');
                $total_dr = $dr_query->num_rows();
                if($total_cg > 0 && $total_dr > 0)
                    $row[] = round((($total_cg / $total_dr) * 100), 2)." %";
                else
                    $row[] =  "0 %";
            }
            // $row[] = $category->doctor;
            // $row[] = $category->p_ph_mail2;

            // Edit: only when the user may change at least one field (QA18 - Pharmacy).
            $row[] = in_array(TRUE, $this->ph_access($category), TRUE) ? '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>' : '';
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
    public function get_data($id)
    { 
        $data['t_data'] = $this->category->get_product_data($id);  
        $data['p_ph_p_rate'] =  $data['t_data']->p_price; 
        $data['p_ph_p_gst'] =  $data['t_data']->p_gst; 
        $data['v_id'] =  $data['t_data']->v_id; 
        $data['available'] = max(0, inventory_available($id)); // Lock: available quantity shown in the form
        echo json_encode($data);
    } 
    public function ajax_edit($id)
    {
        $data['get_data'] = $this->category->get_by_id((int) $id);
        if(!$data['get_data'] || !in_array(TRUE, $this->ph_access($data['get_data']), TRUE))
        {
            deny_json('You are not allowed to edit this pharmacy entry.');
        }
        $data['access'] = $this->ph_access($data['get_data']); // QA18 - Pharmacy
        // Lock: which fields already hold a value (so the form can keep Check closed until the rest is filled).
        $saved = $data['get_data'];
        $data['pinned'] = array();
        foreach(array('p_ph_p_id','p_ph_p_qty','p_ph_freq','p_ph_day','p_ph_pei','p_ph_eye','p_ph_subscribe','p_ph_reminder','p_ph_doctor','p_ph_mail1','p_ph_mail2','p_ph_accept','p_ph_logistic') as $field)
        {
            $data['pinned'][$field] = trim((string) $saved->$field) !== '';
        }
        $data['pinned']['eye_ok'] = $saved->p_ph_pei != 'Yes' || $data['pinned']['p_ph_eye'];
        $data['pa_id'] =  $data['get_data']->pa_id;
        $data['p_ph_p_id'] =  $data['get_data']->p_ph_p_id; 
        $data['v_id'] =  $data['get_data']->v_id; 
        $data['p_ph_freq'] =  $data['get_data']->p_ph_freq; 
        $data['p_ph_day'] =  $data['get_data']->p_ph_day; 
        $data['p_ph_eye'] =  $data['get_data']->p_ph_eye; 
        $data['p_ph_pei'] =  $data['get_data']->p_ph_pei; 
        $data['p_ph_subscribe'] =  $data['get_data']->p_ph_subscribe; 
        
        if(!empty($data['get_data']->p_ph_reminder))  
        { 
            $data['p_ph_reminder'] = date("d M, Y", strtotime($data['get_data']->p_ph_reminder));  
        }
        else
        {
            $data['p_ph_reminder'] =  ""; 
        }
        $data['p_ph_check'] =  $data['get_data']->p_ph_check;  
        $data['p_ph_p_rate'] =  $data['get_data']->p_ph_p_rate; 
        $data['p_ph_p_gst'] =  $data['get_data']->p_ph_p_gst; 
        $data['p_ph_p_qty'] =  $data['get_data']->p_ph_p_qty; 
        $data['p_ph_p_amount'] =  $data['get_data']->p_ph_p_amount; 
        $data['p_ph_doctor'] =  $data['get_data']->p_ph_doctor; 
        $data['p_ph_mail1'] =  $data['get_data']->p_ph_mail1;  
        $data['p_ph_mail2'] =  $data['get_data']->p_ph_mail2; 
        $data['p_ph_accept'] =  $data['get_data']->p_ph_accept;   
        // $data['p_ph_delivery1'] =  $data['get_data']->p_ph_delivery1;   
        $data['p_ph_logistic'] =  $data['get_data']->p_ph_logistic;
        // $data['p_ph_type'] =  $data['get_data']->p_ph_type;
        // Product - Eye - Instil: View "Administrator"; Reminder, Check: View "5" (shown also to whoever may set them now).
        $data['view'] = array(
            'p_ph_pei' => rule_can_view('Administrator') || $data['access']['p_ph_pei'],
            'p_ph_reminder' => rule_can_view('5') || $data['access']['p_ph_reminder'],
            'p_ph_check' => rule_can_view('5') || $data['access']['p_ph_check'],
        );
        foreach($data['view'] as $field => $visible)
        {
            if(!$visible) unset($data[$field]);
        }
        unset($data['get_data']);
        echo json_encode($data);
    }
    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta'); 
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
        // QA18 - Pharmacy: checked on the server; fields the user may not change keep their saved value.
        $pa = $this->category->get_by_id((int) $this->input->post('pa_id'));
        if(!$pa || !in_array(TRUE, $this->ph_access($pa), TRUE))
        {
            deny_json('You are not allowed to edit this pharmacy entry.');
        }
        $access = $this->ph_access($pa);
        $val = function($field) use ($access, $pa)
        {
            return $access[$field] ? $this->input->post($field) : $pa->$field;
        };
        $p_ph_p_id = $val('p_ph_p_id');
        $p_ph_day = $val('p_ph_day');
        $p_ph_p_qty = $val('p_ph_p_qty');
        // Rate: "Application [Pharmacy: Product]"; Amount: "Application" (Quantity x Rate, as the form works it out).
        $product = $this->category->get_product_data((int) $p_ph_p_id);
        $p_ph_p_rate = $product ? $product->p_price : $pa->p_ph_p_rate;
        $p_ph_p_gst = $product ? $product->p_gst : $pa->p_ph_p_gst;
        $p_ph_p_amount = number_format((float) $p_ph_p_qty * (float) $p_ph_p_rate, 2, '.', '');
        // Lock (client answers): no new pharmacy order when the customer's credit balance is 0;
        // quantity not more than the available quantity (Inventory I balance; this entry's own quantity is given back first).
        if($product && empty($pa->p_ph_p_id) && credit_balance($pa->pa_s_id) <= 0)
        {
            deny_json('Order cannot be placed: the customer credit balance is 0.');
        }
        if($product && ((string) $p_ph_p_id !== (string) $pa->p_ph_p_id || (string) $p_ph_p_qty !== (string) $pa->p_ph_p_qty))
        {
            $available = inventory_available($p_ph_p_id) + (((string) $p_ph_p_id === (string) $pa->p_ph_p_id) ? (float) $pa->p_ph_p_qty : 0);
            if((float) $p_ph_p_qty > $available)
            {
                deny_json('Quantity cannot be more than the available quantity (' . max(0, $available) . ').');
            }
        }
        // Reminder: Add "Application [Pharmacy: Day]" (today + Day days), Edit "5".
        if($access['p_ph_reminder'] && $this->input->post('p_ph_reminder') != '')
            $p_ph_reminder = DateTime::createFromFormat($formatInput, $this->input->post('p_ph_reminder'))->format($formatOutput);
        elseif(empty($pa->p_ph_reminder) && (int) $p_ph_day > 0)
            $p_ph_reminder = date("Y-m-d", strtotime("+" . (int) $p_ph_day . " day"));
        else
            $p_ph_reminder = $pa->p_ph_reminder;

        // Check: a field closed by the lock (left out of the form) keeps its saved value.
        $p_ph_check = $val('p_ph_check');
        if($p_ph_check === NULL) $p_ph_check = $pa->p_ph_check;
        // Lock (client's "Application - Lock"): Check can only be done when the rest of the data is pinned.
        if(trim((string) $p_ph_check) !== '' && (string) $p_ph_check !== (string) $pa->p_ph_check)
        {
            $rest = array(
                'Product' => $product ? $p_ph_p_id : '', 'Quantity' => $p_ph_p_qty, 'Frequency' => $val('p_ph_freq'), 'Day' => $p_ph_day,
                'Product - Eye - Instil' => $val('p_ph_pei'), 'Subscribe' => $val('p_ph_subscribe'), 'Reminder' => $p_ph_reminder,
                'Doctor' => $val('p_ph_doctor'), 'Mail I' => $val('p_ph_mail1'), 'Accept' => $val('p_ph_accept'),
            );
            if($val('p_ph_pei') == 'Yes') $rest['Eye'] = $val('p_ph_eye');
            if($val('p_ph_mail1') == 'Yes')
            {
                $rest['Mail II [Rate]'] = $val('p_ph_mail2');
                $rest['Logistic'] = $val('p_ph_logistic');
            }
            foreach($rest as $label => $value)
            {
                if(trim((string) $value) === '')
                {
                    echo json_encode(array('status' => 'not', 'heading' => 'Not allowed', 'message' => 'Check can be done only when the rest of the data is filled (' . $label . ' is empty).'));
                    exit;
                }
            }
        }

        $im_vertical_short_code = "";
        $v_id = $product ? $product->v_id : $this->input->post('v_id');
        if($v_id == "8")
        {
            $im_vertical_short_code = "PY";
        }
        else
        {
            $im_vertical_short_code = "HP";
        }

        
        $data = array( 
            'p_ph_p_id' => $p_ph_p_id,
            'p_ph_freq' => $val('p_ph_freq'),
            'p_ph_day' => $p_ph_day,
            'p_ph_eye' => $val('p_ph_eye'),
            'p_ph_pei' => $val('p_ph_pei'),
            'p_ph_subscribe' => $val('p_ph_subscribe'),
            'p_ph_reminder' => $p_ph_reminder,
            'p_ph_check' => $p_ph_check,
            'p_ph_p_rate' => $p_ph_p_rate,
            'p_ph_p_gst' => $p_ph_p_gst,
            'p_ph_p_qty' => $p_ph_p_qty,
            'p_ph_p_amount' => $p_ph_p_amount,
            'p_ph_doctor' => $val('p_ph_doctor'),
            'p_ph_mail1' => $val('p_ph_mail1'),
            'p_ph_mail2' => $val('p_ph_mail2'),
            'p_ph_accept' => $val('p_ph_accept'),
            // 'p_ph_delivery1' => $this->input->post('p_ph_delivery1'),
            'p_ph_logistic' => $val('p_ph_logistic'),
            'p_ph_vertical_short_code' => $im_vertical_short_code,
            // 'p_ph_type' => $this->input->post('p_ph_type'),
            'p_ph_id' => !empty($pa->p_ph_id) ? $pa->p_ph_id : $this->session->userdata('user_id'), // the user who first saved the entry stays its owner
            'p_ph_date' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('pa_id' => (int) $pa->pa_id), $data);

        $im_unique_id = (int) $pa->pa_id;
        $get_im_id = "";
        
        $sql_query = $this->db->query("select im_id, im_vertical_short_code, im_unique_id from ". TBL_INCOME ." where im_unique_id='$im_unique_id' AND (im_vertical_short_code='PY' OR im_vertical_short_code='HP') ")->row(); 
        if (isset($sql_query)) 
        {
            $get_im_id =  $sql_query->im_id;  
        }
        if(!empty($get_im_id))
        {
            // $this->category->delete_income_by_id($this->input->post('pa_id'));  
            $income_data = array(   
                'im_vertical_short_code' => $im_vertical_short_code,       
                'im_p_id' => $p_ph_p_id,  
                'im_pa_qty' => $p_ph_p_qty,  
                'im_pa_rate' => $p_ph_p_rate,   
                'im_pa_gst' => $p_ph_p_gst,   
                'im_pa_amount' => $p_ph_p_amount, 
                'add_uid' => $this->session->userdata('user_id'),
                'add_date' => date("Y-m-d H:i:s"),
                'date' => date("Y-m-d"),
                'time' => date("H:i:s"), 
            );
            $this->category->update_income(array('im_id' => $get_im_id), $income_data); 
        }
        else
        {
            $income_data = array(  
                'im_unique_id' => $im_unique_id, 
                'im_vertical_short_code' => $im_vertical_short_code,                  
                'im_p_id' => $p_ph_p_id,
                'im_pa_qty' => $p_ph_p_qty,
                'im_pa_rate' => $p_ph_p_rate,
                'im_pa_gst' => $p_ph_p_gst,
                'im_pa_amount' => $p_ph_p_amount,
                'add_uid' => $this->session->userdata('user_id'),
                'add_date' => date("Y-m-d H:i:s"),
                'date' => date("Y-m-d"),
                'time' => date("H:i:s"), 
            );
            $this->category->save_income($income_data);
        } 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Details Update Successfully.");
        echo json_encode($response);
        die;         
    } 
    public function p_ph_delivery2($id)
    {
        date_default_timezone_set('Asia/Calcutta');
        $user_id = $this->session->userdata('user_id');
        $data = array();
        // Delivery II: Add "User", Edit "All"; only on an accepted entry, as the list shows it (QA18 - Pharmacy).
        $pa = $this->category->get_by_id((int) $id);
        if(!$pa || $pa->p_ph_accept != "Yes" || !$this->ph_field_allowed($pa, 'p_ph_delivery2'))
        {
            deny_json('You are not allowed to set Delivery II.');
        }
        $id = (int) $pa->pa_id;
        $this->db->where('pa_id', $id)->update(TBL_PA, array('p_ph_delivery2' => 'Yes'));
        $response = array("status" => "ok", "pa_id" => $id, "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die;        
    }
    public function feedback()
    { 
        date_default_timezone_set('Asia/Calcutta');  
        // Feedback: Add "User", Edit "All" (QA18 - Pharmacy).
        $pa = $this->category->get_by_id((int) $this->input->post('pa_id_2'));
        if(!$pa || !$this->ph_field_allowed($pa, 'p_ph_feedback'))
        {
            deny_json('You are not allowed to give this feedback.');
        }
        $data = array(
            'p_ph_feedback' => $this->input->post('pa_feedback'),
            'p_ph_feedback_date_time' => date("Y-m-d H:i:s"),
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
            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . html_escape($quality_services_info->s_code) . '</td></tr>';   
            $html .= '<tr><th>Name</th><td>:</td><td>' . html_escape($quality_services_info->s_name) . '</td><th>Product</th><td>:</td><td>' . html_escape($quality_services_info->p_name) . '</td></tr>';
            $html .= '<tr><th>Frequency</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_freq) . '</td><th>Day</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_day) . '</td></tr>';  
            // Product - Eye - Instil: View "Administrator" (QA18 - Pharmacy).
            if(rule_can_view('Administrator'))
                $html .= '<tr><th>Product - Eye - Instil</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_pei) . '</td><th>Eye</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_eye) . '</td></tr>';
            else
                $html .= '<tr><th>Eye</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_eye) . '</td><th></th><td></td><td></td></tr>';
            
            if(!empty($quality_services_info->p_ph_reminder))
            {
                $p_ph_reminder = date("d-m-Y", strtotime($quality_services_info->p_ph_reminder));
            }
            else
            {
                $p_ph_reminder = "";
            }
            // Reminder, Check, Conversion: View "5".
            if(rule_can_view('5'))
            {
                $html .= '<tr><th>Subscribe</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_subscribe) . '</td><th>Reminder</th><td>:</td><td>' . $p_ph_reminder . '</td></tr>';
                $html .= '<tr><th>Check</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_check) . '</td><th>Rate</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_p_rate) . '</td></tr>';
            }
            else
                $html .= '<tr><th>Subscribe</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_subscribe) . '</td><th>Rate</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_p_rate) . '</td></tr>';
             
            $cg_query = $this->db->query('SELECT * FROM '. TBL_PA .' where p_ph_accept="Yes"');
            $total_cg = $cg_query->num_rows(); 
            $dr_query = $this->db->query('SELECT * FROM '. TBL_PA .' where p_ph_id!=""');
            $total_dr = $dr_query->num_rows(); 
            if($total_cg > 0 && $total_dr > 0)
                $conversion = round((($total_cg / $total_dr) * 100), 2)." %";
            else
                $conversion =  "0 %";
            $html .= '<tr><th>Quantity</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_p_qty) . '</td><th>Amount</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_p_amount) . '</td></tr>';  
            if(rule_can_view('5'))
                $html .= '<tr><th>Conversion</th><td>:</td><td>' . $conversion . '</td><th>Doctor</th><td>:</td><td>' . html_escape($quality_services_info->doctor) . '</td></tr>';
            else
                $html .= '<tr><th>Doctor</th><td>:</td><td>' . html_escape($quality_services_info->doctor) . '</td><th></th><td></td><td></td></tr>';
            $html .= '<tr><th>Mail I</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_mail1) . '</td><th>Mail II [Rate]</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_mail2) . '</td></tr>'; 
            
            $html .= '<tr><th>Accept</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_accept) . '</td><th>Logistic</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_logistic) . '</td></tr>'; 
            // Feedback: View "Administrator".
            if(rule_can_view('Administrator'))
                $html .= '<tr><th> Delivery II</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_delivery2) . '</td><th>Feedback</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_feedback) . '</td></tr>';
            else
                $html .= '<tr><th> Delivery II</th><td>:</td><td>' . html_escape($quality_services_info->p_ph_delivery2) . '</td><th></th><td></td><td></td></tr>';
            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
     
}