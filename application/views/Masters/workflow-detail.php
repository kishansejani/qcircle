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
                                    <li class="breadcrumb-item active"><?php echo html_escape($ws->ws_no); ?></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <?php $this->load->view('Masters/workflow-tabs'); ?>
                                <?php $total = count($tasks); $pct = $total ? round(($done / $total) * 100) : 0; ?>
                                <div class="wf-head" data-ws="<?php echo (int) $ws->ws_id; ?>">
                                    <div class="wf-head-top">
                                        <div>
                                            <h4 class="mb-1"><?php echo html_escape($ws->ws_no); ?> <?php echo wf_badge($ws->ws_status); ?></h4>
                                            <?php if($ws->ws_status === 'Completed') { ?><div class="wf-done-text font-weight-bold"><?php echo html_escape($mod['done_label']); ?></div><?php } ?>
                                            <?php if($ws->ws_status === 'Cancelled') { ?><div class="text-danger">Cancelled: <?php echo html_escape($ws->ws_cancel_reason); ?></div><?php } ?>
                                        </div>
                                        <div class="wf-head-btns">
                                            <a href="<?php echo base_url($mod['slug']); ?>" class="btn btn-primary">Back</a>
                                            <button type="button" class="btn btn-primary" id="wf-history">History</button>
<?php if($can_cancel) { ?>
                                            <button type="button" class="btn btn-primary" id="wf-cancel">Cancel Shipment</button>
<?php } ?>
                                        </div>
                                    </div>
                                    <div class="wf-facts">
                                        <div><span>Buyer</span><b><?php echo html_escape($ws->ws_buyer); ?></b></div>
                                        <div><span><?php echo $is_export ? 'Country' : 'Place'; ?></span><b><?php echo html_escape($ws->ws_country); ?></b></div>
                                        <div><span>Product</span><b><?php echo html_escape($product_name); ?></b></div>
                                        <div><span>Quantity</span><b><?php echo html_escape(rtrim(rtrim(number_format((float) $ws->ws_qty, 2, '.', ''), '0'), '.') . ' ' . $ws->ws_unit); ?></b></div>
<?php if($is_export) { ?>
                                        <div><span>Containers</span><b><?php echo (int) $ws->ws_containers; ?></b></div>
<?php } ?>
                                        <div><span>Date</span><b><?php echo date('d-m-Y', strtotime($ws->ws_date)); ?></b></div>
                                        <div><span>Created by</span><b><?php echo html_escape($creator ? $creator->s_name : ''); ?></b></div>
                                    </div>
                                    <div class="wf-progress-big">
                                        <div class="progress"><div class="progress-bar wf-bar" style="width:<?php echo $pct; ?>%"></div></div>
                                        <small><?php echo (int) $done; ?> of <?php echo (int) $total; ?> steps completed (<?php echo $pct; ?>%)</small>
                                    </div>
                                </div>

                                <div class="table-responsive wf-steps-wrap">
                                <table class="table table-bordered wf-steps">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Step</th>
                                            <th>Responsible</th>
                                            <th>Status</th>
                                            <th>Files</th>
                                            <th class="text-center">Done</th>
                                            <th class="text-center">Verified</th>
                                            <th class="text-center">Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php
$phase = '';
foreach($tasks as $t)
{
    $p = $perms[$t->wt_id];
    if($t->wt_phase !== $phase)
    {
        $phase = $t->wt_phase;
        echo '<tr class="wf-phase"><td colspan="8">' . html_escape($phase) . '</td></tr>';
    }
    $done_on = in_array($t->wt_status, array('Submitted', 'Completed'), TRUE);
    $verified_on = $t->wt_status === 'Completed';
    $who = $t->s_name ? $t->s_code . ' - ' . $t->s_name : 'Not assigned (' . $t->wt_person . ')';
?>
                                        <tr class="wf-row wf-eff-<?php echo strtolower(str_replace(' ', '-', $t->eff)); ?>" id="step-<?php echo (int) $t->wt_id; ?>" data-id="<?php echo (int) $t->wt_id; ?>">
                                            <td data-label="#"><span class="wf-no"><?php echo sprintf('%02d', $t->wt_no); ?></span></td>
                                            <td data-label="Step"><b><?php echo html_escape($t->wt_name); ?></b>
<?php if($t->wt_doc_label) { ?>
                                                <small class="d-block text-muted"><?php echo html_escape($t->wt_doc_label); ?><?php echo $t->wt_doc_required === 'Yes' ? ' <span class="text-danger">(required)</span>' : ''; ?></small>
<?php } ?>
                                            </td>
                                            <td data-label="Responsible"><?php echo html_escape($who); ?></td>
                                            <td data-label="Status"><?php echo wf_badge($t->eff); ?></td>
                                            <td data-label="Files"><?php echo (int) $t->files > 0 ? '<i class="bx bx-file"></i> ' . (int) $t->files : '-'; ?></td>
                                            <td data-label="Done" class="text-center">
                                                <div class="<?php echo ($p['done'] ? '' : 'disable_div'); ?>">
                                                    <div class="square-switch">
                                                        <input type="checkbox" id="done<?php echo (int) $t->wt_id; ?>" class="wf-done" switch="bool" data-id="<?php echo (int) $t->wt_id; ?>" data-reason="<?php echo $p['reason_needed'] ? '1' : '0'; ?>" <?php echo $done_on ? 'checked' : ''; ?> <?php echo ($p['done'] ? '' : 'disabled'); ?> />
                                                        <label for="done<?php echo (int) $t->wt_id; ?>" data-on-label="Yes" data-off-label="No"></label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td data-label="Verified" class="text-center">
                                                <div class="<?php echo ($p['approve'] ? '' : 'disable_div'); ?>">
                                                    <div class="square-switch">
                                                        <input type="checkbox" id="verify<?php echo (int) $t->wt_id; ?>" class="wf-verify" switch="bool" data-id="<?php echo (int) $t->wt_id; ?>" <?php echo $verified_on ? 'checked' : ''; ?> <?php echo ($p['approve'] ? '' : 'disabled'); ?> />
                                                        <label for="verify<?php echo (int) $t->wt_id; ?>" data-on-label="Yes" data-off-label="No"></label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td data-label="Details" class="text-center">
                                                <a href="javascript:void(0);" class="edit_btn wf-open" data-id="<?php echo (int) $t->wt_id; ?>" title="Open"><i class="bx bx-show"></i></a>
                                            </td>
                                        </tr>
<?php } ?>
                                    </tbody>
                                </table>
                                </div>

                                <div class="modal fade" id="wfStepModal" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title mt-0 font-size-18" id="wfStepTitle"></h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                            </div>
                                            <div class="modal-body" id="wfStepBody"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="wfHistoryModal" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title mt-0 font-size-18">History - <?php echo html_escape($ws->ws_no); ?></h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="wf-note"><p>Every action on this shipment is recorded here: who did it, when, on which step and why. It cannot be edited.</p></div>
                                                <div id="wfHistoryBody"></div>
                                            </div>
                                        </div>
                                    </div>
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
