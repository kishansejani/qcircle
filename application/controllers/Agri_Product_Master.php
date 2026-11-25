<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Agri_Product_Master extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Agri_Product_Master_Model');
        $this->load->model('Agri_Product_Master_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("agri-product-master");
        $data['controller'] = base_url('agri-product-master');
        $data['page_title'] = "Product - Q Circle";
        $data['heading'] = "Product";
        $data['button_title'] = "Add New";
        $data['main_content'] = 'Masters/agri-product-master';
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
            $row[] = $category->sp_name;
            $row[] = $category->sp_unit;
            $row[] = $category->sp_price;
            $row[] = $category->sp_gst;
            // $row[] = $category->p_type;
            $url = base_url();  
            if($category->status == '1')
                $row[] = '<a class="active-btn" href="javascript:void(0)" onclick="status_deactive('."'".$category->sp_id."'".')"><span class="badge badge-success">Active</span></a>';   
            else
                $row[] = '<a class="deactive-btn" href="javascript:void(0)" onclick="status_active('."'".$category->sp_id."'".')"><span class="badge badge-danger">Deactive</span></a>';
          
                $row[] = '<a class="delete_btn" data-id="'.$category->sp_id.'"><i class="bx bx-trash"></i></a>';  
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
        $sp_name = ucwords(strtolower($this->input->post('sp_name')));
        $fetch_details = "";
        $sql_query = $this->db->query("select sp_id, sp_name from ". TBL_SUB_PRODUCT ." where sp_name='$sp_name'  AND sub_vertical='CG'")->row(); 
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->sp_id;  
        }

        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Add", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'sp_name' => ucwords($sp_name),   
                'sp_unit' => ucwords(strtolower($this->input->post('sp_unit'))),   
                'sp_price' => $this->input->post('sp_price'),  
                'sp_gst' => $this->input->post('sp_gst'),  
                'sub_vertical' => "AG", 
                'p_id' => "6", 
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
        $data['sp_id'] =  $data['l_data']->sp_id;
        $data['sp_name'] =  $data['l_data']->sp_name;
        $data['p_product'] =  $data['l_data']->p_product;
        $data['sp_price'] =  $data['l_data']->sp_price;
        echo json_encode($data);
    }

    public function ajax_update()
    {
        $user_id = $this->session->userdata('user_id');
        $id = $this->input->post('sp_id');
        $sp_name = ucwords(strtolower($this->input->post('sp_name')));
        $fetch_details = "";
        $sql_query = $this->db->query("select sp_id, sp_name from ". TBL_SUB_PRODUCT ." where sp_name='$sp_name' and  sp_id!='$id'")->row();
        if (isset($sql_query)) 
        {
            $fetch_details =  $sql_query->sp_id;  
        } 
        if(!empty($fetch_details))
        {
            $response = array("status" => "not", "heading" => "Not Update", "message" => "Data Already Exist.");
        }
        else
        {
            $data = array(
                'sp_name' => $sp_name,   
                'sp_unit' => ucwords(strtolower($this->input->post('sp_unit'))),   
                'sp_price' => $this->input->post('sp_price'), 
                'p_type' => $this->input->post('p_type'), 
            );
            $this->category->update(array('sp_id' => $id), $data); 
            $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        } 
        echo json_encode($response);
        die;        
    }

    public function status_deactive($id)
    {
        $data = array();
        $sql = "update ". TBL_SUB_PRODUCT ." set status='1' where sp_id ='".$id."'";       
        $res = $this->db->query($sql);
        $data[] = "sucess";
        die(json_encode($data));
    }

    public function status_active($id)
    {
        $data = array();
        $sql = "update ". TBL_SUB_PRODUCT ." set status='0' where sp_id ='".$id."'";       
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
