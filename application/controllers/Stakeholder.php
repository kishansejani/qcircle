<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Stakeholder extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Stakeholder_Model');
        $this->load->model('Stakeholder_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("stakeholder");
        $data['controller'] = base_url('stakeholder');
        $data['page_title'] = "Stakeholder - Q Circle";
        $data['heading'] = "Stakeholder";
        $data['button_title'] = "Add New";
        // $data["company_array"] = $this->Common->company_array(1, 'array'); 
        $data['main_content'] = 'Masters/stakeholder';
        $this->load->view('main_content', $data); 
	} 

    function Manage_Stakeholder()
    {
        $this->load->helper('url'); 
        // $this->load->library('session');
        $data["extra_js"] = array("stakeholder");
        $data['controller'] = base_url('stakeholder');
        $data['page_title'] = "Manage Stakeholder - Q Circle";
        $data['heading'] = "Manage Stakeholder";
        $data['main_content'] = 'Masters/manage-stakeholder'; 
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
            $row[] = '<a type="button" data-id="'.$category->s_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.$category->s_code.'</a> ';
            $row[] = ucwords($category->s_name); 
            // $row[] = "Business"; 
            $row[] = $category->s_type; 
            $row[] = "+".$category->phonecode." ".$category->s_mobile1;   
            $row[] = date("d-m-Y", strtotime($category->s_dob));
            // $row[] = $category->country;  
            // $row[] = $category->state;  
            $row[] = $category->city;  
            $row[] = $category->s_pincode;   
            if($category->s_business1 == 'Yes')   
                $row[] = '<div class=""> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->s_id.'" switch="bool" checked onclick="business_I_no('."'".$category->s_id."'".')"/>
                    <label for="square-switch1'.$category->s_id.'" data-on-label="Yes"></label>
                </div>
            </div>';   
            else
             $row[] = '<div class=""> 
                <div class="square-switch ">
                    <input type="checkbox" id="square-switch1'.$category->s_id.'" switch="bool" onclick="business_I_yes('."'".$category->s_id."'".')"/>
                    <label for="square-switch1'.$category->s_id.'" data-off-label="No"></label>
                </div>
            </div>';
            // $row[] = $category->s_p_v;   
            // $row[] = $category->s_gst;   
            $url = base_url();  
            $row[] = '<a class="delete_btn" data-id="'.$category->s_id.'"><i class="bx bx-trash"></i></a>'; 
            

            // if($category->status == '1')
            //     $row[] = '<a class="active-btn" href="javascript:void(0)" onclick="category_deactive('."'".$category->s_id."'".')"><span class="badge badge-success">Active</span></a>';   
            // else
            //     $row[] = '<a class="deactive-btn" href="javascript:void(0)" onclick="category_active('."'".$category->s_id."'".')"><span class="badge badge-danger">Inactive</span></a>';

            // $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->s_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a><a class="delete_btn" data-id="'.$category->s_id.'"><i class="bx bx-trash"></i></a>';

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

    public function business_I_yes($id)
    {
        $verified_date = date("Y-m-d");
        $data = array();
        $sql = "update ". TBL_STAKEHOLDER ." set s_business1='Yes' where s_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function business_I_no($id)
    {
        $verified_date = date("Y-m-d");
        $data = array();
        $sql = "update ". TBL_STAKEHOLDER ." set s_business1='No' where s_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function ajax_add()
    {        
        $user_id = $this->session->userdata('user_id');
        $s_email = $this->input->post('s_email');
        $fetch_details = "";
        $sql_query = $this->db->query("select s_id, s_email from ". TBL_STAKEHOLDER ." where s_email='$s_email' ")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->s_id;  
        }

        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Add", "message" => "Data Already Exist.");
        }
        else
        {
            $s_code = substr(strtoupper($this->input->post('s_name')), 0, 3).str_pad(rand(0, pow(10, 5)-1), 5, '0', STR_PAD_LEFT);
            $str = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890!@#$%^&*_+';
            $shuffled = str_shuffle($str);
            $password=substr($shuffled,0,10); 

            $data = array(
                's_code' => $s_code,  
                's_name' => $this->input->post('s_name'),  
                's_mobile1' => $this->input->post('s_mobile1'),
                's_mobile2' => $this->input->post('s_mobile2'),
                // 's_email' => $this->input->post('s_email'),
                's_address' => $this->input->post('s_address'),
                's_pincode' => $this->input->post('s_pincode'),
                // 's_salary' => $this->input->post('s_salary'),
                's_type' => $this->input->post('s_type'),
                's_p_v' => $password,
                's_password' => md5($password),   
                'add_uid' => $this->session->userdata('user_id'),
                'add_date' => date("Y-m-d H:i:s"),
                'date' => date("Y-m-d"),
                'time' => date("H:i:s"), 
            );
            $insert = $this->category->save($data);         
            $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully."); 
        }
        echo json_encode($response);
        die;
    }

    public function ajax_edit($id)
    {
        // $data = $this->category->get_by_id($id);
        // echo json_encode($data);
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $data['s_data'] = $this->category->get_by_id($id);
        if(!empty($data['s_data']->s_dob))  { $s_dob = date("d M, Y", strtotime($data['s_data']->s_dob));  }
        $data['s_id'] =  $data['s_data']->s_id;
        $data['s_name'] =  $data['s_data']->s_name;
        $data['s_mobile1'] =  $data['s_data']->s_mobile1;
        $data['s_mobile2'] =  $data['s_data']->s_mobile2;
        $data['s_type'] =  $data['s_data']->s_type;
        $data['s_address'] =  $data['s_data']->s_address;
        $data['s_pincode'] =  $data['s_data']->s_pincode; 
        $data['s_dob'] = $s_dob; 
        echo json_encode($data); 
    }

    public function ajax_update()
    {
        $user_id = $this->session->userdata('user_id');
        $id = $this->input->post('s_id');
        $s_email = $this->input->post('s_email');  
        $fetch_details = "";
        $sql_query = $this->db->query("select s_id, s_email from ". TBL_STAKEHOLDER ." where s_email='$s_email' and  s_id!='$id'")->row();
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->s_id;  
        } 
        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Update", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                's_name' => $this->input->post('s_name'),  
                's_mobile1' => $this->input->post('s_mobile1'),
                // 's_email' => $this->input->post('s_email'),
                's_address' => $this->input->post('s_address'),
                's_pincode' => $this->input->post('s_pincode'),
                // 's_salary' => $this->input->post('s_salary'),
                's_type' => $this->input->post('s_type'),
                'update_uid' => $this->session->userdata('user_id'),
                'update_date' => date("Y-m-d H:i:s"),  
            );
            $this->category->update(array('s_id' => $id), $data); 
            $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        }
        echo json_encode($response);
        die;        
    }

    public function update_column()
    {
        $user_id = $this->session->userdata('user_id');
        $get_id = $this->input->post('id');
        $s_column = $this->input->post('column_data'); 

        $fetch_details = "";
        $sql_query = $this->db->query("select s_id, s_column from ". TBL_STAKEHOLDER_MANAGE ." where s_column='$s_column' and  s_id!='$get_id'")->row();
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->s_id;  
        } 
        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Update", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                's_column' => $s_column,  
                'update_uid' => $this->session->userdata('user_id'),
                'update_date' => date("Y-m-d H:i:s"),  
            );
            $this->category->manage_update(array('s_id' => $get_id), $data); 
            $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        }
        echo json_encode($response);
        die;        
    }

    function get_details() 
    {
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 

            $heading = $quality_services_info->s_name." Details"; 

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Identification</th><td>:</td><td>' . $quality_services_info->s_code . '</td><th>Name</th><td>:</td><td>' . $quality_services_info->s_name . '</td></tr>';   

            $get_cg = "";
            $sql_query = $this->db->query("select cg_id, add_uid, cg_qp_id, cg_accept, cg_rate from ". TBL_COUNSELLING ." where add_uid='$id'")->row();
            if (isset($sql_query)) 
            {
                $get_cg =  $sql_query->cg_rate;  
            } 

            if($get_cg > 89999)
                $s_business2 = "Yes";
            else
                $s_business2 = "No";

            $html .= '<tr><th>Business I</th><td>:</td><td>' . $quality_services_info->s_business1 . '</td><th>Business II</th><td>:</td><td>' . $s_business2 . '</td></tr>';   
            $html .= '<tr><th>Contact</th><td>:</td><td>' . $quality_services_info->s_mobile1 . '</td><th>Designation</th><td>:</td><td>' . $quality_services_info->s_type . '</td></tr>';    
            $html .= '<tr><th>Country </th><td>:</td><td>' . $quality_services_info->country . '</td><th>State </th><td>:</td><td>' . $quality_services_info->state . '</td></tr>';  
            $html .= '<tr><th>City </th><td>:</td><td>' . $quality_services_info->city . '</td><th>Pin </th><td>:</td><td>' . $quality_services_info->s_pincode . '</td></tr>';  
            $html .= '<tr><th>Birth Date </th><td>:</td><td>' . date("d-m-Y", strtotime($quality_services_info->s_dob)) . '</td><th>Password</th><td>:</td><td>' . $quality_services_info->s_p_v . '</td></tr>';  
            if($quality_services_info->s_type == "Customer" OR $quality_services_info->s_type == "Supplier")
            {
                $html .= '<tr><th>Good Service Tax</th><td>:</td><td>' . $quality_services_info->s_gst . '</td><th></th><td></td><td></td></tr>';      
            }

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }

    public function category_active($id)
    {
        $data = array();
        $sql = "update ". TBL_STAKEHOLDER ." set status='1' where s_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function category_deactive($id)
    {
        $data = array();
        $sql = "update ". TBL_STAKEHOLDER ." set status='0' where s_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function ajax_delete($id)
    {     
        $get_id = $id;
        $tbl_name = ""; 
        $fetch_id1 = "";
        $query = $this->db->query("select t_s_id from ". TBL_TASK ." where t_s_id='$get_id'")->row();  
        if(isset($query)) 
        {
            $fetch_id1 =  $query->t_s_id; 
            $tbl_name = "Task";
        } 
        $fetch_id2 = "";
        $query = $this->db->query("select l_s_id from ". TBL_LEAVE ." where l_s_id='$get_id'")->row();  
        if(isset($query)) 
        {
            $fetch_id2 =  $query->l_s_id; 
            $tbl_name = "Leave";
        }  
        if($get_id == $fetch_id1 OR $get_id == $fetch_id2)
        {
            $response = array("status" => "not", "heading" => "Not Delete", "tbl_name" => $tbl_name);
        } 
        else
        {
            $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
            $this->category->delete_by_id($id); 
        } 
        echo json_encode($response);  
        die;
    }
 

	 
}
