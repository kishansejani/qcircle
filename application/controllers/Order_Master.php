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

    // QB1 - Order: Edit "All" = the user who placed the order (the Administrator may edit any).
    private function can_edit_order($order)
    {
        if(!$order) return FALSE;
        if(is_admin_user()) return rule_can_change('All');
        return rule_can_change('All') && (int) $order->add_uid === (int) $this->session->userdata('user_id');
    }

    // One list row of an order, keyed like the filter list (QB1 - Order).
    private function order_cells($category, $date)
    {
        $cells = array();
        $cells['hash'] = $date;
        $cells['name'] = html_escape($category->s_name);
        $cells['identification'] = html_escape($category->s_code);
        $cells['product'] = html_escape($category->p_name);
        $cells['quantity'] = html_escape($category->o_p_qty);
        $cells['rate'] = html_escape($category->o_p_price);
        $cells['amount'] = html_escape($category->o_p_amount);
        $cells['subscribe'] = html_escape($category->o_p_subscribe);

        // Accept: Add User, Edit All (the user who placed the order; the Administrator any), View All.
        if($category->o_p_accept == 'Yes') {
            $cells['accept'] = '<div class="  disable_div">
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->o_id.'" switch="bool" checked />
                    <label for="square-switch1'.$category->o_id.'" data-on-label="Yes"></label></div>
            </div>';
        } elseif($this->can_edit_order($category)) {
            $cells['accept'] = '<div class="  enable_div ">
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->o_id.'" switch="bool" onclick="o_p_accept_yes('."'".$category->o_id."'".')"/>
                    <label for="square-switch1'.$category->o_id.'" data-off-label="No"></label>
                </div>
            </div>';
        } else {
            $cells['accept'] = '<div class="  disable_div ">
                <div class="square-switch">
                    <input type="checkbox" id="square-switch1'.$category->o_id.'" switch="bool" />
                    <label for="square-switch1'.$category->o_id.'" data-off-label="No"></label>
                </div>
            </div>';
        }

        // Feedback: View Administrator.
        if(rule_can_view('Administrator'))
        {
            $cells['feedback'] = html_escape($category->o_p_feedback);
        }

        // Action: Edit Product / Quantity / Subscribe (All = own order, Administrator any); Delete: Administrator.
        $action = '';
        if($this->can_edit_order($category))
        {
            $action .= '<a href="javascript:void(0);" onclick="edit_data('."'".$category->o_id."'".')" class="edit_btn"><i class="bx bx-edit"></i></a> ';
        }
        if(rule_can_change('Administrator'))
        {
            $action .= '<a class="delete_btn" data-id="'.$category->o_id.'"><i class="bx bx-trash"></i></a>';
        }
        $cells['action'] = $action;
        return $cells;
    }

public function ajax_list()
{
    $list = $this->category->get_datatables();
    $data = array();

    foreach ($list as $category) {
        // Check if Daily Subscription
        if ($category->o_p_subscribe == 'Daily') {
            $start_date = new DateTime($category->add_date);
            $end_date = new DateTime($start_date->format('Y-m-t')); // Last day of month

            while ($start_date <= $end_date) {
                $data[] = array_values($this->order_cells($category, $start_date->format("d-m-Y")));
                $start_date->modify('+1 day');
            }

        } else {
            // For non-daily rows, show normal
            $data[] = array_values($this->order_cells($category, date("d-m-Y", strtotime($category->add_date))));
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


    // Accept: the user who placed the order (Add User / Edit All), the Administrator any (QB1 - Order).
    public function o_p_accept($id)
    {
        $order = $this->category->get_order((int) $id);
        if(!$this->can_edit_order($order))
        {
            deny_json('You can only accept your own order.');
        }
        $user_id = $this->session->userdata('user_id');
        $this->db->where('o_id', (int) $id)->update(TBL_AGRI_ORDER, array('o_p_accept' => 'Yes', 'update_uid' => $user_id));
        $response = array("status" => "ok", "o_id" => (int) $id, "message" => "Data Add Successfully.");
        echo json_encode($response);
        die;
    }

    // Lock (Application - Lock): all data must be pinned. Refuse an order without Quantity or Subscribe (Product is checked by the caller).
    private function _require_order_fields()
    {
        $missing = array();
        $o_p_qty = trim((string) $this->input->post('o_p_qty'));
        if($o_p_qty === '' || !is_numeric($o_p_qty) || (float) $o_p_qty <= 0)
        {
            $missing[] = 'Quantity';
        }
        $subscribe_options = array('No', 'Daily', 'Weekly', 'Monthly', 'Quarterly', 'Semiannually', 'Annually');
        if(!in_array((string) $this->input->post('o_p_subscribe'), $subscribe_options, TRUE))
        {
            $missing[] = 'Subscribe';
        }
        if($missing)
        {
            deny_json('Please fill all fields: ' . implode(', ', $missing) . '.');
        }
    }

    public function ajax_add()
    {
        date_default_timezone_set('Asia/Calcutta');

        // QB1 - Order: Product / Quantity / Subscribe by the user (Add User); Unit, Rate, Amount from the Product (Application).
        if(!rule_can_change('User'))
        {
            deny_json('You are not allowed to place an order.');
        }
        $product = $this->category->get_product_data((int) $this->input->post('o_p_id'));
        if(!$product)
        {
            deny_json('Select a product.');
        }
        $this->_require_order_fields();
        $o_p_qty = $this->input->post('o_p_qty');
        // Lock (client answers): no order when the credit balance is 0; quantity not more than the available quantity.
        if(!is_admin_user() && credit_balance($this->session->userdata('user_id')) <= 0) // the Administrator is not a customer
        {
            deny_json('Order cannot be placed: your credit balance is 0.');
        }
        $this->_check_available($product->p_id, $o_p_qty, 0);
        $o_p_amount = round((float) $o_p_qty * (float) $product->p_price, 2);

        $data = array(
            'o_p_id' => $product->p_id,
            'o_p_qty' => $o_p_qty,
            'o_p_price' => $product->p_price,
            'o_p_gst' => $product->p_gst,
            'o_p_amount' => $o_p_amount,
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
            'im_p_id' => $product->p_id,
            'im_pa_qty' => $o_p_qty,
            'im_pa_rate' => $product->p_price,
            'im_pa_gst' => $product->p_gst,
            'im_pa_amount' => $o_p_amount,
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

    // Feedback: Add User / Edit All = the user who placed the order (the Administrator any) (QB1 - Order).
    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        $o_id = (int) $this->input->post('o_id');
        if(!$this->can_edit_order($this->category->get_order($o_id)))
        {
            deny_json('You can only give feedback on your own order.');
        }
        // Lock: all data must be pinned - a feedback save needs a rating.
        if(trim((string) $this->input->post('o_p_feedback')) === '')
        {
            deny_json('Please give a rating before saving the feedback.');
        }
        $data = array(
            'o_p_feedback' => $this->input->post('o_p_feedback'),
            'o_p_feedback_date_time' => date("Y-m-d H:i:s"),
        );
        $this->category->update(array('o_id' => $o_id), $data);
        $response = array("status" => "ok", "heading" => "Update", "message" => "Feedback Update Successfully.");

        echo json_encode($response);
        die;
    }

    // Product / Quantity / Subscribe of one order for the Edit form (QB1 - Order: Edit All = own order, Administrator any).
    public function ajax_edit($id)
    {
        $order = $this->category->get_order((int) $id);
        if(!$this->can_edit_order($order))
        {
            deny_json('You can only edit your own order.');
        }
        echo json_encode(array(
            'o_id' => $order->o_id,
            'o_p_id' => $order->o_p_id,
            'o_p_qty' => $order->o_p_qty,
            'o_p_subscribe' => $order->o_p_subscribe,
        ));
    }

    // Edit Product / Quantity / Subscribe; Date stays, Unit / Rate / Amount come from the Product (Application) (QB1 - Order).
    public function ajax_update_order()
    {
        date_default_timezone_set('Asia/Calcutta');
        $o_id = (int) $this->input->post('o_id');
        $order = $this->category->get_order($o_id);
        if(!$this->can_edit_order($order))
        {
            deny_json('You can only edit your own order.');
        }
        $product = $this->category->get_product_data((int) $this->input->post('o_p_id'));
        if(!$product)
        {
            deny_json('Select a product.');
        }
        $this->_require_order_fields();
        $o_p_qty = $this->input->post('o_p_qty');
        // Lock (client answer): quantity not more than the available quantity (this order's own quantity is given back first).
        $this->_check_available($product->p_id, $o_p_qty, ((int) $order->o_p_id === (int) $product->p_id) ? $order->o_p_qty : 0);
        $o_p_amount = round((float) $o_p_qty * (float) $product->p_price, 2);
        $this->category->update(array('o_id' => $o_id), array(
            'o_p_id' => $product->p_id,
            'o_p_qty' => $o_p_qty,
            'o_p_price' => $product->p_price,
            'o_p_gst' => $product->p_gst,
            'o_p_amount' => $o_p_amount,
            'o_p_subscribe' => $this->input->post('o_p_subscribe'),
            'update_uid' => $this->session->userdata('user_id'),
            'update_date' => date("Y-m-d H:i:s"),
        ));
        // Keep the Income row added with the order in step.
        $this->db->where('im_vertical_short_code', "OD")->where('im_unique_id', $o_id)->update(TBL_INCOME, array(
            'im_p_id' => $product->p_id,
            'im_pa_qty' => $o_p_qty,
            'im_pa_rate' => $product->p_price,
            'im_pa_gst' => $product->p_gst,
            'im_pa_amount' => $o_p_amount,
        ));
        $response = array("status" => "ok", "heading" => "Update", "message" => "Data Update Successfully.");
        echo json_encode($response);
        die;
    }


    public function get_data($id)
    {
        $data['t_data'] = $this->category->get_product_data($id);
        $data['p_unit'] =  $data['t_data']->p_unit;
        $data['p_price'] =  $data['t_data']->p_price;
        $data['p_gst'] =  $data['t_data']->p_gst;
        $data['available'] = max(0, inventory_available($id)); // Lock: available quantity shown in the form
        unset($data['t_data']);
        echo json_encode($data);
    }

    // Lock (client answer): refuses a quantity above the Inventory I balance ($own = quantity this order already holds).
    private function _check_available($p_id, $qty, $own)
    {
        $available = inventory_available($p_id) + (float) $own;
        if((float) $qty > $available)
        {
            deny_json('Quantity cannot be more than the available quantity (' . max(0, $available) . ').');
        }
    }

    // Delete: Administrator (QB1 - Order).
    public function ajax_delete($id)
    {
        if(!rule_can_change('Administrator'))
        {
            deny_json('Only the Administrator can delete an order.');
        }
        $id = (int) $id;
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
                // Same cells and access rules as ajax_list (QB1 - Order).
                $singleListArray = $this->order_cells((object) $row, date("d-m-Y", strtotime($row['add_date'])));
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

