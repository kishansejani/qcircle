<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();        
        $this->load->helper('url');
        
        $this->load->model('Login_model', 'category');
        $this->load->model('Login_model');
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("login");
        $data['controller'] = base_url('login');
        $data['page_title'] = "Login - Q Circle";
        $this->load->view('Login/Before/login', $data);
    }

    function sign_up()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("sign-up");
        $data['controller'] = base_url('index.php/login/sign_up');
        $data["country_array"] = $this->Login_model->country_array(1, 'array');
        $data['page_title'] = "Sign Up - Q Circle";
        $this->load->view('Login/Before/register', $data);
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
    
    function recover_password()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("recover-password");
        $data['controller'] = base_url('index.php/login/recover_password');
        $data['page_title'] = "Recover Password - GadiGhoda";
        $this->load->view('Login/Before/recover-password', $data);
    }

    public function register()
    {   
        date_default_timezone_set('Asia/Calcutta');
        $required = array('s_name' => 'Name', 's_mobile1' => 'Contact', 'u_country' => 'Country', 'u_state' => 'State', 'u_city' => 'City',
            's_pincode' => 'Pin', 's_type' => 'Designation', 's_dob' => 'Birth Date', 'password' => 'Password');
        if(is_supplier_type($this->input->post('s_type')))
        {
            $required['s_gst'] = 'Good Service Tax';
        }
        foreach($required as $field => $label)
        {
            if(trim((string) $this->input->post($field)) === '')
            {
                echo json_encode(array("status" => "Alert", "message" => $label." is required."));
                die;
            }
        }
        if(!DateTime::createFromFormat('d M, Y', (string) $this->input->post('s_dob')))
        {
            echo json_encode(array("status" => "Alert", "message" => "Birth Date is not valid."));
            die;
        }
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $s_mobile1 = $this->input->post('s_mobile1');  
        $s_mobile2 = $this->input->post('s_mobile2');  
        $u_country = $this->input->post('u_country');   
        $s_dob = DateTime::createFromFormat($formatInput, $this->input->post('s_dob'))->format($formatOutput);
        // print_r($s_dob);
        // die();
        // exit();
        // $s_dob =  DateTime::createFromFormat('d M, Y', $this->input->post('s_dob'))->format('Y-m-d');
        // $s_dob = DateTime::createFromFormat($formatInput, $this->input->post('s_dob'))->format($formatOutput);
       

        $get_id = "";
        $sql_query = $this->db->query("SELECT s_id, s_mobile1, s_mobile2, publish FROM ". TBL_STAKEHOLDER ." WHERE s_mobile1='$s_mobile1' ")->row();
        if (isset($sql_query)) 
        {
            $get_id =  $sql_query->s_id;   
        }

        if(empty($get_id))
        {
            $this->db->select('e.s_id, e.s_code');
            $this->db->order_by("e.s_id", "desc"); 
            $this->db->limit("1");  
            $s_query = $this->db->get(TBL_STAKEHOLDER . ' e');
            $s_data = ($s_query->num_rows() > 0)?$s_query->result_array():FALSE; 
            
            if(empty($s_data[0]["s_code"])  OR $s_data[0]["s_code"] == "Qcircle")
            {
                $s_get_code = 0;
            }
            else
            {
                $s_get_code = $s_data[0]["s_code"];
            }
            $s_code = sprintf('%04u', $s_get_code + 1); 

            $phonecode = $this->db->query("SELECT id, phonecode from ". TBL_COUNTRIES ." where id='$u_country'")->row()->phonecode; 

            $data = array(
                's_code' => $s_code,
                's_name' => ucwords(strtolower($this->input->post('s_name'))),
                's_type' => $this->input->post('s_type'),
                's_gst' => is_supplier_type($this->input->post('s_type')) ? $this->input->post('s_gst') : NULL,
                's_country_code' => "+".$phonecode,
                's_mobile1' => $s_mobile1,
                // 's_mobile2' => $s_mobile2,
                's_dob' => $s_dob,  
                's_country' => $u_country, 
                's_state' => $this->input->post('u_state'), 
                's_city' => $this->input->post('u_city'),  
                's_pincode' => $this->input->post('s_pincode'), 
                's_p_v' => $this->input->post('password'),   
                's_password' => md5($this->input->post('password')),   
                'add_date' => date("Y-m-d H:i:s"), 
                'date' => date("Y-m-d"),
                'time' => date("H:i:s"), 
            ); 
            
            $insert = $this->category->save_emp_data($data);
            if($insert)
            {
                $this->load->library('session');
                $this->session->set_userdata(array(
                    'user_id' => $insert,
                    'username' => $data['s_name'],
                    'password' => $data['s_password'],
                    'u_type' => $data['s_type'],
                    'validated' => true,
                ));
                $this->category->save_ula_data(array(
                    'ula_user_id' => $insert,
                    'ula_details' => "Login",
                    'ula_ip' => $_SERVER['REMOTE_ADDR'],
                    'ula_type' => $data['s_type'],
                    'date_time' => date("Y-m-d H:i:s"),
                ));
            }
            // $response = array("status" => "Success",  "message" => "You have successfully registered with us. <h5 style='color:#fff; line-height:25px; margin-bottom: 0rem;'> Please note down your username is $s_code</h5> Our team will be verify & activated your account within 24 hours.");  
            $response = array("status" => "Success",  "message" => "You have successfully registered with us. <h5 style='color:#fff; line-height:25px; margin-bottom: 0rem;'> Please note down your username is $s_code</h5>"); 
        }
        else
        { 
            $response = array("status" => "Alert", "message" => "You have already registered with us.");
        } 
        echo json_encode($response);
        die;
    }   

    public function check_auth() 
    { 
        $this->load->library('session');
        $result = array();
        $username = $this->input->post('username'); 
        $password = md5($this->input->post('password')); 
         
        date_default_timezone_set('Asia/Calcutta');
        $current_date_time = date("Y-m-d H:i:s");
        $new_date_time = strtotime($current_date_time);
        $server_ip = $_SERVER['REMOTE_ADDR']; 

        $s_id = "";
        $s_name = "";
        $s_type = "";
        $s_password = "";
        $s_server_ip = "";
        //$sql_query = $this->db->query("select s_id, s_name, s_code, s_type, s_password, status from ". TBL_STAKEHOLDER ." where  s_code='$username' and s_password='$password' and status='1' and password_expired_str IS NULL OR password_expired_str >='$new_date_time'")->row(); 
        $sql_query = $this->db->query("select s_id, s_name, s_code, s_type, s_password, status, s_server_ip from ". TBL_STAKEHOLDER ." where  s_code='$username' and s_password='$password' and status='1' and password_expired_str IS NULL OR password_expired_str >='$new_date_time'")->row(); 
        if (isset($sql_query)) 
        {
            $s_id =  $sql_query->s_id;
            $s_name =  $sql_query->s_name;
            $s_type =  $sql_query->s_type;
            $s_password =  $sql_query->s_password;
            $s_server_ip =  $sql_query->s_server_ip;
        }

        if(!empty($s_id))
        { 
            
                $data = array(
                    'password_expired' => NULL,  
                    'password_expired_str' => NULL,  
                ); 
                $this->category->update_user_data(array('s_id' => $s_id), $data); 

                $data1 = array(
                    'user_id' => $s_id,
                    'username' => $s_name, 
                    'password' => $s_password, 
                    'u_type' => $s_type, 
                    'validated' => true,
                ); 
                $this->session->set_userdata($data1); 
                
                $login_attemp_data1 = 
                array(
                        'ula_user_id' => $s_id, 
                        'ula_details' => "Login",
                        'ula_ip' => $_SERVER['REMOTE_ADDR'],
                        'ula_type' => $s_type, 
                        'date_time' => date("Y-m-d H:i:s"), 
                    ); 
                $this->category->save_ula_data($login_attemp_data1);   
                $response = array("status" => "Success", "message" => "Login Successfully! Please wait...");
            
        } 
        else 
        {     
            // $response = array("status" => "Alert", "message" => "Enter correct details.");
            $response = "";
        } 
        header("Content-Type: application/json");
        echo json_encode($response);
        die; 
    } 

    public function forgot_password()
    { 
        date_default_timezone_set('Asia/Calcutta'); 
        $um_email = $this->input->post('register_email');  
             
        $um_business_name = ""; 
        $um_id = ""; 
        $um_parent_id = ""; 
        $donor_query = $this->db->query("SELECT um_id, um_parent_id, um_email, um_business_name  from ". TBL_USER ." where um_email='$um_email' order by um_id asc limit 1 ")->row(); 
        if (isset($donor_query)) 
        {
            $um_business_name =  $donor_query->um_business_name;
            $um_id =  $donor_query->um_id;
            $um_parent_id =  $donor_query->um_parent_id;

            $str = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890!@#$%^&*()_+';
            $shuffled = str_shuffle($str);
            $password=substr($shuffled,0,13);
            $new_password = password_hash($password, PASSWORD_DEFAULT);

            $current_date_time = date('Y-m-d H:i:s');
            $add_date_time = strtotime("$current_date_time + 10 minute");
            $new_date_time = date('Y-m-d H:i:s', $add_date_time);
                                                
            $this->db->set('um_password', $new_password); //value that used to update column  
            $this->db->set('password_expired', $new_date_time); //value that used to update column  
            $this->db->set('password_expired_str', $add_date_time); //value that used to update column  
            $this->db->where('um_id', $um_id); //which row want to upgrade  
            $this->db->update(TBL_USER);   

            $find_esm = $this->db->query("SELECT es_um_id, status from ". TBL_EMAIL_SETUP_MASTER ." where es_um_id='$um_parent_id' and status='1'")->num_rows();

            $es_host = "";
            $es_smtpauth = "";
            $es_smtpsecure = "";
            $es_port = "";
            $es_name = "";
            $es_username = "";
            $es_password = "";
            if($find_esm > 0)
            {
                $sql_email_setup = $this->db->query("SELECT es_id, es_um_id, es_host, es_smtpauth, es_smtpsecure, es_port, es_name, es_username, es_password, status from ". TBL_EMAIL_SETUP_MASTER ." where es_um_id='$um_parent_id'")->row();
            }
            else
            {
                $sql_email_setup = $this->db->query("SELECT es_id, es_um_id, es_host, es_smtpauth, es_smtpsecure, es_port, es_name, es_username, es_password from ". TBL_EMAIL_SETUP_MASTER ." where es_um_id='1' ")->row();
            }             
            if (isset($sql_email_setup)) 
            {
                $es_host =  $sql_email_setup->es_host;   
                $es_smtpauth =  $sql_email_setup->es_smtpauth;   
                $es_smtpsecure =  $sql_email_setup->es_smtpsecure;   
                $es_port =  $sql_email_setup->es_port;   
                $es_name =  $sql_email_setup->es_name;   
                $es_username =  $sql_email_setup->es_username;   
                $es_password =  $sql_email_setup->es_password;   
            }

            $this->load->library('phpmailer_lib');        
            $mail = $this->phpmailer_lib->load();

            $mail->SMTPOptions = array(
                          'ssl' => array(
                              'verify_peer' => false,
                              'verify_peer_name' => false,
                              'allow_self_signed' => true
                          )
                      );

            $mail->SMTPDebug = 0;                                 
            $mail->isSMTP();                                      
            $mail->isHTML(true); 
            $mail->Host = $es_host;  
            $mail->SMTPAuth = $es_smtpauth;
            $mail->Username = $es_username;
            $mail->Password = $es_password;
            $mail->SMTPSecure = $es_smtpsecure;
            $mail->Port = $es_port; 

            $find_uefm = $this->db->query("SELECT u_e_um_id, u_et_id from ". TBL_USER_EMAIL_FORMAT_MASTER ." where u_e_um_id='$um_parent_id' and u_et_id='233'")->num_rows();

            $get_subject = "";
            $get_bottom_description = "";
            $get_top_description = "";
            if($find_uefm > 0)
            {
                $email_format_query = $this->db->query("SELECT u_e_um_id, u_et_id, u_e_subject, u_e_top_description, u_e_bottom_description from ". TBL_USER_EMAIL_FORMAT_MASTER ." where u_e_um_id='$um_parent_id' and u_et_id='233'")->row();
            }
            else
            {
                $email_format_query = $this->db->query("SELECT u_e_um_id, u_et_id, u_e_subject, u_e_top_description, u_e_bottom_description from ". TBL_USER_EMAIL_FORMAT_MASTER ." where u_e_um_id='1' and u_et_id='233'")->row();
            }  
            if (isset($email_format_query)) 
            {
                $get_subject =  $email_format_query->u_e_subject;   
                $get_bottom_description =  $email_format_query->u_e_bottom_description;   
                $get_top_description =  $email_format_query->u_e_top_description;   
            }  

            $mail->setFrom($es_username, $es_name);
            $mail->addReplyTo($es_username, $es_name);
            $mail->addAddress($um_email);
            $mail->Subject = $get_subject;

            $mail_message = '<table border="0" cellspacing="4" cellpadding="4">';
            $mail_message .= '<tr><td>Hi ' . $um_business_name . ',</td></tr>'; 
            $mail_message .= '<tr><td>' . $get_top_description . '</td></tr>';   
            $mail_message .= '<tr><td>Username : ' . $um_email . '</td></tr>';  
            $mail_message .= '<tr><td>Password : ' . $password . '</td></tr>'; 
            $mail_message .= '<tr><td></td></tr>';   
            $mail_message .= '<tr><td>' . $get_bottom_description . '</td></tr>';   
            $mail_message .= '</table>'; 
            $mail->Body = $mail_message;
            $mail->send();   
 
            $response = array("status" => "Success", "message" => "Password reset successfully. Please check your e-mail.");  
        }
        else 
        {
            $response = array("status" => "Alert", "heading" => "Unknown Error", "message" => "Sorry! Your e-mail id not registered with us.");
        } 
         
        echo json_encode($response); 
    }
       
    public function logout() 
    { 
        $this->load->library('session');
        $username = $this->session->userdata('user_id');  
        if($username)
        { 
            $login_attemp_data = array(
                'ula_user_id' => $this->session->userdata('user_id'), 
                'ula_type' => $this->session->userdata('u_type'),
                'ula_ip' => $_SERVER['REMOTE_ADDR'], 
                'ula_details' => "Logout", 
                'date_time' => date("Y-m-d H:i:s"), 
            ); 
            $this->category->save_ula_data($login_attemp_data);
        }
        $this->session->sess_destroy(); 
        $data["extra_js"] = array("login");
        $data['controller'] = base_url('login');
        $data['page_title'] = "Login - Q Circle Portal";
        $this->load->view('Login/Before/login', $data);
    }
 
}
