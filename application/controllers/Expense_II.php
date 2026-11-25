<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_II extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Expense_II_Model');
        $this->load->model('Expense_II_Model','category'); 
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("expense-ii");
        $data['controller'] = base_url('expense-ii');
        $data['page_title'] = "Expense II - Q Circle";
        $data['heading'] = "Expense II";
        $data['button_title'] = "Add New";
        $data["vertical_array"] = $this->Common->vertical_array(1, 'array'); 
        $data["exp_head_array"] = $this->Common->exp_head_array(1, 'array'); 
        $data["supplier_array"] = $this->Common->supplier_array(1, 'array'); 
        $data['main_content'] = 'Masters/expense-ii';
        $this->load->view('main_content', $data); 
    } 

    public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            $row[] = date("d-m-Y", strtotime($category->add_date));  
            $row[] = $category->v_name;  
            $row[] = $category->eh_name;  
            $row[] = $category->esh_name;  
            // $row[] = $category->em2_p_mode;  
            $row[] = $category->s_name;   
            if(!empty($category->em2_bill))
            {
                $row[] = '<a target="_blank" href="assets/docs/'.$category->em2_bill.'">View</a>';
            }
            else
            {
                $row[] = '---';
            }

            $row[] = $category->em2_amount;  
            $row[] = $category->em2_p_mode;  
            $row[] = $category->em2_verification;  
            if($category->em2_paid == 'Yes')   
                $row[] = '<div class=" disable_div"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->em2_id .'" switch="bool" checked onclick="l_warning_1_deactive('."'".$category->em2_id ."'".')"/>
                    <label for="square-switch1'.$category->em2_id .'" data-on-label="Yes"></label>
                </div>
            </div>';   
            else 
            $row[] = '<div class=" "> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->em2_id .'" switch="bool" onclick="paid('."'".$category->em2_id ."'".')"/>
                    <label for="square-switch1'.$category->em2_id .'" data-off-label="No"></label>
                </div>
            </div>'; 
            $row[] = '<a class="delete_btn" data-id="'.$category->em2_id.'"><i class="bx bx-trash"></i></a>'; 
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

    public function getSubHead()
    {
        $sub_head = array();
        $em2_eh_id = $this->input->post('em2_eh_id'); 
        if($em2_eh_id){
            $con['conditions'] = array('eh_id'=>$em2_eh_id);
            $sub_head = $this->category->getSubHead($con);
        }
        
        echo json_encode($sub_head); 
    } 

    public function ajax_add()
    {        
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
        // $em2_exp_date = DateTime::createFromFormat($formatInput, $this->input->post('em2_exp_date'))->format($formatOutput);

        $this->load->library('upload');
        $em2_bill = "";        
        if(!empty($_FILES['em2_bill']['name']) && count(array_filter($_FILES['em2_bill']['name'])) > 0)
        { 
            for($i = 0; $i < count($_FILES['em2_bill']['name']); $i++)
            { 
                $_FILES['file1']['name']     = $_FILES['em2_bill']['name'][$i]; 
                $_FILES['file1']['type']     = $_FILES['em2_bill']['type'][$i]; 
                $_FILES['file1']['tmp_name'] = $_FILES['em2_bill']['tmp_name'][$i]; 
                $_FILES['file1']['error']     = $_FILES['em2_bill']['error'][$i]; 
                $_FILES['file1']['size']     = $_FILES['em2_bill']['size'][$i]; 
                 
                $this->upload->initialize($this->set_upload_options()); 
                if($this->upload->do_upload('file1'))
                { 
                    $em2_bill_Data = $this->upload->data(); 
                    $em2_bill = $em2_bill_Data['file_name'];
                }
            } 
        }

        $data = array(
            'em2_p_id' => $this->input->post('em2_p_id'),  
            'em2_eh_id' => $this->input->post('em2_eh_id'),  
            'em2_esh_id' => $this->input->post('em2_esh_id'),  
            'em2_p_mode' => $this->input->post('em2_p_mode'),   
            'em2_s_id' => $this->input->post('em2_s_id'),   
            'em2_bill' => $em2_bill,       
            'em2_amount' => $this->input->post('em2_amount'),     
            'em2_verification' => $this->input->post('em2_verification'), 
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );
        $insert = $this->category->save($data);          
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

    public function paid($id)
    {
        date_default_timezone_set('Asia/Calcutta');
        $update_date = date("Y-m-d H:i:s");
        $user_id = $this->session->userdata('user_id'); 
        $sql = "update ". TBL_EXPENSE_2 ." set em2_paid='Yes', update_uid='".$user_id."', update_date='".$update_date."' where em2_id ='".$id."'";   

        $res = $this->db->query($sql);

        $response = array("status" => "ok", "heading" => "Update.", "message" => "Data Update Successfully.");
        echo json_encode($response);  
        die;
    }

    public function ajax_delete($id)
    {     
        $gel_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        echo json_encode($response);  
        die;
    }
 

     
}
