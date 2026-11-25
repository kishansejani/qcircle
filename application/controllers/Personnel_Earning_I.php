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
        $user_id = $this->session->userdata('user_id'); 
        $u_type = $this->session->userdata('u_type'); 

        $list = $this->category->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;
        foreach ($list as $category) {
            $row = array();
            $row[] =  date("d-m-Y", strtotime($category->add_date));;
            if($u_type == "Admin") 
            {
                $row[] = $category->s_name;
                $row[] = $category->s_code;
                $row[] = $category->personnel_code."-".$category->personnel;
            } 
            $row[] = $category->v_name; 
            $row[] = $category->p_name;  
            $row[] = $category->im_pa_qty;
            $row[] = $category->p_price2;
            if($category->p_price2 > 0)
                $row[] = $category->p_price2 * $category->im_pa_qty;
            else
                $row[] = "0";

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
                $singleListArray['date'] =  date("d-m-Y", strtotime($row['add_date']));  
                $singleListArray['name'] =  $row['name'];
                $singleListArray['identification'] =  $row['code'];
                $singleListArray['personnel'] =  $row['personnel_code']."-".$row['personnel'];
                $singleListArray['vertical'] =  $row['v_name'];
                $singleListArray['product'] =  $row['p_name'];
                $singleListArray['qty'] =  $row['im_pa_qty'];
                $singleListArray['rate'] =  $row['p_price2'];

                if($row['p_price2'] > 0)
                    $singleListArray['amount'] =  $row['im_pa_qty'] * $row['p_price2'];
                else
                    $singleListArray['amount'] = "0"; 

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
        $this->db->select('t.*, sp.p_name, sp.p_price2, ts.s_name as name, ts.s_code as code, v.v_name, p.s_name as personnel, p.s_code as personnel_code');

        if (!empty($data['filter_name'])) {
            $this->db->like('Any', $data['filter_name']);
        } 

        if(empty($_POST["from_date"]) && empty($_POST["s_name"]))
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
     
            if(!empty($_POST["from_date"]))
            {
                $formatInput = 'd M, Y';
                $formatOutput = 'Y-m-d';
                $from_date = DateTime::createFromFormat($formatInput, $this->input->post('from_date'))->format($formatOutput)." 00:00:00";
                $to_date = DateTime::createFromFormat($formatInput, $this->input->post('to_date'))->format($formatOutput)." 23:59:59";
                $apply_between_query = 't.add_date BETWEEN ("'. $from_date . '") AND ("'. $to_date .'")';
                $this->db->where($apply_between_query); 
            }

            if(!empty($_POST["s_name"]))
            {
                $this->db->where('sh.s_id', $this->input->post('s_name')); 
            } 
            // if(!empty($_POST["p_id"]))
            // {
            //     $this->db->where('t.im_p_id', $this->input->post('p_id')); 
            // }             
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

