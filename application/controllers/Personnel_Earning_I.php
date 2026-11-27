<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Personnel_Earning_I extends CI_Controller
{    
    public function __construct() 
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)            
        {
            redirect('login');
        }        
        $this->load->helper('url'); 
        $this->load->model('Personnel_Earning_I_Model');
        $this->load->model('Personnel_Earning_I_Model','category');
        // Q7 - Personnel Earning I: View - Personnel (most fields) and Administrator (Personnel, filters).
        if(!rule_can_view('Personnel') && !rule_can_view('Administrator'))
        {
            show_error('You are not allowed to open Personnel Earning I.', 403, 'Access denied');
        }
    }
    
    public function index()
    {
        $this->load->helper('url');        
        $data["extra_js"] = array("personnel-earning-i");
        $data['controller'] = base_url('personnel-earning-i');
        $data['page_title'] = "Personnel Earning I - Q Circle";
        $data['heading'] = "Personnel Earning I";
        $data["stakeholder_array"] = $this->Common->personnel_array(1, 'array'); 
        $data["product_array"] = $this->Common->product_array(1, 'array'); 
        $data['main_content'] = 'Masters/personnel-earning-i';
        $this->load->view('main_content', $data); 
    } 

    public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        foreach ($list as $category) {
            $row = array();
            // Q7 - Personnel Earning I: View - Personnel, except Personnel (the vertical's personnel): Administrator.
            if(rule_can_view('Personnel')) $row[] = date("d-m-Y", strtotime($category->add_date));
            if(rule_can_view('Personnel')) $row[] = html_escape($category->s_name);
            if(rule_can_view('Personnel')) $row[] = html_escape($category->s_code);
            if(rule_can_view('Administrator')) $row[] = html_escape($category->personnel_code."-".$category->personnel);
            if(rule_can_view('Personnel')) $row[] = html_escape($category->v_name);
            if(rule_can_view('Personnel')) $row[] = html_escape($category->p_name);
            if(rule_can_view('Personnel')) $row[] = html_escape($category->im_pa_qty);
            if(rule_can_view('Personnel')) $row[] = html_escape($category->p_price2);
            if(rule_can_view('Personnel'))
            {
                if($category->p_price2 > 0)
                    $row[] = $category->p_price2 * $category->im_pa_qty;
                else
                    $row[] = "0";
            }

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

    public function datatable_list_filterlist()
    {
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
                // Q7 - Personnel Earning I: same View rules as the list (the page shows only the allowed columns).
                $singleListArray = array();
                if(rule_can_view('Personnel')) $singleListArray['date'] =  date("d-m-Y", strtotime($row['add_date']));
                if(rule_can_view('Personnel')) $singleListArray['name'] =  html_escape($row['name']);
                if(rule_can_view('Personnel')) $singleListArray['identification'] =  html_escape($row['code']);
                if(rule_can_view('Administrator')) $singleListArray['personnel'] =  html_escape($row['personnel_code']."-".$row['personnel']);
                if(rule_can_view('Personnel')) $singleListArray['vertical'] =  html_escape($row['v_name']);
                if(rule_can_view('Personnel')) $singleListArray['product'] =  html_escape($row['p_name']);
                if(rule_can_view('Personnel')) $singleListArray['qty'] =  html_escape($row['im_pa_qty']);
                if(rule_can_view('Personnel')) $singleListArray['rate'] =  html_escape($row['p_price2']);
                if(rule_can_view('Personnel'))
                {
                    if($row['p_price2'] > 0)
                        $singleListArray['amount'] =  $row['im_pa_qty'] * $row['p_price2'];
                    else
                        $singleListArray['amount'] = "0";
                }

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
        // Q7 - Personnel Earning I filters.
        // Date I / Date II - Add: User, Edit: Personnel (any user who can open the page; the Administrator via "User").
        $from_date = $to_date = '';
        if(rule_can_change('User') || rule_can_change('Personnel'))
        {
            $from = DateTime::createFromFormat('d M, Y', (string) $this->input->post('from_date'));
            $to = DateTime::createFromFormat('d M, Y', (string) $this->input->post('to_date'));
            if($from && $to)
            {
                $from_date = $from->format('Y-m-d')." 00:00:00";
                $to_date = $to->format('Y-m-d')." 23:59:59";
            }
        }
        // Personnel [Filter], Product [Filter] - Edit: Administrator.
        $s_name = rule_can_change('Administrator') ? (int) $this->input->post('s_name') : 0;
        $p_id = rule_can_change('Administrator') ? (int) $this->input->post('p_id') : 0;

        $this->db->select('t.*, sp.p_name, sp.p_price2, ts.s_name as name, ts.s_code as code, v.v_name, p.s_name as personnel, p.s_code as personnel_code');

        if (!empty($data['filter_name'])) {
            $this->db->like('Any', $data['filter_name']);
        } 

        if(empty($from_date) && empty($s_name) && empty($p_id))
        {
            $this->db->from(TBL_INCOME . ' t');    
            $this->db->join(TBL_PRODUCTS . ' sp', 'sp.p_id = t.im_p_id', 'LEFT');  
            $this->db->join(TBL_VERTICAL . ' v', 'v.v_id = sp.v_id', 'LEFT');
            $this->db->join(TBL_STAKEHOLDER . ' ts', 'ts.s_id = t.add_uid', 'LEFT');  
            $this->db->join(TBL_STAKEHOLDER . ' p', 'p.s_code = v.v_code', 'LEFT');
            $this->db->where("v.v_id !=", "3");

            $this->db->group_start();  
            $this->db->where("v.v_id !=", "4"); 
            $this->db->group_end(); 
        }
        else
        {
            $this->db->from(TBL_STAKEHOLDER . ' sh');
            $this->db->join(TBL_VERTICAL . ' v', 'v.v_code = sh.s_code', 'LEFT');
            $this->db->join(TBL_PRODUCTS . ' sp', 'sp.v_id = v.v_id', 'LEFT');
            $this->db->join(TBL_INCOME . ' t', 't.im_p_id = sp.p_id', 'LEFT');
            $this->db->join(TBL_STAKEHOLDER . ' p', 'p.s_code = v.v_code', 'LEFT');
            $this->db->join(TBL_STAKEHOLDER . ' ts', 'ts.s_id = t.add_uid', 'LEFT');
     
            if(!empty($from_date))
            {
                $this->db->where('t.add_date >=', $from_date);
                $this->db->where('t.add_date <=', $to_date);
            }

            if(!empty($s_name))
            {
                $this->db->where('sh.s_id', $s_name);
            }
            if(!empty($p_id))
            {
                $this->db->where('t.im_p_id', $p_id);
            }
        }

        $user_id = $this->session->userdata('user_id'); 
        $u_type = $this->session->userdata('u_type');
        if($u_type == "Admin") 
        {
            $this->db->where('t.publish', "1");             
        }
        else
        {
            $this->db->where('t.add_uid', $user_id);
        }
        $this->db->where("v.v_id !=", "3");
        $this->db->where("v.v_id !=", "4");
        $this->db->order_by("t.add_date", "desc");
                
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

