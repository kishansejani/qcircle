<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Diagnosis_Type extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Diagnosis_Type_Model');
        $this->load->model('Diagnosis_Type_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("diagnosis-type");
        $data['controller'] = base_url('diagnosis-type');
        $data['page_title'] = "Manage Diagnosis - Q Circle";
        $data['heading'] = "Manage Diagnosis";
        $data['button_title'] = "Add New";
        $data['main_content'] = 'Masters/diagnosis-type';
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
            $row[] = $category->d_name; 
            $url = base_url();  
            if($category->status == '1')
                $row[] = '<a class="active-btn" href="javascript:void(0)" onclick="status_deactive('."'".$category->d_id."'".')"><span class="badge badge-success">Active</span></a>';   
            else
                $row[] = '<a class="deactive-btn" href="javascript:void(0)" onclick="status_active('."'".$category->d_id."'".')"><span class="badge badge-danger">Deactive</span></a>';
          
                $row[] = '<a class="delete_btn" data-id="'.$category->d_id.'"><i class="bx bx-trash"></i></a>';  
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
        require_fields(array('d_name' => 'Name')); // Lock (client answer): every Master field is mandatory
        date_default_timezone_set('Asia/Calcutta');
        $d_name = ucwords(strtolower($this->input->post('d_name')));
        $fetch_details = "";
        $sql_query = $this->db->query("select d_id, d_name from ". TBL_DIAGNOSIS ." where d_name='$d_name' ")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->d_id;  
        }

        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Add", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'd_name' => $d_name,  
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
        $data['l_data'] = $this->category->get_by_id($id);
        $data['d_id'] =  $data['l_data']->d_id;
        $data['name'] =  $data['l_data']->d_name; 
        echo json_encode($data);
    }

    public function ajax_update()
    {
        require_fields(array('name' => 'Name')); // Lock (client answer): every Master field is mandatory
        $user_id = $this->session->userdata('user_id');
        $id = $this->input->post('d_id');
        $d_name = ucwords(strtolower($this->input->post('name')));
        $fetch_details = "";
        $sql_query = $this->db->query("select d_id, d_name from ". TBL_DIAGNOSIS ." where d_name='$d_name' and  d_id!='$id'")->row();
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->d_id;  
        } 
        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Update", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'd_name' => $d_name 
            );
            $this->category->update(array('d_id' => $id), $data); 
            $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        } 
        echo json_encode($response);
        die;        
    }

    public function status_deactive($id)
    {
        $data = array();
        $sql = "update ". TBL_DIAGNOSIS ." set status='1' where d_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function status_active($id)
    {
        $data = array();
        $sql = "update ". TBL_DIAGNOSIS ." set status='0' where d_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function ajax_delete($id)
    {     
        $ged_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
