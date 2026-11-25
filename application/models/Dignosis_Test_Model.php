<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Dignosis_Test_Model extends CI_Model {
	// var $table = TBL_PA; 
	var $table_dt = TBL_DIAGNOSIS_TEST; 
	var $table2 = TBL_PRODUCTS;
	var $table3 = TBL_INCOME;
	var $order = array('add_date' => 'DESC'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		$column = array('dt.date', 'sh.s_name','sh.s_code','hp.p_name','dt.dt_price','dt.dt_accept','dt.dt_report','dt.dt_id');		
		$this->db->select('dt.*, sh.s_name, sh.s_code, hp.p_name, p.pa_s_id') 
		->from(TBL_DIAGNOSIS_TEST . ' dt')     
		->join(TBL_PA . ' p', 'p.pa_id = dt.pa_id', 'LEFT')  
		->join(TBL_PRODUCTS . ' hp', 'hp.p_id = dt.dt_test', 'LEFT') 
		->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = p.pa_s_id', 'LEFT') 
		->group_by('dt.date')
		->group_by('dt.pa_id') 

		->or_where('dt.publish', "1")
		->like('sh.s_name', $term);	
		 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("add_date", "desc"); 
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
		// $this->db->group_by('pa_id');
		// $this->db->group_by('date');
		// $this->db->where('publish', "1"); 
		$query = $this->db->get();
		return $query->num_rows();
	}
	public function count_all()
	{ 
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 
		$this->db->from($this->table_dt);
		$this->db->group_by('pa_id');
		$this->db->group_by('date');
		$this->db->where('publish', "1");
		return $this->db->count_all_results(); 
	}

	public function get_product_data($id)
	{
		$this->db->from($this->table2);
		$this->db->where('p_id',$id);
		$query = $this->db->get();
		return $query->row();
	}

	public function get_by_id($id)
	{
		$this->db->from($this->table_dt);
		$this->db->where('dt_id',$id);
		$query = $this->db->get();
		return $query->row();
	} 
	public function save($data)
	{
		$this->db->insert($this->table_dt, $data);
		return $this->db->insert_id();
	}
	public function update($where, $data)
	{
		$this->db->update($this->table_dt, $data, $where);
		return $this->db->affected_rows();
	}
	public function delete_by_id($id)
	{
		$this->db->where('dt_id', $id);
		$this->db->delete($this->table_dt);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}

	public function save_income($data)
	{
		$this->db->insert($this->table3, $data);
		return $this->db->insert_id();
	}

	public function update_income($where, $data)
	{
		$this->db->update($this->table3, $data, $where);
		return $this->db->affected_rows();
	} 

 

 
}