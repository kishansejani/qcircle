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
                                <div class="wf-head" data-ws="<?php echo (int) $ws->ws_id; ?>">
                                    <div class="wf-head-top">
                                        <div>
                                            <?php if($ws->ws_status === 'Completed') { ?><div class="wf-done-text font-weight-bold"><?php echo html_escape($mod['done_label']); ?></div><?php } ?>
                                        </div>
                                        <div class="wf-head-btns">
                                            <a href="<?php echo base_url($mod['slug']); ?>" class="btn btn-primary">Back</a>
                                        </div>
                                    </div>
                                    <div class="wf-progress-big mt-2">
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
                                            <th>Responsible</th>
                                            <th class="text-center">Done</th>
                                            <th>Date &amp; Time</th>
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
    $who = $emp_code !== '' ? $emp_code : ($t->s_code ? $t->s_code : $t->wt_person);
    $done_dt = ($is_complete && !empty($t->wt_complete_dt)) ? wf_dt($t->wt_complete_dt) : '-';
    $need_doc = ($t->wt_doc_required === 'Yes');
    $file_id = !empty($t->first_file_id) ? (int) $t->first_file_id : 0;
?>
                                        <tr class="wf-row wf-eff-<?php echo $is_complete ? 'completed' : 'pending'; ?>" id="step-<?php echo (int) $t->wt_id; ?>" data-id="<?php echo (int) $t->wt_id; ?>">
                                            <td data-label="Step"><b><?php echo html_escape($t->wt_name); ?></b>
<?php if($need_doc && $t->wt_doc_label) { ?>
                                                <small class="d-block text-muted"><?php echo html_escape($t->wt_doc_label); ?> <span class="text-danger">(required)</span></small>
<?php } ?>
                                            </td>
                                            <td data-label="Responsible"><?php echo html_escape($who); ?></td>
                                            <td data-label="Done" class="text-center">
                                                <div class="wf-toggle-switch <?php echo ($p['toggle'] ? '' : 'disable_div'); ?>">
                                                    <div class="square-switch">
                                                        <input type="checkbox" id="wfToggle<?php echo (int) $t->wt_id; ?>" class="wf-toggle" switch="bool" data-id="<?php echo (int) $t->wt_id; ?>" <?php echo $is_complete ? 'checked' : ''; ?> <?php echo ($p['toggle'] ? '' : 'disabled'); ?> />
                                                        <label for="wfToggle<?php echo (int) $t->wt_id; ?>" data-on-label="Done" data-off-label="Pending"></label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td data-label="Date &amp; Time"><?php echo html_escape($done_dt); ?></td>
                                            <td data-label="Document" class="text-center">
<?php if($need_doc) { ?>
    <?php if($file_id > 0) { ?>
                                                <a href="<?php echo base_url($mod['slug'] . '/file/' . $file_id); ?>" target="_blank" class="edit_btn wf-doc-btn" title="Open Document"><i class="bx bx-file"></i></a>
    <?php } else { ?>
                                                <label for="wfFile<?php echo (int) $t->wt_id; ?>" class="edit_btn wf-doc-btn mb-0" title="Upload Document"><i class="bx bx-upload"></i></label>
                                                <input type="file" id="wfFile<?php echo (int) $t->wt_id; ?>" class="d-none wf-direct-file" data-id="<?php echo (int) $t->wt_id; ?>" accept=".pdf,.jpg,.jpeg,.png" />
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
