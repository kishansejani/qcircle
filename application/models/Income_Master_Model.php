<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Income_Master_Model extends CI_Model {
	var $table = TBL_INCOME;  
	var $order = array('add_date ' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		 
			// $column = array('t.add_date','sh.s_name','l.l_name','t.t_date_1','t.t_date_2','f.f_name','d.d_name','c.c_name', 's.s_name', 't.t_present','t.t_personnel','t.t_amount','t.t_quantity','t.im_id');
			// Q11 - Income: order-by / search columns follow the visible list columns
			// (Date ... Amount, Verification - View: Administrator; Bill - View: 3 - 5 - 6 - 7).
			$column = array();
			$search = array();
			if(rule_can_view('Administrator'))
			{
				$column = array('t.add_date','sh.s_name','sh.s_code','v.v_name','sp.p_name','t.im_pa_amount');
				$search = array('t.add_date','sh.s_name','sh.s_code','v.v_name','sp.p_name','t.im_pa_qty','t.im_pa_rate','t.im_pa_gst','t.im_pa_amount');
			}
			if(rule_can_view('3 - 5 - 6 - 7'))
			{
				$column[] = 't.im_id';
				$search[] = 't.im_bill';
			}
			if(rule_can_view('Administrator'))
			{
				$column[] = 't.im_verification';
				$search[] = 't.im_verification';
			}
			$this->db->select('t.*, sp.p_name, sh.s_name, sh.s_code, v.v_name')
			->from(TBL_INCOME . ' t')
			->join(TBL_PRODUCTS . ' sp', 'sp.p_id = t.im_p_id', 'LEFT')
			// ->join(TBL_PRODUCTS . ' p', 'p.p_id = i.im_p_id', 'LEFT');
			->join(TBL_VERTICAL . ' v', 'v.v_id = sp.v_id', 'LEFT')
			->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = t.add_uid', 'LEFT');
			if(!rule_can_view('Administrator') && (string) $term === '')
			{
				// Bill is empty on most rows, so without a search term list every published row.
				$this->db->where('t.publish', "1");
				$search = array();
			}
			foreach($search as $search_column)
			{
				$this->db->or_where('t.publish', "1")
				->like($search_column, $term);
			}


		if(isset($_REQUEST['order'])) // here order processing
		{
		   $order_column = isset($column[$_REQUEST['order']['0']['column']]) ? $column[$_REQUEST['order']['0']['column']] : 't.add_date';
		   $this->db->order_by($order_column, $_REQUEST['order']['0']['dir'] === 'asc' ? 'asc' : 'desc');
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.add_date", "desc"); 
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
			//$this->db->where('t_s_id', $user_id);
		}
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('im_id',$id);
		$query = $this->db->get();
		return $query->row();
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
	public function delete_by_id($id)
	{
		$this->db->where('im_id', $id);
		$this->db->delete($this->table);
	} 
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}

	function get_details($id) 
  	{	
      	$this->db->select('i.*, sh.s_name as shname, sh.s_code, p.p_name, v.v_name');
		$this->db->where('i.im_id', $id);  
		// $this->db->join(TBL_T_LOCATION . ' l', 'l.l_id = t.t_l_id', 'LEFT'); 
		// $this->db->join(TBL_T_FLIGHT . ' f', 'f.f_id = t.t_f_id', 'LEFT');
		// $this->db->join(TBL_T_DRIVE . ' d', 'd.d_id = t.t_d_id', 'LEFT');
		// $this->db->join(TBL_T_CAR . ' c', 'c.c_id = t.t_c_id', 'LEFT');
		// $this->db->join(TBL_T_STAY . ' s', 's.s_id = t.t_s_id', 'LEFT');
		$this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = i.add_uid', 'LEFT');
		$this->db->join(TBL_PRODUCTS . ' p', 'p.p_id = i.im_p_id', 'LEFT');
		$this->db->join(TBL_VERTICAL . ' v', 'v.v_id = p.v_id', 'LEFT');
		
		$query = $this->db->get(TBL_INCOME . ' i');
		if ($query->num_rows() > 0) 
		{
			return $query->row();
		}
  	    return FALSE;
  	}
}