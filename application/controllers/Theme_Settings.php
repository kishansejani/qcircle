<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Theme_Settings extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('theme');
    }

    private function require_auth()
    {
        if ($this->session->userdata('validated') != true) {
            $this->output
                ->set_status_header(401)
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => false, 'message' => 'Unauthorized')));
            return false;
        }
        return true;
    }

    public function get()
    {
        if (!$this->require_auth()) return;
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('status' => true, 'data' => get_theme_settings())));
    }

    public function save()
    {
        if (!$this->require_auth()) return;

        $defaults = get_default_theme_settings();
        $input = $this->input->post(NULL, true);
        if (empty($input)) {
            $raw = file_get_contents('php://input');
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $input = $decoded;
            }
        }

        $allowed_fonts = array(
            '"Times New Roman", Times, serif',
            'Georgia, serif',
            'Arial, Helvetica, sans-serif',
            '"Poppins", sans-serif',
            '"Segoe UI", Tahoma, Geneva, Verdana, sans-serif',
            'Tahoma, Geneva, sans-serif',
            'Verdana, Geneva, sans-serif',
            '"Courier New", Courier, monospace'
        );
        $allowed_weights = array('400', '500', '600', '700');
        $allowed_styles  = array('normal', 'italic');

        $clean = get_theme_settings();
        foreach ($defaults as $key => $defaultVal) {
            if (!isset($input[$key])) continue;
            $val = trim((string) $input[$key]);

            if ($key === 'font_family') {
                if (in_array($val, $allowed_fonts, true)) {
                    $clean[$key] = $val;
                }
            } elseif ($key === 'font_weight') {
                if (in_array($val, $allowed_weights, true)) {
                    $clean[$key] = $val;
                }
            } elseif ($key === 'font_style') {
                if (in_array($val, $allowed_styles, true)) {
                    $clean[$key] = $val;
                }
            } elseif ($key === 'font_size' || $key === 'heading_size') {
                $num = intval($val);
                if ($num >= 11 && $num <= 32) {
                    $clean[$key] = (string) $num;
                }
            } else {
                if (preg_match('/^#[0-9A-Fa-f]{6}$/', $val)) {
                    $clean[$key] = strtoupper($val);
                }
            }
        }

        $file = get_theme_settings_file();
        $prev_file = get_theme_settings_prev_file();
        $before = get_theme_settings();
        if ($before != $clean) {
            @file_put_contents($prev_file, json_encode($before, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }
        $written = @file_put_contents($file, json_encode($clean, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        if ($written === false) {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => false, 'message' => 'Could not write theme settings file.')));
            return;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('status' => true, 'data' => $clean)));
    }

    public function reset()
    {
        if (!$this->require_auth()) return;

        $defaults = get_default_theme_settings();
        $file = get_theme_settings_file();
        $prev_file = get_theme_settings_prev_file();

        $restore = $defaults;
        if (file_exists($prev_file)) {
            $decoded = json_decode(@file_get_contents($prev_file), true);
            if (is_array($decoded)) {
                $restore = array_merge($defaults, array_intersect_key($decoded, $defaults));
                $restore = theme_fill_button_colors(theme_fill_badge_colors($restore, $decoded), $decoded);
            }
        }

        $written = @file_put_contents($file, json_encode($restore, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        if ($written === false) {
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => false, 'message' => 'Could not write theme settings file.')));
            return;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('status' => true, 'data' => $restore)));
    }
}
