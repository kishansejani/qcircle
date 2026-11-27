<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Diagnosis_I extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Diagnosis_I_Model');
        $this->load->model('Diagnosis_I_Model','category'); 
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("diagnosis-i");
        $data['controller'] = base_url('diagnosis-i');
        $data['page_title'] = "Diagnosis I - Q Circle";
        $data['heading'] = "Diagnosis I";
        $data['button_title'] = "Add New";
        $data["pharmacy_product_array"] = $this->Common->ph_product_array(1, 'array'); 
        $data["diagnosis_array"] = $this->Common->diagnosis_array(1, 'array'); 
        $data['main_content'] = 'Masters/diagnosis-i';
        $this->load->view('main_content', $data); 
    } 

    public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array(); 

            if($category->pa_d1_date == "")
                $row[] = "";
            else
                $row[] = date("d-m-Y", strtotime($category->pa_d1_date));


            $row[] = '<a type="button" data-id="'.$category->pa_id.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.$category->s_name.'</a> ';   
            $row[] = $category->s_code; 
            $row[] = html_escape($category->d_name); 
            // QA8 - Diagnosis I: Treatment is viewed by 21 only (the Administrator views everything).
            if(rule_can_view('21')) $row[] = html_escape($category->pa_d1_treatment); 
            if($category->pa_d1_const_date_2 == "")
                $row[] = "";
            else
                $row[] = date("d-m-Y", strtotime($category->pa_d1_const_date_2));

            if($category->pa_d1_const_date_3 == "")
                $row[] = "";
            else
                $row[] = date("d-m-Y", strtotime($category->pa_d1_const_date_3));

            // QA8 - Diagnosis I: Add by Doctor, Edit by 21.
            $row[] = $this->_can_change($category) ? '<a href="javascript:void(0);" onclick="edit_data('."'".$category->pa_id."'".')" class="edit_btn"><i class="bx bx-edit" title="Edit"></i></a>' : '';   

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

    // QA8 - Diagnosis I: Diagnosis, Treatment, Product, Frequency, Day, Product - Eye - Instil, Eye, Quantity,
    // Consultation 2 and 3: Add by Doctor (Diagnosis I not saved yet), Edit by 21. Rate and Amount are Application.
    private function _can_change($pa)
    {
        if(!$pa) return FALSE;
        $added = !empty($pa->pa_d1_date);
        return $added ? rule_can_change('21') : rule_can_change('Doctor');
    }

    public function ajax_update()
    {        
        $pa = $this->category->get_by_id((int) $this->input->post('pa_id'));
        if(!$this->_can_change($pa))
        {
            deny_json('You are not allowed to change Diagnosis I.');
        }
        $_POST['pa_id'] = $pa->pa_id;
        // QA8 - Diagnosis I: Rate / Amount (Application) are worked out from the product, never taken from the form.
        $product = $this->db->query('SELECT p_price, p_gst FROM ' . TBL_PRODUCTS . ' WHERE p_id = ?', array((int) $this->input->post('pa_d1_p_id')))->row();
        $_POST['pa_d1_p_rate'] = $product ? $product->p_price : '';
        $_POST['pa_d1_p_gst'] = $product ? $product->p_gst : '';
        $_POST['pa_d1_p_amount'] = $product ? number_format((float) $this->input->post('pa_d1_p_qty') * (float) $product->p_price, 2, '.', '') : '';

        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d'; 
        // $pa_d1_const_date_2 = DateTime::createFromFormat($formatInput, $this->input->post('pa_d1_const_date_2'))->format($formatOutput);
        // $pa_d1_const_date_3 = DateTime::createFromFormat($formatInput, $this->input->post('pa_d1_const_date_3'))->format($formatOutput);

        // A date that cannot be read is refused instead of failing.
        $consult = array();
        foreach (array(2, 3) as $n)
        {
            $raw = trim((string) $this->input->post('pa_d1_const_date_'.$n));
            $obj = $raw === '' ? NULL : DateTime::createFromFormat($formatInput, $raw);
            if($obj === FALSE)
            {
                echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => "Please choose a valid date for Consultation ".$n."."));
                die;
            }
            $consult[$n] = $obj ? $obj->format($formatOutput) : NULL;
        }
        $pa_d1_const_date_2 = $consult[2];
        $pa_d1_const_date_3 = $consult[3];
        // With Treatment "Yes" the form requires both consultation dates; the server requires them too.
        if($this->input->post('pa_d1_treatment') == 'Yes' && ($pa_d1_const_date_2 === NULL || $pa_d1_const_date_3 === NULL))
        {
            echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => "Please choose the Consultation 2 and Consultation 3 dates."));
            die;
        }
        // Lock - Diagnosis I: Consultation 3 cannot happen on the same day as Consultation 2.
        if($pa_d1_const_date_2 !== NULL && $pa_d1_const_date_2 === $pa_d1_const_date_3)
        {
            echo json_encode(array("status" => "not", "heading" => "Not Update", "message" => "Consultation 3 cannot be on the same day as Consultation 2."));
            die;
        }

        $data = array(
            'pa_d1_d_id' => $this->input->post('pa_d1_d_id'),  
            'pa_d1_treatment' => $this->input->post('pa_d1_treatment'),  
            'pa_d1_p_id' => $this->input->post('pa_d1_p_id'),  
            'pa_d1_p_rate' => $this->input->post('pa_d1_p_rate'),  
            // 'pa_d1_p_gst' => $this->input->post('pa_d1_p_gst'),  
            'pa_d1_p_qty' => $this->input->post('pa_d1_p_qty'),  
            'pa_d1_p_amount' => $this->input->post('pa_d1_p_amount'),  
            'pa_d1_p_freq' => $this->input->post('pa_d1_p_freq'),  
            'pa_d1_p_day' => $this->input->post('pa_d1_p_day'),  
            'pa_d1_p_pei' => $this->input->post('pa_d1_p_pei'),  
            'pa_d1_p_eye' => $this->input->post('pa_d1_p_eye'),  
            'pa_d1_const_date_2' => $pa_d1_const_date_2,  
            'pa_d1_const_date_3' => $pa_d1_const_date_3,               
            // 'pa_d1_id' => $this->session->userdata('user_id'),
            'pa_d1_date' => date("Y-m-d H:i:s"),  
        );
         
        $this->category->update(array('pa_id' => $this->input->post('pa_id')), $data); 

        $im_unique_id = $this->input->post('pa_id');
        $get_pa_id = "";
        
        $sql_query = $this->db->query("select pa_id from ". TBL_DIAGNOSIS_REFERRAL ." where pa_id='$im_unique_id' ")->row(); 
        if (isset($sql_query)) 
        {
            $get_pa_id =  $sql_query->pa_id;  
        }
        if(!empty($get_pa_id))
        {
            $diagnosis_referral_data = array(
                    'pa_id' => $this->input->post('pa_id'),  
                    'pa_dr_d_id' => $this->input->post('pa_d1_d_id'), 
                );
            // $this->db->insert(TBL_DIAGNOSIS_REFERRAL, $diagnosis_referral_data);
            // $this->category->update(array('pa_id' => $this->input->post('pa_id')), $diagnosis_referral_data);

            $this->db->where('pa_id', $this->input->post('pa_id'));
            $this->db->update(TBL_DIAGNOSIS_REFERRAL, $diagnosis_referral_data);

        }
        else
        {
            $diagnosis_referral_data = array(
                    'pa_id' => $this->input->post('pa_id'),  
                    'pa_dr_d_id' => $this->input->post('pa_d1_d_id'), 
                );
            $this->db->insert(TBL_DIAGNOSIS_REFERRAL, $diagnosis_referral_data);
        }

         

        


        $pharmacy_data = array( 
                'p_ph_p_id' => $this->input->post('pa_d1_p_id'),  
                'p_ph_freq' => $this->input->post('pa_d1_p_freq'),  
                'p_ph_day' => $this->input->post('pa_d1_p_day'),  
                'p_ph_eye' => $this->input->post('pa_d1_p_eye'),  
                'p_ph_pei' => $this->input->post('pa_d1_p_pei'), 
                'p_ph_p_rate' => $this->input->post('pa_d1_p_rate'),  
                'p_ph_p_gst' => $this->input->post('pa_d1_p_gst'),  
                'p_ph_p_qty' => $this->input->post('pa_d1_p_qty'),  
                'p_ph_p_amount' => $this->input->post('pa_d1_p_amount'),  
            'p_ph_id' => $this->session->userdata('user_id'),
            'p_ph_date' => date("Y-m-d H:i:s"),  
        ); 
        $this->category->update(array('pa_id' => $this->input->post('pa_id')), $pharmacy_data);


        $response = array("status" => "ok", "heading" => "Update", "message" => "Diagnosis I Update Successfully.");
        echo json_encode($response);
        die; 
    }
 

    public function ajax_edit($id)
    {
        $data['get_data'] = $this->category->get_by_id((int) $id); 
        // QA8 - Diagnosis I: Add by Doctor, Edit by 21.
        if(!$this->_can_change($data['get_data']))
        {
            deny_json('You are not allowed to change Diagnosis I.');
        }
        $data['pa_id'] =  $data['get_data']->pa_id; 

        if(!empty($data['get_data']->pa_d1_const_date_2))  { $pa_d1_const_date_2 = date("d M, Y", strtotime($data['get_data']->pa_d1_const_date_2));  }
        else { $pa_d1_const_date_2 = ""; }
        if(!empty($data['get_data']->pa_d1_const_date_3))  { $pa_d1_const_date_3 = date("d M, Y", strtotime($data['get_data']->pa_d1_const_date_3));  }
        else { $pa_d1_const_date_3 = ""; } 

        $data['pa_d1_const_date_2'] =  $pa_d1_const_date_2; 
        $data['pa_d1_const_date_3'] =  $pa_d1_const_date_3; 
        $data['pa_d1_d_id'] =  $data['get_data']->pa_d1_d_id; 
        $data['pa_d1_treatment'] =  $data['get_data']->pa_d1_treatment; 
        $data['pa_d1_p_id'] =  $data['get_data']->pa_d1_p_id; 
        $data['pa_d1_p_rate'] =  $data['get_data']->pa_d1_p_rate; 
        // $data['pa_d1_p_gst'] =  $data['get_data']->pa_d1_p_gst; 
        $data['pa_d1_p_qty'] =  $data['get_data']->pa_d1_p_qty; 
        $data['pa_d1_p_amount'] =  $data['get_data']->pa_d1_p_amount; 
        $data['pa_d1_p_freq'] =  $data['get_data']->pa_d1_p_freq; 
        $data['pa_d1_p_day'] =  $data['get_data']->pa_d1_p_day; 
        $data['pa_d1_p_pei'] =  $data['get_data']->pa_d1_p_pei; 
        $data['pa_d1_p_eye'] =  $data['get_data']->pa_d1_p_eye; 

        
        unset($data['get_data']); // the whole appointment row is not sent to the browser
        echo json_encode($data);
    } 

    function get_details() 
    {
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 


             if(!empty($quality_services_info->pa_d1_date))  { $pa_d1_date = date("d M, Y", strtotime($quality_services_info->pa_d1_date));  }
            else { $pa_d1_date = ""; }

             if(!empty($quality_services_info->pa_d1_const_date_2))  { $pa_d1_const_date_2 = date("d M, Y", strtotime($quality_services_info->pa_d1_const_date_2));  }
            else { $pa_d1_const_date_2 = ""; }
            if(!empty($quality_services_info->pa_d1_const_date_3))  { $pa_d1_const_date_3 = date("d M, Y", strtotime($quality_services_info->pa_d1_const_date_3));  }
            else { $pa_d1_const_date_3 = ""; } 



            $heading = $pa_d1_date." ".$quality_services_info->s_name." Details"; 

            $html .= '<table id="view-details-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><th>Date</th><td>:</td><td>' . $pa_d1_date . '</td><th>Identification</th><td>:</td><td>' . $quality_services_info->s_code . '</td></tr>';   

            // QA8 - Diagnosis I: Treatment, Product, Rate, Quantity, Amount, Frequency, Day, Product - Eye - Instil and Eye are viewed by 21 only.
            $q = $quality_services_info;
            $cells = array(array('Name', $q->s_name), array('Diagnosis', $q->d_name));
            if(rule_can_view('21'))
            {
                $cells[] = array('Treatment', $q->pa_d1_treatment);
                $cells[] = array('Product', $q->p_name);
                $cells[] = array('Rate', $q->pa_d1_p_rate);
                $cells[] = array('Quantity', $q->pa_d1_p_qty);
                $cells[] = array('Amount', $q->pa_d1_p_amount);
                $cells[] = array('Frequncy', $q->pa_d1_p_freq);
                $cells[] = array('Day', $q->pa_d1_p_day);
                $cells[] = array('Product - Eye - Instil', $q->pa_d1_p_pei);
                $cells[] = array('Eye', $q->pa_d1_p_eye);
            }
            $cells[] = array('Consultation 2', $pa_d1_const_date_2);
            $cells[] = array('Consultation 3', $pa_d1_const_date_3);
            foreach (array_chunk($cells, 2) as $pair)
            {
                $html .= '<tr>';
                foreach ($pair as $c) $html .= '<th>' . $c[0] . '</th><td>:</td><td>' . html_escape($c[1]) . '</td>';
                if (count($pair) == 1) $html .= '<th> </th><td></td><td></td>';
                $html .= '</tr>';
            }
               
            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }


    function get_prescription_details() 
    {
        $html = '';
        if ($this->input->post('id') > 0) 
        {
            $id = $this->input->post('id');
            $quality_services_info = $this->category->get_details($id); 

            $f_date = date("d-m-Y", strtotime($quality_services_info->pa_date)); 
            $heading = $f_date." ".$quality_services_info->s_name." Prescription"; 

            $html .= '<table id="view-prescription-table" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr><td align="center" colspan="5"><h4>MAHESHWARI EYE CARE HOSPITAL</h4> </td></tr>';   

            $html .= '<tr>
                            <th> </th>
                            <th>Sphere</th>
                            <th>Cylinder</th>
                            <th>Axis</th>
                            <th>Vision [Corrected]</th>
                        </tr>';   
            $html .= '<tr>
                            <th>Right Distant Vision</th>
                            <td>' . $quality_services_info->p_r2_reds . '</td>
                            <td>' . $quality_services_info->p_r2_redc . '</td>
                            <td>' . $quality_services_info->p_r2_reda . '</td>
                            <td>' . $quality_services_info->p_r2_rbcvad . '</td>
                        </tr>';  
            $html .= '<tr>
                            <th>Right Near Vision</th>
                            <td>' . $quality_services_info->p_r2_rens . '</td>
                            <td>' . $quality_services_info->p_r2_renc . '</td>
                            <td>' . $quality_services_info->p_r2_rena . '</td>
                            <td>' . $quality_services_info->p_r2_rbcvan . '</td>
                        </tr>';   
            $html .= '<tr><td colspan="5">&nbsp;</td></tr>'; 
            $html .= '<tr>
                            <th>Left Distant Vision</th>
                            <td>' . $quality_services_info->p_r2_leds . '</td>
                            <td>' . $quality_services_info->p_r2_ledc . '</td>
                            <td>' . $quality_services_info->p_r2_leda . '</td>
                            <td>' . $quality_services_info->p_r2_lbcvad . '</td>
                        </tr>';  
            $html .= '<tr>
                            <th>Left Near Vision</th>
                            <td>' . $quality_services_info->p_r2_lens . '</td>
                            <td>' . $quality_services_info->p_r2_lenc . '</td>
                            <td>' . $quality_services_info->p_r2_lena . '</td>
                            <td>' . $quality_services_info->p_r2_lbcvan . '</td>
                        </tr>';   
            $html .= '<tr><td colspan="5">&nbsp;</td></tr>'; 
            
            $html .= '<tr><th>Doctor’s suggestion</th><td colspan="4">' . $quality_services_info->p_r2_suggestion . '</td></tr>';  
            $html .= '<tr><td colspan="5">&nbsp;</td></tr>'; 

            $html .= '<tr><th>Pupillary Distance</th><td colspan="4">' . $quality_services_info->p_r2_pd . '</td></tr>';    
            $html .= '<tr><td colspan="5">&nbsp;</td></tr>'; 
            
            $html .= '<tr><td colspan="5">Usually, prescription is valid for four months from the day it is issued. </td></tr>';      

            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }
 
     
}
