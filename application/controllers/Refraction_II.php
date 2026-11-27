<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Refraction_II extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Refraction_II_Model');
        $this->load->model('Refraction_II_Model','category'); 
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("refraction-ii");
        $data['controller'] = base_url('refraction-ii');
        $data['page_title'] = "Refraction II - Q Circle";
        $data['heading'] = "Refraction II";
        $data['button_title'] = "Add New";
        $data["eye_sc_array"] = $this->Common->eye_sc_array(1, 'array'); 
        $data["intraocular_pressure_array"] = $this->Common->intraocular_pressure_array(1, 'array'); 
        $data["eye_a_array"] = $this->Common->eye_a_array(1, 'array');  
        $data["vision1_array"] = $this->Common->vision1_array(1, 'array'); 
        $data["vision2_array"] = $this->Common->vision2_array(1, 'array');  
        $data['main_content'] = 'Masters/refraction-ii';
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
            $row[] = '<a type="button" data-id="'.$category->pa_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.$category->s_name.'</a> ';   
            $row[] = $category->s_code; 
            $row[] = $category->p_r2_leds; 
            $row[] = $category->p_r2_ledc; 
            $row[] = $category->p_r2_leda; 
            $row[] = $category->p_r2_suggestion; 
            // $row[] = $category->p_r2_bifocal; 
            // $row[] = $category->p_r2_progressive;  

            // QA7 - Refraction II: Edit only for users who may change at least one field.
            $edit_btn = in_array(TRUE, $this->_editable_fields($category), TRUE) ? '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn"><i class="bx bx-edit" title="Edit"></i></a> ' : '';
            $row[] = $edit_btn.'


            <a href="javascript:void(0);" data-id="'.$category->pa_id.'" class="view_prescription" data-toggle="modal" data-target="#viewPrescription"><i class="bx bx-notepad" title="View"></i></a> ';   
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

    // QA7 - Refraction II: which fields the logged-in user may change on this appointment.
    // Edit: 21 for every field (Prescription is Application). Add (Refraction II not saved yet = no Suggestion):
    // Suggestion, Pupillary Distance and the four BCVA fields by Doctor; the eye values come from Refraction I (Application).
    private function _editable_fields($pa)
    {
        $not_added = $pa && ($pa->p_r2_suggestion === NULL || $pa->p_r2_suggestion === '');
        $edit = rule_can_change('21');
        $doctor_add = $not_added && rule_can_change('Doctor');
        $fields = array();
        foreach (array('p_r2_leds','p_r2_ledc','p_r2_leda','p_r2_lea','p_r2_lens','p_r2_lenc','p_r2_lena','p_r2_reds','p_r2_redc','p_r2_reda','p_r2_rea','p_r2_rens','p_r2_renc','p_r2_rena') as $f)
        {
            $fields[$f] = $pa && $edit; // Add: Application [Refraction I]
        }
        foreach (array('p_r2_suggestion','p_r2_pd','p_r2_lbcvad','p_r2_lbcvan','p_r2_rbcvad','p_r2_rbcvan') as $f)
        {
            $fields[$f] = $pa && ($edit || $doctor_add); // Add: Doctor, Edit: 21
        }
        return $fields;
    }

    public function ajax_update()
    {        
        date_default_timezone_set('Asia/Calcutta');
        $pa = $this->category->get_by_id((int) $this->input->post('pa_id'));
        $editable = $this->_editable_fields($pa);
        if(!in_array(TRUE, $editable, TRUE))
        {
            deny_json('You are not allowed to change Refraction II.');
        }
        // Lock - Refraction II: all data must be pinned. Every field this user may set is required.
        $missing = array();
        foreach ($editable as $f => $ok)
        {
            if($ok && trim((string) $this->input->post($f)) === '')
            {
                $missing[] = $f;
            }
        }
        if($missing)
        {
            echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => "Please fill all fields before saving Refraction II."));
            die;
        }
        $data = array(
            'p_r2_leds' => $this->input->post('p_r2_leds'),  
            'p_r2_ledc' => $this->input->post('p_r2_ledc'),  
            'p_r2_leda' => $this->input->post('p_r2_leda'),  
            'p_r2_lens' => $this->input->post('p_r2_lens'),  
            'p_r2_lenc' => $this->input->post('p_r2_lenc'),  
            'p_r2_lena' => $this->input->post('p_r2_lena'),  
            'p_r2_reds' => $this->input->post('p_r2_reds'),  
            'p_r2_redc' => $this->input->post('p_r2_redc'),  
            'p_r2_reda' => $this->input->post('p_r2_reda'),  
            'p_r2_rens' => $this->input->post('p_r2_rens'),  
            'p_r2_renc' => $this->input->post('p_r2_renc'),  
            'p_r2_rena' => $this->input->post('p_r2_rena'),   
            'p_r2_suggestion' => $this->input->post('p_r2_suggestion'),   
            'p_r2_lea' => $this->input->post('p_r2_lea'),   
            'p_r2_rea' => $this->input->post('p_r2_rea'),   
            'p_r2_pd' => $this->input->post('p_r2_pd'),  

            'p_r2_lbcvad' => $this->input->post('p_r2_lbcvad'),
            'p_r2_lbcvan' => $this->input->post('p_r2_lbcvan'),
            'p_r2_rbcvad' => $this->input->post('p_r2_rbcvad'),
            'p_r2_rbcvan' => $this->input->post('p_r2_rbcvan'), 


            // 'p_r2_bifocal' => $this->input->post('p_r2_bifocal'),   
            // 'p_r2_progressive' => $this->input->post('p_r2_progressive'),   
            'p_r2_id' => $this->session->userdata('user_id'),
            'p_r2_date' => date("Y-m-d H:i:s"),  
        );
        // QA7 - Refraction II: keep only the fields this user may change.
        foreach ($editable as $f => $ok)
        {
            if(!$ok) unset($data[$f]);
        }
         
        $this->category->update(array('pa_id' => $pa->pa_id), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Refraction II Update Successfully.");
        echo json_encode($response);
        die; 
    }
 

    public function ajax_edit($id)
    {
        $data['get_data'] = $this->category->get_by_id((int) $id); 
        // QA7 - Refraction II: refuse users who may not change any field; tell the form which fields are editable.
        $data['editable'] = $this->_editable_fields($data['get_data']);
        if(!in_array(TRUE, $data['editable'], TRUE))
        {
            deny_json('You are not allowed to change Refraction II.');
        }
        $data['pa_id'] =  $data['get_data']->pa_id; 
        $data['p_r2_leds'] =  $data['get_data']->p_r2_leds; 
        $data['p_r2_ledc'] =  $data['get_data']->p_r2_ledc; 
        $data['p_r2_leda'] =  $data['get_data']->p_r2_leda; 
        $data['p_r2_lens'] =  $data['get_data']->p_r2_lens; 
        $data['p_r2_lenc'] =  $data['get_data']->p_r2_lenc; 
        $data['p_r2_lena'] =  $data['get_data']->p_r2_lena; 
        $data['p_r2_reds'] =  $data['get_data']->p_r2_reds; 
        $data['p_r2_redc'] =  $data['get_data']->p_r2_redc; 
        $data['p_r2_reda'] =  $data['get_data']->p_r2_reda; 
        $data['p_r2_rens'] =  $data['get_data']->p_r2_rens; 
        $data['p_r2_renc'] =  $data['get_data']->p_r2_renc; 
        $data['p_r2_rena'] =  $data['get_data']->p_r2_rena;  
        $data['p_r2_suggestion'] =  $data['get_data']->p_r2_suggestion;  
        $data['p_r2_lea'] =  $data['get_data']->p_r2_lea;  
        $data['p_r2_rea'] =  $data['get_data']->p_r2_rea;  
        $data['p_r2_pd'] =  $data['get_data']->p_r2_pd;  
 

        $data['p_r2_lbcvad'] =  $data['get_data']->p_r2_lbcvad;  
        $data['p_r2_lbcvan'] =  $data['get_data']->p_r2_lbcvan;  
        $data['p_r2_rbcvad'] =  $data['get_data']->p_r2_rbcvad;  
        $data['p_r2_rbcvan'] =  $data['get_data']->p_r2_rbcvan;  
 

        // $data['p_r2_bifocal'] =  $data['get_data']->p_r2_bifocal;  
        // $data['p_r2_progressive'] =  $data['get_data']->p_r2_progressive;  
        unset($data['get_data']); // the whole appointment row is not sent to the browser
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
            $heading = $f_date." ".$quality_services_info->s_name." Details"; 

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . $quality_services_info->s_code . '</td></tr>';   

            $html .= '<tr><th>Name</th><td>:</td><td>' . $quality_services_info->s_name . '</td><th>Left Eye - Distant - Sphere</th><td>:</td><td>' . $quality_services_info->p_r2_leds . '</td></tr>';   
            $html .= '<tr><th>Left Eye - Distant - Cylinder</th><td>:</td><td>' . $quality_services_info->p_r2_ledc . '</td><th>Left Eye - Distant - Axis</th><td>:</td><td>' . $quality_services_info->p_r2_leda . '</td></tr>';   
            
            $html .= '<tr><th>Left Eye - Near - Sphere</th><td>:</td><td>' . $quality_services_info->p_r2_lens . '</td><th>Left Eye - Near - Cylinder</th><td>:</td><td>' . $quality_services_info->p_r2_lenc . '</td></tr>'; 

            $html .= '<tr><th>Left Eye - Near - Axis</th><td>:</td><td>' . $quality_services_info->p_r2_lena . '</td><th>Right Eye - Distant - Sphere</th><td>:</td><td>' . $quality_services_info->p_r2_reds . '</td></tr>';

            $html .= '<tr><th>Right Eye - Distant - Cylinder</th><td>:</td><td>' . $quality_services_info->p_r2_redc . '</td><th>Right Eye - Distant - Axis</th><td>:</td><td>' . $quality_services_info->p_r2_reda . '</td></tr>'; 

            $html .= '<tr><th>Right Eye - Near - Sphere</th><td>:</td><td>' . $quality_services_info->p_r2_rens . '</td><th>Right Eye - Near - Cylinder</th><td>:</td><td>' . $quality_services_info->p_r2_renc . '</td></tr>'; 
              
            $html .= '<tr><th>Right Eye - Near - Axis</th><td>:</td><td>' . $quality_services_info->p_r2_rena . '</td><th>Pupillary Distance</th><td>:</td><td>' . $quality_services_info->p_r2_pd . '</td></tr>'; 
              
            $html .= '<tr><th>Left BCVA - Distant</th><td>:</td><td>' . $quality_services_info->p_r2_lbcvad . '</td><th>Left BCVA - Near</th><td>:</td><td>' . $quality_services_info->p_r2_lbcvan . '</td></tr>';    
            $html .= '<tr><th>Right BCVA - Distant</th><td>:</td><td>' . $quality_services_info->p_r2_rbcvad . '</td><th>Right BCVA - Near</th><td>:</td><td>' . $quality_services_info->p_r2_rbcvan . '</td></tr>'; 


            $html .= '<tr><th>Suggestion</th><td>:</td><td colspan="4">' . $quality_services_info->p_r2_suggestion . '</td></tr>';
            // $html .= '<tr><th>Bifocal</th><td>:</td><td>' . $quality_services_info->p_r2_bifocal . '</td><th>Progressive</th><td>:</td><td>' . $quality_services_info->p_r2_progressive . '</td></tr>';    

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }


    function get_prescription_details() 
    {
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 

            $f_date = date("d-m-Y", strtotime($quality_services_info->pa_date)); 
            $heading = $f_date." ".$quality_services_info->s_name." Prescription"; 

            $html .= '<table id="view-prescription-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><td align="center" colspan="5"><h4>MAHESHWARI EYE CARE HOSPITAL</h4> </td></tr>';   

            $html .= '<tr>
                            <th> </th>
                            <th>Sphere</th>
                            <th>Cylinder</th>
                            <th>Axis</th>
                            <th>Vision [Corrected]</th>
                        </tr>';   
            $html .= '<tr>
                            <th>Right Distant Vision</th>
                            <td>' . $quality_services_info->p_r2_reds . '</td>
                            <td>' . $quality_services_info->p_r2_redc . '</td>
                            <td>' . $quality_services_info->p_r2_reda . '</td>
                            <td>' . $quality_services_info->p_r2_rbcvad . '</td>
                        </tr>';  
            $html .= '<tr>
                            <th>Right Near Vision</th>
                            <td>' . $quality_services_info->p_r2_rens . '</td>
                            <td>' . $quality_services_info->p_r2_renc . '</td>
                            <td>' . $quality_services_info->p_r2_rena . '</td>
                            <td>' . $quality_services_info->p_r2_rbcvan . '</td>
                        </tr>';   
            $html .= '<tr><td colspan="5">&nbsp;</td></tr>'; 
            $html .= '<tr>
                            <th>Left Distant Vision</th>
                            <td>' . $quality_services_info->p_r2_leds . '</td>
                            <td>' . $quality_services_info->p_r2_ledc . '</td>
                            <td>' . $quality_services_info->p_r2_leda . '</td>
                            <td>' . $quality_services_info->p_r2_lbcvad . '</td>
                        </tr>';  
            $html .= '<tr>
                            <th>Left Near Vision</th>
                            <td>' . $quality_services_info->p_r2_lens . '</td>
                            <td>' . $quality_services_info->p_r2_lenc . '</td>
                            <td>' . $quality_services_info->p_r2_lena . '</td>
                            <td>' . $quality_services_info->p_r2_lbcvan . '</td>
                        </tr>';   
            $html .= '<tr><td colspan="5">&nbsp;</td></tr>'; 
            
            $html .= '<tr><th>Doctor’s suggestion</th><td colspan="4">' . $quality_services_info->p_r2_suggestion . '</td></tr>';  
            $html .= '<tr><td colspan="5">&nbsp;</td></tr>'; 

            $html .= '<tr><th>Pupillary Distance</th><td colspan="4">' . $quality_services_info->p_r2_pd . '</td></tr>';    
            $html .= '<tr><td colspan="5">&nbsp;</td></tr>'; 
            
            $html .= '<tr><td colspan="5">Usually, prescription is valid for four months from the day it is issued. </td></tr>';      

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
 
     
}
