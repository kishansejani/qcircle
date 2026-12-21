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
                                    <li class="breadcrumb-item active">My Tasks</li>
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
<?php if($alerts) { ?>
                                <div class="wf-alerts">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <b>New alerts (<?php echo count($alerts); ?>)</b>
                                        <button type="button" class="btn btn-primary" id="wf-alerts-read">Mark all read</button>
                                    </div>
                                    <ul>
<?php foreach($alerts as $a) { ?>
                                        <li><span class="badge badge-primary"><?php echo html_escape($a->wa_type); ?></span>
                                            <a href="<?php echo base_url($mod['slug'] . '/detail/' . (int) $a->ws_id . ($a->wt_id ? '#step-' . (int) $a->wt_id : '')); ?>"><?php echo html_escape($a->ws_no); ?></a>
                                            - <?php echo html_escape($a->wa_text); ?> <small class="text-muted"><?php echo wf_dt($a->wa_dt); ?></small></li>
<?php } ?>
                                    </ul>
                                </div>
<?php } ?>
                                <div class="wf-note">
<?php if(is_admin_user()) { ?>
                                    <p>A step appears here when an employee marks it <b>Done</b> and it is waiting for you to verify it.</p>
                                    <p>Open the step, check it and turn <b>Verified</b> to Yes. The next step then unlocks.</p>
<?php } else { ?>
                                    <p>Your steps appear here as soon as they unlock, that is, when the step before them is verified by Admin.</p>
<?php } ?>
                                </div>
                                <h6 class="mt-3"><?php echo is_admin_user() ? 'Waiting for your approval' : 'Your open steps'; ?></h6>
                                <table class="table table-bordered wf-list-simple">
                                    <thead>
                                        <tr>
                                            <th>Shipment</th>
                                            <th>Buyer</th>
                                            <th>Step</th>
                                            <th>Responsible</th>
                                            <th>Status</th>
                                            <th class="text-center">Open</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php foreach($rows as $r) { ?>
                                        <tr>
                                            <td data-label="Shipment"><?php echo html_escape($r->ws_no); ?></td>
                                            <td data-label="Buyer"><?php echo html_escape($r->ws_buyer); ?></td>
                                            <td data-label="Step"><?php echo sprintf('%02d', $r->wt_no) . ' - ' . html_escape($r->wt_name); ?></td>
                                            <td data-label="Responsible"><?php echo html_escape($r->s_name ? $r->s_name : $r->wt_person); ?></td>
                                            <td data-label="Status"><?php echo wf_badge($r->eff); ?></td>
                                            <td data-label="Open" class="text-center"><a class="edit_btn" href="<?php echo base_url($mod['slug'] . '/detail/' . (int) $r->ws_id . '#step-' . (int) $r->wt_id); ?>"><i class="bx bx-show"></i></a></td>
                                        </tr>
<?php } ?>
<?php if( ! $rows) { ?>
                                        <tr><td colspan="6" class="text-center text-muted">Nothing is waiting.</td></tr>
<?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php $this->load->view('include/footer'); ?>
</body>
</html>
