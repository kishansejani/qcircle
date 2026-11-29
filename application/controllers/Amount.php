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
            // QC1 - Profit: Date I, Name, Identification, Company, Amounts, Stake, Profit, Date II, Presentation are View "All".
            $row[] = date("d-m-Y", strtotime($category->add_date));
            $row[] = html_escape($category->s_name);

            $row[] = html_escape($category->s_code);
            $row[] = html_escape($category->p_name);
            $row[] = html_escape($category->s_amount_1_cust);
            $row[] = html_escape($category->s_amount_1_comp);

            // $row[] = (($category->s_amount_1_cust / $category->s_amount_1_comp) * 100)."%";
            // Stake / Amount II [Customer] / Profit: "Application" (worked out as before; Amount I [Company] is
            // still 0 until the Administrator fills it on a user's record, so it is checked to avoid dividing by 0).
            $has_stake = ($category->s_amount_1_cust > 0 && $category->s_amount_1_comp > 0);

            if($has_stake)
                $row[] = round((($category->s_amount_1_cust / $category->s_amount_1_comp) * 100), 2)."%";
            else
                $row[] = round((0), 2)."%";


            if($has_stake)
            $row[] = round(($category->s_amount_1_cust / $category->s_amount_1_comp) * $category->s_amount_2_comp, 2);
            else
                $row[] = round((0), 2)."%";

            $row[] = html_escape($category->s_amount_2_comp);

            if($has_stake)
            $row[] = round((($category->s_amount_1_cust / $category->s_amount_1_comp) * $category->s_amount_2_comp) - $category->s_amount_1_cust, 2);
            else
                $row[] = round((0), 2)."%";

            if($category->s_date_2 == "0000-00-00")
                $row[] = "---";
            else
                $row[] = date("d-m-Y", strtotime($category->s_date_2));

            if(!empty($category->s_presentation))
            {
                $row[] = '<a target="_blank" href="assets/docs/'.html_escape($category->s_presentation).'">View</a>';
            }
            else
            {
                $row[] = '---';
            }
            // Feedback: View "Administrator" (QC1 - Profit).
            if(rule_can_view('Administrator'))
            {
                $row[] = html_escape($category->s_feedback);
            }

            $url = base_url();
            // Action: Edit (own record for "All" fields, Administrator any), Delete "Administrator" (QC1 - Profit).
            $action = '';
            if($this->can_edit_space($category))
            {
                $action .= '<a href="javascript:void(0);" onclick="edit_data('."'".$category->s_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a> ';
            }
            if(rule_can_change('Administrator'))
            {
                $action .= '<a class="delete_btn" data-id="'.$category->s_id.'"><i class="bx bx-trash"></i></a>';
            }
            $row[] = $action;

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
        

        // QC1 - Profit, Add: Amount I [Customer] / Date II "User"; Amount I [Company], Amount II [Company],
        // Presentation, Company "Administrator" (others get the empty value until the Administrator edits the record).
        $p_img_doc_get = "";
        if(rule_can_change('Administrator'))
        {
            $p_img_doc_get = $this->presentation_from_post("");
        }

        $data = array(
            's_amount_1_cust' => $this->input->post('s_amount_1_cust'),
            's_amount_1_comp' => rule_can_change('Administrator') ? $this->input->post('s_amount_1_comp') : 0,
            's_company_name' => rule_can_change('Administrator') ? $this->input->post('s_company_name') : 0,
            's_amount_2_comp' => rule_can_change('Administrator') ? $this->input->post('s_amount_2_comp') : 0,
            's_date_2' => $s_date_2,
            's_presentation' => $p_img_doc_get,
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );
        $this->space_amount_check($data['s_amount_1_cust'], $data['s_amount_1_comp'], TRUE);
        $insert = $this->category->save($data); 


        $im_unique_id = $this->db->query('SELECT s_id FROM '. TBL_SPACE .' WHERE publish="1" order by s_id desc')->row()->s_id;

        $income_data = array(  
            'im_unique_id' => $im_unique_id, 
            'im_vertical_short_code' => "SE", 
            // 'im_p_id' => "11", 
            'im_p_id' => $data['s_company_name'],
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

    // QC1 - Profit, Presentation ("Administrator"): a new upload, the latest old document ("Old"), or $current when nothing new is given.
    private function presentation_from_post($current)
    {
        $this->load->library('upload');
        $p_img = "";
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
            return $this->db->query('SELECT s_presentation FROM '. TBL_SPACE .' WHERE s_presentation!="" order by s_id desc')->row()->s_presentation;
        }
        return ($p_img != "") ? $p_img : $current;
    }

    // QC1 - Profit, Edit "All": the user who added the record edits it; the Administrator edits any record.
    /*
    | Lock (client answers): Amount I [Customer] cannot be more than Amount I [Company] (checked whenever the Company
    | amount is there), and Amount I [Customer] is at least 50,00,000 for new data (old records keep their amount
    | until it is changed).
    */
    private function space_amount_check($cust, $comp, $cust_changed)
    {
        if($cust_changed && (float) $cust < 5000000)
        {
            deny_json('Amount I [Customer] must be at least 50,00,000.');
        }
        if((float) $comp > 0 && (float) $cust > (float) $comp)
        {
            deny_json('Amount I [Customer] cannot be greater than Amount I [Company].');
        }
    }

    private function can_edit_space($space)
    {
        if(!$space) return FALSE;
        if(is_admin_user()) return TRUE;
        return rule_can_change('All') && (int) $space->add_uid === (int) $this->session->userdata('user_id');
    }

    public function ajax_edit($id)
    {
        $space = $this->category->get_by_id((int) $id);
        if(!$this->can_edit_space($space))
        {
            deny_json('You can only edit your own record.');
        }
        $data = array(
            's_id' => $space->s_id,
            // Amount I [Customer], Date II: Edit "All" (QC1 - Profit).
            's_amount_1_cust' => $space->s_amount_1_cust,
            's_date_2' => (!empty($space->s_date_2) && $space->s_date_2 != "0000-00-00") ? date("d M, Y", strtotime($space->s_date_2)) : "",
        );
        // Amount I [Company], Amount II [Company], Company: Edit "Administrator" (QC1 - Profit).
        if(rule_can_change('Administrator'))
        {
            $data['s_amount_1_comp'] = $space->s_amount_1_comp;
            $data['s_amount_2_comp'] = $space->s_amount_2_comp;
            $data['s_company_name'] = $space->s_company_name;
        }
        echo json_encode($data);
        die;
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        $s_id = (int) $this->input->post('s_id');
        $space = $this->category->get_by_id($s_id);
        if(!$this->can_edit_space($space))
        {
            deny_json('You can only edit your own record.');
        }

        // Date I, Identification, Name, Stake, Amount II [Customer], Profit: "Application" - never taken from the form.
        $data = array(
            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),
        );
        // Amount I [Customer], Date II: Edit "All" (owner; the Administrator any).
        if(rule_can_change('All'))
        {
            $data['s_amount_1_cust'] = $this->input->post('s_amount_1_cust');
            $get_s_date_2 = $this->input->post('s_date_2');
            $data['s_date_2'] = !empty($get_s_date_2) ? DateTime::createFromFormat('d M, Y', $get_s_date_2)->format('Y-m-d') : $get_s_date_2;
        }
        // Amount I [Company], Amount II [Company], Presentation, Company: Edit "Administrator".
        if(rule_can_change('Administrator'))
        {
            $data['s_amount_1_comp'] = $this->input->post('s_amount_1_comp');
            $data['s_amount_2_comp'] = $this->input->post('s_amount_2_comp');
            $data['s_company_name'] = $this->input->post('s_company_name');
            $data['s_presentation'] = $this->presentation_from_post($space->s_presentation);
        }
        $cust = isset($data['s_amount_1_cust']) ? $data['s_amount_1_cust'] : $space->s_amount_1_cust;
        $comp = isset($data['s_amount_1_comp']) ? $data['s_amount_1_comp'] : $space->s_amount_1_comp;
        $this->space_amount_check($cust, $comp, isset($data['s_amount_1_cust']) && (float) $data['s_amount_1_cust'] != (float) $space->s_amount_1_cust);
        $this->category->update(array('s_id' => $s_id), $data);

        // Keep the income entry made on Add in step with the record (same values ajax_add writes).
        $income = array();
        if(isset($data['s_amount_1_cust']))
        {
            $income['im_pa_rate'] = $data['s_amount_1_cust'];
            $income['im_pa_amount'] = $data['s_amount_1_cust'];
        }
        if(isset($data['s_company_name']))
        {
            $income['im_p_id'] = $data['s_company_name'];
        }
        if(!empty($income))
        {
            $income['update_uid'] = $this->session->userdata('user_id');
            $income['update_date'] = date("Y-m-d H:i:s");
            $this->category->update_income($s_id, $income);
        }

        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        echo json_encode($response);
        die;
    }

    public function feedback()
    {
        date_default_timezone_set('Asia/Calcutta');  
        // Feedback: Edit "All" - the user who added the record (the Administrator any) (QC1 - Profit).
        if(!$this->can_edit_space($this->category->get_by_id((int) $this->input->post('s_id'))))
        {
            deny_json('You can only give feedback on your own record.');
        }
        $s_feedback = $this->input->post('s_feedback');
        if($s_feedback > 0)
        {
            $data = array(
                's_feedback' => $this->input->post('s_feedback'),
                's_feedback_date_time' => date("Y-m-d H:i:s"),
            );
            $this->category->update(array('s_id' => (int) $this->input->post('s_id')), $data); 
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
        // Delete: "Administrator" (QC1 - Profit).
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can delete a record.');
        }
        $id = (int) $id;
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
