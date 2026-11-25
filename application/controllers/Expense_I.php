<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_I extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Expense_I_Model');
        $this->load->model('Expense_I_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("expense-i");
        $data['controller'] = base_url('expense-i');
        $data['page_title'] = "Expense I - Q Circle";
        $data['heading'] = "Expense I";
        $data['button_title'] = "Add New";
        $data["vertical_array"] = $this->Common->vertical_array(1, 'array'); 
        $data["exp_head_array"] = $this->Common->exp_head_array(1, 'array'); 
        $data["supplier_array"] = $this->Common->supplier_array(1, 'array'); 
        $data['main_content'] = 'Masters/expense-i';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            // $row[] = date("d-m-Y", strtotime($category->add_date));   

            $row[] = '<a type="button" data-id="'.$category->em1_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.date("d-m-Y", strtotime($category->add_date)).'</a> ';
            $row[] = $category->v_name;  
            $row[] = $category->eh_name;  
            $row[] = $category->esh_name;  
            // $row[] = $category->em1_p_mode;  
            $row[] = $category->s_name;   
            if(!empty($category->em1_bill))
            {
                $row[] = '<a target="_blank" href="assets/docs/'.$category->em1_bill.'">View</a>';
            }
            else
            {
                $row[] = '---';
            }

            $row[] = $category->em1_amount;  
            $row[] = $category->em1_verification;  
            if($category->em1_paid == 'Yes')   
                $row[] = '<div class=" disable_div"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->em1_id .'" switch="bool" checked onclick="l_warning_1_deactive('."'".$category->em1_id ."'".')"/>
                    <label for="square-switch1'.$category->em1_id .'" data-on-label="Yes"></label>
                </div>
            </div>';   
            else 
            $row[] = '<div class=" "> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->em1_id .'" switch="bool" onclick="paid('."'".$category->em1_id ."'".')"/>
                    <label for="square-switch1'.$category->em1_id .'" data-off-label="No"></label>
                </div>
            </div>'; 
            $row[] = '<a class="delete_btn" data-id="'.$category->em1_id.'"><i class="bx bx-trash"></i></a>'; 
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

    public function getProduct()
    {
        $products = array();
        $em1_p_id = $this->input->post('em1_p_id'); 
        if($em1_p_id){
            $con['conditions'] = array('v_id'=>$em1_p_id);
            $products = $this->category->getProduct($con);
        }
        
        echo json_encode($products); 
    }

    public function getSubHead()
    {
        $sub_head = array();
        $em1_eh_id = $this->input->post('em1_eh_id'); 
        if($em1_eh_id){
            $con['conditions'] = array('eh_id'=>$em1_eh_id);
            $sub_head = $this->category->getSubHead($con);
        }
        
        echo json_encode($sub_head); 
    }

    public function get_data($id)
    { 
        $data['t_data'] = $this->category->get_product_data($id);  
        $data['em1_rate'] =  $data['t_data']->p_price; 
        $data['em1_gst'] =  $data['t_data']->p_gst; 
        echo json_encode($data);
    }

    public function ajax_add()
    {        
        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
        $em1_exp_date = DateTime::createFromFormat($formatInput, $this->input->post('em1_exp_date'))->format($formatOutput);

        $this->load->library('upload');
        $em1_bill = "";        
        if(!empty($_FILES['em1_bill']['name']) && count(array_filter($_FILES['em1_bill']['name'])) > 0)
        { 
            for($i = 0; $i < count($_FILES['em1_bill']['name']); $i++)
            { 
                $_FILES['file1']['name']     = $_FILES['em1_bill']['name'][$i]; 
                $_FILES['file1']['type']     = $_FILES['em1_bill']['type'][$i]; 
                $_FILES['file1']['tmp_name'] = $_FILES['em1_bill']['tmp_name'][$i]; 
                $_FILES['file1']['error']     = $_FILES['em1_bill']['error'][$i]; 
                $_FILES['file1']['size']     = $_FILES['em1_bill']['size'][$i]; 
                 
                $this->upload->initialize($this->set_upload_options()); 
                if($this->upload->do_upload('file1'))
                { 
                    $em1_bill_Data = $this->upload->data(); 
                    $em1_bill = $em1_bill_Data['file_name'];
                }
            } 
        }

        $data = array(
            'em1_p_id' => $this->input->post('em1_p_id'),  
            'em1_eh_id' => $this->input->post('em1_eh_id'),  
            'em1_esh_id' => $this->input->post('em1_esh_id'),  
            'em1_p_mode' => $this->input->post('em1_p_mode'),   
            'em1_s_id' => $this->input->post('em1_s_id'),   
            'em1_bill' => $em1_bill,   
            'em1_sp_id' => $this->input->post('em1_sp_id'),     
            'em1_exp_date' => $em1_exp_date,     
            'em1_order' => $this->input->post('em1_order'),     
            'em1_qty' => $this->input->post('em1_qty'),     
            'em1_rate' => $this->input->post('em1_rate'),     
            'em1_gst' => $this->input->post('em1_gst'),     
            'em1_amount' => $this->input->post('em1_amount'),     
            'em1_verification' => $this->input->post('em1_verification'), 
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
        $sql = "update ". TBL_EXPENSE_1 ." set em1_paid='Yes', update_uid='".$user_id."', update_date='".$update_date."' where em1_id ='".$id."'";   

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

    function get_details() 
    {
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 

            $heading = $quality_services_info->eh_name." Expense Details"; 

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Vertical</th><td>:</td><td>' . $quality_services_info->v_name . '</td><th>Head I</th><td>:</td><td>' . $quality_services_info->eh_name . '</td></tr>';   
  
            $html .= '<tr><th>Head II</th><td>:</td><td>' . $quality_services_info->esh_name . '</td><th>Supplier</th><td>:</td><td>' . $quality_services_info->s_name . '</td></tr>';   
            $html .= '<tr><th>Product</th><td>:</td><td>' . $quality_services_info->p_name . '</td><th>Rate </th><td>:</td><td>' . $quality_services_info->em1_rate . '</td></tr>';    
            $html .= '<tr><th>Quantity </th><td>:</td><td>' . $quality_services_info->em1_qty . '</td><th>Amount </th><td>:</td><td>' . $quality_services_info->em1_amount . '</td></tr>';  
            $html .= '<tr><th>Mode </th><td>:</td><td>' . $quality_services_info->em1_p_mode . '</td><th>Expiry </th><td>:</td><td>' . date("d-m-Y", strtotime($quality_services_info->em1_exp_date)) . '</td></tr>';  
            $html .= '<tr><th>Verification </th><td>:</td><td colspan="4">' . $quality_services_info->em1_verification . '</td></tr>'; 
            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
 

	 
}
