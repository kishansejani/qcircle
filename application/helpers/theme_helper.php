<?php defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('get_default_theme_settings')) {
    function get_default_theme_settings()
    {
        return array(
            'font_family'          => '"Times New Roman", Times, serif',
            'font_weight'          => '400',
            'font_style'           => 'normal',
            'font_size'            => '14',
            'heading_size'         => '18',
            'font_color'           => '#1E1A14',
            'link_color'           => '#1E1A14',
            'link_hover_color'     => '#C5A059',

            'page_bg'              => '#F5F0E8',
            'topbar_bg'            => '#FCFBF8',
            'card_bg'              => '#FCFBF8',
            'card_border'          => '#D6C9B8',
            'footer_bg'            => '#FCFBF8',

            'navbar_bg'            => '#7A634D',
            'navbar_text'          => '#F5F0E8',
            'navbar_icon'          => '#E7D3A8',
            'navbar_hover_bg'      => '#8D745B',
            'navbar_hover_text'    => '#FFFFFF',

            'dropdown_bg'          => '#FCFBF8',
            'dropdown_text'        => '#1E1A14',
            'dropdown_hover_bg'    => '#F5F0E8',
            'dropdown_hover_text'  => '#C5A059',
            'dropdown_border'      => '#D6C9B8',

            'heading_color'        => '#1E1A14',
            'heading_hover_color'  => '#C5A059',

            'table_header_bg'      => '#E8DFD1',
            'table_header_text'    => '#1E1A14',
            'table_header_border'  => '#C5A059',
            'table_border'         => '#D6C9B8',
            'table_row_odd'        => '#FCFBF8',
            'table_row_even'       => '#F8F4ED',
            'table_row_hover'      => '#EFE8DC',
            'table_text'           => '#1E1A14',
            'search_box_border'    => '#D6C9B8',

            'accent_color'         => '#C5A059',
            'btn_primary_bg'       => '#7A634D',
            'btn_primary_text'     => '#F5F0E8',
            'switch_off_bg'        => '#D6C5B2',
            'switch_on_bg'         => '#7A634D',
            'badge_danger_bg'      => '#7A634D',
            'badge_danger_text'    => '#F5F0E8',
            'search_btn_bg'        => '#7A634D',
            'search_btn_text'      => '#F5F0E8',
            'search_btn_border'    => '#7A634D',
            'clear_btn_bg'         => '#D6C5B2',
            'clear_btn_text'       => '#1E1A14',
            'clear_btn_border'     => '#D6C9B8',
            'add_btn_bg'           => '#E8DFD1',
            'add_btn_text'         => '#1E1A14',
            'add_btn_border'       => '#D6C9B8',
            'edit_icon_color'      => '#1E1A14',
            'edit_icon_hover'      => '#C5A059',
            'delete_icon_color'    => '#1E1A14',
            'delete_icon_hover'    => '#C5A059',

            'modal_header_bg'      => '#F5F0E8',
            'modal_header_text'    => '#1E1A14',
            'modal_body_bg'        => '#FCFBF8',
            'modal_text'           => '#1E1A14',
            'modal_border'         => '#D6C9B8',
            'modal_field_border'   => '#D6C9B8',
            'modal_save_bg'        => '#7A634D',
            'modal_save_text'      => '#F5F0E8',
            'modal_save_border'    => '#7A634D',
            'modal_cancel_bg'      => '#D6C5B2',
            'modal_cancel_text'    => '#1E1A14',
            'modal_cancel_border'  => '#D6C9B8',

            'fab_bg'               => '#7A634D',
            'fab_icon'             => '#F5F0E8',
            'panel_bg'             => '#7A634D',
            'panel_text'           => '#F5F0E8',
        );
    }
}

if (!function_exists('get_theme_settings_file')) {
    function get_theme_settings_file()
    {
        return APPPATH . 'config/theme_settings.json';
    }
}

if (!function_exists('get_theme_settings_prev_file')) {
    function get_theme_settings_prev_file()
    {
        return APPPATH . 'config/theme_settings_prev.json';
    }
}

if (!function_exists('theme_fill_badge_colors')) {
    function theme_fill_badge_colors($settings, $saved)
    {
        if (!isset($saved['badge_danger_bg'])) {
            $settings['badge_danger_bg'] = $settings['font_color'];
        }
        if (!isset($saved['badge_danger_text'])) {
            $settings['badge_danger_text'] = $settings['card_bg'];
        }
        return $settings;
    }
}

if (!function_exists('theme_readable_color')) {
    function theme_readable_color($color, $bg, $fallback)
    {
        if (strcasecmp($color, $bg) !== 0) {
            return $color;
        }
        if (strcasecmp($fallback, $bg) !== 0) {
            return $fallback;
        }
        return '#1E1A14';
    }
}

if (!function_exists('theme_fill_button_colors')) {
    function theme_fill_button_colors($settings, $saved)
    {
        $from = array(
            'search_btn_bg'       => 'btn_primary_bg',
            'search_btn_text'     => 'btn_primary_text',
            'search_btn_border'   => 'btn_primary_bg',
            'clear_btn_bg'        => 'switch_off_bg',
            'clear_btn_text'      => 'font_color',
            'clear_btn_border'    => 'card_border',
            'add_btn_bg'          => 'table_header_bg',
            'add_btn_text'        => 'font_color',
            'add_btn_border'      => 'table_border',
            'edit_icon_color'     => 'link_color',
            'edit_icon_hover'     => 'link_hover_color',
            'delete_icon_color'   => 'font_color',
            'delete_icon_hover'   => 'link_hover_color',
            'search_box_border'   => 'font_color',
            'modal_field_border'  => 'font_color',
            'modal_save_bg'       => 'btn_primary_bg',
            'modal_save_text'     => 'btn_primary_text',
            'modal_save_border'   => 'btn_primary_bg',
            'modal_cancel_bg'     => 'switch_off_bg',
            'modal_cancel_text'   => 'font_color',
            'modal_cancel_border' => 'card_border',
        );
        foreach ($from as $key => $source) {
            if (!isset($saved[$key])) {
                $settings[$key] = $settings[$source];
            }
        }
        return $settings;
    }
}

if (!function_exists('get_theme_settings')) {
    function get_theme_settings()
    {
        $defaults = get_default_theme_settings();
        $file = get_theme_settings_file();
        if (file_exists($file)) {
            $raw = @file_get_contents($file);
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $merged = array_merge($defaults, array_intersect_key($decoded, $defaults));
                return theme_fill_button_colors(theme_fill_badge_colors($merged, $decoded), $decoded);
            }
        }
        return $defaults;
    }
}

if (!function_exists('render_theme_css_vars')) {
    function render_theme_css_vars()
    {
        $s = get_theme_settings();
        $css = "<style id=\"qcircle-dynamic-theme\">\n:root {\n";
        $css .= "  --theme-font-family: " . $s['font_family'] . ";\n";
        $css .= "  --theme-font-weight: " . $s['font_weight'] . ";\n";
        $css .= "  --theme-font-style: " . $s['font_style'] . ";\n";
        $css .= "  --theme-font-size: " . intval($s['font_size']) . "px;\n";
        $css .= "  --theme-heading-size: " . intval($s['heading_size']) . "px;\n";
        $css .= "  --theme-font-color: " . $s['font_color'] . ";\n";
        $css .= "  --theme-link-color: " . $s['link_color'] . ";\n";
        $css .= "  --theme-link-hover-color: " . $s['link_hover_color'] . ";\n";

        $css .= "  --theme-page-bg: " . $s['page_bg'] . ";\n";
        $css .= "  --theme-topbar-bg: " . $s['topbar_bg'] . ";\n";
        $css .= "  --theme-card-bg: " . $s['card_bg'] . ";\n";
        $css .= "  --theme-card-border: " . $s['card_border'] . ";\n";
        $css .= "  --theme-footer-bg: " . $s['footer_bg'] . ";\n";

        $css .= "  --theme-navbar-bg: " . $s['navbar_bg'] . ";\n";
        $css .= "  --theme-navbar-text: " . $s['navbar_text'] . ";\n";
        $css .= "  --theme-navbar-icon: " . $s['navbar_icon'] . ";\n";
        $css .= "  --theme-navbar-hover-bg: " . $s['navbar_hover_bg'] . ";\n";
        $css .= "  --theme-navbar-hover-text: " . $s['navbar_hover_text'] . ";\n";

        $css .= "  --theme-dropdown-bg: " . $s['dropdown_bg'] . ";\n";
        $css .= "  --theme-dropdown-text: " . $s['dropdown_text'] . ";\n";
        $css .= "  --theme-dropdown-hover-bg: " . $s['dropdown_hover_bg'] . ";\n";
        $css .= "  --theme-dropdown-hover-text: " . $s['dropdown_hover_text'] . ";\n";
        $css .= "  --theme-dropdown-border: " . $s['dropdown_border'] . ";\n";

        $css .= "  --theme-heading-color: " . $s['heading_color'] . ";\n";
        $css .= "  --theme-heading-hover-color: " . $s['heading_hover_color'] . ";\n";

        $css .= "  --theme-table-header-bg: " . $s['table_header_bg'] . ";\n";
        $css .= "  --theme-table-header-text: " . $s['table_header_text'] . ";\n";
        $css .= "  --theme-table-header-border: " . $s['table_header_border'] . ";\n";
        $css .= "  --theme-table-border: " . $s['table_border'] . ";\n";
        $css .= "  --theme-table-row-odd: " . $s['table_row_odd'] . ";\n";
        $css .= "  --theme-table-row-even: " . $s['table_row_even'] . ";\n";
        $css .= "  --theme-table-row-hover: " . $s['table_row_hover'] . ";\n";
        $css .= "  --theme-table-text: " . $s['table_text'] . ";\n";
        $css .= "  --theme-search-box-border: " . $s['search_box_border'] . ";\n";

        $css .= "  --theme-accent-color: " . $s['accent_color'] . ";\n";
        $css .= "  --theme-btn-primary-bg: " . $s['btn_primary_bg'] . ";\n";
        $css .= "  --theme-btn-primary-text: " . $s['btn_primary_text'] . ";\n";
        $css .= "  --theme-switch-off-bg: " . $s['switch_off_bg'] . ";\n";
        $css .= "  --theme-switch-on-bg: " . $s['switch_on_bg'] . ";\n";
        $css .= "  --theme-badge-danger-bg: " . $s['badge_danger_bg'] . ";\n";
        $css .= "  --theme-badge-danger-text: " . $s['badge_danger_text'] . ";\n";
        $css .= "  --theme-search-btn-bg: " . $s['search_btn_bg'] . ";\n";
        $css .= "  --theme-search-btn-text: " . $s['search_btn_text'] . ";\n";
        $css .= "  --theme-search-btn-border: " . $s['search_btn_border'] . ";\n";
        $css .= "  --theme-clear-btn-bg: " . $s['clear_btn_bg'] . ";\n";
        $css .= "  --theme-clear-btn-text: " . $s['clear_btn_text'] . ";\n";
        $css .= "  --theme-clear-btn-border: " . $s['clear_btn_border'] . ";\n";
        $css .= "  --theme-add-btn-bg: " . $s['add_btn_bg'] . ";\n";
        $css .= "  --theme-add-btn-text: " . $s['add_btn_text'] . ";\n";
        $css .= "  --theme-add-btn-border: " . $s['add_btn_border'] . ";\n";
        $css .= "  --theme-edit-icon-color: " . $s['edit_icon_color'] . ";\n";
        $css .= "  --theme-edit-icon-hover: " . $s['edit_icon_hover'] . ";\n";
        $css .= "  --theme-delete-icon-color: " . $s['delete_icon_color'] . ";\n";
        $css .= "  --theme-delete-icon-hover: " . $s['delete_icon_hover'] . ";\n";

        $css .= "  --theme-modal-header-bg: " . $s['modal_header_bg'] . ";\n";
        $css .= "  --theme-modal-header-text: " . theme_readable_color($s['modal_header_text'], $s['modal_header_bg'], $s['font_color']) . ";\n";
        $css .= "  --theme-modal-body-bg: " . $s['modal_body_bg'] . ";\n";
        $css .= "  --theme-modal-text: " . theme_readable_color($s['modal_text'], $s['modal_body_bg'], $s['font_color']) . ";\n";
        $css .= "  --theme-modal-border: " . $s['modal_border'] . ";\n";
        $css .= "  --theme-modal-field-border: " . theme_readable_color($s['modal_field_border'], $s['modal_body_bg'], $s['font_color']) . ";\n";
        $css .= "  --theme-modal-save-bg: " . $s['modal_save_bg'] . ";\n";
        $css .= "  --theme-modal-save-text: " . $s['modal_save_text'] . ";\n";
        $css .= "  --theme-modal-save-border: " . $s['modal_save_border'] . ";\n";
        $css .= "  --theme-modal-cancel-bg: " . $s['modal_cancel_bg'] . ";\n";
        $css .= "  --theme-modal-cancel-text: " . $s['modal_cancel_text'] . ";\n";
        $css .= "  --theme-modal-cancel-border: " . $s['modal_cancel_border'] . ";\n";

        $css .= "  --theme-fab-bg: " . $s['fab_bg'] . ";\n";
        $css .= "  --theme-fab-icon: " . $s['fab_icon'] . ";\n";
        $css .= "  --theme-panel-bg: " . $s['panel_bg'] . ";\n";
        $css .= "  --theme-panel-text: " . $s['panel_text'] . ";\n";
        $css .= "}\n</style>\n";
        return $css;
    }
}
