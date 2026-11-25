<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Surgery_Schedule_Model extends CI_Model {
	var $table = TBL_QCIRCLE_SCHEDULE;
	var $order = array('sm_id' => 'asc'); 
	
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
			$column = array('t.sm_date','t.sm_name','s.s_name','t.sm_time_start','t.sm_time_end','t.status','t.sm_id');	
			$this->db->select('t.*, s.s_name');
			$this->db->from(TBL_QCIRCLE_SCHEDULE . ' t');
			$this->db->join(TBL_STAKEHOLDER . ' s', 's.s_id = t.sm_s_id', 'LEFT');
			$this->db->where('t.sm_type', "Surgery");
			 
			$this->db->group_start();
			$this->db->or_where('t.publish', "1");
			$this->db->like('t.sm_name', $term);
			 
			$this->db->or_where('t.publish', "1");
			$this->db->like('s.s_name', $term);
			 
			$this->db->or_where('t.publish', "1");
			$this->db->like('t.sm_type', $term);
			 
			$this->db->or_where('t.publish', "1");
			$this->db->like('t.sm_time_start', $term);
			 
			$this->db->or_where('t.publish', "1");
			$this->db->like('t.sm_time_end', $term); 
			 
			$this->db->or_where('t.publish', "1");
			$this->db->like('t.status', $term);	
			$this->db->group_end();
		}
		else
		{	
			$column = array('t.sm_date','t.sm_name','t.sm_time_start','t.sm_time_end','t.status','t.sm_id');	
			$this->db->select('t.*, s.s_name');
			$this->db->from(TBL_QCIRCLE_SCHEDULE . ' t');
			$this->db->join(TBL_STAKEHOLDER . ' s', 's.s_id = t.sm_s_id', 'LEFT');
			$this->db->where('t.sm_type', "Surgery");
			 
			$this->db->group_start();
			$this->db->or_where('t.sm_s_id', $user_id);
			$this->db->like('t.sm_name', $term);
			 
			$this->db->or_where('t.sm_s_id', $user_id);
			$this->db->like('s.s_name', $term);
			 
			$this->db->or_where('t.sm_s_id', $user_id);
			$this->db->like('t.sm_time_start', $term);
			 
			$this->db->or_where('t.sm_s_id', $user_id);
			$this->db->like('t.sm_time_end', $term);
			 
			$this->db->or_where('t.sm_s_id', $user_id);
			$this->db->like('t.sm_type', $term);
			 
			$this->db->or_where('t.sm_s_id', $user_id);
			$this->db->like('t.status', $term);	
			$this->db->group_end();	
		}
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.sm_id", "asc"); 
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
			$this->db->where('sm_s_id', $user_id);
		}
		$this->db->where('sm_type', "Surgery");
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('sm_id',$id);
		$query = $this->db->get();
		return $query->row();
	}
	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insersm_id();
	}
	public function update($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
	public function delete_by_id($id)
	{
		$this->db->where('sm_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
}