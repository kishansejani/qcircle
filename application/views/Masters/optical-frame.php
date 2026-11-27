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
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Frame', 'p_of_frame'); ?>
            <?php echo form_dropdown('p_of_frame', array('' => 'Select', 'Full' => 'Full', 'Rimless' => 'Rimless', 'Supra' => 'Supra'), '', 'class="form-control" required id="p_of_frame", "tabindex"=>"2"'); ?> 
            <?php echo form_input(array("name"=>"pa_id", "id"=>"pa_id", "class"=>"form-control", "type"=>"hidden"))?>  

        </div>    
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Product', 'p_of_p_id'); ?>
            <?php echo form_dropdown('p_of_p_id', array('' => 'Select Product') + $optical_frame_array, '', 'class="form-control" tabindex="3" required id="p_of_p_id"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4  ml-1">
            <?php echo form_label('Rate', 'p_of_p_rate'); ?>
            <?php echo form_input(array("name"=>"p_of_p_rate", "id"=>"p_of_p_rate", "class"=>"form-control", "required"=>"required", "readonly"=>"readonly"))?> 
            <?php echo form_input(array("name"=>"p_of_p_gst", "id"=>"p_of_p_gst", "class"=>"form-control", "type"=>"hidden"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4  ml-1">
            <?php echo form_label('Quantity', 'p_of_p_qty'); ?>
            <?php echo form_input(array("name"=>"p_of_p_qty", "id"=>"p_of_p_qty", "class"=>"form-control", "required"=>"required", "data-parsley-type"=>"digits", "tabindex"=>"4"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4  ml-1 mr-0 pr-1">
            <?php echo form_label('Amount', 'p_of_p_amount'); ?>
            <?php echo form_input(array("name"=>"p_of_p_amount", "id"=>"p_of_p_amount", "class"=>"form-control", "required"=>"required", "readonly"=>"readonly"))?> 
        </div>   
        <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12  ml-1" id="image_div">
            <?php echo form_label('Image', 'presentation'); ?>
            <?php echo form_input(array("name"=>"presentation[]", "id"=>"presentation", "class"=>"form-control mr-2", "style"=>"height:43px", "type"=>"file", "tabindex"=>"5"))?> 
            <?php echo form_input(array("name"=>"get_p_of_image", "id"=>"get_p_of_image", "type"=>"hidden"))?> 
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
                                            #data_info tbody tr td:nth-child(2) { width:17% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            #data_info tbody tr td:nth-child(4) { width:17%; }  
                                            #data_info tbody tr td:nth-child(5) { width:21% }  
                                            #data_info tbody tr td:nth-child(6) { width:10% }  
                                            #data_info tbody tr td:nth-child(7) { width:10% } 
                                            #data_info tbody tr td:nth-child(9) { width:5% } 
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1), 
                                            #data_info thead tr th:nth-child(7), #data_info tbody tr td:nth-child(7) { text-align: left; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Name</th>
                                                    <th>Identification</th>
                                                    <?php if(rule_can_view('5')) { // Contact: View "5" (QA14 - Optical Frame) ?><th>Contact</th><?php } ?>
                                                    <th>Product</th>    
                                                    <th>Frame</th> 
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
