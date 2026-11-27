<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Login_model');
        $this->load->model('Login_model','category'); 
    }
    
    public function index()
    {
        $this->load->helper('url'); 
        $this->load->library('session');
        $data["extra_js"] = array("profile");
        $data['controller'] = base_url('profile');
        $data['page_title'] = "My Profile - Q Circle";
        $data['heading'] = "My Profile";
        $data["country_array"] = $this->Login_model->country_array(1, 'array');
        $data['main_content'] = 'Masters/profile'; 
        $this->load->view('main_content', $data);
    } 

    public function getStateList()
    {
        $states = array();
        $country_id = $this->input->post('country_id');
        if($country_id){
            $con['conditions'] = array('country_id'=>$country_id);
            $states = $this->Login_model->getStates($con);
        }
        
        echo json_encode($states); 
    }

    public function getCityList()
    {
        $cities = array();
        $state_id = $this->input->post('state_id');
        if($state_id){
            $con['conditions'] = array('state_id'=>$state_id);
            $cities = $this->Login_model->getCities($con);
        }
        echo json_encode($cities); 
    }


    // public function getCities()
    // {
    //     $cities = array();
    //     $um_state = $this->input->post('um_state');

    //     if($um_state)
    //     {
    //         $con['conditions'] = array('state_id'=>$um_state);
    //         $cities = $this->Common->city_array($con);
    //     }
    //     echo json_encode($cities);
    // }

    public function update_data()
    {
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $this->load->library('upload');         
        $u_country = $this->input->post('u_country');   
        // Lock - Stakeholder: "All data must be pinned" - every profile field the user edits is required.
        $own = $this->db->select('s_type')->where('s_id', (int) $this->session->userdata('user_id'))->get(TBL_STAKEHOLDER)->row();
        $required = array('um_name' => 'Name', 'um_mobile1' => 'Contact', 's_country' => 'Country', 's_state' => 'State', 's_city' => 'City',
            's_pincode' => 'Pin', 's_dob' => 'Birth Date');
        if($own && can_change_designation($own->s_type))
        {
            $required['s_type'] = 'Designation';
        }
        $check_type = ($own && can_change_designation($own->s_type)) ? $this->input->post('s_type') : ($own ? $own->s_type : NULL);
        if(is_supplier_type($check_type))
        {
            $required['s_gst'] = 'Good Service Tax';
        }
        foreach($required as $field => $label)
        {
            if(trim((string) $this->input->post($field)) === '')
            {
                echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => $label." is required."));
                die;
            }
        }
        if(!DateTime::createFromFormat($formatInput, (string) $this->input->post('s_dob')))
        {
            echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => "Birth Date is not valid."));
            die;
        }
        //$s_dob = date("Y-m-d", strtotime($this->input->post('s_dob'))); 
        $s_dob = DateTime::createFromFormat($formatInput, $this->input->post('s_dob'))->format($formatOutput);
         
        // Q1 - Stakeholder "Edit: All" = every user edits their own record, so always the logged-in user (the posted um_id is ignored).
        $s_id = (int) $this->session->userdata('user_id');
        $data = array(
            's_name' => $this->input->post('um_name'),
            's_mobile1' => $this->input->post('um_mobile1'),
            // 's_mobile2' => $this->input->post('um_mobile2'),
            's_country' => $this->input->post('s_country'),  
            's_state' => $this->input->post('s_state'),  
            's_city' => $this->input->post('s_city'),  
            's_pincode' => $this->input->post('s_pincode'),  
            's_dob' => $s_dob,  
            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),
        );
        $target = $this->db->select('s_type')->where('s_id', (int) $s_id)->get(TBL_STAKEHOLDER)->row();
        $new_type = $target ? $target->s_type : NULL;

        // Designation: editable by everyone, limited to the sign-up choices; an Admin account keeps its designation (Q1 - Stakeholder).
        $posted_type = $this->input->post('s_type');
        if ($target && can_change_designation($target->s_type) && (array_key_exists((string) $posted_type, designation_options()) || $posted_type === $target->s_type))
        {
            $new_type = $posted_type;
            $data['s_type'] = $new_type;
        }

        // Good Service Tax can only be edited on a Supplier record (Q1 - Stakeholder).
        if (is_supplier_type($new_type))
        {
            $data['s_gst'] = $this->input->post('s_gst');
        }
        $this->category->update_user_data(array('s_id ' => $s_id), $data);

        // Keep the logged-in user's session in step with their new designation.
        if (isset($data['s_type']) && (int) $s_id === (int) $this->session->userdata('user_id'))
        {
            $this->session->set_userdata('u_type', $data['s_type']);
        }
        $response = array("status" => "ok", "heading" => "Update", "message" => "Profile Update Successfully."); 
        echo json_encode($response);
        die;     
    }  

    public function update_password() 
    {
        $res = array(); 
        if(count($_POST) > 0)
        {    
            $s_id  = $this->session->userdata('user_id'); 
            $current_password = $this->input->post('current_password');
            $new_password = $this->input->post('password');
            $s_p_v = $this->db->query("SELECT s_id , s_p_v from ". TBL_STAKEHOLDER ." where s_id ='$s_id '")->row()->s_p_v;
            if ($current_password == $new_password) 
            {
                $res['status'] = 'alert'; 
                $res['message'] = 'Current password & New password do not same.';
            }
            elseif ($current_password != $s_p_v) 
            {
                $res['status'] = 'fail'; 
                $res['message'] = 'Sorry! Current password is wrong.';
            }            
            else
            {
                $data=array(
                    "s_p_v"  => $new_password, 
                    "s_password"  => md5($new_password), 
                );  
                $this->category->update_user_data(array('s_id ' => $s_id ), $data);
                $res['status']  = 'ok';   
                $res['message'] = 'Password Change successfully.'; 
            }           
        }
        header("Content-Type: application/json");
        echo json_encode($res);
        exit;
    }  
}
