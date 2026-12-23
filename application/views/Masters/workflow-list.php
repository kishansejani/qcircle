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
                                    <li class="breadcrumb-item active"><?php echo html_escape($heading); ?></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title mt-0 font-size-20"></h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Buyer', 'ws_buyer'); ?>
            <?php echo form_input(array("name"=>"ws_buyer", "id"=>"ws_buyer", "class"=>"form-control", "required"=>"required", "tabindex"=>"1", "maxlength"=>"255"));?>
            <?php echo form_input(array("name"=>"ws_id", "id"=>"ws_id", "type"=>"hidden"))?>
        </div>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label($is_export ? 'Country' : 'Place', 'ws_country'); ?>
            <?php echo form_input(array("name"=>"ws_country", "id"=>"ws_country", "class"=>"form-control", "tabindex"=>"2", "maxlength"=>"120") + ($is_export ? array("required"=>"required") : array()));?>
        </div>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Product', 'ws_product_id'); ?>
            <?php echo form_dropdown('ws_product_id', array('' => 'Select Product') + $product_array, '', 'class="form-control" tabindex="3" required id="ws_product_id"'); ?>
        </div>
        <div class="form-group col-6 col-md-3">
            <?php echo form_label('Quantity', 'ws_qty'); ?>
            <input type="number" step="0.01" min="0.01" class="form-control" name="ws_qty" id="ws_qty" required tabindex="4">
        </div>
        <div class="form-group col-6 col-md-3">
            <?php echo form_label('Unit', 'ws_unit'); ?>
            <?php echo form_dropdown('ws_unit', $unit_array, 'Kg', 'class="form-control" tabindex="5" required id="ws_unit"'); ?>
        </div>
<?php if($is_export) { ?>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Containers (max 5)', 'ws_containers'); ?>
            <?php echo form_dropdown('ws_containers', array('1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'), '1', 'class="form-control" tabindex="6" required id="ws_containers"'); ?>
        </div>
<?php } ?>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Date', 'ws_date'); ?>
            <input type="text" class="form-control" name="ws_date" id="ws_date" data-date-format="dd M, yyyy" data-provide="datepicker" data-date-autoclose="true" required tabindex="7" autocomplete="none" onfocus="this.setAttribute('autocomplete', 'none');">
        </div>
<?php if($can_set_start) { ?>
        <div class="form-group col-12 <?php echo $is_export ? '' : 'col-md-6'; ?>" id="start_step_box">
            <?php echo form_label('Start from step (running order)', 'ws_start_step'); ?>
            <?php echo form_dropdown('ws_start_step', $step_names, '1', 'class="form-control" tabindex="8" id="ws_start_step"'); ?>
            <small class="text-muted">Steps before the chosen step are marked completed. Keep Step 01 for a new order.</small>
        </div>
<?php } ?>
        <div class="col-12 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"9"));?>
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="10">Cancel</button>
        </div>
    <?php echo form_close(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <table id="data_info" class="table table-bordered wf-list">
                                    <thead>
                                        <tr>
                                            <th>Shipment No</th>
                                            <th>Buyer</th>
                                            <th><?php echo $is_export ? 'Country' : 'Place'; ?></th>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Date</th>
                                            <th>Progress</th>
                                            <th>Current Step</th>
                                            <th>Status</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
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
