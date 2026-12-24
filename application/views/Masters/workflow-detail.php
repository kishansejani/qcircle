<link href="<?php echo base_url(); ?>assets/css/workflow.css?v=<?php echo @filemtime(FCPATH.'assets/css/workflow.css'); ?>" rel="stylesheet" type="text/css" />
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h3 class="mb-0 font-size-22"><?php echo html_escape($heading); ?></h3>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Agriculture</a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo base_url($mod['slug']); ?>"><?php echo html_escape($heading); ?></a></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <?php $total = count($tasks); $pct = $total ? round(($done / $total) * 100) : 0; ?>
                                <div class="wf-head" data-ws="<?php echo (int) $ws->ws_id; ?>" style="padding: 12px 16px; margin-bottom: 14px;">
                                    <div class="wf-progress-big" style="margin: 0;">
                                        <div class="progress"><div class="progress-bar wf-bar" style="width:<?php echo $pct; ?>%"></div></div>
                                        <small>Progress: <?php echo $pct; ?>%</small>
                                    </div>
                                </div>

                                <style>
                                    .wf-toggle-switch .square-switch input[switch="bool"] + label { width: 78px; height: 22px; font-size: 10.5px; line-height: 20px; }
                                    .wf-toggle-switch .square-switch input[switch="bool"] + label:before { line-height: 20px; right: 6px; }
                                    .wf-toggle-switch .square-switch input[switch="bool"] + label:after { width: 16px; height: 16px; top: 2px; left: 3px; }
                                    .wf-toggle-switch .square-switch input[switch="bool"]:checked + label:before { left: 6px; right: auto; }
                                    .wf-toggle-switch .square-switch input[switch="bool"]:checked + label:after { left: 58px; }
                                    .wf-doc-btn { font-size: 18px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
                                </style>
                                <div class="table-responsive wf-steps-wrap">
                                <table class="table table-bordered wf-steps">
                                    <thead>
                                        <tr>
                                            <th>Step</th>
                                            <th>Responsible - Identification</th>
                                            <th>Responsible - Name</th>
                                            <th class="text-center">Status</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th class="text-center">Document</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php
foreach($tasks as $t)
{
    $p = $perms[$t->wt_id];
    $is_complete = ($t->wt_status === 'Completed');
    $emp_code = wf_person_code($t->wt_person);
    $resp_id = $emp_code !== '' ? $emp_code : ($t->s_code ? $t->s_code : '-');
    $resp_name = trim((string) $t->wt_person) !== '' ? $t->wt_person : ($t->s_name ? $t->s_name : '-');
    $has_dt = ($is_complete && !empty($t->wt_complete_dt) && strpos((string) $t->wt_complete_dt, '0000') !== 0);
    $done_date = $has_dt ? date('d-m-Y', strtotime($t->wt_complete_dt)) : '-';
    $done_time = $has_dt ? date('h:i A', strtotime($t->wt_complete_dt)) : '-';
    $need_doc = ($t->wt_doc_required === 'Yes');
    $file_id = !empty($t->first_file_id) ? (int) $t->first_file_id : 0;
?>
                                        <tr class="wf-row wf-eff-<?php echo $is_complete ? 'completed' : 'pending'; ?>" id="step-<?php echo (int) $t->wt_id; ?>" data-id="<?php echo (int) $t->wt_id; ?>">
                                            <td data-label="Step"><?php echo html_escape(preg_replace('/\s*-\s*Agent$/i', '', $t->wt_name)); ?></td>
                                            <td data-label="Responsible - Identification"><?php echo html_escape($resp_id); ?></td>
                                            <td data-label="Responsible - Name"><?php echo html_escape($resp_name); ?></td>
                                            <td data-label="Status" class="text-center">
                                                <div class="wf-toggle-switch <?php echo ($p['toggle'] ? '' : 'disable_div'); ?>">
                                                    <div class="square-switch">
                                                        <input type="checkbox" id="wfToggle<?php echo (int) $t->wt_id; ?>" class="wf-toggle" switch="bool" data-id="<?php echo (int) $t->wt_id; ?>" <?php echo $is_complete ? 'checked' : ''; ?> <?php echo ($p['toggle'] ? '' : 'disabled'); ?> />
                                                        <label for="wfToggle<?php echo (int) $t->wt_id; ?>" data-on-label="Done" data-off-label="Pending"></label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td data-label="Date"><?php echo html_escape($done_date); ?></td>
                                            <td data-label="Time"><?php echo html_escape($done_time); ?></td>
                                            <td data-label="Document" class="text-center">
<?php if($need_doc) { ?>
    <?php if($file_id > 0) { ?>
                                                <a href="<?php echo base_url($mod['slug'] . '/file/' . $file_id); ?>" target="_blank" class="edit_btn wf-doc-btn" title="Open Document"><i class="bx bx-file"></i></a>
    <?php } elseif($p['upload']) { ?>
                                                <label for="wfFile<?php echo (int) $t->wt_id; ?>" class="edit_btn wf-doc-btn mb-0" title="Upload Document"><i class="bx bx-upload"></i></label>
                                                <input type="file" id="wfFile<?php echo (int) $t->wt_id; ?>" class="d-none wf-direct-file" data-id="<?php echo (int) $t->wt_id; ?>" accept=".pdf,.jpg,.jpeg,.png" />
    <?php } else { ?>
                                                -
    <?php } ?>
<?php } else { ?>
                                                -
<?php } ?>
                                            </td>
                                        </tr>
<?php } ?>
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php $this->load->view('include/footer'); ?>
</body>
</html>
