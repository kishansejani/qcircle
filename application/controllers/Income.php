<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Income extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Income_Master_Model');
        $this->load->model('Income_Master_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("income");
        $data['controller'] = base_url('income');
        $data['page_title'] = "Income - Q Circle";
        $data['heading'] = "Income";
        $data['button_title'] = "Add New";
        $data["stakeholder_array"] = $this->Common->stakeholder_array(1, 'array'); 
        $data['main_content'] = 'Masters/income';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            $date = date("d-m-Y", strtotime($category->add_date));
            $row[] = '<a type="button" data-id="'.$category->im_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.$date.'</a> ';
            $row[] = $category->s_name;
            $row[] = $category->s_code; 
            $row[] = $category->v_name; 
            $row[] = $category->p_name;  
            $row[] = $category->im_pa_amount;
            $row[] = "---";
            if($category->im_verification == 'Yes')   
                $row[] = '<div class="disable_div"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->im_id .'" switch="bool" checked onclick="l_warning_1_deactive('."'".$category->im_id ."'".')"/>
                    <label for="square-switch1'.$category->im_id .'" data-on-label="Yes"></label>
                </div>
            </div>';   
            else 
            $row[] = '<div class=""> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->im_id .'" switch="bool" onclick="verification('."'".$category->im_id ."'".')"/>
                    <label for="square-switch1'.$category->im_id .'" data-off-label="No"></label>
                </div>
            </div>'; 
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

    public function verification($id)
    {
        date_default_timezone_set('Asia/Calcutta');
        $update_date = date("Y-m-d H:i:s");
        $user_id = $this->session->userdata('user_id'); 
        $sql = "update ". TBL_INCOME ." set im_verification='Yes', update_uid='".$user_id."', update_date='".$update_date."' where im_id ='".$id."'";   

        $res = $this->db->query($sql);

        $response = array("status" => "ok", "heading" => "Update.", "message" => "Data Update Successfully.");
        echo json_encode($response);  
        die;
    }

    function get_details() 
    {
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 

            $f_date = date("d-m-Y", strtotime($quality_services_info->add_date)); 
            $heading = $f_date." ".$quality_services_info->shname." Details"; 

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . $quality_services_info->s_code . '</td></tr>';   
            $html .= '<tr><th>Name</th><td>:</td><td>' . $quality_services_info->shname . '</td><th>Vertical</th><td>:</td><td>' . $quality_services_info->v_name . '</td></tr>';  
            $html .= '<tr><th>Product</th><td>:</td><td>' . $quality_services_info->p_name . '</td><th>Qty</th><td>:</td><td>' . $quality_services_info->im_pa_qty . '</td></tr>';    
            $html .= '<tr><th>Rate </th><td>:</td><td>' . $quality_services_info->im_pa_rate . '</td><th>GST </th><td>:</td><td>' . $quality_services_info->im_pa_gst . '</td></tr>';   
            $html .= '<tr><th>Amount </th><td>:</td><td>' . $quality_services_info->im_pa_amount . '</td><th>Verification </th><td>:</td><td>' . $quality_services_info->im_verification . '</td></tr>';
 

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
 

	 
}
