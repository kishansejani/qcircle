<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Surgery extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Surgery_Model');
        $this->load->model('Surgery_Model','category');
        // QA17 - Surgery: every View cell is "7" (the Administrator views everything).
        // The patient's surgery feedback (also sent from the Counselling page) is not in the sheet and stays open.
        if($this->router->fetch_method() !== 'feedback' && !rule_can_view('7'))
        {
            show_error('You are not allowed to open Surgery.', 403, 'Access denied');
        }
    }

    /*
    | QA17 - Surgery: Accessory, Washroom, Gown, Cap, Sock, Verification are added by "2" (before the surgery
    | checklist is first saved, sy_update_date empty) and edited by "7" afterwards.
    | Date ... Arthritis (incl. Consent): "Application [Counselling: ...]", never changed here.
    */
    private function sy_access($cg)
    {
        // Client answer (Access Control Q1): only 0007 (and the Administrator, view) opens Surgery, so 0007 also adds.
        $rule = '7';
        $access = array();
        foreach(array('sy_accessory','sy_washroom','sy_gown','sy_cap','sy_sock','sy_verification') as $field)
        {
            $access[$field] = rule_can_change($rule);
        }
        return $access;
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("surgery");
        $data['controller'] = base_url('surgery');
        $data['page_title'] = "Surgery - Q Circle";
        $data['heading'] = "Surgery";
        $data['button_title'] = "Add New";
        $data["product_array"] = $this->Common->cg_product_array(1, 'array'); 
        $data["eye_array"] = $this->Common->eye_array(1, 'array'); 
        $data["doctor_array"] = $this->Common->doctor_array(1, 'array'); 
        $data["conversion_array"] = $this->Common->diagnosis_array(1, 'array'); 
        $data["blood_sugar_array"] = $this->Common->counselling_bs_array(1, 'array'); 
        $data["residual_cylinder_array"] = $this->Common->counselling_rc_array(1, 'array'); 
        $data["diopter_array"] = $this->Common->counselling_d_array(1, 'array'); 
        // $data['main_content'] = 'Masters/surgery';

        $u_type = $this->session->userdata('u_type');
        if($u_type == "Admin")
        {
            $data['main_content'] = 'Masters/surgery';    
        }
        else
        {
            $data['main_content'] = 'Masters/surgery-feedback';    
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
            $row[] = date("d-m-Y", strtotime($category->cg_date_2));   
            $row[] = '<a type="button" data-id="'.$category->cg_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.html_escape($category->s_name).'</a> ';
            $row[] = html_escape($category->s_code);
            $row[] = html_escape($category->p_name);
            $row[] = html_escape($category->cg_diopter);
            $row[] = html_escape($category->e_name);
            $row[] = html_escape($category->doctor);
            $row[] = html_escape($category->sy_feedback);
            // $row[] = $category->cg_aust_anti; 

            $get_date = strtotime($category->cg_date_2);   
            $current_date = strtotime(date("Y-m-d"));   
            if($get_date == $current_date)
            {
                $div_status_sub = "enable_div";                
            }
            else
            {
                $div_status_sub = "disable_div";
            } 


            // Edit: on the surgery date, only for a user who may change the checklist (QA17 - Surgery).
            $row[] = in_array(TRUE, $this->sy_access($category), TRUE) ? '<a href="javascript:void(0);" onclick="edit_data('."'".$category->cg_id."'".')" class="'.$div_status_sub.' edit_btn"><i class="bx bx-edit"></i></a>' : '';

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
        $data['cg_rate'] =  $data['t_data']->p_price; 
        echo json_encode($data);
    }

    public function ajax_update()
    {        
        date_default_timezone_set('Asia/Calcutta');

        // QA17 - Surgery: checklist fields per their Add "2" / Edit "7" rule; Consent is "Application" (never from the form).
        $cg = $this->category->get_by_id((int) $this->input->post('cg_id'));
        if(!$cg || !in_array(TRUE, $this->sy_access($cg), TRUE))
        {
            deny_json('You are not allowed to change this surgery.');
        }
        // Lock: only an accepted counselling is transferred to Surgery.
        if($cg->cg_accept != 'Yes')
        {
            deny_json('This counselling is not accepted yet.');
        }
        // Lock (client's "Application - Lock"): all data must be pinned - every checklist field this user fills is required.
        $labels = array('sy_accessory' => 'Accessory', 'sy_washroom' => 'Washroom', 'sy_gown' => 'Gown', 'sy_cap' => 'Cap', 'sy_sock' => 'Sock', 'sy_verification' => 'Verification');
        $data = array();
        foreach($this->sy_access($cg) as $field => $allowed)
        {
            if(!$allowed) continue;
            $data[$field] = $this->input->post($field);
            if(trim((string) $data[$field]) === '')
            {
                echo json_encode(array('status' => 'not', 'heading' => 'Not allowed', 'message' => $labels[$field] . ' is required.'));
                exit;
            }
        }
        // 'sy_arthritis' => $this->input->post('sy_arthritis'),
        $data['sy_update_uid'] = $this->session->userdata('user_id');
        $data['sy_update_date'] = date("Y-m-d H:i:s");
        $this->category->update(array('cg_id' => (int) $cg->cg_id), $data);
        $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die;
    } 

    public function ajax_edit($id)
    {
        $data['cg_data'] = $this->category->get_by_id((int) $id);
        if(!$data['cg_data'] || !in_array(TRUE, $this->sy_access($data['cg_data']), TRUE))
        {
            deny_json('You are not allowed to change this surgery.');
        }
        // Lock: only an accepted counselling is transferred to Surgery.
        if($data['cg_data']->cg_accept != 'Yes')
        {
            deny_json('This counselling is not accepted yet.');
        }
        $data['access'] = $this->sy_access($data['cg_data']); // QA17 - Surgery
        $data['cg_id'] =  $data['cg_data']->cg_id;
        $data['cg_qp_id'] =  $data['cg_data']->cg_qp_id;   

        // $data['cg_rcl'] =  $data['cg_data']->cg_rcl; 
        // $data['cg_rcr'] =  $data['cg_data']->cg_rcr; 
        $data['cg_diopter'] =  $data['cg_data']->cg_diopter; 
        $data['cg_eye'] =  $data['cg_data']->cg_eye; 
        $data['cg_d_r_id'] =  $data['cg_data']->cg_d_r_id; 
        $data['cg_aust_anti'] =  $data['cg_data']->cg_aust_anti; 
        $data['cg_hiv'] =  $data['cg_data']->cg_hiv; 
        $data['cg_fbs'] =  $data['cg_data']->cg_fbs; 
        $data['cg_ppbs'] =  $data['cg_data']->cg_ppbs; 
        $data['cg_topography'] =  $data['cg_data']->cg_topography; 
        $data['cg_oct'] =  $data['cg_data']->cg_oct; 
        $data['cg_arthritis'] =  $data['cg_data']->cg_arthritis; 


        $data['sy_consent'] =  $data['cg_data']->sy_consent; 
        // $data['sy_arthritis'] =  $data['cg_data']->sy_arthritis; 
        $data['sy_accessory'] =  $data['cg_data']->sy_accessory; 
        $data['sy_washroom'] =  $data['cg_data']->sy_washroom; 
        $data['sy_gown'] =  $data['cg_data']->sy_gown; 
        $data['sy_cap'] =  $data['cg_data']->sy_cap; 
        $data['sy_sock'] =  $data['cg_data']->sy_sock; 
        $data['sy_verification'] =  $data['cg_data']->sy_verification;
        unset($data['cg_data']);
        echo json_encode($data);
    } 

    function get_details() 
    {
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 

            $f_date = date("d-m-Y", strtotime($quality_services_info->cg_date_2)); 
            $heading = $f_date." ".html_escape($quality_services_info->s_name)." Details"; 

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . html_escape($quality_services_info->s_code) . '</td></tr>';   

            $html .= '<tr><th>Name</th><td>:</td><td>' . html_escape($quality_services_info->s_name) . '</td><th>Product</th><td>:</td><td>' . html_escape($quality_services_info->p_name) . '</td></tr>';   
   
            $html .= '<tr><th>Diopter </th><td>:</td><td>' . html_escape($quality_services_info->cg_diopter) . '</td><th>Eye </th><td>:</td><td>' . html_escape($quality_services_info->e_name) . '</td></tr>';  


            $doctor_name = $this->db->query('SELECT s_id, s_name FROM '. TBL_STAKEHOLDER .' WHERE s_id='.(int) $quality_services_info->cg_d_r_id.' ')->row()->s_name;

            $html .= '<tr><th>Doctor </th><td>:</td><td>' . html_escape($doctor_name) . '</td><th>Australia Antigen</th><td>:</td><td>' . html_escape($quality_services_info->cg_aust_anti) . '</td></tr>';  
            $html .= '<tr><th>Human Immunodeficiency Virus </th><td>:</td><td>' . html_escape($quality_services_info->cg_hiv) . '</td><th>Fasting Blood Sugar</th><td>:</td><td>' . html_escape($quality_services_info->cg_fbs) . '</td></tr>';   
            $html .= '<tr><th>Post Prandial Blood Sugar </th><td>:</td><td>' . html_escape($quality_services_info->cg_ppbs) . '</td><th>Topography</th><td>:</td><td>' . html_escape($quality_services_info->cg_topography) . '</td></tr>';   
            $html .= '<tr><th>Optical Coherence Tomography </th><td>:</td><td>' . html_escape($quality_services_info->cg_oct) . '</td><th>Consent</th><td>:</td><td>' . html_escape($quality_services_info->sy_consent) . '</td></tr>';   
            $html .= '<tr><th>Arthritis </th><td>:</td><td>' . html_escape($quality_services_info->cg_arthritis) . '</td><th>Accessory</th><td>:</td><td>' . html_escape($quality_services_info->sy_accessory) . '</td></tr>';   
            $html .= '<tr><th>Washroom </th><td>:</td><td>' . html_escape($quality_services_info->sy_washroom) . '</td><th>Gown</th><td>:</td><td>' . html_escape($quality_services_info->sy_gown) . '</td></tr>';   
            $html .= '<tr><th>Cap </th><td>:</td><td>' . html_escape($quality_services_info->sy_cap) . '</td><th>Sock</th><td>:</td><td>' . html_escape($quality_services_info->sy_sock) . '</td></tr>';   
            $html .= '<tr><th>Verification </th><td>:</td><td>' . html_escape($quality_services_info->sy_verification) . '</td><th></th><td></td><td></td></tr>';   

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    } 

    public function feedback()
    {
        date_default_timezone_set('Asia/Calcutta');  
        $this->input->post('sy_feedback');
        $data = array(
            'sy_feedback' => $this->input->post('sy_feedback'),
            'sy_feedback_date_time' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('cg_id' => $this->input->post('cg_id')), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Feedback Update Successfully.");
        echo json_encode($response);
        die;          
    } 
     
}
