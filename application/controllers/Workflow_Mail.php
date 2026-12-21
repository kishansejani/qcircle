<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Workflow_Mail extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('validated') != true)
        {
            redirect('login');
        }
        if ( ! is_admin_user())
        {
            show_error('Only Admin can change email settings.', 403, 'Access denied');
        }
        $this->load->helper(array('workflow', 'workflow_mail'));
    }

    public function index()
    {
        $data = array();
        $data['controller'] = base_url('email-settings');
        $data['page_title'] = 'Email Settings - Q Circle';
        $data['mail'] = wf_mail_settings();
        $data['extra_js'] = array('workflow-common', 'workflow-mail');
        $data['main_content'] = 'Masters/workflow-mail';
        $this->load->view('main_content', $data);
    }

    private function out($data)
    {
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    private function store()
    {
        if ($this->input->method() !== 'post') deny_json('Not allowed.');
        $s = wf_mail_settings();
        $to = wf_mail_split($this->input->post('to'));
        foreach ($to as $mail)
        {
            if ( ! filter_var($mail, FILTER_VALIDATE_EMAIL)) deny_json($mail . ' is not a valid email.');
        }
        if (count($to) > 20) deny_json('Maximum 20 email addresses.');
        $enabled = $this->input->post('enabled') === 'Yes';
        if ($enabled && ! $to) deny_json('Add at least one email address.');
        $from = trim((string) $this->input->post('from_email'));
        if ($from !== '' && ! filter_var($from, FILTER_VALIDATE_EMAIL)) deny_json('Sender email is not valid.');
        $port = (int) $this->input->post('port');
        if ($port < 1 || $port > 65535) deny_json('SMTP Port is not valid.');
        $secure = (string) $this->input->post('secure');
        if ( ! in_array($secure, array('tls', 'ssl', 'none'), TRUE)) deny_json('Select a valid Security.');
        $password = (string) $this->input->post('password');
        $username = trim((string) $this->input->post('username'));
        $s['enabled'] = $enabled;
        $s['to'] = $to;
        $s['host'] = trim((string) $this->input->post('host'));
        $s['port'] = $port;
        $s['secure'] = $secure;
        $s['username'] = $username;
        if ($password !== '') $s['password'] = $this->encryption->encrypt($password);
        if ($username === '') $s['password'] = '';
        $s['from_email'] = $from;
        $s['from_name'] = trim((string) $this->input->post('from_name'));
        if (file_put_contents(wf_mail_file(), json_encode($s), LOCK_EX) === FALSE) deny_json('Could not save settings.');
        return $s;
    }

    public function save()
    {
        $this->store();
        $this->out(array('status' => 'ok', 'message' => 'Email settings saved.'));
    }

    public function test()
    {
        $s = $this->store();
        $error = '';
        $ok = wf_mail_send('Q Circle - Test Email', 'This is a test email from Q Circle.', $error, $s);
        $this->out(array(
            'status' => $ok ? 'ok' : 'not',
            'message' => $ok ? 'Test email sent to ' . implode(', ', $s['to']) . '.' : 'Saved, but test email failed: ' . $error,
        ));
    }
}
