<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_Two_Model extends CI_Model
{
    var $table = 'agri_order_two';
    var $column_order = array('o.add_date', 'ci.city_name', 'o.ao_lease', 'o.ao_quadrant', 'pw.p_name', 'ps.p_name', 'pm.p_name', 'o.ao_feedback', null);
    var $column_search = array('co.name', 'st.state_name', 'ci.city_name', 'o.ao_lease', 'o.ao_quadrant', 'pw.p_name', 'ps.p_name', 'pm.p_name', 'o.ao_feedback');
    var $order = array('o.ao_id' => 'desc');

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->ensure_table();
    }

    private function ensure_table()
    {
        $sql = "CREATE TABLE IF NOT EXISTS `agri_order_two` (
            `ao_id` int(11) NOT NULL AUTO_INCREMENT,
            `ao_country_id` int(11) DEFAULT NULL,
            `ao_state_id` int(11) DEFAULT NULL,
            `ao_city_id` int(11) DEFAULT NULL,
            `ao_lease` varchar(255) DEFAULT NULL,
            `ao_quadrant` varchar(100) DEFAULT NULL,
            `ao_winter_product_id` int(11) DEFAULT NULL,
            `ao_winter_income` decimal(12,2) NOT NULL DEFAULT 0.00,
            `ao_summer_product_id` int(11) DEFAULT NULL,
            `ao_summer_income` decimal(12,2) NOT NULL DEFAULT 0.00,
            `ao_monsoon_product_id` int(11) DEFAULT NULL,
            `ao_monsoon_income` decimal(12,2) NOT NULL DEFAULT 0.00,
            `ao_feedback` text DEFAULT NULL,
            `add_uid` int(11) DEFAULT NULL,
            `add_date` datetime DEFAULT NULL,
            `update_uid` int(11) DEFAULT NULL,
            `update_date` datetime DEFAULT NULL,
            `publish` tinyint(1) NOT NULL DEFAULT 1,
            `status` tinyint(1) NOT NULL DEFAULT 1,
            PRIMARY KEY (`ao_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        $this->db->query($sql);
    }

    private function _get_datatables_query()
    {
        $this->db->select('o.*, co.name AS country_name, st.state_name, ci.city_name, pw.p_name AS winter_product, ps.p_name AS summer_product, pm.p_name AS monsoon_product');
        $this->db->from($this->table . ' o');
        $this->db->join('countries co', 'co.id = o.ao_country_id', 'left');
        $this->db->join('states st', 'st.id = o.ao_state_id', 'left');
        $this->db->join('cities ci', 'ci.id = o.ao_city_id', 'left');
        $this->db->join(TBL_PRODUCTS . ' pw', 'pw.p_id = o.ao_winter_product_id', 'left');
        $this->db->join(TBL_PRODUCTS . ' ps', 'ps.p_id = o.ao_summer_product_id', 'left');
        $this->db->join(TBL_PRODUCTS . ' pm', 'pm.p_id = o.ao_monsoon_product_id', 'left');
        $this->db->where('o.publish', 1);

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
        $this->db->where('ao_id', (int) $id);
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
        $this->db->where('ao_id', (int) $id);
        $this->db->update($this->table, array('publish' => 0));
    }

    public function get_location_report()
    {
        $rows = $this->db->query(
            "SELECT o.*, co.name AS country_name, st.state_name, ci.city_name,
                    pw.p_name AS winter_product, ps.p_name AS summer_product, pm.p_name AS monsoon_product
             FROM {$this->table} o
             LEFT JOIN countries co ON co.id = o.ao_country_id
             LEFT JOIN states st ON st.id = o.ao_state_id
             LEFT JOIN cities ci ON ci.id = o.ao_city_id
             LEFT JOIN " . TBL_PRODUCTS . " pw ON pw.p_id = o.ao_winter_product_id
             LEFT JOIN " . TBL_PRODUCTS . " ps ON ps.p_id = o.ao_summer_product_id
             LEFT JOIN " . TBL_PRODUCTS . " pm ON pm.p_id = o.ao_monsoon_product_id
             WHERE o.publish = 1"
        )->result();

        $grouped = array();
        foreach ($rows as $r)
        {
            $loc_parts = array_filter(array($r->city_name, $r->state_name, $r->country_name));
            $loc_key = !empty($loc_parts) ? implode(', ', $loc_parts) : 'Unspecified Location';

            if (!isset($grouped[$loc_key]))
            {
                $grouped[$loc_key] = array(
                    'location' => $loc_key,
                    'entries'  => 0,
                    'income'   => 0.0,
                    'products' => array(),
                    'seasons'  => array('Winter' => 0.0, 'Summer' => 0.0, 'Monsoon' => 0.0),
                );
            }

            $grouped[$loc_key]['entries']++;
            $w_inc = (float) $r->ao_winter_income;
            $s_inc = (float) $r->ao_summer_income;
            $m_inc = (float) $r->ao_monsoon_income;
            $grouped[$loc_key]['income'] += ($w_inc + $s_inc + $m_inc);
            $grouped[$loc_key]['seasons']['Winter'] += $w_inc;
            $grouped[$loc_key]['seasons']['Summer'] += $s_inc;
            $grouped[$loc_key]['seasons']['Monsoon'] += $m_inc;

            foreach (array(
                array($r->winter_product, $w_inc),
                array($r->summer_product, $s_inc),
                array($r->monsoon_product, $m_inc),
            ) as $pair)
            {
                if (!empty($pair[0]))
                {
                    if (!isset($grouped[$loc_key]['products'][$pair[0]]))
                    {
                        $grouped[$loc_key]['products'][$pair[0]] = 0.0;
                    }
                    $grouped[$loc_key]['products'][$pair[0]] += $pair[1];
                }
            }
        }

        $result = array();
        foreach ($grouped as $g)
        {
            $best_product = '-';
            if (!empty($g['products']))
            {
                arsort($g['products']);
                $top_name = key($g['products']);
                $top_val = current($g['products']);
                $best_product = $top_name . ($top_val > 0 ? ' (' . number_format($top_val, 2) . ')' : '');
            }

            arsort($g['seasons']);
            $best_season = key($g['seasons']);
            $best_season_val = current($g['seasons']);
            $report_result = $best_season_val > 0
                ? 'Top Season: ' . $best_season . ' (' . number_format($best_season_val, 2) . ') | Entries: ' . $g['entries']
                : 'Entries: ' . $g['entries'];

            $result[] = array(
                'location'      => $g['location'],
                'best_product'  => $best_product,
                'income'        => number_format($g['income'], 2),
                'report_result' => $report_result,
            );
        }

        return $result;
    }
}
