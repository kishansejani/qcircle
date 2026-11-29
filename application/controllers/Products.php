<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Products_Model');
        $this->load->model('Products_Model','category'); 
        // Master 1 - Product: every field (Name, Unit, Rate, Delete, Status, Vertical, Good Service Tax, Order) is Add / Edit / View "Administrator".
        // Nobody else opens the page or calls its endpoints (product dropdowns elsewhere come from the Common model).
        if(!is_admin_user())
        {
            show_error('You are not allowed to open Product.', 403, 'Access denied');
        }
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("product-master");
        $data['controller'] = base_url('product-master');
        $data['page_title'] = "Manage Product - Q Circle";
        $data['heading'] = "Manage Product";
        $data['button_title'] = "Add New";
        $data["vertical_array"] = $this->Common->vertical_array(1, 'array'); 
        $data['main_content'] = 'Masters/product-master';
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
            $row[] = html_escape($category->vertical);
            $row[] = html_escape($category->p_name);
            $row[] = html_escape($category->p_price2);
            $row[] = html_escape($category->p_price);
            $row[] = html_escape($category->p_unit);
            $row[] = html_escape($category->p_gst);
            $row[] = html_escape($category->p_qty);
            $url = base_url();  
            if($category->status == '1')
                $row[] = '<a class="active-btn" href="javascript:void(0)" onclick="status_deactive('."'".$category->p_id."'".')"><span class="badge badge-success">Active</span></a>';   
            else
                $row[] = '<a class="deactive-btn" href="javascript:void(0)" onclick="status_active('."'".$category->p_id."'".')"><span class="badge badge-danger">Deactive</span></a>';
          
                $row[] = '<a href="javascript:void(0);" onclick="edit_data(' . "'" . $category->p_id . "'" . ')" class="edit_btn "><i class="bx bx-edit"></i></a>&nbsp;&nbsp;<a class="delete_btn" data-id="'.$category->p_id.'"><i class="bx bx-trash"></i></a>';  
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
        require_fields(array('v_id' => 'Vertical', 'p_name' => 'Name', 'p_price' => 'Rate', 'p_gst' => 'GST', 'p_unit' => 'Unit', 'p_qty' => 'Order', 'p_price2' => 'Personnel Rate')); // Lock (client answer): every Master field is mandatory
        date_default_timezone_set('Asia/Calcutta');
        $p_name = ucwords(strtolower($this->input->post('p_name')));
        $v_id =  $this->input->post('v_id');
        $fetch_details = "";
        $sql_query = $this->db->query("select p_id, v_id, p_name from ". TBL_PRODUCTS ." where p_name='$p_name'  AND v_id='$v_id'")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->p_id;  
        }

        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Add", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'p_name' => ucwords($p_name),   
                'v_id' => $v_id,   
                'p_unit' => $this->input->post('p_unit'),      
                'p_price' => $this->input->post('p_price'),  
                'p_price2' => $this->input->post('p_price2'),  
                'p_gst' => $this->input->post('p_gst'),  
                'p_qty' => $this->input->post('p_qty'), 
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
        $data['p_id'] =  $data['l_data']->p_id ;
        $data['v_id'] =  $data['l_data']->v_id;
        $data['p_name'] =  $data['l_data']->p_name;
        $data['p_gst'] =  $data['l_data']->p_gst;
        $data['p_price'] =  $data['l_data']->p_price;
        $data['p_price2'] =  $data['l_data']->p_price2;
        $data['p_unit'] =  $data['l_data']->p_unit;
        $data['p_qty'] =  $data['l_data']->p_qty;
        echo json_encode($data);
    }

    public function ajax_update()
    {
        require_fields(array('v_id' => 'Vertical', 'p_name' => 'Name', 'p_price' => 'Rate', 'p_gst' => 'GST', 'p_unit' => 'Unit', 'p_qty' => 'Order', 'p_price2' => 'Personnel Rate')); // Lock (client answer): every Master field is mandatory
        $user_id = $this->session->userdata('user_id');
        $id = $this->input->post('p_id');
        $v_id = $this->input->post('v_id');
        $p_name = ucwords(strtolower($this->input->post('p_name')));
        $fetch_details = "";
        $sql_query = $this->db->query("select p_id, v_id, p_name from ". TBL_PRODUCTS ." where p_name='$p_name' and v_id='$v_id' and  p_id!='$id'")->row();
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->p_id;  
        } 
        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Update", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'p_name' => ucwords($p_name),   
                'v_id' => $v_id,   
                'p_unit' => $this->input->post('p_unit'),      
                'p_price' => $this->input->post('p_price'),  
                'p_price2' => $this->input->post('p_price2'),  
                'p_gst' => $this->input->post('p_gst'),  
                'p_qty' => $this->input->post('p_qty'), 
                'update_uid' => $this->session->userdata('user_id'),
                'update_date' => date("Y-m-d H:i:s"),
            );
            $this->category->update(array('p_id' => $id), $data); 
            $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        } 
        echo json_encode($response);
        die;        
    }

    public function status_deactive($id)
    {
        $data = array();
        $sql = "update ". TBL_PRODUCTS ." set status='1' where p_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function status_active($id)
    {
        $data = array();
        $sql = "update ". TBL_PRODUCTS ." set status='0' where p_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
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
