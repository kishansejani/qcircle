<?php defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Notification page (menu: Qcircle > Notification), Administrator only. One report per module of the client's sheet.
| First report: Q1 - Stakeholder "New Customers - One Month".
| For the chosen month, or From - To months: customers before the first month, how many joined in the
| range, the percentage increase (new / before x 100), and one row per month.
| Second report in the dropdown: Q4 - Leave "Average - Four Month" (leaves per person per month, total, average).
| Administrator only, like the rest of the Qcircle menu.
*/
class Notification extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('validated') != true)
		{
			redirect('login');
		}
		if(!is_admin_user())
		{
			show_error('You are not allowed to view this report.', 403, 'Access denied');
		}
		$this->load->model('Notification_Model', 'report');
		$this->load->model('Notification_Reports_Model', 'nr');
	}

	// URL: notification/<report>?from=YYYY-MM&to=YYYY-MM  (e.g. notification/schedule)
	public function index($report = NULL)
	{
		date_default_timezone_set('Asia/Calcutta');

		// Which report: the dropdown in front of the month filter.
		$reports = self::reports();
		if($report === NULL)
		{
			$report = $this->input->get('report');
		}
		if(!is_string($report) OR !isset($reports[$report]))
		{
			$report = 'stakeholder';
		}

		// Months to report on: ?from=YYYY-MM&to=YYYY-MM. Only "from" given = that one month.
		// Default: the current month (New Customers - One Month), the last four months (Average - Four Month).
		$from = $this->valid_month($this->input->get('from'));
		$to = $this->valid_month($this->input->get('to'));
		$defaults = self::default_months();
		if($from === NULL && $to === NULL && isset($defaults[$report]) && $defaults[$report] > 1)
		{
			$from = date('Y-m', strtotime(date('Y-m-01') . ' -' . ($defaults[$report] - 1) . ' month'));
			$to = date('Y-m');
		}
		if($from === NULL)
		{
			$from = ($to !== NULL) ? $to : date('Y-m');
		}
		if($to === NULL)
		{
			$to = $from;
		}
		if($to < $from)
		{
			list($from, $to) = array($to, $from);
		}
		$start = $from . '-01 00:00:00';
		$end = date('Y-m-01 00:00:00', strtotime($to . '-01 +1 month'));

		$data['reports'] = $reports;
		$data['report'] = $report;
		$data['from'] = $from;
		$data['to'] = ($to === $from) ? '' : $to;
		$data['from_label'] = date('F Y', strtotime($start));
		$data['range_label'] = ($to === $from) ? $data['from_label'] : date('M Y', strtotime($start)) . ' - ' . date('M Y', strtotime($to . '-01'));
		$data['to_label'] = date('F Y', strtotime($to . '-01'));
		$data['months'] = $this->months($start, $end);

		$data['default_months'] = isset($defaults[$report]) ? $defaults[$report] : 1;
		if($report === 'leave')
		{
			$this->leave_average($data, $start, $end);
		}
		elseif($report === 'stakeholder')
		{
			$this->new_customers($data, $start, $end);
		}
		else
		{
			// Every other report: cards + tables built by the method named after the report key.
			$data['generic'] = $this->plain($this->{'r_' . str_replace('-', '_', $report)}($data['months'], substr($start, 0, 10), substr($end, 0, 10)), $data['months']);
		}

		$data['page_title'] = "Notification - Q Circle";
		$data['heading'] = "Notification";
		$data['main_content'] = 'Masters/notification';
		$this->load->view('main_content', $data);
	}

	// Reports listed in the dropdown (Excel sheet names).
	public static function reports()
	{
		return array(
			'stakeholder' => 'Stakeholder',
			'leave' => 'Leave',
			'task' => 'Task',
			'schedule' => 'Schedule',
			'expense-i' => 'Expense I',
			'expense-ii' => 'Expense II',
			'income' => 'Income',
			'profit' => 'Profit',
			'inventory-i' => 'Inventory I',
			'feedback' => 'Feedback',
			'patient-appointment' => 'Patient Appointment',
			'dilation' => 'Dilation',
			'diagnostic-test' => 'Diagnostic Test',
			'blood-collection' => 'Blood Collection',
			'diagnosis-referral' => 'Diagnosis - Referral',
			'optical-lens' => 'Optical Lens',
			'optical-frame' => 'Optical Frame',
			'optical-delivery' => 'Optical Delivery',
			'counselling' => 'Counselling',
			'pharmacy' => 'Pharmacy',
			'order' => 'Order',
			'space-profit' => 'Profit (Company)',
			'preference' => 'Preference',
			'product' => 'Product',
		);
	}

	// Months shown when no month is picked: from the report name in the sheet ("Six Month", "Three Month", ...).
	public static function default_months()
	{
		return array(
			'stakeholder' => 1, 'leave' => 4, 'task' => 6, 'schedule' => 3, 'expense-i' => 3, 'expense-ii' => 3,
			'income' => 6, 'profit' => 1, 'inventory-i' => 3, 'feedback' => 3, 'patient-appointment' => 3, 'dilation' => 3,
			'diagnostic-test' => 6, 'blood-collection' => 4, 'diagnosis-referral' => 6, 'optical-lens' => 1, 'optical-frame' => 1,
			'optical-delivery' => 3, 'counselling' => 3, 'pharmacy' => 4, 'order' => 3, 'space-profit' => 6, 'preference' => 6, 'product' => 1,
		);
	}

	// Q1 - Stakeholder: customers before the first month, new in the range, increase, one row per month.
	private function new_customers(&$data, $start, $end)
	{
		$before = $this->report->count_before($start);
		$new = $this->report->count_between($start, $end);
		$data['before'] = $before;
		$data['new'] = $new;
		$data['total'] = $before + $new;
		$data['growth'] = ($before > 0) ? round($new / $before * 100, 2) : NULL; // NULL: nothing to compare with

		$trend = array();
		foreach($data['months'] as $m)
		{
			$m_before = $this->report->count_before($m['start']);
			$m_new = $this->report->count_between($m['start'], $m['end']);
			$trend[] = array(
				'label' => $m['label'],
				'before' => $m_before,
				'new' => $m_new,
				'total' => $m_before + $m_new,
				'growth' => ($m_before > 0) ? round($m_new / $m_before * 100, 2) : NULL,
			);
		}
		$data['trend'] = $trend;
	}

	// Q4 - Leave "Average - Four Month": leaves of every person in each selected month, total and average per month.
	private function leave_average(&$data, $start, $end)
	{
		$counts = array();
		foreach($this->report->leave_counts($start, $end) as $r)
		{
			$counts[$r->s_id][$r->ym] = (int) $r->leaves;
		}

		$month_count = count($data['months']);
		$people = array();
		$month_totals = array_fill_keys(array_column($data['months'], 'ym'), 0);
		foreach($this->report->leave_people($start, $end) as $p)
		{
			$per_month = array();
			$total = 0;
			foreach($data['months'] as $m)
			{
				$n = isset($counts[$p->s_id][$m['ym']]) ? $counts[$p->s_id][$m['ym']] : 0;
				$per_month[] = $n;
				$total += $n;
				$month_totals[$m['ym']] += $n;
			}
			$people[] = array(
				'code' => $p->s_code,
				'name' => $p->s_name,
				'type' => $p->s_type,
				'months' => $per_month,
				'total' => $total,
				'average' => round($total / $month_count, 2),
			);
		}

		$grand = array_sum($month_totals);
		$data['people'] = $people;
		$data['month_totals'] = array_values($month_totals);
		$data['leave_total'] = $grand;
		$data['leave_average'] = round($grand / $month_count, 2);
		$data['people_count'] = count($people);
		$data['person_average'] = count($people) ? round($grand / $month_count / count($people), 2) : 0;
	}

	// Each month between $start and $end: ym, label, start, end.
	private function months($start, $end)
	{
		$months = array();
		for($m_start = $start; $m_start < $end; $m_start = $m_end)
		{
			$m_end = date('Y-m-01 00:00:00', strtotime($m_start . ' +1 month'));
			$months[] = array('ym' => date('Y-m', strtotime($m_start)), 'label' => date('M Y', strtotime($m_start)), 'start' => $m_start, 'end' => $m_end);
		}
		return $months;
	}

	/* ---------- Report builders (one per report key, "r_" + key). Each returns cards + tables for the view. ---------- */

	private function card($label, $value, $sub = '')
	{
		return array('label' => $label, 'value' => $value, 'sub' => $sub);
	}

	private function n($value, $decimals = 0)
	{
		return number_format((float) $value, $decimals);
	}

	private function pct($part, $whole)
	{
		return ($whole > 0) ? number_format($part / $whole * 100, 2) . ' %' : '—';
	}

	// Rows (label, ym, $field) -> table: label | one column per month | Total.
	private function pivot($title, $label_head, $rows, $months, $field, $decimals = 0, $extra = NULL)
	{
		$by = array();
		foreach($rows as $r)
		{
			$by[$r['label']][$r['ym']] = (isset($by[$r['label']][$r['ym']]) ? $by[$r['label']][$r['ym']] : 0) + (float) $r[$field];
		}
		ksort($by);
		$head = array($label_head);
		foreach($months as $m) $head[] = $m['label'];
		$head[] = 'Total';
		if($extra) $head[] = $extra['head'];
		$out = array();
		$month_totals = array_fill(0, count($months), 0);
		$grand = 0;
		foreach($by as $label => $vals)
		{
			$row = array($label);
			$total = 0;
			foreach($months as $i => $m)
			{
				$v = isset($vals[$m['ym']]) ? $vals[$m['ym']] : 0;
				$row[] = $this->n($v, $decimals);
				$total += $v;
				$month_totals[$i] += $v;
			}
			$row[] = $this->n($total, $decimals);
			if($extra) $row[] = call_user_func($extra['value'], $label, $total);
			$grand += $total;
			$out[] = $row;
		}
		$foot = array('Total');
		foreach($month_totals as $t) $foot[] = $this->n($t, $decimals);
		$foot[] = $this->n($grand, $decimals);
		if($extra) $foot[] = call_user_func($extra['value'], NULL, $grand);
		return array('title' => $title, 'head' => $head, 'rows' => $out, 'foot' => $foot, 'left' => 1, 'grand' => $grand, 'months' => TRUE);
	}

	// Rows (ym, ...) -> one row per month.
	private function by_month($rows, $months)
	{
		$by = array();
		foreach($rows as $r) $by[$r['ym']] = $r;
		$out = array();
		foreach($months as $m) $out[$m['label']] = isset($by[$m['ym']]) ? $by[$m['ym']] : array();
		return $out;
	}

	private function last_month($months)
	{
		$last = end($months);
		return array($last['start'] ? substr($last['start'], 0, 10) : '', substr($last['end'], 0, 10), $last['label']);
	}

	private function previous_month($months)
	{
		$last = end($months);
		$prev_start = date('Y-m-01', strtotime($last['start'] . ' -1 month'));
		return array($prev_start, substr($last['start'], 0, 10), date('M Y', strtotime($prev_start)));
	}

	// Q5 - Task: "Task Completed - Six Month".
	private function r_task($months, $s, $e)
	{
		return $this->completed_only($this->completed_report('Task', 'Personnel', $this->nr->task($s, $e), $months), $months);
	}

	// Q6 - Schedule: "Task Completed - Three Month".
	private function r_schedule($months, $s, $e)
	{
		return $this->completed_only($this->completed_report('Schedule', 'Personnel', $this->nr->schedule($s, $e), $months), $months);
	}

	// Task / Schedule show only the "Completed – per Personnel" table (Personnel | Total | Completed %).
	private function completed_only($r, $months)
	{
		$r['tables'] = array($r['tables'][0]);
		return $r;
	}

	// Short layout used by every report: no button, note, cards or table headings,
	// and no month columns in tables that have one column per month ('months' => TRUE).
	private function plain($r, $months)
	{
		$r['plain'] = TRUE;
		$r['cards'] = array();
		$cut = count($months);
		foreach($r['tables'] as $ti => $t)
		{
			$t['title'] = '';
			if(!empty($t['months']))
			{
				array_splice($t['head'], 1, $cut);
				foreach($t['rows'] as $i => $row) array_splice($t['rows'][$i], 1, $cut);
				if(!empty($t['foot'])) array_splice($t['foot'], 1, $cut);
			}
			// Columns asked to be hidden by name (e.g. 'drop' => array('Total')).
			if(!empty($t['drop']))
			{
				foreach(array_reverse(array_keys(array_intersect($t['head'], $t['drop']))) as $ci)
				{
					array_splice($t['head'], $ci, 1);
					foreach($t['rows'] as $i => $row) array_splice($t['rows'][$i], $ci, 1);
					if(!empty($t['foot'])) array_splice($t['foot'], $ci, 1);
				}
			}
			$r['tables'][$ti] = $t;
		}
		return $r;
	}

	private function completed_report($what, $who, $rows, $months)
	{
		$dones = array();
		$all = 0; $done = 0;
		foreach($rows as $r)
		{
			$dones[$r['label']] = (isset($dones[$r['label']]) ? $dones[$r['label']] : 0) + $r['done'];
			$all += $r['total']; $done += $r['done'];
		}
		// Total = tasks assigned to the personnel; Completed % = completed ÷ assigned × 100.
		$completed = $this->pivot("Completed – per $who", $who, $rows, $months, 'total', 0, array('head' => 'Completed %', 'value' => function ($label, $total) use ($dones, $done) {
			return $this->pct(($label === NULL) ? $done : $dones[$label], $total);
		}));
		$given = $this->pivot("$what given – per $who", $who, $rows, $months, 'total');
		return array(
			'cards' => array(
				$this->card($what, $this->n($all), 'in the selected months'),
				$this->card('Completed', $this->n($done), ''),
				$this->card('Pending', $this->n($all - $done), ''),
				$this->card('Completed %', $this->pct($done, $all), 'completed ÷ all × 100'),
			),
			'tables' => array($completed, $given),
			'note' => ($what == 'Task') ? 'Completed = Task Status "Complete". Month = Date I of the task.' : 'Completed = Schedule with a Status filled in. Month = schedule date.',
		);
	}

	// Q9 - Expense I / Q10 - Expense II: "Head Split - Three Month".
	private function r_expense_i($months, $s, $e) { return $this->head_split(1, $months, $s, $e); }
	private function r_expense_ii($months, $s, $e) { return $this->head_split(2, $months, $s, $e); }

	// Every Head from the Expense Head file gets a row: Heads with no expense in the months show 0.
	private function all_heads($rows, $sub, $months)
	{
		$have = array_flip(array_column($rows, 'label'));
		$first = reset($months);
		foreach($this->nr->expense_head_labels($sub) as $label)
		{
			if(!isset($have[$label])) $rows[] = array('label' => $label, 'ym' => $first['ym'], 'amount' => 0);
		}
		return $rows;
	}

	private function head_split($which, $months, $s, $e)
	{
		$rows = $this->nr->expense_heads($which, $s, $e);
		$grand = 0; $head_totals = array();
		foreach($rows as $r) { $grand += $r['amount']; $head_totals[$r['label']] = (isset($head_totals[$r['label']]) ? $head_totals[$r['label']] : 0) + $r['amount']; }
		arsort($head_totals);
		$top = $head_totals ? key($head_totals) : '—';
		$share = array('head' => 'Share', 'value' => function ($label, $total) use ($grand) { return $this->pct($total, $grand); });
		// Head I table (no Total column). Clicking a Head I opens its Head II rows (Head II | Share).
		$heads = $this->pivot('Head I', 'Head I', $this->all_heads($rows, FALSE, $months), $months, 'amount', 2, $share);
		$heads['drop'] = array('Total');
		$subs = array();
		foreach($this->all_heads($this->nr->expense_heads($which, $s, $e, TRUE), TRUE, $months) as $r)
		{
			list($h1, $h2) = array_pad(explode(' / ', $r['label'], 2), 2, '-');
			$subs[$h1][$h2] = (isset($subs[$h1][$h2]) ? $subs[$h1][$h2] : 0) + (float) $r['amount'];
		}
		$heads['children'] = array();
		foreach($subs as $h1 => $list)
		{
			ksort($list);
			foreach($list as $h2 => $amount) $heads['children'][$h1][] = array($h2, $this->pct($amount, $grand));
		}
		$heads['child_head'] = array('Head II', 'Share');
		return array(
			'cards' => array(
				$this->card('Expense', $this->n($grand, 2), 'in the selected months'),
				$this->card('Heads', count($head_totals), 'Head I with expense'),
				$this->card('Biggest Head', html_escape($top), $head_totals ? $this->pct(reset($head_totals), $grand) . ' of expense' : ''),
				$this->card('Average per month', $this->n($grand / max(1, count($months)), 2), 'expense ÷ months'),
			),
			'tables' => array($heads),
			'note' => 'Amount of Expense ' . ($which == 1 ? 'I' : 'II') . ' split by Head, month by month (by entry date).',
		);
	}

	// Q11 - Income: "Product Wise - Vertical Wise - Increase - One Month - Customer Amount Wise - Six Month".
	private function r_income($months, $s, $e)
	{
		list($ls, $le, $llabel) = $this->last_month($months);
		list($ps, $pe, $plabel) = $this->previous_month($months);
		$last = 0; $prev = 0; $grand = 0;
		foreach($this->nr->income($ls, $le, 'vertical') as $r) $last += $r['amount'];
		foreach($this->nr->income($ps, $pe, 'vertical') as $r) $prev += $r['amount'];
		// Increase over the selected months (see growth_table). Data is read from the month before the first selected month,
		// so a single selected month can be compared with the month before.
		$first = reset($months);
		$ps0 = date('Y-m-01', strtotime($first['start'] . ' -1 month'));
		$product = $this->growth_table('Product Wise', array('Product'), $this->keyed($this->nr->income($ps0, $e, 'product')), $months);
		$vertical = $this->growth_table('Vertical Wise', array('Vertical'), $this->keyed($this->nr->income($ps0, $e, 'vertical')), $months);
		$vertical['grand'] = 0;
		foreach($this->nr->income($s, $e, 'vertical') as $r) $vertical['grand'] += $r['amount'];
		// Customer Amount Wise: Amount of the selected months + the same Increase.
		$cust = array();
		foreach($this->nr->income_customers_monthly($ps0, $e) as $r)
		{
			$k = $r['code'] . '|' . $r['label'];
			if(!isset($cust[$k])) $cust[$k] = array('left' => array($r['code'], $r['label']), 'ym' => array(), 'amount' => 0);
			$cust[$k]['ym'][$r['ym']] = (float) $r['amount'];
			if($r['ym'] >= $first['ym']) $cust[$k]['amount'] += $r['amount'];
		}
		$cust = array_filter($cust, function ($c) { return $c['amount'] > 0; });
		uasort($cust, function ($x, $y) { return $y['amount'] <=> $x['amount']; });
		$customer_table = $this->growth_table('Customer Amount Wise', array('Identification', 'Name'), $cust, $months, TRUE);
		$customers = $customer_table['rows'];
		return array(
			'cards' => array(
				$this->card('Income', $this->n($vertical['grand'], 2), 'in the selected months'),
				$this->card('Income in ' . $llabel, $this->n($last, 2), 'last selected month'),
				$this->card('Increase – One Month', ($prev > 0) ? number_format(($last - $prev) / $prev * 100, 2) . ' %' : '—', "$llabel vs $plabel (" . $this->n($prev, 2) . ')'),
				$this->card('Customers', count($customers), 'who paid in the selected months'),
			),
			'tables' => array($product, $vertical, $customer_table),
			'note' => 'Increase = (last selected month − first selected month) ÷ first selected month × 100 (one month selected: vs the month before). New = nothing in the first month.',
		);
	}

	// Rows (label, ym, amount) -> array(label => array('left' => array(label), 'ym' => array(ym => amount))).
	private function keyed($rows)
	{
		$out = array();
		foreach($rows as $r)
		{
			if(!isset($out[$r['label']])) $out[$r['label']] = array('left' => array($r['label']), 'ym' => array());
			$out[$r['label']]['ym'][$r['ym']] = (isset($out[$r['label']]['ym'][$r['ym']]) ? $out[$r['label']]['ym'][$r['ym']] : 0) + (float) $r['amount'];
		}
		ksort($out);
		return $out;
	}

	// Increase table: left columns | (Amount) | Increase %, over the selected months:
	// first selected month -> last selected month (one month selected: that month vs the month before).
	// $amount: column name of the range amount (TRUE = 'Amount'). $signed: amounts can be negative (Profit), base taken as abs().
	private function growth_table($title, $left_heads, $items, $months, $amount = FALSE, $signed = FALSE)
	{
		$cell = function ($cur, $prev) use ($signed) {
			if($signed ? ($prev != 0) : ($prev > 0)) return number_format(($cur - $prev) / abs($prev) * 100, 2) . ' %';
			return ($cur != 0) ? 'New' : '—';
		};
		$first = reset($months); $last = end($months);
		$to = $last['ym'];
		$from = (count($months) > 1) ? $first['ym'] : date('Y-m', strtotime($first['ym'] . '-01 -1 month'));
		$head = $left_heads;
		if($amount) $head[] = ($amount === TRUE) ? 'Amount' : $amount;
		$head[] = 'Increase';
		$grand = 0; $tf = 0; $tt = 0;
		$rows = array();
		foreach($items as $it)
		{
			$in_range = 0; $seen = FALSE;
			foreach($months as $m) if(isset($it['ym'][$m['ym']])) { $in_range += $it['ym'][$m['ym']]; $seen = TRUE; }
			if($signed ? !$seen : ($in_range <= 0)) continue; // only what has entries in the selected months
			$row = $it['left'];
			if($amount) { $row[] = $this->n($in_range, 2); $grand += $in_range; }
			$f = isset($it['ym'][$from]) ? $it['ym'][$from] : 0;
			$t = isset($it['ym'][$to]) ? $it['ym'][$to] : 0;
			$row[] = $cell($t, $f);
			$tf += $f; $tt += $t;
			$rows[] = $row;
		}
		$foot = array_merge(array('Total'), array_fill(0, count($left_heads) - 1, ''));
		if($amount) $foot[] = $this->n($grand, 2);
		$foot[] = $cell($tt, $tf);
		return array('title' => $title, 'head' => $head, 'rows' => $rows, 'foot' => $foot, 'left' => count($left_heads));
	}

	// Q12 - Profit: "Product Wise - Vertical Wise - Increase - One Month".
	private function r_profit($months, $s, $e)
	{
		$sum = function ($rows) {
			$by = array();
			foreach($rows as $r)
			{
				if(!isset($by[$r['label']])) $by[$r['label']] = array(0, 0, 0);
				$by[$r['label']][0] += $r['income']; $by[$r['label']][1] += $r['exp1']; $by[$r['label']][2] += $r['exp2'];
			}
			ksort($by);
			return $by;
		};
		list($ls, $le, $llabel) = $this->last_month($months);
		list($ps, $pe, $plabel) = $this->previous_month($months);
		$t = array(0, 0, 0);
		foreach($sum($this->nr->profit_verticals($s, $e)) as $r) { $t[0] += $r[0]; $t[1] += $r[1]; $t[2] += $r[2]; }
		$tl = 0; $tp = 0;
		foreach($sum($this->nr->profit_verticals($ls, $le)) as $r) $tl += $r[0] - $r[1] - $r[2];
		foreach($sum($this->nr->profit_verticals($ps, $pe)) as $r) $tp += $r[0] - $r[1] - $r[2];
		$profit = $t[0] - $t[1] - $t[2];
		// Vertical / Product Wise: Profit of the selected months + Increase (same rule as Income: first -> last selected month).
		$first = reset($months);
		$ps0 = date('Y-m-01', strtotime($first['start'] . ' -1 month'));
		$vert = array();
		foreach($this->nr->profit_verticals($ps0, $e) as $r) $vert[] = array('label' => $r['label'], 'ym' => $r['ym'], 'amount' => $r['income'] - $r['exp1'] - $r['exp2']);
		return array(
			'cards' => array(
				$this->card('Income', $this->n($t[0], 2), ''),
				$this->card('Expense I + II', $this->n($t[1] + $t[2], 2), ''),
				$this->card('Profit', $this->n($profit, 2), 'income − expense I − expense II'),
				$this->card('Increase – One Month', ($tp != 0) ? number_format(($tl - $tp) / abs($tp) * 100, 2) . ' %' : '—', "profit $llabel vs $plabel"),
			),
			'tables' => array(
				$this->growth_table('Vertical Wise', array('Vertical'), $this->keyed($vert), $months, 'Profit', TRUE),
				$this->growth_table('Product Wise', array('Product'), $this->keyed($this->nr->income($ps0, $e, 'product')), $months, 'Profit', TRUE),
			),
			'note' => 'Profit = Income − Expense I − Expense II. Expense I / II have no product, so Product Wise profit is its income. Increase = last selected month vs first selected month (one month: vs the month before).',
		);
	}

	// Q14 - Inventory I: "Product Wise - Three Month".
	private function r_inventory_i($months, $s, $e)
	{
		$rows = $this->nr->inventory($s, $e);
		$stock = array();
		foreach($this->nr->stock_until($e) as $p) $stock[$p['label']] = $p['balance'];
		$by = array(); $c = 0; $d = 0;
		foreach($rows as $r)
		{
			if(!isset($by[$r['label']])) $by[$r['label']] = array($r['vertical'], 0, 0);
			$by[$r['label']][1] += $r['credit']; $by[$r['label']][2] += $r['debit'];
			$c += $r['credit']; $d += $r['debit'];
		}
		ksort($by);
		$out = array();
		$bal = 0;
		foreach($by as $label => $v) { $b = isset($stock[$label]) ? $stock[$label] : 0; $bal += $b; $out[] = array($label, (string) $v[0], $this->n($b)); }
		return array(
			'cards' => array(
				$this->card('Products moved', count($by), 'in the selected months'),
				$this->card('Credit', $this->n($c), 'quantity in (Expense I)'),
				$this->card('Debit', $this->n($d), 'quantity out (Income)'),
				$this->card('Net', $this->n($c - $d), 'credit − debit'),
			),
			'tables' => array(
				array('title' => 'Product Wise', 'head' => array('Product', 'Vertical', 'Balance (stock now)'), 'rows' => $out, 'foot' => array('Total', '', $this->n($bal)), 'left' => 2),
			),
			'note' => 'Balance = all Credit − all Debit up to the end of the last selected month.',
		);
	}

	// Q16 - Feedback: "Vertical Wise - Average - Three Month".
	private function r_feedback($months, $s, $e)
	{
		$rows = $this->nr->feedback($s, $e);
		$by = array(); $count = 0; $sum = 0;
		foreach($rows as $r)
		{
			$by[$r['label']][$r['ym']] = $r;
			$count += $r['number']; $sum += $r['average'] * $r['number'];
		}
		ksort($by);
		$head = array('Vertical');
		foreach($months as $m) $head[] = $m['label'];
		$head[] = 'Average'; $head[] = 'Feedbacks';
		$out = array();
		foreach($by as $label => $vals)
		{
			$row = array($label); $n = 0; $t = 0;
			foreach($months as $m)
			{
				$v = isset($vals[$m['ym']]) ? $vals[$m['ym']] : NULL;
				$row[] = $v ? $this->n($v['average'], 2) : '—';
				if($v) { $n += $v['number']; $t += $v['average'] * $v['number']; }
			}
			$row[] = $n ? $this->n($t / $n, 2) : '—';
			$row[] = $this->n($n);
			$out[] = $row;
		}
		return array(
			'cards' => array(
				$this->card('Feedbacks', $this->n($count), 'in the selected months'),
				$this->card('Average', $count ? $this->n($sum / $count, 2) : '—', 'all verticals'),
				$this->card('Verticals', count($by), 'with feedback'),
				$this->card('Months', count($months), ''),
			),
			'tables' => array(array('title' => 'Vertical Wise – Average', 'head' => $head, 'rows' => $out, 'foot' => NULL, 'left' => 1, 'months' => TRUE, 'drop' => array('Feedbacks'))), // Vertical | Average only
			'note' => 'Same feedback the Feedback module averages, month by feedback date.',
		);
	}

	// QA1 - Patient Appointment: share of the patients each Doctor saw, against the Doctors present that day.
	// Every day: present = 7 Doctors − Doctors on leave (Leave, published). One Doctor should see
	// that day's patients ÷ present. Expected = sum of that over the days the Doctor was not on leave.
	// % = patients seen ÷ expected × 100 (e.g. 100 patients, 2 on leave -> 5 present -> 20 each; saw 10 -> 50 %).
	const DOCTOR_STAFF = 7;

	private function r_patient_appointment($months, $s, $e)
	{
		$daily = array();
		foreach($this->nr->appointments_per_day($s, $e) as $r) $daily[$r['day']] = (int) $r['number'];
		$on_leave = array(); $leaves_day = array();
		foreach($this->nr->doctor_leaves($s, $e) as $r) { $on_leave[$r['s_id']][$r['day']] = TRUE; $leaves_day[$r['day']] = (isset($leaves_day[$r['day']]) ? $leaves_day[$r['day']] : 0) + 1; }
		$doctors = array();
		foreach($this->nr->appointment_doctors($s, $e) as $r) $doctors[$r['s_id']] = array('name' => $r['label'], 'seen' => (int) $r['number']);
		$out = array(); $seen_all = 0; $exp_all = 0;
		foreach($doctors as $id => $d)
		{
			$expected = 0;
			foreach($daily as $day => $total)
			{
				if(isset($on_leave[$id][$day])) continue;
				$present = max(1, self::DOCTOR_STAFF - (isset($leaves_day[$day]) ? $leaves_day[$day] : 0));
				$expected += $total / $present;
			}
			$seen_all += $d['seen']; $exp_all += $expected;
			$out[$d['name'] . '|' . $id] = array($d['name'], $this->n($d['seen']), $this->n($expected, 1), $this->pct($d['seen'], $expected));
		}
		ksort($out);
		$patients = array_sum($daily);
		return array(
			'cards' => array(
				$this->card('Patients', $this->n($patients), 'appointments in the selected months'),
				$this->card('Doctors', count($doctors), 'default ' . self::DOCTOR_STAFF . ' minus leave per day'),
				$this->card('Doctor leaves', $this->n(array_sum($leaves_day)), 'days'),
				$this->card('Months', count($months), ''),
			),
			'tables' => array(array('title' => 'Doctor Wise', 'head' => array('Doctor', 'Patients', 'Expected', '%'), 'rows' => array_values($out),
				'foot' => array('Total', $this->n($seen_all), $this->n($exp_all, 1), $this->pct($seen_all, $exp_all)), 'left' => 1)),
			'note' => 'Present Doctors per day = ' . self::DOCTOR_STAFF . ' − Doctors on leave. Expected = patients of the day ÷ present Doctors (days not on leave). % = Patients ÷ Expected × 100.',
		);
	}

	// QA6 - Dilation: "Dilation - Time - Exceed Limit - Number - Three Month".
	private function r_dilation($months, $s, $e)
	{
		$limit = (int) $this->input->get('limit');
		if($limit <= 0) $limit = 45;
		$by = array(); $all = 0; $over = 0; $mins = 0;
		foreach($this->nr->dilation($s, $e) as $r)
		{
			if(!isset($by[$r['ym']])) $by[$r['ym']] = array(0, 0, 0);
			$by[$r['ym']][0]++; $by[$r['ym']][1] += $r['minutes']; $all++; $mins += $r['minutes'];
			if($r['minutes'] > $limit) { $by[$r['ym']][2]++; $over++; }
		}
		$out = array();
		foreach($months as $m)
		{
			$v = isset($by[$m['ym']]) ? $by[$m['ym']] : array(0, 0, 0);
			$out[] = array($m['label'], $this->n($v[0]), $v[0] ? $this->n($v[1] / $v[0], 1) . ' min' : '—', $this->n($v[2]), $this->pct($v[2], $v[0]));
		}
		return array(
			'cards' => array(
				$this->card('Dilations', $this->n($all), 'in the selected months'),
				$this->card('Average Time', $all ? $this->n($mins / $all, 1) . ' min' : '—', 'start → last dilation step'),
				$this->card('Exceed Limit', $this->n($over), "more than $limit min"),
				$this->card('Exceed %', $this->pct($over, $all), ''),
			),
			'tables' => array(array('title' => 'Month Wise', 'head' => array('Month', 'Number', 'Average Time', 'Exceed Limit', 'Exceed %'), 'rows' => $out,
				'foot' => array('Total', $this->n($all), $all ? $this->n($mins / $all, 1) . ' min' : '—', $this->n($over), $this->pct($over, $all)), 'left' => 1)),
			'limit' => $limit,
			'note' => "Time = from the start of Dilation to its last step (Dilation III, else II, else I). Limit is set in the box above (default 45 min).",
		);
	}

	// QA10 - Diagnostic Test: "Diagnostic Test Wise - Six Month".
	private function r_diagnostic_test($months, $s, $e)
	{
		return $this->test_report('Diagnostic Test', $this->nr->tests('diagnostic', $s, $e), $months);
	}

	// QA11 - Blood Collection: "Number - Four Month".
	private function r_blood_collection($months, $s, $e)
	{
		return $this->test_report('Blood Collection', $this->nr->tests('blood', $s, $e), $months);
	}

	private function test_report($what, $rows, $months)
	{
		$n = 0; $a = 0; $amt = 0; $acc = array();
		foreach($rows as $r) { $n += $r['number']; $a += $r['accepted']; $amt += $r['amount']; $acc[$r['label']] = (isset($acc[$r['label']]) ? $acc[$r['label']] : 0) + $r['accepted']; }
		return array(
			'cards' => array(
				$this->card($what, $this->n($n), 'number in the selected months'),
				$this->card('Accepted', $this->n($a), $this->pct($a, $n)),
				$this->card('Amount', $this->n($amt, 2), 'rate of all tests'),
				$this->card('Average per month', $this->n($n / max(1, count($months)), 2), ''),
			),
			'tables' => array($this->pivot("$what Wise – Number", 'Test', $rows, $months, 'number', 0, array('head' => 'Accepted', 'value' => function ($label, $total) use ($acc, $a) {
				return $this->n(($label === NULL) ? $a : $acc[$label]);
			}))),
			'note' => 'Month = date the test was written.',
		);
	}

	// QA12 - Diagnosis - Referral: "Diagnosis Wise - Six Month".
	private function r_diagnosis_referral($months, $s, $e)
	{
		$t = $this->pivot('Diagnosis Wise – Number', 'Diagnosis', $this->nr->referrals($s, $e), $months, 'number');
		return array(
			'cards' => array(
				$this->card('Referrals', $this->n($t['grand']), 'in the selected months'),
				$this->card('Diagnoses', count($t['rows']), ''),
				$this->card('Average per month', $this->n($t['grand'] / max(1, count($months)), 2), ''),
				$this->card('Months', count($months), ''),
			),
			'tables' => array($t),
			'note' => 'Month = Diagnosis - Referral date.',
		);
	}

	// QA13 - Optical Lens / QA14 - Optical Frame: "Product Wise".
	private function r_optical_lens($months, $s, $e) { return $this->product_wise('Optical Lens', $this->nr->pa_products('lens', $s, $e), $months); }
	private function r_optical_frame($months, $s, $e) { return $this->product_wise('Optical Frame', $this->nr->pa_products('frame', $s, $e), $months); }

	private function product_wise($what, $rows, $months)
	{
		$by = array(); $n = 0; $q = 0; $a = 0;
		foreach($rows as $r)
		{
			if(!isset($by[$r['label']])) $by[$r['label']] = array(0, 0, 0);
			$by[$r['label']][0] += $r['number']; $by[$r['label']][1] += $r['qty']; $by[$r['label']][2] += $r['amount'];
			$n += $r['number']; $q += $r['qty']; $a += $r['amount'];
		}
		arsort($by);
		$out = array();
		foreach($by as $label => $v) $out[] = array($label, $this->n($v[0]), $this->n($v[1]), $this->n($v[2], 2), $this->pct($v[2], $a));
		return array(
			'cards' => array(
				$this->card($what, $this->n($n), 'patients in the selected months'),
				$this->card('Quantity', $this->n($q), ''),
				$this->card('Amount', $this->n($a, 2), ''),
				$this->card('Products', count($by), ''),
			),
			'tables' => array(
				array('title' => 'Product Wise', 'head' => array('Product', 'Number', 'Quantity', 'Amount', 'Share'), 'rows' => $out, 'foot' => array('Total', $this->n($n), $this->n($q), $this->n($a, 2), $n ? '100.00 %' : '—'), 'left' => 1),
				$this->pivot('Product Wise – per month (quantity)', 'Product', $rows, $months, 'qty'),
			),
			'note' => 'Month = date the product was given (appointment date if empty).',
		);
	}

	// QA15 - Optical Delivery: "Delivery - Days - Average - Three Month - Conversion - One Month".
	private function r_optical_delivery($months, $s, $e)
	{
		$by = $this->by_month($this->nr->deliveries($s, $e), $months);
		$out = array(); $n = 0; $d = 0; $days = 0;
		foreach($by as $label => $r)
		{
			$c = isset($r['number']) ? $r['number'] : 0;
			$out[] = array($label, $this->n($c), $this->n(isset($r['delivered']) ? $r['delivered'] : 0), $c ? $this->n($r['days'], 1) : '—');
			$n += $c; $d += isset($r['delivered']) ? $r['delivered'] : 0; $days += $c ? $r['days'] * $c : 0;
		}
		list($ls, $le, $llabel) = $this->last_month($months);
		$conv = $this->nr->delivery_conversion($ls, $le);
		return array(
			'cards' => array(
				$this->card('Deliveries', $this->n($n), 'in the selected months'),
				$this->card('Average Days', $n ? $this->n($days / $n, 1) : '—', 'appointment → delivery'),
				$this->card('Conversion – One Month', $this->pct($conv['converted'], $conv['total']), "$llabel: " . (int) $conv['converted'] . ' of ' . (int) $conv['total'] . ' Refraction II patients'),
				$this->card('Delivered', $this->n($d), 'Delivery II = Yes'),
			),
			'tables' => array(array('title' => 'Delivery – Days – Average', 'head' => array('Month', 'Deliveries', 'Delivered', 'Average Days'), 'rows' => $out,
				'foot' => array('Total', $this->n($n), $this->n($d), $n ? $this->n($days / $n, 1) : '—'), 'left' => 1)),
			'note' => 'Conversion = Refraction II patients of the last selected month who accepted the Optical Delivery.',
		);
	}

	// QA16 - Counselling: "Product Wise - Doctor Wise - Surgery Wise - Three Month - Conversion - One Month".
	private function r_counselling($months, $s, $e)
	{
		$product = $this->pivot('Product Wise', 'Product', $this->nr->counselling($s, $e, 'product'), $months, 'number');
		list($ls, $le, $llabel) = $this->last_month($months);
		$n = 0; $acc = 0;
		foreach($this->nr->counselling($ls, $le, 'product') as $r) { $n += $r['number']; $acc += $r['accepted']; }
		$surgery = $this->pivot('Surgery Wise (accepted counselling)', 'Product', $this->nr->counselling($s, $e, 'surgery'), $months, 'number');
		return array(
			'cards' => array(
				$this->card('Counselling', $this->n($product['grand']), 'in the selected months'),
				$this->card('Surgery', $this->n($surgery['grand']), 'accepted counselling'),
				$this->card('Conversion – One Month', $this->pct($acc, $n), "$llabel: $acc of $n accepted"),
				$this->card('Months', count($months), ''),
			),
			'tables' => array($product, $this->pivot('Doctor Wise', 'Doctor', $this->nr->counselling($s, $e, 'doctor'), $months, 'number'), $surgery),
			'note' => 'Month = Date II of the counselling. Conversion = accepted ÷ all counselling of the last selected month.',
		);
	}

	// QA18 - Pharmacy: "Product Wise - Four Month - Conversion - One Month".
	private function r_pharmacy($months, $s, $e)
	{
		$rows = $this->nr->pa_products('pharmacy', $s, $e);
		list($ls, $le, $llabel) = $this->last_month($months);
		$n = 0; $acc = 0;
		foreach($this->nr->pa_products('pharmacy', $ls, $le) as $r) { $n += $r['number']; $acc += $r['accepted']; }
		$qty = $this->pivot('Product Wise – Quantity', 'Product', $rows, $months, 'qty');
		$amt = $this->pivot('Product Wise – Amount', 'Product', $rows, $months, 'amount', 2);
		return array(
			'cards' => array(
				$this->card('Quantity', $this->n($qty['grand']), 'in the selected months'),
				$this->card('Amount', $this->n($amt['grand'], 2), ''),
				$this->card('Conversion – One Month', $this->pct($acc, $n), "$llabel: $acc of $n accepted"),
				$this->card('Products', count($qty['rows']), ''),
			),
			'tables' => array($qty, $amt),
			'note' => 'Conversion = accepted ÷ all pharmacy entries of the last selected month.',
		);
	}

	// QB1 - Order: "Product Wise - Subscription Percentage - Retail Percentage - Three Month".
	private function r_order($months, $s, $e)
	{
		$out = array(); $n = 0; $sub = 0; $q = 0; $a = 0;
		foreach($this->nr->orders($s, $e) as $r)
		{
			$retail = $r['number'] - $r['subscription'];
			$out[] = array($r['label'], $this->n($r['number']), $this->n($r['subscription']), $this->pct($r['subscription'], $r['number']), $this->n($retail), $this->pct($retail, $r['number']), $this->n($r['qty']), $this->n($r['amount'], 2));
			$n += $r['number']; $sub += $r['subscription']; $q += $r['qty']; $a += $r['amount'];
		}
		return array(
			'cards' => array(
				$this->card('Orders', $this->n($n), 'in the selected months'),
				$this->card('Subscription %', $this->pct($sub, $n), "$sub orders with a subscription"),
				$this->card('Retail %', $this->pct($n - $sub, $n), ($n - $sub) . ' orders without subscription'),
				$this->card('Amount', $this->n($a, 2), ''),
			),
			'tables' => array(array('title' => 'Product Wise', 'head' => array('Product', 'Orders', 'Subscription', 'Subscription %', 'Retail', 'Retail %', 'Quantity', 'Amount'), 'rows' => $out,
				'foot' => array('Total', $this->n($n), $this->n($sub), $this->pct($sub, $n), $this->n($n - $sub), $this->pct($n - $sub, $n), $this->n($q), $this->n($a, 2)), 'left' => 1)),
			'note' => 'Subscription = order with a Subscribe value (Daily, Weekly, ...). Retail = order without one.',
		);
	}

	// QC1 - Profit: "Company Wise - Engagement Days - Total Profit - Six Month".
	private function r_space_profit($months, $s, $e)
	{
		$out = array(); $n = 0; $p = 0; $inv = 0; $days = 0;
		foreach($this->nr->space($s, $e) as $r)
		{
			$out[] = array($r['label'], $this->n($r['number']), $this->n($r['invested'], 2), $this->n($r['days'], 1), $this->n($r['profit'], 2));
			$n += $r['number']; $p += $r['profit']; $inv += $r['invested']; $days += $r['days'] * $r['number'];
		}
		return array(
			'cards' => array(
				$this->card('Investments', $this->n($n), 'in the selected months'),
				$this->card('Invested', $this->n($inv, 2), 'Amount I [Customer]'),
				$this->card('Engagement Days', $n ? $this->n($days / $n, 1) : '—', 'average, Date I → Date II'),
				$this->card('Total Profit', $this->n($p, 2), ''),
			),
			'tables' => array(array('title' => 'Company Wise', 'head' => array('Company', 'Investments', 'Invested', 'Engagement Days (avg)', 'Total Profit'), 'rows' => $out,
				'foot' => array('Total', $this->n($n), $this->n($inv, 2), $n ? $this->n($days / $n, 1) : '—', $this->n($p, 2)), 'left' => 1)),
			'note' => 'Profit = Amount I [Customer] ÷ Amount I [Company] × Amount II [Company] − Amount I [Customer] (same as the Profit module).',
		);
	}

	// QD1 - Preference: "Location Wise - Six Month".
	private function r_preference($months, $s, $e)
	{
		$rows = $this->nr->preferences($s, $e);
		$amounts = array(); $a = 0;
		foreach($rows as $r) { $amounts[$r['label']] = (isset($amounts[$r['label']]) ? $amounts[$r['label']] : 0) + $r['amount']; $a += $r['amount']; }
		$t = $this->pivot('Location Wise – Number', 'Location', $rows, $months, 'number', 0, array('head' => 'Amount', 'value' => function ($label, $total) use ($amounts, $a) {
			return $this->n(($label === NULL) ? $a : $amounts[$label], 2);
		}));
		arsort($amounts);
		return array(
			'cards' => array(
				$this->card('Preferences', $this->n($t['grand']), 'in the selected months'),
				$this->card('Locations', count($amounts), ''),
				$this->card('Top Location', $amounts ? html_escape(key($amounts)) : '—', ''),
				$this->card('Amount', $this->n($a, 2), ''),
			),
			'tables' => array($t),
			'note' => 'Month = date the preference was added.',
		);
	}

	// Master 1 - Product: "Order Levels Hit Vertical Wise - One Month".
	private function r_product($months, $s, $e)
	{
		$hit = array(); $by = array(); $all = 0;
		foreach($this->nr->stock_until($e) as $p)
		{
			if($p['order_level'] === NULL OR $p['order_level'] === '' OR (float) $p['order_level'] <= 0) continue;
			$all++;
			$v = $p['vertical'] ? $p['vertical'] : '-';
			if(!isset($by[$v])) $by[$v] = array(0, 0);
			$by[$v][0]++;
			if((float) $p['balance'] <= (float) $p['order_level'])
			{
				$by[$v][1]++;
				$hit[] = array($v, $p['label'], $this->n($p['order_level']), $this->n($p['balance']));
			}
		}
		$vt = array(); $h = 0;
		foreach($by as $v => $c) { $vt[] = array($v, $this->n($c[0]), $this->n($c[1]), $this->pct($c[1], $c[0])); $h += $c[1]; }
		list($ls, $le, $llabel) = $this->last_month($months);
		return array(
			'cards' => array(
				$this->card('Order Levels Hit', $this->n($h), "stock at or below Order level, end of $llabel"),
				$this->card('Products', $this->n($all), 'with an Order level'),
				$this->card('Hit %', $this->pct($h, $all), ''),
				$this->card('Verticals hit', count(array_filter($by, function ($c) { return $c[1] > 0; })), ''),
			),
			'tables' => array(
				array('title' => 'Vertical Wise', 'head' => array('Vertical', 'Products', 'Order Levels Hit', 'Hit %'), 'rows' => $vt, 'foot' => array('Total', $this->n($all), $this->n($h), $this->pct($h, $all)), 'left' => 1),
				array('title' => 'Products at Order level', 'head' => array('Vertical', 'Product', 'Order level', 'Stock'), 'rows' => $hit, 'foot' => NULL, 'left' => 2),
			),
			'note' => 'Stock = Inventory I balance (Credit − Debit) at the end of the last selected month. Hit = stock ≤ the product\'s Order level.',
		);
	}

	// Old address /new-customers?report=... (before the page was renamed): send to the new address.
	public function legacy()
	{
		$old = array('new-customers' => 'stakeholder', 'leave-average' => 'leave');
		$report = (string) $this->input->get('report');
		$report = isset($old[$report]) ? $old[$report] : $report;
		$reports = self::reports();
		if(!isset($reports[$report])) $report = 'stakeholder';
		$query = array();
		foreach(array('from', 'to', 'limit') as $k)
		{
			$v = $this->input->get($k);
			if(is_string($v) && $v !== '') $query[$k] = $v;
		}
		redirect(base_url('notification/' . $report) . ($query ? '?' . http_build_query($query) : ''), 'location', 301);
	}

	// "YYYY-MM" or NULL.
	private function valid_month($value)
	{
		return (is_string($value) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value)) ? $value : NULL;
	}
}
