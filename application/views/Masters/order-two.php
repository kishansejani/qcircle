    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h3 class="mb-0 font-size-22"><?php echo (isset($heading) ? $heading : ""); ?></h3>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Agriculture</a></li>
                                    <li class="breadcrumb-item active"><?php echo (isset($heading) ? $heading : ""); ?></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Report Card: Best Product [Location Wise] - Income [Location Wise] - Report Result [Location Wise] -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h4 id="order_two_report_heading" class="card-title mb-0 font-size-16">Best Product - Income - Report Result</h4>
                                </div>
                                <div class="table-responsive">
                                    <table id="order_two_report_table" class="table table-bordered nowrap mb-0">
                                        <thead>
                                            <tr>
                                                <th>Location</th>
                                                <th>Best Product</th>
                                                <th>Income</th>
                                                <th>Report Result</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr><td colspan="4" class="text-center">Loading...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Order II Table & Modal -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title mt-0 font-size-20">Order II</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
    <?php echo form_open('#', array('class' => 'custom-validation row', 'id' => 'form', 'accept-charset' => 'utf-8')); ?>
        <?php echo form_input(array('name' => 'ao_id', 'id' => 'ao_id', 'type' => 'hidden')); ?>
        <div class="form-group col-12 col-md-4">
            <?php echo form_label('Country', 'ao_country_id'); ?>
            <?php echo form_dropdown('ao_country_id', array('' => '') + $country_array, '', 'class="form-control" required id="ao_country_id" tabindex="1"'); ?>
        </div>
        <div class="form-group col-12 col-md-4">
            <?php echo form_label('State', 'ao_state_id'); ?>
            <?php echo form_dropdown('ao_state_id', array('' => ''), '', 'class="form-control" required id="ao_state_id" tabindex="2"'); ?>
        </div>
        <div class="form-group col-12 col-md-4">
            <?php echo form_label('City', 'ao_city_id'); ?>
            <?php echo form_dropdown('ao_city_id', array('' => ''), '', 'class="form-control" required id="ao_city_id" tabindex="3"'); ?>
        </div>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Lease', 'ao_lease'); ?>
            <?php echo form_input(array('name' => 'ao_lease', 'id' => 'ao_lease', 'class' => 'form-control', 'tabindex' => '4')); ?>
        </div>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Quadrant', 'ao_quadrant'); ?>
            <?php
                $quadrants = array('' => '', 'Quadrant 1' => 'Quadrant 1', 'Quadrant 2' => 'Quadrant 2', 'Quadrant 3' => 'Quadrant 3', 'Quadrant 4' => 'Quadrant 4');
                echo form_dropdown('ao_quadrant', $quadrants, '', 'class="form-control" id="ao_quadrant" tabindex="5"');
            ?>
        </div>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Quadrant 1 - Winter (Product)', 'ao_winter_product_id'); ?>
            <?php echo form_dropdown('ao_winter_product_id', array('' => '') + $agri_product_array, '', 'class="form-control" id="ao_winter_product_id" tabindex="6"'); ?>
        </div>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Quadrant 1 - Winter (Income)', 'ao_winter_income'); ?>
            <?php echo form_input(array('name' => 'ao_winter_income', 'id' => 'ao_winter_income', 'type' => 'number', 'step' => '0.01', 'min' => '0', 'class' => 'form-control', 'tabindex' => '7')); ?>
        </div>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Quadrant 1 - Summer (Product)', 'ao_summer_product_id'); ?>
            <?php echo form_dropdown('ao_summer_product_id', array('' => '') + $agri_product_array, '', 'class="form-control" id="ao_summer_product_id" tabindex="8"'); ?>
        </div>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Quadrant 1 - Summer (Income)', 'ao_summer_income'); ?>
            <?php echo form_input(array('name' => 'ao_summer_income', 'id' => 'ao_summer_income', 'type' => 'number', 'step' => '0.01', 'min' => '0', 'class' => 'form-control', 'tabindex' => '9')); ?>
        </div>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Quadrant 1 - Monsoon (Product)', 'ao_monsoon_product_id'); ?>
            <?php echo form_dropdown('ao_monsoon_product_id', array('' => '') + $agri_product_array, '', 'class="form-control" id="ao_monsoon_product_id" tabindex="10"'); ?>
        </div>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Quadrant 1 - Monsoon (Income)', 'ao_monsoon_income'); ?>
            <?php echo form_input(array('name' => 'ao_monsoon_income', 'id' => 'ao_monsoon_income', 'type' => 'number', 'step' => '0.01', 'min' => '0', 'class' => 'form-control', 'tabindex' => '11')); ?>
        </div>
        <div class="form-group col-12">
            <?php echo form_label('Feedback', 'ao_feedback'); ?>
            <?php echo form_textarea(array('name' => 'ao_feedback', 'id' => 'ao_feedback', 'rows' => '2', 'class' => 'form-control', 'tabindex' => '12')); ?>
        </div>
        <style>
            #form .qc-select-label:empty::before {
                content: "\00a0";
            }
            #order_two_report_heading,
            #order_two_report_heading:hover {
                color: var(--theme-font-color, #987C16) !important;
            }
            #form label,
            .modal-title,
            .modal-header .close {
                color: var(--theme-font-color, #987C16) !important;
            }
            #data_info thead th.text-center,
            #data_info tbody td.text-center {
                text-align: center !important;
                vertical-align: middle !important;
            }
        </style>
        <div class="col-12 mt-2 mb-1">
            <?php echo form_button(array('type' => 'submit', 'id' => 'submit', 'class' => 'btn btn-primary waves-effect waves-light', 'content' => 'Save', 'tabindex' => '13')); ?>
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="14">Cancel</button>
        </div>
    <?php echo form_close(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Location</th>
                                            <th>Lease</th>
                                            <th>Quadrant</th>
                                            <th>Quadrant 1 - Winter</th>
                                            <th>Quadrant 1 - Summer</th>
                                            <th>Quadrant 1 - Monsoon</th>
                                            <?php if (!empty($can_view_feedback)) { ?>
                                                <th>Feedback</th>
                                            <?php } ?>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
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
