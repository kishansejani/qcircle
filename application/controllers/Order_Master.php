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
                $row[] = $category->p_name;  
                $row[] = $category->o_p_qty;     
                $row[] = $category->o_p_price;  
                $row[] = $category->o_p_amount;     
                $row[] = $category->o_p_subscribe;  

                // Accept Switch
                if($category->o_p_accept == 'Yes') {
                    $row[] = '<div class="  disable_div"> 
                        <div class="square-switch">
                            <input type="checkbox" id="square-switch1'.$category->o_id.'" switch="bool" checked onclick="o_p_accept_No('."'".$category->o_id."'".')"/>
                            <label for="square-switch1'.$category->o_id.'" data-on-label="Yes"></label></div>
                    </div>'; 
                } else {
                    $row[] = '<div class="  enable_div "> 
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
            $row[] = $category->p_name;  
            $row[] = $category->o_p_qty;     
            $row[] = $category->o_p_price;  
            $row[] = $category->o_p_amount;     
            $row[] = $category->o_p_subscribe;  

            if($category->o_p_accept == 'Yes') {
                $row[] = '<div class="  disable_div"> 
                    <div class="square-switch">
                        <input type="checkbox" id="square-switch1'.$category->o_id.'" switch="bool" checked onclick="o_p_accept_No('."'".$category->o_id."'".')"/>
                        <label for="square-switch1'.$category->o_id.'" data-on-label="Yes"></label></div>
                </div>'; 
            } else {
                $row[] = '<div class="  enable_div "> 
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
            'im_vertical_short_code' => "OD",              
            'im_p_id' => $this->input->post('o_p_id'),  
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
            'o_p_feedback' => $this->input->post('o_p_feedback'),
            'o_p_feedback_date_time' => date("Y-m-d H:i:s"),  
        );
        $this->category->update(array('o_id' => $this->input->post('o_id')), $data); 
        $response = array("status" => "ok", "heading" => "Update", "message" => "Feedback Update Successfully.");
         
        echo json_encode($response);
        die;        
    }


    public function get_data($id)
    { 
        $data['t_data'] = $this->category->get_product_data($id);  
        $data['p_unit'] =  $data['t_data']->p_unit;
        $data['p_price'] =  $data['t_data']->p_price; 
        $data['p_gst'] =  $data['t_data']->p_gst; 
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
                $singleListArray['product'] =  $row['p_name'];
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
        $this->db->select('t.*, sh.s_name, sh.s_code, s.p_name, s.p_unit, s.p_price');
        if (!empty($data['filter_name'])) {
            $this->db->like('Any', $data['filter_name']);
        }
        $this->db->from(TBL_AGRI_ORDER . ' t');
        $this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = t.add_uid', 'LEFT');
        $this->db->join(TBL_PRODUCTS . ' s', 's.p_id = t.o_p_id', 'LEFT');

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
 
}

