<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Optical_1 extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Leave_Master_Model');
        $this->load->model('Leave_Master_Model','category'); 
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("leave-master-common");
        $data['controller'] = base_url('optical-1');
        $data['page_title'] = "Optical I - Q Circle";
        $data['heading'] = "Optical I";
        $data['button_title'] = "Add New";
        $data["stakeholder_array"] = $this->Common->stakeholder_array(1, 'array'); 
        $data['main_content'] = 'Masters/optical-1';
        $this->load->view('main_content', $data); 
    } 

    public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            $row[] = $no++;
            $row[] = "---";
            $row[] = "---";
            $row[] = "---";
            $row[] = "---";
            $row[] = "---"; 
            $row[] = "---";
            $row[] = "---";
            $row[] = "---";
            $row[] = "---";
            $row[] = "---"; 
            $row[] = "---";
            $row[] = "---";
            $row[] = "---";
            $row[] = "---";
            $row[] = "---"; 
            $row[] = "---";
            $row[] = "---";
            $row[] = "---";
            $row[] = "---";
            $row[] = "---"; 
            $row[] = "---";
            $row[] = "---";
            $row[] = "---";
            $row[] = "---";
            $row[] = "---"; 
            // $row[] = date("d-m-Y", strtotime($category->l_dt));
            // $row[] = $category->l_remarks;
            
            $url = base_url();   
            // if($category->status == '1')
            //     $row[] = '<a class="active-btn" href="javascript:void(0)" onclick="category_deactive('."'".$category->l_id."'".')"><span class="badge badge-success">Complete</span></a>';   
            // else
            //     $row[] = '<a class="deactive-btn" href="javascript:void(0)" onclick="category_active('."'".$category->l_id."'".')"><span class="badge badge-danger">Pending</span></a>';
            // $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->l_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a><a class="delete_btn" data-id="'.$category->l_id.'"><i class="bx bx-trash"></i></a>';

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

    // public function ajax_add()
    // {        
    //     $formatInput = 'd M, Y';
    //     $formatOutput = 'Y-m-d';
    //     $l_dt = DateTime::createFromFormat($formatInput, $this->input->post('l_dt'))->format($formatOutput);

    //     $data = array(
    //         'l_s_id' => $this->input->post('l_s_id'),  
    //         'l_substitute_id' => $this->input->post('l_substitute_id'),  
    //         'l_dt' => $l_dt,
    //         'l_remarks' => $this->input->post('l_remarks'), 
    //         'add_uid' => $this->session->userdata('user_id'),
    //         'add_date' => date("Y-m-d H:i:s"),
    //         'date' => date("Y-m-d"),
    //         'time' => date("H:i:s"), 
    //     );
    //     $insert = $this->category->save($data);         
    //     $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully."); 
    //     echo json_encode($response);
    //     die;
    // }

    // public function ajax_edit($id)
    // {
    //     $data['l_data'] = $this->category->get_by_id($id);
    //     if(!empty($data['l_data']->l_dt))  { $l_dt = date("d M, Y", strtotime($data['l_data']->l_dt));  }
    //     $data['l_id'] =  $data['l_data']->l_id;
    //     $data['l_s_id'] =  $data['l_data']->l_s_id;
    //     $data['l_substitute_id'] =  $data['l_data']->l_substitute_id;
    //     $data['l_dt'] =  $l_dt;
    //     $data['l_remarks'] =  $data['l_data']->l_remarks; 
    //     echo json_encode($data);
    // }

    // public function ajax_update()
    // {
    //     $formatInput = 'd M, Y';
    //     $formatOutput = 'Y-m-d';
    //     $l_dt = DateTime::createFromFormat($formatInput, $this->input->post('l_dt'))->format($formatOutput);
        
    //     $data = array(
    //         'l_s_id' => $this->input->post('l_s_id'),  
    //         'l_substitute_id' => $this->input->post('l_substitute_id'),  
    //         'l_dt' => $l_dt,
    //         'l_remarks' => $this->input->post('l_remarks'), 
    //         'update_uid' => $this->session->userdata('user_id'),
    //         'update_date' => date("Y-m-d H:i:s"),  
    //     );
    //     $this->category->update(array('l_id' => $this->input->post('l_id')), $data); 
    //     $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
    //     echo json_encode($response);
    //     die;        
    // }

    // public function category_active($id)
    // {
    //     $data = array();
    //     $sql = "update ". TBL_LEAVE ." set status='1' where l_id ='".$id."'";       
    //     $res = $this->db->query($sql);
    //     $data[] = "sucess";
    //     die(json_encode($data));
    // }

    // public function category_deactive($id)
    // {
    //     $data = array();
    //     $sql = "update ". TBL_LEAVE ." set status='0' where l_id ='".$id."'";       
    //     $res = $this->db->query($sql);
    //     $data[] = "sucess";
    //     die(json_encode($data));
    // }

    // public function ajax_delete($id)
    // {     
    //     $gel_id = $id; 
    //     $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
    //     $this->category->delete_by_id($id); 
    //     echo json_encode($response);  
    //     die;
    // }
 

     
}
