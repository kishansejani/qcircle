<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dilation extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Dilation_Model');
        $this->load->model('Dilation_Model','category'); 
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("dilation");
        $data['controller'] = base_url('dilation');
        $data['page_title'] = "Dilation - Q Circle";
        $data['heading'] = "Dilation";
        $data['button_title'] = "Add New";
        $data["intraocular_pressure_array"] = $this->Common->intraocular_pressure_array(1, 'array'); 
        $data['main_content'] = 'Masters/dilation';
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
            if($category->pa_date == "")
                $row[] = "";
            else
                $row[] = date("d-m-Y", strtotime($category->pa_date));

            // QA6 - Dilation: Dilation is added / edited by employee 0003 only (the Name opens the Edit form).
            if(rule_can_change('3'))
                $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn">'.html_escape($category->s_name).'</a> ';
            else
                $row[] = html_escape($category->s_name);

            $row[] = html_escape($category->s_code);
            $row[] = html_escape($category->pa_dilation);
            // QA6 - Dilation: Dilation I / II / III are set by employee 0002 only; others see "No".
            $can_dilation_time = rule_can_change('2');
            $no_badge = '<span class="badge badge-secondary">No</span>';
            
            if($category->pa_dilation == 'No')
            {
                $div_status_sub = "disable_div";                
            }
            else
            {
                $div_status_sub = "enable_div";
            } 


            if($category->pa_dilation1 == '')
            {
                $div_pa_dilation1 = "disable_div";                
            }
            else
            {
                $div_pa_dilation1 = "enable_div";
            } 

            if($category->pa_dilation2 == '')
            {
                $div_pa_dilation2 = "disable_div";                
            }
            else
            {
                $div_pa_dilation2 = "enable_div";
            } 


            if($category->pa_dilation1 == "" && !$can_dilation_time)
                $row[] = $no_badge;
            elseif($category->pa_dilation1 == "")
                $row[] = '<div class="d-flex '.$div_status_sub.'"> 
                    <div class="square-switch">
                        <input type="checkbox" id="pa_dilation1'.$category->pa_id.'" switch="bool" onclick="pa_dilation1('."'".$category->pa_id."'".')"/>
                        <label for="pa_dilation1'.$category->pa_id.'" class="pa_dilation1" data-off-label="No"></label>
                    </div>
                </div>';
            else
                $row[] = date("g:i A", strtotime($category->pa_dilation1));

            if($category->pa_dilation2 == "" && !$can_dilation_time)
                $row[] = $no_badge;
            elseif($category->pa_dilation2 == "")
                $row[] = '<div class="d-flex '.$div_pa_dilation1.'"> 
                    <div class="square-switch">
                        <input type="checkbox" id="pa_dilation2'.$category->pa_id.'" switch="bool" onclick="pa_dilation2('."'".$category->pa_id."'".')"/>
                        <label for="pa_dilation2'.$category->pa_id.'" class="pa_dilation2" data-off-label="No"></label>
                    </div>
                </div>';
            else
                $row[] = date("g:i A", strtotime($category->pa_dilation2));

            if($category->pa_dilation3 == "" && !$can_dilation_time)
                $row[] = $no_badge;
            elseif($category->pa_dilation3 == "")
                $row[] = '<div class="d-flex '.$div_pa_dilation2.'"> 
                    <div class="square-switch">
                        <input type="checkbox" id="pa_dilation3'.$category->pa_id.'" switch="bool" onclick="pa_dilation3('."'".$category->pa_id."'".')"/>
                        <label for="pa_dilation3'.$category->pa_id.'" class="pa_dilation3" data-off-label="No"></label>
                    </div>
                </div>';
            else
                $row[] = date("g:i A", strtotime($category->pa_dilation3));
 
            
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
        $data['l_data'] = $this->category->get_by_id((int) $id); 
        $data['pa_id'] =  $data['l_data']->pa_id;
        $data['pa_dilation'] =  $data['l_data']->pa_dilation; 
        echo json_encode($data);
    }

    public function ajax_update()
    {
        // QA6 - Dilation: Dilation Add / Edit: 3.
        if(!rule_can_change('3'))
        {
            deny_json('Only employee 0003 can change Dilation.');
        }
        $data = array(
            'pa_dilation' => $this->input->post('pa_dilation'),  
            'pa_dilation_id' => $this->session->userdata('user_id'),
            'pa_dilation_date' => date("Y-m-d H:i:s"),  
        );
         
        $this->category->update(array('pa_id' => (int) $this->input->post('pa_id')), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Dilation Update Successfully.");
        echo json_encode($response);
        die;        
    }

    public function pa_dilation1($id)
    {
        // QA6 - Dilation: Dilation I Add / Edit: 2.
        if(!rule_can_change('2'))
        {
            deny_json('Only employee 0002 can set Dilation I.');
        }
        $id = (int) $id;
        date_default_timezone_set('Asia/Calcutta');
        $user_id = $this->session->userdata('user_id');
        $data = array();
        $pa_dilation1 = date("Y-m-d H:i:s");
        $sql = "update ". TBL_PA ." set pa_dilation1='".$pa_dilation1."' where pa_id ='".$id."'";  
        $res = $this->db->query($sql); 
        $response = array("status" => "ok", "pa_id" => $id, "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die; 
    } 

    public function pa_dilation2($id)
    {
        // QA6 - Dilation: Dilation II Add / Edit: 2.
        if(!rule_can_change('2'))
        {
            deny_json('Only employee 0002 can set Dilation II.');
        }
        $id = (int) $id;
        date_default_timezone_set('Asia/Calcutta');
        $user_id = $this->session->userdata('user_id');
        $data = array();
        $pa_dilation2 = date("Y-m-d H:i:s");
        $sql = "update ". TBL_PA ." set pa_dilation2='".$pa_dilation2."' where pa_id ='".$id."'";  
        $res = $this->db->query($sql); 
        $response = array("status" => "ok", "pa_id" => $id, "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die; 
    } 

    public function pa_dilation3($id)
    {
        // QA6 - Dilation: Dilation III Add / Edit: 2.
        if(!rule_can_change('2'))
        {
            deny_json('Only employee 0002 can set Dilation III.');
        }
        $id = (int) $id;
        date_default_timezone_set('Asia/Calcutta');
        $user_id = $this->session->userdata('user_id');
        $data = array();
        $pa_dilation3 = date("Y-m-d H:i:s");
        $sql = "update ". TBL_PA ." set pa_dilation3='".$pa_dilation3."' where pa_id ='".$id."'";  
        $res = $this->db->query($sql); 
        $response = array("status" => "ok", "pa_id" => $id, "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die; 
    } 

}
