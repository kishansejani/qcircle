<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Notification reports named in column A of the client's "App" sheet (one per module).
| Every method gets the range [$s, $e) as 'Y-m-d' dates and returns plain rows; the controller turns them into tables.
| "ym" is always the month of the row ('YYYY-MM'); "label" is what the row is grouped by.
*/
class Notification_Reports_Model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	private function rows($sql, $binds)
	{
		return $this->db->query($sql, $binds)->result_array();
	}

	// Q5 - Task: tasks per Personnel per month (by Date I), and how many are Complete. Only tasks assigned to a Personnel.
	public function task($s, $e)
	{
		return $this->rows("SELECT COALESCE(sh.s_name, '-') AS label, DATE_FORMAT(t.t_start_dt, '%Y-%m') AS ym,
				COUNT(*) AS total, SUM(t.status = 'Complete') AS done
			FROM " . TBL_TASK . " t JOIN " . TBL_STAKEHOLDER . " sh ON sh.s_id = t.t_s_id
			WHERE t.t_start_dt >= ? AND t.t_start_dt < ? GROUP BY label, ym", array($s, $e));
	}

	// Q6 - Schedule: schedule work per Personnel per month, and how many have a Status (work done). Only work assigned to a Personnel.
	public function schedule($s, $e)
	{
		return $this->rows("SELECT COALESCE(sh.s_name, '-') AS label, DATE_FORMAT(sm.sm_date, '%Y-%m') AS ym,
				COUNT(*) AS total, SUM(sm.sm_work_status IS NOT NULL) AS done
			FROM " . TBL_QCIRCLE_SCHEDULE . " sm JOIN " . TBL_STAKEHOLDER . " sh ON sh.s_id = sm.sm_s_id
			WHERE sm.sm_date >= ? AND sm.sm_date < ? GROUP BY label, ym", array($s, $e));
	}

	// Q9 / Q10 - Expense I / II: amount per Head I (and Head II) per month.
	public function expense_heads($which, $s, $e, $sub = FALSE)
	{
		$t = ($which == 1) ? TBL_EXPENSE_1 : TBL_EXPENSE_2;
		$p = ($which == 1) ? 'em1_' : 'em2_';
		$label = $sub ? "CONCAT(COALESCE(h.eh_name, '-'), ' / ', COALESCE(sh.esh_name, '-'))" : "COALESCE(h.eh_name, '-')";
		return $this->rows("SELECT $label AS label, DATE_FORMAT(x.date, '%Y-%m') AS ym, SUM(x.{$p}amount) AS amount
			FROM $t x LEFT JOIN " . TBL_EXP_HEAD . " h ON h.eh_id = x.{$p}eh_id
			LEFT JOIN " . TBL_EXP_SUB_HEAD . " sh ON sh.esh_id = x.{$p}esh_id
			WHERE x.date >= ? AND x.date < ? GROUP BY label, ym", array($s, $e));
	}

	// Q9 / Q10 - every Head I (or Head I / Head II) in the Expense Head file, so the report lists them all, even with no expense.
	public function expense_head_labels($sub = FALSE)
	{
		$sql = $sub
			? "SELECT CONCAT(h.eh_name, ' / ', sh.esh_name) AS label FROM " . TBL_EXP_HEAD . " h JOIN " . TBL_EXP_SUB_HEAD . " sh ON sh.eh_id = h.eh_id WHERE h.publish = '1' AND sh.publish = '1'"
			: "SELECT h.eh_name AS label FROM " . TBL_EXP_HEAD . " h WHERE h.publish = '1'";
		return array_column($this->rows($sql, array()), 'label');
	}

	// Q11 - Income per Product / per Vertical per month.
	public function income($s, $e, $by)
	{
		$label = ($by == 'vertical') ? "COALESCE(v.v_name, '-')" : "COALESCE(p.p_name, '-')";
		return $this->rows("SELECT $label AS label, DATE_FORMAT(i.date, '%Y-%m') AS ym, SUM(i.im_pa_amount) AS amount, SUM(i.im_pa_qty) AS qty
			FROM " . TBL_INCOME . " i LEFT JOIN " . TBL_PRODUCTS . " p ON p.p_id = i.im_p_id
			LEFT JOIN " . TBL_VERTICAL . " v ON v.v_id = p.v_id
			WHERE i.date >= ? AND i.date < ? GROUP BY label, ym", array($s, $e));
	}

	// Q11 - Income per customer (the user the income is booked for) over the whole range.
	public function income_customers($s, $e)
	{
		return $this->rows("SELECT COALESCE(sh.s_code, '-') AS code, COALESCE(sh.s_name, '-') AS label, COUNT(*) AS bills, SUM(i.im_pa_amount) AS amount
			FROM " . TBL_INCOME . " i LEFT JOIN " . TBL_STAKEHOLDER . " sh ON sh.s_id = i.add_uid
			WHERE i.date >= ? AND i.date < ? GROUP BY sh.s_id, code, label ORDER BY amount DESC", array($s, $e));
	}

	// Q11 - Income per customer per month (for the month wise Increase).
	public function income_customers_monthly($s, $e)
	{
		return $this->rows("SELECT COALESCE(sh.s_code, '-') AS code, COALESCE(sh.s_name, '-') AS label, DATE_FORMAT(i.date, '%Y-%m') AS ym, SUM(i.im_pa_amount) AS amount
			FROM " . TBL_INCOME . " i LEFT JOIN " . TBL_STAKEHOLDER . " sh ON sh.s_id = i.add_uid
			WHERE i.date >= ? AND i.date < ? GROUP BY sh.s_id, code, label, ym", array($s, $e));
	}

	// Q12 - Profit per Vertical per month: Income - Expense I - Expense II.
	public function profit_verticals($s, $e)
	{
		return $this->rows("SELECT label, ym, SUM(income) AS income, SUM(exp1) AS exp1, SUM(exp2) AS exp2 FROM (
				SELECT COALESCE(v.v_name, '-') AS label, DATE_FORMAT(i.date, '%Y-%m') AS ym, i.im_pa_amount AS income, 0 AS exp1, 0 AS exp2
				FROM " . TBL_INCOME . " i LEFT JOIN " . TBL_PRODUCTS . " p ON p.p_id = i.im_p_id LEFT JOIN " . TBL_VERTICAL . " v ON v.v_id = p.v_id
				WHERE i.date >= ? AND i.date < ?
				UNION ALL
				SELECT COALESCE(v.v_name, '-'), DATE_FORMAT(x.date, '%Y-%m'), 0, x.em1_amount, 0
				FROM " . TBL_EXPENSE_1 . " x LEFT JOIN " . TBL_VERTICAL . " v ON v.v_id = x.em1_p_id
				WHERE x.date >= ? AND x.date < ?
				UNION ALL
				SELECT COALESCE(v.v_name, '-'), DATE_FORMAT(x.date, '%Y-%m'), 0, 0, x.em2_amount
				FROM " . TBL_EXPENSE_2 . " x LEFT JOIN " . TBL_VERTICAL . " v ON v.v_id = x.em2_p_id
				WHERE x.date >= ? AND x.date < ?
			) z GROUP BY label, ym", array($s, $e, $s, $e, $s, $e));
	}

	// Q14 - Inventory I: Credit (Expense I quantity) and Debit (Income quantity) per Product per month.
	public function inventory($s, $e)
	{
		return $this->rows("SELECT label, vertical, ym, SUM(credit) AS credit, SUM(debit) AS debit FROM (
				SELECT p.p_name AS label, v.v_name AS vertical, DATE_FORMAT(x.date, '%Y-%m') AS ym, x.em1_qty AS credit, 0 AS debit
				FROM " . TBL_EXPENSE_1 . " x JOIN " . TBL_PRODUCTS . " p ON p.p_id = x.em1_sp_id LEFT JOIN " . TBL_VERTICAL . " v ON v.v_id = p.v_id
				WHERE x.date >= ? AND x.date < ?
				UNION ALL
				SELECT p.p_name, v.v_name, DATE_FORMAT(i.date, '%Y-%m'), 0, i.im_pa_qty
				FROM " . TBL_INCOME . " i JOIN " . TBL_PRODUCTS . " p ON p.p_id = i.im_p_id LEFT JOIN " . TBL_VERTICAL . " v ON v.v_id = p.v_id
				WHERE i.date >= ? AND i.date < ?
			) z GROUP BY label, vertical, ym", array($s, $e, $s, $e));
	}

	// Stock (Inventory I Credit - Debit) of every product up to $e.
	public function stock_until($e)
	{
		return $this->rows("SELECT p.p_id, p.p_name AS label, v.v_name AS vertical, p.p_qty AS order_level,
				COALESCE((SELECT SUM(x.em1_qty) FROM " . TBL_EXPENSE_1 . " x WHERE x.em1_sp_id = p.p_id AND x.date < ?), 0)
				- COALESCE((SELECT SUM(i.im_pa_qty) FROM " . TBL_INCOME . " i WHERE i.im_p_id = p.p_id AND i.date < ?), 0) AS balance
			FROM " . TBL_PRODUCTS . " p LEFT JOIN " . TBL_VERTICAL . " v ON v.v_id = p.v_id
			WHERE p.publish = '1' ORDER BY v.v_name, p.p_name", array($e, $e));
	}

	// Q16 - Feedback: every feedback score with its vertical and date (same sources the Feedback module averages).
	public function feedback($s, $e)
	{
		$pa = TBL_PA; $v = TBL_VERTICAL; $p = TBL_PRODUCTS;
		$sql = "SELECT COALESCE(vv.v_name, '-') AS label, DATE_FORMAT(z.dt, '%Y-%m') AS ym, AVG(z.score) AS average, COUNT(*) AS number FROM (
				SELECT 2 AS v_id, p_od_feedback AS score, p_od_feedback_date_time AS dt FROM $pa WHERE p_od_feedback IS NOT NULL AND p_ol_p_id IS NOT NULL
				UNION ALL SELECT 7, p_od_feedback, p_od_feedback_date_time FROM $pa WHERE p_od_feedback IS NOT NULL AND p_of_p_id IS NOT NULL
				UNION ALL SELECT 4, sy_feedback, sy_feedback_date_time FROM " . TBL_COUNSELLING . " WHERE sy_feedback IS NOT NULL
				UNION ALL SELECT 11, t_feedback, t_feedback_date_time FROM " . TBL_TRAVEL . " WHERE t_feedback IS NOT NULL
				UNION ALL SELECT pp.v_id, sp.s_feedback, sp.s_feedback_date_time FROM " . TBL_SPACE . " sp JOIN $p pp ON pp.p_id = sp.s_company_name WHERE sp.s_feedback IS NOT NULL AND sp.publish = '1'
				UNION ALL SELECT 1, bt_feedback, bt_feedback_date_time FROM " . TBL_BLOOD_TEST . " WHERE bt_feedback IS NOT NULL
				UNION ALL SELECT 3, pa_feedback, pa_feedback_date_time FROM $pa WHERE pa_feedback IS NOT NULL
				UNION ALL SELECT 5, p_ph_feedback, p_ph_feedback_date_time FROM $pa WHERE p_ph_feedback IS NOT NULL AND p_ph_vertical_short_code = 'HP'
				UNION ALL SELECT 8, p_ph_feedback, p_ph_feedback_date_time FROM $pa WHERE p_ph_feedback IS NOT NULL AND p_ph_vertical_short_code = 'PY'
				UNION ALL SELECT pp.v_id, o.o_p_feedback, o.o_p_feedback_date_time FROM " . TBL_AGRI_ORDER . " o JOIN $p pp ON pp.p_id = o.o_p_id WHERE o.o_p_feedback IS NOT NULL
			) z LEFT JOIN $v vv ON vv.v_id = z.v_id
			WHERE z.dt >= ? AND z.dt < ? GROUP BY label, ym";
		return $this->rows($sql, array($s, $e));
	}

	// QA1 - Patient Appointment: appointments and average In -> Out minutes per Doctor per month.
	public function appointment_duration($s, $e)
	{
		return $this->rows("SELECT COALESCE(d.s_name, '-') AS label, DATE_FORMAT(pa.pa_date, '%Y-%m') AS ym, COUNT(*) AS number,
				AVG(TIME_TO_SEC(TIMEDIFF(pa.pa_out_time, pa.pa_in_time)) / 60) AS minutes
			FROM " . TBL_PA . " pa LEFT JOIN " . TBL_STAKEHOLDER . " d ON d.s_id = pa.pa_doctor
			WHERE pa.pa_date >= ? AND pa.pa_date < ? AND pa.pa_in_time IS NOT NULL AND pa.pa_out_time IS NOT NULL AND pa.pa_out_time > pa.pa_in_time
			GROUP BY label, ym", array($s, $e));
	}

	// QA1 - appointments per day (all patients of the day).
	public function appointments_per_day($s, $e)
	{
		return $this->rows("SELECT DATE(pa.pa_date) AS day, COUNT(*) AS number FROM " . TBL_PA . " pa
			WHERE pa.pa_date >= ? AND pa.pa_date < ? GROUP BY day", array($s, $e));
	}

	// QA1 - Doctors on leave per day (Leave, published; only stakeholders of type Doctor).
	public function doctor_leaves($s, $e)
	{
		return $this->rows("SELECT DISTINCT l.l_s_id AS s_id, l.l_dt AS day FROM " . TBL_LEAVE . " l
			JOIN " . TBL_STAKEHOLDER . " s ON s.s_id = l.l_s_id
			WHERE s.s_type = 'Doctor' AND l.publish = '1' AND l.l_dt >= ? AND l.l_dt < ?", array($s, $e));
	}

	// QA1 - every Doctor (type Doctor, or anyone who saw a patient in the range) and the patients they saw.
	public function appointment_doctors($s, $e)
	{
		return $this->rows("SELECT s.s_id, s.s_name AS label, COUNT(pa.pa_id) AS number FROM " . TBL_STAKEHOLDER . " s
			LEFT JOIN " . TBL_PA . " pa ON pa.pa_doctor = s.s_id AND pa.pa_date >= ? AND pa.pa_date < ?
			WHERE s.s_type = 'Doctor' OR s.s_id IN (SELECT x.pa_doctor FROM " . TBL_PA . " x WHERE x.pa_date >= ? AND x.pa_date < ?)
			GROUP BY s.s_id, s.s_name", array($s, $e, $s, $e));
	}

	// QA6 - Dilation: minutes from start of Dilation to its last step, per patient.
	public function dilation($s, $e)
	{
		return $this->rows("SELECT DATE_FORMAT(pa.pa_dilation_date, '%Y-%m') AS ym,
				TIMESTAMPDIFF(SECOND, pa.pa_dilation_date, COALESCE(pa.pa_dilation3, pa.pa_dilation2, pa.pa_dilation1)) / 60 AS minutes
			FROM " . TBL_PA . " pa
			WHERE pa.pa_dilation = 'Yes' AND pa.pa_dilation_date >= ? AND pa.pa_dilation_date < ?", array($s, $e));
	}

	// QA10 - Diagnostic Test / QA11 - Blood Collection: tests per product per month, accepted, amount.
	public function tests($which, $s, $e)
	{
		$t = ($which == 'blood') ? TBL_BLOOD_TEST : TBL_DIAGNOSIS_TEST;
		$c = ($which == 'blood') ? 'bt_' : 'dt_';
		return $this->rows("SELECT COALESCE(p.p_name, '-') AS label, DATE_FORMAT(x.date, '%Y-%m') AS ym, COUNT(*) AS number,
				SUM(x.{$c}accept = 'Yes') AS accepted, SUM(x.{$c}price) AS amount
			FROM $t x LEFT JOIN " . TBL_PRODUCTS . " p ON p.p_id = x.{$c}test
			WHERE x.date >= ? AND x.date < ? GROUP BY label, ym", array($s, $e));
	}

	// QA12 - Diagnosis Referral: referrals per Diagnosis per month.
	public function referrals($s, $e)
	{
		return $this->rows("SELECT COALESCE(d.d_name, '-') AS label, DATE_FORMAT(r.pa_dr_date, '%Y-%m') AS ym, COUNT(*) AS number
			FROM " . TBL_DIAGNOSIS_REFERRAL . " r LEFT JOIN " . TBL_DIAGNOSIS . " d ON d.d_id = r.pa_dr_d_id
			WHERE r.pa_dr_date >= ? AND r.pa_dr_date < ? GROUP BY label, ym", array($s, $e));
	}

	// QA13 / QA14 / QA18 - products sold from the patient appointment (Optical Lens, Optical Frame, Pharmacy).
	public function pa_products($kind, $s, $e)
	{
		$f = array('lens' => 'p_ol_', 'frame' => 'p_of_', 'pharmacy' => 'p_ph_');
		$c = $f[$kind];
		return $this->rows("SELECT COALESCE(p.p_name, '-') AS label, DATE_FORMAT(COALESCE(pa.{$c}date, pa.pa_date), '%Y-%m') AS ym,
				COUNT(*) AS number, SUM(pa.{$c}p_qty) AS qty, SUM(pa.{$c}p_amount) AS amount
				" . ($kind == 'pharmacy' ? ", SUM(pa.p_ph_accept = 'Yes') AS accepted" : "") . "
			FROM " . TBL_PA . " pa LEFT JOIN " . TBL_PRODUCTS . " p ON p.p_id = pa.{$c}p_id
			WHERE pa.{$c}p_id IS NOT NULL AND COALESCE(pa.{$c}date, pa.pa_date) >= ? AND COALESCE(pa.{$c}date, pa.pa_date) < ?
			GROUP BY label, ym", array($s, $e));
	}

	// QA15 - Optical Delivery: deliveries per month and days from the appointment to the delivery.
	public function deliveries($s, $e)
	{
		return $this->rows("SELECT DATE_FORMAT(pa.p_od_date, '%Y-%m') AS ym, COUNT(*) AS number,
				AVG(NULLIF(GREATEST(DATEDIFF(pa.p_od_date, COALESCE(pa.p_ol_date, pa.p_of_date, pa.pa_date)), -1), -1)) AS days,
				SUM(pa.p_od_delivery2 = 'Yes') AS delivered
			FROM " . TBL_PA . " pa WHERE pa.p_od_id IS NOT NULL AND pa.p_od_date >= ? AND pa.p_od_date < ? GROUP BY ym", array($s, $e));
	}

	// QA15 - Conversion: Refraction II patients of the month, and how many of them accepted the Optical Delivery.
	public function delivery_conversion($s, $e)
	{
		return $this->db->query("SELECT COUNT(*) AS total, SUM(pa.p_od_accept = 'Yes') AS converted
			FROM " . TBL_PA . " pa WHERE pa.p_r2_id IS NOT NULL AND COALESCE(pa.p_r2_date, pa.pa_date) >= ? AND COALESCE(pa.p_r2_date, pa.pa_date) < ?", array($s, $e))->row_array();
	}

	// QA16 - Counselling grouped by Product, Doctor or Surgery (accepted counselling = goes to surgery).
	public function counselling($s, $e, $by)
	{
		$join = "LEFT JOIN " . TBL_PRODUCTS . " p ON p.p_id = c.cg_qp_id LEFT JOIN " . TBL_STAKEHOLDER . " d ON d.s_id = c.dr_d_r_id";
		$label = ($by == 'doctor') ? "COALESCE(d.s_name, '-')" : "COALESCE(p.p_name, '-')";
		$where = ($by == 'surgery') ? " AND c.cg_accept = 'Yes'" : "";
		return $this->rows("SELECT $label AS label, DATE_FORMAT(COALESCE(c.cg_date_2, c.date), '%Y-%m') AS ym, COUNT(*) AS number,
				SUM(c.cg_accept = 'Yes') AS accepted, SUM(c.cg_rate) AS amount
			FROM " . TBL_COUNSELLING . " c $join
			WHERE c.publish = '1' AND COALESCE(c.cg_date_2, c.date) >= ? AND COALESCE(c.cg_date_2, c.date) < ? $where GROUP BY label, ym", array($s, $e));
	}

	// QB1 - Order: orders per Product, with subscription and retail (no subscription) orders.
	public function orders($s, $e)
	{
		return $this->rows("SELECT COALESCE(p.p_name, '-') AS label, COUNT(*) AS number,
				SUM(o.o_p_subscribe IS NOT NULL AND o.o_p_subscribe <> '' AND o.o_p_subscribe <> 'No') AS subscription,
				SUM(o.o_p_qty) AS qty, SUM(o.o_p_amount) AS amount
			FROM " . TBL_AGRI_ORDER . " o LEFT JOIN " . TBL_PRODUCTS . " p ON p.p_id = o.o_p_id
			WHERE o.date >= ? AND o.date < ? GROUP BY label ORDER BY number DESC", array($s, $e));
	}

	// QC1 - Profit (Space): investments per Company with Engagement Days and Profit (same formula as the module).
	public function space($s, $e)
	{
		return $this->rows("SELECT COALESCE(p.p_name, '-') AS label, COUNT(*) AS number,
				AVG(DATEDIFF(sp.s_date_2, sp.date)) AS days,
				SUM(CASE WHEN sp.s_amount_1_cust > 0 AND sp.s_amount_1_comp > 0
					THEN (sp.s_amount_1_cust / sp.s_amount_1_comp) * sp.s_amount_2_comp - sp.s_amount_1_cust ELSE 0 END) AS profit,
				SUM(sp.s_amount_1_cust) AS invested
			FROM " . TBL_SPACE . " sp LEFT JOIN " . TBL_PRODUCTS . " p ON p.p_id = sp.s_company_name
			WHERE sp.publish = '1' AND sp.date >= ? AND sp.date < ? GROUP BY label ORDER BY profit DESC", array($s, $e));
	}

	// QD1 - Preference: travel preferences per Location per month.
	public function preferences($s, $e)
	{
		return $this->rows("SELECT COALESCE(l.p_name, '-') AS label, DATE_FORMAT(t.date, '%Y-%m') AS ym, COUNT(*) AS number, SUM(t.t_amount) AS amount
			FROM " . TBL_TRAVEL . " t LEFT JOIN " . TBL_PRODUCTS . " l ON l.p_id = t.t_l_id
			WHERE t.publish = '1' AND t.date >= ? AND t.date < ? GROUP BY label, ym", array($s, $e));
	}
}
