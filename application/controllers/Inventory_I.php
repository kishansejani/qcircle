<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory_I extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Inventory_I_Model');
        $this->load->model('Inventory_I_Model','inventory_i'); 
        // Q14 - Inventory I: every column is viewed by employees 5, 6, 7 (and the Administrator); nobody else opens it.
        if(!rule_can_view('5 - 6 - 7'))
        {
            show_error('You are not allowed to open Inventory I.', 403, 'Access denied');
        }
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("inventory-i");
        $data['controller'] = base_url('inventory-i');
        $data['page_title'] = "Inventory I - Q Circle";
        $data['heading'] = "Inventory I";
        $data["product_array"] = $this->Common->product_array(1, 'array'); 
        $data['main_content'] = 'Masters/inventory-i';
        $this->load->view('main_content', $data); 
	} 

	public function ajax_list() 
    {
        $start = $_POST['start'] ?? 0;
        $length = $_POST['length'] ?? 10;
        $search_value = $_POST['search']['value'] ?? '';

        date_default_timezone_set('Asia/Calcutta');
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';
     

        $default_start_date = '01 Jan, '.date('Y'); 
        $default_end_date = '31 Dec, '.date('Y'); 

        $new_start_date = !empty($_POST['from_date']) ? date('Y-m-d', strtotime($_POST['from_date'])) : null;

        if($new_start_date == "")
        { 
            $start_date = DateTime::createFromFormat($formatInput, $default_start_date)->format($formatOutput);
            $end_date = DateTime::createFromFormat($formatInput, $default_end_date)->format($formatOutput); 
        }
        else
        { 
            $start_date = DateTime::createFromFormat($formatInput, $_POST['from_date'])->format($formatOutput);
            $end_date = DateTime::createFromFormat($formatInput, $_POST['to_date'])->format($formatOutput);
        } 


        function formatValue($val) 
        {
            if ($val === null || $val === '' || $val == 0) return '-';
            return (intval($val) == floatval($val)) ? intval($val) : $val;
        }    

        $p_name = !empty($_POST['p_name']) ? $_POST['p_name'] : null;

        $incomeList = $this->inventory_i->get_list(0, -1, $search_value, $start_date, $end_date, $p_name);
        $expense1List = $this->inventory_i->get_expense1_list(0, -1, $search_value, $start_date, $end_date, $p_name);

        // Step 1: Merge all data date-wise
        $merged = [];

        foreach ($incomeList as $row) 
        {
            $table = $row->date.$row->time;
            if (!isset($merged[$table])) 
            {
                $merged[$table] = ['date' => "", 'vertical' => "", 'product' => "", 'credit' => 0, 'debit' => 0];
            }
            $merged[$table]['date'] = $row->date;
            
            $merged[$table]['product'] = $row->p_name;
            $merged[$table]['vertical'] = $row->v_name;
            $merged[$table]['debit'] = floatval($row->im_pa_qty ?? 0);
        }

        foreach ($expense1List as $row) 
        {
            $table = $row->date.$row->time;
            if (!isset($merged[$table])) 
            {
                $merged[$table] = ['date' => "", 'vertical' => "", 'product' => "", 'credit' => 0, 'debit' => 0];
            }
            $merged[$table]['date'] = $row->date; 

            $merged[$table]['product'] = $row->p_name;
            $merged[$table]['vertical'] = $row->v_name;
            $merged[$table]['credit'] = floatval($row->em1_qty ?? 0);
        }        

        // Step 2: Sort by date descending
        ksort($merged);

        // Step 3: Prepare DataTables output
        $data = [];
        $total_income = 0;
        $total_expense1 = 0; 
        $new_balance = 0; 

        foreach ($merged as $table => $values) 
        {
            $date = $values['date'];
            $vertical = $values['vertical'];
            $product = $values['product'];
            $credit = $values['credit'];
            $debit = $values['debit']; 
            $balance = $credit - $debit;
            $new_balance += $balance;

            $total_income += $debit;
            $total_expense1 += $credit; 

            $data[] = [
                date('d-m-Y', strtotime($date)),
                html_escape($vertical),
                html_escape($product),
                formatValue($credit), 
                formatValue($debit),
                formatValue($new_balance),
            ];
        }

        $total_profit = $total_expense1 - $total_income;

        $data[] = [
            '',
            '',
            '<strong>Total</strong>',
            '<strong>' . formatValue($total_expense1) . '</strong>', 
            '<strong>' . formatValue($total_income) . '</strong>',
            '<strong>' . formatValue($total_profit) . '</strong>',
        ];

        $pagedData = array_slice($data, $start, $length);

        $output = [
            "draw" => $_POST['draw'] ?? 1,
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $pagedData,
        ];

        echo json_encode($output);
    }    
	 
}
