<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dignosis_Test extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Dignosis_Test_Model');
        $this->load->model('Dignosis_Test_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("diagnosis-test");
        $data['controller'] = base_url('diagnosis-test');
        $data['page_title'] = "Diagnostic Test - Q Circle";
        $data['heading'] = "Diagnostic Test";
        $data['button_title'] = "Add New";
        $data["product_array"] = $this->Common->pa_product_array(1, 'array'); 
        $data["user_array"] = $this->Common->pa_in_patient(1, 'array'); 
        $data['main_content'] = 'Masters/diagnosis-test';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array(); 
                $row[] = date("d-m-Y", strtotime($category->date));   

            $row[] = '<a type="button" data-userid="'.$category->pa_s_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.$category->s_name.'</a> ';   
            $row[] = $category->s_code; 

            $new_dt_id = "";
            $test_name = "";
            $dt_price = "";
            $dt_accept = "";
            $date = "";
            $dt_report = "";
            $sql_dt = "select dt_id, pa_id, dt_test, dt_price, dt_report, dt_accept, add_uid, date  from ". TBL_DIAGNOSIS_TEST ." where pa_id='$category->pa_id' order by add_date desc limit 1"; 
            $res_dt = $this->db->query($sql_dt);
            foreach ($res_dt->result_array() as $dt_data)
            {
                $new_dt_id = $dt_data['dt_id'];
                $last_row = (object) $dt_data; 
                $dt_price = $dt_data['dt_price']; 
                $dt_accept = $dt_data['dt_accept']; 
                $date = $dt_data['date']; 
                $dt_report = $dt_data['dt_report']; 

                // $test_name = $this->db->query('SELECT p_id, p_name FROM '. TBL_PRODUCTS .' WHERE p_id='.$dt_data['dt_test'].' ')->row()->p_name;  

                $sql_query = $this->db->query('SELECT p_id, p_name FROM '. TBL_PRODUCTS .' WHERE p_id='.$dt_data['dt_test'].' ')->row(); 
                if (isset($sql_query)) 
                {
                    $test_name =  $sql_query->p_name;  
                } 

            }

            $row[] = $test_name; 
            $row[] = $dt_price; 
            $row[] = $dt_accept;

            $diagnosis_test_date = strtotime($date);
            $current_date = strtotime(date("Y-m-d"));
            if(!empty($dt_report) && $diagnosis_test_date == $current_date)
            {
                $row[] = '<a target="_blank" href="assets/docs/'.$dt_report.'">View</a>';
            }
            else
            {
                $row[] = '---';
            }  
            
            // QA10 - Diagnostic Test: Edit only for users who may change at least one field.
            $row[] = (isset($last_row) && in_array(TRUE, $this->_editable($last_row, $category->pa_s_id), TRUE)) ? '<a href="javascript:void(0);" onclick="edit_data('."'".$new_dt_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>' : '';
            unset($last_row);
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
        $data['dt_price'] =  $data['t_data']->p_price; 
        $data['dt_gst'] =  $data['t_data']->p_gst; 
        echo json_encode($data);
    } 

    // QA10 - Diagnostic Test: Product - Add Doctor, Edit 21; Rate - Application (product price); Accept - Edit All (own record:
    // the user who added it or the patient; the Administrator any); Report - Edit 21; Name - Application on edit.
    private function _editable($row, $pa_s_id = NULL)
    {
        $uid = (int) $this->session->userdata('user_id');
        if ($pa_s_id === NULL)
        {
            $pa = $this->db->query('SELECT pa_s_id FROM ' . TBL_PA . ' WHERE pa_id = ?', array((int) $row->pa_id))->row();
            $pa_s_id = $pa ? $pa->pa_s_id : 0;
        }
        $own = (int) $row->add_uid === $uid || (int) $pa_s_id === $uid;
        return array(
            'dt_test' => rule_can_change('21'),
            'dt_accept' => rule_can_change('All') && ($own || is_admin_user()),
            'dt_report' => rule_can_change('21'),
        );
    }

    public function ajax_edit($id)
    {
        $row = $this->category->get_by_id((int) $id);
        $editable = $row ? $this->_editable($row) : array();
        if(!in_array(TRUE, $editable, TRUE))
        {
            deny_json('You are not allowed to change this Diagnostic Test.');
        }
        $id = (int) $id;
        // $data['cg_data'] = $this->category->get_by_id($id); 
        // $data['pa_id'] =  $data['cg_data']->pa_id;

        // $pa_id = $data['cg_data']->pa_id;

        $pa_id = "";
        $dt_id = "";
        $dt_test = "";
        $dt_price = "";
        $dt_accept = "";
        $dt_report = "";
        $sql_query = $this->db->query("select dt_id, pa_id, dt_test, dt_price, dt_accept, dt_report, pa_id from ". TBL_DIAGNOSIS_TEST ." where dt_id='$id' ORDER BY dt_id DESC limit 1")->row(); 
        if (isset($sql_query)) 
        {
            $pa_id =  $sql_query->pa_id;  
            $dt_id =  $sql_query->dt_id;  
            $dt_test =  $sql_query->dt_test;  
            $dt_price =  $sql_query->dt_price;  
            $dt_accept =  $sql_query->dt_accept;  
            $dt_report =  $sql_query->dt_report;  
        }

        $data['pa_id'] =  $pa_id;  
        $data['dt_id'] =  $dt_id;  
        $data['dt_test'] =  $dt_test;  
        $data['dt_price'] =  $dt_price;  
        $data['dt_accept'] =  $dt_accept;  
        $data['dt_report'] =  $dt_report;
        $data['editable'] = $editable; // QA10 - Diagnostic Test
        echo json_encode($data);
    }
 
    public function submit()
    {        
        date_default_timezone_set('Asia/Calcutta');
        $dt_id = $this->input->post('dt_id');
        // QA10 - Diagnostic Test: Add by Doctor; on edit keep every field the user may not change.
        $old = $dt_id > 0 ? $this->category->get_by_id((int) $dt_id) : NULL;
        if($dt_id > 0 && !$old) deny_json('Diagnostic Test not found.');
        if(!$old)
        {
            if(!rule_can_change('Doctor - Administrator')) deny_json('You are not allowed to add a Diagnostic Test.');
        }
        else
        {
            $editable = $this->_editable($old);
            if(!in_array(TRUE, $editable, TRUE)) deny_json('You are not allowed to change this Diagnostic Test.');
            if(!$editable['dt_test']) $_POST['dt_test'] = $old->dt_test;
            if(!$editable['dt_accept']) $_POST['dt_accept'] = $old->dt_accept;
            if(!$editable['dt_report']) { unset($_FILES['dt_report']); $_POST['get_dt_report'] = $old->dt_report; }
            $_POST['pa_id'] = $old->pa_id;
        }
        // Lock - Diagnostic Test: all data must be pinned (every field this user sets at this step is required),
        // and the Report can be uploaded only after the customer accepts.
        $_POST['get_dt_report'] = $old ? (string) $old->dt_report : ''; // the saved report, never a file name from the form
        $has_report_file = !empty($_FILES['dt_report']['name']) && count(array_filter((array) $_FILES['dt_report']['name'])) > 0;
        $accept = (string) $this->input->post('dt_accept');
        $missing = array();
        if(!$old && (int) $this->input->post('pa_id') <= 0) $missing[] = 'Name';
        if((!$old || $editable['dt_test']) && (int) $this->input->post('dt_test') <= 0) $missing[] = 'Product';
        if((!$old || $editable['dt_accept']) && !in_array($accept, array('Yes', 'No'), TRUE)) $missing[] = 'Accept';
        if($missing)
        {
            echo json_encode(array("status" => "not", "heading" => "Not Saved", "message" => "Please fill all fields: ".implode(', ', $missing)."."));
            die;
        }
        if($has_report_file && $accept !== 'Yes')
        {
            echo json_encode(array("status" => "not", "heading" => "Not Saved", "message" => "Report can be uploaded only after the customer accepts."));
            die;
        }
        if($accept === 'Yes' && (!$old || $editable['dt_report']) && !$has_report_file && $this->input->post('get_dt_report') === '')
        {
            echo json_encode(array("status" => "not", "heading" => "Not Saved", "message" => "Please upload the Report."));
            die;
        }
        // Rate (Application): the product's price; an unchanged product keeps its saved rate.
        $product = $this->db->query('SELECT p_price, p_gst FROM ' . TBL_PRODUCTS . ' WHERE p_id = ?', array((int) $this->input->post('dt_test')))->row();
        $_POST['dt_price'] = ($old && (string) $this->input->post('dt_test') === (string) $old->dt_test) ? $old->dt_price : ($product ? $product->p_price : '');
        $_POST['dt_gst'] = $product ? $product->p_gst : '';
        $this->load->library('upload');
        $get_dt_report = $this->input->post('get_dt_report'); 

        $dt_report = "";          
        if(!empty($_FILES['dt_report']['name']) && count(array_filter($_FILES['dt_report']['name'])) > 0)
        { 
            for($i = 0; $i < count($_FILES['dt_report']['name']); $i++)
            { 
                $_FILES['file1']['name']     = $_FILES['dt_report']['name'][$i]; 
                $_FILES['file1']['type']     = $_FILES['dt_report']['type'][$i]; 
                $_FILES['file1']['tmp_name'] = $_FILES['dt_report']['tmp_name'][$i]; 
                $_FILES['file1']['error']     = $_FILES['dt_report']['error'][$i]; 
                $_FILES['file1']['size']     = $_FILES['dt_report']['size'][$i]; 
                 
                $this->upload->initialize($this->set_upload_options()); 
                if($this->upload->do_upload('file1'))
                { 
                    $dt_report_Data = $this->upload->data(); 
                    $dt_report = $dt_report_Data['file_name'];
                }
            } 
        } 
        else
        {
            $dt_report = $get_dt_report; 
        } 

        $data = array(
            'pa_id' => $this->input->post('pa_id'),  
            'dt_report' => $dt_report, 
            'dt_test' => $this->input->post('dt_test'),
            'dt_price' => $this->input->post('dt_price'),
            'dt_accept' => $this->input->post('dt_accept'),  
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );

        $fetch_dt_id = "";
        $sql_query = $this->db->query("select dt_id, status from ". TBL_DIAGNOSIS_TEST ." where status='1' ORDER BY dt_id DESC limit 1")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_dt_id =  $sql_query->dt_id;  
        }

        if(empty($fetch_dt_id))
        {
            $fetch_dt_id = "1";
        }


        if($dt_id > 0)
        {
            unset($data['add_uid']); // keep who added it (owner for Accept)
            $this->category->update(array('dt_id' => $this->input->post('dt_id')), $data); 
            $im_unique_id = $this->input->post('dt_id');
        }
        else
        {
            $insert = $this->category->save($data);
            $im_unique_id = $fetch_dt_id;
        }     
        

         
        $get_im_id = "";
        $sql_query = $this->db->query("select im_id, im_vertical_short_code, im_unique_id from ". TBL_INCOME ." where  im_vertical_short_code='DT' AND im_unique_id='$im_unique_id' order by im_id DESC")->row(); 
        if (isset($sql_query)) 
        {
            $get_im_id =  $sql_query->im_id;  
        }

        // Lock (client answer): the test is in Income only after the customer Accepts it.
        if($this->input->post('dt_accept') !== 'Yes')
        {
            if(!empty($get_im_id)) $this->db->where('im_id', $get_im_id)->where('im_vertical_short_code', 'DT')->delete(TBL_INCOME);
        }
        elseif(!empty($get_im_id))
        {
            $income_data = array(   
                'im_p_id' => $this->input->post('dt_test'),  
                'im_pa_qty' => "1",  
                'im_pa_rate' => $this->input->post('dt_price'),   
                'im_pa_gst' => $this->input->post('dt_gst'),   
                'im_pa_amount' => $this->input->post('dt_price'), 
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
                'im_vertical_short_code' => "DT",                 
                'im_p_id' => $this->input->post('dt_test'),  
                'im_pa_qty' => "1",  
                'im_pa_rate' => $this->input->post('dt_price'),   
                'im_pa_gst' => $this->input->post('dt_gst'),   
                'im_pa_amount' => $this->input->post('dt_price'), 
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

    

    public function ajax_delete($id)
    {     
        $gel_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        echo json_encode($response);  
        die;
    }

    function get_details() 
    {
        $html = '';    
        $user_id = $this->input->post('userid'); 
        
        $s_name = $this->db->query('SELECT s_id, s_name FROM '. TBL_STAKEHOLDER .' WHERE s_id='.$user_id.' ')->row()->s_name;
        $heading = $s_name." - Dignosis Test Details";

        $html .= '<table id="view-details-table-2" width="100%" style="vertical-align:text-top;">'; 
        $html .= '<tr>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Rate</th>
                        <th>Report</th>
                    </tr>'; 

        $sql_pa = "select pa_id, pa_s_id from ". TBL_PA ." where pa_s_id='$user_id' order by pa_id desc"; 
        $res_pa = $this->db->query($sql_pa);
        if($res_pa->num_rows() > 0)
        {
            foreach ($res_pa->result_array() as $pa_data)
            {    
                $pa_id = $pa_data['pa_id'];  

                $sql_dt = "select pa_id, dt_test, dt_price, dt_report, date  from ". TBL_DIAGNOSIS_TEST ." where pa_id='$pa_id' order by add_date desc"; 
                $res_dt = $this->db->query($sql_dt);
                foreach ($res_dt->result_array() as $dt_data)
                {
                    $test_name = $this->db->query('SELECT p_id, p_name FROM '. TBL_PRODUCTS .' WHERE p_id='.$dt_data['dt_test'].' ')->row()->p_name;

                    $dt_report = '<a target="_blank" href="assets/docs/'.$dt_data['dt_report'].'">View</a>'; 

        $html .= '<tr>
                    <td>' . date("d-m-Y", strtotime($dt_data['date'])) . '</td>
                    <td>' . $test_name . '</td>
                    <td>' . $dt_data['dt_price'] . '</td>
                    <td>' . $dt_report . '</td>
                </tr>'; 
                }
            }
        }
        else
        { 
            $html .= '<tr>
                    <td colspan="4" style="text-align:center !important"">Not any records found.</td>
                </tr>';
        } 

        $html .= '</table>';
        $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
        echo json_encode($response);
        die;         
    }
 

	 
}
