<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Order_Master_Model extends CI_Model {
	var $table = TBL_AGRI_ORDER;
	var $table2 = TBL_PRODUCTS;
	var $table3 = TBL_INCOME;
	var $order = array('o_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		 
			// Sortable column for each list column, in the order Order_Master::ajax_list shows them (QB1 - Order).			
			$column = array('t.add_date','sh.s_name','sh.s_code','s.p_name','t.o_p_qty','t.o_p_price','t.o_p_amount','t.o_p_subscribe','t.o_p_accept');
			if(rule_can_view('Administrator')) $column[] = 't.o_p_feedback'; // Feedback: View Administrator
			$this->db->select('t.*, sh.s_name, sh.s_code, s.p_name, s.p_unit, s.p_price')
			->from(TBL_AGRI_ORDER . ' t')
			->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = t.add_uid', 'LEFT')
			->join(TBL_PRODUCTS . ' s', 's.p_id = t.o_p_id', 'LEFT')
			 
			->or_where('t.publish', "1")
			->like('t.add_date', $term)
			 
			->or_where('t.publish', "1")
			->like('s.p_name', $term)
			 
			->or_where('t.publish', "1")
			->like('sh.s_name', $term)
			 
			->or_where('t.publish', "1")
			->like('sh.s_code', $term)
			 
			->or_where('t.publish', "1")
			->like('s.p_unit', $term)
			 
			->or_where('t.publish', "1")
			->like('t.o_p_price', $term)
			 
			->or_where('t.publish', "1")
			->like('t.o_p_qty', $term)
			 
			->or_where('t.publish', "1")
			->like('t.o_p_amount', $term)
			 
			->or_where('t.publish', "1")
			->like('t.o_p_subscribe', $term);	
		 
		
		if(isset($_REQUEST['order']) && isset($column[$_REQUEST['order']['0']['column']])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], ($_REQUEST['order']['0']['dir'] === 'asc') ? 'asc' : 'desc');
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.o_id", "desc"); 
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
		$this->db->where('t_id',$id);
		$query = $this->db->get();
		return $query->row();
	}
	// One order by its id (QB1 - Order: owner checks for Accept / Feedback / Edit).
	public function get_order($id)
	{
		return $this->db->where('o_id', (int) $id)->get($this->table)->row();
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
		$this->db->where('o_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_income_by_id($id)
	{
		$this->db->where('im_vertical_short_code', "OD");
		// $this->db->where('im_p_id', "6");
		$this->db->where('im_unique_id', $id);
		$this->db->delete($this->table3);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
	public function add_order($data)
{
    if ($data['subscribe'] === 'Daily') {
        $start_date = new DateTime($data['order_date']);
        $end_date = new DateTime($start_date->format('Y-m-t')); // Current month ka last date

        $batch_data = [];

        while ($start_date <= $end_date) {
            $temp = $data;
            $temp['order_date'] = $start_date->format('Y-m-d');
            $batch_data[] = $temp;

            $start_date->modify('+1 day');
        }

        // Insert all entries in one go
        return $this->db->insert_batch('order_master', $batch_data);
    } else {
        // Agar subscribe daily nahi hai to sirf ek entry
        return $this->db->insert('order_master', $data);
    }
}

}