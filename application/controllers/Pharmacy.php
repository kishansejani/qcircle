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
            $row[] = '<a type="button" data-id="'.$category->pa_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.$category->s_name.'</a> ';   
            $row[] = $category->s_code; 
            $row[] = $category->p_name; 
            // $row[] = $category->p_ph_check; 
            $row[] = $category->p_ph_p_amount; 
             
            $row[] = $category->p_ph_accept; 

            if($category->p_ph_accept == "Yes")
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
            $row[] = $category->p_ph_feedback;
            $cg_query = $this->db->query('SELECT * FROM '. TBL_PA .' where p_ph_accept="Yes"');
            $total_cg = $cg_query->num_rows(); 
            $dr_query = $this->db->query('SELECT * FROM '. TBL_PA .' where p_ph_id!=""');
            $total_dr = $dr_query->num_rows(); 
            if($total_cg > 0 && $total_dr > 0)
                $row[] = round((($total_cg / $total_dr) * 100), 2)." %";
            else
                $row[] =  "0 %";
            // $row[] = $category->doctor; 
            // $row[] = $category->p_ph_mail2; 
            
            $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>';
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
        echo json_encode($data);
    } 
    public function ajax_edit($id)
    {
        $data['get_data'] = $this->category->get_by_id($id); 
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
        echo json_encode($data);
    }
    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta'); 
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
        $p_ph_reminder = DateTime::createFromFormat($formatInput, $this->input->post('p_ph_reminder'))->format($formatOutput);

        $im_vertical_short_code = "";
        $v_id = $this->input->post('v_id');
        if($v_id == "8")
        {
            $im_vertical_short_code = "PY";
        }
        else
        {
            $im_vertical_short_code = "HP";
        }

        
        $data = array( 
            'p_ph_p_id' => $this->input->post('p_ph_p_id'),  
            'p_ph_freq' => $this->input->post('p_ph_freq'),  
            'p_ph_day' => $this->input->post('p_ph_day'),  
            'p_ph_eye' => $this->input->post('p_ph_eye'),  
            'p_ph_pei' => $this->input->post('p_ph_pei'),  
            'p_ph_subscribe' => $this->input->post('p_ph_subscribe'),  
            'p_ph_reminder' => $p_ph_reminder,  
            'p_ph_check' => $this->input->post('p_ph_check'),  
            'p_ph_p_rate' => $this->input->post('p_ph_p_rate'),  
            'p_ph_p_gst' => $this->input->post('p_ph_p_gst'),  
            'p_ph_p_qty' => $this->input->post('p_ph_p_qty'),  
            'p_ph_p_amount' => $this->input->post('p_ph_p_amount'),  
            'p_ph_doctor' => $this->input->post('p_ph_doctor'),  
            'p_ph_mail1' => $this->input->post('p_ph_mail1'),  
            'p_ph_mail2' => $this->input->post('p_ph_mail2'),  
            'p_ph_accept' => $this->input->post('p_ph_accept'),  
            // 'p_ph_delivery1' => $this->input->post('p_ph_delivery1'),  
            'p_ph_logistic' => $this->input->post('p_ph_logistic'),  
            'p_ph_vertical_short_code' => $im_vertical_short_code,  
            // 'p_ph_type' => $this->input->post('p_ph_type'),  
            'p_ph_id' => $this->session->userdata('user_id'),
            'p_ph_date' => date("Y-m-d H:i:s"),  
        ); 
        $this->category->update(array('pa_id' => $this->input->post('pa_id')), $data); 

        $im_unique_id = $this->input->post('pa_id');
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
                'im_p_id' => $this->input->post('p_ph_p_id'),  
                'im_pa_qty' => $this->input->post('p_ph_p_qty'),  
                'im_pa_rate' => $this->input->post('p_ph_p_rate'),   
                'im_pa_gst' => $this->input->post('p_ph_p_gst'),   
                'im_pa_amount' => $this->input->post('p_ph_p_amount'), 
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
                'im_p_id' => $this->input->post('p_ph_p_id'),
                'im_pa_qty' => $this->input->post('p_ph_p_qty'),
                'im_pa_rate' => $this->input->post('p_ph_p_rate'),
                'im_pa_gst' => $this->input->post('p_ph_p_gst'),
                'im_pa_amount' => $this->input->post('p_ph_p_amount'),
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
        $sql = "update ". TBL_PA ." set p_ph_delivery2='Yes' where pa_id ='".$id."'";  
        $res = $this->db->query($sql); 
        $response = array("status" => "ok", "pa_id" => $id, "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die;        
    }
    public function feedback()
    { 
        date_default_timezone_set('Asia/Calcutta');  
        $this->input->post('pa_feedback');
        $data = array(
            'p_ph_feedback' => $this->input->post('pa_feedback'),
            'p_ph_feedback_date_time' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('pa_id' => $this->input->post('pa_id_2')), $data); 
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
            $heading = $f_date." ".$quality_services_info->s_name." Details"; 
            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . $quality_services_info->s_code . '</td></tr>';   
            $html .= '<tr><th>Name</th><td>:</td><td>' . $quality_services_info->s_name . '</td><th>Product</th><td>:</td><td>' . $quality_services_info->p_name . '</td></tr>';
            $html .= '<tr><th>Frequency</th><td>:</td><td>' . $quality_services_info->p_ph_freq . '</td><th>Day</th><td>:</td><td>' . $quality_services_info->p_ph_day . '</td></tr>';  
            $html .= '<tr><th>Product - Eye - Instil</th><td>:</td><td>' . $quality_services_info->p_ph_pei . '</td><th>Eye</th><td>:</td><td>' . $quality_services_info->p_ph_eye . '</td></tr>';  
            
            if(!empty($quality_services_info->p_ph_reminder))
            {
                $p_ph_reminder = date("d-m-Y", strtotime($quality_services_info->p_ph_reminder));
            }
            else
            {
                $p_ph_reminder = "";
            }
            $html .= '<tr><th>Subscribe</th><td>:</td><td>' . $quality_services_info->p_ph_subscribe . '</td><th>Reminder</th><td>:</td><td>' . $p_ph_reminder . '</td></tr>';  
            $html .= '<tr><th>Check</th><td>:</td><td>' . $quality_services_info->p_ph_check . '</td><th>Rate</th><td>:</td><td>' . $quality_services_info->p_ph_p_rate . '</td></tr>';  
             
            $cg_query = $this->db->query('SELECT * FROM '. TBL_PA .' where p_ph_accept="Yes"');
            $total_cg = $cg_query->num_rows(); 
            $dr_query = $this->db->query('SELECT * FROM '. TBL_PA .' where p_ph_id!=""');
            $total_dr = $dr_query->num_rows(); 
            if($total_cg > 0 && $total_dr > 0)
                $conversion = round((($total_cg / $total_dr) * 100), 2)." %";
            else
                $conversion =  "0 %";
            $html .= '<tr><th>Quantity</th><td>:</td><td>' . $quality_services_info->p_ph_p_qty . '</td><th>Amount</th><td>:</td><td>' . $quality_services_info->p_ph_p_amount . '</td></tr>';  
            $html .= '<tr><th>Conversion</th><td>:</td><td>' . $conversion . '</td><th>Doctor</th><td>:</td><td>' . $quality_services_info->doctor . '</td></tr>'; 
            $html .= '<tr><th>Mail I</th><td>:</td><td>' . $quality_services_info->p_ph_mail1 . '</td><th>Mail II [Rate]</th><td>:</td><td>' . $quality_services_info->p_ph_mail2 . '</td></tr>'; 
            
            $html .= '<tr><th>Accept</th><td>:</td><td>' . $quality_services_info->p_ph_accept . '</td><th>Logistic</th><td>:</td><td>' . $quality_services_info->p_ph_logistic . '</td></tr>'; 
            $html .= '<tr><th> Delivery II</th><td>:</td><td>' . $quality_services_info->p_ph_delivery2 . '</td><th>Feedback</th><td>:</td><td>' . $quality_services_info->p_ph_feedback . '</td></tr>';  
            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
     
}