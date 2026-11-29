    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h3 class="mb-0 font-size-22"><?php echo html_escape($heading); ?></h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <p class="mb-3">Please give your feedback to continue.</p>
                                <table class="table table-bordered mb-0">
                                    <thead><tr><th>Module</th><th class="text-right">Pending</th><th>Give Feedback</th></tr></thead>
                                    <tbody>
<?php foreach($due as $d) { ?>
                                        <tr>
                                            <td><?php echo html_escape($d['label']); ?></td>
                                            <td class="text-right"><?php echo (int) $d['count']; ?></td>
                                            <td><a class="btn btn-primary btn-sm" href="<?php echo base_url($d['url']); ?>">Open</a></td>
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
    <?php $this->load->view('include/footer'); ?>
</body>
</html>
