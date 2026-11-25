<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Optical_Lens extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Optical_Lens_Model');
        $this->load->model('Optical_Lens_Model','category'); 
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("optical-lens");
        $data['controller'] = base_url('optical-lens');
        $data['page_title'] = "Optical Lens - Q Circle";
        $data['heading'] = "Optical Lens";
        $data['button_title'] = "Add New";
        $data["stakeholder_array"] = $this->Common->stakeholder_array(1, 'array'); 
        $data["optical_lens_array"] = $this->Common->ol_product_array(1, 'array'); 
        $data['main_content'] = 'Masters/optical-lens';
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
            $row[] = '<a type="button" data-id="'.$category->pa_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.$category->s_name.'</a> ';   
            $row[] = $category->s_code; 
            $row[] = "+".$category->phonecode." ".$category->s_mobile1;   
            $row[] = $category->p_name; 
            $row[] = $category->p_ol_lens_manu; 
            $row[] = $category->p_ol_lens_kind; 
            $row[] = $category->p_ol_p_amount;  

            $row[] = '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a>';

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
        $data['p_ol_p_rate'] =  $data['t_data']->p_price; 
        $data['p_ol_p_gst'] =  $data['t_data']->p_gst; 
        echo json_encode($data);
    } 

    public function ajax_edit($id)
    {
        $data['get_data'] = $this->category->get_by_id($id); 
        $data['pa_id'] =  $data['get_data']->pa_id; 
        // $data['p_ol_contact_i'] =  $data['get_data']->p_ol_contact_i; 
        $data['p_ol_p_id'] =  $data['get_data']->p_ol_p_id; 
        $data['p_ol_lens_manu'] =  $data['get_data']->p_ol_lens_manu; 
        $data['p_ol_lens_kind'] =  $data['get_data']->p_ol_lens_kind; 
        $data['p_ol_p_rate'] =  $data['get_data']->p_ol_p_rate; 
        $data['p_ol_p_gst'] =  $data['get_data']->p_ol_p_gst; 
        $data['p_ol_p_qty'] =  $data['get_data']->p_ol_p_qty; 
        $data['p_ol_p_amount'] =  $data['get_data']->p_ol_p_amount;  
        $data['get_p_ol_p_pn'] =  $data['get_data']->p_ol_presentation;  

        echo json_encode($data);
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        $this->load->library('upload');
        $get_p_ol_p_pn = $this->input->post('get_p_ol_p_pn');

        $presentation = "";       
        $cg_consent = "";       
        if(!empty($_FILES['presentation']['name']) && count(array_filter($_FILES['presentation']['name'])) > 0)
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
            $presentation = $get_p_ol_p_pn; 
        }

        $p_img_doc = $this->input->post('p_img_doc');
        if($p_img_doc == "Old")
        { 
            $presentation_get = $this->db->query('SELECT pa_id, p_ol_presentation FROM '. TBL_PA .' WHERE p_ol_presentation!="" order by pa_id desc')->row()->p_ol_presentation;
        }
        else
        {
            $presentation_get = $presentation;
        } 

        $data = array(
            'p_ol_presentation' => $presentation_get,  
            // 'p_ol_contact_i' => $this->input->post('p_ol_contact_i'),  
            'p_ol_p_id' => $this->input->post('p_ol_p_id'),  
            'p_ol_lens_manu' => $this->input->post('p_ol_lens_manu'),  
            'p_ol_lens_kind' => $this->input->post('p_ol_lens_kind'),  
            'p_ol_p_rate' => $this->input->post('p_ol_p_rate'),  
            'p_ol_p_gst' => $this->input->post('p_ol_p_gst'),  
            'p_ol_p_qty' => $this->input->post('p_ol_p_qty'),  
            'p_ol_p_amount' => $this->input->post('p_ol_p_amount'),  
            'p_ol_id' => $this->session->userdata('user_id'),
            'p_ol_date' => date("Y-m-d H:i:s"),  
        ); 
        $this->category->update(array('pa_id' => $this->input->post('pa_id')), $data);

        $im_unique_id = $this->input->post('pa_id');

        $get_im_id = "";
        $sql_query = $this->db->query("select im_id, im_vertical_short_code, im_unique_id from ". TBL_INCOME ." where  im_vertical_short_code='OL' AND im_unique_id='$im_unique_id'")->row(); 
        if (isset($sql_query)) 
        {
            $get_im_id =  $sql_query->im_id;  
        }

        if(!empty($get_im_id))
        {
            $income_data = array(   
                'im_p_id' => $this->input->post('p_ol_p_id'),  
                'im_pa_qty' => $this->input->post('p_ol_p_qty'),  
                'im_pa_rate' => $this->input->post('p_ol_p_rate'),   
                'im_pa_gst' => $this->input->post('p_ol_p_gst'),   
                'im_pa_amount' => $this->input->post('p_ol_p_amount'), 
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
                'im_vertical_short_code' => "OL",  
                'im_p_id' => $this->input->post('p_ol_p_id'),  
                'im_pa_qty' => $this->input->post('p_ol_p_qty'),  
                'im_pa_rate' => $this->input->post('p_ol_p_rate'),   
                'im_pa_gst' => $this->input->post('p_ol_p_gst'),   
                'im_pa_amount' => $this->input->post('p_ol_p_amount'), 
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
 
    function get_details() 
    {
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 

            $f_date = date("d-m-Y", strtotime($quality_services_info->pa_date)); 
            $heading = $f_date." ".$quality_services_info->s_name." Details"; 

            $contact_1 = "+".$quality_services_info->phonecode." ".$quality_services_info->s_mobile1;   

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Date</th><td>:</td><td>' . $f_date . '</td><th>Identification</th><td>:</td><td>' . $quality_services_info->s_code . '</td></tr>';   

            $html .= '<tr><th>Name</th><td>:</td><td>' . $quality_services_info->s_name . '</td><th>Contact</th><td>:</td><td>' . $contact_1 . '</td></tr>'; 

            $html .= '<tr><th>Product </th><td>:</td><td>' . $quality_services_info->p_name . '</td><th>Lens [Manufacturer]</th><td>:</td><td>' . $quality_services_info->p_ol_lens_manu . '</td></tr>';   
            $html .= '<tr><th>Lens [Kind]</th><td>:</td><td>' . $quality_services_info->p_ol_lens_kind . '</td><th>Rate</th><td>:</td><td>' . $quality_services_info->p_ol_p_rate . '</td></tr>';    
            $html .= '<tr><th>Quantity</th><td>:</td><td>' . $quality_services_info->p_ol_p_qty . '</td><th>Amount</th><td>:</td><td>' . $quality_services_info->p_ol_p_amount . '</td></tr>'; 

            if($quality_services_info->p_ol_presentation == "")
                $p_ol_presentation = "---";
            else
                $p_ol_presentation = '<a target="_blank" href="assets/docs/'.$quality_services_info->p_ol_presentation.'">View</a>'; 

            $html .= '<tr><th>Presentation </th><td>:</td><td>' . $p_ol_presentation . '</td><th></th><td></td><td></td></tr>'; 


            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
     
}
