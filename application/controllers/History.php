<?php defined('BASEPATH') OR exit('No direct script access allowed');

class History extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('History_Model');
        $this->load->model('History_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("history");
        $data['controller'] = base_url('history');
        $data['page_title'] = "History - Q Circle";
        $data['heading'] = "History";
        $data['button_title'] = "Add New";
        $data["diastolic_array"] = $this->Common->diastolic_array(1, 'array'); 
        $data["systolic_array"] = $this->Common->systolic_array(1, 'array'); 
        // QA3 - History: the Edit column is shown to employee 0003 (View: 3) and the Administrator.
        $data["can_view_edit"] = rule_can_view('3');
        $data['main_content'] = 'Masters/history';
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
            if($category->pa_date == "") $row[] = "";
            else $row[] = date("d-m-Y", strtotime($category->pa_date));
            
            $url_encrypt = base_url('history-edit')."/".$category->pa_id;

            if($category->s_code == "Qcircle")        
                $row[] = '<a type="button" data-id="'.$category->pa_id.'"  data-toggle="modal" data-target="#viewDetails" class="edit_btn view_details">'.html_escape($category->s_name).'</a> '; 
                
                // $row[] = '<a href="'.$url_encrypt.'" class="edit_btn">'.$category->s_name.'</a> '; 
            else
                $row[] = '<a type="button" data-id="'.$category->pa_id.'"  data-toggle="modal" data-target="#viewDetails" class="edit_btn view_details">'.html_escape($category->s_name).'</a> '; 

            $row[] = html_escape($category->s_code); 

            // if($category->pa_h_pm_name == "") $row[] = "";
            // else $row[] = $category->pa_h_pm_name; 

            // if($category->pa_h_him_name == "") $row[] = "";
            // else $row[] = $category->pa_h_him_name;  

            // if($category->pa_h_hiim_name == "") $row[] = "";
            // else $row[] = $category->pa_h_hiim_name;  

            // if($category->pa_h_hiiim_name == "") $row[] = "";
            // else $row[] = $category->pa_h_hiiim_name;  

            if($category->pa_h_d_name == "") $row[] = "";
            else $row[] = html_escape($category->pa_h_d_name);  

            if($category->pa_h_s_name == "") $row[] = "";
            else $row[] = html_escape($category->pa_h_s_name);  

            // QA3 - History: Edit column - View: 3 (Administrator views), Edit: 3.
            if(rule_can_view('3'))
            {
                if(rule_can_change('3'))
                    $row[] = '<a href="'.$url_encrypt.'" class="edit_btn eb2"><i class="bx bx-edit"></i></a> '; 
                else
                    $row[] = '<a class="edit_btn eb2 disable_div"><i class="bx bx-edit"></i></a> ';
            }
            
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
        // QA3 - History: Edit: 3.
        if(!rule_can_change('3'))
        {
            deny_json('Only employee 0003 can edit History.');
        }
        $data['l_data'] = $this->category->get_by_id((int) $id);  
        $data['pa_id'] =  $data['l_data']->pa_id;
        // $data['pa_h_present'] =  $data['l_data']->pa_h_present;
        // $data['pa_h_history1'] =  $data['l_data']->pa_h_history1; 
        // $data['pa_h_history2'] =  $data['l_data']->pa_h_history2; 
        // $data['pa_h_history3'] =  $data['l_data']->pa_h_history3; 
        $data['pa_h_diastolic'] =  $data['l_data']->pa_h_diastolic; 
        $data['pa_h_systolic'] =  $data['l_data']->pa_h_systolic; 
        echo json_encode($data);
    }

    function edit_history($id) 
    { 
        // QA3 - History: Systolic, Diastolic and the complaint answers (Yes) are edited by employee 0003 only.
        if(!rule_can_change('3'))
        {
            show_error('You are not allowed to edit History.', 403, 'Access denied');
        }
        $id = (int) $id;
        $this->load->library('session');
        $this->load->helper('url');       

        $this->load->helper('url');        
        $data["extra_js"] = array("history");
        $data['controller'] = base_url('history');
        $data['page_title'] = "Edit History - Q Circle";
        $data['heading'] = "Edit History";
        $data['button_title'] = "Add New";
        $data["diastolic_array"] = $this->Common->diastolic_array(1, 'array'); 
        $data["systolic_array"] = $this->Common->systolic_array(1, 'array'); 
        
        $data['l_data'] = $this->category->get_by_id($id);  
        $data['pa_id'] =  $data['l_data']->pa_id; 
        $data['pa_h_diastolic'] =  $data['l_data']->pa_h_diastolic; 
        $data['pa_h_systolic'] =  $data['l_data']->pa_h_systolic; 
        $data['main_content'] = 'Masters/history-edit';
        $this->load->view('main_content', $data);  
    }

    public function ajax_update()
    {
        // QA3 - History: Edit: 3 (Date / Name / Identification / Problem stay Application).
        if(!rule_can_change('3'))
        {
            deny_json('Only employee 0003 can edit History.');
        }
        $data = array(  
            'pa_h_diastolic' => $this->input->post('pa_h_diastolic'), 
            'pa_h_systolic' => $this->input->post('pa_h_systolic'), 

            'pa_h_s_id' => $this->session->userdata('user_id'),
            'pa_h_date' => date("Y-m-d H:i:s"),  
        );         
        $this->category->update(array('pa_id' => $this->input->post('pa_id')), $data); 

        $this->category->delete_complain_data($this->input->post('pa_id')); 
        $complain = $this->input->post('complain'); 
        $data1 = array();
        for ($i = 0; $i < count($complain); $i++)
        {
            if(!empty($complain[$i]['pa_h_present']) AND strlen($complain[$i]['pa_h_present'])>0)
            {                
                $data1 = array( 
                    'pa_id' => $this->input->post('pa_id'),
                    'pa_h_present' => $complain[$i]['pa_h_present'],
                    'pa_h_complain_status' => $complain[$i]['pa_h_complain_status'], 
                );
                $insert1 = $this->category->save_complain($data1);                         
            }                       
        } 

        $response = array("status" => "ok", "heading" => "Update", "message" => "History Update Successfully.");
        echo json_encode($response);
        die;        
    } 

    function get_details() 
    { 
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = (int) $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 
            // QA3 - History: the complaint answers (Yes) - View: 3 (and the Administrator); Problem names - View: All.
            $can_view_yes = rule_can_view('3');

            $heading = html_escape($quality_services_info->s_name)." History"; 

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Diastolic</th><td></td><td>' . html_escape($quality_services_info->pa_h_d_name) . '</td></tr>';   
            $html .= '<tr><th>Systolic</th><td></td><td>' . html_escape($quality_services_info->pa_h_s_name) . '</td></tr>';   
            $html .= '<tr><th colspan="3" style="color: #0016A3; background-color: #e3e0e0;">Complaint</th></tr>';   
 
            $sql_hp = "SELECT * FROM ". TBL_H_PRESENT ." WHERE status='1' order by pa_h_pm_name ASC"; 
            $res_hp = $this->db->query($sql_hp);
            if($res_hp->num_rows() > 0)
            {
                foreach($res_hp->result_array() as $hp_data)
                {
                    $pa_h_present = $hp_data['pa_h_pm_id'];
                    $pa_h_pm_name = $hp_data['pa_h_pm_name'];

                    $pa_h_complain_status = "";
                    $sql_query = $this->db->query("select * from ". TBL_HISTORY ." where pa_id='$id' and pa_h_present='$pa_h_present' ")->row();                          
                    if (isset($sql_query)) 
                    {
                         $pa_h_complain_status =  $sql_query->pa_h_complain_status;  
                    } 

                    $html .= '<tr><th>' . html_escape($pa_h_pm_name) . '</th><td></td><td>' . ($can_view_yes ? html_escape($pa_h_complain_status) : '') . '</td></tr>';   
                }
            } 

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
}
