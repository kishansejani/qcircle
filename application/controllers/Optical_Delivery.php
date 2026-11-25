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
            $row[] = '<a type="button" data-id="'.$category->pa_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.$category->s_name.'</a> ';   
            $row[] = $category->s_code; 
            $row[] = "+".$category->phonecode." ".$category->s_mobile1;   
            $row[] = $category->p_od_frame; 
            // $row[] = $category->p_od_mail2; 
            $row[] = $category->p_od_accept;  

            if($category->p_od_accept == "Yes")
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

            $row[] = $category->p_od_feedback; 

            $cg_query = $this->db->query('SELECT * FROM '. TBL_PA .' where p_od_delivery2="Yes"');
            $total_cg = $cg_query->num_rows(); 

            $dr_query = $this->db->query('SELECT * FROM '. TBL_PA .' where p_od_id!=""');
            $total_dr = $dr_query->num_rows(); 

            if($total_cg > 0 && $total_dr > 0)
                $row[] = round((($total_cg / $total_dr) * 100), 2)." %";
            else
                $row[] =  "0 %";


            // $row[] = "---";  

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

    public function ajax_edit($id)
    {
        $data['get_data'] = $this->category->get_by_id($id); 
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
        $data['p_od_feedback'] =  $data['get_data']->p_od_feedback;   
        $data['p_od_id'] =  $data['get_data']->p_od_id;   
        $data['p_od_date'] =  $data['get_data']->p_od_date;   

        echo json_encode($data);
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta'); 

        $data = array( 
            'p_od_frame' => $this->input->post('p_od_frame'),  
            'p_od_lens1' => $this->input->post('p_od_lens1'),  
            'p_od_lens2' => $this->input->post('p_od_lens2'),  
            'p_od_fitting' => $this->input->post('p_od_fitting'),  
            'p_od_quality' => $this->input->post('p_od_quality'),  
            'p_od_mail1' => $this->input->post('p_od_mail1'),  
            'p_od_mail2' => $this->input->post('p_od_mail2'),  
            'p_od_accept' => $this->input->post('p_od_accept'),  
            // 'p_od_delivery1' => $this->input->post('p_od_delivery1'),  
            'p_od_logistic' => $this->input->post('p_od_logistic'),  
            // 'p_od_delivery2' => "No",  
            'p_od_feedback' => $this->input->post('p_od_feedback'),  
            'p_od_id' => $this->session->userdata('user_id'),
            'p_od_date' => date("Y-m-d H:i:s"),  
        ); 
        $this->category->update(array('pa_id' => $this->input->post('pa_id')), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Details Update Successfully.");
        echo json_encode($response);
        die;         
    } 

    public function p_od_delivery2($id)
    {
        date_default_timezone_set('Asia/Calcutta');
        $user_id = $this->session->userdata('user_id');
        $data = array(); 
        $sql = "update ". TBL_PA ." set p_od_delivery2='Yes' where pa_id ='".$id."'";  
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
            'p_od_feedback' => $this->input->post('pa_feedback'),
            'p_od_feedback_date_time' => date("Y-m-d H:i:s"),  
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

            $contact_1 = "+".$quality_services_info->phonecode." ".$quality_services_info->s_mobile1;   

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . $quality_services_info->s_code . '</td></tr>';   

            $html .= '<tr><th>Name</th><td>:</td><td>' . $quality_services_info->s_name . '</td><th>Contact</th><td>:</td><td>' . $contact_1 . '</td></tr>';
            $html .= '<tr><th>Frame</th><td>:</td><td>' . $quality_services_info->p_od_frame . '</td><th>Lens I</th><td>:</td><td>' . $quality_services_info->p_od_lens1 . '</td></tr>';  
            $html .= '<tr><th>Lens II</th><td>:</td><td>' . $quality_services_info->p_od_lens2 . '</td><th>Fitting</th><td>:</td><td>' . $quality_services_info->p_od_fitting . '</td></tr>';  
            $html .= '<tr><th>Quality</th><td>:</td><td>' . $quality_services_info->p_od_quality . '</td><th>Mail I</th><td>:</td><td>' . $quality_services_info->p_od_mail1 . '</td></tr>';  
            $html .= '<tr><th>Mail II</th><td>:</td><td>' . $quality_services_info->p_od_mail2 . '</td><th>Accept</th><td>:</td><td>' . $quality_services_info->p_od_accept . '</td></tr>';  
            $html .= '<tr><th>Logistic</th><td>:</td><td>' . $quality_services_info->p_od_logistic . '</td><th>Feedback</th><td>:</td><td>' . $quality_services_info->p_od_feedback . '</td></tr>';   

            $conversion = "" ;
            $html .= '<tr><th>Conversion</th><td>:</td><td>' . $conversion . '</td><th></th><td></td><td></td></tr>';  

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
     
}
