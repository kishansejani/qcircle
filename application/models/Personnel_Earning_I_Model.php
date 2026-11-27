<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Personnel_Earning_I_Model extends CI_Model {
	var $table = TBL_INCOME;  
	var $order = array('im_id ' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 
 	
 		if($u_type == "Admin") 
 		{
 			$column = array('t.add_date','sh.s_name','sh.s_code','p.s_name','v.v_name','sp.p_name','t.im_pa_qty','sp.p_price2','t.im_id');	
			$this->db->select('t.*, sp.p_name, sp.p_price2, sh.s_name, sh.s_code, v.v_name, p.s_name as personnel, p.s_code as personnel_code'); 
			$this->db->from(TBL_INCOME . ' t');    
			$this->db->join(TBL_PRODUCTS . ' sp', 'sp.p_id = t.im_p_id', 'LEFT');  
			$this->db->join(TBL_VERTICAL . ' v', 'v.v_id = sp.v_id', 'LEFT');
			$this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = t.add_uid', 'LEFT');  
			$this->db->join(TBL_STAKEHOLDER . ' p', 'p.s_code = v.v_code', 'LEFT');
			$this->db->where("v.v_id !=", "3");

			$this->db->group_start();  
			$this->db->where("v.v_id !=", "4"); 
			$this->db->group_end(); 
 		}
 		else
 		{
 			$column = array('t.add_date','v.v_name','sp.p_name','t.im_pa_qty','sp.p_price2','t.im_id');	
			$this->db->select('t.*, sp.p_name, sp.p_price2, sh.s_name, sh.s_code, v.v_name'); 
			$this->db->from(TBL_INCOME . ' t');    
			$this->db->join(TBL_PRODUCTS . ' sp', 'sp.p_id = t.im_p_id', 'LEFT');  
			$this->db->join(TBL_VERTICAL . ' v', 'v.v_id = sp.v_id', 'LEFT');
			$this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = t.add_uid', 'LEFT');  
			$this->db->where("v.v_id !=", "3");

			$this->db->group_start();  
			$this->db->where("v.v_id !=", "4"); 
			$this->db->or_where('t.add_uid', $user_id);
			$this->db->group_end();  
 		}			
		 
		
		$column = $this->sort_columns();
		if(isset($_REQUEST['order']) && isset($column[$_REQUEST['order']['0']['column']])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], ($_REQUEST['order']['0']['dir'] === 'asc') ? 'asc' : 'desc');
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.im_id", "desc"); 
		} 
	
	}
	
	// Sort column of every visible list column, same order as Personnel_Earning_I::ajax_list (Q7 - Personnel Earning I).
	private function sort_columns()
	{
		$column = array();
		if(rule_can_view('Personnel')) $column[] = 't.add_date';
		if(rule_can_view('Personnel')) $column[] = 'sh.s_name';
		if(rule_can_view('Personnel')) $column[] = 'sh.s_code';
		if(rule_can_view('Administrator')) $column[] = 'p.s_name';
		if(rule_can_view('Personnel')) $column[] = 'v.v_name';
		if(rule_can_view('Personnel')) $column[] = 'sp.p_name';
		if(rule_can_view('Personnel')) $column[] = 't.im_pa_qty';
		if(rule_can_view('Personnel')) $column[] = 'sp.p_price2';
		return $column;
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

		$this->db->from(TBL_INCOME . ' t');    
		$this->db->join(TBL_PRODUCTS . ' sp', 'sp.p_id = t.im_p_id', 'LEFT');  
		$this->db->join(TBL_VERTICAL . ' v', 'v.v_id = sp.v_id', 'LEFT'); 
		$this->db->where("v.v_id !=", "3");
		$this->db->group_start();  
		$this->db->where("v.v_id !=", "4"); 
		$this->db->group_end(); 

		if($u_type == "Admin") { }			
		else
		{
			$this->db->where('t.add_uid', $user_id);
		}
		return $this->db->count_all_results(); 
	} 
	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->inserim_id();
	} 
	public function update($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}  
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	} 
}