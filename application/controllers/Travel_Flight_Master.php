<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Travel_Flight_Master extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Travel_Flight_Master_Model');
        $this->load->model('Travel_Flight_Master_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("travel-flight-master");
        $data['controller'] = base_url('travel-flight-master');
        $data['page_title'] = "Manage Flight - Q Circle";
        $data['heading'] = "Manage Flight";
        $data['button_title'] = "Add New";
        $data['main_content'] = 'Masters/travel-common-master';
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
            $row[] = $category->f_name; 
            $url = base_url();  
            if($category->status == '1')
                $row[] = '<a class="active-btn" href="javascript:void(0)" onclick="status_deactive('."'".$category->f_id."'".')"><span class="badge badge-success">Active</span></a>';   
            else
                $row[] = '<a class="deactive-btn" href="javascript:void(0)" onclick="status_active('."'".$category->f_id."'".')"><span class="badge badge-danger">Deactive</span></a>';
          
                $row[] = '<a class="delete_btn" data-id="'.$category->f_id.'"><i class="bx bx-trash"></i></a>';  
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
        $f_name = ucwords(strtolower($this->input->post('name')));
        $fetch_details = "";
        $sql_query = $this->db->query("select f_id, f_name from ". TBL_T_FLIGHT ." where f_name='$f_name' ")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->f_id;  
        }

        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Add", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'f_name' => $f_name,  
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
        $data['f_id'] =  $data['l_data']->f_id;
        $data['name'] =  $data['l_data']->f_name; 
        echo json_encode($data);
    }

    public function ajax_update()
    {
        $user_id = $this->session->userdata('user_id');
        $id = $this->input->post('f_id');
        $f_name = ucwords(strtolower($this->input->post('name')));
        $fetch_details = "";
        $sql_query = $this->db->query("select f_id, f_name from ". TBL_T_FLIGHT ." where f_name='$f_name' and  f_id!='$id'")->row();
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->f_id;  
        } 
        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Update", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'f_name' => $f_name 
            );
            $this->category->update(array('f_id' => $id), $data); 
            $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        } 
        echo json_encode($response);
        die;        
    }

    public function status_deactive($id)
    {
        $data = array();
        $sql = "update ". TBL_T_FLIGHT ." set status='1' where f_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function status_active($id)
    {
        $data = array();
        $sql = "update ". TBL_T_FLIGHT ." set status='0' where f_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function ajax_delete($id)
    {     
        $gef_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
