<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Amount extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Amount_Model');
        $this->load->model('Amount_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("amount");
        $data['controller'] = base_url('amount');
        $data['page_title'] = "Profit - Q Circle";
        $data['heading'] = "Profit";
        $data['button_title'] = "Add New";
        $data["space_array"] = $this->Common->space_array(1, 'array'); 

        $u_type = $this->session->userdata('u_type');
        if($u_type == "Admin")
        {
            $data['main_content'] = 'Masters/amount';    
        }
        else
        {
            $data['main_content'] = 'Masters/amount-feedback';    
        } 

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
            $row[] = $category->s_name;

            $row[] = $category->s_code;  
            $row[] = $category->p_name;  
            $row[] = $category->s_amount_1_cust;  
            $row[] = $category->s_amount_1_comp;  
            
            // $row[] = (($category->s_amount_1_cust / $category->s_amount_1_comp) * 100)."%";  
            
            if($category->s_amount_1_cust > 0)
                $row[] = round((($category->s_amount_1_cust / $category->s_amount_1_comp) * 100), 2)."%";  
            else
                $row[] = round((0), 2)."%";  
            
            
            if($category->s_amount_1_cust > 0)
            $row[] = round(($category->s_amount_1_cust / $category->s_amount_1_comp) * $category->s_amount_2_comp, 2);  
            else
                $row[] = round((0), 2)."%";
                
            $row[] = $category->s_amount_2_comp;  
            
            if($category->s_amount_1_cust > 0)
            $row[] = round((($category->s_amount_1_cust / $category->s_amount_1_comp) * $category->s_amount_2_comp) - $category->s_amount_1_cust, 2);  
            else
                $row[] = round((0), 2)."%";
                
            if($category->s_date_2 == "0000-00-00")
                $row[] = "---";
            else
                $row[] = date("d-m-Y", strtotime($category->s_date_2));
            
            if(!empty($category->s_presentation))
            {
                $row[] = '<a target="_blank" href="assets/docs/'.$category->s_presentation.'">View</a>';
            }
            else
            {
                $row[] = '---';
            }
            $row[] = $category->s_feedback;  
          
            $url = base_url();   
            $row[] = '<a class="delete_btn" data-id="'.$category->s_id.'"><i class="bx bx-trash"></i></a>';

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
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        $get_s_date_2 = $this->input->post('s_date_2');
        if(!empty($get_s_date_2))
        {
            $s_date_2 = DateTime::createFromFormat($formatInput, $this->input->post('s_date_2'))->format($formatOutput);    
        }
        else
        {
            $s_date_2 = $this->input->post('s_date_2');
        }
        

        $this->load->library('upload');
        $p_img = "";       
        $p_thumb = "";       
        if(!empty($_FILES['p_img']['name']) && count(array_filter($_FILES['p_img']['name'])) > 0)
        { 
            for($i = 0; $i < count($_FILES['p_img']['name']); $i++)
            { 
                $_FILES['file1']['name']     = $_FILES['p_img']['name'][$i]; 
                $_FILES['file1']['type']     = $_FILES['p_img']['type'][$i]; 
                $_FILES['file1']['tmp_name'] = $_FILES['p_img']['tmp_name'][$i]; 
                $_FILES['file1']['error']     = $_FILES['p_img']['error'][$i]; 
                $_FILES['file1']['size']     = $_FILES['p_img']['size'][$i]; 
                 
                $this->upload->initialize($this->set_upload_options()); 
                if($this->upload->do_upload('file1'))
                { 
                    $p_img_Data = $this->upload->data(); 
                    $p_img = $p_img_Data['file_name'];
                }
            } 
        } 


        $p_img_doc = $this->input->post('p_img_doc');
        if($p_img_doc == "Old")
        { 
            $p_img_doc_get = $this->db->query('SELECT s_presentation FROM '. TBL_SPACE .' WHERE s_presentation!="" order by s_id desc')->row()->s_presentation;
        }
        else
        {
            $p_img_doc_get = $p_img;
        }

        $data = array(
            's_amount_1_cust' => $this->input->post('s_amount_1_cust'),  
            's_amount_1_comp' => $this->input->post('s_amount_1_comp'),  
            's_company_name' => $this->input->post('s_company_name'),  
            's_amount_2_comp' => $this->input->post('s_amount_2_comp'),   
            's_date_2' => $s_date_2,
            's_presentation' => $p_img_doc_get, 
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );
        $insert = $this->category->save($data); 


        $im_unique_id = $this->db->query('SELECT s_id FROM '. TBL_SPACE .' WHERE publish="1" order by s_id desc')->row()->s_id;

        $income_data = array(  
            'im_unique_id' => $im_unique_id, 
            'im_vertical_short_code' => "SE", 
            // 'im_p_id' => "11", 
            'im_p_id' => $this->input->post('s_company_name'),  
            'im_pa_qty' => "1",  
            'im_pa_rate' => $this->input->post('s_amount_1_cust'),   
            'im_pa_gst' => "0",   
            'im_pa_amount' => $this->input->post('s_amount_1_cust'), 
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );
        $this->category->save_income($income_data);



        $response = array("status" => "ok", "heading" => "Add", "message" => "Data Add Successfully."); 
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
    public function feedback()
    {
        date_default_timezone_set('Asia/Calcutta');  
        $s_feedback = $this->input->post('s_feedback');
        if($s_feedback > 0)
        {
            $data = array(
                's_feedback' => $this->input->post('s_feedback'),
                's_feedback_date_time' => date("Y-m-d H:i:s"),
            );
            $this->category->update(array('s_id' => $this->input->post('s_id')), $data); 
            $response = array("status" => "ok", "heading" => "Update", "message" => "Feedback Update Successfully.");
            
        }
        else
        {
            $response = array("status" => "not", "heading" => "Error", "message" => "Give Rating 0 to 5.");
        }
        echo json_encode($response);
        die;              
        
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

    public function ajax_delete($id)
    {     
        $get_id = $id; 
        $this->db->select('p.s_id, p.s_presentation');
        $this->db->where('p.s_id', $id);    
        $p_query = $this->db->get(TBL_SPACE . ' p');
        $p_data = ($p_query->num_rows() > 0)?$p_query->result_array():FALSE;  

        $doc_path = DOC_PATH . "/" . $p_data[0]["s_presentation"];
        unlink($doc_path);

        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        $this->category->delete_by_id($id); 
        $this->category->delete_income_by_id($id); 
        echo json_encode($response);  
        die;
    }
 

	 
}
