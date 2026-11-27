<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Delivery_Master extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Delivery_Master_Model');
        $this->load->model('Delivery_Master_Model','category'); 
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("delivery-master");
        $data['controller'] = base_url('delivery-master');
        $data['page_title'] = "Delivery - Q Circle";
        $data['heading'] = "Delivery";
        $data['button_title'] = "Add New";
        $data['main_content'] = 'Masters/delivery';
        $this->load->view('main_content', $data); 
    } 

    public function ajax_list()
    {
        $u_type = $this->session->userdata('u_type'); 
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            // $row[] = $no++;  
            $row[] = date("d-m-Y", strtotime($category->add_date));
            $row[] = html_escape($category->s_name);

            $row[] = html_escape($category->s_code);
            $row[] = html_escape($category->p_name);  
            // $row[] = $category->p_unit;  
            // $row[] = $category->p_price;  
            $row[] = $category->o_p_qty;     
            // $row[] = $category->o_p_amount;     
            // $row[] = $category->o_p_subscribe;  
            // $row[] = $category->o_p_accept;



            $o_p_delivered_accept_date_time = date("d-m-Y g:i A", strtotime($category->o_p_delivered_accept_date_time)); 
            $o_p_delivered_datetime = date("d-m-Y g:i A", strtotime($category->o_p_delivered_datetime)); 

            if($category->o_p_delivered_accept == 'Yes')   
                $row[] = '<div class="disable_div"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->o_id.'" switch="bool" checked />
                    <label for="square-switch1'.$category->o_id.'" data-on-label="Yes"></label></div> &nbsp;'.$o_p_delivered_accept_date_time.'
            </div>';   
            // Accept: Add by employee 4 (QB4 - Delivery).
            elseif(rule_can_change('4'))
            $row[] = '<div class=" enable_div ">
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->o_id.'" switch="bool" onclick="o_p_delivered_accept('."'".$category->o_id."'".')"/>
                    <label for="square-switch1'.$category->o_id.'" data-off-label="No"></label>
                </div>
            </div>';
            else
            $row[] = '<div class=" disable_div ">
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->o_id.'" switch="bool" />
                    <label for="square-switch1'.$category->o_id.'" data-off-label="No"></label>
                </div>
            </div>';

            // Delivered: Add by the user who placed the order (User), Edit by employee 4 (QB4 - Delivery).
            if($category->o_p_delivered == 'No' && $category->o_p_delivered_accept == 'Yes' && $this->can_mark_delivered($category))   
                $row[] = '<div class=" enable_div "> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch2'.$category->o_id.'" switch="bool" onclick="o_p_delivered('."'".$category->o_id."'".')"/>
                    <label for="square-switch2'.$category->o_id.'" data-off-label="No"></label>
                </div>
            </div>';
            else if($category->o_p_delivered == 'No')   
                $row[] = '<div class=" disable_div "> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch2'.$category->o_id.'" switch="bool" />
                    <label for="square-switch2'.$category->o_id.'" data-off-label="No"></label>
                </div>
            </div>';   
            else 
            $row[] = '<div class=" disable_div"> 
                <div class="square-switch">
                    <input type="checkbox" id="square-switch2'.$category->o_id.'" switch="bool" checked />
                    <label for="square-switch2'.$category->o_id.'" data-on-label="Yes"></label></div> &nbsp;'.$o_p_delivered_datetime.'
            </div>';


            $url = base_url();   
            // $row[] = '<a class="delete_btn" data-id="'.$category->o_id.'"><i class="bx bx-trash"></i></a>'; 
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

    // Delivered: Add User = the user who placed the order (the Administrator may too); Edit: employee 4 (QB4 - Delivery).
    private function can_mark_delivered($order)
    {
        if(!$order) return FALSE;
        if(rule_can_change('4')) return TRUE;
        return rule_can_change('User') && (is_admin_user() || (int) $order->add_uid === (int) $this->session->userdata('user_id'));
    }

    // Accept: employee 4 only (QB4 - Delivery: Add 4).
    public function o_p_delivered_accept($id)
    {
        if(!rule_can_change('4'))
        {
            deny_json('Only employee 0004 can accept a delivery.');
        }
        $user_id = $this->session->userdata('user_id');
        $date_time = date("Y-m-d H:i:s");
        $this->db->where('o_id', (int) $id)->update(TBL_AGRI_ORDER, array('o_p_delivered_accept' => 'Yes', 'o_p_delivered_accept_date_time' => $date_time, 'update_uid' => $user_id));
        $response = array("status" => "ok", "o_id" => (int) $id, "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die;
    }

    // Delivered: after Accept, by the user who placed the order or employee 4 (QB4 - Delivery).
    public function o_p_delivered($id)
    {
        $order = $this->db->where('o_id', (int) $id)->get(TBL_AGRI_ORDER)->row();
        if(!$this->can_mark_delivered($order))
        {
            deny_json('You are not allowed to mark this delivered.');
        }
        // Lock: Delivered can only be pinned if Accept is sorted.
        if($order->o_p_delivered_accept !== 'Yes')
        {
            deny_json('Delivered can be marked only after the delivery is accepted.');
        }
        $user_id = $this->session->userdata('user_id');
        $date_time = date("Y-m-d H:i:s");
        $this->db->where('o_id', (int) $id)->update(TBL_AGRI_ORDER, array('o_p_delivered' => 'Yes', 'o_p_delivered_datetime' => $date_time, 'update_uid' => $user_id));
        $response = array("status" => "ok", "o_id" => (int) $id, "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die;
    }

    // public function ajax_add()
    // {        
    //     date_default_timezone_set('Asia/Calcutta'); 

    //     $data = array(
    //         'o_p_id' => $this->input->post('o_p_id'),  
    //         'o_p_qty' => $this->input->post('o_p_qty'),  
    //         'o_p_price' => $this->input->post('o_p_price'),  
    //         'o_p_amount' => $this->input->post('o_p_amount'),  
    //         'o_p_subscribe' => $this->input->post('o_p_subscribe'),   
    //         // 'o_p_accept' => $this->input->post('o_p_accept'),   
    //         // 'o_p_feedback' => $this->input->post('o_p_feedback'),   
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

    // public function ajax_update()
    // {
    //     date_default_timezone_set('Asia/Calcutta');  
    //     $this->input->post('o_p_feedback');
    //     $data = array(
    //         'o_p_feedback' => $this->input->post('o_p_feedback')
    //     );
    //     $this->category->update(array('o_id' => $this->input->post('o_id')), $data); 
    //     $response = array("status" => "ok", "heading" => "Update", "message" => "Feedback Update Successfully.");
         
    //     echo json_encode($response);
    //     die;        
    // }


    // public function get_data($id)
    // { 
    //     $data['t_data'] = $this->category->get_product_data($id);  
    //     $data['p_unit'] =  $data['t_data']->p_unit;
    //     $data['p_price'] =  $data['t_data']->p_price; 
    //     echo json_encode($data);
    // }

    // public function ajax_delete($id)
    // {     
    //     $get_id = $id; 
    //     $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
    //     $this->category->delete_by_id($id); 
    //     echo json_encode($response);  
    //     die;
    // }
 

     
}
