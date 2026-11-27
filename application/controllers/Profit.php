<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Profit extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('validated')) {
            redirect('login');
        }
        $this->load->helper('url');
        $this->load->model('Profit_Model', 'profit');
        // Q12 - Profit: Date, Income, Expense I, Expense II, Profit - View: Administrator (all system-filled).
        if (!rule_can_view('Administrator')) {
            show_error('You are not allowed to open Profit.', 403, 'Access denied');
        }
    }

    public function index() {
        $data["extra_js"] = ["profit"];
        $data['controller'] = base_url('profit');
        $data['page_title'] = "Profit - Q Circle";
        $data['heading'] = "Profit";
        $data['main_content'] = 'Masters/profit';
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

        $incomeList = $this->profit->get_list(0, -1, $search_value, $start_date, $end_date);
        $expense1List = $this->profit->get_expense1_list(0, -1, $search_value, $start_date, $end_date);
        $expense2List = $this->profit->get_expense2_list(0, -1, $search_value, $start_date, $end_date);

        // Step 1: Merge all data date-wise
        $merged = [];

        foreach ($incomeList as $row) 
        {
            $date = $row->date;
            if (!isset($merged[$date])) 
            {
                $merged[$date] = ['income' => 0, 'expense1' => 0, 'expense2' => 0];
            }
            $merged[$date]['income'] += floatval($row->im_pa_amount ?? 0);
        }

        foreach ($expense1List as $row) 
        {
            $date = $row->date;
            if (!isset($merged[$date])) 
            {
                $merged[$date] = ['income' => 0, 'expense1' => 0, 'expense2' => 0];
            }
            $merged[$date]['expense1'] += floatval($row->em1_amount ?? 0);
        }

        foreach ($expense2List as $row) 
        {
            $date = $row->date;
            if (!isset($merged[$date])) 
            {
                $merged[$date] = ['income' => 0, 'expense1' => 0, 'expense2' => 0];
            }
            $merged[$date]['expense2'] += floatval($row->em2_amount ?? 0);
        }

        // Step 2: Sort by date descending
        ksort($merged);

        // Step 3: Prepare DataTables output
        $data = [];
        $total_income = 0;
        $total_expense1 = 0;
        $total_expense2 = 0;

        foreach ($merged as $date => $values) 
        {
            $income = $values['income'];
            $expense1 = $values['expense1'];
            $expense2 = $values['expense2'];
            $profit = $income - $expense1 - $expense2;

            $total_income += $income;
            $total_expense1 += $expense1;
            $total_expense2 += $expense2;

            $data[] = [
                date('d-m-Y', strtotime($date)),
                formatValue($income),
                formatValue($expense1),
                formatValue($expense2),
                formatValue($profit),
            ];
        }

        $total_profit = $total_income - $total_expense1 - $total_expense2;

        $data[] = [
            '<strong>Total</strong>',
            '<strong>' . formatValue($total_income) . '</strong>',
            '<strong>' . formatValue($total_expense1) . '</strong>',
            '<strong>' . formatValue($total_expense2) . '</strong>',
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