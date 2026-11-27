<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Optical_Frame extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Optical_Frame_Model');
        $this->load->model('Optical_Frame_Model','category'); 
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("optical-frame");
        $data['controller'] = base_url('optical-frame');
        $data['page_title'] = "Optical Frame - Q Circle";
        $data['heading'] = "Optical Frame";
        $data['button_title'] = "Add New";
        $data["stakeholder_array"] = $this->Common->stakeholder_array(1, 'array'); 
        $data["optical_frame_array"] = $this->Common->ol_product_array(1, 'array'); 
        $data['main_content'] = 'Masters/optical-frame';
        $this->load->view('main_content', $data); 
    } 

    public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            $row[] = date("d-m-Y", strtotime($category->pa_date));   
            $row[] = '<a type="button" data-id="'.$category->pa_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.html_escape($category->s_name).'</a> ';
            $row[] = html_escape($category->s_code);
            // Contact: View "5" (QA14 - Optical Frame).
            if(rule_can_view('5'))
            {
                $row[] = "+".html_escape($category->phonecode)." ".html_escape($category->s_mobile1);
            }
            $row[] = html_escape($category->p_name);
            $row[] = html_escape($category->p_of_frame);
            $row[] = html_escape($category->p_of_p_amount);

            // Edit: only when the user may change at least one field (QA14 - Optical Frame).
            $row[] = in_array(TRUE, $this->frame_access($category), TRUE) ? '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>' : '';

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

    public function get_data($id)
    { 
        $data['t_data'] = $this->category->get_product_data($id);  
        $data['p_of_p_rate'] =  $data['t_data']->p_price; 
        $data['p_of_p_gst'] =  $data['t_data']->p_gst; 
        echo json_encode($data);
    } 

    /*
    | QA14 - Optical Frame: what the logged-in user may change on one appointment's frame entry.
    | The entry is "added" once somebody saved it (p_of_id = that user, its owner); before that the Add row applies.
    |   Product  : Add "5", Edit "5"
    |   Image    : Add "Application [Optical - Frame: Product]" (goes with the Product, so "5"), Edit "5"
    |   Quantity : Add "User", Edit "All" (own entry; the Administrator any)
    | Date, Name, Identification, Contact, Frame [Kind], Rate, Amount: "Application".
    */
    private function frame_access($pa)
    {
        $added = !empty($pa->p_of_id);
        $own = is_admin_user() || (int) $pa->p_of_id === (int) $this->session->userdata('user_id');
        return array(
            'product' => rule_can_change('5'),
            'image' => rule_can_change('5'),
            'qty' => $added ? (rule_can_change('All') && $own) : rule_can_change('User'),
        );
    }

    public function ajax_edit($id)
    {
        $data['get_data'] = $this->category->get_by_id((int) $id);
        if(!$data['get_data'] || !in_array(TRUE, $this->frame_access($data['get_data']), TRUE))
        {
            deny_json('You are not allowed to edit this optical frame.');
        }
        $data['access'] = $this->frame_access($data['get_data']);
        $data['pa_id'] =  $data['get_data']->pa_id; 
        // $data['p_of_contact_i'] =  $data['get_data']->p_of_contact_i; 
        $data['p_of_p_id'] =  $data['get_data']->p_of_p_id; 
        $data['p_of_p_rate'] =  $data['get_data']->p_of_p_rate; 
        $data['p_of_p_gst'] =  $data['get_data']->p_of_p_gst; 
        $data['p_of_p_qty'] =  $data['get_data']->p_of_p_qty; 
        $data['p_of_p_amount'] =  $data['get_data']->p_of_p_amount; 
        $data['p_of_frame'] =  $data['get_data']->p_of_frame; 
        $data['p_of_image'] =  $data['get_data']->p_of_image;
        unset($data['get_data']);

        echo json_encode($data);
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        // QA14 - Optical Frame: checked on the server; fields the user may not change keep their saved value.
        $pa = $this->category->get_by_id((int) $this->input->post('pa_id'));
        if(!$pa || !in_array(TRUE, $this->frame_access($pa), TRUE))
        {
            deny_json('You are not allowed to edit this optical frame.');
        }
        $access = $this->frame_access($pa);
        $this->load->library('upload');
        $get_p_of_image = $pa->p_of_image;

        $presentation = "";
        $cg_consent = "";
        if($access['image'] && !empty($_FILES['presentation']['name']) && count(array_filter($_FILES['presentation']['name'])) > 0)
        { 
            for($i = 0; $i < count($_FILES['presentation']['name']); $i++)
            { 
                $_FILES['file1']['name']     = $_FILES['presentation']['name'][$i]; 
                $_FILES['file1']['type']     = $_FILES['presentation']['type'][$i]; 
                $_FILES['file1']['tmp_name'] = $_FILES['presentation']['tmp_name'][$i]; 
                $_FILES['file1']['error']     = $_FILES['presentation']['error'][$i]; 
                $_FILES['file1']['size']     = $_FILES['presentation']['size'][$i]; 
                 
                $this->upload->initialize($this->set_upload_options()); 
                if($this->upload->do_upload('file1'))
                { 
                    $presentation_Data = $this->upload->data(); 
                    $presentation = $presentation_Data['file_name'];
                }
            } 
        } 
        else
        {
            $presentation = $get_p_of_image; 
        } 

        // Product "5"; Frame [Kind] goes with the Product (the products table holds no frame details).
        $p_of_p_id = $access['product'] ? $this->input->post('p_of_p_id') : $pa->p_of_p_id;
        $p_of_frame = $access['product'] ? $this->input->post('p_of_frame') : $pa->p_of_frame;
        // Quantity: Add "User", Edit "All".
        $p_of_p_qty = $access['qty'] ? $this->input->post('p_of_p_qty') : $pa->p_of_p_qty;
        // Rate: "Application [Optical - Frame: Product]"; Amount: "Application" (Quantity x Rate, as the form works it out).
        $product = $this->category->get_product_data((int) $p_of_p_id);
        $p_of_p_rate = $product ? $product->p_price : $pa->p_of_p_rate;
        $p_of_p_gst = $product ? $product->p_gst : $pa->p_of_p_gst;
        $p_of_p_amount = number_format((float) $p_of_p_qty * (float) $p_of_p_rate, 2, '.', '');

        // Lock (client's "Application - Lock"): all data must be pinned - every field this user fills is required.
        $pinned = array();
        if($access['product'])
        {
            $pinned['Frame'] = $p_of_frame;
            $pinned['Product'] = $product ? $p_of_p_id : '';
        }
        if($access['qty']) $pinned['Quantity'] = $p_of_p_qty;
        if($access['image']) $pinned['Image'] = $presentation;
        foreach($pinned as $label => $value)
        {
            if(trim((string) $value) === '')
            {
                echo json_encode(array('status' => 'not', 'heading' => 'Not allowed', 'message' => $label . ' is required.'));
                exit;
            }
        }

        $data = array(
            'p_of_image' => $presentation, // Image: "5" (unchanged for others, see the upload check above)
            // 'p_of_contact_i' => $this->input->post('p_of_contact_i'),
            'p_of_p_id' => $p_of_p_id,
            'p_of_p_rate' => $p_of_p_rate,
            'p_of_p_gst' => $p_of_p_gst,
            'p_of_p_qty' => $p_of_p_qty,
            'p_of_p_amount' => $p_of_p_amount,
            'p_of_frame' => $p_of_frame,
            'p_of_id' => !empty($pa->p_of_id) ? $pa->p_of_id : $this->session->userdata('user_id'), // the user who added the entry stays its owner
            'p_of_date' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('pa_id' => (int) $pa->pa_id), $data);

        $im_unique_id = (int) $pa->pa_id;
        $get_im_id = "";
        $sql_query = $this->db->query("select im_id, im_vertical_short_code, im_unique_id from ". TBL_INCOME ." where  im_vertical_short_code='OF' AND im_unique_id='$im_unique_id'")->row(); 
        if (isset($sql_query)) 
        {
            $get_im_id =  $sql_query->im_id;  
        }

        if(!empty($get_im_id))
        {
            $income_data = array(   
                'im_p_id' => $p_of_p_id,  
                'im_pa_qty' => $p_of_p_qty,  
                'im_pa_rate' => $p_of_p_rate,   
                'im_pa_gst' => $p_of_p_gst,   
                'im_pa_amount' => $p_of_p_amount, 
                'add_uid' => $this->session->userdata('user_id'),
                'add_date' => date("Y-m-d H:i:s"),
                'date' => date("Y-m-d"),
                'time' => date("H:i:s"), 
            );
            $this->category->update_income(array('im_id' => $get_im_id), $income_data); 
        }
        else
        {
            $income_data = array(  
                'im_unique_id' => $im_unique_id, 
                'im_vertical_short_code' => "OF",
                'im_p_id' => $p_of_p_id,  
                'im_pa_qty' => $p_of_p_qty,  
                'im_pa_rate' => $p_of_p_rate,   
                'im_pa_gst' => $p_of_p_gst,   
                'im_pa_amount' => $p_of_p_amount, 
                'add_uid' => $this->session->userdata('user_id'),
                'add_date' => date("Y-m-d H:i:s"),
                'date' => date("Y-m-d"),
                'time' => date("H:i:s"), 
            );
            $this->category->save_income($income_data);
        }

        $response = array("status" => "ok", "heading" => "Update", "message" => "Details Update Successfully.");
        echo json_encode($response);
        die;         
    }

    private function set_upload_options()
    {   
        $config = array();
        $config['upload_path'] = DOC_PATH; 
        $config['allowed_types'] = 'jpeg|jpg|png|pdf|pptx';
        $config['max_width'] = 0;
        $config['max_height'] = 0;
        $config['max_size'] = '20000';
        $config['encrypt_name'] = TRUE; 
        return $config;
    } 
 
    function get_details() 
    {
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 

            $f_date = date("d-m-Y", strtotime($quality_services_info->pa_date)); 
            $heading = $f_date." ".html_escape($quality_services_info->s_name)." Details";

            $contact_1 = "+".html_escape($quality_services_info->phonecode)." ".html_escape($quality_services_info->s_mobile1);

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">';
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . html_escape($quality_services_info->s_code) . '</td></tr>';

            // Contact: View "5" (QA14 - Optical Frame).
            if(rule_can_view('5'))
                $html .= '<tr><th>Name</th><td>:</td><td>' . html_escape($quality_services_info->s_name) . '</td><th>Contact</th><td>:</td><td>' . $contact_1 . '</td></tr>';
            else
                $html .= '<tr><th>Name</th><td>:</td><td>' . html_escape($quality_services_info->s_name) . '</td><th></th><td></td><td></td></tr>';

            if($quality_services_info->p_of_image == "")
                $p_of_image = "---";
            else
                $p_of_image = '<a target="_blank" href="assets/docs/'.html_escape($quality_services_info->p_of_image).'">View</a>';

            $html .= '<tr><th>Product </th><td>:</td><td>' . html_escape($quality_services_info->p_name) . '</td><th>Frame </th><td>:</td><td>' . html_escape($quality_services_info->p_of_frame) . '</td></tr>';
            $html .= '<tr><th>Image</th><td>:</td><td>' . $p_of_image . '</td><th>Rate</th><td>:</td><td>' . html_escape($quality_services_info->p_of_p_rate) . '</td></tr>';
            $html .= '<tr><th>Quantity</th><td>:</td><td>' . html_escape($quality_services_info->p_of_p_qty) . '</td><th>Amount</th><td>:</td><td>' . html_escape($quality_services_info->p_of_p_amount) . '</td></tr>';

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
     
}
