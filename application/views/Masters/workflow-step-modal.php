<?php
$who = $t->s_name ? $t->s_code . ' - ' . $t->s_name : 'Not assigned (' . $t->wt_person . ')';
$any = $p['start'] || $p['hold'] || $p['resume'] || $p['reject'] || $p['reopen'];
?>
<div class="wf-step" data-id="<?php echo (int) $t->wt_id; ?>" data-reason="<?php echo $p['reason_needed'] ? '1' : '0'; ?>">
    <div class="wf-step-top">
        <?php echo wf_badge($t->eff); ?>
<?php if($t->eff === 'Locked') { ?>
        <span class="text-muted ml-2">Locked until the earlier steps are completed.</span>
<?php } ?>
    </div>

    <div class="wf-kv-grid">
        <div><span>Responsible</span><b><?php echo html_escape($who); ?></b></div>
        <div><span>Phase</span><b><?php echo html_escape($t->wt_phase); ?></b></div>
        <div><span>Unlocked</span><b><?php echo wf_dt($t->wt_unlocked_dt); ?></b></div>
        <div><span>Started</span><b><?php echo wf_dt($t->wt_start_dt); ?></b></div>
        <div><span>Submitted</span><b><?php echo wf_dt($t->wt_submit_dt); ?><?php echo ($t->wt_submit_uid && isset($names[$t->wt_submit_uid])) ? ' by ' . html_escape($names[$t->wt_submit_uid]) : ''; ?></b></div>
        <div><span>Completed</span><b><?php echo wf_dt($t->wt_complete_dt); ?><?php echo ($t->wt_approve_uid && isset($names[$t->wt_approve_uid])) ? ' by ' . html_escape($names[$t->wt_approve_uid]) : ''; ?></b></div>
        <div><span>Reopened</span><b><?php echo (int) $t->wt_reopen_count; ?> time(s)</b></div>
        <div><span>File needed</span><b><?php echo $t->wt_doc_label ? html_escape($t->wt_doc_label) . ($t->wt_doc_required === 'Yes' ? ' (required)' : ' (optional)') : 'Not needed'; ?></b></div>
    </div>

    <h6 class="wf-sec">Files (PDF / Image)</h6>
<?php if($files) { ?>
    <ul class="wf-files">
<?php foreach($files as $f) { ?>
        <li>
            <a href="<?php echo base_url($slug . '/file/' . (int) $f->wf_id); ?>" target="_blank" rel="noopener"><i class="bx bx-file"></i> <?php echo html_escape($f->wf_name); ?></a>
            <small class="text-muted"><?php echo html_escape($f->s_name); ?> - <?php echo wf_dt($f->add_date); ?></small>
<?php if($p['upload'] && ($admin || (int) $f->add_uid === $me)) { ?>
            <a href="javascript:void(0);" class="wf-file-del text-danger" data-id="<?php echo (int) $f->wf_id; ?>" title="Remove"><i class="bx bx-trash"></i></a>
<?php } ?>
        </li>
<?php } ?>
    </ul>
<?php } else { ?>
    <p class="text-muted mb-2">No file uploaded.</p>
<?php } ?>
<?php if($p['upload']) { ?>
    <form class="wf-upload-form form-inline" enctype="multipart/form-data">
        <input type="file" name="wf_file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" class="form-control-file mr-2 mb-2" required />
        <button type="submit" class="btn btn-primary mb-2">Upload File</button>
    </form>
<?php } ?>

    <h6 class="wf-sec">Remarks</h6>
    <textarea class="form-control wf-remarks" rows="3" <?php echo $p['remarks'] ? '' : 'readonly'; ?>><?php echo html_escape($t->wt_remarks); ?></textarea>
<?php if($p['remarks']) { ?>
    <button type="button" class="btn btn-primary mt-2 wf-save-remarks">Save Remarks</button>
<?php } ?>

<?php if($p['assign']) { ?>
    <h6 class="wf-sec">Assign to</h6>
    <div class="wf-assign-row">
        <?php echo form_dropdown('wf_assign', array('' => 'Select Personnel') + $people, $t->wt_s_id, 'class="form-control wf-assign-sel"'); ?>
        <button type="button" class="btn btn-primary wf-assign-btn">Assign</button>
    </div>
<?php } ?>

<?php if($any) { ?>
    <h6 class="wf-sec">Actions</h6>
    <div class="wf-actions">
<?php if($p['start']) { ?><button type="button" class="btn btn-primary wf-act" data-action="start">Start</button><?php } ?>
<?php if($p['hold']) { ?><button type="button" class="btn btn-primary wf-act" data-action="hold" data-ask="1">Put On Hold</button><?php } ?>
<?php if($p['resume']) { ?><button type="button" class="btn btn-primary wf-act" data-action="resume">Resume</button><?php } ?>
<?php if($p['reject']) { ?><button type="button" class="btn btn-danger wf-act" data-action="reject" data-ask="1">Send Back</button><?php } ?>
<?php if($p['reopen']) { ?><button type="button" class="btn btn-danger wf-act" data-action="reopen" data-ask="1">Reopen</button><?php } ?>
    </div>
<?php } ?>

    <h6 class="wf-sec">History of this step</h6>
<?php if($log) { ?>
    <div class="table-responsive">
        <table class="table table-sm table-bordered wf-log">
            <thead><tr><th>When</th><th>Who</th><th>Action</th><th>Change</th><th>Reason / Note</th></tr></thead>
            <tbody>
<?php foreach($log as $l) { ?>
                <tr>
                    <td><?php echo wf_dt($l->wl_dt); ?></td>
                    <td><?php echo html_escape($l->s_name); ?></td>
                    <td><?php echo html_escape($l->wl_action); ?></td>
                    <td><?php echo html_escape(trim($l->wl_from . ' > ' . $l->wl_to, ' >')); ?></td>
                    <td><?php echo html_escape($l->wl_reason); ?></td>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
<?php } else { ?>
    <p class="text-muted">Nothing yet.</p>
<?php } ?>
</div>
