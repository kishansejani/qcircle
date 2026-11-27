<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Intraocular_Pressure extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Intraocular_Pressure_Model');
        $this->load->model('Intraocular_Pressure_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("intraocular-pressure");
        $data['controller'] = base_url('intraocular-pressure');
        $data['page_title'] = "Intraocular Pressure - Q Circle";
        $data['heading'] = "Intraocular Pressure";
        $data['button_title'] = "Add New";
        $data["intraocular_pressure_array"] = $this->Common->intraocular_pressure_array(1, 'array'); 
        // QA2 - Intraocular Pressure: Left / Right are added and edited by employee 0002 only.
        $data["can_edit_ip"] = rule_can_change('2');
        $data['main_content'] = 'Masters/intraocular-pressure';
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
            if($category->update_date == "")
                $row[] = "";
            else
                $row[] = date("d-m-Y", strtotime($category->update_date));

            if($category->s_code == "Qcircle")                
                $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->ip_id."'".')" class="edit_btn ">'.html_escape($category->s_name).'</a> '; 
            else
                $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->ip_id."'".')" class="edit_btn">'.html_escape($category->s_name).'</a> ';

            $row[] = html_escape($category->s_code);
            if($category->pa_ip_left == "")                
                $row[] = "";
            else
                $row[] = html_escape($category->pa_ip_left); 

            if($category->pa_ip_right == "")
                $row[] = "";
            else
                $row[] = html_escape($category->pa_ip_right);

            $row[] = html_escape($category->pa_ip_manual);
            if($category->pa_ip_m_left == "")                
                $row[] = "";
            else
                $row[] = html_escape($category->pa_ip_m_left); 

            if($category->pa_ip_m_right == "")
                $row[] = "";
            else
                $row[] = html_escape($category->pa_ip_m_right);  
            
            $url = base_url();  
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

    public function ajax_edit($id)
    {
        $data['l_data'] = $this->category->get_by_id($id); 
        $data['ip_id'] =  $data['l_data']->ip_id;
        $data['pa_ip_left'] =  $data['l_data']->pa_ip_left;
        $data['pa_ip_right'] =  $data['l_data']->pa_ip_right; 
        $data['pa_ip_manual'] =  $data['l_data']->pa_ip_manual; 
        $data['pa_ip_m_left'] =  $data['l_data']->pa_ip_m_left; 
        $data['pa_ip_m_right'] =  $data['l_data']->pa_ip_m_right; 
        echo json_encode($data);
    }

    public function ajax_update()
    {
        $pa_ip_m_left = $this->input->post('pa_ip_m_left');
        $pa_ip_m_right = $this->input->post('pa_ip_m_right');
        if($pa_ip_m_left > 0)
        {
            $new_pa_ip_m_left = $this->input->post('pa_ip_m_left');
        }
        else
        {
            $new_pa_ip_m_left = NULL;
        }
        if($pa_ip_m_right > 0)
        {
            $new_pa_ip_m_right = $this->input->post('pa_ip_m_right');
        }
        else
        {
            $new_pa_ip_m_right = NULL;
        }

        $data = array(
                'pa_ip_manual' => $this->input->post('pa_ip_manual'),  
                'pa_ip_m_left' => $new_pa_ip_m_left,
                'pa_ip_m_right' => $new_pa_ip_m_right,  
                'update_uid' => $this->session->userdata('user_id'),
                'update_date' => date("Y-m-d H:i:s"),  
            );
        // QA2 - Intraocular Pressure: Left / Right are taken only from employee 0002 (Add / Edit: 2).
        if(rule_can_change('2'))
        {
            $data['pa_ip_left'] = $this->input->post('pa_ip_left');
            $data['pa_ip_right'] = $this->input->post('pa_ip_right');
        }
         
        $this->category->update(array('ip_id' => (int) $this->input->post('ip_id')), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Intraocular Pressure Update Successfully.");
        echo json_encode($response);
        die;        
    } 
}
