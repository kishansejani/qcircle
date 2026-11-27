<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Vision extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Vision_Model');
        $this->load->model('Vision_Model','category'); 
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("vision");
        $data['controller'] = base_url('vision');
        $data['page_title'] = "Vision - Q Circle";
        $data['heading'] = "Vision";
        $data['button_title'] = "Add New";
        $data["vision1_array"] = $this->Common->vision1_array(1, 'array'); 
        $data["vision2_array"] = $this->Common->vision2_array(1, 'array');  
        $data['main_content'] = 'Masters/vision';
        $this->load->view('main_content', $data); 
    } 
public function ajax_list()
{
    $list = $this->category->get_datatables();
    $data = array();
    $no = $_POST['start'] + 1;

    foreach ($list as $category) {
        $row = array();

     
         $row[] = ($category->pa_date == "") 
            ? "" 
            : '<a href="javascript:void(0);" onclick="view_data(' . "'" . $category->pa_id . "'" . ')" class="viewBtn text-primary">' . date("d-m-Y", strtotime($category->pa_date)) . '</a>';


        // QA4 - Vision: every vision field is edited by employee 0003 only (the Name opens the Edit form).
        if (rule_can_change('3')) {
            $row[] = '<a href="javascript:void(0);" onclick="edit_data(' . "'" . $category->pa_id . "'" . ')" class="edit_btn">' . html_escape($category->s_name) . '</a>';
        } else {
            $row[] = html_escape($category->s_name);
        }

       
        $row[] = html_escape($category->s_code);

       
        // $row[] = ($category->pa_v_vim_name == "") ? "" : $category->pa_v_vim_name;
        // $row[] = ($category->pa_v_viim_name == "") ? "" : $category->pa_v_viim_name;
        // $row[] = ($category->vision3 == "") ? "" : $category->vision3;
        // $row[] = ($category->vision4 == "") ? "" : $category->vision4;

        
        $row[] = html_escape($category->left_unaided);
        $row[] = html_escape($category->left_aided);
        $row[] = html_escape($category->left_near);
        $row[] = html_escape($category->pa_v_left_colour);

        $row[] = html_escape($category->right_unaided);
        $row[] = html_escape($category->right_aided);
        $row[] = html_escape($category->right_near);
        $row[] = html_escape($category->pa_v_right_colour);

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

public function ajax_view($id)
{
    $record = $this->category->get_by_id($id);  

    $data = array(
        'pa_id' => $record->pa_id,
        // 'pa_v_vision1' => $record->pa_v_vision1,
        // 'pa_v_vision2' => $record->pa_v_vision2,
        // 'pa_v_vision3' => $record->pa_v_vision3,
        // 'pa_v_vision4' => $record->pa_v_vision4,

        'left_unaided' => $record->pa_v_left_unaided,
        'left_aided' => $record->pa_v_left_aided,
        'left_near' => $record->pa_v_left_near,
        'left_colour' => $record->pa_v_left_colour,
        'right_unaided' => $record->pa_v_right_unaided,
        'right_aided' => $record->pa_v_right_aided,
        'right_near' => $record->pa_v_right_near,
        'right_colour' => $record->pa_v_right_colour
    );

    echo json_encode($data);
}

public function ajax_add()
{
    $data = array(
        // 'pa_v_vision1' => $this->input->post('pa_v_vision1'),  
        // 'pa_v_vision2' => $this->input->post('pa_v_vision2'),  
        // 'pa_v_vision3' => $this->input->post('pa_v_vision3'),  
        // 'pa_v_vision4' => $this->input->post('pa_v_vision4'),

        'pa_v_left_unaided' => $this->input->post('pa_v_left_unaided'),
        'pa_v_left_aided' => $this->input->post('pa_v_left_aided'),
        'pa_v_left_near' => $this->input->post('pa_v_left_near'),
        'pa_v_left_colour' => $this->input->post('pa_v_left_colour'),

        'pa_v_right_unaided' => $this->input->post('pa_v_right_unaided'),
        'pa_v_right_aided' => $this->input->post('pa_v_right_aided'),
        'pa_v_right_near' => $this->input->post('pa_v_right_near'),
        'pa_v_right_colour' => $this->input->post('pa_v_right_colour'),

        'pa_s_id' => $this->session->userdata('user_id'),
        'pa_date' => date("Y-m-d H:i:s"),
        'pa_in_time' => date("Y-m-d H:i:s")
    );

    // QA4 - Vision: Left - Unaided / Left - Aided are added by employee 0003 only (no Add rule for the others: as before).
    if (!rule_can_change('3')) {
        unset($data['pa_v_left_unaided'], $data['pa_v_left_aided']);
    }

    $this->category->save($data); 

    echo json_encode(array("status" => "ok", "message" => "Vision added successfully"));
}

public function ajax_edit($id)
{
    $record = $this->category->get_by_id($id);  

    $data = array(
        'pa_id' => $record->pa_id,
        // 'pa_v_vision1' => $record->pa_v_vision1,
        // 'pa_v_vision2' => $record->pa_v_vision2,
        // 'pa_v_vision3' => $record->pa_v_vision3,
        // 'pa_v_vision4' => $record->pa_v_vision4,
        'pa_v_left_unaided' => $record->pa_v_left_unaided,
        'pa_v_left_aided' => $record->pa_v_left_aided,
        'pa_v_left_near' => $record->pa_v_left_near,
        'pa_v_left_colour' => $record->pa_v_left_colour,
        'pa_v_right_unaided' => $record->pa_v_right_unaided,
        'pa_v_right_aided' => $record->pa_v_right_aided,
        'pa_v_right_near' => $record->pa_v_right_near,
        'pa_v_right_colour' => $record->pa_v_right_colour
    );

    echo json_encode($data);
}


public function ajax_update()
{
    // QA4 - Vision: Edit: 3 for every vision field.
    if (!rule_can_change('3')) {
        deny_json('Only employee 0003 can edit Vision.');
    }
    $data = array(
        // 'pa_v_vision1' => $this->input->post('pa_v_vision1'),  
        // 'pa_v_vision2' => $this->input->post('pa_v_vision2'),  
        // 'pa_v_vision3' => $this->input->post('pa_v_vision3'),  
        // 'pa_v_vision4' => $this->input->post('pa_v_vision4'),

        'pa_v_left_unaided' => $this->input->post('pa_v_left_unaided'),
        'pa_v_left_aided' => $this->input->post('pa_v_left_aided'),
        'pa_v_left_near' => $this->input->post('pa_v_left_near'),
        'pa_v_left_colour' => $this->input->post('pa_v_left_colour'),

        'pa_v_right_unaided' => $this->input->post('pa_v_right_unaided'),
        'pa_v_right_aided' => $this->input->post('pa_v_right_aided'),
        'pa_v_right_near' => $this->input->post('pa_v_right_near'),
        'pa_v_right_colour' => $this->input->post('pa_v_right_colour'),

        'pa_v_s_id' => $this->session->userdata('user_id'),
        'pa_v_date' => date("Y-m-d H:i:s")
    );

    $this->category->update(array('pa_id' => (int) $this->input->post('pa_id')), $data); 

    $response = array("status" => "ok", "heading" => "Update", "message" => "History Updated Successfully.");
    echo json_encode($response);
    die;        
}

}
