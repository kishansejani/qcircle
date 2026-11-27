<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Patient_Appointment_Model extends CI_Model {
	var $table = TBL_PA;
	var $table2 = TBL_PRODUCTS;
	var $table3 = TBL_INCOME;
	var $order = array('pa_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		// Same columns as the list (QA1 - Patient Appointment: Feedback for the Administrator, Forward for 6).
		$column = array('c.pa_date', 'sh.s_name','sh.s_code','pt.pat_title','c.pa_in_time','c.pa_out_time');
		if(rule_can_view('Administrator')) $column[] = 'c.pa_feedback';
		$column[] = 'c.pa_presentation';
		if(rule_can_view('6')) $column[] = 'c.pa_id';
		$column[] = 'c.pa_id';
		$this->db->select('c.*, sh.s_name, sh.s_code, hp.p_name, hp.p_price, d.s_name as doctor, pt.pat_title') 
		->from(TBL_PA . ' c')     
		->join(TBL_PA_TIME . ' pt', 'pt.pat_id = c.pa_time', 'LEFT') 
		->join(TBL_PRODUCTS . ' hp', 'hp.p_id = c.pa_product', 'LEFT') 
		->join(TBL_STAKEHOLDER . ' d', 'd.s_id = c.pa_doctor', 'LEFT')  
		->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = c.pa_s_id', 'LEFT') 
		 
		->or_where('c.pa_publish', "1")
		->like('c.add_date', $term) 
		 
		->or_where('c.pa_publish', "1")
		->like('sh.s_name', $term)
		 
		->or_where('c.pa_publish', "1")
		->like('sh.s_code', $term);	
		 
		
		if(isset($_REQUEST['order']) && isset($column[$_REQUEST['order']['0']['column']])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("c.pa_id", "desc"); 
		} 
	
	}
	
	function get_datatables()
	{  
		$term = $_REQUEST['search']['value'];   
		$this->_get_datatables_query($term);
		if($_REQUEST['length'] != -1)
		$this->db->limit($_REQUEST['length'], $_REQUEST['start']); 
		$query = $this->db->get();
		return $query->result();  
	}
	function count_filtered()
	{
		$term = $_REQUEST['search']['value']; 
		$this->_get_datatables_query($term); 
		$query = $this->db->get();
		return $query->num_rows();
	}
	public function count_all()
	{ 
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 		
		$this->db->from($this->table); 
		$this->db->where('pa_publish', "1"); 
		if($u_type == "Admin") { }			
		else
		{
			//$this->db->where('t_s_id', $user_id);
		}
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('pa_id',$id);
		$query = $this->db->get();
		return $query->row();
	}
	public function get_product_data($id)
	{
		$this->db->from($this->table2);
		$this->db->where('p_id',$id);
		$query = $this->db->get();
		return $query->row();
	}
	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}
	public function save_income($data)
	{
		$this->db->insert($this->table3, $data);
		return $this->db->insert_id();
	}
	public function update($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
	public function delete_by_id($id)
	{
		$this->db->where('pa_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_income_by_id($id)
	{
		$this->db->where('im_vertical_short_code', "PA");
		// $this->db->where('im_p_id', "3");
		$this->db->where('im_unique_id', $id);
		$this->db->delete($this->table3);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}

	function get_details($id) 
  	{	
		$this->db->select('c.*, sh.s_name, sh.s_code, qp.qp_name, qp.qp_price, qp.qp_details, d.d_r_name, di.d_name, e.e_name');
		$this->db->where('c.pa_id', $id);  
		$this->db->join(TBL_Q_PRODUCT . ' qp', 'qp.qp_id = c.cg_qp_id', 'LEFT');
			$this->db->join(TBL_DOCTORS . ' d', 'd.d_r_id = c.cg_d_r_id', 'LEFT');
			$this->db->join(TBL_DIAGNOSIS . ' di', 'di.d_id = c.cg_dr_id', 'LEFT'); 
			$this->db->join(TBL_EYE . ' e', 'e.e_id = c.cg_eye', 'LEFT'); 
			$this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = c.add_uid', 'LEFT');
		$query = $this->db->get(TBL_PA . ' c');
		if ($query->num_rows() > 0) 
		{
			return $query->row();
		}
  	    return FALSE;
  	}

  	function getPAdate($params = array())
    {
        $this->db->select('s.pa_id, s.pa_time');
        $this->db->order_by("s.pa_time", "asc"); 
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                if(strpos($key,'.') !== false){
                    $this->db->where($key,$value);
                }else{
                    $this->db->where('s.'.$key,$value);
                }
            }
        }
        $query = $this->db->get(TBL_PA . ' s');
        $result = ($query->num_rows() > 0)?$query->result_array():FALSE; 
        return $result;
    }
}