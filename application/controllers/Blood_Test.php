<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Blood_Test extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Blood_Test_Model');
        $this->load->model('Blood_Test_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("blood-test");
        $data['controller'] = base_url('blood-test');
        $data['page_title'] = "Blood Test - Q Circle";
        $data['heading'] = "Blood Test";
        $data['button_title'] = "Add New";
        $data["product_array"] = $this->Common->blood_array(1, 'array'); 
        $data["user_array"] = $this->Common->pa_in_patient(1, 'array'); 
        $data['main_content'] = 'Masters/blood-test';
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

            $new_bt_id = "";
            $test_name = "";
            $bt_price = "";
            $bt_accept = "";
            $date = "";
            $bt_report = "";
            $sql_dt = "select bt_id, pa_id, bt_test, bt_price, bt_report, bt_accept, add_uid, bt_feedback, date  from ". TBL_BLOOD_TEST ." where pa_id='$category->pa_id' order by add_date desc limit 1"; 
            $res_dt = $this->db->query($sql_dt);
            foreach ($res_dt->result_array() as $dt_data)
            {
                $new_bt_id = $dt_data['bt_id'];
                $last_row = (object) $dt_data; 
                $bt_price = $dt_data['bt_price']; 
                $bt_accept = $dt_data['bt_accept']; 
                $date = $dt_data['date']; 
                $bt_report = $dt_data['bt_report']; 
                $bt_feedback = $dt_data['bt_feedback']; 

                $test_name = $this->db->query('SELECT p_id, p_name FROM '. TBL_PRODUCTS .' WHERE p_id='.$dt_data['bt_test'].' ')->row()->p_name;  
            }

            $row[] = $test_name; 
            $row[] = $bt_price; 
            $row[] = $bt_accept;
            $row[] = $bt_feedback;

            $blood_test_date = strtotime($date);
            $current_date = strtotime(date("Y-m-d"));
            if(!empty($bt_report) && $blood_test_date == $current_date)
            {
                $row[] = '<a target="_blank" href="assets/docs/'.$bt_report.'">View</a>';
            }
            else
            {
                $row[] = '---';
            }  
            
            // QA11 - Blood Collection: Edit only for users who may change at least one field.
            $row[] = (isset($last_row) && in_array(TRUE, $this->_editable($last_row, $category->pa_s_id), TRUE)) ? '<a href="javascript:void(0);" onclick="edit_data('."'".$new_bt_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>' : '';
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
        $data['bt_price'] =  $data['t_data']->p_price; 
        $data['bt_gst'] =  $data['t_data']->p_gst; 
        echo json_encode($data);
    } 

    // QA11 - Blood Collection: Product - Add Doctor - 7, Edit 7 - 21; Rate - Application (product price); Accept - Edit All (own record:
    // the user who added it or the patient; the Administrator any); Report - Edit 7; Name - Application on edit.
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
            'bt_test' => rule_can_change('7 - 21'),
            'bt_accept' => rule_can_change('All') && ($own || is_admin_user()),
            'bt_report' => rule_can_change('7'),
        );
    }

    public function ajax_edit($id)
    {
        $row = $this->category->get_by_id((int) $id);
        $editable = $row ? $this->_editable($row) : array();
        if(!in_array(TRUE, $editable, TRUE))
        {
            deny_json('You are not allowed to change this Blood Collection.');
        }
        $id = (int) $id;
        $pa_id = "";
        $bt_id = "";
        $bt_test = "";
        $bt_price = "";
        $bt_accept = "";
        $bt_report = "";
        $sql_query = $this->db->query("select bt_id, pa_id, bt_test, bt_price, bt_accept, bt_report, pa_id from ". TBL_BLOOD_TEST ." where bt_id='$id' ORDER BY bt_id DESC limit 1")->row(); 
        if (isset($sql_query)) 
        {
            $pa_id =  $sql_query->pa_id;  
            $bt_id =  $sql_query->bt_id;  
            $bt_test =  $sql_query->bt_test;  
            $bt_price =  $sql_query->bt_price;  
            $bt_accept =  $sql_query->bt_accept;  
            $bt_report =  $sql_query->bt_report;  
        }

        $data['pa_id'] =  $pa_id;  
        $data['bt_id'] =  $bt_id;  
        $data['bt_test'] =  $bt_test;  
        $data['bt_price'] =  $bt_price;  
        $data['bt_accept'] =  $bt_accept;  
        $data['bt_report'] =  $bt_report;
        $data['editable'] = $editable; // QA11 - Blood Collection
        echo json_encode($data);
    }
 
    public function submit()
    {        
        date_default_timezone_set('Asia/Calcutta');
        $bt_id = $this->input->post('bt_id');
        // QA11 - Blood Collection: Add by Doctor - 7; on edit keep every field the user may not change.
        $old = $bt_id > 0 ? $this->category->get_by_id((int) $bt_id) : NULL;
        if($bt_id > 0 && !$old) deny_json('Blood Collection not found.');
        if(!$old)
        {
            if(!rule_can_change('Doctor - 7 - Administrator')) deny_json('You are not allowed to add a Blood Collection.');
        }
        else
        {
            $editable = $this->_editable($old);
            if(!in_array(TRUE, $editable, TRUE)) deny_json('You are not allowed to change this Blood Collection.');
            if(!$editable['bt_test']) $_POST['bt_test'] = $old->bt_test;
            if(!$editable['bt_accept']) $_POST['bt_accept'] = $old->bt_accept;
            if(!$editable['bt_report']) { unset($_FILES['bt_report']); $_POST['get_bt_report'] = $old->bt_report; }
            $_POST['pa_id'] = $old->pa_id;
        }
        // Lock - Blood Collection: all data must be pinned (every field this user sets at this step is required),
        // and the Report can be uploaded only after the customer accepts.
        $_POST['get_bt_report'] = $old ? (string) $old->bt_report : ''; // the saved report, never a file name from the form
        $has_report_file = !empty($_FILES['bt_report']['name']) && count(array_filter((array) $_FILES['bt_report']['name'])) > 0;
        $accept = (string) $this->input->post('bt_accept');
        $missing = array();
        if(!$old && (int) $this->input->post('pa_id') <= 0) $missing[] = 'Name';
        if((!$old || $editable['bt_test']) && (int) $this->input->post('bt_test') <= 0) $missing[] = 'Product';
        if((!$old || $editable['bt_accept']) && !in_array($accept, array('Yes', 'No'), TRUE)) $missing[] = 'Accept';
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
        if($accept === 'Yes' && (!$old || $editable['bt_report']) && !$has_report_file && $this->input->post('get_bt_report') === '')
        {
            echo json_encode(array("status" => "not", "heading" => "Not Saved", "message" => "Please upload the Report."));
            die;
        }
        // Rate (Application): the product's price; an unchanged product keeps its saved rate.
        $product = $this->db->query('SELECT p_price, p_gst FROM ' . TBL_PRODUCTS . ' WHERE p_id = ?', array((int) $this->input->post('bt_test')))->row();
        $_POST['bt_price'] = ($old && (string) $this->input->post('bt_test') === (string) $old->bt_test) ? $old->bt_price : ($product ? $product->p_price : '');
        $_POST['bt_gst'] = $product ? $product->p_gst : '';
        $this->load->library('upload');
        $get_bt_report = $this->input->post('get_bt_report'); 

        $bt_report = "";          
        if(!empty($_FILES['bt_report']['name']) && count(array_filter($_FILES['bt_report']['name'])) > 0)
        { 
            for($i = 0; $i < count($_FILES['bt_report']['name']); $i++)
            { 
                $_FILES['file1']['name']     = $_FILES['bt_report']['name'][$i]; 
                $_FILES['file1']['type']     = $_FILES['bt_report']['type'][$i]; 
                $_FILES['file1']['tmp_name'] = $_FILES['bt_report']['tmp_name'][$i]; 
                $_FILES['file1']['error']     = $_FILES['bt_report']['error'][$i]; 
                $_FILES['file1']['size']     = $_FILES['bt_report']['size'][$i]; 
                 
                $this->upload->initialize($this->set_upload_options()); 
                if($this->upload->do_upload('file1'))
                { 
                    $bt_report_Data = $this->upload->data(); 
                    $bt_report = $bt_report_Data['file_name'];
                }
            } 
        } 
        else
        {
            $bt_report = $get_bt_report; 
        } 

        $data = array(
            'pa_id' => $this->input->post('pa_id'),  
            'bt_report' => $bt_report, 
            'bt_test' => $this->input->post('bt_test'),
            'bt_price' => $this->input->post('bt_price'),
            'bt_accept' => $this->input->post('bt_accept'),  
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );

        $fetch_bt_id = "";
        $sql_query = $this->db->query("select bt_id, status from ". TBL_BLOOD_TEST ." where status='1' ORDER BY bt_id DESC limit 1")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_bt_id =  $sql_query->bt_id;  
        }

        if(empty($fetch_bt_id))
        {
            $fetch_bt_id = "1";
        }


        if($bt_id > 0)
        {
            unset($data['add_uid']); // keep who added it (owner for Accept)
            $this->category->update(array('bt_id' => $this->input->post('bt_id')), $data); 
            $im_unique_id = $this->input->post('bt_id');
            $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully."); 
        }
        else
        {
            $insert = $this->category->save($data);
            $im_unique_id = $fetch_bt_id;
            $bt_accept = $this->input->post('bt_accept');
            $response = array("status" => "ok", "heading" => "Add", "message" => "Data Update Successfully.", "bt_id" => $fetch_bt_id, "bt_accept" => $bt_accept); 
        }     
        

         
        $get_im_id = "";
        $sql_query = $this->db->query("select im_id, im_vertical_short_code, im_unique_id from ". TBL_INCOME ." where  im_vertical_short_code='BT' AND im_unique_id='$im_unique_id' order by im_id DESC")->row(); 
        if (isset($sql_query)) 
        {
            $get_im_id =  $sql_query->im_id;  
        }

        // Lock (client answer): the test is in Income only after the customer Accepts it.
        if($this->input->post('bt_accept') !== 'Yes')
        {
            if(!empty($get_im_id)) $this->db->where('im_id', $get_im_id)->where('im_vertical_short_code', 'BT')->delete(TBL_INCOME);
        }
        elseif(!empty($get_im_id))
        {
            $income_data = array(   
                'im_p_id' => $this->input->post('bt_test'),  
                'im_pa_qty' => "1",  
                'im_pa_rate' => $this->input->post('bt_price'),   
                'im_pa_gst' => $this->input->post('dt_gst'),   
                'im_pa_amount' => $this->input->post('bt_price'), 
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
                'im_vertical_short_code' => "BT",                 
                'im_p_id' => $this->input->post('bt_test'),  
                'im_pa_qty' => "1",  
                'im_pa_rate' => $this->input->post('bt_price'),   
                'im_pa_gst' => $this->input->post('dt_gst'),   
                'im_pa_amount' => $this->input->post('bt_price'), 
                'add_uid' => $this->session->userdata('user_id'),
                'add_date' => date("Y-m-d H:i:s"),
                'date' => date("Y-m-d"),
                'time' => date("H:i:s"), 
            );
            $this->category->save_income($income_data);
        }
        
        echo json_encode($response);
        die;
    }

    public function feedback()
    { 
        date_default_timezone_set('Asia/Calcutta');  
        // Lock - Blood Collection: all data must be pinned - the feedback rating is required.
        if(trim((string) $this->input->post('bt_feedback')) === '')
        {
            echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => "Please give your feedback."));
            die;
        }
        $data = array(
            'bt_feedback' => $this->input->post('bt_feedback'),
            'bt_feedback_date_time' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('bt_id' => $this->input->post('bt_id')), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Feedback Update Successfully.");
         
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
        $heading = $s_name." - Blood Test Details";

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

                $sql_dt = "select pa_id, bt_test, bt_price, bt_report, date  from ". TBL_BLOOD_TEST ." where pa_id='$pa_id' order by add_date desc"; 
                $res_dt = $this->db->query($sql_dt);
                foreach ($res_dt->result_array() as $dt_data)
                {
                    $test_name = $this->db->query('SELECT p_id, p_name FROM '. TBL_PRODUCTS .' WHERE p_id='.$dt_data['bt_test'].' ')->row()->p_name;

                    $bt_report = '<a target="_blank" href="assets/docs/'.$dt_data['bt_report'].'">View</a>'; 

        $html .= '<tr>
                    <td>' . date("d-m-Y", strtotime($dt_data['date'])) . '</td>
                    <td>' . $test_name . '</td>
                    <td>' . $dt_data['bt_price'] . '</td>
                    <td>' . $bt_report . '</td>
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
