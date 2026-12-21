<?php defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('wf_mail_file'))
{
    function wf_mail_file()
    {
        return APPPATH . 'config/wf_mail.json';
    }
}

if ( ! function_exists('wf_mail_settings'))
{
    function wf_mail_settings()
    {
        $s = array(
            'enabled' => FALSE, 'to' => array(), 'host' => '', 'port' => 587, 'secure' => 'tls',
            'username' => '', 'password' => '', 'from_email' => '', 'from_name' => 'Q Circle',
        );
        $file = wf_mail_file();
        $saved = is_file($file) ? json_decode((string) file_get_contents($file), TRUE) : NULL;
        return is_array($saved) ? array_merge($s, array_intersect_key($saved, $s)) : $s;
    }
}

if ( ! function_exists('wf_mail_split'))
{
    function wf_mail_split($text)
    {
        $list = array();
        foreach (preg_split('/[\s,;]+/', (string) $text, -1, PREG_SPLIT_NO_EMPTY) as $mail)
        {
            $list[strtolower($mail)] = $mail;
        }
        return array_values($list);
    }
}

if ( ! function_exists('wf_mail_send'))
{
    function wf_mail_send($subject, $html, &$error = NULL, $settings = NULL)
    {
        $CI =& get_instance();
        $s = $settings === NULL ? wf_mail_settings() : $settings;
        $error = '';
        if ( ! $s['to'])
        {
            $error = 'No email address is set.';
            return FALSE;
        }
        if ($s['host'] === '')
        {
            $error = 'SMTP Host is not set.';
            return FALSE;
        }
        $from = $s['from_email'] !== '' ? $s['from_email'] : $s['username'];
        if ( ! filter_var($from, FILTER_VALIDATE_EMAIL))
        {
            $error = 'Sender email is not set.';
            return FALSE;
        }
        try
        {
            $CI->load->library('phpmailer_lib');
            $mail = $CI->phpmailer_lib->load();
            $mail->isSMTP();
            $mail->Host = $s['host'];
            $mail->Port = (int) $s['port'];
            $mail->Timeout = 15;
            $mail->CharSet = 'UTF-8';
            $mail->SMTPSecure = $s['secure'] === 'none' ? '' : $s['secure'];
            $mail->SMTPAutoTLS = $s['secure'] !== 'none';
            $mail->SMTPAuth = $s['username'] !== '';
            if ($mail->SMTPAuth)
            {
                $mail->Username = $s['username'];
                $mail->Password = $s['password'] === '' ? '' : (string) $CI->encryption->decrypt($s['password']);
            }
            $mail->setFrom($from, $s['from_name']);
            foreach ($s['to'] as $to)
            {
                $mail->addAddress($to);
            }
            $mail->isHTML(TRUE);
            $mail->Subject = $subject;
            $mail->Body = $html;
            if ($mail->send()) return TRUE;
            $error = $mail->ErrorInfo;
        }
        catch (Exception $e)
        {
            $error = $e->getMessage();
        }
        log_message('error', 'Workflow mail failed: ' . $error);
        return FALSE;
    }
}
