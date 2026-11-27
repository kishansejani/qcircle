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
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">  
                                        <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-md modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title mt-0 font-size-20">Optical Lens</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>     
        <!-- <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Contact I', 'p_ol_contact_i'); ?> 
            <?php echo form_dropdown('p_ol_contact_i', array('' => 'Select Contact I') + $stakeholder_array, '', 'class="form-control" tabindex="1" required id="p_ol_contact_i"'); ?>
            
        </div>  -->   
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Product', 'p_ol_p_id'); ?>
            <?php echo form_dropdown('p_ol_p_id', array('' => 'Select Product') + $optical_lens_array, '', 'class="form-control" tabindex="2" required id="p_ol_p_id"'); ?>
            <?php echo form_input(array("name"=>"pa_id", "id"=>"pa_id", "class"=>"form-control", "type"=>"hidden"))?>  
        </div>
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Lens [Manufacturer]', 'p_ol_lens_manu'); ?>
            <?php echo form_dropdown('p_ol_lens_manu', array('Local' => 'Local', 'Synchrony' => 'Synchrony', 'Zeiss' => 'Zeiss'), '', 'class="form-control" required id="p_ol_lens_manu", "tabindex"=>"3"'); ?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Lens [Kind]', 'p_ol_lens_kind'); ?>
            <?php echo form_dropdown('p_ol_lens_kind', array('Bifocal' => 'Bifocal', 'Progressive' => 'Progressive', 'Single Vision' => 'Single Vision'), '', 'class="form-control" required id="p_ol_lens_kind", "tabindex"=>"4"'); ?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Rate', 'p_ol_p_rate'); ?>
            <?php echo form_input(array("name"=>"p_ol_p_rate", "id"=>"p_ol_p_rate", "class"=>"form-control", "required"=>"required", "readonly"=>"readonly"))?> 
            <?php echo form_input(array("name"=>"p_ol_p_gst", "id"=>"p_ol_p_gst", "class"=>"form-control", "type"=>"hidden"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Quantity', 'p_ol_p_qty'); ?>
            <?php echo form_input(array("name"=>"p_ol_p_qty", "id"=>"p_ol_p_qty", "class"=>"form-control", "required"=>"required", "data-parsley-type"=>"digits", "tabindex"=>"6"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Amount', 'p_ol_p_amount'); ?>
            <?php echo form_input(array("name"=>"p_ol_p_amount", "id"=>"p_ol_p_amount", "class"=>"form-control", "required"=>"required", "readonly"=>"readonly"))?> 
        </div>   
        <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12  ml-1" id="presentation_div">
            <?php echo form_label('Presentation', 'presentation'); ?>
            <div class="custom-control custom-radio  custom-control-right ml-2"> 
                <input type="radio" id="p_img1" name="p_img_doc" class="custom-control-input p_img_doc" value="Old" checked>
                <label class="custom-control-label" for="p_img1">[ Old</label>
            </div>
            <div class="custom-control custom-radio custom-control-right">
                <input type="radio" id="p_img2" name="p_img_doc" class="custom-control-input p_img_doc"  value="New" >
                <label class="custom-control-label" for="p_img2">New Document</label> <label>&nbsp;]</label>
            </div>
            <?php echo form_input(array("name"=>"presentation[]", "id"=>"presentation", "class"=>"form-control mr-2", "disabled"=>"disabled", "style"=>"height:43px", "type"=>"file", "tabindex"=>"8"))?> 
            <?php echo form_input(array("name"=>"get_p_ol_p_pn", "id"=>"get_p_ol_p_pn", "type"=>"hidden"))?> 
        </div>    

        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"9"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="5">Cancel</button>
        </div> 
    <?php echo form_close(); ?> 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>     
                                        <style type="text/css">
                                            #data_info_filter { margin-right: 0px !important; }
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:15% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            #data_info tbody tr td:nth-child(4) { width:15%; }  
                                            #data_info tbody tr td:nth-child(5) { width:10% }  
                                            #data_info tbody tr td:nth-child(6) { width:10% }  
                                            #data_info tbody tr td:nth-child(7) { width:10% } 
                                            #data_info tbody tr td:nth-child(8) { width:10% } 
                                            #data_info tbody tr td:nth-child(9) { width:5% } 
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)
                                            { text-align: left; } 
                                            #data_info thead tr th:nth-child(8), #data_info tbody tr td:nth-child(8) { text-align: left; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Name</th>
                                                    <th>Identification</th>
                                                    <?php if(rule_can_view('5')) { // Contact: View "5" (QA13 - Optical Lens) ?><th>Contact</th><?php } ?>
                                                    <th>Product</th>    
                                                    <th>Lens [Manufacturer]</th> 
                                                    <th>Lens [Kind]</th> 
                                                    <th>Amount</th> 
                                                    <th>Edit</th> 
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
<div class="modal fade" id="viewDetails" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-scrollable modal-lg modal-xl-n">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="viewDetailsTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="view_details_div"></div> 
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
