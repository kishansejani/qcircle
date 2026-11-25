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
                                            <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 90%">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title mt-0 font-size-20">Optical I</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Date', 'date'); ?> 
            <?php echo form_input(array("name"=>"date", "id"=>"date", "class"=>"form-control", "required"=>"required", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"1"));?>
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Name', 'name'); ?>
            <?php echo form_input(array("name"=>"name", "id"=>"name", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Identification', 'identification'); ?>
            <?php echo form_input(array("name"=>"identification", "id"=>"identification", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>  
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1">
            <?php echo form_label('Contact I', 'contact_1'); ?> 
            <?php echo form_input(array("name"=>"contact_1", "id"=>"contact_1", "class"=>"form-control", "required"=>"required", "tabindex"=>"1"));?>
        </div>  


        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Contact II', 'contact_2'); ?>
            <?php echo form_input(array("name"=>"contact_2", "id"=>"contact_2", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Lens', 'lens'); ?>
            <?php echo form_input(array("name"=>"lens", "id"=>"lens", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>    
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye - Lens [Manufacturer]', 'lelm'); ?>
            <?php echo form_input(array("name"=>"lelm", "id"=>"lelm", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye - Lens [Kind]', 'lelk'); ?>
            <?php echo form_input(array("name"=>"lelk", "id"=>"lelk", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Lens [Manufacturer]', 'relm'); ?>
            <?php echo form_input(array("name"=>"relm", "id"=>"relm", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>    
        </div> 

        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Lens [Kind]', 'relk'); ?> 
            <?php echo form_input(array("name"=>"relk", "id"=>"relk", "class"=>"form-control", "required"=>"required", "tabindex"=>"1"));?>
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Frame', 'frame'); ?>
            <?php echo form_input(array("name"=>"frame", "id"=>"frame", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Frame [Manufacturer]', 'frame_m'); ?>
            <?php echo form_input(array("name"=>"frame_m", "id"=>"frame_m", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>    
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Frame [Kind]', 'frame_k'); ?>
            <?php echo form_input(array("name"=>"frame_k", "id"=>"frame_k", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Frame [Colour]', 'frame_colour'); ?>
            <?php echo form_input(array("name"=>"frame_colour", "id"=>"frame_colour", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Lens [Sell]', 'lens_sell'); ?>
            <?php echo form_input(array("name"=>"lens_sell", "id"=>"lens_sell", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>    
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Frame [Sell]', 'frame_sell'); ?>
            <?php echo form_input(array("name"=>"frame_sell", "id"=>"frame_sell", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Mail', 'mail'); ?>
            <?php echo form_input(array("name"=>"mail", "id"=>"mail", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Accept', 'accept'); ?>
            <?php echo form_input(array("name"=>"accept", "id"=>"accept", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>    
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Frame', 'frame'); ?>
            <?php echo form_input(array("name"=>"frame", "id"=>"frame", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div> 


        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Lens', 'lens'); ?>
            <?php echo form_input(array("name"=>"lens", "id"=>"lens", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Fitting', 'fitting'); ?>
            <?php echo form_input(array("name"=>"fitting", "id"=>"fitting", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Quality', 'quality'); ?>
            <?php echo form_input(array("name"=>"quality", "id"=>"quality", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Delivery I', 'delivery_1'); ?>
            <?php echo form_input(array("name"=>"delivery_1", "id"=>"delivery_1", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Delivery II', 'delivery_2'); ?>
            <?php echo form_input(array("name"=>"delivery_2", "id"=>"delivery_2", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div> 
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Feedback', 'feedback'); ?>
            <?php echo form_input(array("name"=>"feedback", "id"=>"feedback", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div> 

        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"4"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="5">Cancel</button>
        </div> 
    <?php echo form_close(); ?> 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>     
                                        <style type="text/css">
                                            /*#data_info tbody tr td:nth-child(1) { width:5%  }
                                            #data_info tbody tr td:nth-child(2) { width:15% }
                                            #data_info tbody tr td:nth-child(3) { width:15% }
                                            #data_info tbody tr td:nth-child(4) { width:15%; }  
                                            #data_info tbody tr td:nth-child(5) { width:15% }  
                                            #data_info tbody tr td:nth-child(6) { width:15% }  
                                            #data_info tbody tr td:nth-child(7) { width:15% } */
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(19), #data_info tbody tr td:nth-child(19), #data_info thead tr th:nth-child(20), #data_info tbody tr td:nth-child(20) { text-align: left; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Date</th>
                                                    <th>Name</th>
                                                    <th>Identification</th>
                                                    <th>Contact I</th>
                                                    <th>Contact II</th>
                                                    <th>Lens</th>    
                                                    <th>Left Eye - Lens [Manufacturer]</th> 
                                                    <th>Left Eye - Lens [Kind]</th> 
                                                    <th>Right Eye - Lens [Manufacturer]</th> 
                                                    <th>Right Eye - Lens [Kind]</th> 
                                                    <th>Frame</th> 
                                                    <th>Frame [Manufacturer]</th> 
                                                    <th>Frame [Kind]</th> 
                                                    <th>Frame [Colour]</th> 
                                                    <th>Lens [Sell]</th> 
                                                    <th>Frame [Sell]</th> 
                                                    <th>Mail</th> 
                                                    <th>Accept</th> 
                                                    <th>Frame</th> 
                                                    <th>Lens</th> 
                                                    <th>Fitting</th> 
                                                    <th>Quality</th> 
                                                    <th>Delivery I</th> 
                                                    <th>Delivery II</th> 
                                                    <th>Feedback</th> 
                                                    <!-- <th>Remarks</th> -->
                                                    <!-- <th>Status</th> -->
                                                    <!-- <th class="text-center">Action</th> -->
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
