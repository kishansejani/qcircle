<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Vision2 extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Vision2_Model');
        $this->load->model('Vision2_Model','category'); 
        // Master 3 - Vision: Vision 2 - Add / Edit / View "Administrator": nobody else opens the page or calls its endpoints.
        // (Other modules read this master through the Common model, not through this controller.)
        if(!is_admin_user())
        {
            show_error('You are not allowed to open Vision 2.', 403, 'Access denied');
        }
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("vision2");
        $data['controller'] = base_url('vision2');
        $data['page_title'] = "Vision II - Q Circle";
        $data['heading'] = "Vision II";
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
            $row[] = html_escape($category->pa_v_viim_name); 
            // Edit "Administrator" (Master 3 - Vision: Vision 2).
            $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_v_viim_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>&nbsp;&nbsp;<a class="delete_btn" data-id="'.$category->pa_v_viim_id.'"><i class="bx bx-trash"></i></a>';  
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
        require_fields(array('name' => 'Name')); // Lock (client answer): every Master field is mandatory
        date_default_timezone_set('Asia/Calcutta');
        $pa_v_viim_name = ucwords(strtolower($this->input->post('name')));
        $fetch_details = "";
        $sql_query = $this->db->query("select pa_v_viim_id, pa_v_viim_name from ". TBL_V_VISION2 ." where pa_v_viim_name='$pa_v_viim_name' ")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->pa_v_viim_id;  
        }

        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Add", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'pa_v_viim_name' => $pa_v_viim_name,    
                'date_time' => date("Y-m-d H:i:s")
            );
            $insert = $this->category->save($data);         
            $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully.");
        } 
        echo json_encode($response);
        die;
    } 

    // Edit "Administrator" (Master 3 - Vision: Vision 2).
    public function ajax_edit($id)
    {
        $row = $this->category->get_by_id((int) $id);
        if(!$row)
        {
            $this->output->set_status_header(404);
            echo json_encode(array("status" => "not", "message" => "Record not found."));
            die;
        }
        echo json_encode(array('id' => $row->pa_v_viim_id, 'name' => $row->pa_v_viim_name));
        die;
    }

    public function ajax_update()
    {
        require_fields(array('name' => 'Name')); // Lock (client answer): every Master field is mandatory
        $id = (int) $this->input->post('id');
        $name = ucwords(strtolower($this->input->post('name')));
        if($id <= 0 || !$this->category->get_by_id($id))
        {
            $response = array("status" => "not", "heading" => "Not Update", "message" => "Record not found.");
        }
        elseif($this->db->query("select pa_v_viim_id from ". TBL_V_VISION2 ." where pa_v_viim_name = ? and pa_v_viim_id != ?", array($name, $id))->row())
        {
            $response = array("status" => "not", "heading" => "Not Update", "message" => "Data Already Exist.");
        }
        else
        {
            $this->category->update(array('pa_v_viim_id' => $id), array('pa_v_viim_name' => $name));
            $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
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
