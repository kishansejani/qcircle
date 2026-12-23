var wfDirty = false;
var wfStepId = 0;

function wfRun(id, action, reason, extra) {
    var data = { wt_id: id, action: action, reason: reason || '' };
    if (extra) { $.extend(data, extra); }
    wfPost(CONTROLLER + '/task_action', data, function (r) {
        if (r.status == 'ok') {
            wfNotify('ok', r.message);
            wfDirty = true;
            if ($('#wfStepModal').hasClass('show')) {
                wfLoadStep(id);
            } else {
                setTimeout(function () { location.reload(); }, 600);
            }
        } else {
            wfNotify('not', r.message);
            if (!$('#wfStepModal').hasClass('show')) {
                setTimeout(function () { location.reload(); }, 1200);
            }
        }
    }, function () {
        if (!$('#wfStepModal').hasClass('show')) {
            setTimeout(function () { location.reload(); }, 1200);
        }
    });
}

function wfLoadStep(id) {
    wfStepId = id;
    $.ajax({
        url: CONTROLLER + '/task_info/' + id,
        type: 'GET',
        dataType: 'json',
        success: function (r) {
            $('#wfStepTitle').text(r.title);
            $('#wfStepBody').html(r.html);
            $('#wfStepModal').modal('show');
        },
        error: wfError
    });
}

function wfWithReason(needed, title, go) {
    if (needed) {
        wfAsk(title, 'Write the reason', go);
    } else {
        go('');
    }
}

$(document).on('click', '.wf-direct-upload-btn', function () {
    var id = $(this).data('id');
    $(this).closest('td').find('.wf-direct-file').trigger('click');
});

$(document).on('change', '.wf-direct-file', function () {
    var input = this;
    if (!input.files || !input.files.length) return;
    var id = $(input).data('id');
    var fd = new FormData();
    fd.append('wt_id', id);
    fd.append('wf_file', input.files[0]);
    fd.append('reason', '');
    wfPost(CONTROLLER + '/task_upload', fd, function (r) {
        wfNotify(r.status == 'ok' ? 'ok' : 'not', r.message);
        if (r.status == 'ok') {
            setTimeout(function () { location.reload(); }, 500);
        } else {
            $(input).val('');
        }
    }, function () {
        $(input).val('');
    });
});

$(document).on('change', '.wf-toggle', function () {
    var box = $(this);
    var id = box.data('id');
    var action = box.is(':checked') ? 'toggle_complete' : 'toggle_pending';
    wfRun(id, action, '');
});

$(document).on('change', '.wf-done', function () {
    var box = $(this);
    var id = box.data('id');
    if (!box.is(':checked')) {
        return;
    }
    var needed = String(box.data('reason')) === '1';
    var undo = function () { box.prop('checked', false); };
    if (needed) {
        wfAsk('This step belongs to someone else. Why are you marking it done?', 'Write the reason', function (reason) {
            wfRun(id, 'done', reason);
        });
        undo();
    } else {
        wfRun(id, 'done', '');
    }
});

$(document).on('change', '.wf-verify', function () {
    var box = $(this);
    if (!box.is(':checked')) {
        return;
    }
    wfRun(box.data('id'), 'approve', '');
});

$(document).on('click', '.wf-open', function () {
    wfLoadStep($(this).data('id'));
});

$('#wfStepModal').on('hidden.bs.modal', function () {
    if (wfDirty) {
        location.reload();
    }
});

$(document).on('click', '.wf-act', function () {
    var btn = $(this);
    var id = $('.wf-step').data('id');
    var action = btn.data('action');
    var needed = String($('.wf-step').data('reason')) === '1' && (action === 'start');
    if (btn.data('ask') || needed) {
        var titles = { hold: 'Why is this step on hold?', reject: 'Why is this step sent back?', reopen: 'Why is this step reopened?', start: 'This step belongs to someone else. Why do you start it?' };
        wfAsk(titles[action], 'Write the reason', function (reason) { wfRun(id, action, reason); });
    } else {
        wfRun(id, action, '');
    }
});

$(document).on('click', '.wf-assign-btn', function () {
    var id = $('.wf-step').data('id');
    var s_id = $('.wf-assign-sel').val();
    if (!s_id) {
        wfNotify('not', 'Select a Personnel.');
        return;
    }
    wfRun(id, 'assign', '', { s_id: s_id });
});

$(document).on('click', '.wf-save-remarks', function () {
    var id = $('.wf-step').data('id');
    wfPost(CONTROLLER + '/task_remarks', { wt_id: id, wt_remarks: $('.wf-remarks').val() }, function (r) {
        wfNotify(r.status == 'ok' ? 'ok' : 'not', r.message);
        if (r.status == 'ok') { wfDirty = true; wfLoadStep(id); }
    });
});

$(document).on('submit', '.wf-upload-form', function (e) {
    e.preventDefault();
    var form = this;
    var id = $('.wf-step').data('id');
    var needed = String($('.wf-step').data('reason')) === '1';
    var send = function (reason) {
        var fd = new FormData(form);
        fd.append('wt_id', id);
        fd.append('reason', reason);
        wfPost(CONTROLLER + '/task_upload', fd, function (r) {
            wfNotify(r.status == 'ok' ? 'ok' : 'not', r.message);
            if (r.status == 'ok') { wfDirty = true; wfLoadStep(id); }
        });
    };
    if (needed) {
        wfAsk('This step belongs to someone else. Why do you upload?', 'Write the reason', send);
    } else {
        send('');
    }
});

$(document).on('click', '.wf-file-del', function () {
    var fid = $(this).data('id');
    var id = $('.wf-step').data('id');
    Swal.fire({
        title: 'Remove this file?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, remove',
        cancelButtonText: 'Cancel',
        confirmButtonClass: 'btn btn-primary mt-2',
        cancelButtonClass: 'btn btn-danger ml-2 mt-2',
        buttonsStyling: false
    }).then(function (t) {
        if (!t.value) {
            return;
        }
        wfPost(CONTROLLER + '/file_remove', { wf_id: fid }, function (r) {
            wfNotify(r.status == 'ok' ? 'ok' : 'not', r.message);
            if (r.status == 'ok') { wfDirty = true; wfLoadStep(id); }
        });
    });
});

$('#wf-history').on('click', function () {
    var ws = $('.wf-head').data('ws');
    $.ajax({
        url: CONTROLLER + '/history/' + ws,
        type: 'GET',
        dataType: 'json',
        success: function (r) {
            $('#wfHistoryBody').html(r.html);
            $('#wfHistoryModal').modal('show');
        },
        error: wfError
    });
});

$('#wf-cancel').on('click', function () {
    var ws = $('.wf-head').data('ws');
    wfAsk('Why is this shipment cancelled?', 'Write the reason', function (reason) {
        wfPost(CONTROLLER + '/ajax_cancel', { ws_id: ws, reason: reason }, function (r) {
            wfNotify(r.status == 'ok' ? 'ok' : 'not', r.message);
            if (r.status == 'ok') { setTimeout(function () { location.reload(); }, 800); }
        });
    });
});

$(document).ready(function () {
    var hash = window.location.hash;
    if (hash && hash.indexOf('#step-') === 0) {
        var id = parseInt(hash.replace('#step-', ''), 10);
        if (id) { wfLoadStep(id); }
    }
});
