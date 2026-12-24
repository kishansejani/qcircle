<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Agri_Sell_Model extends CI_Model
{
    var $table = 'agri_sell';
    var $column_order = array('s.add_date', 'p.p_name', 's.as_qty', 's.as_rate', null, null, 's.as_confirm', null);
    var $column_search = array('p.p_name', 's.as_qty', 's.as_specification', 's.as_report', 's.as_rate', 's.as_location', 's.as_confirm');
    var $order = array('s.as_id' => 'desc');

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function _get_datatables_query()
    {
        $this->db->select('s.*, p.p_name');
        $this->db->from($this->table . ' s');
        $this->db->join(TBL_PRODUCTS . ' p', 'p.p_id = s.as_product_id', 'left');
        $this->db->where('s.publish', 1);

        $i = 0;
        foreach ($this->column_search as $item)
        {
            if (isset($_POST['search']['value']) && $_POST['search']['value'] !== '')
            {
                if ($i === 0)
                {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_search) - 1 === $i)
                {
                    $this->db->group_end();
                }
            }
            $i++;
        }

        if (isset($_POST['order']))
        {
            $col_idx = (int) $_POST['order'][0]['column'];
            if (isset($this->column_order[$col_idx]) && $this->column_order[$col_idx] !== null)
            {
                $dir = $_POST['order'][0]['dir'] === 'asc' ? 'asc' : 'desc';
                $this->db->order_by($this->column_order[$col_idx], $dir);
            }
        }
        else
        {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    public function get_datatables()
    {
        $this->_get_datatables_query();
        if (isset($_POST['length']) && $_POST['length'] != -1)
        {
            $this->db->limit((int) $_POST['length'], (int) $_POST['start']);
        }
        return $this->db->get()->result();
    }

    public function count_filtered()
    {
        $this->_get_datatables_query();
        return $this->db->get()->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table);
        $this->db->where('publish', 1);
        return $this->db->count_all_results();
    }

    public function get_by_id($id)
    {
        $this->db->from($this->table);
        $this->db->where('as_id', (int) $id);
        $this->db->where('publish', 1);
        return $this->db->get()->row();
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
        $this->db->where('as_id', (int) $id);
        $this->db->update($this->table, array('publish' => 0));
    }
}
