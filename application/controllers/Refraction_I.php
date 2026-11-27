<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Refraction_I extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Refraction_I_Model');
        $this->load->model('Refraction_I_Model','category'); 
        // QA5 - Refraction I: every field is viewed by employee 0003 only (and the Administrator).
        if(!rule_can_view('3'))
        {
            show_error('You are not allowed to open Refraction I.', 403, 'Access denied');
        }
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("refraction-i");
        $data['controller'] = base_url('refraction-i');
        $data['page_title'] = "Refraction I - Q Circle";
        $data['heading'] = "Refraction I";
        $data['button_title'] = "Add New";
        $data["intraocular_pressure_array"] = $this->Common->intraocular_pressure_array(1, 'array'); 
        $data["eye_sc_array"] = $this->Common->eye_sc_array(1, 'array'); 
        $data["eye_a_array"] = $this->Common->eye_a_array(1, 'array');  
        $data["vision1_array"] = $this->Common->vision1_array(1, 'array'); 
        $data["vision2_array"] = $this->Common->vision2_array(1, 'array');  
        $data['main_content'] = 'Masters/refraction-i';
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
            $row[] = date("d-m-Y", strtotime($category->pa_date));   
            $row[] = '<a type="button" data-id="'.$category->pa_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.html_escape($category->s_name).'</a> ';   
            $row[] = html_escape($category->s_code); 
            $row[] = html_escape($category->p_r1_leds); 
            $row[] = html_escape($category->p_r1_ledc); 
            $row[] = html_escape($category->p_r1_leda); 
            $row[] = html_escape($category->p_r1_reds); 
            $row[] = html_escape($category->p_r1_redc); 
            $row[] = html_escape($category->p_r1_reda);  

            // QA5 - Refraction I: Edit: 3 (the Administrator only views).
            if(rule_can_change('3'))
                $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>'; 
            else
                $row[] = '';
            // $row[] = '<a class="delete_btn" data-id="'.$category->cg_id.'"><i class="bx bx-trash"></i></a>';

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

    public function ajax_update()
    {        
        // QA5 - Refraction I: Edit: 3 for every field.
        if(!rule_can_change('3'))
        {
            deny_json('Only employee 0003 can edit Refraction I.');
        }
        date_default_timezone_set('Asia/Calcutta');
        $pa_id = (int) $this->input->post('pa_id');
        $current = $this->category->get_by_id($pa_id);
        $data = array(
            'p_r1_leds' => $this->input->post('p_r1_leds'),  
            'p_r1_ledc' => $this->input->post('p_r1_ledc'),  
            'p_r1_leda' => $this->input->post('p_r1_leda'),  
            'p_r1_lens' => $this->input->post('p_r1_lens'),  
            'p_r1_lenc' => $this->input->post('p_r1_lenc'),  
            'p_r1_lena' => $this->input->post('p_r1_lena'),  
            'p_r1_reds' => $this->input->post('p_r1_reds'),  
            'p_r1_redc' => $this->input->post('p_r1_redc'),  
            'p_r1_reda' => $this->input->post('p_r1_reda'),  
            'p_r1_rens' => $this->input->post('p_r1_rens'),  
            'p_r1_renc' => $this->input->post('p_r1_renc'),  
            'p_r1_rena' => $this->input->post('p_r1_rena'),   
            'p_r1_lea' => $this->input->post('p_r1_lea'),   
            'p_r1_rea' => $this->input->post('p_r1_rea'),  
            'p_r1_pd' => $this->input->post('p_r1_pd'), 

            'p_r1_lbcvad' => $this->input->post('p_r1_lbcvad'),
            'p_r1_lbcvan' => $this->input->post('p_r1_lbcvan'),
            'p_r1_rbcvad' => $this->input->post('p_r1_rbcvad'),
            'p_r1_rbcvan' => $this->input->post('p_r1_rbcvan'),  

            
            'p_r2_leds' => $this->input->post('p_r1_leds'),  
            'p_r2_ledc' => $this->input->post('p_r1_ledc'),  
            'p_r2_leda' => $this->input->post('p_r1_leda'),  
            'p_r2_lens' => $this->input->post('p_r1_lens'),  
            'p_r2_lenc' => $this->input->post('p_r1_lenc'),  
            'p_r2_lena' => $this->input->post('p_r1_lena'),  
            'p_r2_reds' => $this->input->post('p_r1_reds'),  
            'p_r2_redc' => $this->input->post('p_r1_redc'),  
            'p_r2_reda' => $this->input->post('p_r1_reda'),  
            'p_r2_rens' => $this->input->post('p_r1_rens'),  
            'p_r2_renc' => $this->input->post('p_r1_renc'),  
            'p_r2_rena' => $this->input->post('p_r1_rena'),   
            
            'p_r2_lea' => $this->input->post('p_r1_lea'),   
            'p_r2_rea' => $this->input->post('p_r1_rea'), 
            'p_r2_pd' => $this->input->post('p_r1_pd'), 

            'p_r2_lbcvad' => $this->input->post('p_r1_lbcvad'),
            'p_r2_lbcvan' => $this->input->post('p_r1_lbcvan'),
            'p_r2_rbcvad' => $this->input->post('p_r1_rbcvad'),
            'p_r2_rbcvan' => $this->input->post('p_r1_rbcvan'), 
            
            'p_r1_id' => $this->session->userdata('user_id'),
            'p_r1_date' => date("Y-m-d H:i:s"),  
        );
        // QA5 - Refraction I: on the first entry (Add) Near - Cylinder / Near - Axis are Application,
        // copied from Distant - Cylinder / Distant - Axis of the same eye; later edits (3) keep the posted value.
        if($current && $current->p_r1_id === NULL)
        {
            $data['p_r1_lenc'] = $data['p_r2_lenc'] = $data['p_r1_ledc'];
            $data['p_r1_lena'] = $data['p_r2_lena'] = $data['p_r1_leda'];
            $data['p_r1_renc'] = $data['p_r2_renc'] = $data['p_r1_redc'];
            $data['p_r1_rena'] = $data['p_r2_rena'] = $data['p_r1_reda'];
        }
         
        $this->category->update(array('pa_id' => $pa_id), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Refraction I Update Successfully.");
        echo json_encode($response);
        die; 
    }
 

    public function ajax_edit($id)
    {
        $data['get_data'] = $this->category->get_by_id((int) $id); 
        $data['pa_id'] =  $data['get_data']->pa_id; 
        $data['p_r1_leds'] =  $data['get_data']->p_r1_leds; 
        $data['p_r1_ledc'] =  $data['get_data']->p_r1_ledc; 
        $data['p_r1_leda'] =  $data['get_data']->p_r1_leda; 
        $data['p_r1_lens'] =  $data['get_data']->p_r1_lens; 
        $data['p_r1_lenc'] =  $data['get_data']->p_r1_lenc; 
        $data['p_r1_lena'] =  $data['get_data']->p_r1_lena; 
        $data['p_r1_reds'] =  $data['get_data']->p_r1_reds; 
        $data['p_r1_redc'] =  $data['get_data']->p_r1_redc; 
        $data['p_r1_reda'] =  $data['get_data']->p_r1_reda; 
        $data['p_r1_rens'] =  $data['get_data']->p_r1_rens; 
        $data['p_r1_renc'] =  $data['get_data']->p_r1_renc; 
        $data['p_r1_rena'] =  $data['get_data']->p_r1_rena; 
        $data['p_r1_lea'] =  $data['get_data']->p_r1_lea;  
        $data['p_r1_rea'] =  $data['get_data']->p_r1_rea;  
        $data['p_r1_pd'] =  $data['get_data']->p_r1_pd; 


        $data['p_r1_lbcvad'] =  $data['get_data']->p_r1_lbcvad; 
        $data['p_r1_lbcvan'] =  $data['get_data']->p_r1_lbcvan; 
        $data['p_r1_rbcvad'] =  $data['get_data']->p_r1_rbcvad; 
        $data['p_r1_rbcvan'] =  $data['get_data']->p_r1_rbcvan; 

 
        echo json_encode($data);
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

            $html .= '<tr><th>Name</th><td>:</td><td>' . html_escape($quality_services_info->s_name) . '</td><th>Left Eye - Distant - Sphere</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_leds) . '</td></tr>';   
            $html .= '<tr><th>Left Eye - Distant - Cylinde</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_ledc) . '</td><th>Left Eye - Distant - Axis</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_leda) . '</td></tr>';   
            $html .= '<tr><th>Left Eye - Near - Sphere</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_lens) . '</td><th>Left Eye - Near - Cylinder</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_lenc) . '</td></tr>';    
            $html .= '<tr><th>Left Eye - Near - Axis</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_lena) . '</td><th>Right Eye - Distant - Sphere</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_reds) . '</td></tr>';   
            $html .= '<tr><th>Right Eye - Distant - Cylinder</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_redc) . '</td><th>Right Eye - Distant - Axis</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_reda) . '</td></tr>';   
            $html .= '<tr><th>Right Eye - Near - Sphere</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_rens) . '</td><th>Right Eye - Near - Cylinder</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_renc) . '</td></tr>';   
            $html .= '<tr><th>Right Eye - Near - Axis</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_rena) . '</td><th>Pupillary Distance</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_pd) . '</td></tr>';   
            
            $html .= '<tr><th>Left BCVA - Distant</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_lbcvad) . '</td><th>Left BCVA - Near</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_lbcvan) . '</td></tr>';    
            $html .= '<tr><th>Right BCVA - Distant</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_rbcvad) . '</td><th>Right BCVA - Near</th><td>:</td><td>' . html_escape($quality_services_info->p_r1_rbcvan) . '</td></tr>';    

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
 
     
}
