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
                                            <a href="<?php echo base_url('notification/' . $report); ?>" class="btn btn-secondary waves-effect waves-light"><?php echo ($default_months > 1) ? 'Last ' . (int) $default_months . ' Months' : 'Current Month'; ?></a>
                                        </form>
<?php if(isset($generic['limit'])) { /* QA6 - Dilation: time limit in minutes */ ?>
                                        <div class="form-inline mt-2"><label for="limit" class="mr-2">Exceed Limit (minutes)</label><input type="number" min="1" class="form-control mr-2" id="limit" name="limit" form="report_form" value="<?php echo (int) $generic['limit']; ?>" style="width:110px"><small class="text-muted">press Show after changing it</small></div>
<?php } ?>
<?php if(isset($generic)) { ?>
                                        <p class="text-muted mb-0 mt-2"><?php echo html_escape($generic['note']); ?> Keep "To Month" empty to see only one month.</p>
<?php } elseif($report === 'leave') { ?>
                                        <p class="text-muted mb-0 mt-2">Leaves of every Personnel and Doctor in each month (by leave date). Average = total leaves &divide; number of months. Keep "To Month" empty to see only one month.</p>
<?php } else { ?>
                                        <p class="text-muted mb-0 mt-2">Keep "To Month" empty to see only one month. Customers = every registered stakeholder except the Administrator, counted by their joining date.</p>
<?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

<?php if($report === 'leave') { ?>
                        <!-- Average - Four Month (Leave) -->
                        <div class="row">
                            <div class="col-sm-6 col-xl-3">
                                <div class="card"><div class="card-body">
                                    <p class="text-muted mb-2">Leaves in <?php echo html_escape($range_label); ?></p>
                                    <h3 class="mb-0 text-primary"><?php echo (int) $leave_total; ?></h3>
                                    <small class="text-muted">all people together</small>
                                </div></div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="card"><div class="card-body">
                                    <p class="text-muted mb-2">Months</p>
                                    <h3 class="mb-0"><?php echo count($months); ?></h3>
                                    <small class="text-muted"><?php echo html_escape($range_label); ?></small>
                                </div></div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="card"><div class="card-body">
                                    <p class="text-muted mb-2">Average per month</p>
                                    <h3 class="mb-0"><?php echo number_format($leave_average, 2); ?></h3>
                                    <small class="text-muted">leaves &divide; months</small>
                                </div></div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="card"><div class="card-body">
                                    <p class="text-muted mb-2">Average per person</p>
                                    <h3 class="mb-0"><?php echo number_format($person_average, 2); ?></h3>
                                    <small class="text-muted">per month, <?php echo (int) $people_count; ?> people</small>
                                </div></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="mb-3">Leave &ndash; <?php echo html_escape($range_label); ?></h5>
                                        <div class="table-responsive">
                                            <style type="text/css">#data_info thead tr th:nth-child(-n+3), #data_info tbody tr td:nth-child(-n+3), #data_info tfoot tr td:first-child { text-align: left; }</style>
                                            <table id="data_info" class="table table-bordered dt-responsive nowrap mb-0" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>Identification</th>
                                                        <th>Name</th>
                                                        <th>Designation</th>
<?php foreach($months as $m) { ?>
                                                        <th class="text-right"><?php echo html_escape($m['label']); ?></th>
<?php } ?>
                                                        <th class="text-right">Total</th>
                                                        <th class="text-right">Average</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
<?php foreach($people as $row) { ?>
                                                    <tr>
                                                        <td><?php echo html_escape($row['code']); ?></td>
                                                        <td><?php echo html_escape(ucwords($row['name'])); ?></td>
                                                        <td><?php echo html_escape($row['type']); ?></td>
<?php foreach($row['months'] as $n) { ?>
                                                        <td class="text-right"><?php echo (int) $n; ?></td>
<?php } ?>
                                                        <td class="text-right"><?php echo (int) $row['total']; ?></td>
                                                        <td class="text-right"><?php echo number_format($row['average'], 2); ?></td>
                                                    </tr>
<?php } ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td><strong>Total</strong></td>
                                                        <td></td>
                                                        <td></td>
<?php foreach($month_totals as $n) { ?>
                                                        <td class="text-right"><strong><?php echo (int) $n; ?></strong></td>
<?php } ?>
                                                        <td class="text-right"><strong><?php echo (int) $leave_total; ?></strong></td>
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
<?php foreach($generic['tables'] as $ti => $t) { ?>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="mb-3"><?php echo html_escape($t['title']); ?> &ndash; <?php echo html_escape($range_label); ?></h5>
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
<?php foreach($t['rows'] as $r) { ?>
                                                    <tr>
<?php foreach($r as $ci => $v) { ?>
                                                        <td class="<?php echo ($ci < $t['left']) ? '' : 'text-right'; ?>"><?php echo html_escape($v); ?></td>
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
                        <!-- Summary -->
                        <div class="row">
                            <div class="col-sm-6 col-xl-3">
                                <div class="card"><div class="card-body">
                                    <p class="text-muted mb-2">Before <?php echo html_escape($from_label); ?></p>
                                    <h3 class="mb-0"><?php echo (int) $before; ?></h3>
                                    <small class="text-muted">customers till end of previous month</small>
                                </div></div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="card"><div class="card-body">
                                    <p class="text-muted mb-2">New in <?php echo html_escape($range_label); ?></p>
                                    <h3 class="mb-0 text-primary"><?php echo (int) $new; ?></h3>
                                    <small class="text-muted">joined in the selected month<?php echo ($to !== '') ? 's' : ''; ?></small>
                                </div></div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="card"><div class="card-body">
                                    <p class="text-muted mb-2">Increase</p>
                                    <h3 class="mb-0 <?php echo ($growth !== NULL && $growth > 0) ? 'text-success' : ''; ?>">
                                        <?php echo ($growth === NULL) ? '&mdash;' : number_format($growth, 2) . ' %'; ?>
                                    </h3>
                                    <small class="text-muted"><?php echo ($growth === NULL) ? 'no customers before to compare' : 'new &divide; before &times; 100'; ?></small>
                                </div></div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="card"><div class="card-body">
                                    <p class="text-muted mb-2">Total</p>
                                    <h3 class="mb-0"><?php echo (int) $total; ?></h3>
                                    <small class="text-muted">at end of <?php echo html_escape($to_label); ?></small>
                                </div></div>
                            </div>
                        </div>

                        <!-- Month wise -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="mb-3">Month wise &ndash; <?php echo html_escape($range_label); ?></h5>
                                        <div class="table-responsive">
                                            <style type="text/css">#data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1) { text-align: left; }</style>
                                            <table id="data_info" class="table table-bordered dt-responsive nowrap mb-0" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>Month</th>
                                                        <th class="text-right">Before</th>
                                                        <th class="text-right">New</th>
                                                        <th class="text-right">Total</th>
                                                        <th class="text-right">Increase</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php foreach($trend as $t) { ?>
                                                    <tr>
                                                        <td><?php echo html_escape($t['label']); ?></td>
                                                        <td class="text-right"><?php echo (int) $t['before']; ?></td>
                                                        <td class="text-right"><?php echo (int) $t['new']; ?></td>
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
    // Picking another report shows it for its default months.
    // Picking another report opens it at its own address with its default months: notification/<report>.
    $('#report').on('change', function () { window.location.href = BASEURL + 'notification/' + encodeURIComponent($(this).val()); });
    // Keep the address clean: empty From / To / Limit are not added to it.
    $('#report_form').on('submit', function () { $(this).find('#from, #to, #limit').each(function () { if (!this.value) { this.disabled = true; } }); });
    </script>
</body>
</html>
