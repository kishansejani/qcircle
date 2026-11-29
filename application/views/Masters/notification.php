    <div class="main-content">
        <div class="page-content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h3 class="mb-0 font-size-22"><?php echo (isset($heading) ? $heading : ""); ?></h3>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                            <li class="breadcrumb-item active"><?php echo (isset($heading) ? $heading : ""); ?></li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Month filter: From - To (To is optional; only From = that one month) -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <form method="get" action="<?php echo base_url('notification/' . $report); ?>" class="form-inline" id="report_form">
                                            <label for="report" class="mr-2">Report</label>
                                            <?php echo form_dropdown('', $reports, $report, 'class="form-control mr-3" id="report"'); /* not sent: the report is in the address (notification/<report>) */ ?>
                                            <label for="from" class="mr-2">From Month</label>
                                            <input type="month" class="form-control mr-3" id="from" name="from" value="<?php echo html_escape($from); ?>" max="<?php echo date('Y-m'); ?>">
                                            <label for="to" class="mr-2">To Month</label>
                                            <input type="month" class="form-control mr-2" id="to" name="to" value="<?php echo html_escape($to); ?>">
                                            <button type="submit" class="btn btn-primary waves-effect waves-light mr-2">Show</button>
<?php if(!in_array($report, array('stakeholder', 'leave'), TRUE) && empty($generic['plain'])) { ?>
                                            <a href="<?php echo base_url('notification/' . $report); ?>" class="btn btn-secondary waves-effect waves-light"><?php echo ($default_months > 1) ? 'Last ' . (int) $default_months . ' Months' : 'Current Month'; ?></a>
<?php } ?>
                                        </form>
<?php if(isset($generic['limit'])) { /* QA6 - Dilation: time limit in minutes */ ?>
                                        <div class="form-inline mt-2"><label for="limit" class="mr-2">Exceed Limit (minutes)</label><input type="number" min="1" class="form-control mr-2" id="limit" name="limit" form="report_form" value="<?php echo (int) $generic['limit']; ?>" style="width:110px"><small class="text-muted">press Show after changing it</small></div>
<?php } ?>
<?php if(!empty($generic['plain'])) { ?>
<?php } elseif(isset($generic)) { ?>
                                        <p class="text-muted mb-0 mt-2"><?php echo html_escape($generic['note']); ?> Keep "To Month" empty to see only one month.</p>
<?php } elseif($report === 'leave') { ?>
<?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

<?php if($report === 'leave') { ?>
                        <!-- Average - Four Month (Leave) -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <style type="text/css">#data_info thead tr th:nth-child(-n+2), #data_info tbody tr td:nth-child(-n+2), #data_info tfoot tr td:first-child { text-align: left; }</style>
                                            <table id="data_info" class="table table-bordered dt-responsive nowrap mb-0" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>Identification</th>
                                                        <th>Name</th>
                                                        <th class="text-right">Average</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
<?php foreach($people as $row) { ?>
                                                    <tr>
                                                        <td><?php echo html_escape($row['code']); ?></td>
                                                        <td><?php echo html_escape(ucwords($row['name'])); ?></td>
                                                        <td class="text-right"><?php echo number_format($row['average'], 2); ?></td>
                                                    </tr>
<?php } ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td><strong>Total</strong></td>
                                                        <td></td>
                                                        <td class="text-right"><strong><?php echo number_format($leave_average, 2); ?></strong></td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
<?php } elseif(isset($generic)) { /* Every other report: cards + tables built by the controller (r_* methods). */ ?>
<?php if(!empty($generic['cards'])) { ?>
                        <div class="row">
<?php foreach($generic['cards'] as $c) { ?>
                            <div class="col-sm-6 col-xl-3">
                                <div class="card"><div class="card-body">
                                    <p class="text-muted mb-2"><?php echo html_escape($c['label']); ?></p>
                                    <h3 class="mb-0 text-primary"><?php echo $c['value']; /* numbers formatted / escaped in the controller */ ?></h3>
                                    <small class="text-muted"><?php echo html_escape($c['sub']); ?></small>
                                </div></div>
                            </div>
<?php } ?>
                        </div>
<?php } ?>
<?php foreach($generic['tables'] as $ti => $t) { ?>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
<?php if($t['title'] !== '') { ?>
                                        <h5 class="mb-3"><?php echo html_escape($t['title']); ?> &ndash; <?php echo html_escape($range_label); ?></h5>
<?php } ?>
                                        <div class="table-responsive">
                                            <style type="text/css">#report_table_<?php echo $ti; ?> thead tr th:nth-child(-n+<?php echo (int) $t['left']; ?>), #report_table_<?php echo $ti; ?> tbody tr td:nth-child(-n+<?php echo (int) $t['left']; ?>), #report_table_<?php echo $ti; ?> tfoot tr td:nth-child(-n+<?php echo (int) $t['left']; ?>) { text-align: left; }</style>
                                            <table id="report_table_<?php echo $ti; ?>" class="table table-bordered dt-responsive nowrap mb-0 report-table statutory-table" style="width:100%">
                                                <thead>
                                                    <tr>
<?php foreach($t['head'] as $hi => $h) { ?>
                                                        <th class="<?php echo ($hi < $t['left']) ? '' : 'text-right'; ?>"><?php echo html_escape($h); ?></th>
<?php } ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
<?php foreach($t['rows'] as $r) { $kids = isset($t['children'][$r[0]]) ? $t['children'][$r[0]] : NULL; /* Expense I / II: Head II rows under a Head I */ ?>
                                                    <tr<?php if($kids) { ?> class="has-children" style="cursor:pointer" data-head="<?php echo html_escape(json_encode($t['child_head'])); ?>" data-children="<?php echo html_escape(json_encode($kids)); ?>"<?php } ?>>
<?php foreach($r as $ci => $v) { ?>
                                                        <td class="<?php echo ($ci < $t['left']) ? '' : 'text-right'; ?>"><?php if($ci == 0 && $kids) { ?><i class="bx bx-chevron-right mr-1 child-caret"></i><?php } ?><?php echo html_escape($v); ?></td>
<?php } ?>
                                                    </tr>
<?php } ?>
                                                </tbody>
<?php if(!empty($t['foot'])) { ?>
                                                <tfoot>
                                                    <tr>
<?php foreach($t['foot'] as $ci => $v) { ?>
                                                        <td class="<?php echo ($ci < $t['left']) ? '' : 'text-right'; ?>"><strong><?php echo html_escape($v); ?></strong></td>
<?php } ?>
                                                    </tr>
                                                </tfoot>
<?php } ?>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
<?php } ?>
<?php } else { ?>
                        <!-- Month wise -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <style type="text/css">#data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1) { text-align: left; }</style>
                                            <table id="data_info" class="table table-bordered dt-responsive nowrap mb-0" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>Month</th>
                                                        <th class="text-right">Total</th>
                                                        <th class="text-right">Increase</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php foreach($trend as $t) { ?>
                                                    <tr>
                                                        <td><?php echo html_escape($t['label']); ?></td>
                                                        <td class="text-right"><?php echo (int) $t['total']; ?></td>
                                                        <td class="text-right"><?php echo ($t['growth'] === NULL) ? '&mdash;' : number_format($t['growth'], 2) . ' %'; ?></td>
                                                    </tr>
                                                <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
<?php } ?>
                    </div>
                </div>
    <?php $this->load->view('include/footer'); ?>
    <script>
    // Same table look as the other modules (DataTables header with sort arrows).
    $('#data_info').DataTable({ paging: false, searching: false, info: false, order: [] });
    $('.report-table').DataTable({ paging: false, searching: false, info: false, order: [] });
    // Expense I / II: click a Head I to show / hide its Head II rows.
    $('.report-table').on('click', 'tr.has-children', function () {
        var tr = $(this), row = $(this).closest('table').DataTable().row(this);
        if (row.child.isShown()) { row.child.hide(); tr.find('.child-caret').removeClass('bx-chevron-down').addClass('bx-chevron-right'); return; }
        var head = tr.data('head'), kids = tr.data('children'), esc = function (v) { return $('<div>').text(v).html(); };
        var html = '<table class="table table-sm table-bordered mb-0"><thead><tr><th>' + esc(head[0]) + '</th><th class="text-right">' + esc(head[1]) + '</th></tr></thead><tbody>';
        $.each(kids, function (i, k) { html += '<tr><td>' + esc(k[0]) + '</td><td class="text-right">' + esc(k[1]) + '</td></tr>'; });
        row.child(html + '</tbody></table>').show();
        tr.find('.child-caret').removeClass('bx-chevron-right').addClass('bx-chevron-down');
    });
    // Picking another report shows it for its default months.
    // Picking another report opens it at its own address with its default months: notification/<report>.
    $('#report').on('change', function () { window.location.href = BASEURL + 'notification/' + encodeURIComponent($(this).val()); });
    // Keep the address clean: empty From / To / Limit are not added to it.
    $('#report_form').on('submit', function () { $(this).find('#from, #to, #limit').each(function () { if (!this.value) { this.disabled = true; } }); });
    </script>
</body>
</html>
