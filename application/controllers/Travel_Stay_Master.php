<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Travel_Stay_Master extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Travel_Stay_Master_Model');
        $this->load->model('Travel_Stay_Master_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("travel-stay-master");
        $data['controller'] = base_url('travel-stay-master');
        $data['page_title'] = "Manage Stay - Q Circle";
        $data['heading'] = "Manage Stay";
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
            $row[] = $category->s_name; 
            $url = base_url();  
            if($category->status == '1')
                $row[] = '<a class="active-btn" href="javascript:void(0)" onclick="status_deactive('."'".$category->s_id."'".')"><span class="badge badge-success">Active</span></a>';   
            else
                $row[] = '<a class="deactive-btn" href="javascript:void(0)" onclick="status_active('."'".$category->s_id."'".')"><span class="badge badge-danger">Deactive</span></a>';
          
                $row[] = '<a class="delete_btn" data-id="'.$category->s_id.'"><i class="bx bx-trash"></i></a>';  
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
        $s_name = ucwords(strtolower($this->input->post('name')));
        $fetch_details = "";
        $sql_query = $this->db->query("select s_id, s_name from ". TBL_T_STAY ." where s_name='$s_name' ")->row(); 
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
            $data = array(
                's_name' => $s_name,  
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
        $data['s_id'] =  $data['l_data']->s_id;
        $data['name'] =  $data['l_data']->s_name; 
        echo json_encode($data);
    }

    public function ajax_update()
    {
        $user_id = $this->session->userdata('user_id');
        $id = $this->input->post('s_id');
        $s_name = ucwords(strtolower($this->input->post('name')));
        $fetch_details = "";
        $sql_query = $this->db->query("select s_id, s_name from ". TBL_T_STAY ." where s_name='$s_name' and  s_id!='$id'")->row();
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
                's_name' => $s_name 
            );
            $this->category->update(array('s_id' => $id), $data); 
            $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        } 
        echo json_encode($response);
        die;        
    }

    public function status_deactive($id)
    {
        $data = array();
        $sql = "update ". TBL_T_STAY ." set status='1' where s_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function status_active($id)
    {
        $data = array();
        $sql = "update ". TBL_T_STAY ." set status='0' where s_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function ajax_delete($id)
    {     
        $ges_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
