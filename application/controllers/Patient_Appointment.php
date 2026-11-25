<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Patient_Appointment extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Patient_Appointment_Model');
        $this->load->model('Patient_Appointment_Model','category'); 
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("patient-appointment");
        $data['controller'] = base_url('patient-appointment');
        $data['page_title'] = "Patient Appointment - Q Circle";
        $data['heading'] = "Patient Appointment";
        $data['button_title'] = "Add New";
        $data["doctor_array"] = $this->Common->new_doctor_array(1, 'array'); 
        $data["product_array"] = $this->Common->pa_product_array(1, 'array'); 
        $data["time_array"] = $this->Common->pa_time_array(1, 'array'); 
        $data['main_content'] = 'Masters/patient-appointment';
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
            $row[] = $category->s_name;
            $row[] = $category->s_code; 
            $row[] = $category->pat_title;

            $get_date = strtotime($category->pa_date);   
            $current_date = strtotime(date("Y-m-d"));   
            if($get_date == $current_date)
            {
                $div_status_sub = "enable_div";                
            }
            else
            {
                $div_status_sub = "disable_div";
            }

            if($category->pa_in_time !== NULL && $category->pa_out_time === NULL)
            {
                $div_pa_in_time = "enable_div";
            }
            else
            {
                $div_pa_in_time = "disable_div";
            }

            if($category->pa_in_time == "")                
                $row[] = '<div class="d-flex '.$div_status_sub.'"> 
                    <div class="square-switch">
                        <input type="checkbox" id="square-switch'.$category->pa_id.'" switch="bool" onclick="patient_in('."'".$category->pa_id."'".')"/>
                        <label for="square-switch'.$category->pa_id.'" class="patient_not_in" data-off-label="Not In"></label>
                    </div>
                </div>';
            else                
                $row[] = date("g:i A", strtotime($category->pa_in_time));

            if($category->pa_out_time == "")                
                $row[] = '<div class="d-flex '.$div_pa_in_time.'"> 
                    <div class="square-switch">
                        <input type="checkbox" id="square-switch'.$category->pa_id.'" switch="bool" onclick="patient_out('."'".$category->pa_id."'".')"/>
                        <label for="square-switch'.$category->pa_id.'" class="patient_not_out" data-off-label="Not Out"></label>
                    </div>
                </div>';
            else
                $row[] = date("g:i A", strtotime($category->pa_out_time)); 

            $row[] = $category->pa_feedback;
             
            if($category->pa_presentation == "")
                $row[] = "---";
            else
                $row[] = '<a target="_blank" href="assets/docs/'.$category->pa_presentation.'">View</a>';  

            $row[] = '<div class="btn-group '.$div_pa_in_time.'">
                        <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Select <i class="mdi mdi-chevron-down"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item dic diagnostic_test" href="javascript:" data-id="'.$category->pa_id.'">Diagnostic Test</a>
                            <a class="dropdown-item dic history" href="javascript:" data-id="'.$category->pa_id.'">History</a> 
                            <a class="dropdown-item dic iop" href="javascript:" data-id="'.$category->pa_id.'">Intraocular Pressure</a> 
                            <a class="dropdown-item dic refraction" href="javascript:" data-id="'.$category->pa_id.'">Refraction II</a> 
                        </div>
                    </div>';
            $row[] = '<a class="delete_btn" data-id="'.$category->pa_id.'"><i class="bx bx-trash"></i></a>';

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

    public function getPAdata()
    {
        $times = array();
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
        $pa_date = DateTime::createFromFormat($formatInput, $this->input->post('pa_date'))->format($formatOutput);
        if($pa_date)
        {
            $con['conditions'] = array('pa_date'=>$pa_date);
            $times = $this->Patient_Appointment_Model->getPAdate($con);
        } 
        //   print_r($times);
        // die();
        // exit();
        echo json_encode($times); 
    }

    public function patient_in($id)
    {
        date_default_timezone_set('Asia/Calcutta');
        $user_id = $this->session->userdata('user_id');
        $data = array();
        $pa_in_time = date("H:i:s");
        $sql = "update ". TBL_PA ." set pa_in_time='".$pa_in_time."' where pa_id ='".$id."'";  
        $res = $this->db->query($sql);

        // $pa_date = $this->db->query("SELECT pa_id, pa_date FROM ". TBL_PA ." WHERE pa_id='".$id."'")->row()->pa_date;

        // $dr_data = array(
        //     // 'dr_d_id' => $this->input->post('dr_d_id'),  
        //     // 'dr_d_r_id' => $this->input->post('dr_d_r_id'), 
        //     'add_uid' => $this->session->userdata('user_id'),
        //     'add_date' => $pa_date, 
        // );
        // $this->db->insert(TBL_COUNSELLING, $dr_data);

        $data[] = "sucess";
        die(json_encode($data));
    }

    public function patient_out($id)
    {
        date_default_timezone_set('Asia/Calcutta');
        $user_id = $this->session->userdata('user_id');
        $data = array();
        $pa_out_time = date("H:i:s");
        $sql = "update ". TBL_PA ." set pa_out_time='".$pa_out_time."' where pa_id ='".$id."'";  
        $res = $this->db->query($sql);
        // $data[] = "sucess";
        // die(json_encode($data));


        // $user_id = $this->session->userdata('user_id');
        // $sql = "update ". TBL_AGRI_ORDER ." set o_p_accept='Yes', update_uid='".$user_id."' where o_id ='".$id."'";
        // $res = $this->db->query($sql);
        $response = array("status" => "ok", "pa_id" => $id, "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die;

        
    }

    public function get_data($id)
    { 
        $data['t_data'] = $this->category->get_product_data($id);  
        $data['pa_rate'] =  $data['t_data']->p_price; 
        $data['pa_gst'] =  $data['t_data']->p_gst; 
        echo json_encode($data);
    }

    public function ajax_add()
    {        
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
        $pa_date = DateTime::createFromFormat($formatInput, $this->input->post('pa_date'))->format($formatOutput);
        $pa_time = date("H:i:s", strtotime($this->input->post('pa_time')));
        $pa_doctor = $this->input->post('pa_doctor');

        $fetch_details = "";
        $sql_query = $this->db->query("select pa_id, pa_date, pa_time, pa_doctor from ". TBL_PA ." where pa_date='$pa_date' AND pa_time='$pa_time' AND pa_doctor='$pa_doctor'")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->pa_id;  
        }

        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Add", "message" => "This slot is booked by another patient, request to choose another date & time for confirm your Appointment.");
        }
        else
        { 
            $this->load->library('upload');
            $presentation = "";      
            if(!empty($_FILES['presentation']['name']) && count(array_filter($_FILES['presentation']['name'])) > 0)
            { 
                for($i = 0; $i < count($_FILES['presentation']['name']); $i++)
                { 
                    $_FILES['file1']['name']     = $_FILES['presentation']['name'][$i]; 
                    $_FILES['file1']['type']     = $_FILES['presentation']['type'][$i]; 
                    $_FILES['file1']['tmp_name'] = $_FILES['presentation']['tmp_name'][$i]; 
                    $_FILES['file1']['error']     = $_FILES['presentation']['error'][$i]; 
                    $_FILES['file1']['size']     = $_FILES['presentation']['size'][$i]; 
                     
                    $this->upload->initialize($this->set_upload_options()); 
                    if($this->upload->do_upload('file1'))
                    { 
                        $presentation_Data = $this->upload->data(); 
                        $presentation = $presentation_Data['file_name'];
                    }
                } 
            }  

            $p_img_doc = $this->input->post('p_img_doc');
            if($p_img_doc == "Old")
            { 
                $presentation_get = $this->db->query('SELECT pa_presentation FROM '. TBL_PA .' WHERE pa_presentation!="" order by pa_id desc')->row()->pa_presentation;
            }
            else
            {
                $presentation_get = $presentation;
            }


            $data = array(
                'pa_date' => $pa_date,  
                'pa_time' => $this->input->post('pa_time'), 
                'pa_doctor' => $this->input->post('pa_doctor'),  
                'pa_product' => $this->input->post('pa_product'),  
                'pa_rate' => $this->input->post('pa_rate'),   
                'pa_gst' => $this->input->post('pa_gst'),   
                'pa_presentation' => $presentation_get,   
                'pa_s_id' => $this->session->userdata('user_id'),
                'add_date' => date("Y-m-d H:i:s"),
                'date' => date("Y-m-d"),
                'time' => date("H:i:s"), 
            );
            $insert = $this->category->save($data);  


            $im_unique_id = $this->db->query('SELECT pa_id FROM '. TBL_PA .' WHERE publish="1" order by pa_id desc')->row()->pa_id;

            $income_data = array(  
                'im_unique_id' => $im_unique_id, 
                // 'im_sub_vertical' => "PA", 
                // 'im_p_id' => "3", 
                'im_vertical_short_code' => "PA", 
                'im_p_id' => $this->input->post('pa_product'),  
                'im_pa_qty' => "1",  
                'im_pa_rate' => $this->input->post('pa_rate'),   
                'im_pa_gst' => $this->input->post('pa_gst'),   
                'im_pa_amount' => $this->input->post('pa_rate'), 
                'add_uid' => $this->session->userdata('user_id'),
                'add_date' => date("Y-m-d H:i:s"),
                'date' => date("Y-m-d"),
                'time' => date("H:i:s"), 
            );
            $this->category->save_income($income_data); 

            $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully."); 



        }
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
        $config['max_size'] = '5000';
        $config['encrypt_name'] = TRUE; 
        return $config;
    }

    // public function ajax_edit($id)
    // {
    //     $data['l_data'] = $this->category->get_by_id($id);
    //     if(!empty($data['l_data']->l_dt))  { $l_dt = date("d M, Y", strtotime($data['l_data']->l_dt));  }
    //     $data['l_id'] =  $data['l_data']->l_id;
    //     $data['l_s_id'] =  $data['l_data']->l_s_id;
    //     $data['l_substitute_id'] =  $data['l_data']->l_substitute_id;
    //     $data['l_dt'] =  $l_dt;
    //     $data['l_remarks'] =  $data['l_data']->l_remarks; 
    //     echo json_encode($data);
    // }

    public function ajax_update()
    { 
        date_default_timezone_set('Asia/Calcutta');  
        $this->input->post('pa_feedback');
        $data = array(
            'pa_feedback' => $this->input->post('pa_feedback'),
            'pa_feedback_date_time' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('pa_id' => $this->input->post('pa_id')), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Feedback Update Successfully.");
         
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

    public function ajax_delete($id)
    {         

        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        $this->category->delete_income_by_id($id); 
        echo json_encode($response);  
        die;
    }

    public function iop($id)
    {      
        date_default_timezone_set('Asia/Calcutta'); 
        $data = array( 
            'pa_id' => $id,
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"), 
        );
        $this->db->insert(TBL_IP, $data); 
        $this->db->query("update ". TBL_PA ." set pa_publish='0' where pa_id ='".$id."'");  

        $response = array("status" => "ok", "heading" => "Success", "message" => "Successfully.");
        echo json_encode($response);  
        die;
    }

    public function diagnostic_test($id)
    {      
        date_default_timezone_set('Asia/Calcutta'); 
        $data = array( 
            'pa_id' => $id,
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"), 
        );
        $this->db->insert(TBL_DIAGNOSIS_TEST, $data); 
        $this->db->query("update ". TBL_PA ." set pa_publish='0' where pa_id ='".$id."'");  

        $response = array("status" => "ok", "heading" => "Success", "message" => "Successfully.");
        echo json_encode($response);  
        die;
    }

    public function history($id)
    {      
        date_default_timezone_set('Asia/Calcutta'); 
        $data = array(  
            'pa_h_s_id' => $this->session->userdata('user_id'),
            'pa_h_date' => date("Y-m-d H:i:s"), 
            'pa_publish' => '0', 
        );
        $this->category->update(array('pa_id' => $id), $data);  
        $response = array("status" => "ok", "heading" => "Success", "message" => "Successfully.");
        echo json_encode($response);  
        die;
    }

    public function refraction($id)
    {      
        date_default_timezone_set('Asia/Calcutta'); 
        $data = array(  
            'p_r2_id' => $this->session->userdata('user_id'),
            'p_r2_date' => date("Y-m-d H:i:s"), 
            'pa_publish' => '0', 
        );
        $this->category->update(array('pa_id' => $id), $data);  
        $response = array("status" => "ok", "heading" => "Success", "message" => "Successfully.");
        echo json_encode($response);  
        die;
    }

    public function counselling($id)
    {      
        date_default_timezone_set('Asia/Calcutta');   
        $data = array( 
            'pa_id' => $id,
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"), 
        );
        $this->db->insert(TBL_COUNSELLING, $data);

        $this->db->query("update ". TBL_PA ." set pa_publish='0' where pa_id ='".$id."'");

        $response = array("status" => "ok", "heading" => "Success", "message" => "Successfully.");
        echo json_encode($response);  
        die;
    }
     
}
