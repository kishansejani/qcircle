<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Counselling extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Counselling_Model');
        $this->load->model('Counselling_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("counselling");
        $data['controller'] = base_url('counselling');
        $data['page_title'] = "Counselling - Q Circle";
        $data['heading'] = "Counselling";
        $data['button_title'] = "Add New";
        $data["product_array"] = $this->Common->cg_product_array(1, 'array'); 
        $data["eye_array"] = $this->Common->eye_array(1, 'array'); 
        $data["doctor_array"] = $this->Common->new_doctor_array(1, 'array'); 
        $data["conversion_array"] = $this->Common->diagnosis_array(1, 'array'); 

        $data["blood_sugar_array"] = $this->Common->counselling_bs_array(1, 'array'); 
        $data["residual_cylinder_array"] = $this->Common->counselling_rc_array(1, 'array'); 
        $data["diopter_array"] = $this->Common->counselling_d_array(1, 'array'); 

        // $data['main_content'] = 'Masters/counselling';
        $u_type = $this->session->userdata('u_type');
        if($u_type == "Admin")
        {
            $data['main_content'] = 'Masters/counselling';    
        }
        else
        {
            $data['main_content'] = 'Masters/counselling-feedback';    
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
            if($category->update_date == "") $row[] = ""; 
            else $row[] = date("d-m-Y", strtotime($category->update_date));

              
            $row[] = '<a type="button" data-id="'.$category->cg_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.$category->s_name.'</a> '; 
            $row[] = $category->s_code; 
            $row[] = $category->p_name; 
            
            if($category->cg_date_2 == "") $row[] = ""; 
            else $row[] = date("d-m-Y", strtotime($category->cg_date_2));   

            if($category->cg_time == "")  $row[] = ""; 
            else  $row[] = date("g:i A", strtotime($category->cg_time));  

            $row[] = $category->doctor;

            
            $cg_query = $this->db->query('SELECT * FROM '. TBL_COUNSELLING .' where cg_accept="Yes" and publish="1"');
            $total_cg = $cg_query->num_rows(); 

            $dr_query = $this->db->query('SELECT * FROM '. TBL_COUNSELLING .' where status="1"');
            $total_dr = $dr_query->num_rows(); 

            if($total_cg > 0 && $total_dr > 0)
                $row[] = round((($total_cg / $total_dr) * 100), 2)." %";
            else
                $row[] =  "0 %";

            // $row[] = '<a target="_blank" href="assets/docs/'.$category->cg_presentation.'">View</a>';
            // $row[] = '<a target="_blank" href="assets/docs/'.$category->cg_consent.'">View</a>'; 
            $row[] = $category->p_price;  
            $row[] = $category->cg_accept;  


            $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->cg_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>';
            $row[] = '<a class="delete_btn" data-id="'.$category->cg_id.'"><i class="bx bx-trash"></i></a>';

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
        $data['cg_gst'] =  $data['t_data']->p_gst; 
        echo json_encode($data);
    }

    public function ajax_update()
    {        
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $cg_date_2 = DateTime::createFromFormat($formatInput, $this->input->post('cg_date_2'))->format($formatOutput);

        $this->load->library('upload');
        $get_cg_presentation = $this->input->post('get_cg_presentation');
        $get_cg_consent = $this->input->post('get_cg_consent');
        $cg_special_consent = $this->input->post('cg_special_consent');
        $get_cg_consent_ii = $this->input->post('get_cg_consent_ii');
        $cg_b_scan = $this->input->post('cg_b_scan');
        $get_cg_b_scan_report = $this->input->post('get_cg_b_scan_report');       


        $presentation = "";       
        $cg_consent = "";       
        $cg_consent_ii = "";       
        $cg_b_scan_report = ""; 

        if($cg_special_consent == "No")
        {
            if(!empty($get_cg_consent_ii))
            {
                $consent_ii_file_path = DOC_PATH."/".$get_cg_consent_ii;                
                // unlink("$consent_ii_file_path");

            }
        }

        if($cg_b_scan == "No")
        {            
            if(!empty($get_cg_b_scan_report))
            {
                $file_path = DOC_PATH."/".$get_cg_b_scan_report;                
                // unlink("$file_path");
            } 
        }  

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
        else
        {
            $presentation = $get_cg_presentation; 
        }

        $p_img_doc = $this->input->post('p_img_doc');
        if($p_img_doc == "Old")
        { 
            $presentation_get = $this->db->query('SELECT cg_id, cg_presentation FROM '. TBL_COUNSELLING .' WHERE cg_presentation!="" order by cg_id desc')->row()->cg_presentation;
        }
        else
        {
            $presentation_get = $presentation;
        }

        if(!empty($_FILES['cg_consent']['name']) && count(array_filter($_FILES['cg_consent']['name'])) > 0)
        { 
            for($i = 0; $i < count($_FILES['cg_consent']['name']); $i++)
            { 
                $_FILES['file2']['name']     = $_FILES['cg_consent']['name'][$i]; 
                $_FILES['file2']['type']     = $_FILES['cg_consent']['type'][$i]; 
                $_FILES['file2']['tmp_name'] = $_FILES['cg_consent']['tmp_name'][$i]; 
                $_FILES['file2']['error']     = $_FILES['cg_consent']['error'][$i]; 
                $_FILES['file2']['size']     = $_FILES['cg_consent']['size'][$i]; 
                 
                $this->upload->initialize($this->set_upload_options()); 
                if($this->upload->do_upload('file2'))
                { 
                    $cg_consent_Data = $this->upload->data(); 
                    $cg_consent = $cg_consent_Data['file_name'];
                }
            } 
        }  
        else
        {
            $cg_consent = $get_cg_consent; 
        }

        if(!empty($_FILES['cg_consent_ii']['name']) && count(array_filter($_FILES['cg_consent_ii']['name'])) > 0)
        { 
            for($i = 0; $i < count($_FILES['cg_consent_ii']['name']); $i++)
            { 
                $_FILES['file2']['name']     = $_FILES['cg_consent_ii']['name'][$i]; 
                $_FILES['file2']['type']     = $_FILES['cg_consent_ii']['type'][$i]; 
                $_FILES['file2']['tmp_name'] = $_FILES['cg_consent_ii']['tmp_name'][$i]; 
                $_FILES['file2']['error']     = $_FILES['cg_consent_ii']['error'][$i]; 
                $_FILES['file2']['size']     = $_FILES['cg_consent_ii']['size'][$i]; 
                 
                $this->upload->initialize($this->set_upload_options()); 
                if($this->upload->do_upload('file2'))
                { 
                    $cg_consent_ii_Data = $this->upload->data(); 
                    $cg_consent_ii = $cg_consent_ii_Data['file_name'];
                }
            } 
        }  
        else
        {
            $cg_consent_ii = $get_cg_consent_ii; 
        }

        if(!empty($_FILES['cg_b_scan_report']['name']) && count(array_filter($_FILES['cg_b_scan_report']['name'])) > 0)
        { 
            for($i = 0; $i < count($_FILES['cg_b_scan_report']['name']); $i++)
            { 
                $_FILES['file2']['name']     = $_FILES['cg_b_scan_report']['name'][$i]; 
                $_FILES['file2']['type']     = $_FILES['cg_b_scan_report']['type'][$i]; 
                $_FILES['file2']['tmp_name'] = $_FILES['cg_b_scan_report']['tmp_name'][$i]; 
                $_FILES['file2']['error']     = $_FILES['cg_b_scan_report']['error'][$i]; 
                $_FILES['file2']['size']     = $_FILES['cg_b_scan_report']['size'][$i]; 
                 
                $this->upload->initialize($this->set_upload_options()); 
                if($this->upload->do_upload('file2'))
                { 
                    $cg_b_scan_Data = $this->upload->data(); 
                    $cg_b_scan_report = $cg_b_scan_Data['file_name'];
                }
            } 
        }  
        else
        {
            $cg_b_scan_report = $get_cg_b_scan_report; 
        }


        



        $data = array(
            'cg_qp_id' => $this->input->post('cg_qp_id'),  
            'cg_presentation' => $presentation_get,
            'cg_consent' => $cg_consent,
            'cg_consent_ii' => $cg_consent_ii,
            'cg_b_scan_report' => $cg_b_scan_report,
            'cg_date_2' => $cg_date_2,
            'cg_time' => date("H:i:s", strtotime($this->input->post('cg_time'))),
            'cg_rcl' => $this->input->post('cg_rcl'),
            'cg_rcr' => $this->input->post('cg_rcr'),
            'cg_diopter' => $this->input->post('cg_diopter'),
            'cg_eye' => $this->input->post('cg_eye'),
            'cg_d_r_id' => $this->input->post('cg_d_r_id'),
            // 'cg_dr_id' => $this->input->post('cg_dr_id'),
            'cg_aust_anti' => $this->input->post('cg_aust_anti'),
            'cg_hiv' => $this->input->post('cg_hiv'),
            'cg_fbs' => $this->input->post('cg_fbs'),
            'cg_ppbs' => $this->input->post('cg_ppbs'),
            'cg_topography' => $this->input->post('cg_topography'),
            'cg_oct' => $this->input->post('cg_oct'),
            'cg_arthritis' => $this->input->post('cg_arthritis'),
            'cg_rate' => $this->input->post('cg_rate'),
            'cg_gst' => $this->input->post('cg_gst'),
            'cg_blood_thinner' => $this->input->post('cg_blood_thinner'),
            'cg_cardiac_history' => $this->input->post('cg_cardiac_history'),
            'cg_drug_reaction' => $this->input->post('cg_drug_reaction'),
            'cg_special_consent' => $this->input->post('cg_special_consent'),
            'cg_b_scan' => $this->input->post('cg_b_scan'),

            'cg_accept' => $this->input->post('cg_accept'),

            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );
        // $insert = $this->category->save($data);         
        $this->category->update(array('cg_id' => $this->input->post('cg_id')), $data); 

        $im_unique_id = $this->input->post('cg_id');
        $get_im_id = "";
        $sql_query = $this->db->query("select im_id, im_vertical_short_code, im_unique_id from ". TBL_INCOME ." where  im_vertical_short_code='CG' AND im_unique_id='$im_unique_id'")->row(); 
        if (isset($sql_query)) 
        {
            $get_im_id =  $sql_query->im_id;  
        }

        if(!empty($get_im_id))
        {
            $income_data = array(   
                'im_p_id' => $this->input->post('cg_qp_id'),  
                'im_pa_qty' => "1",  
                'im_pa_rate' => $this->input->post('cg_rate'),   
                'im_pa_gst' => $this->input->post('cg_gst'),   
                'im_pa_amount' => $this->input->post('cg_rate'), 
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
                'im_vertical_short_code' => "CG",                 
                'im_p_id' => $this->input->post('cg_qp_id'),  
                'im_pa_qty' => "1",  
                'im_pa_rate' => $this->input->post('cg_rate'),   
                'im_pa_gst' => $this->input->post('cg_gst'),   
                'im_pa_amount' => $this->input->post('cg_rate'), 
                'add_uid' => $this->session->userdata('user_id'),
                'add_date' => date("Y-m-d H:i:s"),
                'date' => date("Y-m-d"),
                'time' => date("H:i:s"), 
            );
            $this->category->save_income($income_data);
        }
        $response = array("status" => "ok", "heading" => "Add", "message" => "Data Update Successfully."); 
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

    public function ajax_edit($id)
    {
        $data['cg_data'] = $this->category->get_by_id($id); 
        $data['cg_id'] =  $data['cg_data']->cg_id; 
        $data['cg_qp_id'] =  $data['cg_data']->cg_qp_id;  

        if(!empty($data['cg_data']->cg_date_2))  { $cg_date_2 = date("d M, Y", strtotime($data['cg_data']->cg_date_2));  }
        else { $cg_date_2 = ""; }
        if(!empty($data['cg_data']->cg_time))  { $cg_time = date("g:i A", strtotime($data['cg_data']->cg_time));  } 
        else { $cg_time = ""; }

        $data['cg_date_2'] =  $cg_date_2; 
        $data['cg_time'] =  $cg_time; 

        $data['cg_rcl'] =  $data['cg_data']->cg_rcl; 
        $data['cg_rcr'] =  $data['cg_data']->cg_rcr; 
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
        $data['cg_rate'] =  $data['cg_data']->cg_rate; 
        $data['cg_gst'] =  $data['cg_data']->cg_gst; 
        $data['cg_accept'] =  $data['cg_data']->cg_accept; 
        $data['cg_consent'] =  $data['cg_data']->cg_consent; 
        
        $data['cg_blood_thinner'] =  $data['cg_data']->cg_blood_thinner; 
        $data['cg_cardiac_history'] =  $data['cg_data']->cg_cardiac_history; 
        $data['cg_drug_reaction'] =  $data['cg_data']->cg_drug_reaction; 
        $data['cg_special_consent'] =  $data['cg_data']->cg_special_consent; 
        $data['cg_consent_ii'] =  $data['cg_data']->cg_consent_ii; 
        $data['cg_b_scan'] =  $data['cg_data']->cg_b_scan; 
        $data['cg_b_scan_report'] =  $data['cg_data']->cg_b_scan_report; 

        $data['cg_presentation'] =  $data['cg_data']->cg_presentation; 

        echo json_encode($data);
    }

    // public function ajax_update()
    // {
    //     $formatInput = 'd M, Y';
    //     $formatOutput = 'Y-m-d';
    //     $l_dt = DateTime::createFromFormat($formatInput, $this->input->post('l_dt'))->format($formatOutput);
        
    //     $data = array(
    //         'l_s_id' => $this->input->post('l_s_id'),  
    //         'l_substitute_id' => $this->input->post('l_substitute_id'),  
    //         'l_dt' => $l_dt,
    //         'l_remarks' => $this->input->post('l_remarks'), 
    //         'update_uid' => $this->session->userdata('user_id'),
    //         'update_date' => date("Y-m-d H:i:s"),  
    //     );
    //     $this->category->update(array('l_id' => $this->input->post('l_id')), $data); 
    //     $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
    //     echo json_encode($response);
    //     die;        
    // }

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
            $heading = $f_date." ".$quality_services_info->s_name." Details"; 

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . $quality_services_info->s_code . '</td></tr>';   

            $html .= '<tr><th>Name</th><td>:</td><td>' . $quality_services_info->s_name . '</td><th>Product</th><td>:</td><td>' . $quality_services_info->p_name . '</td></tr>';   

            if($quality_services_info->cg_date_2 == "") $cg_date_2 = ""; 
            else $cg_date_2 = date("d-m-Y", strtotime($quality_services_info->cg_date_2));   

            if($quality_services_info->cg_time == "")  $cg_time = ""; 
            else  $cg_time = date("g:i A", strtotime($quality_services_info->cg_time));

            $html .= '<tr><th>Date II</th><td>:</td><td>' . $cg_date_2 . '</td><th>Time</th><td>:</td><td>' . $cg_time . '</td></tr>';   


            $html .= '<tr><th>Residual Cylinder - Left</th><td>:</td><td>' . $quality_services_info->cg_rcl . '</td><th>Residual Cylinder - Right</th><td>:</td><td>' . $quality_services_info->cg_rcr . '</td></tr>';    
            $html .= '<tr><th>Diopter </th><td>:</td><td>' . $quality_services_info->cg_diopter . '</td><th>Eye </th><td>:</td><td>' . $quality_services_info->e_name . '</td></tr>';  
 
            if($quality_services_info->cg_presentation == "")
                $cg_presentation = "---";
            else
                $cg_presentation = '<a target="_blank" href="assets/docs/'.$quality_services_info->cg_presentation.'">View</a>'; 
            

            if($quality_services_info->cg_consent == "")
                $cg_consent = "---";
            else
                $cg_consent = '<a target="_blank" href="assets/docs/'.$quality_services_info->cg_consent.'">View</a>';

            if($quality_services_info->cg_special_consent == "No")
                $cg_consent_ii = "---";
            else
                $cg_consent_ii = '<a target="_blank" href="assets/docs/'.$quality_services_info->cg_consent_ii.'">View</a>'; 

            if($quality_services_info->cg_b_scan == "No")
                $cg_b_scan_report = "---";
            else
                $cg_b_scan_report = '<a target="_blank" href="assets/docs/'.$quality_services_info->cg_b_scan_report.'">View</a>'; 

            $cg_query = $this->db->query('SELECT * FROM counselling where cg_accept="Yes"');
            $total_cg = $cg_query->num_rows(); 

            $dr_query = $this->db->query('SELECT * FROM diagnosis_referral where publish="1"');
            $total_dr = $dr_query->num_rows(); 

            if($total_cg > 0 && $total_dr > 0)
                $coversion = round((($total_cg / $total_dr) * 100), 2)." %";
            else
                $coversion =  "0 %"; 


            if($quality_services_info->cg_d_r_id > 0)
                $doctor_name = $this->db->query('SELECT s_id, s_name FROM '. TBL_STAKEHOLDER .' WHERE s_id='.$quality_services_info->cg_d_r_id.' ')->row()->s_name;
            else
                $doctor_name = "";

            $html .= '<tr><th>Doctor </th><td>:</td><td>' . $doctor_name . '</td><th>Conversion </th><td>:</td><td>' . $coversion . '</td></tr>';

            $html .= '<tr><th>Presentation </th><td>:</td><td>' . $cg_presentation . '</td><th>Australia Antigen</th><td>:</td><td>' . $quality_services_info->cg_aust_anti . '</td></tr>';   
            $html .= '<tr><th>Human Immunodeficiency Virus </th><td>:</td><td>' . $quality_services_info->cg_hiv . '</td><th>Fasting Blood Sugar</th><td>:</td><td>' . $quality_services_info->cg_fbs . '</td></tr>';   
            $html .= '<tr><th>Post Prandial Blood Sugar </th><td>:</td><td>' . $quality_services_info->cg_ppbs . '</td><th>Topography</th><td>:</td><td>' . $quality_services_info->cg_topography . '</td></tr>';   
            $html .= '<tr><th>Optical Coherence Tomography </th><td>:</td><td>' . $quality_services_info->cg_oct . '</td><th>Consent</th><td>:</td><td>' . $cg_consent . '</td></tr>';   
            $html .= '<tr><th>Arthritis </th><td>:</td><td>' . $quality_services_info->cg_arthritis . '</td><th>Rate</th><td>:</td><td>' . $quality_services_info->p_price . '</td></tr>';  
            $html .= '<tr><th>Accept </th><td>:</td><td>' . $quality_services_info->cg_accept . '</td><th>Quantity</th><td>:</td><td>' . $quality_services_info->cg_qty . '</td></tr>'; 

            $html .= '<tr><th>Blood Thinner </th><td>:</td><td>' . $quality_services_info->cg_blood_thinner . '</td><th>Cardiac History</th><td>:</td><td>' . $quality_services_info->cg_cardiac_history . '</td></tr>';   
            $html .= '<tr><th>Drug Reaction </th><td>:</td><td>' . $quality_services_info->cg_drug_reaction . '</td><th>Special Consent</th><td>:</td><td>' . $quality_services_info->cg_special_consent . '</td></tr>';   
            $html .= '<tr><th>B Scan </th><td>:</td><td>' . $quality_services_info->cg_b_scan . '</td><th>B Scan Report</th><td>:</td><td>' . $cg_b_scan_report . '</td></tr>';  
            $html .= '<tr><th>Consent II</th><td>:</td><td>' . $cg_consent_ii . '</td><th></th><td> </td><td></td></tr>';   

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }

    public function ajax_delete($id)
    {     
        // $gel_id = $id; 
        // $data = array();
        // $sql = "update ". TBL_COUNSELLING ." set publish='0' where cg_id ='".$id."'";       
        // $res = $this->db->query($sql); 
        // $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully."); 
        // echo json_encode($response);  
        // die;

        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id);
        $this->category->delete_income_by_id($id);   
        echo json_encode($response);  
        die;
    }


    
	 
}
