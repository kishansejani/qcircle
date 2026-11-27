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
        // QA1 - Patient Appointment: Presentation - Add / Edit: Administrator; In / Out - Edit: 6;
        // Feedback - View: Administrator; Forward - View: 6.
        $data["can_presentation"] = rule_can_change('Administrator');
        $data["can_edit_inout"] = rule_can_change('6');
        $data["can_view_feedback"] = rule_can_view('Administrator');
        $data["can_view_forward"] = rule_can_view('6');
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
            $row[] = html_escape($category->s_name);
            $row[] = html_escape($category->s_code);
            $row[] = html_escape($category->pat_title);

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

            // QA1 - Patient Appointment: Feedback - View: Administrator.
            if(rule_can_view('Administrator'))
                $row[] = html_escape($category->pa_feedback);

            if($category->pa_presentation == "")
                $row[] = "---";
            else
                $row[] = '<a target="_blank" href="assets/docs/'.html_escape($category->pa_presentation).'">View</a>';

            // QA1 - Patient Appointment: Forward - View: 6 (Administrator views).
            if(rule_can_view('6'))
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
            // Action: Edit (own appointment / Administrator for Date, Time, Doctor, Product; 6 for In / Out), Delete as before.
            $action = '';
            if($this->can_edit_main($category) || rule_can_change('6'))
            {
                $action .= '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a> ';
            }
            $action .= '<a class="delete_btn" data-id="'.$category->pa_id.'"><i class="bx bx-trash"></i></a>';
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

    // QA1 - Patient Appointment: Date, Doctor, Product, Time, Feedback - Edit: All (own appointment; Administrator any).
    private function can_edit_main($pa)
    {
        return $pa && (is_admin_user() || (int) $pa->pa_s_id === (int) $this->session->userdata('user_id'));
    }

    // Lock - Patient Appointment: all data must be pinned. Date, Time, Doctor and Product are required
    // on Add and Edit; the save is refused (module's "not" JSON) when any of them is empty or invalid.
    private function pinned_main_fields($heading)
    {
        $date_obj = DateTime::createFromFormat('d M, Y', (string) $this->input->post('pa_date'));
        $missing = array();
        if(!$date_obj) { $missing[] = 'Date'; }
        if((int) $this->input->post('pa_time') <= 0) { $missing[] = 'Time'; }
        if((int) $this->input->post('pa_doctor') <= 0) { $missing[] = 'Doctor'; }
        if((int) $this->input->post('pa_product') <= 0) { $missing[] = 'Product'; }
        if($missing)
        {
            echo json_encode(array("status" => "not", "heading" => $heading, "message" => "Please fill all fields: ".implode(', ', $missing)."."));
            die;
        }
        return array($date_obj->format('Y-m-d'), (int) $this->input->post('pa_time'), (int) $this->input->post('pa_doctor'));
    }

    // QA1 - Patient Appointment: Forward - Add: User, View: 6 (only those who see the Forward column can use it).
    private function guard_forward()
    {
        if(!rule_can_view('6') || !rule_can_change('User'))
        {
            deny_json('You are not allowed to forward this appointment.');
        }
    }

    // Rate / GST are Application [Patient Appointment: Product]: always taken from the product, never from POST.
    private function product_rate($p_id)
    {
        $product = $this->category->get_product_data((int) $p_id);
        return array($product ? $product->p_price : 0, $product ? $product->p_gst : 0);
    }

    public function patient_in($id)
    {
        // QA1 - Patient Appointment: In - Add: User (first time), Edit: 6 (changing a time already set).
        $id = (int) $id;
        $pa = $this->category->get_by_id($id);
        if(!$pa || ($pa->pa_in_time !== NULL && !rule_can_change('6')) || !rule_can_change('User'))
        {
            deny_json('You are not allowed to change the In time.');
        }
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
        // QA1 - Patient Appointment: Out - Add: User (first time), Edit: 6 (changing a time already set).
        $id = (int) $id;
        $pa = $this->category->get_by_id($id);
        if(!$pa || ($pa->pa_out_time !== NULL && !rule_can_change('6')) || !rule_can_change('User'))
        {
            deny_json('You are not allowed to change the Out time.');
        }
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
        // Lock - Patient Appointment: all data must be pinned (Date, Time, Doctor, Product).
        list($pa_date, $pa_time, $pa_doctor) = $this->pinned_main_fields("Not Add");

        // Slots: two patients cannot book the same slot (same Date + Time + Doctor).
        $fetch_details = "";
        $sql_query = $this->db->query("SELECT pa_id FROM ". TBL_PA ." WHERE pa_date = ? AND pa_time = ? AND pa_doctor = ?",
            array($pa_date, $pa_time, $pa_doctor))->row(); 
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
            // QA1 - Patient Appointment: Presentation - Add: Administrator; for others the latest presentation is used, as by default.
            if(!rule_can_change('Administrator'))
            {
                $p_img_doc = "Old";
            }
            // Lock - all data must be pinned: "New Document" needs an uploaded presentation.
            if($p_img_doc == "New" && $presentation == "")
            {
                echo json_encode(array("status" => "not", "heading" => "Not Add", "message" => "Please upload the presentation (jpg, png, pdf or pptx)."));
                die;
            }
            if($p_img_doc == "Old")
            { 
                $presentation_get = $this->db->query('SELECT pa_presentation FROM '. TBL_PA .' WHERE pa_presentation!="" order by pa_id desc')->row()->pa_presentation;
            }
            else
            {
                $presentation_get = $presentation;
            }


            list($pa_rate, $pa_gst) = $this->product_rate($this->input->post('pa_product'));
            $data = array(
                'pa_date' => $pa_date,
                'pa_time' => $this->input->post('pa_time'),
                'pa_doctor' => $this->input->post('pa_doctor'),
                'pa_product' => $this->input->post('pa_product'),
                'pa_rate' => $pa_rate,
                'pa_gst' => $pa_gst,      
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
                'im_pa_qty' => "1",  // Quantity: One
                'im_pa_rate' => $pa_rate,
                'im_pa_gst' => $pa_gst,
                'im_pa_amount' => $pa_rate,  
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

    // Fields of one appointment for the Edit form, limited to what this user may edit (QA1 - Patient Appointment).
    public function ajax_edit($id)
    {
        $pa = $this->category->get_by_id((int) $id);
        $can_main = $this->can_edit_main($pa);
        $can_inout = $pa && rule_can_change('6');
        if(!$can_main && !$can_inout)
        {
            deny_json('You are not allowed to edit this appointment.');
        }
        $data = array('pa_id' => $pa->pa_id, 'can_main' => $can_main, 'can_inout' => $can_inout,
            'can_presentation' => $can_main && rule_can_change('Administrator'));
        if($can_main)
        {
            $data['pa_date'] = $pa->pa_date ? date("d M, Y", strtotime($pa->pa_date)) : '';
            $data['pa_time'] = $pa->pa_time;
            $data['pa_doctor'] = $pa->pa_doctor;
            $data['pa_product'] = $pa->pa_product;
            $data['pa_rate'] = $pa->pa_rate;
            $data['pa_gst'] = $pa->pa_gst;
        }
        if($can_inout)
        {
            $data['pa_in_time'] = $pa->pa_in_time ? substr($pa->pa_in_time, 0, 5) : '';
            $data['pa_out_time'] = $pa->pa_out_time ? substr($pa->pa_out_time, 0, 5) : '';
        }
        echo json_encode($data);
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        if($this->input->post('edit_pa_id') !== NULL)
        {
            $this->edit_appointment();
        }
        // QA1 - Patient Appointment: Feedback - Add: User (first feedback), Edit: All (own appointment; Administrator any).
        $pa = $this->category->get_by_id((int) $this->input->post('pa_id'));
        if(!$pa || ($pa->pa_feedback !== NULL && $pa->pa_feedback !== '' && !$this->can_edit_main($pa)) || !rule_can_change('User'))
        {
            deny_json('You are not allowed to change this feedback.');
        }
        // Lock - all data must be pinned: the feedback rating is required.
        if(trim((string) $this->input->post('pa_feedback')) === '')
        {
            echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => "Please give your feedback."));
            die;
        }
        $data = array(
            'pa_feedback' => $this->input->post('pa_feedback'),
            'pa_feedback_date_time' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('pa_id' => (int) $pa->pa_id), $data);  
        $response = array("status" => "ok", "heading" => "Update", "message" => "Feedback Update Successfully.");
         
        echo json_encode($response);
        die;
    }

    // Edit form (QA1 - Patient Appointment). Name / Identification / Rate are Application and never taken from POST.
    private function edit_appointment()
    {
        $pa = $this->category->get_by_id((int) $this->input->post('edit_pa_id'));
        $can_main = $this->can_edit_main($pa);
        $can_inout = $pa && rule_can_change('6');
        if(!$can_main && !$can_inout)
        {
            deny_json('You are not allowed to edit this appointment.');
        }
        $data = array();
        if($can_main)
        {
            // Date, Time, Doctor, Product - Edit: All. Lock: all data must be pinned.
            list($pa_date, $pa_time, $pa_doctor) = $this->pinned_main_fields("Not Update");
            $pa_product = (int) $this->input->post('pa_product');
            $new_presentation = rule_can_change('Administrator') && $this->input->post('p_img_doc') == "New";
            if($new_presentation && (empty($_FILES['presentation']['name']) || count(array_filter((array) $_FILES['presentation']['name'])) == 0))
            {
                echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => "Please upload the presentation (jpg, png, pdf or pptx)."));
                die;
            }
            $booked = $this->db->query("SELECT pa_id FROM ". TBL_PA ." WHERE pa_date = ? AND pa_time = ? AND pa_doctor = ? AND pa_id != ?",
                array($pa_date, $pa_time, $pa_doctor, (int) $pa->pa_id))->row();
            if($booked)
            {
                echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => "This slot is booked by another patient, request to choose another date & time for confirm your Appointment."));
                die;
            }
            list($pa_rate, $pa_gst) = $this->product_rate($pa_product);
            $data['pa_date'] = $pa_date;
            $data['pa_time'] = $pa_time;
            $data['pa_doctor'] = $pa_doctor;
            $data['pa_product'] = $pa_product;
            $data['pa_rate'] = $pa_rate;
            $data['pa_gst'] = $pa_gst;
            // Keep the income entry of this appointment in step with its product (Quantity: One).
            $this->db->where('im_vertical_short_code', "PA")->where('im_unique_id', (int) $pa->pa_id)
                ->update(TBL_INCOME, array('im_p_id' => $pa_product, 'im_pa_qty' => "1", 'im_pa_rate' => $pa_rate, 'im_pa_gst' => $pa_gst, 'im_pa_amount' => $pa_rate));

            // Presentation - Edit: Administrator (a new document replaces the old one; otherwise it stays).
            if(rule_can_change('Administrator') && $this->input->post('p_img_doc') == "New"
                && !empty($_FILES['presentation']['name']) && count(array_filter($_FILES['presentation']['name'])) > 0)
            {
                $this->load->library('upload');
                $_FILES['file1'] = array('name' => $_FILES['presentation']['name'][0], 'type' => $_FILES['presentation']['type'][0],
                    'tmp_name' => $_FILES['presentation']['tmp_name'][0], 'error' => $_FILES['presentation']['error'][0], 'size' => $_FILES['presentation']['size'][0]);
                $this->upload->initialize($this->set_upload_options());
                if($this->upload->do_upload('file1'))
                {
                    $uploaded = $this->upload->data();
                    $data['pa_presentation'] = $uploaded['file_name'];
                }
            }
        }
        if($can_inout)
        {
            // In / Out - Edit: 6.
            foreach(array('pa_in_time', 'pa_out_time') as $field)
            {
                $value = trim((string) $this->input->post($field));
                $data[$field] = preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $value) ? date("H:i:s", strtotime($value)) : NULL;
            }
        }
        $data['update_uid'] = $this->session->userdata('user_id');
        $data['update_date'] = date("Y-m-d H:i:s");
        $this->category->update(array('pa_id' => (int) $pa->pa_id), $data);
        echo json_encode(array("status" => "ok", "heading" => "Update", "message" => "Appointment Update Successfully."));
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
        $this->category->delete_by_id((int) $id);
        $this->category->delete_income_by_id((int) $id);  
        echo json_encode($response);  
        die;
    }

    public function iop($id)
    {      
        $this->guard_forward();
        $id = (int) $id;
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
        $this->guard_forward();
        $id = (int) $id;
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
        $this->guard_forward();
        $id = (int) $id;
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
        $this->guard_forward();
        $id = (int) $id;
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
        $this->guard_forward();
        $id = (int) $id;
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
