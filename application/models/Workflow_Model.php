<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Workflow_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        date_default_timezone_set('Asia/Calcutta');
    }

    private function now()
    {
        return date('Y-m-d H:i:s');
    }

    private function uid()
    {
        return (int) $this->session->userdata('user_id');
    }

    private function fail($message)
    {
        return array('status' => 'not', 'message' => $message);
    }

    private function ok($message, $extra = array())
    {
        return array_merge(array('status' => 'ok', 'message' => $message), $extra);
    }

    public function shipment($ws_id)
    {
        return $this->db->get_where(TBL_WF_SHIPMENT, array('ws_id' => (int) $ws_id, 'publish' => '1'))->row();
    }

    public function can_see($ws)
    {
        if ( ! $ws) return FALSE;
        if (is_admin_user()) return TRUE;
        if ((int) $ws->add_uid === $this->uid()) return TRUE;
        $this->db->where('ws_id', (int) $ws->ws_id)->where('wt_s_id', $this->uid());
        return $this->db->count_all_results(TBL_WF_TASK) > 0;
    }

    public function can_edit($ws)
    {
        if ( ! $ws || $ws->ws_status !== 'Running') return FALSE;
        return is_admin_user() || (int) $ws->add_uid === $this->uid();
    }

    public function can_delete($ws)
    {
        if ( ! $ws || ! is_admin_user()) return FALSE;
        $touched = $this->db->query(
            'SELECT COUNT(*) AS n FROM ' . TBL_WF_TASK . " WHERE ws_id = ? AND wt_no >= ? AND wt_status NOT IN ('Locked','Pending')",
            array((int) $ws->ws_id, (int) $ws->ws_start_step)
        )->row()->n;
        $files = $this->db->query('SELECT COUNT(*) AS n FROM ' . TBL_WF_FILE . " WHERE ws_id = ? AND publish = '1'", array((int) $ws->ws_id))->row()->n;
        return (int) $touched === 0 && (int) $files === 0;
    }

    private function sync_steps($ws_id)
    {
        $ws = $this->shipment($ws_id);
        if ( ! $ws) return;
        $mod = wf_module($ws->ws_type);
        if ( ! $mod || empty($mod['steps'])) return;

        $steps = $mod['steps'];
        $existing = $this->db->query('SELECT wt_id, wt_no, wt_name FROM ' . TBL_WF_TASK . ' WHERE ws_id = ? ORDER BY wt_no', array((int) $ws_id))->result();

        // Fast path: if count and step names match in order, nothing to sync
        if (count($existing) === count($steps))
        {
            $match = TRUE;
            foreach ($steps as $i => $st)
            {
                if ($existing[$i]->wt_name !== $st['name'] || (int) $existing[$i]->wt_no !== ($i + 1))
                {
                    $match = FALSE;
                    break;
                }
            }
            if ($match) return;
        }

        $by_name = array();
        foreach ($existing as $row)
        {
            $by_name[$row->wt_name] = $row;
        }

        $valid_names = array();
        foreach ($steps as $st)
        {
            $valid_names[$st['name']] = TRUE;
        }

        // Remove steps no longer in workflow_steps.php
        foreach ($existing as $row)
        {
            if ( ! isset($valid_names[$row->wt_name]))
            {
                $this->db->delete(TBL_WF_TASK, array('wt_id' => (int) $row->wt_id));
            }
        }

        // Update wt_no for kept steps and insert any newly added steps
        $people = array();
        foreach ($steps as $i => $st)
        {
            $no = $i + 1;
            if (isset($by_name[$st['name']]))
            {
                if ((int) $by_name[$st['name']]->wt_no !== $no)
                {
                    $this->db->where('wt_id', (int) $by_name[$st['name']]->wt_id)->update(TBL_WF_TASK, array('wt_no' => $no));
                }
            }
            else
            {
                if ( ! array_key_exists($st['person'], $people)) $people[$st['person']] = $this->resolve_person($st['person']);
                $this->db->insert(TBL_WF_TASK, array(
                    'ws_id' => (int) $ws_id, 'wt_no' => $no, 'wt_phase' => $st['phase'], 'wt_name' => $st['name'], 'wt_kind' => $st['kind'],
                    'wt_doc_label' => $st['doc'] === '' ? NULL : $st['doc'], 'wt_doc_required' => $st['required'],
                    'wt_person' => $st['person'], 'wt_s_id' => $people[$st['person']], 'wt_status' => 'Locked',
                ));
            }
        }
    }

    public function tasks($ws_id)
    {
        $this->sync_steps($ws_id);
        return $this->db->query(
            'SELECT t.*, s.s_name, s.s_code, '
            . '(SELECT COUNT(*) FROM ' . TBL_WF_FILE . " f WHERE f.wt_id = t.wt_id AND f.publish = '1') AS files, "
            . '(SELECT f.wf_id FROM ' . TBL_WF_FILE . " f WHERE f.wt_id = t.wt_id AND f.publish = '1' ORDER BY f.wf_id DESC LIMIT 1) AS first_file_id "
            . 'FROM ' . TBL_WF_TASK . ' t LEFT JOIN ' . TBL_STAKEHOLDER . ' s ON s.s_id = t.wt_s_id WHERE t.ws_id = ? ORDER BY t.wt_no',
            array((int) $ws_id)
        )->result();
    }

    public function with_effective($tasks)
    {
        $blocked = FALSE;
        foreach ($tasks as $t)
        {
            if ($blocked)
            {
                $t->eff = 'Locked';
            }
            else
            {
                $t->eff = ($t->wt_status === 'Locked') ? 'Pending' : $t->wt_status;
                if ($t->wt_doc_required === 'Yes' && $t->wt_status !== 'Completed')
                {
                    $blocked = TRUE;
                }
            }
        }
        return $tasks;
    }

    public function resolve_person($name)
    {
        $code = wf_person_code($name);
        if ($code !== '')
        {
            $by_code = $this->db->query(
                'SELECT s_id FROM ' . TBL_STAKEHOLDER . " WHERE publish = '1' AND status = '1' AND s_code = ? ORDER BY s_id LIMIT 1",
                array($code)
            )->row();
            if ($by_code) return (int) $by_code->s_id;
        }
        $row = $this->db->query(
            'SELECT s_id FROM ' . TBL_STAKEHOLDER . " WHERE publish = '1' AND status = '1' AND s_type = 'Personnel' AND (s_name = ? OR s_name LIKE ? OR s_name LIKE ?) ORDER BY s_id LIMIT 1",
            array($name, $name . ' %', '% ' . $name)
        )->row();
        return $row ? (int) $row->s_id : NULL;
    }

    public function fill_unassigned($ws_id)
    {
        $rows = $this->db->query('SELECT wt_id, wt_person FROM ' . TBL_WF_TASK . ' WHERE ws_id = ? AND wt_s_id IS NULL', array((int) $ws_id))->result();
        foreach ($rows as $r)
        {
            $s_id = $this->resolve_person($r->wt_person);
            if ($s_id) $this->db->where('wt_id', $r->wt_id)->update(TBL_WF_TASK, array('wt_s_id' => $s_id));
        }
    }

    public function personnel_list()
    {
        $out = array();
        $rows = $this->db->query('SELECT s_id, s_code, s_name FROM ' . TBL_STAKEHOLDER . " WHERE publish = '1' AND s_type = 'Personnel' ORDER BY s_name")->result();
        foreach ($rows as $r) $out[$r->s_id] = $r->s_code . ' - ' . $r->s_name;
        return $out;
    }

    public function admin_ids()
    {
        $ids = array();
        $rows = $this->db->query('SELECT s_id FROM ' . TBL_STAKEHOLDER . " WHERE publish = '1' AND status = '1' AND s_type = 'Admin'")->result();
        foreach ($rows as $r) $ids[] = (int) $r->s_id;
        return $ids;
    }

    public function add_log($ws_id, $wt_id, $action, $from, $to, $reason)
    {
        $this->db->insert(TBL_WF_LOG, array(
            'ws_id' => (int) $ws_id, 'wt_id' => $wt_id ? (int) $wt_id : NULL, 'wl_action' => $action,
            'wl_from' => $from, 'wl_to' => $to, 'wl_reason' => $reason === '' ? NULL : $reason,
            'wl_uid' => $this->uid(), 'wl_dt' => $this->now(),
        ));
    }

    private function mail_alert($ws, $task, $type, $text)
    {
        $this->load->helper('workflow_mail');
        $settings = wf_mail_settings();
        if ( ! $settings['enabled']) return 'Off';
        $mod = wf_module($ws->ws_type);
        $url = base_url($mod['slug'] . '/detail/' . (int) $ws->ws_id . ($task ? '#step-' . (int) $task->wt_id : ''));
        $body = '<p><b>' . html_escape($mod['name'] . ' - ' . $ws->ws_no) . '</b></p>'
            . '<p>' . html_escape($text) . '</p>'
            . '<p><a href="' . html_escape($url) . '">Open shipment</a></p>';
        $error = '';
        return wf_mail_send('Q Circle - ' . $ws->ws_no . ' - ' . $type, $body, $error, $settings) ? 'Sent' : 'Failed';
    }

    public function alert($s_ids, $ws, $task, $type, $text)
    {
        $seen = array();
        $mail = $this->mail_alert($ws, $task, $type, $text);
        foreach ((array) $s_ids as $s_id)
        {
            $s_id = (int) $s_id;
            if ($s_id <= 0 || $s_id === $this->uid() || isset($seen[$s_id])) continue;
            $seen[$s_id] = TRUE;
            $this->db->insert(TBL_WF_ALERT, array(
                'wa_s_id' => $s_id, 'ws_id' => (int) $ws->ws_id, 'wt_id' => $task ? (int) $task->wt_id : NULL,
                'wa_type' => $type, 'wa_text' => mb_substr($text, 0, 250), 'wa_read' => '0', 'wa_mail' => $mail, 'wa_dt' => $this->now(),
            ));
        }
    }

    public function unread_alerts($s_id)
    {
        return $this->db->query(
            'SELECT a.*, w.ws_no, w.ws_type FROM ' . TBL_WF_ALERT . ' a JOIN ' . TBL_WF_SHIPMENT . " w ON w.ws_id = a.ws_id WHERE a.wa_s_id = ? AND a.wa_read = '0' ORDER BY a.wa_id DESC LIMIT 50",
            array((int) $s_id)
        )->result();
    }

    public function mark_alerts_read($s_id)
    {
        $this->db->where('wa_s_id', (int) $s_id)->where('wa_read', '0')->update(TBL_WF_ALERT, array('wa_read' => '1'));
    }

    public function create_shipment($type, $d, $start_step)
    {
        $mod = wf_module($type);
        $steps = $mod['steps'];
        $total = count($steps);
        $start = max(1, min($total, (int) $start_step));
        $now = $this->now();
        $uid = $this->uid();
        $people = array();

        $this->db->trans_start();
        $seq = (int) $this->db->query('SELECT COALESCE(MAX(ws_seq), 0) + 1 AS n FROM ' . TBL_WF_SHIPMENT . ' WHERE ws_type = ? FOR UPDATE', array($type))->row()->n;
        $this->db->insert(TBL_WF_SHIPMENT, array(
            'ws_type' => $type, 'ws_seq' => $seq, 'ws_no' => $type . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT),
            'ws_buyer' => $d['ws_buyer'], 'ws_country' => $d['ws_country'], 'ws_product_id' => $d['ws_product_id'],
            'ws_qty' => $d['ws_qty'], 'ws_unit' => $d['ws_unit'], 'ws_containers' => $d['ws_containers'], 'ws_date' => $d['ws_date'],
            'ws_start_step' => $start, 'ws_status' => 'Running', 'publish' => '1', 'add_uid' => $uid, 'add_date' => $now,
        ));
        $ws_id = (int) $this->db->insert_id();
        $rows = array();
        foreach ($steps as $i => $st)
        {
            $no = $i + 1;
            if ( ! array_key_exists($st['person'], $people)) $people[$st['person']] = $this->resolve_person($st['person']);
            $status = $no < $start ? 'Completed' : ($no === $start ? 'Pending' : 'Locked');
            $rows[] = array(
                'ws_id' => $ws_id, 'wt_no' => $no, 'wt_phase' => $st['phase'], 'wt_name' => $st['name'], 'wt_kind' => $st['kind'],
                'wt_doc_label' => $st['doc'] === '' ? NULL : $st['doc'], 'wt_doc_required' => $st['required'],
                'wt_person' => $st['person'], 'wt_s_id' => $people[$st['person']], 'wt_status' => $status,
                'wt_unlocked_dt' => $no <= $start ? $now : NULL,
                'wt_complete_dt' => $no < $start ? $now : NULL, 'wt_approve_uid' => $no < $start ? $uid : NULL,
            );
        }
        $this->db->insert_batch(TBL_WF_TASK, $rows);
        $this->add_log($ws_id, NULL, 'Created', NULL, 'Running', '');
        if ($start > 1) $this->add_log($ws_id, NULL, 'Opening', NULL, NULL, 'Steps 1 to ' . ($start - 1) . ' marked completed at the start (running order).');
        $this->db->trans_complete();
        if ( ! $this->db->trans_status()) return 0;

        $ws = $this->shipment($ws_id);
        $first = $this->db->get_where(TBL_WF_TASK, array('ws_id' => $ws_id, 'wt_no' => $start))->row();
        if ($first) $this->alert(array($first->wt_s_id), $ws, $first, 'Unlocked', 'Step ' . $first->wt_no . ' - ' . $first->wt_name . ' is ready for you.');
        return $ws_id;
    }

    public function update_shipment($ws_id, $d)
    {
        $d['update_uid'] = $this->uid();
        $d['update_date'] = $this->now();
        $this->db->where('ws_id', (int) $ws_id)->update(TBL_WF_SHIPMENT, $d);
        $this->add_log($ws_id, NULL, 'Edited', NULL, NULL, '');
    }

    public function delete_shipment($ws_id)
    {
        $this->db->where('ws_id', (int) $ws_id)->update(TBL_WF_SHIPMENT, array('publish' => '0', 'del_uid' => $this->uid(), 'del_date' => $this->now()));
        $this->add_log($ws_id, NULL, 'Deleted', NULL, NULL, '');
    }

    public function cancel($ws_id, $reason)
    {
        $ws = $this->shipment($ws_id);
        if ( ! $ws || ! $this->can_see($ws)) return $this->fail('Not allowed.');
        if ($ws->ws_status !== 'Running') return $this->fail('This shipment is already ' . $ws->ws_status . '.');
        $reason = trim((string) $reason);
        if ($reason === '') return $this->fail('Reason is required to cancel.');
        $this->db->where('ws_id', (int) $ws_id)->update(TBL_WF_SHIPMENT, array(
            'ws_status' => 'Cancelled', 'ws_cancel_reason' => $reason, 'ws_cancel_uid' => $this->uid(), 'ws_cancel_dt' => $this->now(),
        ));
        $this->add_log($ws_id, NULL, 'Cancelled', 'Running', 'Cancelled', $reason);
        $to = $this->admin_ids();
        $to[] = (int) $ws->add_uid;
        $this->alert($to, $ws, NULL, 'Cancelled', $ws->ws_no . ' was cancelled. Reason: ' . $reason);
        return $this->ok('Shipment cancelled.');
    }

    public function perms($t, $ws)
    {
        $keys = array('start', 'done', 'approve', 'reject', 'hold', 'resume', 'reopen', 'assign', 'upload', 'remarks', 'reason_needed', 'toggle');
        $p = array_fill_keys($keys, FALSE);
        if ( ! $ws || ! in_array($ws->ws_status, array('Running', 'Completed'), TRUE)) return $p;
        $admin = is_admin_user();
        $mine = (int) $t->wt_s_id === $this->uid();
        $is_agent_step = (stripos((string) $t->wt_name, 'Agent') !== FALSE);
        $staff = $is_agent_step ? $mine : ($mine || $admin);
        $p['toggle'] = $staff && $t->eff !== 'Locked';
        if ($ws->ws_status === 'Completed')
        {
            $p['reopen'] = $admin && $t->wt_status === 'Completed';
            return $p;
        }
        $eff = $t->eff;
        $open = in_array($eff, array('Pending', 'In Progress'), TRUE);
        $p['start'] = $eff === 'Pending' && $staff;
        $p['done'] = $open && $staff;
        $p['approve'] = $admin && $eff === 'Submitted';
        $p['reject'] = $admin && $eff === 'Submitted';
        $p['hold'] = in_array($eff, array('Pending', 'In Progress', 'Submitted'), TRUE);
        $p['resume'] = $eff === 'On Hold';
        $p['reopen'] = $admin && $t->wt_status === 'Completed';
        $p['assign'] = $admin && $t->wt_status !== 'Completed';
        $p['upload'] = $staff && ($t->eff !== 'Locked');
        $p['remarks'] = $staff && ! in_array($eff, array('Completed', 'Locked'), TRUE);
        $p['reason_needed'] = $admin && ! $mine;
        return $p;
    }

    public function act($wt_id, $action, $reason, $new_s_id = 0)
    {
        $task = $this->db->get_where(TBL_WF_TASK, array('wt_id' => (int) $wt_id))->row();
        if ( ! $task) return $this->fail('Step not found.');
        $ws = $this->shipment($task->ws_id);
        if ( ! $ws || ! $this->can_see($ws)) return $this->fail('Not allowed.');
        if ($ws->ws_status === 'Cancelled' || ($ws->ws_status === 'Completed' && $action !== 'reopen')) return $this->fail('This shipment is ' . $ws->ws_status . '.');

        $tasks = $this->with_effective($this->tasks($ws->ws_id));
        $t = NULL;
        $next = NULL;
        foreach ($tasks as $i => $x)
        {
            if ((int) $x->wt_id === (int) $wt_id)
            {
                $t = $x;
                $next = isset($tasks[$i + 1]) ? $tasks[$i + 1] : NULL;
            }
        }
        if ( ! $t) return $this->fail('Step not found.');
        $p = $this->perms($t, $ws);
        $reason = trim((string) $reason);
        $now = $this->now();
        $uid = $this->uid();
        $label = 'Step ' . $t->wt_no . ' - ' . $t->wt_name;
        $alerts = array();
        $message = 'Saved.';

        if ( ! in_array($action, array('start', 'done', 'approve', 'reject', 'hold', 'resume', 'reopen', 'assign', 'toggle_complete', 'toggle_pending'), TRUE)) return $this->fail('Unknown action.');
        if ($action === 'toggle_complete' || $action === 'toggle_pending')
        {
            if ( ! $p['toggle']) return $this->fail('You cannot change this step.');
        }
        else
        {
            if ( ! $p[$action]) return $this->fail('You cannot do this on this step right now.');
            if (in_array($action, array('start', 'done'), TRUE) && $p['reason_needed'] && $reason === '') return $this->fail('Reason is required because this step belongs to ' . $t->wt_person . '.');
            if (in_array($action, array('reject', 'hold', 'reopen'), TRUE) && $reason === '') return $this->fail('Reason is required.');
        }

        $this->db->trans_start();
        if ($action === 'toggle_complete')
        {
            if ($t->wt_doc_required === 'Yes' && (int) $t->files === 0)
            {
                $this->db->trans_complete();
                return $this->fail('Upload ' . ($t->wt_doc_label ? $t->wt_doc_label : 'required document') . ' (PDF or image) first.');
            }
            $this->db->where('wt_id', $t->wt_id)->update(TBL_WF_TASK, array(
                'wt_status' => 'Completed',
                'wt_start_dt' => $t->wt_start_dt ? $t->wt_start_dt : $now,
                'wt_submit_dt' => $t->wt_submit_dt ? $t->wt_submit_dt : $now,
                'wt_submit_uid' => $t->wt_submit_uid ? $t->wt_submit_uid : $uid,
                'wt_complete_dt' => $now,
                'wt_approve_uid' => $uid,
                'update_uid' => $uid,
                'update_date' => $now,
            ));
            $this->add_log($ws->ws_id, $t->wt_id, 'Completed', $t->wt_status, 'Completed', $reason);
            $message = 'Step marked Complete.';
            $left = (int) $this->db->query('SELECT COUNT(*) AS n FROM ' . TBL_WF_TASK . " WHERE ws_id = ? AND wt_status <> 'Completed'", array((int) $ws->ws_id))->row()->n;
            if ($left === 0)
            {
                $this->db->where('ws_id', $ws->ws_id)->update(TBL_WF_SHIPMENT, array('ws_status' => 'Completed', 'ws_completed_dt' => $now));
                $this->add_log($ws->ws_id, NULL, 'Shipment Completed', 'Running', 'Completed', '');
                $mod = wf_module($ws->ws_type);
                $message = 'All steps completed. ' . $mod['done_label'] . '.';
            }
        }
        elseif ($action === 'toggle_pending')
        {
            $this->db->where('wt_id', $t->wt_id)->update(TBL_WF_TASK, array(
                'wt_status' => 'Pending',
                'wt_complete_dt' => NULL,
                'wt_approve_uid' => NULL,
                'update_uid' => $uid,
                'update_date' => $now,
            ));
            $this->add_log($ws->ws_id, $t->wt_id, 'Pending', $t->wt_status, 'Pending', $reason);
            if ($ws->ws_status === 'Completed')
            {
                $this->db->where('ws_id', $ws->ws_id)->update(TBL_WF_SHIPMENT, array('ws_status' => 'Running', 'ws_completed_dt' => NULL));
                $this->add_log($ws->ws_id, NULL, 'Shipment Reopened', 'Completed', 'Running', '');
            }
            $message = 'Step marked Pending.';
        }
        elseif ($action === 'start')
        {
            $this->db->where('wt_id', $t->wt_id)->update(TBL_WF_TASK, array('wt_status' => 'In Progress', 'wt_start_dt' => $now, 'update_uid' => $uid, 'update_date' => $now));
            $this->add_log($ws->ws_id, $t->wt_id, 'Started', $t->wt_status, 'In Progress', $reason);
            $message = 'Step started.';
        }
        elseif ($action === 'done')
        {
            if ($t->wt_doc_required === 'Yes' && (int) $t->files === 0)
            {
                $this->db->trans_complete();
                return $this->fail('Upload ' . $t->wt_doc_label . ' (PDF or image) first.');
            }
            $this->db->where('wt_id', $t->wt_id)->update(TBL_WF_TASK, array(
                'wt_status' => 'Submitted', 'wt_submit_dt' => $now, 'wt_submit_uid' => $uid,
                'wt_start_dt' => $t->wt_start_dt ? $t->wt_start_dt : $now, 'update_uid' => $uid, 'update_date' => $now,
            ));
            $this->add_log($ws->ws_id, $t->wt_id, 'Submitted', $t->wt_status, 'Submitted', $reason);
            $alerts[] = array($this->admin_ids(), 'Submitted', $label . ' is submitted for approval.');
            $message = 'Submitted for approval.';
        }
        elseif ($action === 'approve')
        {
            $this->db->where('wt_id', $t->wt_id)->update(TBL_WF_TASK, array(
                'wt_status' => 'Completed', 'wt_complete_dt' => $now, 'wt_approve_uid' => $uid, 'update_uid' => $uid, 'update_date' => $now,
            ));
            $this->add_log($ws->ws_id, $t->wt_id, 'Approved', 'Submitted', 'Completed', $reason);
            $message = 'Step completed.';
            if ($next && $next->wt_status === 'Locked')
            {
                $this->db->where('wt_id', $next->wt_id)->update(TBL_WF_TASK, array('wt_status' => 'Pending', 'wt_unlocked_dt' => $now, 'update_uid' => $uid, 'update_date' => $now));
                $this->add_log($ws->ws_id, $next->wt_id, 'Unlocked', 'Locked', 'Pending', '');
                $alerts[] = array(array($next->wt_s_id), 'Unlocked', 'Step ' . $next->wt_no . ' - ' . $next->wt_name . ' is ready for you.');
            }
            $left = (int) $this->db->query('SELECT COUNT(*) AS n FROM ' . TBL_WF_TASK . " WHERE ws_id = ? AND wt_status <> 'Completed'", array((int) $ws->ws_id))->row()->n;
            if ($left === 0)
            {
                $this->db->where('ws_id', $ws->ws_id)->update(TBL_WF_SHIPMENT, array('ws_status' => 'Completed', 'ws_completed_dt' => $now));
                $this->add_log($ws->ws_id, NULL, 'Shipment Completed', 'Running', 'Completed', '');
                $mod = wf_module($ws->ws_type);
                $alerts[] = array(array_merge($this->admin_ids(), array((int) $ws->add_uid)), 'Completed', $ws->ws_no . ' - ' . $mod['done_label']);
                $message = 'All steps completed. ' . $mod['done_label'] . '.';
            }
        }
        elseif ($action === 'reject')
        {
            $this->db->where('wt_id', $t->wt_id)->update(TBL_WF_TASK, array('wt_status' => 'In Progress', 'update_uid' => $uid, 'update_date' => $now));
            $this->add_log($ws->ws_id, $t->wt_id, 'Rejected', 'Submitted', 'In Progress', $reason);
            $alerts[] = array(array($t->wt_s_id), 'Rejected', $label . ' was sent back. Reason: ' . $reason);
            $message = 'Step sent back.';
        }
        elseif ($action === 'hold')
        {
            $this->db->where('wt_id', $t->wt_id)->update(TBL_WF_TASK, array('wt_status' => 'On Hold', 'wt_hold_prev' => $t->wt_status, 'update_uid' => $uid, 'update_date' => $now));
            $this->add_log($ws->ws_id, $t->wt_id, 'On Hold', $t->wt_status, 'On Hold', $reason);
            $alerts[] = array(array_merge($this->admin_ids(), array($t->wt_s_id)), 'On Hold', $label . ' is on hold. Reason: ' . $reason);
            $message = 'Step put on hold.';
        }
        elseif ($action === 'resume')
        {
            $prev = in_array($t->wt_hold_prev, array('Pending', 'In Progress', 'Submitted'), TRUE) ? $t->wt_hold_prev : 'In Progress';
            $this->db->where('wt_id', $t->wt_id)->update(TBL_WF_TASK, array('wt_status' => $prev, 'wt_hold_prev' => NULL, 'update_uid' => $uid, 'update_date' => $now));
            $this->add_log($ws->ws_id, $t->wt_id, 'Resumed', 'On Hold', $prev, $reason);
            $message = 'Step resumed.';
        }
        elseif ($action === 'reopen')
        {
            $this->db->set('wt_reopen_count', 'wt_reopen_count + 1', FALSE);
            $this->db->where('wt_id', $t->wt_id)->update(TBL_WF_TASK, array(
                'wt_status' => 'In Progress', 'wt_complete_dt' => NULL, 'wt_approve_uid' => NULL, 'update_uid' => $uid, 'update_date' => $now,
            ));
            $this->add_log($ws->ws_id, $t->wt_id, 'Reopened', 'Completed', 'In Progress', $reason);
            if ($ws->ws_status === 'Completed')
            {
                $this->db->where('ws_id', $ws->ws_id)->update(TBL_WF_SHIPMENT, array('ws_status' => 'Running', 'ws_completed_dt' => NULL));
                $this->add_log($ws->ws_id, NULL, 'Shipment Reopened', 'Completed', 'Running', $reason);
            }
            $alerts[] = array(array($t->wt_s_id), 'Reopened', $label . ' was reopened. Reason: ' . $reason);
            $message = 'Step reopened. The steps after it are locked until it is completed again.';
        }
        elseif ($action === 'assign')
        {
            $new_s_id = (int) $new_s_id;
            $people = $this->personnel_list();
            if ( ! isset($people[$new_s_id]))
            {
                $this->db->trans_complete();
                return $this->fail('Select a valid Personnel.');
            }
            $this->db->where('wt_id', $t->wt_id)->update(TBL_WF_TASK, array('wt_s_id' => $new_s_id, 'update_uid' => $uid, 'update_date' => $now));
            $this->add_log($ws->ws_id, $t->wt_id, 'Assigned', NULL, $people[$new_s_id], $reason);
            $alerts[] = array(array($new_s_id), 'Assigned', $label . ' is now assigned to you.');
            $message = 'Step assigned.';
        }
        $this->db->trans_complete();
        if ( ! $this->db->trans_status()) return $this->fail('Could not save. Please try again.');

        $ws = $this->shipment($ws->ws_id);
        foreach ($alerts as $a) $this->alert($a[0], $ws, $t, $a[1], $a[2]);
        return $this->ok($message);
    }

    public function save_remarks($wt_id, $text)
    {
        $task = $this->db->get_where(TBL_WF_TASK, array('wt_id' => (int) $wt_id))->row();
        if ( ! $task) return $this->fail('Step not found.');
        $ws = $this->shipment($task->ws_id);
        if ( ! $ws || ! $this->can_see($ws)) return $this->fail('Not allowed.');
        $tasks = $this->with_effective($this->tasks($ws->ws_id));
        foreach ($tasks as $x)
        {
            if ((int) $x->wt_id === (int) $wt_id)
            {
                $p = $this->perms($x, $ws);
                if ( ! $p['remarks']) return $this->fail('You cannot change remarks on this step.');
            }
        }
        $this->db->where('wt_id', (int) $wt_id)->update(TBL_WF_TASK, array('wt_remarks' => trim((string) $text), 'update_uid' => $this->uid(), 'update_date' => $this->now()));
        $this->add_log($ws->ws_id, $wt_id, 'Remarks', NULL, NULL, '');
        return $this->ok('Remarks saved.');
    }

    public function task_for_upload($wt_id)
    {
        $task = $this->db->get_where(TBL_WF_TASK, array('wt_id' => (int) $wt_id))->row();
        if ( ! $task) return array($this->fail('Step not found.'), NULL, NULL);
        $ws = $this->shipment($task->ws_id);
        if ( ! $ws || ! $this->can_see($ws)) return array($this->fail('Not allowed.'), NULL, NULL);
        $tasks = $this->with_effective($this->tasks($ws->ws_id));
        foreach ($tasks as $x)
        {
            if ((int) $x->wt_id === (int) $wt_id)
            {
                $p = $this->perms($x, $ws);
                if ( ! $p['upload']) return array($this->fail('You cannot upload on this step right now.'), NULL, NULL);
                return array(NULL, $x, $p);
            }
        }
        return array($this->fail('Step not found.'), NULL, NULL);
    }

    public function add_file($task, $orig, $stored, $size)
    {
        $this->db->insert(TBL_WF_FILE, array(
            'wt_id' => (int) $task->wt_id, 'ws_id' => (int) $task->ws_id, 'wf_name' => $orig, 'wf_file' => $stored, 'wf_size' => (int) $size,
            'publish' => '1', 'add_uid' => $this->uid(), 'add_date' => $this->now(),
        ));
        $this->add_log($task->ws_id, $task->wt_id, 'File Added', NULL, NULL, $orig);
    }

    public function files($wt_id)
    {
        return $this->db->query(
            'SELECT f.*, s.s_name FROM ' . TBL_WF_FILE . ' f LEFT JOIN ' . TBL_STAKEHOLDER . " s ON s.s_id = f.add_uid WHERE f.wt_id = ? AND f.publish = '1' ORDER BY f.wf_id",
            array((int) $wt_id)
        )->result();
    }

    public function file($wf_id)
    {
        return $this->db->get_where(TBL_WF_FILE, array('wf_id' => (int) $wf_id, 'publish' => '1'))->row();
    }

    public function remove_file($wf_id)
    {
        $f = $this->file($wf_id);
        if ( ! $f) return $this->fail('File not found.');
        $task = $this->db->get_where(TBL_WF_TASK, array('wt_id' => $f->wt_id))->row();
        $ws = $task ? $this->shipment($task->ws_id) : NULL;
        if ( ! $ws || ! $this->can_see($ws)) return $this->fail('Not allowed.');
        $tasks = $this->with_effective($this->tasks($ws->ws_id));
        foreach ($tasks as $x)
        {
            if ((int) $x->wt_id === (int) $task->wt_id)
            {
                $p = $this->perms($x, $ws);
                if ( ! $p['upload']) return $this->fail('You cannot remove files on this step right now.');
                if ( ! is_admin_user() && (int) $f->add_uid !== $this->uid()) return $this->fail('Only the person who uploaded can remove this file.');
            }
        }
        $this->db->where('wf_id', (int) $wf_id)->update(TBL_WF_FILE, array('publish' => '0', 'del_uid' => $this->uid(), 'del_date' => $this->now()));
        $this->add_log($ws->ws_id, $task->wt_id, 'File Removed', NULL, NULL, $f->wf_name);
        return $this->ok('File removed.');
    }

    public function task_log($wt_id)
    {
        return $this->db->query(
            'SELECT l.*, s.s_name FROM ' . TBL_WF_LOG . ' l LEFT JOIN ' . TBL_STAKEHOLDER . ' s ON s.s_id = l.wl_uid WHERE l.wt_id = ? ORDER BY l.wl_id DESC',
            array((int) $wt_id)
        )->result();
    }

    public function history($ws_id)
    {
        return $this->db->query(
            'SELECT l.*, s.s_name, t.wt_no, t.wt_name FROM ' . TBL_WF_LOG . ' l LEFT JOIN ' . TBL_STAKEHOLDER . ' s ON s.s_id = l.wl_uid '
            . 'LEFT JOIN ' . TBL_WF_TASK . ' t ON t.wt_id = l.wt_id WHERE l.ws_id = ? ORDER BY l.wl_id DESC',
            array((int) $ws_id)
        )->result();
    }

    private function list_query($type, $term)
    {
        $uid = $this->uid();
        $this->db->select(
            'w.*, p.p_name, '
            . '(SELECT COUNT(*) FROM ' . TBL_WF_TASK . ' x WHERE x.ws_id = w.ws_id) AS total, '
            . '(SELECT COUNT(*) FROM ' . TBL_WF_TASK . " x WHERE x.ws_id = w.ws_id AND x.wt_status = 'Completed') AS done, "
            . '(SELECT y.wt_name FROM ' . TBL_WF_TASK . " y WHERE y.ws_id = w.ws_id AND y.wt_status <> 'Completed' ORDER BY y.wt_no LIMIT 1) AS current_step",
            FALSE
        );
        $this->db->from(TBL_WF_SHIPMENT . ' w');
        $this->db->join(TBL_PRODUCTS . ' p', 'p.p_id = w.ws_product_id', 'LEFT');
        $this->db->where('w.ws_type', $type)->where('w.publish', '1');
        if ( ! is_admin_user())
        {
            $this->db->group_start();
            $this->db->where('w.add_uid', $uid);
            $this->db->or_where('EXISTS (SELECT 1 FROM ' . TBL_WF_TASK . ' z WHERE z.ws_id = w.ws_id AND z.wt_s_id = ' . $uid . ')', NULL, FALSE);
            $this->db->group_end();
        }
        if ($term !== '')
        {
            $this->db->group_start();
            $this->db->like('w.ws_no', $term);
            $this->db->or_like('w.ws_buyer', $term);
            $this->db->or_like('w.ws_country', $term);
            $this->db->or_like('p.p_name', $term);
            $this->db->or_like('w.ws_status', $term);
            $this->db->group_end();
        }
        $cols = array('w.ws_no', 'w.ws_buyer', 'w.ws_country', 'p.p_name', 'w.ws_qty', 'w.ws_date', 'done', 'current_step', 'w.ws_status');
        $ord = isset($_REQUEST['order'][0]['column']) ? (int) $_REQUEST['order'][0]['column'] : -1;
        if ($ord >= 0 && isset($cols[$ord]))
        {
            $dir = (isset($_REQUEST['order'][0]['dir']) && $_REQUEST['order'][0]['dir'] === 'asc') ? 'asc' : 'desc';
            $this->db->order_by($cols[$ord], $dir);
        }
        else
        {
            $this->db->order_by('w.ws_id', 'desc');
        }
    }

    public function get_datatables($type)
    {
        $term = isset($_REQUEST['search']['value']) ? trim($_REQUEST['search']['value']) : '';
        $this->list_query($type, $term);
        if (isset($_REQUEST['length']) && (int) $_REQUEST['length'] !== -1)
        {
            $this->db->limit((int) $_REQUEST['length'], isset($_REQUEST['start']) ? (int) $_REQUEST['start'] : 0);
        }
        return $this->db->get()->result();
    }

    public function count_filtered($type)
    {
        $term = isset($_REQUEST['search']['value']) ? trim($_REQUEST['search']['value']) : '';
        $this->list_query($type, $term);
        return $this->db->get()->num_rows();
    }

    public function count_all($type)
    {
        $this->list_query($type, '');
        return $this->db->get()->num_rows();
    }

    private function running_tasks($type)
    {
        $rows = $this->db->query(
            'SELECT t.*, w.ws_no, w.ws_buyer, w.add_uid, s.s_name FROM ' . TBL_WF_TASK . ' t JOIN ' . TBL_WF_SHIPMENT . ' w ON w.ws_id = t.ws_id '
            . 'LEFT JOIN ' . TBL_STAKEHOLDER . " s ON s.s_id = t.wt_s_id WHERE w.ws_type = ? AND w.publish = '1' AND w.ws_status = 'Running' ORDER BY t.ws_id, t.wt_no",
            array($type)
        )->result();
        $groups = array();
        foreach ($rows as $r) $groups[$r->ws_id][] = $r;
        foreach ($groups as $g) $this->with_effective($g);
        return $groups;
    }

    public function my_tasks($type)
    {
        $uid = $this->uid();
        $admin = is_admin_user();
        $out = array();
        foreach ($this->running_tasks($type) as $g)
        {
            foreach ($g as $t)
            {
                $mine = (int) $t->wt_s_id === $uid;
                $wait = $admin && $t->eff === 'Submitted';
                $own = $mine && in_array($t->eff, array('Pending', 'In Progress', 'Submitted', 'On Hold'), TRUE);
                if ($wait || $own) $out[] = $t;
            }
        }
        return $out;
    }

    public function dashboard($type)
    {
        $d = array('shipments' => array('Running' => 0, 'Completed' => 0, 'Cancelled' => 0), 'tasks' => array(), 'people' => array(), 'progress' => array());
        foreach (array('Pending', 'In Progress', 'Submitted', 'Completed', 'Locked', 'On Hold') as $s) $d['tasks'][$s] = 0;
        $rows = $this->db->query('SELECT ws_status, COUNT(*) AS n FROM ' . TBL_WF_SHIPMENT . " WHERE ws_type = ? AND publish = '1' GROUP BY ws_status", array($type))->result();
        foreach ($rows as $r) $d['shipments'][$r->ws_status] = (int) $r->n;
        foreach ($this->running_tasks($type) as $ws_id => $g)
        {
            $done = 0;
            $current = NULL;
            foreach ($g as $t)
            {
                $d['tasks'][$t->eff]++;
                if ($t->wt_status === 'Completed') $done++;
                elseif ($current === NULL) $current = $t;
                if (in_array($t->eff, array('Pending', 'In Progress', 'Submitted', 'On Hold'), TRUE))
                {
                    $name = $t->s_name ? $t->s_name : $t->wt_person . ' (not assigned)';
                    if ( ! isset($d['people'][$name])) $d['people'][$name] = array('Pending' => 0, 'In Progress' => 0, 'Submitted' => 0, 'On Hold' => 0);
                    $d['people'][$name][$t->eff]++;
                }
            }
            $first = $g[0];
            $d['progress'][] = array(
                'ws_id' => $ws_id, 'ws_no' => $first->ws_no, 'buyer' => $first->ws_buyer, 'done' => $done, 'total' => count($g),
                'current' => $current ? ('Step ' . $current->wt_no . ' - ' . $current->wt_name) : '', 'eff' => $current ? $current->eff : '',
            );
        }
        ksort($d['people']);
        return $d;
    }
}
