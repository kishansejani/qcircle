<?php
class Profit_Model extends CI_Model {
    public function __construct() {
        parent::__construct();
    }

    public function get_list($start = 0, $length = 10, $search = '', $start_date = null, $end_date = null) {
        $this->db->select("date, im_pa_amount");
        $this->db->from('income_master');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('date', $search);
            $this->db->or_like('im_pa_amount', $search);
            $this->db->group_end();
        }

        if ($start_date && $end_date) {
            $this->db->where('date >=', $start_date);
            $this->db->where('date <=', $end_date);
        }

        $this->db->order_by('date', 'DESC');

        if ($length != -1) {
            $this->db->limit($length, $start);
        }

        return $this->db->get()->result();
    }

    public function get_expense1_list($start = 0, $length = 10, $search = '', $start_date = null, $end_date = null) {
        $this->db->select("date, em1_amount");
        $this->db->from('expense1');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('date', $search);
            $this->db->or_like('em1_amount', $search);
            $this->db->group_end();
        }

        if ($start_date && $end_date) {
            $this->db->where('date >=', $start_date);
            $this->db->where('date <=', $end_date);
        }

        $this->db->order_by('date', 'DESC');

        if ($length != -1) {
            $this->db->limit($length, $start);
        }

        return $this->db->get()->result();
    }

    public function get_expense2_list($start = 0, $length = 10, $search = '', $start_date = null, $end_date = null) {
        $this->db->select("date, em2_amount");
        $this->db->from('expense2');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('date', $search);
            $this->db->or_like('em2_amount', $search);
            $this->db->group_end();
        }

        if ($start_date && $end_date) {
            $this->db->where('date >=', $start_date);
            $this->db->where('date <=', $end_date);
        }

        $this->db->order_by('date', 'DESC');

        if ($length != -1) {
            $this->db->limit($length, $start);
        }

        return $this->db->get()->result();
    }
}
