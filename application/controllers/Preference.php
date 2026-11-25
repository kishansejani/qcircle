<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Preference extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Preference_Model');
        $this->load->model('Preference_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("preference");
        $data['controller'] = base_url('preference');
        $data['page_title'] = "Preference - Q Circle";
        $data['heading'] = "Preference";
        $data['button_title'] = "Add New";
        $data["location_array"] = $this->Common->location_array(1, 'array'); 
        $data["flight_array"] = $this->Common->flight_array(1, 'array'); 
        $data["drive_array"] = $this->Common->drive_array(1, 'array'); 
        $data["car_array"] = $this->Common->car_array(1, 'array'); 
        $data["stay_array"] = $this->Common->stay_array(1, 'array'); 

        $u_type = $this->session->userdata('u_type');
        if($u_type == "Admin")
        {
            $data['main_content'] = 'Masters/preference';    
        }
        else
        {
            $data['main_content'] = 'Masters/preference-feedback';    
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
            $row[] = date("d-m-Y", strtotime($category->add_date));   
            $row[] = '<a type="button" data-id="'.$category->t_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.$category->shname.'</a> ';

            $row[] = $category->s_code; 
            $row[] = $category->p_name; 
            $row[] = date("d-m-Y", strtotime($category->t_date_1));   
            $row[] = date("d-m-Y", strtotime($category->t_date_2));   
            // $row[] = $category->f_name;  
            // $row[] = $category->d_name;  
            // $row[] = $category->c_name;  
            // $row[] = $category->s_name;  
            if(!empty($category->t_present))
            {
                $row[] = '<a target="_blank" href="assets/docs/'.$category->t_present.'">View</a>';
            }
            else
            {
                $row[] = '---';
            }
 
            $row[] = $category->t_personnel;  
            $row[] = $category->t_amount;  
            $row[] = $category->t_feedback;  
            
            $url = base_url();   
            $row[] = '<a class="delete_btn" data-id="'.$category->t_id.'"><i class="bx bx-trash"></i></a>';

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

    public function ajax_add()
    {        
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $t_date_1 = DateTime::createFromFormat($formatInput, $this->input->post('t_date_1'))->format($formatOutput);
        $t_date_2 = DateTime::createFromFormat($formatInput, $this->input->post('t_date_2'))->format($formatOutput);

        $this->load->library('upload');
        $p_img = "";       
        $p_thumb = "";       
        if(!empty($_FILES['p_img']['name']) && count(array_filter($_FILES['p_img']['name'])) > 0)
        { 
            for($i = 0; $i < count($_FILES['p_img']['name']); $i++)
            { 
                $_FILES['file1']['name']     = $_FILES['p_img']['name'][$i]; 
                $_FILES['file1']['type']     = $_FILES['p_img']['type'][$i]; 
                $_FILES['file1']['tmp_name'] = $_FILES['p_img']['tmp_name'][$i]; 
                $_FILES['file1']['error']     = $_FILES['p_img']['error'][$i]; 
                $_FILES['file1']['size']     = $_FILES['p_img']['size'][$i]; 
                 
                $this->upload->initialize($this->set_upload_options()); 
                if($this->upload->do_upload('file1'))
                { 
                    $p_img_Data = $this->upload->data(); 
                    $p_img = $p_img_Data['file_name'];
                }
            } 
        } 

        $p_img_doc = $this->input->post('p_img_doc');
        if($p_img_doc == "Old")
        { 
            $p_img_doc_get = $this->db->query('SELECT t_present FROM '. TBL_TRAVEL .' WHERE t_present!="" order by t_id desc')->row()->t_present;
        }
        else
        {
            $p_img_doc_get = $p_img;
        }

        $data = array(
            't_l_id' => $this->input->post('t_l_id'),  
            't_f_id' => $this->input->post('t_f_id'),  
            't_d_id' => $this->input->post('t_d_id'),  
            't_c_id' => $this->input->post('t_c_id'),   
            't_s_id' => $this->input->post('t_s_id'),   
            't_personnel' => $this->input->post('t_personnel'),   
            't_amount' => $this->input->post('t_amount'),     
            't_accept' => $this->input->post('t_accept'),     
            't_date_1' => $t_date_1,
            't_date_2' => $t_date_2,
            't_present' => $p_img_doc_get, 
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );
        $insert = $this->category->save($data);    

        $im_unique_id = $this->db->query('SELECT t_id FROM '. TBL_TRAVEL .' WHERE publish="1" order by t_id desc')->row()->t_id;

        $income_data = array(  
            'im_unique_id' => $im_unique_id, 
            'im_vertical_short_code' => "TL", 
            // 'im_p_id' => "11", 
            'im_p_id' => $this->input->post('t_l_id'),  
            'im_pa_qty' => "1",  
            'im_pa_rate' => $this->input->post('t_amount'),   
            'im_pa_gst' => "0",   
            'im_pa_amount' => $this->input->post('t_amount'), 
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );
        $this->category->save_income($income_data);

        $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully."); 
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
        $t_feedback = $this->input->post('t_feedback');  
        if($t_feedback > 0)
        {
            $data = array(
                't_feedback' => $this->input->post('t_feedback'),
                't_feedback_date_time' => date("Y-m-d H:i:s"),
            );
            $this->category->update(array('t_id' => $this->input->post('t_id')), $data); 
            $response = array("status" => "ok", "heading" => "Update", "message" => "Feedback Update Successfully.");
            
        }
        else
        {
            $response = array("status" => "not", "heading" => "Error", "message" => "Give Rating 0 to 5.");
        }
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

    function get_details() 
    {
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 

            $f_date = date("d-m-Y", strtotime($quality_services_info->add_date)); 
            $heading = $f_date." ".$quality_services_info->p_name." Details"; 

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . $quality_services_info->s_code . '</td></tr>';   

            $html .= '<tr><th>Customer</th><td>:</td><td>' . $quality_services_info->shname . '</td><th>Location</th><td>:</td><td>' . $quality_services_info->p_name . '</td></tr>';   

            $html .= '<tr><th>Date I</th><td>:</td><td>' . date("d-m-Y", strtotime($quality_services_info->t_date_1)) . '</td><th>Date II</th><td>:</td><td>' . date("d-m-Y", strtotime($quality_services_info->t_date_2)) . '</td></tr>';   


            $html .= '<tr><th>Flight</th><td>:</td><td>' . $quality_services_info->f_name . '</td><th>Drive</th><td>:</td><td>' . $quality_services_info->d_name . '</td></tr>';    
            $html .= '<tr><th>Car </th><td>:</td><td>' . $quality_services_info->c_name . '</td><th>Stay </th><td>:</td><td>' . $quality_services_info->s_name . '</td></tr>';  

            $t_present = '<a target="_blank" href="assets/docs/'.$quality_services_info->t_present.'">View</a>';


            $html .= '<tr><th>Presentation </th><td>:</td><td>' . $t_present . '</td><th>Personnel </th><td>:</td><td>' . $quality_services_info->t_personnel . '</td></tr>';

            $html .= '<tr><th>Amount </th><td>:</td><td>' . $quality_services_info->t_amount . '</td><th>Quantity</th><td>:</td><td>' . $quality_services_info->t_quantity . '</td></tr>';   
            $html .= '<tr><th>Accept </th><td>:</td><td>' . $quality_services_info->t_accept . '</td><th> </th><td></td><td></td></tr>';   

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }


    public function ajax_delete($id)
    {     
        $gel_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        $this->category->delete_income_by_id($id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
