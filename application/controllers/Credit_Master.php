<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Credit_Master extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Credit_Master_Model');
        $this->load->model('Credit_Master_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("credit-master");
        $data['controller'] = base_url('credit-master');
        $data['page_title'] = "Credit - Q Circle";
        $data['heading'] = "Credit";
        $data['button_title'] = "Add New";
        // $data["product_array"] = $this->Common->product_array(1, 'array'); 
        $data["vertical_array"] = $this->Common->vertical_array(1, 'array'); 
        $data['main_content'] = 'Masters/credit-master';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list()
    {
        $u_type = $this->session->userdata('u_type'); 
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            // $row[] = $no++;  
            $row[] = $category->s_name;  
            $row[] = $category->s_code;    
            $row[] = $category->v_name;    
            $row[] = $category->cm_amount;  
            $row[] = $category->cm_p_mode; 
            // $row[] = $category->credit_by;
            $row[] = date("d-m-Y", strtotime($category->add_date));   
            $url = base_url();

            if($category->cm_credit_id == NULL)   
                 $row[] = '<div class=""> 
                    <div class="square-switch ">
                        <input type="checkbox" id="square-switch2'.$category->cm_id.'" switch="bool" onclick="credit_by('."'".$category->cm_id."'".')"/>
                        <label for="square-switch2'.$category->cm_id.'" data-off-label="No"></label>
                    </div>
                </div>';  
            else
                $row[] = $category->credit_by."<br/>".date("d-m-Y", strtotime($category->cm_credit_date_time));

            
            if($category->verified == 'Yes')   
                $row[] = '<div class=""> 
                <div class="square-switch disable_div">
                    <input type="checkbox" id="square-switch1'.$category->cm_id.'" switch="bool" checked />
                    <label for="square-switch1'.$category->cm_id.'" data-on-label="Yes"></label>
                </div>
            </div>';   
            elseif($category->verified == 'No' AND $u_type == 'Admin') 
             $row[] = '<div class=""> 
                <div class="square-switch ">
                    <input type="checkbox" id="square-switch1'.$category->cm_id.'" switch="bool" onclick="verified_yes('."'".$category->cm_id."'".')"/>
                    <label for="square-switch1'.$category->cm_id.'" data-off-label="No"></label>
                </div>
            </div>';  
            else 
            $row[] = '<div class=""> 
                <div class="square-switch disable_div">
                    <input type="checkbox" id="square-switch1'.$category->cm_id.'" switch="bool"/>
                    <label for="square-switch1'.$category->cm_id.'" data-off-label="No"></label>
                </div>
            </div>';

            

            $row[] = '<a class="delete_btn" data-id="'.$category->cm_id.'"><i class="bx bx-trash"></i></a>';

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
        // $t_start_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_start_dt'))->format($formatOutput);
        // $t_end_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_end_dt'))->format($formatOutput);

        $data = array(
            'cm_p_id' => $this->input->post('cm_p_id'),  
            'cm_amount' => $this->input->post('cm_amount'),  
            'cm_p_mode' => $this->input->post('cm_p_mode'),   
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

    public function ajax_edit($id)
    {
        $data['t_data'] = $this->category->get_by_id($id);
        if(!empty($data['t_data']->t_start_dt))  { $t_start_dt = date("d M, Y", strtotime($data['t_data']->t_start_dt));  }
        if(!empty($data['t_data']->t_end_dt))  { $t_end_dt = date("d M, Y", strtotime($data['t_data']->t_end_dt));  }
        $data['t_id'] =  $data['t_data']->t_id;
        $data['t_s_id'] =  $data['t_data']->t_s_id;
        $data['t_name'] =  $data['t_data']->t_name;
        $data['t_start_dt'] =  $t_start_dt;
        $data['t_end_dt'] =  $t_end_dt;
        $data['t_remarks'] =  $data['t_data']->t_remarks; 
        echo json_encode($data);
    }

    public function ajax_update()
    {
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
        $t_start_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_start_dt'))->format($formatOutput);
        $t_end_dt = DateTime::createFromFormat($formatInput, $this->input->post('t_end_dt'))->format($formatOutput);
        
        $data = array(
            't_s_id' => $this->input->post('t_s_id'),  
            't_name' => $this->input->post('t_name'),   
            't_start_dt' => $t_start_dt, 
            't_end_dt' => $t_end_dt, 
            't_remarks' => $this->input->post('t_remarks'), 
            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),  
        );
        $this->category->update(array('cm_id' => $this->input->post('cm_id')), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        echo json_encode($response);
        die;        
    }
 

    public function verified_yes($id)
    {
        $verified_date = date("Y-m-d");
        $data = array();
        $sql = "update ". TBL_CREDIT ." set verified='Yes', verified_date='".$verified_date."' where cm_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }
 

    public function credit_by($id)
    { 
        $cm_credit_id = $this->session->userdata('user_id');
        $cm_credit_date_time = date("Y-m-d H:i:s");
        $data = array();
        $sql = "update ". TBL_CREDIT ." set cm_credit_id='".$cm_credit_id."', cm_credit_date_time='".$cm_credit_date_time."' where cm_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function ajax_delete($id)
    {     
        $gecm_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
