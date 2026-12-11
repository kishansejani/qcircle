<?php
$ts = function_exists('get_theme_settings') ? get_theme_settings() : array();
$ts_json = htmlspecialchars(json_encode($ts), ENT_QUOTES, 'UTF-8');
?>
<style id="qc-theme-drawer-styles">
    @keyframes qcFabFloat {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-6px);
        }
    }
    @keyframes qcFabRipple {
        0% {
            transform: scale(1);
            opacity: 0.65;
        }
        70% {
            transform: scale(1.48);
            opacity: 0;
        }
        100% {
            transform: scale(1.48);
            opacity: 0;
        }
    }
    @keyframes qcGearSpinCW {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }
    #qc-theme-fab {
        position: fixed;
        right: 24px;
        bottom: 24px;
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background-color: var(--theme-fab-bg, #7A634D);
        color: var(--theme-fab-icon, #F5F0E8);
        border: 2px solid rgba(255, 255, 255, 0.18);
        box-shadow: 0 6px 20px rgba(19, 33, 60, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: grab;
        touch-action: none;
        user-select: none;
        z-index: 9998;
        animation: qcFabFloat 2.6s ease-in-out infinite;
        transition: box-shadow 0.2s ease;
    }
    #qc-theme-fab.dragging {
        cursor: grabbing;
        animation: none;
    }
    #qc-theme-fab::before {
        content: "";
        position: absolute;
        inset: -2px;
        border-radius: 50%;
        background: rgba(197, 160, 89, 0.42);
        z-index: -1;
        pointer-events: none;
        animation: qcFabRipple 2s ease-out infinite;
    }
    #qc-theme-fab:hover {
        box-shadow: 0 8px 26px rgba(19, 33, 60, 0.48);
    }
    #qc-theme-fab i {
        font-size: 24px;
        color: var(--theme-fab-icon, #F5F0E8) !important;
        display: inline-block;
    }
    #qc-theme-fab:hover i {
        animation: qcGearSpinCW 1.1s linear infinite;
    }
    #qc-theme-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.35);
        z-index: 9998;
    }
    #qc-theme-backdrop.open {
        display: block;
    }
    #qc-theme-drawer {
        position: fixed;
        top: 0;
        right: -410px;
        width: 390px;
        max-width: 94vw;
        height: 100vh;
        background: #FFFFFF;
        color: #1F2937;
        box-shadow: -6px 0 28px rgba(0, 0, 0, 0.18);
        z-index: 9999;
        display: flex;
        flex-direction: column;
        transition: right 0.25s ease;
    }
    #qc-theme-drawer.open {
        right: 0;
    }
    .qc-ts-header {
        padding: 14px 18px;
        background: var(--theme-panel-bg, #7A634D);
        color: var(--theme-panel-text, #F5F0E8);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .qc-ts-header h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
        color: var(--theme-panel-text, #F5F0E8);
    }
    .qc-ts-close {
        background: transparent;
        border: none;
        color: var(--theme-panel-text, #F5F0E8);
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        padding: 0 4px;
    }
    .qc-ts-body {
        flex: 1;
        overflow-y: auto;
        padding: 14px 16px;
        background: #F9FAFB;
    }
    .qc-ts-presets {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .qc-ts-preset-btn {
        font-size: 11.5px;
        padding: 5px 9px;
        border-radius: 5px;
        border: 1px solid #D1D5DB;
        background: #FFFFFF;
        color: #1F2937;
        cursor: pointer;
        font-weight: 500;
    }
    .qc-ts-preset-btn:hover {
        background: #F3F4F6;
        border-color: #9CA3AF;
    }
    .qc-ts-section {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        margin-bottom: 12px;
        overflow: hidden;
    }
    .qc-ts-section-title {
        padding: 10px 12px;
        background: #F3F4F6;
        font-size: 12.5px;
        font-weight: 600;
        color: #111827;
        border-bottom: 1px solid #E5E7EB;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .qc-ts-section-content {
        padding: 10px 12px;
    }
    .qc-ts-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 9px;
    }
    .qc-ts-row:last-child {
        margin-bottom: 0;
    }
    .qc-ts-row label {
        font-size: 12px;
        color: #374151;
        margin: 0;
        flex: 1;
    }
    .qc-ts-control {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .qc-ts-control input[type="color"] {
        width: 32px;
        height: 26px;
        padding: 1px;
        border: 1px solid #D1D5DB;
        border-radius: 4px;
        background: #FFFFFF;
        cursor: pointer;
    }
    .qc-ts-hex {
        font-size: 11px;
        color: #6B7280;
        width: 58px;
        text-align: right;
        font-family: monospace !important;
    }
    .qc-ts-select,
    .qc-ts-number {
        width: 155px;
        font-size: 12px;
        padding: 4px 7px;
        border: 1px solid #D1D5DB;
        border-radius: 4px;
        background: #FFFFFF;
        color: #111827;
    }
    .qc-ts-number {
        width: 72px;
    }
    .qc-ts-footer {
        padding: 12px 16px;
        background: #FFFFFF;
        border-top: 1px solid #E5E7EB;
        display: flex;
        gap: 8px;
    }
    .qc-ts-btn-save {
        flex: 1;
        background: var(--theme-panel-bg, #7A634D);
        color: var(--theme-panel-text, #F5F0E8);
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }
    .qc-ts-btn-save:hover {
        filter: brightness(1.15);
    }
    .qc-ts-btn-reset {
        background: #F3F4F6;
        color: #374151;
        border: 1px solid #D1D5DB;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        min-width: 90px;
        text-align: center;
    }
    .qc-ts-btn-reset:hover {
        background: #E5E7EB;
    }
    #qc-ts-status {
        font-size: 11.5px;
        text-align: center;
        padding: 4px 16px 0;
        color: #059669;
        display: none;
    }
</style>

<button type="button" id="qc-theme-fab" class="qc-ts-ignore" title="Theme & Color Settings" aria-label="Theme Settings">
    <i class="bx bx-cog qc-ts-ignore"></i>
</button>

<div id="qc-theme-backdrop"></div>

<aside id="qc-theme-drawer" data-initial="<?php echo $ts_json; ?>">
    <div class="qc-ts-header">
        <h5 class="qc-ts-ignore"><i class="bx bx-palette mr-1"></i> System Theme Settings</h5>
        <button type="button" class="qc-ts-close qc-ts-ignore" id="qc-theme-close">&times;</button>
    </div>

    <div class="qc-ts-body">
        <div class="qc-ts-presets">
            <button type="button" class="qc-ts-preset-btn qc-ts-ignore" data-preset="luxury">Off-White &amp; Black-Gold</button>
            <button type="button" class="qc-ts-preset-btn qc-ts-ignore" data-preset="beige">Light &amp; Dark Beige</button>
            <button type="button" class="qc-ts-preset-btn qc-ts-ignore" data-preset="classic">Classic Blue</button>
        </div>

        <div class="qc-ts-section">
            <div class="qc-ts-section-title">1. Font &amp; Typography <span>&#9662;</span></div>
            <div class="qc-ts-section-content">
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Font Family</label>
                    <select class="qc-ts-select qc-ts-ignore" data-key="font_family">
                        <option value='"Times New Roman", Times, serif'>Times New Roman</option>
                        <option value="Georgia, serif">Georgia</option>
                        <option value="Arial, Helvetica, sans-serif">Arial</option>
                        <option value='"Poppins", sans-serif'>Poppins</option>
                        <option value='"Segoe UI", Tahoma, Geneva, Verdana, sans-serif'>Segoe UI</option>
                        <option value="Tahoma, Geneva, sans-serif">Tahoma</option>
                        <option value="Verdana, Geneva, sans-serif">Verdana</option>
                        <option value='"Courier New", Courier, monospace'>Courier New</option>
                    </select>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Font Weight</label>
                    <select class="qc-ts-select qc-ts-ignore" data-key="font_weight">
                        <option value="400">Normal (400)</option>
                        <option value="500">Medium (500)</option>
                        <option value="600">Semi-Bold (600)</option>
                        <option value="700">Bold (700)</option>
                    </select>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Font Style</label>
                    <select class="qc-ts-select qc-ts-ignore" data-key="font_style">
                        <option value="normal">Normal</option>
                        <option value="italic">Italic</option>
                    </select>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Font Size (px)</label>
                    <input type="number" min="11" max="22" class="qc-ts-number qc-ts-ignore" data-key="font_size">
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Heading Size (px)</label>
                    <input type="number" min="14" max="30" class="qc-ts-number qc-ts-ignore" data-key="heading_size">
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Font Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="font_color">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Link Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="link_color">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Link Hover Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="link_hover_color">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="qc-ts-section">
            <div class="qc-ts-section-title">2. Background &amp; Card Colors <span>&#9662;</span></div>
            <div class="qc-ts-section-content">
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Page Background</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="page_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Topbar Background</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="topbar_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Card Background</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="card_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Card Border Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="card_border">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Footer Background</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="footer_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="qc-ts-section">
            <div class="qc-ts-section-title">3. Navbar &amp; Dropdown Colors <span>&#9662;</span></div>
            <div class="qc-ts-section-content">
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Navbar Background</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="navbar_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Navbar Text Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="navbar_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Navbar Icon Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="navbar_icon">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Navbar Hover BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="navbar_hover_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Navbar Hover Text</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="navbar_hover_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Dropdown Background</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="dropdown_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Dropdown Text Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="dropdown_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Dropdown Hover BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="dropdown_hover_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Dropdown Hover Text</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="dropdown_hover_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Dropdown Border Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="dropdown_border">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="qc-ts-section">
            <div class="qc-ts-section-title">4. Page &amp; Card Headings <span>&#9662;</span></div>
            <div class="qc-ts-section-content">
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Heading Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="heading_color">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Heading Hover Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="heading_hover_color">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="qc-ts-section">
            <div class="qc-ts-section-title">5. Table Colors <span>&#9662;</span></div>
            <div class="qc-ts-section-content">
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Table Heading BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="table_header_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Table Heading Text</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="table_header_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Table Heading Border</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="table_header_border">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Table Border Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="table_border">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Odd Row BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="table_row_odd">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Even Row BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="table_row_even">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Row Hover BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="table_row_hover">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Table Text Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="table_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Search Box Border</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="search_box_border">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="qc-ts-section">
            <div class="qc-ts-section-title">6. Buttons, Switches &amp; Accents <span>&#9662;</span></div>
            <div class="qc-ts-section-content">
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Accent / Gold Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="accent_color">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Primary Button BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="btn_primary_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Primary Button Text</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="btn_primary_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Switch Off BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="switch_off_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Switch On BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="switch_on_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Pending / Deactive Badge BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="badge_danger_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Pending / Deactive Badge Text</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="badge_danger_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Search Button BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="search_btn_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Search Button Text</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="search_btn_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Search Button Border</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="search_btn_border">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Clear Button BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="clear_btn_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Clear Button Text</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="clear_btn_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Clear Button Border</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="clear_btn_border">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">+ Add New Button BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="add_btn_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">+ Add New Button Text</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="add_btn_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">+ Add New Button Border</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="add_btn_border">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Edit Icon Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="edit_icon_color">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Edit Icon Hover</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="edit_icon_hover">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Delete Icon Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="delete_icon_color">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Delete Icon Hover</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="delete_icon_hover">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="qc-ts-section">
            <div class="qc-ts-section-title">7. Modal Colors <span>&#9662;</span></div>
            <div class="qc-ts-section-content">
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Modal Header BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="modal_header_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Modal Header Text</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="modal_header_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Modal Body BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="modal_body_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Modal Text Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="modal_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Modal Border Color</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="modal_border">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Modal Field Border</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="modal_field_border">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Modal Save Button BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="modal_save_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Modal Save Button Text</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="modal_save_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Modal Save Button Border</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="modal_save_border">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Modal Cancel Button BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="modal_cancel_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Modal Cancel Button Text</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="modal_cancel_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Modal Cancel Button Border</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="modal_cancel_border">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="qc-ts-section">
            <div class="qc-ts-section-title">8. Settings Button &amp; Panel <span>&#9662;</span></div>
            <div class="qc-ts-section-content">
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Settings Button BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="fab_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Settings Button Icon</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="fab_icon">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Panel Header &amp; Save BG</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="panel_bg">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
                <div class="qc-ts-row">
                    <label class="qc-ts-ignore">Panel Header &amp; Save Text</label>
                    <div class="qc-ts-control">
                        <input type="color" class="qc-ts-ignore" data-key="panel_text">
                        <span class="qc-ts-hex qc-ts-ignore"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="qc-ts-status" class="qc-ts-ignore"></div>
    <div class="qc-ts-footer">
        <button type="button" class="qc-ts-btn-reset qc-ts-ignore" id="qc-theme-reset">Reset</button>
        <button type="button" class="qc-ts-btn-save qc-ts-ignore" id="qc-theme-save">Save Theme</button>
    </div>
</aside>

<script>
(function () {
    var drawer = document.getElementById('qc-theme-drawer');
    var fab = document.getElementById('qc-theme-fab');
    var backdrop = document.getElementById('qc-theme-backdrop');
    var closeBtn = document.getElementById('qc-theme-close');
    var saveBtn = document.getElementById('qc-theme-save');
    var resetBtn = document.getElementById('qc-theme-reset');
    var statusEl = document.getElementById('qc-ts-status');

    var varMap = {
        font_family: '--theme-font-family',
        font_weight: '--theme-font-weight',
        font_style: '--theme-font-style',
        font_size: '--theme-font-size',
        heading_size: '--theme-heading-size',
        font_color: '--theme-font-color',
        link_color: '--theme-link-color',
        link_hover_color: '--theme-link-hover-color',
        page_bg: '--theme-page-bg',
        topbar_bg: '--theme-topbar-bg',
        card_bg: '--theme-card-bg',
        card_border: '--theme-card-border',
        footer_bg: '--theme-footer-bg',
        navbar_bg: '--theme-navbar-bg',
        navbar_text: '--theme-navbar-text',
        navbar_icon: '--theme-navbar-icon',
        navbar_hover_bg: '--theme-navbar-hover-bg',
        navbar_hover_text: '--theme-navbar-hover-text',
        dropdown_bg: '--theme-dropdown-bg',
        dropdown_text: '--theme-dropdown-text',
        dropdown_hover_bg: '--theme-dropdown-hover-bg',
        dropdown_hover_text: '--theme-dropdown-hover-text',
        dropdown_border: '--theme-dropdown-border',
        heading_color: '--theme-heading-color',
        heading_hover_color: '--theme-heading-hover-color',
        table_header_bg: '--theme-table-header-bg',
        table_header_text: '--theme-table-header-text',
        table_header_border: '--theme-table-header-border',
        table_border: '--theme-table-border',
        table_row_odd: '--theme-table-row-odd',
        table_row_even: '--theme-table-row-even',
        table_row_hover: '--theme-table-row-hover',
        table_text: '--theme-table-text',
        search_box_border: '--theme-search-box-border',
        accent_color: '--theme-accent-color',
        btn_primary_bg: '--theme-btn-primary-bg',
        btn_primary_text: '--theme-btn-primary-text',
        switch_off_bg: '--theme-switch-off-bg',
        switch_on_bg: '--theme-switch-on-bg',
        badge_danger_bg: '--theme-badge-danger-bg',
        badge_danger_text: '--theme-badge-danger-text',
        search_btn_bg: '--theme-search-btn-bg',
        search_btn_text: '--theme-search-btn-text',
        search_btn_border: '--theme-search-btn-border',
        clear_btn_bg: '--theme-clear-btn-bg',
        clear_btn_text: '--theme-clear-btn-text',
        clear_btn_border: '--theme-clear-btn-border',
        add_btn_bg: '--theme-add-btn-bg',
        add_btn_text: '--theme-add-btn-text',
        add_btn_border: '--theme-add-btn-border',
        edit_icon_color: '--theme-edit-icon-color',
        edit_icon_hover: '--theme-edit-icon-hover',
        delete_icon_color: '--theme-delete-icon-color',
        delete_icon_hover: '--theme-delete-icon-hover',
        modal_header_bg: '--theme-modal-header-bg',
        modal_header_text: '--theme-modal-header-text',
        modal_body_bg: '--theme-modal-body-bg',
        modal_text: '--theme-modal-text',
        modal_border: '--theme-modal-border',
        modal_field_border: '--theme-modal-field-border',
        modal_save_bg: '--theme-modal-save-bg',
        modal_save_text: '--theme-modal-save-text',
        modal_save_border: '--theme-modal-save-border',
        modal_cancel_bg: '--theme-modal-cancel-bg',
        modal_cancel_text: '--theme-modal-cancel-text',
        modal_cancel_border: '--theme-modal-cancel-border',
        fab_bg: '--theme-fab-bg',
        fab_icon: '--theme-fab-icon',
        panel_bg: '--theme-panel-bg',
        panel_text: '--theme-panel-text'
    };

    var presets = {
        luxury: {
            font_family: '"Times New Roman", Times, serif',
            font_weight: '400',
            font_style: 'normal',
            font_size: '14',
            heading_size: '18',
            font_color: '#1E1A14',
            link_color: '#1E1A14',
            link_hover_color: '#C5A059',
            page_bg: '#F5F0E8',
            topbar_bg: '#FCFBF8',
            card_bg: '#FCFBF8',
            card_border: '#D6C9B8',
            footer_bg: '#FCFBF8',
            navbar_bg: '#7A634D',
            navbar_text: '#F5F0E8',
            navbar_icon: '#E7D3A8',
            navbar_hover_bg: '#8D745B',
            navbar_hover_text: '#FFFFFF',
            dropdown_bg: '#FCFBF8',
            dropdown_text: '#1E1A14',
            dropdown_hover_bg: '#F5F0E8',
            dropdown_hover_text: '#C5A059',
            dropdown_border: '#D6C9B8',
            heading_color: '#1E1A14',
            heading_hover_color: '#C5A059',
            table_header_bg: '#E8DFD1',
            table_header_text: '#1E1A14',
            table_header_border: '#C5A059',
            table_border: '#D6C9B8',
            table_row_odd: '#FCFBF8',
            table_row_even: '#F8F4ED',
            table_row_hover: '#EFE8DC',
            table_text: '#1E1A14',
            search_box_border: '#D6C9B8',
            accent_color: '#C5A059',
            btn_primary_bg: '#7A634D',
            btn_primary_text: '#F5F0E8',
            switch_off_bg: '#D6C5B2',
            switch_on_bg: '#7A634D',
            badge_danger_bg: '#7A634D',
            badge_danger_text: '#F5F0E8',
            search_btn_bg: '#7A634D',
            search_btn_text: '#F5F0E8',
            search_btn_border: '#7A634D',
            clear_btn_bg: '#D6C5B2',
            clear_btn_text: '#1E1A14',
            clear_btn_border: '#D6C9B8',
            add_btn_bg: '#E8DFD1',
            add_btn_text: '#1E1A14',
            add_btn_border: '#D6C9B8',
            edit_icon_color: '#1E1A14',
            edit_icon_hover: '#C5A059',
            delete_icon_color: '#1E1A14',
            delete_icon_hover: '#C5A059',
            modal_header_bg: '#F5F0E8',
            modal_header_text: '#1E1A14',
            modal_body_bg: '#FCFBF8',
            modal_text: '#1E1A14',
            modal_border: '#D6C9B8',
            modal_field_border: '#D6C9B8',
            modal_save_bg: '#7A634D',
            modal_save_text: '#F5F0E8',
            modal_save_border: '#7A634D',
            modal_cancel_bg: '#D6C5B2',
            modal_cancel_text: '#1E1A14',
            modal_cancel_border: '#D6C9B8',
            fab_bg: '#7A634D',
            fab_icon: '#F5F0E8',
            panel_bg: '#7A634D',
            panel_text: '#F5F0E8'
        },
        beige: {
            font_family: '"Times New Roman", Times, serif',
            font_weight: '400',
            font_style: 'normal',
            font_size: '14',
            heading_size: '18',
            font_color: '#3B2E23',
            link_color: '#7A634D',
            link_hover_color: '#3B2E23',
            page_bg: '#E6D9C8',
            topbar_bg: '#FAF6F0',
            card_bg: '#FAF6F0',
            card_border: '#CBBBA6',
            footer_bg: '#FAF6F0',
            navbar_bg: '#7A634D',
            navbar_text: '#FAF6F0',
            navbar_icon: '#E5D4BD',
            navbar_hover_bg: '#634F3C',
            navbar_hover_text: '#FFFFFF',
            dropdown_bg: '#FAF6F0',
            dropdown_text: '#3B2E23',
            dropdown_hover_bg: '#E6D9C8',
            dropdown_hover_text: '#634F3C',
            dropdown_border: '#CBBBA6',
            heading_color: '#3B2E23',
            heading_hover_color: '#7A634D',
            table_header_bg: '#D8C8B4',
            table_header_text: '#3B2E23',
            table_header_border: '#7A634D',
            table_border: '#D8C8B4',
            table_row_odd: '#FAF6F0',
            table_row_even: '#F3ECE2',
            table_row_hover: '#E7DCCE',
            table_text: '#3B2E23',
            search_box_border: '#CBBBA6',
            accent_color: '#7A634D',
            btn_primary_bg: '#7A634D',
            btn_primary_text: '#FAF6F0',
            switch_off_bg: '#C9B39C',
            switch_on_bg: '#7A634D',
            badge_danger_bg: '#7A634D',
            badge_danger_text: '#FAF6F0',
            search_btn_bg: '#7A634D',
            search_btn_text: '#FAF6F0',
            search_btn_border: '#7A634D',
            clear_btn_bg: '#C9B39C',
            clear_btn_text: '#3B2E23',
            clear_btn_border: '#CBBBA6',
            add_btn_bg: '#D8C8B4',
            add_btn_text: '#3B2E23',
            add_btn_border: '#D8C8B4',
            edit_icon_color: '#7A634D',
            edit_icon_hover: '#3B2E23',
            delete_icon_color: '#3B2E23',
            delete_icon_hover: '#3B2E23',
            modal_header_bg: '#E6D9C8',
            modal_header_text: '#3B2E23',
            modal_body_bg: '#FAF6F0',
            modal_text: '#3B2E23',
            modal_border: '#CBBBA6',
            modal_field_border: '#CBBBA6',
            modal_save_bg: '#7A634D',
            modal_save_text: '#FAF6F0',
            modal_save_border: '#7A634D',
            modal_cancel_bg: '#C9B39C',
            modal_cancel_text: '#3B2E23',
            modal_cancel_border: '#CBBBA6',
            fab_bg: '#7A634D',
            fab_icon: '#F5F0E8',
            panel_bg: '#7A634D',
            panel_text: '#F5F0E8'
        },
        classic: {
            font_family: '"Poppins", sans-serif',
            font_weight: '500',
            font_style: 'normal',
            font_size: '13',
            heading_size: '20',
            font_color: '#495057',
            link_color: '#556EE6',
            link_hover_color: '#3449B8',
            page_bg: '#F8F8FB',
            topbar_bg: '#FFFFFF',
            card_bg: '#FFFFFF',
            card_border: '#EFF2F7',
            footer_bg: '#F2F2F5',
            navbar_bg: '#002B80',
            navbar_text: '#FFFFFF',
            navbar_icon: '#C7D6F5',
            navbar_hover_bg: '#0039A6',
            navbar_hover_text: '#FFFFFF',
            dropdown_bg: '#FFFFFF',
            dropdown_text: '#495057',
            dropdown_hover_bg: '#F8F9FA',
            dropdown_hover_text: '#556EE6',
            dropdown_border: '#EFF2F7',
            heading_color: '#002B80',
            heading_hover_color: '#556EE6',
            table_header_bg: '#F8F9FA',
            table_header_text: '#495057',
            table_header_border: '#EFF2F7',
            table_border: '#EFF2F7',
            table_row_odd: '#FFFFFF',
            table_row_even: '#FFFFFF',
            table_row_hover: '#F8F9FA',
            table_text: '#495057',
            search_box_border: '#CED4DA',
            accent_color: '#556EE6',
            btn_primary_bg: '#556EE6',
            btn_primary_text: '#FFFFFF',
            switch_off_bg: '#F46A6A',
            switch_on_bg: '#34C38F',
            badge_danger_bg: '#F46A6A',
            badge_danger_text: '#FFFFFF',
            search_btn_bg: '#556EE6',
            search_btn_text: '#FFFFFF',
            search_btn_border: '#556EE6',
            clear_btn_bg: '#F46A6A',
            clear_btn_text: '#495057',
            clear_btn_border: '#EFF2F7',
            add_btn_bg: '#F8F9FA',
            add_btn_text: '#495057',
            add_btn_border: '#EFF2F7',
            edit_icon_color: '#556EE6',
            edit_icon_hover: '#3449B8',
            delete_icon_color: '#495057',
            delete_icon_hover: '#3449B8',
            modal_header_bg: '#F8F9FA',
            modal_header_text: '#002B80',
            modal_body_bg: '#FFFFFF',
            modal_text: '#495057',
            modal_border: '#EFF2F7',
            modal_field_border: '#CED4DA',
            modal_save_bg: '#556EE6',
            modal_save_text: '#FFFFFF',
            modal_save_border: '#556EE6',
            modal_cancel_bg: '#F46A6A',
            modal_cancel_text: '#495057',
            modal_cancel_border: '#EFF2F7',
            fab_bg: '#002B80',
            fab_icon: '#FFFFFF',
            panel_bg: '#002B80',
            panel_text: '#FFFFFF'
        }
    };

    var current = {};
    try {
        current = JSON.parse(drawer.getAttribute('data-initial') || '{}');
    } catch (e) {
        current = presets.luxury;
    }

    var savedTheme = Object.assign({}, current);

    var readableOn = {
        modal_header_text: 'modal_header_bg',
        modal_text: 'modal_body_bg',
        modal_field_border: 'modal_body_bg'
    };

    function sameColor(a, b) {
        return String(a || '').toUpperCase() === String(b || '').toUpperCase();
    }

    function readableColor(color, bg, fallback) {
        if (!sameColor(color, bg)) return color;
        if (fallback && !sameColor(fallback, bg)) return fallback;
        return '#1E1A14';
    }

    function applyToRoot(settings) {
        var root = document.documentElement;
        Object.keys(varMap).forEach(function (key) {
            if (settings[key] === undefined) return;
            var val = settings[key];
            if (key === 'font_size' || key === 'heading_size') {
                val = parseInt(val, 10) + 'px';
            }
            if (readableOn[key]) {
                val = readableColor(val, settings[readableOn[key]], settings.font_color);
            }
            root.style.setProperty(varMap[key], val);
        });
    }

    function syncInputs(settings) {
        var inputs = drawer.querySelectorAll('[data-key]');
        inputs.forEach(function (el) {
            var key = el.getAttribute('data-key');
            if (settings[key] === undefined) return;
            el.value = settings[key];
            if (el.type === 'color') {
                var hexSpan = el.parentElement.querySelector('.qc-ts-hex');
                if (hexSpan) hexSpan.textContent = settings[key].toUpperCase();
            }
        });
    }

    function openDrawer() {
        drawer.classList.add('open');
        backdrop.classList.add('open');
    }

    function closeDrawer() {
        drawer.classList.remove('open');
        backdrop.classList.remove('open');
    }

    function showStatus(msg, isError) {
        statusEl.textContent = msg;
        statusEl.style.color = isError ? '#DC2626' : '#059669';
        statusEl.style.display = 'block';
        setTimeout(function () { statusEl.style.display = 'none'; }, 3000);
    }

    syncInputs(current);

    try { localStorage.removeItem('qc_theme_fab_pos'); } catch (e) {}

    var isDragging = false;
    var hasDragged = false;
    var dragStartX = 0, dragStartY = 0, fabStartLeft = 0, fabStartTop = 0;

    function startDrag(clientX, clientY) {
        var rect = fab.getBoundingClientRect();
        isDragging = true;
        hasDragged = false;
        dragStartX = clientX;
        dragStartY = clientY;
        fabStartLeft = rect.left;
        fabStartTop = rect.top;
        fab.classList.add('dragging');
    }

    function moveDrag(clientX, clientY) {
        if (!isDragging) return;
        var dx = clientX - dragStartX;
        var dy = clientY - dragStartY;
        if (Math.abs(dx) > 4 || Math.abs(dy) > 4) {
            hasDragged = true;
        }
        if (!hasDragged) return;
        var maxL = Math.max(8, window.innerWidth - fab.offsetWidth - 8);
        var maxT = Math.max(8, window.innerHeight - fab.offsetHeight - 8);
        var newLeft = Math.min(Math.max(8, fabStartLeft + dx), maxL);
        var newTop = Math.min(Math.max(8, fabStartTop + dy), maxT);
        fab.style.left = newLeft + 'px';
        fab.style.top = newTop + 'px';
        fab.style.right = 'auto';
        fab.style.bottom = 'auto';
    }

    function endDrag() {
        if (!isDragging) return;
        isDragging = false;
        fab.classList.remove('dragging');
    }

    fab.addEventListener('mousedown', function (e) {
        if (e.button !== 0) return;
        startDrag(e.clientX, e.clientY);
    });
    document.addEventListener('mousemove', function (e) {
        moveDrag(e.clientX, e.clientY);
    });
    document.addEventListener('mouseup', endDrag);

    fab.addEventListener('touchstart', function (e) {
        if (e.touches && e.touches.length === 1) {
            startDrag(e.touches[0].clientX, e.touches[0].clientY);
        }
    }, { passive: true });
    document.addEventListener('touchmove', function (e) {
        if (isDragging && e.touches && e.touches.length === 1) {
            moveDrag(e.touches[0].clientX, e.touches[0].clientY);
        }
    }, { passive: true });
    document.addEventListener('touchend', endDrag);

    fab.addEventListener('click', function (e) {
        if (hasDragged) {
            e.preventDefault();
            e.stopPropagation();
            hasDragged = false;
            return;
        }
        openDrawer();
    });
    closeBtn.addEventListener('click', closeDrawer);
    backdrop.addEventListener('click', closeDrawer);

    drawer.querySelectorAll('.qc-ts-section-title').forEach(function (title) {
        title.addEventListener('click', function () {
            var content = title.nextElementSibling;
            content.style.display = (content.style.display === 'none') ? 'block' : 'none';
        });
    });

    drawer.querySelectorAll('[data-key]').forEach(function (el) {
        var evt = (el.tagName === 'SELECT' || el.type === 'number') ? 'change' : 'input';
        el.addEventListener(evt, function () {
            var key = el.getAttribute('data-key');
            current[key] = el.value;
            if (el.type === 'color') {
                var hexSpan = el.parentElement.querySelector('.qc-ts-hex');
                if (hexSpan) hexSpan.textContent = el.value.toUpperCase();
            }
            applyToRoot(current);
        });
    });

    drawer.querySelectorAll('[data-preset]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var name = btn.getAttribute('data-preset');
            if (!presets[name]) return;
            current = Object.assign({}, presets[name]);
            syncInputs(current);
            applyToRoot(current);
            showStatus('Preset preview applied. Click "Save Theme" to save.');
        });
    });

    saveBtn.addEventListener('click', function () {
        saveBtn.disabled = true;
        saveBtn.textContent = 'Saving...';
        jQuery.ajax({
            url: BASEURL + 'theme_settings/save',
            type: 'POST',
            data: current,
            dataType: 'json',
            success: function (res) {
                if (res && res.status) {
                    current = res.data;
                    savedTheme = Object.assign({}, res.data);
                    syncInputs(current);
                    applyToRoot(current);
                    showStatus('Theme saved for entire system!');
                    setTimeout(closeDrawer, 350);
                } else {
                    showStatus('Failed to save theme.', true);
                }
            },
            error: function () {
                showStatus('Error saving theme.', true);
            },
            complete: function () {
                saveBtn.disabled = false;
                saveBtn.textContent = 'Save Theme';
            }
        });
    });

    function hasUnsavedChanges() {
        return Object.keys(savedTheme).some(function (k) {
            return String(current[k]) !== String(savedTheme[k]);
        });
    }

    resetBtn.addEventListener('click', function () {
        if (hasUnsavedChanges()) {
            current = Object.assign({}, savedTheme);
            syncInputs(current);
            applyToRoot(current);
            showStatus('Unsaved changes removed. Back to your saved theme.');
            return;
        }
        resetBtn.disabled = true;
        jQuery.ajax({
            url: BASEURL + 'theme_settings/reset',
            type: 'POST',
            dataType: 'json',
            success: function (res) {
                if (res && res.status) {
                    current = res.data;
                    savedTheme = Object.assign({}, res.data);
                    syncInputs(current);
                    applyToRoot(current);
                    showStatus('Previous theme restored!');
                    setTimeout(closeDrawer, 350);
                } else {
                    showStatus('Reset failed.', true);
                }
            },
            error: function () {
                showStatus('Error resetting theme.', true);
            },
            complete: function () {
                resetBtn.disabled = false;
            }
        });
    });
})();
</script>
