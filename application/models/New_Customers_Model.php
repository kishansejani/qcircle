<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Q1 - Stakeholder report: "New Customers - One Month".
| A customer is every registered stakeholder except the Administrator.
| The joining date is add_date (falls back to the `date` column when add_date is empty).
*/
class New_Customers_Model extends CI_Model
{
	const JOINED = 'COALESCE(s.add_date, s.date)';

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	private function customers()
	{
		$this->db->from(TBL_STAKEHOLDER . ' s');
		$this->db->where('s.s_type !=', 'Admin');
	}

	// Raw condition on the joining date; the value is escaped.
	private function joined($operator, $value)
	{
		$this->db->where(self::JOINED . ' ' . $operator . ' ' . $this->db->escape($value), NULL, FALSE);
	}

	// Customers who joined before $start ('Y-m-d H:i:s').
	public function count_before($start)
	{
		$this->customers();
		$this->joined('<', $start);
		return (int) $this->db->count_all_results();
	}

	// Customers who joined in [$start, $end).
	public function count_between($start, $end)
	{
		$this->customers();
		$this->joined('>=', $start);
		$this->joined('<', $end);
		return (int) $this->db->count_all_results();
	}

	// Q4 - Leave: number of leaves per person per month (by leave date) in [$start, $end).
	public function leave_counts($start, $end)
	{
		$this->db->select("l.l_s_id AS s_id, DATE_FORMAT(l.l_dt, '%Y-%m') AS ym, COUNT(*) AS leaves", FALSE);
		$this->db->from(TBL_LEAVE . ' l');
		$this->db->where('l.l_dt >=', substr($start, 0, 10));
		$this->db->where('l.l_dt <', substr($end, 0, 10));
		$this->db->group_by(array('l.l_s_id', 'ym'));
		return $this->db->get()->result();
	}

	// People in the leave report: every Personnel and Doctor, plus anyone else who took a leave in the range.
	public function leave_people($start, $end)
	{
		$sql = "SELECT s.s_id, s.s_code, s.s_name, s.s_type FROM " . TBL_STAKEHOLDER . " s"
			. " WHERE s.s_type IN ('Personnel', 'Doctor')"
			. " OR s.s_id IN (SELECT l.l_s_id FROM " . TBL_LEAVE . " l WHERE l.l_dt >= ? AND l.l_dt < ?)"
			. " ORDER BY s.s_name";
		return $this->db->query($sql, array(substr($start, 0, 10), substr($end, 0, 10)))->result();
	}
}
