<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Workflow extends CI_Controller
{
    private $mod;
    private $code;

    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('validated') != true)
        {
            redirect('login');
        }
        $this->load->helper('workflow');
        $this->load->model('Workflow_Model', 'wf');
        if ( ! wf_can_use())
        {
            show_error('You are not allowed to open this module.', 403, 'Access denied');
        }
    }

    private function module($code)
    {
        $mod = wf_module($code);
        if ( ! $mod) show_404();
        $this->mod = $mod;
        $this->code = $code;
        return $mod;
    }

    private function out($data)
    {
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    private function post_only()
    {
        if ($this->input->method() !== 'post')
        {
            $this->output->set_status_header(405);
            $this->out(array('status' => 'not', 'message' => 'Not allowed.'));
            $this->output->_display();
            exit;
        }
    }

    private function page_data($tab, $title)
    {
        $data = array();
        $data['controller'] = base_url($this->mod['slug']);
        $data['page_title'] = $title . ' - Q Circle';
        $data['heading'] = $this->mod['name'];
        $data['code'] = $this->code;
        $data['mod'] = $this->mod;
        $data['tab'] = $tab;
        $data['is_export'] = $this->mod['export'];
        return $data;
    }

    private function load_shipment($ws_id)
    {
        $ws = $this->wf->shipment($ws_id);
        if ( ! $ws || $ws->ws_type !== $this->code) show_404();
        if ( ! $this->wf->can_see($ws)) show_error('You are not allowed to open this shipment.', 403, 'Access denied');
        return $ws;
    }

    private function guard_task($wt_id)
    {
        $row = $this->db->query(
            'SELECT w.ws_type FROM ' . TBL_WF_TASK . ' t JOIN ' . TBL_WF_SHIPMENT . ' w ON w.ws_id = t.ws_id WHERE t.wt_id = ?',
            array((int) $wt_id)
        )->row();
        if ( ! $row || $row->ws_type !== $this->code)
        {
            $this->out(array('status' => 'not', 'message' => 'Step not found.'));
            $this->output->_display();
            exit;
        }
    }

    private function collect()
    {
        $products = $this->Common->agri_product_array(1, 'array');
        $units = wf_units();
        $buyer = trim((string) $this->input->post('ws_buyer'));
        $country = trim((string) $this->input->post('ws_country'));
        $product = (int) $this->input->post('ws_product_id');
        $qty = trim((string) $this->input->post('ws_qty'));
        $unit = (string) $this->input->post('ws_unit');
        $date = DateTime::createFromFormat('d M, Y', (string) $this->input->post('ws_date'));
        if ($buyer === '') deny_json('Buyer is required.');
        if ($this->mod['export'] && $country === '') deny_json('Country is required.');
        if ( ! isset($products[$product])) deny_json('Select a valid Product.');
        if ( ! is_numeric($qty) || (float) $qty <= 0 || (float) $qty > 9999999999) deny_json('Quantity is not valid.');
        if ( ! isset($units[$unit])) deny_json('Select a valid Unit.');
        if ( ! $date) deny_json('Date is not valid.');
        $containers = NULL;
        if ($this->mod['export'])
        {
            $containers = (int) $this->input->post('ws_containers');
            if ($containers < 1 || $containers > 5) deny_json('Containers must be between 1 and 5.');
        }
        return array(
            'ws_buyer' => $buyer, 'ws_country' => $country === '' ? NULL : $country, 'ws_product_id' => $product,
            'ws_qty' => round((float) $qty, 2), 'ws_unit' => $unit, 'ws_containers' => $containers, 'ws_date' => $date->format('Y-m-d'),
        );
    }

    public function index($code)
    {
        $this->module($code);
        $latest = $this->db->query(
            'SELECT ws_id FROM ' . TBL_WF_SHIPMENT . " WHERE ws_type = ? AND publish = '1' ORDER BY ws_id DESC LIMIT 1",
            array($code)
        )->row();
        if ( ! $latest)
        {
            $products = $this->Common->agri_product_array(1, 'array');
            $first_pid = $products ? (int) key($products) : 1;
            $ws_id = $this->wf->create_shipment($code, array(
                'ws_buyer' => $this->mod['name'],
                'ws_country' => $this->mod['export'] ? 'India' : NULL,
                'ws_product_id' => $first_pid,
                'ws_qty' => 1,
                'ws_unit' => 'Kg',
                'ws_containers' => $this->mod['export'] ? 1 : NULL,
                'ws_date' => date('Y-m-d'),
            ), 1);
            if ($ws_id)
            {
                $this->detail($code, $ws_id);
                return;
            }
        }
        else
        {
            $this->detail($code, (int) $latest->ws_id);
            return;
        }
        $data = $this->page_data('shipments', $this->mod['name']);
        $data['extra_js'] = array('workflow-common', 'workflow-list');
        $data['button_title'] = 'Add New';
        $data['product_array'] = $this->Common->agri_product_array(1, 'array');
        $data['unit_array'] = wf_units();
        $data['can_set_start'] = is_admin_user();
        $data['step_names'] = array();
        foreach ($this->mod['steps'] as $i => $s) $data['step_names'][$i + 1] = sprintf('%02d', $i + 1) . ' - ' . $s['name'];
        $data['main_content'] = 'Masters/workflow-list';
        $this->load->view('main_content', $data);
    }

    public function ajax_list($code)
    {
        $this->module($code);
        $list = $this->wf->get_datatables($code);
        $rows = array();
        foreach ($list as $w)
        {
            $pct = $w->total > 0 ? round(($w->done / $w->total) * 100) : 0;
            $view = base_url($this->mod['slug'] . '/detail/' . $w->ws_id);
            $row = array();
            $row[] = '<a href="' . $view . '" class="font-weight-bold">' . html_escape($w->ws_no) . '</a>';
            $row[] = html_escape($w->ws_buyer);
            $row[] = html_escape($w->ws_country);
            $row[] = html_escape($w->p_name);
            $row[] = html_escape(rtrim(rtrim(number_format((float) $w->ws_qty, 2, '.', ''), '0'), '.') . ' ' . $w->ws_unit);
            $row[] = date('d-m-Y', strtotime($w->ws_date));
            $row[] = '<div class="wf-progress"><div class="progress"><div class="progress-bar wf-bar" style="width:' . $pct . '%"></div></div><small>' . (int) $w->done . ' / ' . (int) $w->total . '</small></div>';
            $row[] = $w->ws_status === 'Running' ? html_escape($w->current_step) : '';
            $row[] = wf_badge($w->ws_status);
            $action = '<a href="' . $view . '" class="edit_btn" title="Open"><i class="bx bx-show"></i></a> ';
            if ($this->wf->can_edit($w)) $action .= '<a href="javascript:void(0);" onclick="edit_data(\'' . (int) $w->ws_id . '\')" class="edit_btn" title="Edit"><i class="bx bx-edit"></i></a> ';
            if ($this->wf->can_delete($w)) $action .= '<a class="delete_btn" data-id="' . (int) $w->ws_id . '" title="Delete"><i class="bx bx-trash"></i></a>';
            $row[] = $action;
            $rows[] = $row;
        }
        $this->out(array(
            'draw' => isset($_POST['draw']) ? (int) $_POST['draw'] : 0,
            'recordsTotal' => $this->wf->count_all($code),
            'recordsFiltered' => $this->wf->count_filtered($code),
            'data' => $rows,
        ));
    }

    public function ajax_add($code)
    {
        $this->module($code);
        $this->post_only();
        $d = $this->collect();
        $start = 1;
        if (is_admin_user())
        {
            $start = (int) $this->input->post('ws_start_step');
            if ($start < 1 || $start > count($this->mod['steps'])) $start = 1;
        }
        $ws_id = $this->wf->create_shipment($code, $d, $start);
        if ( ! $ws_id)
        {
            $this->out(array('status' => 'not', 'message' => 'Could not save. Please try again.'));
            return;
        }
        $ws = $this->wf->shipment($ws_id);
        $this->out(array('status' => 'ok', 'message' => 'Shipment ' . $ws->ws_no . ' created with ' . count($this->mod['steps']) . ' steps.', 'ws_id' => $ws_id));
    }

    public function ajax_edit($code, $ws_id = 0)
    {
        $this->module($code);
        $ws = $this->wf->shipment($ws_id);
        if ( ! $ws || $ws->ws_type !== $code || ! $this->wf->can_edit($ws)) deny_json('You are not allowed to edit this shipment.');
        $this->out(array(
            'ws_id' => $ws->ws_id, 'ws_buyer' => $ws->ws_buyer, 'ws_country' => $ws->ws_country, 'ws_product_id' => $ws->ws_product_id,
            'ws_qty' => rtrim(rtrim($ws->ws_qty, '0'), '.'), 'ws_unit' => $ws->ws_unit, 'ws_containers' => $ws->ws_containers,
            'ws_date' => date('d M, Y', strtotime($ws->ws_date)), 'ws_no' => $ws->ws_no,
        ));
    }

    public function ajax_update($code)
    {
        $this->module($code);
        $this->post_only();
        $ws = $this->wf->shipment($this->input->post('ws_id'));
        if ( ! $ws || $ws->ws_type !== $code || ! $this->wf->can_edit($ws)) deny_json('You are not allowed to edit this shipment.');
        $this->wf->update_shipment($ws->ws_id, $this->collect());
        $this->out(array('status' => 'ok', 'message' => 'Shipment ' . $ws->ws_no . ' updated.'));
    }

    public function ajax_delete($code, $ws_id = 0)
    {
        $this->module($code);
        $this->post_only();
        $ws = $this->wf->shipment($ws_id);
        if ( ! $ws || $ws->ws_type !== $code || ! $this->wf->can_delete($ws))
        {
            $this->out(array('status' => 'not', 'tbl_name' => 'steps (work has started on this shipment)'));
            return;
        }
        $this->wf->delete_shipment($ws->ws_id);
        $this->out(array('status' => 'ok'));
    }

    public function ajax_cancel($code)
    {
        $this->module($code);
        $this->post_only();
        $ws = $this->wf->shipment($this->input->post('ws_id'));
        if ( ! $ws || $ws->ws_type !== $code) deny_json('Shipment not found.');
        $this->out($this->wf->cancel($ws->ws_id, $this->input->post('reason')));
    }

    public function detail($code, $ws_id = 0)
    {
        $this->module($code);
        $ws = $this->load_shipment($ws_id);
        $this->wf->fill_unassigned($ws->ws_id);
        $tasks = $this->wf->with_effective($this->wf->tasks($ws->ws_id));
        $perms = array();
        $done = 0;
        foreach ($tasks as $t)
        {
            $perms[$t->wt_id] = $this->wf->perms($t, $ws);
            if ($t->wt_status === 'Completed') $done++;
        }
        $products = $this->Common->agri_product_array(1, 'array');
        $data = $this->page_data('shipments', $ws->ws_no);
        $data['extra_js'] = array('workflow-common', 'workflow-detail');
        $data['ws'] = $ws;
        $data['tasks'] = $tasks;
        $data['perms'] = $perms;
        $data['done'] = $done;
        $data['product_name'] = isset($products[$ws->ws_product_id]) ? $products[$ws->ws_product_id] : '';
        $data['creator'] = $this->db->query('SELECT s_name FROM ' . TBL_STAKEHOLDER . ' WHERE s_id = ?', array((int) $ws->add_uid))->row();
        $data['can_cancel'] = $ws->ws_status === 'Running';
        $data['main_content'] = 'Masters/workflow-detail';
        $this->load->view('main_content', $data);
    }

    public function task_info($code, $wt_id = 0)
    {
        $this->module($code);
        $task = $this->db->get_where(TBL_WF_TASK, array('wt_id' => (int) $wt_id))->row();
        if ( ! $task) deny_json('Step not found.');
        $ws = $this->load_shipment($task->ws_id);
        $tasks = $this->wf->with_effective($this->wf->tasks($ws->ws_id));
        $t = NULL;
        foreach ($tasks as $x) if ((int) $x->wt_id === (int) $wt_id) $t = $x;
        $names = array();
        foreach (array($t->wt_submit_uid, $t->wt_approve_uid) as $id)
        {
            if ($id)
            {
                $r = $this->db->query('SELECT s_name FROM ' . TBL_STAKEHOLDER . ' WHERE s_id = ?', array((int) $id))->row();
                $names[$id] = $r ? $r->s_name : '';
            }
        }
        $html = $this->load->view('Masters/workflow-step-modal', array(
            't' => $t, 'ws' => $ws, 'p' => $this->wf->perms($t, $ws), 'files' => $this->wf->files($t->wt_id),
            'log' => $this->wf->task_log($t->wt_id), 'people' => $this->wf->personnel_list(), 'names' => $names, 'slug' => $this->mod['slug'],
            'me' => (int) $this->session->userdata('user_id'), 'admin' => is_admin_user(),
        ), TRUE);
        $this->out(array('status' => 'ok', 'title' => 'Step ' . $t->wt_no . ' - ' . $t->wt_name, 'html' => $html));
    }

    public function task_action($code)
    {
        $this->module($code);
        $this->post_only();
        $this->guard_task($this->input->post('wt_id'));
        $this->out($this->wf->act($this->input->post('wt_id'), (string) $this->input->post('action'), $this->input->post('reason'), (int) $this->input->post('s_id')));
    }

    public function task_remarks($code)
    {
        $this->module($code);
        $this->post_only();
        $this->guard_task($this->input->post('wt_id'));
        $this->out($this->wf->save_remarks($this->input->post('wt_id'), $this->input->post('wt_remarks')));
    }

    public function task_upload($code)
    {
        $this->module($code);
        $this->post_only();
        $wt_id = (int) $this->input->post('wt_id');
        $this->guard_task($wt_id);
        list($err, $t, $p) = $this->wf->task_for_upload($wt_id);
        if ($err)
        {
            $this->out($err);
            return;
        }
        $dir = APPPATH . 'wf_files/';
        if ( ! is_dir($dir)) @mkdir($dir, 0775, TRUE);
        $this->load->library('upload', array('upload_path' => $dir, 'allowed_types' => 'pdf|jpg|jpeg|png', 'max_size' => 0, 'encrypt_name' => TRUE));
        if ( ! $this->upload->do_upload('wf_file'))
        {
            $this->out(array('status' => 'not', 'message' => 'Only PDF or image files (JPG, PNG) can be uploaded. ' . strip_tags($this->upload->display_errors('', ' '))));
            return;
        }
        $info = $this->upload->data();
        $this->wf->add_file($t, $info['client_name'], $info['file_name'], (int) round($info['file_size'] * 1024));
        $this->out(array('status' => 'ok', 'message' => 'File uploaded.'));
    }

    public function file_remove($code)
    {
        $this->module($code);
        $this->post_only();
        $f = $this->wf->file($this->input->post('wf_id'));
        if ($f) $this->guard_task($f->wt_id);
        $this->out($this->wf->remove_file($this->input->post('wf_id')));
    }

    public function file($code, $wf_id = 0)
    {
        $this->module($code);
        $f = $this->wf->file($wf_id);
        if ( ! $f) show_404();
        $this->load_shipment($f->ws_id);
        $path = APPPATH . 'wf_files/' . basename($f->wf_file);
        if ( ! is_file($path)) show_404();
        $name = preg_replace('/[^A-Za-z0-9._ -]/', '_', $f->wf_name);
        $types = array('pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png');
        $ext = strtolower(pathinfo($f->wf_file, PATHINFO_EXTENSION));
        $this->output->set_content_type(isset($types[$ext]) ? $types[$ext] : 'application/pdf')
            ->set_header('Content-Disposition: inline; filename="' . $name . '"')
            ->set_header('X-Content-Type-Options: nosniff')
            ->set_output(file_get_contents($path));
    }

    public function history($code, $ws_id = 0)
    {
        $this->module($code);
        $this->load_shipment($ws_id);
        $html = '<div class="table-responsive"><table class="table table-sm table-bordered wf-log"><thead><tr><th>When</th><th>Who</th><th>Step</th><th>Action</th><th>Change</th><th>Reason / Note</th></tr></thead><tbody>';
        foreach ($this->wf->history($ws_id) as $l)
        {
            $change = ($l->wl_from || $l->wl_to) ? html_escape(trim($l->wl_from . ' > ' . $l->wl_to, ' >')) : '';
            $html .= '<tr><td>' . wf_dt($l->wl_dt) . '</td><td>' . html_escape($l->s_name) . '</td><td>'
                . ($l->wt_no ? html_escape(sprintf('%02d', $l->wt_no) . ' ' . $l->wt_name) : '') . '</td><td>' . html_escape($l->wl_action)
                . '</td><td>' . $change . '</td><td>' . html_escape($l->wl_reason) . '</td></tr>';
        }
        $html .= '</tbody></table></div>';
        $this->out(array('status' => 'ok', 'html' => $html));
    }

    public function my_tasks($code)
    {
        $this->module($code);
        $uid = (int) $this->session->userdata('user_id');
        $data = $this->page_data('tasks', 'My Tasks - ' . $this->mod['name']);
        $data['extra_js'] = array('workflow-common', 'workflow-tasks');
        $data['rows'] = $this->wf->my_tasks($code);
        $data['alerts'] = $this->wf->unread_alerts($uid);
        $data['main_content'] = 'Masters/workflow-tasks';
        $this->load->view('main_content', $data);
    }

    public function alerts_read($code)
    {
        $this->module($code);
        $this->post_only();
        $this->wf->mark_alerts_read((int) $this->session->userdata('user_id'));
        $this->out(array('status' => 'ok'));
    }

    public function dashboard($code)
    {
        $this->module($code);
        if ( ! is_admin_user()) show_error('Only the Administrator can open the dashboard.', 403, 'Access denied');
        $data = $this->page_data('dashboard', 'Dashboard - ' . $this->mod['name']);
        $data['extra_js'] = array('workflow-common');
        $data['d'] = $this->wf->dashboard($code);
        $data['main_content'] = 'Masters/workflow-dashboard';
        $this->load->view('main_content', $data);
    }
}
