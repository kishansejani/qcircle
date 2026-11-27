<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Personnel_Earning_II extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Personnel_Earning_II_Model');
        $this->load->model('Personnel_Earning_II_Model','category');
        // Q8 - Personnel Earning II: View - Personnel (Personnel column: Administrator); every field is Application (nobody edits).
        if(!rule_can_view('Personnel') && !rule_can_view('Administrator'))
        {
            show_error('You are not allowed to open Personnel Earning II.', 403, 'Access denied');
        }
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("personnel-earning-ii");
        $data['controller'] = base_url('personnel-earning-ii');
        $data['page_title'] = "Personnel Earning II - Q Circle";
        $data['heading'] = "Personnel Earning II";
        $data["stakeholder_array"] = $this->Common->personnel_array(1, 'array'); 
        $data["vertical_array"] = $this->Common->personnel_vertical_array(1, 'array'); 
        $data['main_content'] = 'Masters/personnel-earning-ii';
        $this->load->view('main_content', $data); 
    } 

    public function ajax_list()
    {
        // Old list, not used by the page; it shows the Personnel column (Q8 - View: Administrator).
        if(!rule_can_view('Administrator'))
        {
            deny_json('Not allowed.');
        }
        $user_id = $this->session->userdata('user_id'); 
        $u_type = $this->session->userdata('u_type'); 

        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
             
                $sql_services = "select * from stakeholder where s_type='Personnel' order by s_name asc"; 
                $res_services = $this->db->query($sql_services);
                if($res_services->num_rows() > 0)
                {
                    foreach ($res_services->result_array() as $services_data)
                    {    
                        $row[] =  date("d-m-Y", strtotime($category->add_date)); 
                        $row[] = $category->v_name;            
                        // $row[] = "total";            
                        $row[] = $services_data['s_name'];
                        $row[] = $services_data['s_personnel_ratio']; 
                        $row[] = "Personnel Ratio";

                        $data[] = $row;
                    }
                }
            

            // $row[] =  date("d-m-Y", strtotime($category->add_date)); 
            // $row[] = $category->v_name;            
            // $row[] = "total";            
            // $row[] = $category->s_code." ".$category->s_name;
            // $row[] = "Personnel";
            // $row[] = "Personnel Ratio";
            
            // $row[] = "Personnel Amount";

            
        }
        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->category->count_all(),
                        "recordsFiltered" => $this->category->count_filtered(),
                        "data" => $data,
                ); 
        echo json_encode($output);
    }

    public function ajax_list_new() 
    { 
        $user_id = $this->session->userdata('user_id'); 
        $u_type = $this->session->userdata('u_type'); 



        $start = $_POST['start'] ?? 0;
        $length = $_POST['length'] ?? 10;
        $search_value = $_POST['search']['value'] ?? '';


        date_default_timezone_set('Asia/Calcutta'); 
        $formatInput = 'd M, Y';
        $formatOutput = 'Y-m-d';

        if(!empty($_POST["s_name"]) && rule_can_view('Administrator')) // Personnel filter: the Administrator (Q8 - Personnel: View Administrator)
        {
            $s_name = (int) $this->input->post('s_name');
            $personnel_cond = "AND s_id='".$s_name."'";
        }
        else
        {
            $personnel_cond = "";
        }
 
        if(!empty($_POST["v_id"]))
        {
            $v_id = $this->input->post('v_id');
            if($v_id == "3")
            {
                $vertical_cond = "im_vertical_short_code='PA'";
            } 
            else
            {
                $vertical_cond = "im_vertical_short_code='CG'";
            }            
        }
        else
        {
            $vertical_cond = "im_vertical_short_code='PA' OR im_vertical_short_code='CG'";
        }

        $from_dt = !empty($_POST["from_date"]) ? DateTime::createFromFormat($formatInput, (string) $_POST['from_date']) : FALSE;
        $to_dt = !empty($_POST["to_date"]) ? DateTime::createFromFormat($formatInput, (string) $_POST['to_date']) : FALSE;
        if($from_dt && $to_dt)
        {
            $start_date = $from_dt->format($formatOutput);
            $end_date = $to_dt->format($formatOutput);
            $date_cond = "AND date BETWEEN '".$start_date."' AND '".$end_date."' ";
        }
        else
        {
            $date_cond = "";
        }

        function formatValue($val) 
        {
            if ($val === null || $val === '' || $val == 0) return '-';
            return (intval($val) == floatval($val)) ? intval($val) : $val;
        } 

        // Step 3: Prepare DataTables output
        $data = [];
        $total = 0; 

        $sql_income = "SELECT im_id, im_vertical_short_code, im_pa_amount, date, SUM(im_pa_amount) AS day_total FROM income_master WHERE $vertical_cond $date_cond GROUP BY im_vertical_short_code, date ORDER BY date DESC";
        $res_income = $this->db->query($sql_income); 
        foreach ($res_income->result_array() as $income_data)
        {    
            $im_vertical_short_code = $income_data['im_vertical_short_code'];
            if($im_vertical_short_code == "PA")
            {
                $vertical_name = "Eye Consultation";
            }
            else
            {
                $vertical_name = "Eye Surgery";
            }
             
            $date = date("d-m-Y", strtotime($income_data['date']));
            $sum_total = $income_data['day_total'];
            $im_id = $income_data['im_id'];

            $day_total = '<a type="button" data-total="'.$sum_total.'" data-vertical="'.$vertical_name.'" data-date="'.$date.'" class="view_details" class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#viewDetails">'.$sum_total.'</a> ';

            // $total += $sum_total;

            if(rule_can_view('Administrator')) // Q8 - Personnel Earning II: Personnel column - View Administrator
            {
                $sql_stakeholder = "select * from stakeholder where s_type='Personnel' $personnel_cond AND s_personnel_ratio IS NOT NULL  "; 
                $res_stakeholder = $this->db->query($sql_stakeholder); 
                foreach ($res_stakeholder->result_array() as $stakeholder_data)
                {    
                    $personnel = html_escape($stakeholder_data['s_name']);
                    $personnel_ratio = html_escape($stakeholder_data['s_personnel_ratio']);
                    $personnel_amount = ($sum_total * $stakeholder_data['s_personnel_ratio'])/100;

                    $total += $personnel_amount;       

                        $data[] = [
                            $date,
                            $vertical_name, 
                            $personnel, 
                            $personnel_ratio, 
                            $personnel_amount, 
                        ]; 

                } 
            }
            else
            {
                $personnel_cond_user = "AND s_id='".(int) $user_id."'";

                $sql_stakeholder = "select * from stakeholder where s_type='Personnel' $personnel_cond_user AND s_personnel_ratio IS NOT NULL  "; 
                $res_stakeholder = $this->db->query($sql_stakeholder); 
                foreach ($res_stakeholder->result_array() as $stakeholder_data)
                {    
                    $personnel = html_escape($stakeholder_data['s_name']);
                    $personnel_ratio = html_escape($stakeholder_data['s_personnel_ratio']);
                    $personnel_amount = ($sum_total * $stakeholder_data['s_personnel_ratio'])/100;

                    $total += $personnel_amount;       

                        $data[] = [
                            $date,
                            $vertical_name,  
                            $personnel_ratio, 
                            $personnel_amount, 
                        ]; 

                } 
            }
                                
        }  

        if(rule_can_view('Administrator'))
        {
            $data[] = [
                '',
                '',
                '',
                '<strong>Total</strong>',
                '<strong>' . formatValue($total) . '</strong>', 
            ]; 
        }
        else
        {
            $data[] = [
                '',
                '',
                '<strong>Total</strong>',
                '<strong>' . formatValue($total) . '</strong>', 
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

    function get_details()
    {
        // Lists every Personnel with ratio and amount (Q8 - Personnel: View Administrator).
        if(!rule_can_view('Administrator'))
        {
            deny_json('Not allowed.');
        }
        $html = '';
        if ($this->input->post('total') > 0) 
        {
            $total_amount = $this->input->post('total');
            $vertical = $this->input->post('vertical');
            $date = $this->input->post('date');

            $heading = $date." ".$vertical." Personnel Earning Details"; 
            $html .= '<table id="view-details-table-2" width="100%" style="vertical-align:text-top;">'; 
            $html .= '<tr> <th>Personnel</th><th>Personnel Ratio</th><th>Personnel Amount</th></tr>';

            $total = 0;
            $sql_stakeholder = "select * from stakeholder where s_type='Personnel'"; 
            $res_stakeholder = $this->db->query($sql_stakeholder); 
            foreach ($res_stakeholder->result_array() as $stakeholder_data)
            {    
                $personnel = html_escape($stakeholder_data['s_name']);
                $personnel_ratio = html_escape($stakeholder_data['s_personnel_ratio']);
                $personnel_amount = ($total_amount * $stakeholder_data['s_personnel_ratio'])/100;

                $total += $personnel_amount;

                $html .= '<tr>
                            <td>' . $personnel . '</td>
                            <td>' . $personnel_ratio . '</td>
                            <td>' . $personnel_amount . '</td>
                        </tr>';  

            } 
            $html .= '<tr>
                            <td> </td>
                            <td><b>Total</b></td>
                            <td><b>' . $total . '</b></td> 
                        </tr>';
            $html .= '</table>';
            $response = array("status" => "ok", "heading" => $heading, "message" => "", 'html' => $html);
            echo json_encode($response);
            die;
        }
    }

    public function datatable_list_filterlist()
    {
        // Old list, not used by the page; it shows the Personnel column (Q8 - View: Administrator).
        if(!rule_can_view('Administrator'))
        {
            deny_json('Not allowed.');
        }
        if (!$this->input->is_ajax_request()) 
        {
            exit('No direct script access allowed');
        }
        $aaData = array();
         
        $total_records = $this->category->count_all();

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
            foreach ($resultSet as $row) 
            {                  
                $singleListArray['date'] =  date("d-m-Y", strtotime($row['add_date']));  
                $singleListArray['name'] =  $row['name'];
                $singleListArray['identification'] =  $row['code'];
                $singleListArray['personnel'] =  $row['personnel_code']."-".$row['personnel'];
                $singleListArray['vertical'] =  $row['v_name'];
                $singleListArray['product'] =  $row['p_name'];
                $singleListArray['amount'] =  $row['im_pa_amount'];
                $singleListArray['ratio'] =  $row['p_ratio'];

                if($row['p_ratio'] > 0)
                    $singleListArray['p_amount'] =  $row['im_pa_amount'] * $row['p_ratio'];
                else
                    $singleListArray['p_amount'] = "0"; 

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
        $this->db->select('t.*, sp.p_name, sp.p_price2, ts.s_name as name, ts.s_code as code, v.v_name, p.s_name as personnel, p.s_code as personnel_code, p.s_personnel_ratio as p_ratio');

        if (!empty($data['filter_name'])) {
            $this->db->like('Any', $data['filter_name']);
        } 

        if(empty($_POST["from_date"]) && empty($_POST["s_name"]) && empty($_POST["p_id"]))
        {
            $this->db->from(TBL_INCOME . ' t');    
            $this->db->join(TBL_PRODUCTS . ' sp', 'sp.p_id = t.im_p_id', 'LEFT');  
            $this->db->join(TBL_VERTICAL . ' v', 'v.v_id = sp.v_id', 'LEFT');
            $this->db->join(TBL_STAKEHOLDER . ' ts', 'ts.s_id = t.add_uid', 'LEFT');  
            $this->db->join(TBL_STAKEHOLDER . ' p', 'p.s_code = v.v_code', 'LEFT');
            $this->db->or_where("v.v_id", "3");
            $this->db->or_where("v.v_id", "4");
        }
        else
        {
            $this->db->from(TBL_STAKEHOLDER . ' sh');
            $this->db->join(TBL_VERTICAL . ' v', 'v.v_code = sh.s_code', 'LEFT');
            $this->db->join(TBL_PRODUCTS . ' sp', 'sp.v_id = v.v_id', 'LEFT');
            $this->db->join(TBL_INCOME . ' t', 't.im_p_id = sp.p_id', 'LEFT');
            $this->db->join(TBL_STAKEHOLDER . ' p', 'p.s_code = v.v_code', 'LEFT');
            $this->db->join(TBL_STAKEHOLDER . ' ts', 'ts.s_id = t.add_uid', 'LEFT');
     
            if(!empty($_POST["from_date"]))
            {
                $formatInput = 'd M, Y';
                $formatOutput = 'Y-m-d';
                $from_date = DateTime::createFromFormat($formatInput, $this->input->post('from_date'))->format($formatOutput)." 00:00:00";
                $to_date = DateTime::createFromFormat($formatInput, $this->input->post('to_date'))->format($formatOutput)." 23:59:59";
                $apply_between_query = 't.add_date BETWEEN ("'. $from_date . '") AND ("'. $to_date .'")';
                $this->db->or_where($apply_between_query); 
            }

            if(!empty($_POST["s_name"]))
            {
                $this->db->or_where('sh.s_id', $this->input->post('s_name')); 
            } 
            if(!empty($_POST["p_id"]))
            {
                $this->db->or_where('t.im_p_id', $this->input->post('p_id')); 
            }             
        }

        // $user_id = $this->session->userdata('user_id'); 
        // $u_type = $this->session->userdata('u_type');
        // if($u_type == "Admin") 
        // {
        //     // $this->db->where('t.publish', "1");             
        // }
        // else
        // {
        //     $this->db->where('t.add_uid', $user_id);
        // }
        $this->db->or_where("v.v_id", "3");
        $this->db->or_where("v.v_id", "4");
        $this->db->order_by("t.im_id", "desc");
                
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
 
}

