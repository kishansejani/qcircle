<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Vertical extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Vertical_Model');
        $this->load->model('Vertical_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("vertical-master");
        $data['controller'] = base_url('vertical-master');
        $data['page_title'] = "Vertical - Q Circle";
        $data['heading'] = "Vertical";
        $data['button_title'] = "Add New";
        $data['main_content'] = 'Masters/vertical-master';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            $row[] = $no++;
            $row[] = $category->v_name; 
            $row[] = $category->v_code; 
            
            $row[] = '<a href="javascript:void(0);" onclick="edit_data(' . "'" . $category->v_id . "'" . ')" class="edit_btn "><i class="bx bx-edit"></i></a>
                        <a class="delete_btn" data-id="'.$category->v_id.'"><i class="bx bx-trash"></i></a>';  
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
        $v_name = ucwords(strtolower($this->input->post('v_name')));
        $fetch_details = "";
        $sql_query = $this->db->query("select v_id, v_name from ". TBL_VERTICAL ." where v_name='$v_name' ")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->v_id;  
        }

        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Add", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'v_name' => $v_name,    
                'v_code' => $this->input->post('v_code'),      
                'date_time' => date("Y-m-d H:i:s")
            );
            $insert = $this->category->save($data);         
            $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully.");
        } 
        echo json_encode($response);
        die;
    } 

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        $v_name = ucwords(strtolower($this->input->post('v_name')));
        $v_id = $this->input->post('v_id');
        $fetch_details = "";
        $sql_query = $this->db->query("select v_id, v_name from ". TBL_VERTICAL ." where v_name='$v_name' and v_id !='$v_id' ")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->v_id;  
        }

        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Add", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'v_name' => $v_name,    
                'v_code' => $this->input->post('v_code'),    
                'date_time' => date("Y-m-d H:i:s")
            ); 
            $this->category->update(array('v_id' => $this->input->post('v_id')), $data);    

            $response = array("status" => "ok", "heading" => "Update", "message" => "Data Updated Successfully.");
        }          

        echo json_encode($response);
        die;        
    }


    public function ajax_edit($id)
    {
        $record = $this->category->get_by_id($id);  

        $data = array(
            'v_id' => $record->v_id, 
            'v_name' => $record->v_name,
            'v_code' => $record->v_code, 
        );

        echo json_encode($data);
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
