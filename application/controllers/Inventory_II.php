<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory_II extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Inventory_II_Model');
        $this->load->model('Inventory_II_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("inventory-ii");
        $data['controller'] = base_url('inventory-ii');
        $data['page_title'] = "Inventory II - Q Circle";
        $data['heading'] = "Inventory II";
        $data['button_title'] = "Add New";
        $data["stakeholder_array"] = $this->Common->stakeholder_array(1, 'array'); 
        $data['main_content'] = 'Masters/inventory-ii';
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
            $row[] = $category->i2_product;
            $row[] = $category->i2_location;
            $row[] = $category->s_name; 
                $row[] = '<a class="delete_btn" data-id="'.$category->i2_id.'"><i class="bx bx-trash"></i></a>';  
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

        $data = array(
            'i2_product' => ucwords(strtolower($this->input->post('i2_product'))),   
            'i2_location' => ucwords(strtolower($this->input->post('i2_location'))),   
            'i2_personnel' => $this->input->post('i2_personnel'), 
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

    public function ajax_delete($id)
    {     
        $gel_id = $id; 
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
