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

              
            $row[] = '<a type="button" data-id="'.$category->cg_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.html_escape($category->s_name).'</a> ';
            $row[] = html_escape($category->s_code);
            $row[] = html_escape($category->p_name);
            
            if($category->cg_date_2 == "") $row[] = ""; 
            else $row[] = date("d-m-Y", strtotime($category->cg_date_2));   

            if($category->cg_time == "")  $row[] = ""; 
            else  $row[] = date("g:i A", strtotime($category->cg_time));  

            $row[] = html_escape($category->doctor);

            // Conversion: Application, View "7" (QA16 - Counselling).
            if(rule_can_view('7'))
            {
                $cg_query = $this->db->query('SELECT * FROM '. TBL_COUNSELLING .' where cg_accept="Yes" and publish="1"');
                $total_cg = $cg_query->num_rows();

                $dr_query = $this->db->query('SELECT * FROM '. TBL_COUNSELLING .' where status="1"');
                $total_dr = $dr_query->num_rows();

                if($total_cg > 0 && $total_dr > 0)
                    $row[] = round((($total_cg / $total_dr) * 100), 2)." %";
                else
                    $row[] =  "0 %";
            }

            // $row[] = '<a target="_blank" href="assets/docs/'.$category->cg_presentation.'">View</a>';
            // $row[] = '<a target="_blank" href="assets/docs/'.$category->cg_consent.'">View</a>';
            $row[] = html_escape($category->p_price);
            $row[] = html_escape($category->cg_accept);

            // Edit: only when the user may change at least one field (QA16 - Counselling).
            $row[] = in_array(TRUE, $this->cg_access($category), TRUE) ? '<a href="javascript:void(0);" onclick="edit_data('."'".$category->cg_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>' : '';
            // Delete: Edit "Administrator", View "Administrator" (QA16 - Counselling).
            if(rule_can_view('Administrator'))
            {
                $row[] = rule_can_change('Administrator') ? '<a class="delete_btn" data-id="'.$category->cg_id.'"><i class="bx bx-trash"></i></a>' : '';
            }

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

    /*
    | QA16 - Counselling: what the logged-in user may change on one counselling.
    | Before the counselling is first saved (update_date empty) the Add row applies, after that the Edit row.
    | "Edit: All" = the user who added the counselling (add_uid), the Administrator any.
    | Date, Name, Identification, Conversion, Rate: "Application"; Quantity: "One" (always 1).
    | Fields that are not in the sheet (Blood Thinner, Cardiac History, Drug Reaction, Special Consent, Consent II, B Scan) stay as before.
    */
    private function cg_access($cg)
    {
        $filled = !empty($cg->update_date);
        $own = is_admin_user() || (int) $cg->add_uid === (int) $this->session->userdata('user_id');
        $rule = function($add, $edit) use ($filled, $own)
        {
            if(!$filled) return rule_can_change($add);
            if($edit === 'All') return rule_can_change('All') && $own;
            return rule_can_change($edit);
        };
        return array(
            'cg_qp_id' => $rule('7', '7'),                         // Product
            'cg_date_2' => $rule('7', '7'),                        // Date II
            'cg_time' => $rule('7', '7'),                          // Time
            'cg_rcl' => $rule('3', '3'),                           // Residual Cylinder - Left
            'cg_rcr' => $rule('3', '3'),                           // Residual Cylinder - Right
            'cg_diopter' => $rule('3', '3'),                       // Diopter
            'cg_eye' => $rule('3', '3'),                           // Eye
            'cg_d_r_id' => $rule('7', '7'),                        // Doctor
            'presentation' => $rule('Administrator', 'Administrator'), // Presentation
            'cg_aust_anti' => $rule('7', '7'),                     // Australia Antigen
            'cg_hiv' => $rule('7', '7'),                           // Human Immunodeficiency Virus
            'cg_fbs' => $rule('7', '7'),                           // Fasting Blood Sugar
            'cg_ppbs' => $rule('7', '7'),                          // Post Prandial Blood Sugar
            'cg_topography' => $rule('7', '7'),                    // Topography
            'cg_oct' => $rule('7', '7'),                           // Optical Coherence Tomography
            'cg_consent' => $rule('7', '6'),                       // Consent
            'cg_arthritis' => $rule('7', '7'),                     // Arthritis
            'cg_accept' => $rule('User', 'All'),                   // Accept
        );
    }

    /*
    | Lock rules (client's "Application - Lock.pdf"):
    | 1. Order: Residual Cylinder -> Optical Coherence Tomography -> Topography -> Product, Date II, Time -> the rest.
    |    A later step cannot be saved while an earlier step is empty. Diopter and Eye go with Residual Cylinder (same employee 0003).
    | 2. Once a field is saved with a value, Personnel cannot change it (the Administrator still can, for now).
    | 3. Consent can be filled only on the day of surgery (Date II); on that day Consent is the only field that can be filled.
    | 4. Only accepted counselling (cg_accept = 'Yes') goes to Surgery (Surgery_Model).
    */
    private function cg_steps()
    {
        return array(
            1 => array('label' => 'Residual Cylinder', 'need' => array('cg_rcl', 'cg_rcr'), 'fields' => array('cg_rcl', 'cg_rcr', 'cg_diopter', 'cg_eye')),
            2 => array('label' => 'Optical Coherence Tomography', 'need' => array('cg_oct'), 'fields' => array('cg_oct')),
            3 => array('label' => 'Topography', 'need' => array('cg_topography'), 'fields' => array('cg_topography')),
            4 => array('label' => 'Product, Date II and Time', 'need' => array('cg_qp_id', 'cg_date_2', 'cg_time'), 'fields' => array('cg_qp_id', 'cg_date_2', 'cg_time')),
            5 => array('label' => 'the rest of the data', 'need' => array(), 'fields' => array('cg_d_r_id', 'cg_aust_anti', 'cg_hiv', 'cg_fbs', 'cg_ppbs', 'cg_arthritis', 'cg_accept', 'cg_consent', 'presentation', 'cg_blood_thinner', 'cg_cardiac_history', 'cg_drug_reaction', 'cg_special_consent', 'cg_consent_ii', 'cg_b_scan', 'cg_b_scan_report')),
        );
    }

    private function cg_label($field)
    {
        $labels = array(
            'cg_rcl' => 'Residual Cylinder - Left', 'cg_rcr' => 'Residual Cylinder - Right', 'cg_diopter' => 'Diopter', 'cg_eye' => 'Eye',
            'cg_oct' => 'Optical Coherence Tomography', 'cg_topography' => 'Topography',
            'cg_qp_id' => 'Product', 'cg_date_2' => 'Date II', 'cg_time' => 'Time',
            'cg_d_r_id' => 'Doctor', 'cg_aust_anti' => 'Australia Antigen', 'cg_hiv' => 'Human Immunodeficiency Virus',
            'cg_fbs' => 'Fasting Blood Sugar', 'cg_ppbs' => 'Post Prandial Blood Sugar', 'cg_arthritis' => 'Arthritis',
            'cg_accept' => 'Accept', 'cg_consent' => 'Consent', 'presentation' => 'Presentation',
            'cg_blood_thinner' => 'Blood Thinner', 'cg_cardiac_history' => 'Cardiac History', 'cg_drug_reaction' => 'Drug Reaction',
            'cg_special_consent' => 'Special Consent', 'cg_consent_ii' => 'Consent II', 'cg_b_scan' => 'B Scan', 'cg_b_scan_report' => 'B Scan Report',
        );
        return isset($labels[$field]) ? $labels[$field] : $field;
    }

    private function cg_blank($field, $v)
    {
        if($v === NULL || $v === FALSE) return TRUE;
        $v = trim((string) $v);
        if($v === '') return TRUE;
        return in_array($field, array('cg_qp_id', 'cg_d_r_id', 'cg_eye'), TRUE) && $v === '0'; // "Select" ids
    }

    private function cg_same($field, $a, $b)
    {
        if($this->cg_blank($field, $a) || $this->cg_blank($field, $b)) return $this->cg_blank($field, $a) === $this->cg_blank($field, $b);
        $a = trim((string) $a); $b = trim((string) $b);
        if(is_numeric($a) && is_numeric($b)) return (float) $a == (float) $b;
        return $a === $b;
    }

    private function cg_saved_value($cg, $field)
    {
        if($field === 'presentation') return $cg->cg_presentation;
        return isset($cg->$field) ? $cg->$field : NULL;
    }

    // Rule 2: has this field been saved with a value? Australia Antigen, HIV, Arthritis and Accept have DB defaults,
    // so the first three count as saved once the Doctor is saved with them, and Accept once it is "Yes".
    private function cg_has_saved($cg, $field)
    {
        if(empty($cg->update_date)) return FALSE; // the counselling was never saved
        if(in_array($field, array('cg_aust_anti', 'cg_hiv', 'cg_arthritis'), TRUE))
        {
            return !$this->cg_blank('cg_d_r_id', $cg->cg_d_r_id) && !$this->cg_blank($field, $cg->$field);
        }
        if($field === 'cg_accept') return $cg->cg_accept === 'Yes';
        return !$this->cg_blank($field, $this->cg_saved_value($cg, $field));
    }

    // Rules 2 and 3: fields that cannot be changed now, with the reason (field => message).
    private function cg_locks($cg)
    {
        $locks = array();
        $surgery_day = !$this->cg_blank('cg_date_2', $cg->cg_date_2) && $cg->cg_date_2 === date('Y-m-d');
        foreach($this->cg_steps() as $step)
        {
            foreach($step['fields'] as $f)
            {
                if($surgery_day && $f !== 'cg_consent')
                    $locks[$f] = 'On the day of surgery only Consent can be filled.';
                elseif(!$surgery_day && $f === 'cg_consent')
                    $locks[$f] = 'Consent can be filled only on the day of surgery.';
                elseif(!is_admin_user() && $this->cg_has_saved($cg, $f))
                    $locks[$f] = $this->cg_label($f).' is already saved and cannot be changed.';
            }
        }
        return $locks;
    }

    // Posted value of a simple field: NULL = not posted (disabled in the form), FALSE = invalid date.
    private function cg_posted($field)
    {
        $v = $this->input->post($field);
        if($v === NULL) return NULL;
        $v = trim((string) $v);
        if($field === 'cg_date_2')
        {
            if($v === '') return '';
            $d = DateTime::createFromFormat('d M, Y', $v);
            return $d ? $d->format('Y-m-d') : FALSE;
        }
        if($field === 'cg_time')
        {
            if($v === '') return '';
            $t = strtotime($v);
            return $t === FALSE ? FALSE : date('H:i:s', $t);
        }
        return $v;
    }

    private function cg_uploaded($key)
    {
        return !empty($_FILES[$key]['name']) && count(array_filter((array) $_FILES[$key]['name'])) > 0;
    }

    // Checks the lock rules for one save (refuses with deny_json) and returns the value each simple field gets.
    private function cg_lock_check($cg, $access)
    {
        $files = array('cg_consent', 'presentation', 'cg_consent_ii', 'cg_b_scan_report');
        $new = array();
        $changed = array();
        $step_of = array();
        foreach($this->cg_steps() as $k => $step)
        {
            foreach($step['fields'] as $f)
            {
                $step_of[$f] = $k;
                $allowed = isset($access[$f]) ? $access[$f] : TRUE; // fields not in the sheet stay as before
                $saved = $this->cg_saved_value($cg, $f);
                if(in_array($f, $files, TRUE))
                {
                    if($f === 'cg_consent') $changed[$f] = $allowed && $this->cg_uploaded('cg_consent');
                    elseif($f === 'presentation')
                    {
                        $old = $this->input->post('p_img_doc') === 'Old';
                        $latest = $old ? $this->db->query('SELECT cg_presentation FROM '. TBL_COUNSELLING .' WHERE cg_presentation!="" order by cg_id desc')->row() : NULL;
                        $changed[$f] = $allowed && ($old ? ($latest && !$this->cg_same($f, $latest->cg_presentation, $saved)) : $this->cg_uploaded('presentation'));
                    }
                    else
                    {
                        $get = $this->input->post('get_'.$f);
                        $changed[$f] = $this->cg_uploaded($f) || ($get !== NULL && !$this->cg_same($f, $get, $saved));
                    }
                    continue;
                }
                $p = $allowed ? $this->cg_posted($f) : NULL;
                if($p === FALSE) deny_json('Enter a valid '.$this->cg_label($f).'.');
                $new[$f] = $p === NULL ? $saved : $p;
                $changed[$f] = $p !== NULL && !$this->cg_same($f, $p, $saved);
            }
        }

        $locks = $this->cg_locks($cg);
        $steps = $this->cg_steps();
        foreach($changed as $f => $is_changed)
        {
            if(!$is_changed) continue;
            if(isset($locks[$f])) deny_json($locks[$f]);                 // rules 2 and 3
            for($j = 1; $j < $step_of[$f]; $j++)                          // rule 1
            {
                foreach($steps[$j]['need'] as $n)
                {
                    if($this->cg_blank($n, $new[$n])) deny_json('Fill '.$steps[$j]['label'].' first.');
                }
            }
        }
        return $new;
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        // QA16 - Counselling: checked on the server; fields the user may not change keep their saved value.
        $cg = $this->category->get_by_id((int) $this->input->post('cg_id'));
        if(!$cg || !in_array(TRUE, $this->cg_access($cg), TRUE))
        {
            deny_json('You are not allowed to edit this counselling.');
        }
        $access = $this->cg_access($cg);
        // Lock rules: refused before anything is uploaded or written; fields not posted keep their saved value.
        $new = $this->cg_lock_check($cg, $access);
        $cg_date_2 = $this->cg_blank('cg_date_2', $new['cg_date_2']) ? NULL : $new['cg_date_2'];

        $this->load->library('upload');
        $get_cg_presentation = $cg->cg_presentation;
        $get_cg_consent = $cg->cg_consent;
        $cg_special_consent = $new['cg_special_consent'];
        $get_cg_consent_ii = $this->input->post('get_cg_consent_ii') !== NULL ? $this->input->post('get_cg_consent_ii') : $cg->cg_consent_ii;
        $cg_b_scan = $new['cg_b_scan'];
        $get_cg_b_scan_report = $this->input->post('get_cg_b_scan_report') !== NULL ? $this->input->post('get_cg_b_scan_report') : $cg->cg_b_scan_report;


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

        if($access['presentation'] && !empty($_FILES['presentation']['name']) && count(array_filter($_FILES['presentation']['name'])) > 0)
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
        if(!$access['presentation'])
        {
            $presentation_get = $cg->cg_presentation; // Presentation: "Administrator"
        }
        elseif($p_img_doc == "Old")
        {
            $presentation_get = $this->db->query('SELECT cg_id, cg_presentation FROM '. TBL_COUNSELLING .' WHERE cg_presentation!="" order by cg_id desc')->row()->cg_presentation;
        }
        else
        {
            $presentation_get = $presentation;
        }

        if($access['cg_consent'] && !empty($_FILES['cg_consent']['name']) && count(array_filter($_FILES['cg_consent']['name'])) > 0)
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


        



        // Fields of the sheet: the posted value only when the user may change it, else the saved value.
        // (cg_lock_check: a field that is not posted, e.g. locked in the form, also keeps its saved value.)
        $val = function($field) use ($new)
        {
            return $new[$field];
        };
        $cg_qp_id = $val('cg_qp_id');
        // Rate: "Application [Counselling: Product]" (from the product, not from the form).
        $product = $this->category->get_product_data((int) $cg_qp_id);
        $cg_rate = $product ? $product->p_price : $cg->cg_rate;
        $cg_gst = $product ? $product->p_gst : $cg->cg_gst;

        $data = array(
            'cg_qp_id' => $cg_qp_id,
            'cg_presentation' => $presentation_get,
            'cg_consent' => $cg_consent,
            'cg_consent_ii' => $cg_consent_ii,
            'cg_b_scan_report' => $cg_b_scan_report,
            'cg_date_2' => $cg_date_2,
            'cg_time' => $this->cg_blank('cg_time', $new['cg_time']) ? NULL : $new['cg_time'],
            'cg_rcl' => $val('cg_rcl'),
            'cg_rcr' => $val('cg_rcr'),
            'cg_diopter' => $val('cg_diopter'),
            'cg_eye' => $val('cg_eye'),
            'cg_d_r_id' => $val('cg_d_r_id'),
            // 'cg_dr_id' => $this->input->post('cg_dr_id'),
            'cg_aust_anti' => $val('cg_aust_anti'),
            'cg_hiv' => $val('cg_hiv'),
            'cg_fbs' => $val('cg_fbs'),
            'cg_ppbs' => $val('cg_ppbs'),
            'cg_topography' => $val('cg_topography'),
            'cg_oct' => $val('cg_oct'),
            'cg_arthritis' => $val('cg_arthritis'),
            'cg_rate' => $cg_rate,
            'cg_gst' => $cg_gst,
            'cg_qty' => 1, // Quantity: "One"
            'cg_blood_thinner' => $val('cg_blood_thinner'),
            'cg_cardiac_history' => $val('cg_cardiac_history'),
            'cg_drug_reaction' => $val('cg_drug_reaction'),
            'cg_special_consent' => $val('cg_special_consent'),
            'cg_b_scan' => $val('cg_b_scan'),

            'cg_accept' => $val('cg_accept'), // still 'Yes' / 'No' (Q1 Business I reads it)

            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"),
        );
        // $insert = $this->category->save($data);
        $this->category->update(array('cg_id' => (int) $cg->cg_id), $data);

        $im_unique_id = (int) $cg->cg_id;
        $get_im_id = "";
        $sql_query = $this->db->query("select im_id, im_vertical_short_code, im_unique_id from ". TBL_INCOME ." where  im_vertical_short_code='CG' AND im_unique_id='$im_unique_id'")->row(); 
        if (isset($sql_query)) 
        {
            $get_im_id =  $sql_query->im_id;  
        }

        if(!empty($get_im_id))
        {
            $income_data = array(   
                'im_p_id' => $cg_qp_id,  
                'im_pa_qty' => "1",  
                'im_pa_rate' => $cg_rate,   
                'im_pa_gst' => $cg_gst,   
                'im_pa_amount' => $cg_rate, 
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
                'im_p_id' => $cg_qp_id,  
                'im_pa_qty' => "1",  
                'im_pa_rate' => $cg_rate,   
                'im_pa_gst' => $cg_gst,   
                'im_pa_amount' => $cg_rate, 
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
        $data['cg_data'] = $this->category->get_by_id((int) $id);
        if(!$data['cg_data'] || !in_array(TRUE, $this->cg_access($data['cg_data']), TRUE))
        {
            deny_json('You are not allowed to edit this counselling.');
        }
        $data['access'] = $this->cg_access($data['cg_data']); // QA16 - Counselling
        // Lock rules: the form opens a step only when the earlier steps are filled, and shows locked fields read-only.
        date_default_timezone_set('Asia/Calcutta');
        $data['cg_locks'] = $this->cg_locks($data['cg_data']);
        $data['cg_steps'] = array_values($this->cg_steps());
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
        // Diopter: View "3".
        $data['can_view_diopter'] = rule_can_view('3');
        if(!$data['can_view_diopter']) unset($data['cg_diopter']);
        unset($data['cg_data']);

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
            $heading = $f_date." ".html_escape($quality_services_info->s_name)." Details";
            $q = $quality_services_info;
            $e = function($v) { return html_escape($v); };

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">';
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . $e($q->s_code) . '</td></tr>';

            $html .= '<tr><th>Name</th><td>:</td><td>' . $e($q->s_name) . '</td><th>Product</th><td>:</td><td>' . $e($q->p_name) . '</td></tr>';

            if($quality_services_info->cg_date_2 == "") $cg_date_2 = ""; 
            else $cg_date_2 = date("d-m-Y", strtotime($quality_services_info->cg_date_2));   

            if($quality_services_info->cg_time == "")  $cg_time = ""; 
            else  $cg_time = date("g:i A", strtotime($quality_services_info->cg_time));

            $html .= '<tr><th>Date II</th><td>:</td><td>' . $cg_date_2 . '</td><th>Time</th><td>:</td><td>' . $cg_time . '</td></tr>';   


            $html .= '<tr><th>Residual Cylinder - Left</th><td>:</td><td>' . $e($q->cg_rcl) . '</td><th>Residual Cylinder - Right</th><td>:</td><td>' . $e($q->cg_rcr) . '</td></tr>';
            // Diopter: View "3" (QA16 - Counselling).
            if(rule_can_view('3'))
                $html .= '<tr><th>Diopter </th><td>:</td><td>' . $e($q->cg_diopter) . '</td><th>Eye </th><td>:</td><td>' . $e($q->e_name) . '</td></tr>';
            else
                $html .= '<tr><th>Eye </th><td>:</td><td>' . $e($q->e_name) . '</td><th></th><td></td><td></td></tr>';

            if($quality_services_info->cg_presentation == "")
                $cg_presentation = "---";
            else
                $cg_presentation = '<a target="_blank" href="assets/docs/'.$e($q->cg_presentation).'">View</a>';


            if($quality_services_info->cg_consent == "")
                $cg_consent = "---";
            else
                $cg_consent = '<a target="_blank" href="assets/docs/'.$e($q->cg_consent).'">View</a>';

            if($quality_services_info->cg_special_consent == "No")
                $cg_consent_ii = "---";
            else
                $cg_consent_ii = '<a target="_blank" href="assets/docs/'.$e($q->cg_consent_ii).'">View</a>';

            if($quality_services_info->cg_b_scan == "No")
                $cg_b_scan_report = "---";
            else
                $cg_b_scan_report = '<a target="_blank" href="assets/docs/'.$e($q->cg_b_scan_report).'">View</a>';

            $cg_query = $this->db->query('SELECT * FROM counselling where cg_accept="Yes"');
            $total_cg = $cg_query->num_rows(); 

            $dr_query = $this->db->query('SELECT * FROM diagnosis_referral where publish="1"');
            $total_dr = $dr_query->num_rows(); 

            if($total_cg > 0 && $total_dr > 0)
                $coversion = round((($total_cg / $total_dr) * 100), 2)." %";
            else
                $coversion =  "0 %"; 


            if($quality_services_info->cg_d_r_id > 0)
                $doctor_name = $this->db->query('SELECT s_id, s_name FROM '. TBL_STAKEHOLDER .' WHERE s_id='.(int) $quality_services_info->cg_d_r_id.' ')->row()->s_name;
            else
                $doctor_name = "";

            // Conversion: View "7".
            if(rule_can_view('7'))
                $html .= '<tr><th>Doctor </th><td>:</td><td>' . $e($doctor_name) . '</td><th>Conversion </th><td>:</td><td>' . $coversion . '</td></tr>';
            else
                $html .= '<tr><th>Doctor </th><td>:</td><td>' . $e($doctor_name) . '</td><th></th><td></td><td></td></tr>';

            $html .= '<tr><th>Presentation </th><td>:</td><td>' . $cg_presentation . '</td><th>Australia Antigen</th><td>:</td><td>' . $e($q->cg_aust_anti) . '</td></tr>';   
            $html .= '<tr><th>Human Immunodeficiency Virus </th><td>:</td><td>' . $e($q->cg_hiv) . '</td><th>Fasting Blood Sugar</th><td>:</td><td>' . $e($q->cg_fbs) . '</td></tr>';   
            $html .= '<tr><th>Post Prandial Blood Sugar </th><td>:</td><td>' . $e($q->cg_ppbs) . '</td><th>Topography</th><td>:</td><td>' . $e($q->cg_topography) . '</td></tr>';   
            $html .= '<tr><th>Optical Coherence Tomography </th><td>:</td><td>' . $e($q->cg_oct) . '</td><th>Consent</th><td>:</td><td>' . $cg_consent . '</td></tr>';   
            $html .= '<tr><th>Arthritis </th><td>:</td><td>' . $e($q->cg_arthritis) . '</td><th>Rate</th><td>:</td><td>' . $e($q->p_price) . '</td></tr>';  
            // Quantity: View "Administrator".
            if(rule_can_view('Administrator'))
                $html .= '<tr><th>Accept </th><td>:</td><td>' . $e($q->cg_accept) . '</td><th>Quantity</th><td>:</td><td>' . $e($q->cg_qty) . '</td></tr>';
            else
                $html .= '<tr><th>Accept </th><td>:</td><td>' . $e($q->cg_accept) . '</td><th></th><td></td><td></td></tr>';

            $html .= '<tr><th>Blood Thinner </th><td>:</td><td>' . $e($q->cg_blood_thinner) . '</td><th>Cardiac History</th><td>:</td><td>' . $e($q->cg_cardiac_history) . '</td></tr>';   
            $html .= '<tr><th>Drug Reaction </th><td>:</td><td>' . $e($q->cg_drug_reaction) . '</td><th>Special Consent</th><td>:</td><td>' . $e($q->cg_special_consent) . '</td></tr>';   
            $html .= '<tr><th>B Scan </th><td>:</td><td>' . $e($q->cg_b_scan) . '</td><th>B Scan Report</th><td>:</td><td>' . $cg_b_scan_report . '</td></tr>';  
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

        // Delete: Edit "Administrator" (QA16 - Counselling).
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can delete a counselling.');
        }
        $id = (int) $id;
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id);
        $this->category->delete_income_by_id($id);
        echo json_encode($response);  
        die;
    }


    
	 
}
