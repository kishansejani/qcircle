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
        // Q15 - Inventory II: Product / Location are viewed by Personnel (and the Administrator); nobody else opens it.
        if(!rule_can_view('Personnel'))
        {
            show_error('You are not allowed to open Inventory II.', 403, 'Access denied');
        }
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
            // Q15 - Inventory II: View Product / Location: Personnel; Personnel / Delete: Administrator.
            if(rule_can_view('Personnel')) $row[] = html_escape($category->i2_product);
            if(rule_can_view('Personnel')) $row[] = html_escape($category->i2_location);
            if(rule_can_view('Administrator')) $row[] = html_escape($category->s_name);
            if(rule_can_view('Administrator'))
            {
                // Edit: Administrator; Delete: Administrator (Q15 - Inventory II).
                $action = '';
                if(rule_can_change('Administrator'))
                {
                    $action .= '<a href="javascript:void(0);" onclick="edit_data('."'".$category->i2_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a> ';
                }
                if(rule_can_change('Administrator'))
                {
                    $action .= '<a class="delete_btn" data-id="'.$category->i2_id.'"><i class="bx bx-trash"></i></a>';
                }
                $row[] = $action;
            }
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
        // Q15 - Inventory II: Add Product / Location / Personnel: Administrator.
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can add to Inventory II.');
        }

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

    // Product, Location, Personnel of one record for the Edit form (Q15 - Inventory II: Edit Administrator).
    public function ajax_edit($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can edit Inventory II.');
        }
        $item = $this->category->get_by_id((int) $id);
        if(!$item)
        {
            deny_json('Record not found.');
        }
        echo json_encode(array(
            'i2_id' => $item->i2_id,
            'i2_product' => $item->i2_product,
            'i2_location' => $item->i2_location,
            'i2_personnel' => $item->i2_personnel,
        ));
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        // Q15 - Inventory II: Edit Product / Location / Personnel: Administrator.
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can edit Inventory II.');
        }
        $i2_id = (int) $this->input->post('i2_id');
        if(!$this->category->get_by_id($i2_id))
        {
            deny_json('Record not found.');
        }
        $data = array(
            'i2_product' => ucwords(strtolower($this->input->post('i2_product'))),
            'i2_location' => ucwords(strtolower($this->input->post('i2_location'))),
            'i2_personnel' => $this->input->post('i2_personnel'),
            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('i2_id' => $i2_id), $data);
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        echo json_encode($response);
        die;
    }

    public function ajax_delete($id)
    {     
        // Q15 - Inventory II: Delete: Administrator.
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can delete from Inventory II.');
        }
        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id((int) $id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
