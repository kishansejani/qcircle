<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Schedule_Master_Model extends CI_Model {
	var $table = TBL_SCHEDULE;
	var $order = array('t_id' => 'desc'); 
	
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
			$column = array('t.t_name','s.s_name','t.t_time_start','t.t_time_end','t.t_type','t.status','t.t_id');	
			$this->db->select('t.*, s.s_name') 
			->from(TBL_SCHEDULE . ' t')     
			->join(TBL_STAKEHOLDER . ' s', 's.s_id = t.t_s_id', 'LEFT') 
			 
			->or_where('t.publish', "1")
			->like('t.t_name', $term)
			 
			->or_where('t.publish', "1")
			->like('s.s_name', $term)
			 
			->or_where('t.publish', "1")
			->like('t.t_type', $term)
			 
			->or_where('t.publish', "1")
			->like('t.t_time_start', $term)
			 
			->or_where('t.publish', "1")
			->like('t.t_time_end', $term) 
			 
			->or_where('t.publish', "1")
			->like('t.status', $term);	
		}
		else
		{	
			$column = array('t.t_name','s.s_name','t.t_time_start','t.t_time_end','t.t_surgery','t.status','t.t_id');	
			$this->db->select('t.*, s.s_name') 
			->from(TBL_SCHEDULE . ' t')     
			->join(TBL_STAKEHOLDER . ' s', 's.s_id = t.t_s_id', 'LEFT') 
			 
			->or_where('t.t_s_id', $user_id)
			->like('t.t_name', $term)
			 
			->or_where('t.t_s_id', $user_id)
			->like('s.s_name', $term)
			 
			->or_where('t.t_s_id', $user_id)
			->like('t.t_time_start', $term)
			 
			->or_where('t.t_s_id', $user_id)
			->like('t.t_time_end', $term)
			 
			->or_where('t.t_s_id', $user_id)
			->like('t.t_surgery', $term)
			 
			->or_where('t.t_s_id', $user_id)
			->like('t.status', $term);	
		}
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.t_id", "desc"); 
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
		if($u_type == "Admin") { }			
		else
		{
			$this->db->where('t_s_id', $user_id);
		}
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('t_id',$id);
		$query = $this->db->get();
		return $query->row();
	}
	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}
	public function update($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
	public function delete_by_id($id)
	{
		$this->db->where('t_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
}