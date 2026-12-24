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
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title mt-0 font-size-20">Sell</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
    <?php echo form_open('#', array('class' => 'custom-validation row', 'id' => 'form', 'enctype' => 'multipart/form-data', 'accept-charset' => 'utf-8')); ?>
        <?php echo form_input(array('name' => 'as_id', 'id' => 'as_id', 'type' => 'hidden')); ?>
        <div class="form-group col-12 col-md-4">
            <?php echo form_label('Product', 'as_product_id'); ?>
            <?php echo form_dropdown('as_product_id', array('' => 'Select Product') + $agri_product_array, '', 'class="form-control" required id="as_product_id" tabindex="1"'); ?>
        </div>
        <div class="form-group col-12 col-md-4">
            <?php echo form_label('Quantity', 'as_qty'); ?>
            <?php echo form_input(array('name' => 'as_qty', 'id' => 'as_qty', 'class' => 'form-control', 'required' => 'required', 'placeholder' => 'e.g. 100 Kg', 'tabindex' => '2')); ?>
        </div>
        <div class="form-group col-12 col-md-4">
            <?php echo form_label('Rate', 'as_rate'); ?>
            <?php echo form_input(array('name' => 'as_rate', 'id' => 'as_rate', 'type' => 'number', 'step' => '0.01', 'min' => '0', 'class' => 'form-control', 'required' => 'required', 'placeholder' => 'Enter Rate', 'tabindex' => '3')); ?>
        </div>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Specification', 'as_specification'); ?>
            <?php echo form_input(array('name' => 'as_specification', 'id' => 'as_specification', 'class' => 'form-control', 'placeholder' => 'Enter Specification', 'tabindex' => '4')); ?>
        </div>
        <div class="form-group col-12 col-md-6">
            <?php echo form_label('Report (PDF)', 'as_report'); ?>
            <input type="file" name="as_report" id="as_report" class="form-control" accept=".pdf,application/pdf" tabindex="5" />
            <small id="prev_report" class="d-block mt-1"></small>
        </div>
        <div class="form-group col-12 col-md-4">
            <?php echo form_label('Country', 'as_country_id'); ?>
            <?php echo form_dropdown('as_country_id', array('' => 'Select Country') + $country_array, '', 'class="form-control" required id="as_country_id" tabindex="6"'); ?>
        </div>
        <div class="form-group col-12 col-md-4">
            <?php echo form_label('State', 'as_state_id'); ?>
            <?php echo form_dropdown('as_state_id', array('' => 'Select State'), '', 'class="form-control" required id="as_state_id" tabindex="7"'); ?>
        </div>
        <div class="form-group col-12 col-md-4">
            <?php echo form_label('City', 'as_city_id'); ?>
            <?php echo form_dropdown('as_city_id', array('' => 'Select City'), '', 'class="form-control" required id="as_city_id" tabindex="8"'); ?>
        </div>
        <style>
            .sell-dropzone {
                border: 2px dashed var(--theme-card-border, #D6C9B8);
                background-color: var(--theme-page-bg, #F5F0E8);
                border-radius: 8px;
                padding: 12px 10px;
                text-align: center;
                cursor: pointer;
                transition: border-color 0.2s ease, background-color 0.2s ease;
                height: 132px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                overflow: hidden;
            }
            .sell-dropzone:hover,
            .sell-dropzone.is-dragover {
                border-color: var(--theme-accent-color, #C5A059);
                background-color: var(--theme-card-bg, #FCFBF8);
            }
            .sell-dropzone i {
                font-size: 26px;
                color: var(--theme-accent-color, #C5A059);
                margin-bottom: 4px;
            }
            .sell-dropzone .dz-text {
                font-size: 12px;
                color: var(--theme-font-color, #1E1A14);
                opacity: 0.85;
                max-width: 100%;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
            .sell-dropzone img.dz-thumb,
            .sell-dropzone video.dz-thumb {
                height: 76px;
                max-width: 100%;
                border-radius: 6px;
                border: 1px solid var(--theme-card-border, #D6C9B8);
                object-fit: cover;
                background: #000000;
                cursor: zoom-in;
            }
            #data_info thead th.text-center,
            #data_info tbody td.text-center {
                text-align: center !important;
                vertical-align: middle !important;
            }
        </style>
        <div class="form-group col-12 col-md-4">
            <?php echo form_label('Upload Image I', 'as_image1'); ?>
            <label for="as_image1" class="sell-dropzone mb-0" data-target="as_image1">
                <i class="bx bx-cloud-upload"></i>
                <span class="dz-text">Drop Image I or click</span>
            </label>
            <input type="file" name="as_image1" id="as_image1" class="d-none sell-dz-input" accept="image/*" tabindex="9" />
        </div>
        <div class="form-group col-12 col-md-4">
            <?php echo form_label('Upload Image II', 'as_image2'); ?>
            <label for="as_image2" class="sell-dropzone mb-0" data-target="as_image2">
                <i class="bx bx-cloud-upload"></i>
                <span class="dz-text">Drop Image II or click</span>
            </label>
            <input type="file" name="as_image2" id="as_image2" class="d-none sell-dz-input" accept="image/*" tabindex="10" />
        </div>
        <div class="form-group col-12 col-md-4">
            <?php echo form_label('Upload Video', 'as_video'); ?>
            <label for="as_video" class="sell-dropzone mb-0" data-target="as_video">
                <i class="bx bx-video-plus"></i>
                <span class="dz-text">Drop Video or click</span>
            </label>
            <input type="file" name="as_video" id="as_video" class="d-none sell-dz-input" accept="video/*" tabindex="11" />
        </div>
        <div class="col-12 mt-2 mb-1">
            <?php echo form_button(array('type' => 'submit', 'id' => 'submit', 'class' => 'btn btn-primary waves-effect waves-light', 'content' => 'Save', 'tabindex' => '10')); ?>
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="11">Cancel</button>
        </div>
    <?php echo form_close(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="sellVideoModal" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title mt-0 font-size-18">Video Preview</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <video id="sellVideoPlayer" controls style="width:100%;max-height:70vh;border-radius:6px;"></video>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Rate</th>
                                            <th class="text-center">Image I</th>
                                            <th class="text-center">Image II</th>
                                            <th class="text-center">Confirm Sell</th>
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
</html>
