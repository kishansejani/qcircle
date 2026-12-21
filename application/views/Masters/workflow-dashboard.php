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
                                    <li class="breadcrumb-item active">Dashboard</li>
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
                                <?php
                                $groups = array(
                                    'Shipments' => array(
                                        'Total' => array_sum($d['shipments']),
                                        'Running' => $d['shipments']['Running'],
                                        'Completed' => $d['shipments']['Completed'],
                                        'Cancelled' => $d['shipments']['Cancelled'],
                                    ),
                                    'Steps of running shipments' => array(
                                        'Completed' => $d['tasks']['Completed'],
                                        'Pending' => $d['tasks']['Pending'],
                                        'In Progress' => $d['tasks']['In Progress'],
                                        'Waiting Approval' => $d['tasks']['Submitted'],
                                        'On Hold' => $d['tasks']['On Hold'],
                                        'Locked' => $d['tasks']['Locked'],
                                    ),
                                );
                                ?>
<?php foreach($groups as $title => $tiles) { ?>
                                <div class="wf-box">
                                    <div class="wf-box-title"><?php echo html_escape($title); ?></div>
                                    <div class="wf-tiles <?php echo count($tiles) > 4 ? 'wf-tiles-6' : ''; ?>">
<?php foreach($tiles as $label => $count) { ?>
                                        <div class="wf-tile"><b><?php echo (int) $count; ?></b><span><?php echo html_escape($label); ?></span></div>
<?php } ?>
                                    </div>
                                </div>
<?php } ?>

                                <div class="row">
                                    <div class="col-12 col-xl-5">
                                        <div class="wf-box">
                                        <div class="wf-box-title">Employee-wise open steps</div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered wf-list-simple">
                                                <thead><tr><th>Employee</th><th>Pending</th><th>In Progress</th><th>Submitted</th><th>On Hold</th></tr></thead>
                                                <tbody>
<?php foreach($d['people'] as $name => $n) { ?>
                                                    <tr>
                                                        <td data-label="Employee"><?php echo html_escape($name); ?></td>
                                                        <td data-label="Pending"><?php echo (int) $n['Pending']; ?></td>
                                                        <td data-label="In Progress"><?php echo (int) $n['In Progress']; ?></td>
                                                        <td data-label="Submitted"><?php echo (int) $n['Submitted']; ?></td>
                                                        <td data-label="On Hold"><?php echo (int) $n['On Hold']; ?></td>
                                                    </tr>
<?php } ?>
<?php if( ! $d['people']) { ?>
                                                    <tr><td colspan="5" class="text-center text-muted">No open steps.</td></tr>
<?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xl-7">
                                        <div class="wf-box">
                                        <div class="wf-box-title">Shipment-wise progress</div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered wf-list-simple">
                                                <thead><tr><th>Shipment</th><th>Buyer</th><th>Progress</th><th>Current Step</th></tr></thead>
                                                <tbody>
<?php foreach($d['progress'] as $r) { $pct = $r['total'] ? round(($r['done'] / $r['total']) * 100) : 0; ?>
                                                    <tr>
                                                        <td data-label="Shipment"><a href="<?php echo base_url($mod['slug'] . '/detail/' . (int) $r['ws_id']); ?>"><?php echo html_escape($r['ws_no']); ?></a></td>
                                                        <td data-label="Buyer"><?php echo html_escape($r['buyer']); ?></td>
                                                        <td data-label="Progress"><div class="wf-progress"><div class="progress"><div class="progress-bar wf-bar" style="width:<?php echo $pct; ?>%"></div></div><small><?php echo (int) $r['done']; ?> / <?php echo (int) $r['total']; ?> (<?php echo $pct; ?>%)</small></div></td>
                                                        <td data-label="Current Step"><?php echo html_escape($r['current']); ?> <?php echo $r['eff'] ? wf_badge($r['eff']) : ''; ?></td>
                                                    </tr>
<?php } ?>
<?php if( ! $d['progress']) { ?>
                                                    <tr><td colspan="4" class="text-center text-muted">No running shipments.</td></tr>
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
                </div>
            </div>
        </div>
    <?php $this->load->view('include/footer'); ?>
</body>
</html>
