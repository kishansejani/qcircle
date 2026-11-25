<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Credit_Stmt extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
		$this->load->helper('url'); 
		$this->load->model('Credit_Stmt_Model');
        $this->load->model('Credit_Stmt_Model','credit_stmt'); 
	}
	
	public function index()
	{
        $this->load->helper('url');        
        $data["extra_js"] = array("credit-stmt");
        $data['controller'] = base_url('credit-stmt');
        $data['page_title'] = "Credit Statement - Q Circle";
        $data['heading'] = "Credit Statement";
        $data["stakeholder_array"] = $this->Common->doctor_array(1, 'array'); 
        $data['main_content'] = 'Masters/credit-stmt';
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

        $s_name = !empty($_POST['s_name']) ? $_POST['s_name'] : null;

        $incomeList = $this->credit_stmt->get_list(0, -1, $search_value, $start_date, $end_date, $s_name);
        $creditList = $this->credit_stmt->get_credit_list(0, -1, $search_value, $start_date, $end_date, $s_name);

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

            $merged[$table]['name'] = $row->s_name;
            $merged[$table]['identification'] = $row->s_code;
            $merged[$table]['product'] = $row->p_name;
            $merged[$table]['vertical'] = $row->v_name;
            $merged[$table]['debit'] = floatval($row->im_pa_amount ?? 0);
        }

        foreach ($creditList as $row) 
        {
            $table = $row->date.$row->time;
            if (!isset($merged[$table])) 
            {
                $merged[$table] = ['date' => "", 'vertical' => "", 'product' => "", 'credit' => 0, 'debit' => 0];
            }
            $merged[$table]['date'] = $row->date; 
            
            $merged[$table]['name'] = $row->s_name;
            $merged[$table]['identification'] = $row->s_code;
            $merged[$table]['product'] = "-";
            $merged[$table]['vertical'] = $row->v_name;
            $merged[$table]['credit'] = floatval($row->cm_amount ?? 0);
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
            $name = $values['name'];
            $identification = $values['identification'];
            $vertical = $values['vertical'];
            $product = $values['product'];
            $credit = $values['credit'];
            $debit = $values['debit']; 
            $balance = $credit - $debit;
            $new_balance += $balance;

            $total_income += $credit;
            $total_expense1 += $debit; 

            $user_id = $this->session->userdata('user_id'); 
            $u_type = $this->session->userdata('u_type'); 

            if($u_type == "Admin") 
            {
                $data[] = [
                    date('d-m-Y', strtotime($date)),
                    $name,
                    $identification,
                    $vertical,
                    $product,
                    formatValue($credit), 
                    formatValue($debit),
                    formatValue($new_balance),
                ];
            }
            else
            {
                $data[] = [
                    date('d-m-Y', strtotime($date)),
                    $vertical,
                    $product,
                    formatValue($credit), 
                    formatValue($debit),
                    formatValue($new_balance),
                ];
            }
        }

        $total_profit = $total_income - $total_expense1;

        $user_id = $this->session->userdata('user_id'); 
        $u_type = $this->session->userdata('u_type'); 

        if($u_type == "Admin") 
        {
            $data[] = [
                '',
                '',
                '',
                '',
                '<strong>Total</strong>',
                '<strong>' . formatValue($total_income) . '</strong>',
                '<strong>' . formatValue($total_expense1) . '</strong>', 
                '<strong>' . formatValue($total_profit) . '</strong>',
            ];
        }
        else
        {
            $data[] = [
                '',
                '',
                '<strong>Total</strong>',
                '<strong>' . formatValue($total_income) . '</strong>',
                '<strong>' . formatValue($total_expense1) . '</strong>', 
                '<strong>' . formatValue($total_profit) . '</strong>',
            ];
        }

        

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
