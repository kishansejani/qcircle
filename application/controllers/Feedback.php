
<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Feedback extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true) {
			redirect('login');
		}
		$this->load->helper('url');
		$this->load->model('Feedback_model', 'feedback');
	}	

	public function index()
	{
		$data["extra_js"] = array("feedback");
		$data['controller'] = base_url('feedback');
		$data['page_title'] = "Feedback - Q Circle";
		$data['heading'] = "Feedback";
		$data['main_content'] = 'Masters/feedback';
		$this->load->view('main_content', $data); 
	}	

    public function ajax_list()
    {
        $list = $this->feedback->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $feedback) {
            $row = array();
            $row[] = $feedback->v_name; 

            /********** Contact Lens **********/
            if($feedback->v_id == "2")
            {
                $optical_total = $this->db->query('SELECT SUM(p_od_feedback) as total from '. TBL_PA .' Where p_od_feedback IS NOT NULL AND p_ol_p_id IS NOT NULL')->row()->total;
                $optical_count = $this->db->query('SELECT * FROM '. TBL_PA .' where p_od_feedback IS NOT NULL AND p_ol_p_id IS NOT NULL ')->num_rows();
                if($optical_count > 0)
                {
                    $row[] = '<a type="button" data-id="'.$feedback->v_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.round(($optical_total / $optical_count), 2).'</a> ';;
                }
                else
                {
                    $row[] = "0";
                }
            }
            /********** Optical **********/            
            else if($feedback->v_id == "7")
            {
                $optical_total = $this->db->query('SELECT SUM(p_od_feedback) as total from '. TBL_PA .' Where p_od_feedback IS NOT NULL AND p_of_p_id IS NOT NULL')->row()->total;
                $optical_count = $this->db->query('SELECT * FROM '. TBL_PA .' where p_od_feedback IS NOT NULL AND p_of_p_id IS NOT NULL ')->num_rows();
                if($optical_count > 0)
                {
                    $row[] = '<a type="button" data-id="'.$feedback->v_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.round(($optical_total / $optical_count), 2).'</a> ';;
                }
                else
                {
                    $row[] = "0";
                }
            }
            /********** Eye Surgery **********/
            else if($feedback->v_id == "4")
            {
                $optical_total = $this->db->query('SELECT SUM(sy_feedback) as total from '. TBL_COUNSELLING .' Where sy_feedback IS NOT NULL')->row()->total;
                $optical_count = $this->db->query('SELECT * FROM '. TBL_COUNSELLING .' where sy_feedback IS NOT NULL ')->num_rows();
                if($optical_count > 0)
                {
                    $row[] = '<a type="button" data-id="'.$feedback->v_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.round(($optical_total / $optical_count), 2).'</a> ';;
                }
                else
                {
                    $row[] = "0";
                }
            }
            /********** Travel **********/
            else if($feedback->v_id == "11")
            {
                $optical_total = $this->db->query('SELECT SUM(t_feedback) as total from '. TBL_TRAVEL .' Where t_feedback IS NOT NULL')->row()->total;
                $optical_count = $this->db->query('SELECT * FROM '. TBL_TRAVEL .' where t_feedback IS NOT NULL ')->num_rows();
                if($optical_count > 0)
                {
                    $row[] = '<a type="button" data-id="'.$feedback->v_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.round(($optical_total / $optical_count), 2).'</a> ';;
                }
                else
                {
                    $row[] = "0";
                }
            }
            /********** Space **********/
            else if($feedback->v_id == "12" OR $feedback->v_id == "13" OR $feedback->v_id == "14")
            {
                $v_id = $feedback->v_id;
                $s_total = 0;
                $s_count = 0;
                $sql_s = "select * from ". TBL_PRODUCTS ." where status='1' AND v_id='".$v_id."'"; 
                $res_s = $this->db->query($sql_s);
                if($res_s->num_rows() > 0)
                {
                    foreach ($res_s->result_array() as $s_data)
                    {    
                        $p_id = $s_data['p_id'];
                        $sql_s2 = "select * from ". TBL_SPACE ." where s_company_name='".$p_id."' AND publish='1' AND s_feedback IS NOT NULL order by s_feedback_date_time desc";
                        $res_s2 = $this->db->query($sql_s2);            
                        foreach ($res_s2->result_array() as $s2_data)
                        {    
                            $s_total += $s2_data['s_feedback']; 
                            $s_count += $s2_data['publish']; 
                        } 
                    }
                }
                if($s_count > 0)
                {
                    $row[] = '<a type="button" data-id="'.$feedback->v_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.round(($s_total / $s_count), 2).'</a> ';;
                }
                else
                {
                    $row[] = "0";
                }


            }
            /********** Blood Collection **********/
            else if($feedback->v_id == "1")
            {
                $blood_total = $this->db->query('SELECT SUM(bt_feedback) as total from '. TBL_BLOOD_TEST .' Where bt_feedback IS NOT NULL')->row()->total;
                $blood_count = $this->db->query('SELECT * FROM '. TBL_BLOOD_TEST .' where bt_feedback IS NOT NULL ')->num_rows();
                if($blood_count > 0)
                {
                    $row[] = '<a type="button" data-id="'.$feedback->v_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.round(($blood_total / $blood_count), 2).'</a> ';;
                }
                else
                {
                    $row[] = "0";
                }
            }
            /********** Eye Consultation **********/
            else if($feedback->v_id == "3")
            {
                $optical_total = $this->db->query('SELECT SUM(pa_feedback) as total from '. TBL_PA .' Where pa_feedback IS NOT NULL')->row()->total;
                $optical_count = $this->db->query('SELECT * FROM '. TBL_PA .' where pa_feedback IS NOT NULL ')->num_rows();
                if($optical_count > 0)
                {
                    $row[] = '<a type="button" data-id="'.$feedback->v_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.round(($optical_total / $optical_count), 2).'</a> ';;
                }
                else
                {
                    $row[] = "0";
                }
            }
            /********** Healthcare Products **********/
            else if($feedback->v_id == "5")
            {
                $optical_total = $this->db->query('SELECT SUM(p_ph_feedback) as total from '. TBL_PA .' Where p_ph_vertical_short_code="HP" AND p_ph_feedback IS NOT NULL')->row()->total;
                $optical_count = $this->db->query('SELECT * FROM '. TBL_PA .' where p_ph_vertical_short_code="HP" AND p_ph_feedback IS NOT NULL ')->num_rows();
                if($optical_count > 0)
                {
                    $row[] = '<a type="button" data-id="'.$feedback->v_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.round(($optical_total / $optical_count), 2).'</a> ';;
                }
                else
                {
                    $row[] = "0";
                }
            }
            /********** Pharmacy **********/
            else if($feedback->v_id == "8")
            {
                $optical_total = $this->db->query('SELECT SUM(p_ph_feedback) as total from '. TBL_PA .' Where p_ph_vertical_short_code="PY" AND p_ph_feedback IS NOT NULL')->row()->total;
                $optical_count = $this->db->query('SELECT * FROM '. TBL_PA .' where p_ph_vertical_short_code="PY" AND p_ph_feedback IS NOT NULL ')->num_rows();
                if($optical_count > 0)
                {
                    $row[] = '<a type="button" data-id="'.$feedback->v_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.round(($optical_total / $optical_count), 2).'</a> ';;
                }
                else
                {
                    $row[] = "0";
                }
            }
            /********** Milk - Jaggery- Sugar - Bulk / Milk - Jaggery - Sugar - Retails / Pulses - Spices - Bulk / Pulses - Spices - Retails **********/
            else if($feedback->v_id == "15" OR $feedback->v_id == "16" OR $feedback->v_id == "17" OR $feedback->v_id == "18")
            {
                $v_id = $feedback->v_id;
                $mjsb_total = 0;
                $mjsb_count = 0;
                $sql_mjsb = "select * from ". TBL_PRODUCTS ." where status='1' AND v_id='".$v_id."'"; 
                $res_mjsb = $this->db->query($sql_mjsb);
                if($res_mjsb->num_rows() > 0)
                {
                    foreach ($res_mjsb->result_array() as $mjsb_data)
                    {    
                        $p_id = $mjsb_data['p_id'];
                        $sql_mjsb2 = "select * from ". TBL_AGRI_ORDER ." where o_p_id='".$p_id."' AND publish='1' AND o_p_feedback IS NOT NULL order by o_p_feedback_date_time desc";
                        $res_mjsb2 = $this->db->query($sql_mjsb2);            
                        foreach ($res_mjsb2->result_array() as $mjsb2_data)
                        {    
                            $mjsb_total += $mjsb2_data['o_p_feedback']; 
                            $mjsb_count += $mjsb2_data['publish']; 
                        } 
                    }
                }
                if($mjsb_count > 0)
                {
                    $row[] = '<a type="button" data-id="'.$feedback->v_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.round(($mjsb_total / $mjsb_count), 2).'</a> ';;
                }
                else
                {
                    $row[] = "0";
                }
            }             
            else
            {
                $row[] = "Pending";     
            }
            
              
            $data[] = $row;
        }
        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->feedback->count_all(),
                        "recordsFiltered" => $this->feedback->count_filtered(),
                        "data" => $data,
                ); 
        echo json_encode($output);
    }

    function get_details() 
    { 
        $html = '';
        if ($this->input->post('vertical') > 0) 
        {
            $v_id = $this->input->post('vertical');
            $vertical_name = $this->db->query("SELECT v_id, v_name  from ". TBL_VERTICAL ." Where v_id='".$v_id."' ")->row()->v_name;

            // $quality_services_info = $this->category->get_details($id); 
            $heading = $vertical_name." Feedback Details"; 

            $html .= '<table id="view-details-table-2" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Date</th><th>Feedback</th></tr>';   

            /********** Contact Lens **********/
            if($v_id == "2")
            {                
                $sql_pa = "select * from ". TBL_PA ." where p_od_feedback IS NOT NULL AND p_ol_p_id IS NOT NULL and status='1' order by p_od_feedback_date_time desc"; 
                $res_pa = $this->db->query($sql_pa);            
                foreach ($res_pa->result_array() as $pa_data)
                {    
                        $p_od_feedback_date_time = date("d-m-Y", strtotime($pa_data['p_od_feedback_date_time']));
                        $p_od_feedback = $pa_data['p_od_feedback']; 

                    $html .= '<tr><td>' . $p_od_feedback_date_time . '</td><td>' . $p_od_feedback . '</td></tr>';   

                }
            }
            /********** Optical **********/
            else if($v_id == "7")
            {                
                $sql_pa = "select * from ". TBL_PA ." where p_od_feedback IS NOT NULL AND p_of_p_id IS NOT NULL and status='1' order by p_od_feedback_date_time desc"; 
                $res_pa = $this->db->query($sql_pa);            
                foreach ($res_pa->result_array() as $pa_data)
                {    
                        $p_od_feedback_date_time = date("d-m-Y", strtotime($pa_data['p_od_feedback_date_time']));
                        $p_od_feedback = $pa_data['p_od_feedback']; 

                    $html .= '<tr><td>' . $p_od_feedback_date_time . '</td><td>' . $p_od_feedback . '</td></tr>';   

                }
            }
            /********** Eye Surgery **********/
            else if($v_id == "4")
            {                
                $sql_pa = "select * from ". TBL_COUNSELLING ." where sy_feedback IS NOT NULL and status='1' order by sy_feedback_date_time desc"; 
                $res_pa = $this->db->query($sql_pa);            
                foreach ($res_pa->result_array() as $pa_data)
                {    
                        $sy_feedback_date_time = date("d-m-Y", strtotime($pa_data['sy_feedback_date_time']));
                        $sy_feedback = $pa_data['sy_feedback']; 

                    $html .= '<tr><td>' . $sy_feedback_date_time . '</td><td>' . $sy_feedback . '</td></tr>';   

                }
            }
            /********** Travel **********/
            else if($v_id == "11")
            {                
                $sql_pa = "select * from ". TBL_TRAVEL ." where t_feedback IS NOT NULL and status='1' order by t_feedback_date_time desc"; 
                $res_pa = $this->db->query($sql_pa);            
                foreach ($res_pa->result_array() as $pa_data)
                {    
                        $t_feedback_date_time = date("d-m-Y", strtotime($pa_data['t_feedback_date_time']));
                        $t_feedback = $pa_data['t_feedback']; 

                    $html .= '<tr><td>' . $t_feedback_date_time . '</td><td>' . $t_feedback . '</td></tr>';   

                }
            }
            /********** Space **********/
            else if($v_id == "12" OR $v_id == "13" OR $v_id == "14")
            {      
                $sql_mjsb = "select * from ". TBL_PRODUCTS ." where status='1' AND v_id='".$v_id."'"; 
                $res_mjsb = $this->db->query($sql_mjsb);
                if($res_mjsb->num_rows() > 0)
                {
                    foreach ($res_mjsb->result_array() as $mjsb_data)
                    {    
                        $p_id = $mjsb_data['p_id'];
                        $sql_mjsb2 = "select * from ". TBL_SPACE ." where s_company_name='".$p_id."' AND publish='1' AND s_feedback IS NOT NULL order by s_feedback_date_time desc";
                        $res_mjsb2 = $this->db->query($sql_mjsb2);            
                        foreach ($res_mjsb2->result_array() as $mjsb2_data)
                        {    

                                $s_feedback_date_time = date("d-m-Y", strtotime($mjsb2_data['s_feedback_date_time']));
                                $s_feedback = $mjsb2_data['s_feedback']; 
                                $s_company_name = "Product Id => ".$mjsb2_data['s_company_name']." Date Time"; 

                            $html .= '<tr><td>' . $s_feedback_date_time . '</td><td>' . $s_feedback . '</td></tr>';   

                        }
                    }
                }

            }
            /********** Blood Collection**********/
            else if($v_id == "1")
            {                
                $sql_pa = "select * from ". TBL_BLOOD_TEST ." where bt_feedback IS NOT NULL and status='1' order by bt_feedback_date_time desc"; 
                $res_pa = $this->db->query($sql_pa);            
                foreach ($res_pa->result_array() as $pa_data)
                {    
                        $bt_feedback_date_time = date("d-m-Y", strtotime($pa_data['bt_feedback_date_time']));
                        $bt_feedback = $pa_data['bt_feedback']; 

                    $html .= '<tr><td>' . $bt_feedback_date_time . '</td><td>' . $bt_feedback . '</td></tr>';   

                }
            }
            /********** Eye Consultation **********/
            else if($v_id == "3")
            {                
                $sql_pa = "select * from ". TBL_PA ." where pa_feedback IS NOT NULL and status='1' order by pa_feedback_date_time desc"; 
                $res_pa = $this->db->query($sql_pa);            
                foreach ($res_pa->result_array() as $pa_data)
                {    
                        $pa_feedback_date_time = date("d-m-Y", strtotime($pa_data['pa_feedback_date_time']));
                        $pa_feedback = $pa_data['pa_feedback']; 

                    $html .= '<tr><td>' . $pa_feedback_date_time . '</td><td>' . $pa_feedback . '</td></tr>';   

                }
            }
            /********** Healthcare Products**********/
            else if($v_id == "5")
            {                
                $sql_pa = "select * from ". TBL_PA ." where p_ph_vertical_short_code='HP' AND p_ph_feedback IS NOT NULL and status='1' order by p_ph_feedback_date_time desc"; 
                $res_pa = $this->db->query($sql_pa);            
                foreach ($res_pa->result_array() as $pa_data)
                {    
                        $p_ph_feedback_date_time = date("d-m-Y", strtotime($pa_data['p_ph_feedback_date_time']));
                        $p_ph_feedback = $pa_data['p_ph_feedback']; 

                    $html .= '<tr><td>' . $p_ph_feedback_date_time . '</td><td>' . $p_ph_feedback . '</td></tr>';   

                }
            }
            /**********Pharmacy **********/
            else if($v_id == "8")
            {                
                $sql_pa = "select * from ". TBL_PA ." where p_ph_vertical_short_code='PY' AND p_ph_feedback IS NOT NULL and status='1' order by p_ph_feedback_date_time desc"; 
                $res_pa = $this->db->query($sql_pa);            
                foreach ($res_pa->result_array() as $pa_data)
                {    
                        $p_ph_feedback_date_time = date("d-m-Y", strtotime($pa_data['p_ph_feedback_date_time']));
                        $p_ph_feedback = $pa_data['p_ph_feedback']; 

                    $html .= '<tr><td>' . $p_ph_feedback_date_time . '</td><td>' . $p_ph_feedback . '</td></tr>';   

                }
            }
            /********** Milk - Jaggery- Sugar - Bulk / Milk - Jaggery - Sugar - Retails / Pulses - Spices - Bulk / Pulses - Spices - Retails **********/
            else if($v_id == "15" OR $v_id == "16" OR $v_id == "17" OR $v_id == "18")
            { 
                $sql_mjsb = "select * from ". TBL_PRODUCTS ." where status='1' AND v_id='".$v_id."'"; 
                $res_mjsb = $this->db->query($sql_mjsb);
                if($res_mjsb->num_rows() > 0)
                {
                    foreach ($res_mjsb->result_array() as $mjsb_data)
                    {    
                        $p_id = $mjsb_data['p_id'];
                        $sql_mjsb2 = "select * from ". TBL_AGRI_ORDER ." where o_p_id='".$p_id."' AND publish='1' AND o_p_feedback IS NOT NULL order by o_p_feedback_date_time desc";
                        $res_mjsb2 = $this->db->query($sql_mjsb2);            
                        foreach ($res_mjsb2->result_array() as $mjsb2_data)
                        {    

                                $o_p_feedback_date_time = date("d-m-Y", strtotime($mjsb2_data['o_p_feedback_date_time']));
                                $o_p_feedback = $mjsb2_data['o_p_feedback']; 
                                $o_p_id = "Product Id => ".$mjsb2_data['o_p_id']." Date Time"; 

                            $html .= '<tr><td>' . $o_p_feedback_date_time . '</td><td>' . $o_p_feedback . '</td></tr>';   

                        }
                    }
                }
            } 
            else
            {
                $html .= '<tr><td> </td><td> </td></tr>';   
            }

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    } 

}