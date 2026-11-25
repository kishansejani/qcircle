<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Vision1 extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Vision1_Model');
        $this->load->model('Vision1_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("vision1");
        $data['controller'] = base_url('vision1');
        $data['page_title'] = "Vision I - Q Circle";
        $data['heading'] = "Vision I";
        $data['button_title'] = "Add New";
        $data['main_content'] = 'Masters/pa-common-master';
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
            $row[] = $category->pa_v_vim_name; 
            $row[] = '<a class="delete_btn" data-id="'.$category->pa_v_vim_id.'"><i class="bx bx-trash"></i></a>';  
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
        $pa_v_vim_name = ucwords(strtolower($this->input->post('name')));
        $fetch_details = "";
        $sql_query = $this->db->query("select pa_v_vim_id, pa_v_vim_name from ". TBL_V_VISION1 ." where pa_v_vim_name='$pa_v_vim_name' ")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->pa_v_vim_id;  
        }

        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Add", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'pa_v_vim_name' => $pa_v_vim_name,    
                'date_time' => date("Y-m-d H:i:s")
            );
            $insert = $this->category->save($data);         
            $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully.");
        } 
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
