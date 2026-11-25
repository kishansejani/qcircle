<?php
class Inventory_I_Model extends CI_Model {
    public function __construct() {
        parent::__construct();
    }

    public function get_list($start = 0, $length = 10, $search = '', $start_date = null, $end_date = null, $p_name = null) {
        $this->db->select("i.date, i.time, i.im_p_id, i.im_pa_qty, p.p_name, v.v_name");
        $this->db->from(TBL_INCOME . ' i');
        $this->db->join(TBL_PRODUCTS . ' p', 'p.p_id = i.im_p_id', 'LEFT');
        $this->db->join(TBL_VERTICAL . ' v', 'v.v_id = p.v_id', 'LEFT');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('i.date', $search);
            $this->db->or_like('i.im_pa_qty', $search);
            $this->db->or_like('i.im_p_id', $search);
            $this->db->group_end();
        }

        if ($start_date && $end_date && $p_name)
        {
            $this->db->where('i.im_p_id', $p_name);
            $this->db->where('i.date >=', $start_date);
            $this->db->where('i.date <=', $end_date);
        }

        $this->db->order_by('i.time', 'DESC');

        if ($length != -1) {
            $this->db->limit($length, $start);
        }

        return $this->db->get()->result();
    }

    public function get_expense1_list($start = 0, $length = 10, $search = '', $start_date = null, $end_date = null, $p_name = null) {
        $this->db->select("e.date, e.time, e.em1_sp_id, e.em1_qty, p.p_name, v.v_name");
        $this->db->from(TBL_EXPENSE_1 . ' e');
        $this->db->join(TBL_PRODUCTS . ' p', 'p.p_id = e.em1_sp_id', 'LEFT');
        $this->db->join(TBL_VERTICAL . ' v', 'v.v_id = p.v_id', 'LEFT');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('e.date', $search);
            $this->db->or_like('e.em1_qty', $search);
            $this->db->or_like('e.em1_sp_id', $search);
            $this->db->group_end();
        }

        if ($start_date && $end_date && $p_name) 
        {
            $this->db->where('e.em1_sp_id', $p_name);
            $this->db->where('e.date >=', $start_date);
            $this->db->where('e.date <=', $end_date);
        }

        $this->db->order_by('e.time', 'DESC');

        if ($length != -1) {
            $this->db->limit($length, $start);
        }

        return $this->db->get()->result();
    } 
}
