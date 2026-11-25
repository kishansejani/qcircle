<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Order_Master extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Order_Master_Model');
        $this->load->model('Order_Master_Model','category'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("order-master");
        $data['controller'] = base_url('order-master');
        $data['page_title'] = "Order - Q Circle";
        $data['heading'] = "Order";
        $data['button_title'] = "Add New";
        $data["agri_product_array"] = $this->Common->agri_product_array(1, 'array'); 
        $data['main_content'] = 'Masters/order-master';
        $this->load->view('main_content', $data); 
	} 

public function ajax_list()
{
    $u_type = $this->session->userdata('u_type'); 
    $list = $this->category->get_datatables();
    $data = array();
    $no = $_POST['start'] + 1;

    foreach ($list as $category) {
        // Check if Daily Subscription
        if ($category->o_p_subscribe == 'Daily') {
            $start_date = new DateTime($category->add_date);
            $end_date = new DateTime($start_date->format('Y-m-t')); // Last day of month

            while ($start_date <= $end_date) {
                $row = array();
                $row[] = $start_date->format("d-m-Y");   
                $row[] = $category->s_name;
                $row[] = $category->s_code;  
                $row[] = $category->sp_name;  
                $row[] = $category->o_p_qty;     
                $row[] = $category->o_p_price;  
                $row[] = $category->o_p_amount;     
                $row[] = $category->o_p_subscribe;  

                // Accept Switch
                if($category->o_p_accept == 'Yes') {
                    $row[] = '<div class="d-flex disable_div"> 
                        <div class="square-switch">
                            <input type="checkbox" id="square-switch1'.$category->o_id.'" switch="bool" checked onclick="o_p_accept_No('."'".$category->o_id."'".')"/>
                            <label for="square-switch1'.$category->o_id.'" data-on-label="Yes"></label></div>
                    </div>'; 
                } else {
                    $row[] = '<div class="d-flex enable_div "> 
                        <div class="square-switch">
                            <input type="checkbox" id="square-switch1'.$category->o_id.'" switch="bool" onclick="o_p_accept_yes('."'".$category->o_id."'".')"/>
                            <label for="square-switch1'.$category->o_id.'" data-off-label="No"></label>
                        </div>
                    </div>';
                }

                $row[] = $category->o_p_feedback;  
                $row[] = '<a class="delete_btn" data-id="'.$category->o_id.'"><i class="bx bx-trash"></i></a>'; 

                $data[] = $row;

                $start_date->modify('+1 day');
            }

        } else {
            // For non-daily rows, show normal
            $row = array();
            $row[] = date("d-m-Y", strtotime($category->add_date));   
            $row[] = $category->s_name;
            $row[] = $category->s_code;  
            $row[] = $category->sp_name;  
            $row[] = $category->o_p_qty;     
            $row[] = $category->o_p_price;  
            $row[] = $category->o_p_amount;     
            $row[] = $category->o_p_subscribe;  

            if($category->o_p_accept == 'Yes') {
                $row[] = '<div class="d-flex disable_div"> 
                    <div class="square-switch">
                        <input type="checkbox" id="square-switch1'.$category->o_id.'" switch="bool" checked onclick="o_p_accept_No('."'".$category->o_id."'".')"/>
                        <label for="square-switch1'.$category->o_id.'" data-on-label="Yes"></label></div>
                </div>'; 
            } else {
                $row[] = '<div class="d-flex enable_div "> 
                    <div class="square-switch">
                        <input type="checkbox" id="square-switch1'.$category->o_id.'" switch="bool" onclick="o_p_accept_yes('."'".$category->o_id."'".')"/>
                        <label for="square-switch1'.$category->o_id.'" data-off-label="No"></label>
                    </div>
                </div>';
            }

            $row[] = $category->o_p_feedback;  
            $row[] = '<a class="delete_btn" data-id="'.$category->o_id.'"><i class="bx bx-trash"></i></a>'; 

            $data[] = $row;
        }
    }

    $output = array(
        "draw" => $_POST['draw'],
        "recordsTotal" => $this->category->count_all(),
        "recordsFiltered" => $this->category->count_filtered(),
        "data" => $data,
    ); 

    echo json_encode($output);
}


    public function o_p_accept($id)
    {
        $user_id = $this->session->userdata('user_id');
        $sql = "update ". TBL_AGRI_ORDER ." set o_p_accept='Yes', update_uid='".$user_id."' where o_id ='".$id."'";
        $res = $this->db->query($sql);
        $response = array("status" => "ok", "o_id" => $id, "message" => "Data Add Successfully."); 
        echo json_encode($response);
        die;
    }

    public function ajax_add()
    {        
        date_default_timezone_set('Asia/Calcutta'); 

        $data = array(
            'o_p_id' => $this->input->post('o_p_id'),  
            'o_p_qty' => $this->input->post('o_p_qty'),  
            'o_p_price' => $this->input->post('o_p_price'),  
            'o_p_gst' => $this->input->post('o_p_gst'),  
            'o_p_amount' => $this->input->post('o_p_amount'),  
            'o_p_subscribe' => $this->input->post('o_p_subscribe'),   
            // 'o_p_accept' => $this->input->post('o_p_accept'),   
            // 'o_p_feedback' => $this->input->post('o_p_feedback'),   
            'add_uid' => $this->session->userdata('user_id'),
            'add_date' => date("Y-m-d H:i:s"),
            'date' => date("Y-m-d"),
            'time' => date("H:i:s"), 
        );
        $insert = $this->category->save($data);         

        $im_unique_id = $this->db->query('SELECT o_id FROM '. TBL_AGRI_ORDER .' WHERE publish="1" order by o_id desc')->row()->o_id;

        $income_data = array(  
            'im_unique_id' => $im_unique_id, 
            'im_sub_vertical' => "AG", 
            'im_p_id' => "6", 
            'im_pa_product' => $this->input->post('o_p_id'),  
            'im_pa_qty' => $this->input->post('o_p_qty'),  
            'im_pa_rate' => $this->input->post('o_p_price'),   
            'im_pa_gst' => $this->input->post('o_p_gst'),   
            'im_pa_amount' => $this->input->post('o_p_amount'), 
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

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');  
        $this->input->post('o_p_feedback');
        $data = array(
            'o_p_feedback' => $this->input->post('o_p_feedback')
        );
        $this->category->update(array('o_id' => $this->input->post('o_id')), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Feedback Update Successfully.");
         
        echo json_encode($response);
        die;        
    }


    public function get_data($id)
    { 
        $data['t_data'] = $this->category->get_product_data($id);  
        $data['p_unit'] =  $data['t_data']->sp_unit;
        $data['p_price'] =  $data['t_data']->sp_price; 
        $data['p_gst'] =  $data['t_data']->sp_gst; 
        echo json_encode($data);
    }

    public function ajax_delete($id)
    {     
        $get_id = $id; 
        $this->db->select('p.o_id, p.o_p_accept');
        $this->db->where('p.o_id', $id);    
        $p_query = $this->db->get(TBL_AGRI_ORDER . ' p');
        $p_data = ($p_query->num_rows() > 0)?$p_query->result_array():FALSE;  

        if($p_data[0]["o_p_accept"] == "Yes")
        { 
            $data = array(
                'publish' => "0",
            );
            $this->category->update(array('o_id' => $get_id), $data); 
        }
        else
        { 
            $this->category->delete_by_id($id);     
        }
        $this->category->delete_income_by_id($id); 

        $response = array("status" => "ok", "heading" => "Delete successfully.", "message" => "Record Delete Successfully.");
        
        echo json_encode($response);  
        die;
    }

    public function datatable_list_filterlist()
    {
        if (!$this->input->is_ajax_request()) 
        {
            exit('No direct script access allowed');
        }
        $aaData = array();
        $total_records = $this->db->count_all("agri_order");

        $start = isset($_POST['iDisplayStart']) ? $_POST['iDisplayStart'] : 0;
        $limit = isset($_POST['iDisplayLength']) ? $_POST['iDisplayLength'] : 5;

        $filter_data=array(
            'parent'      => 0,
            'start'       => $start,
            'limit'       => $limit
        );

        if(isset($_POST["sSearch"])) {
            $filter_data['filter_name']=$_POST["sSearch"];
        }
        $url = base_url();
        $resultSet=$this->getFiltteredData($filter_data);
        $singleListArray = array();
        
        if ($resultSet) {
            foreach ($resultSet as $row) {
                if($row['o_p_accept'] == 'Yes') 
                {
                    $o_p_accept = '<div class="d-flex disable_div"> 
                                <div class="square-switch">
                                    <input type="checkbox" id="square-switch1'.$row['o_id'].'" switch="bool" checked onclick="o_p_accept_No('."'".$row['o_id']."'".')"/>
                                    <label for="square-switch1'.$row['o_id'].'" data-on-label="Yes"></label></div>
                            </div>';
                }
                else 
                {
                    $o_p_accept = '<div class="d-flex enable_div "> 
                                <div class="square-switch">
                                    <input type="checkbox" id="square-switch1'.$row['o_id'].'" switch="bool" onclick="o_p_accept_yes('."'".$row['o_id']."'".')"/>
                                    <label for="square-switch1'.$row['o_id'].'" data-off-label="No"></label>
                                </div>
                            </div>';
                } 
                $singleListArray['hash'] =  date("d-m-Y", strtotime($row['add_date']));  
                $singleListArray['name'] =  $row['s_name'];
                $singleListArray['identification'] =  $row['s_code'];
                $singleListArray['product'] =  $row['sp_name'];
                $singleListArray['quantity'] =  $row['o_p_qty'];
                $singleListArray['rate'] =  $row['o_p_price'];
                $singleListArray['amount'] =  $row['o_p_amount'];
                $singleListArray['subscribe'] =  $row['o_p_subscribe'];
                $singleListArray['accept'] =  $o_p_accept;
                $singleListArray['feedback'] =  $row['o_p_feedback'];
                $singleListArray['action'] =  '<a class="delete_btn" data-id="'.$row['o_id'].'"><i class="bx bx-trash"></i></a>';
                $aaData[] = $singleListArray;
            }
        }

        $finalJsonArray['sEcho'] = $_POST['sEcho'] ? $_POST['sEcho'] : 1;
        $finalJsonArray['iTotalRecords'] = $total_records;
        $finalJsonArray['iTotalDisplayRecords'] = count($resultSet);
        $finalJsonArray['aaData'] = $aaData;

        echo json_encode($finalJsonArray);
    }

    public function getFiltteredData($filter = array())
    {
        $this->db->select('t.*, sh.s_name, sh.s_code, s.sp_name, s.sp_unit, s.sp_price');
        if (!empty($data['filter_name'])) {
            $this->db->like('Any', $data['filter_name']);
        }
        $this->db->from(TBL_AGRI_ORDER . ' t');
        $this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = t.add_uid', 'LEFT');
        $this->db->join(TBL_SUB_PRODUCT . ' s', 's.sp_id = t.o_p_id', 'LEFT');

        if(!empty($_POST["from_date"]))
        {
            $formatInput = 'd M, Y';
            $formatOutput = 'Y-m-d';
            $from_date = DateTime::createFromFormat($formatInput, $this->input->post('from_date'))->format($formatOutput)." 00:00:00";
            $to_date = DateTime::createFromFormat($formatInput, $this->input->post('to_date'))->format($formatOutput)." 23:59:59";
            $apply_between_query = 't.add_date BETWEEN ("'. $from_date . '") AND ("'. $to_date .'")';
            $this->db->where($apply_between_query); 
        } 
        $this->db->order_by("t.o_id", "desc");
        if (isset($data['start']) || isset($data['limit'])) {
            if ($data['start'] < 0) {
                $data['start'] = 0;
            }
            if ($data['limit'] < 1) {
                $data['limit'] = 20;
            }
            $this->db->limit($data['limit'], $data['start']);
        }
        $query = $this->db->get();
        return $query->result_array();
    }

    public function add()
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $order_date = $this->input->post('order_date');
        $subscribe = $this->input->post('subscribe');
        $product_id = $this->input->post('product_id');
        $qty = $this->input->post('qty');
        $price = $this->input->post('price');
        $amount = $this->input->post('amount');
        $customer_id = $this->input->post('customer_id');
        $add_date = date('Y-m-d');

        $this->load->model('Order_model');

        if ($subscribe == 'daily') {
            // Convert order_date to DateTime object
            $startDate = new DateTime($order_date);
            // Get last date of the same month
            $endDate = new DateTime($startDate->format('Y-m-t'));

            while ($startDate <= $endDate) {
                $data = [
                    'order_date' => $startDate->format('Y-m-d'),
                    'subscribe' => $subscribe,
                    'product_id' => $product_id,
                    'qty' => $qty,
                    'price' => $price,
                    'amount' => $amount,
                    'customer_id' => $customer_id,
                    'add_date' => $add_date,
                ];

                $this->Order_model->add_order($data);
                $startDate->modify('+1 day'); // Move to next day
            }

            $this->session->set_flashdata('success', 'Daily subscribed orders added successfully.');
        } else {
            // Single entry if not daily
            $data = [
                'order_date' => $order_date,
                'subscribe' => $subscribe,
                'product_id' => $product_id,
                'qty' => $qty,
                'price' => $price,
                'amount' => $amount,
                'customer_id' => $customer_id,
                'add_date' => $add_date,
            ];

            $this->Order_model->add_order($data);
            $this->session->set_flashdata('success', 'Order added successfully.');
        }

        redirect('order');
    } else {
        $this->load->view('add');
    }
}



       // function report_data()
    // {
    //     print_r("123");
    //     die();
    //     exit();
    //     $formatInput = 'd M, Y';
    //     $formatOutput = 'Y-m-d';
    //     $from_date = DateTime::createFromFormat($formatInput, $this->input->post('from_date'))->format($formatOutput)." 00:00:00";
    //     $to_date = DateTime::createFromFormat($formatInput, $this->input->post('to_date'))->format($formatOutput)." 23:59:59";
    //     $apply_between_query = 'pay_date_time BETWEEN ("'. $from_date . '") AND ("'. $to_date .'")';


    //     // $this->db->where('pay_modal', "OB");
    //     // $this->db->where('pay_dentist_id', $dentist_id);
    //     // $this->db->delete(TBL_PAYMENT_MASTER); 
    //     // $prev_from_date = date("Y-m-d",strtotime ('-1 day' , strtotime ("2022-01-01")))." 00:00:00";
    //     // $prev_to_date = date("Y-m-d",strtotime ('-1 day' , strtotime ($from_date)))." 23:59:59";
    //     // $prev_apply_between_query = 'pay_date_time BETWEEN ("'. $prev_from_date . '") AND ("'. $prev_to_date .'")';
  
    //     // $sql_pay_prev_data = "SELECT * FROM ". TBL_PAYMENT_MASTER ." WHERE ($prev_apply_between_query AND pay_dentist_id='$prev_dentist_id') OR ($prev_apply_between_query AND pay_dentist_id='$prev_dentist_id' AND d_t_m='D') OR ($prev_apply_between_query AND deposite_to_ac='$prev_dentist_id' AND c_t_m='D') GROUP BY pay_dentist_id";  
    //     // $res_pay_prev_data = $this->db->query($sql_pay_prev_data); 
    //     // if($res_pay_prev_data->num_rows() > 0)
    //     // {
    //     //     foreach($res_pay_prev_data->result_array() as $pay_prev_data)
    //     //     {   
    //     //         $this->db->select_sum('pay_amount');
    //     //         $this->db->from(TBL_PAYMENT_MASTER);
    //     //         $this->db->where('pay_dentist_id', $prev_dentist_id); 
    //     //         $this->db->where('pay_modal', "CB"); 
    //     //         $this->db->where('pay_date_time >=', $prev_from_date);
    //     //         $this->db->where('pay_date_time <=', $prev_to_date);
    //     //         $prevob_query = $this->db->get(); 
    //     //         $prev_ob_balance = number_format((float)($prevob_query->row()->pay_amount), 2, '.', '');

    //     //         $this->db->select_sum('pay_amount');
    //     //         $this->db->from(TBL_PAYMENT_MASTER);
    //     //         $this->db->where('pay_dentist_id', $prev_dentist_id); 
    //     //         $this->db->where('pay_modal', "Inv"); 
    //     //         $this->db->where('pay_date_time >=', $prev_from_date);
    //     //         $this->db->where('pay_date_time <=', $prev_to_date);
    //     //         $prev_debit_query1 = $this->db->get(); 
    //     //         $prev_debit_balance1 = number_format((float)($prev_debit_query1->row()->pay_amount), 2, '.', '');

    //     //         $this->db->select_sum('pay_amount');
    //     //         $this->db->from(TBL_PAYMENT_MASTER);
    //     //         $this->db->where('pay_dentist_id', $prev_dentist_id); 
    //     //         $this->db->where('pay_modal', "JV"); 
    //     //         $this->db->where('d_t_m', "D"); 
    //     //         $this->db->where('pay_date_time >=', $prev_from_date);
    //     //         $this->db->where('pay_date_time <=', $prev_to_date);
    //     //         $prev_debit_query2 = $this->db->get(); 
    //     //         $prev_debit_balance2 = number_format((float)($prev_debit_query2->row()->pay_amount), 2, '.', '');

    //     //         $prev_debit_balance = $prev_debit_balance1 + $prev_debit_balance2;

    //     //         $this->db->select_sum('pay_amount');
    //     //         $this->db->from(TBL_PAYMENT_MASTER);
    //     //         $this->db->where('pay_dentist_id', $prev_dentist_id); 
    //     //         $this->db->where('pay_modal', "Rec"); 
    //     //         $this->db->where('pay_date_time >=', $prev_from_date);
    //     //         $this->db->where('pay_date_time <=', $prev_to_date);
    //     //         $prev_credit_query1 = $this->db->get(); 
    //     //         $prev_credit_balance1 = number_format((float)($prev_credit_query1->row()->pay_amount), 2, '.', '');

    //     //         $this->db->select_sum('pay_amount');
    //     //         $this->db->from(TBL_PAYMENT_MASTER);
    //     //         $this->db->where('deposite_to_ac', $prev_dentist_id); 
    //     //         $this->db->where('pay_modal', "JV"); 
    //     //         $this->db->where('c_t_m', "D"); 
    //     //         $this->db->where('pay_date_time >=', $prev_from_date);
    //     //         $this->db->where('pay_date_time <=', $prev_to_date);
    //     //         $prev_credit_query2 = $this->db->get(); 
    //     //         $prev_credit_balance2 = number_format((float)($prev_credit_query2->row()->pay_amount), 2, '.', '');

    //     //         $prev_credit_balance = $prev_credit_balance1 + $prev_credit_balance2;

    //     //         $pay_ac_type = $this->db->query("SELECT * FROM ". TBL_PAYMENT_MASTER ." WHERE pay_dentist_id='$prev_dentist_id' and pay_modal='CB'")->row()->pay_ac_type;
    //     //         if($pay_ac_type == "Debit")
    //     //         { 
    //     //             $prev_open_bal_type = " Dr.";
    //     //             $prev_open_bal = number_format((float)($prev_ob_balance + $prev_debit_balance), 2, '.', '');
    //     //         } 
    //     //         else if($pay_ac_type == "Credit")
    //     //         {
    //     //             $prev_open_bal_type = " Cr.";
    //     //             $prev_open_bal = number_format((float)($prev_ob_balance + $prev_credit_balance), 2, '.', '');
    //     //         }
    //     //         else
    //     //         {
    //     //             $prev_open_bal_type = " Dr.";
    //     //             $prev_open_bal = number_format((float)($prev_ob_balance + $prev_debit_balance), 2, '.', '');
    //     //         }


    //     //         if($prev_open_bal > $prev_credit_balance)
    //     //         {
    //     //             $prev_closing_balance = number_format((float)($prev_open_bal - $prev_credit_balance), 2, '.', '');
    //     //             $prev_closing_bal_type = "Debit";
    //     //         } 
    //     //         else if($prev_open_bal < $prev_credit_balance)
    //     //         {
    //     //             $prev_closing_balance = number_format((float)($prev_credit_balance - $prev_open_bal), 2, '.', '');
    //     //             $prev_closing_bal_type = "Credit";
    //     //         }
    //     //         else
    //     //         {
    //     //             $prev_closing_balance = number_format((float)($prev_open_bal - $prev_credit_balance), 2, '.', '');
    //     //             $prev_closing_bal_type = "Debit";
    //     //         }
                
    //     //         if($prev_open_bal > 0 OR $prev_debit_balance > 0 OR $prev_credit_balance > 0)
    //     //         {
    //     //             $prev_bal_data = array(
    //     //                 'f_year' => "2021-2022",  
    //     //                 'pay_modal' => "OB",  
    //     //                 'pay_no' => "2021-2022",  
    //     //                 'pay_date_time' => $from_date,  
    //     //                 'pay_ac_type' => $prev_closing_bal_type,
    //     //                 'pay_dentist_id' => $prev_dentist_id,  
    //     //                 'pay_amount' => $prev_closing_balance,  
    //     //                 'add_uid' => $this->session->userdata('user_id'),
    //     //                 'add_date' => date("Y-m-d H:i:s"),
    //     //                 'date' => date("Y-m-d"),
    //     //                 'time' => date("H:i:s"),  
    //     //             ); 
    //     //             $this->db->insert('sales_payment_details', $prev_bal_data);  
    //     //         }
    //     //     }
    //     // }

    //     // $this->db->select("d.dm_id, d.dm_prefix, d.dm_name, d.dm_ob, d.dm_bal_type");
    //     // $this->db->where('d.dm_id', $dentist_id);  
    //     // $query = $this->db->get(TBL_DENTIST . ' d');
    //     // $d_data = ($query->num_rows() > 0)?$query->result_array():FALSE; 
    //     // $client_name = $d_data[0]["dm_prefix"]." ".$d_data[0]["dm_name"];
    //     // $dm_ob = $d_data[0]["dm_ob"];

    //     // $this->db->select_sum('pay_amount');
    //     // $this->db->from(TBL_PAYMENT_MASTER);
    //     // $this->db->where('pay_dentist_id', $dentist_id); 
    //     // $this->db->where('pay_modal', "OB"); 
    //     // $this->db->where('pay_date_time >=', $from_date);
    //     // $this->db->where('pay_date_time <=', $to_date);
    //     // $ob_query = $this->db->get(); 
    //     // $opening_balance = $ob_query->row()->pay_amount;

    //     // $this->db->select("p.*");
    //     // $this->db->where('p.pay_modal', "OB");  
    //     // $this->db->where('p.pay_dentist_id', $dentist_id);  
    //     // $p_query = $this->db->get(TBL_PAYMENT_MASTER . ' p');
    //     // $p_data = ($p_query->num_rows() > 0)?$p_query->result_array():FALSE; 
    //     // $bal_type = $p_data[0]["pay_ac_type"];

    //     // $html = '';
    //     // $html .= '<input type="button" class="btn btn-secondary " value="Print Statement" onclick="print_function()" style="float:right;"/>
    //     //             <table width="100%" style="vertical-align:middle" id="get_report_data" class="">'; 
    //     // $html .= '<thead>
    //     //                 <tr>
    //     //                     <th colspan="4" style="text-align:left;">
    //     //                         <img src="assets/images/aesthetic-dental-solution.png" style="vertical-align: middle; height:60px;">
    //     //                     </th>
    //     //                     <th colspan="2" style="vertical-align: bottom; text-align:right;"><h4>Account Statement</h4></th>
    //     //                 </tr>
    //     //                 <tr>
    //     //                     <th colspan="3" style="text-align:left;"><b>' . $client_name . '</b></th>
    //     //                     <th colspan="3" style="text-align:right;"><b>From :</b> ' . date("d-m-Y", strtotime($from_date)) . ' &nbsp;&nbsp;&nbsp;<b>To :</b> ' . date("d-m-Y", strtotime($to_date)) . '</th>
    //     //                 </tr>
    //     //                 <tr>
    //     //                     <th>Date</th>
    //     //                     <th>Transaction</th>
    //     //                     <th>Description</th>
    //     //                     <th>Debit</th>
    //     //                     <th>Credit</th>
    //     //                     <th>Balance</th>
    //     //                 </tr>
    //     //             </thead>'; 
    //     // $html .=    '<tbody>';
        
    //     // $debit_opening_balance = 0;
    //     // $credit_opening_balance = 0;
    //     // if($bal_type == "Debit") 
    //     // {
    //     //     $debit_opening_balance = $opening_balance;
    //     //     $html .= '<tr>
    //     //                     <td>' .date("d-m-Y", strtotime($from_date)). '</td>
    //     //                     <td>Opening Balance</td> 
    //     //                     <td></td>
    //     //                     <td>' . number_format((float)($opening_balance), 2, '.', '') . ' </td>
    //     //                     <td>0.00</td>
    //     //                     <td>' . number_format((float)($opening_balance), 2, '.', '') . ' Dr.</td>
    //     //                 </tr>';
    //     // }
    //     // else if($bal_type == "Credit") 
    //     // {
    //     //     $credit_opening_balance = $opening_balance;
    //     //     $html .= '<tr>
    //     //                     <td>' .date("d-m-Y", strtotime($from_date)). '</td>
    //     //                     <td>Opening Balance</td> 
    //     //                     <td></td>
    //     //                     <td>0.00</td>
    //     //                     <td>' . number_format((float)($opening_balance), 2, '.', '') . ' </td>
    //     //                     <td>' . number_format((float)($opening_balance), 2, '.', '') . ' Cr.</td>
    //     //                 </tr>';
    //     // }
    //     // else
    //     // {
    //     //     $debit_opening_balance = $opening_balance;
    //     //     $html .= '<tr>
    //     //                     <td>' .date("d-m-Y", strtotime($from_date)). '</td>
    //     //                     <td>Opening Balance</td> 
    //     //                     <td></td>
    //     //                     <td>' . number_format((float)($opening_balance), 2, '.', '') . ' </td>
    //     //                     <td>0.00</td>
    //     //                     <td>' . number_format((float)($opening_balance), 2, '.', '') . ' Dr.</td>
    //     //                 </tr>';
    //     // } 

    //     // $total_debit_amount = 0;
    //     // $total_credit_amount = 0;
    //     // $sql_pay_data = "SELECT * FROM ". TBL_PAYMENT_MASTER ." WHERE ($apply_between_query AND pay_dentist_id='$prev_dentist_id' AND pay_modal!='OB') OR ($apply_between_query AND pay_dentist_id='$prev_dentist_id' AND d_t_m='D') OR ($apply_between_query AND deposite_to_ac='$prev_dentist_id' AND c_t_m='D') ORDER BY pay_date_time asc";

    //     // $res_pay_data = $this->db->query($sql_pay_data);
    //     // if($res_pay_data->num_rows() > 0)
    //     // {
    //     //     foreach($res_pay_data->result_array() as $pay_data)
    //     //     {   
    //     //         if(($pay_data['pay_ac_type'] == "Debit" && $pay_data['pay_modal'] == "Inv") OR ($pay_data['pay_ac_type'] == "Debit" && $pay_data['pay_modal'] == "JV")) 
    //     //         { 
                    
    //     //             $pay_id = $pay_data['pay_id'];
    //     //             $date_between_query = 'pay_date_time BETWEEN ("'. $from_date . '") AND ("'. $pay_data['pay_date_time'] .'")';
    //     //             $d_debit_amount = 0; $d_credit_amount = 0; $balance = 0;
                    
    //     //             $sql_debit_data = "SELECT * FROM ". TBL_PAYMENT_MASTER ." WHERE  ($date_between_query and pay_ac_type='Debit' and pay_dentist_id='$dentist_id') OR ($date_between_query and pay_ac_type='Debit' and deposite_to_ac='$dentist_id')";  
    //     //             $res_debit_data = $this->db->query($sql_debit_data);  
    //     //             foreach($res_debit_data->result_array() as $debit_data)
    //     //             { 
    //     //                 $d_debit_amount += $debit_data['pay_amount'];
    //     //             }

    //     //             $sql_credit_data = "SELECT * FROM ". TBL_PAYMENT_MASTER ." WHERE pay_dentist_id='$dentist_id' and $date_between_query  and pay_ac_type='Credit'"; 
    //     //             $res_credit_data = $this->db->query($sql_credit_data);  
    //     //             foreach($res_credit_data->result_array() as $credit_data)
    //     //             { 
    //     //                 $d_credit_amount += $credit_data['pay_amount'];
    //     //             }
    //     //             if($d_debit_amount > $d_credit_amount)
    //     //             {
    //     //                 $balance = number_format((float)($d_debit_amount - $d_credit_amount), 2, '.', '')." Dr.";

    //     //             }
    //     //             else if($d_credit_amount > $d_debit_amount)
    //     //             {
    //     //                 $balance = number_format((float)($d_credit_amount - $d_debit_amount), 2, '.', '')." Cr.";
    //     //             }
    //     //             else
    //     //             {
    //     //                 $balance = number_format((float)(0), 2, '.', '')." Dr.";
    //     //             }
    //     //             $pay_amount = number_format((float)($pay_data['pay_amount']), 2, '.', '');

    //     //             $html .= '<tr>
    //     //                     <td>' . date("d-m-Y", strtotime($pay_data['pay_date'])) . '</td>
    //     //                     <td>' . $pay_data['pay_modal'] . '-'.$pay_data['pay_no'].'</td>  
    //     //                     <td>' . $pay_data['ref_description'] . ' </td>
    //     //                     <td>' . $pay_amount . ' </td>
    //     //                     <td>0.00</td>
    //     //                     <td>' . $balance . '</td>
    //     //                 </tr>';

    //     //             $total_debit_amount += $pay_amount;
    //     //         } 
    //     //         else if(($pay_data['pay_ac_type'] == "Credit" && $pay_data['pay_modal'] == "Rec") OR ($pay_data['pay_ac_type'] == "Credit" && $pay_data['pay_modal'] == "JV"))
    //     //         {
    //     //             $date_between_query = 'pay_date_time BETWEEN ("'. $from_date . '") AND ("'. $pay_data['pay_date_time'] .'")';
    //     //             $d_debit_amount = 0;
    //     //             $d_credit_amount = 0;
    //     //             $balance = 0;
                    
    //     //             $sql_debit_data = "SELECT * FROM ". TBL_PAYMENT_MASTER ." WHERE  ($date_between_query and pay_ac_type='Debit' and pay_dentist_id='$dentist_id') OR ($date_between_query and pay_ac_type='Debit' and deposite_to_ac='$dentist_id')"; 
    //     //             $res_debit_data = $this->db->query($sql_debit_data);  
    //     //             foreach($res_debit_data->result_array() as $debit_data)
    //     //             { 
    //     //                 $d_debit_amount += $debit_data['pay_amount'];
    //     //             }

    //     //             $sql_credit_data = "SELECT * FROM ". TBL_PAYMENT_MASTER ." WHERE pay_dentist_id='$dentist_id' and $date_between_query  and pay_ac_type='Credit'"; 
    //     //             $res_credit_data = $this->db->query($sql_credit_data);  
    //     //             foreach($res_credit_data->result_array() as $credit_data)
    //     //             { 
    //     //                 $d_credit_amount += $credit_data['pay_amount'];
    //     //             }
    //     //             if($d_debit_amount > $d_credit_amount)
    //     //             {
    //     //                 $balance = number_format((float)($d_debit_amount - $d_credit_amount), 2, '.', '')." Dr.";

    //     //             }
    //     //             else if($d_credit_amount > $d_debit_amount)
    //     //             {
    //     //                 $balance = number_format((float)($d_credit_amount - $d_debit_amount), 2, '.', '')." Cr.";
    //     //             }
    //     //             else
    //     //             {
    //     //                 $balance = number_format((float)(0), 2, '.', '')." Dr.";
    //     //             }
    //     //             $pay_amount = number_format((float)($pay_data['pay_amount']), 2, '.', ''); 
    //     //             $html .= '<tr>
    //     //                     <td>' . date("d-m-Y", strtotime($pay_data['pay_date'])) . '</td>
    //     //                     <td>' . $pay_data['pay_modal'] . '-'.$pay_data['pay_no'].'</td> 
    //     //                     <td>' . $pay_data['ref_description'] . ' </td>
    //     //                     <td>0.00</td>
    //     //                     <td>' . $pay_amount . ' </td>
    //     //                     <td>' . $balance . '</td>
    //     //                 </tr>';
    //     //             $total_credit_amount += $pay_amount;
    //     //         }
    //     //         else { } 
    //     //     }
    //     // }    
    //     // $html .=    '</tbody>';

    //     // $sub_total_debit = number_format((float)($total_debit_amount + $debit_opening_balance), 2, '.', '');
    //     // $sub_total_credit = number_format((float)($total_credit_amount + $credit_opening_balance), 2, '.', '');
    //     // if($sub_total_debit > $sub_total_credit)
    //     // {
    //     //     $closing_debit_balance = "";
    //     //     $closing_credit_balance = number_format((float)($sub_total_debit - $sub_total_credit), 2, '.', '');
    //     //     $final_debit_total = number_format((float)($sub_total_debit + $closing_debit_balance), 2, '.', '');    
    //     //     $final_credit_total = number_format((float)($sub_total_credit + $closing_credit_balance), 2, '.', '');    
    //     // }
    //     // else
    //     // {
    //     //     $closing_credit_balance = "";
    //     //     $closing_debit_balance = number_format((float)($sub_total_credit - $sub_total_debit), 2, '.', '');
    //     //     $final_debit_total = number_format((float)($sub_total_debit + $closing_debit_balance), 2, '.', '');    
    //     //     $final_credit_total = number_format((float)($sub_total_credit + $closing_credit_balance), 2, '.', '');
    //     // }
        

    //     // $html .=    '<tfoot>
    //     //                  <tr>
    //     //                     <td colspan="3" style="text-align:right; ">Sub Total</td>
    //     //                     <td>'. $sub_total_debit .'</td>
    //     //                     <td>'. $sub_total_credit .'</td> 
    //     //                     <td></td>
    //     //                 </tr>
    //     //                 <tr>
    //     //                     <td colspan="3" style="text-align:right; ">Closing</td>
    //     //                     <td>'. $closing_debit_balance .'</td> 
    //     //                     <td>'. $closing_credit_balance .'</td>  
    //     //                      <td></td>
    //     //                 </tr>
    //     //                 <tr>
    //     //                     <td colspan="3" style="text-align:right; ">Total</td>
    //     //                     <td>'. $final_debit_total .'</td> 
    //     //                     <td>'. $final_credit_total .'</td> 
    //     //                     <td></td>
    //     //                 </tr>';
    //     // if($closing_credit_balance > 0)
    //     // {
    //     //     $qr_data  = 'upi://pay?pa=10365462@cbin&pn=Aesthetic Dental Solution&am='.$closing_credit_balance.'&cu=INR';    
    //     // }
    //     // else
    //     // {
    //     //     $qr_data  = 'upi://pay?pa=10365462@cbin&pn=Aesthetic Dental Solution&am=&cu=INR';
    //     // }
        
    //     // // QR Code Generate Start
    //     // $qrCode = new QrCode($qr_data);
    //     // $qrCode->setSize(250);

    //     // // Set advanced options
    //     // $qrCode->setWriterByName('png');
    //     // $qrCode->setMargin(20);
    //     // $qrCode->setEncoding('UTF-8');
    //     // $qrCode->setErrorCorrectionLevel(ErrorCorrectionLevel::HIGH);
    //     // $qrCode->setForegroundColor(['r' => 0, 'g' => 0, 'b' => 0, 'a' => 0]);
    //     // $qrCode->setBackgroundColor(['r' => 255, 'g' => 255, 'b' => 255, 'a' => 0]);
    //     // $qrCode->setLogoPath('assets/images/qr-back-logo.png');
    //     // $qrCode->setLogoWidth(80);
    //     // $qrCode->setValidateResult(false);

    //     // // Save it to a file
    //     // $qr_amount = sha1($dentist_id.time()).'.png';
    //     // $qr_img = $qrCode->writeFile('assets/QR/Payments/'.$qr_amount);

    //     // // print_r($qr_img);
    //     // // die();
    //     // // exit();
    //     // $qr_amount_img = '<img src="assets/QR/Payments/'.$qr_amount.'" style="height:120px;">';
    //     // // QR Code Generate End                        

    //     // $html  .=   '<tr>
    //     //                     <td colspan="2" style="text-align:left; ">
    //     //                         <b>Bank Details :</b><br/>
    //     //                         <div><b>Bank<b/><b> : <b/> <span> Central Bank of India</span><br/>
    //     //                         <b>A/C No.<b/><b> : <b/> <span> 3623109158</span><br/>
    //     //                         <b>IFS Code<b/><b> : <b/> <span> CBIN0280571</span><br/>
    //     //                         <b>Branch<b/><b> : <b/> <span> Rajkot Main</span></div>
    //     //                     </td>
    //     //                     <td style="text-align:left; ">
    //     //                         <b>PAY HERE :</b><br/>
    //     //                         '. $qr_amount_img .'
    //     //                     </td>
    //     //                     <td colspan="3"></td>
    //     //             </tr>
    //     //             </tfoot>
    //     //         </table>';

    //     // $response = array("status" => "ok", "id" => "1", "message" => "", 'html' => $html);
    //     // echo json_encode($response);
    //     // die;
    // }
 
}

