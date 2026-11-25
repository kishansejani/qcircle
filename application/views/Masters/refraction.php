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
                                                        <h5 class="modal-title mt-0 font-size-20">Refraction</h5>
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
            <?php echo form_label('Left Eye - Distant - Sphere', 'leds'); ?> 
            <?php echo form_input(array("name"=>"leds", "id"=>"leds", "class"=>"form-control", "required"=>"required", "tabindex"=>"1"));?>
        </div>  


        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye - Distant - Cylinder', 'ledc'); ?>
            <?php echo form_input(array("name"=>"ledc", "id"=>"ledc", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye - Distant - Axis', 'leda'); ?>
            <?php echo form_input(array("name"=>"leda", "id"=>"leda", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>    
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye - Near - Sphere', 'lens'); ?>
            <?php echo form_input(array("name"=>"lens", "id"=>"lens", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye - Near - Cylinder', 'lenc'); ?>
            <?php echo form_input(array("name"=>"lenc", "id"=>"lenc", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye - Near - Axis', 'lena'); ?>
            <?php echo form_input(array("name"=>"lena", "id"=>"lena", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>    
        </div> 

        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Distant - Sphere', 'reds'); ?> 
            <?php echo form_input(array("name"=>"reds", "id"=>"reds", "class"=>"form-control", "required"=>"required", "tabindex"=>"1"));?>
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Distant - Cylinder', 'redc'); ?>
            <?php echo form_input(array("name"=>"redc", "id"=>"redc", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Distant - Axis', 'reda'); ?>
            <?php echo form_input(array("name"=>"reda", "id"=>"reda", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>    
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Near - Sphere', 'rens'); ?>
            <?php echo form_input(array("name"=>"rens", "id"=>"rens", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Near - Cylinder', 'renc'); ?>
            <?php echo form_input(array("name"=>"renc", "id"=>"renc", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Near - Axis', 'rena'); ?>
            <?php echo form_input(array("name"=>"rena", "id"=>"rena", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>    
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Single Vision', 'single_vision'); ?>
            <?php echo form_input(array("name"=>"single_vision", "id"=>"single_vision", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Bifocal', 'bifocal'); ?>
            <?php echo form_input(array("name"=>"bifocal", "id"=>"bifocal", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Progressive', 'progressive'); ?>
            <?php echo form_input(array("name"=>"progressive", "id"=>"progressive", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>    
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Prescription', 'prescription'); ?>
            <?php echo form_input(array("name"=>"prescription", "id"=>"prescription", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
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
                                                    <th>Left Eye - Distant - Sphere</th>
                                                    <th>Left Eye - Distant - Cylinder</th>
                                                    <th>Left Eye - Distant - Axis</th> 
                                                    <th>Left Eye - Near - Sphere</th> 
                                                    <th>Left Eye - Near - Cylinder</th> 
                                                    <th>Left Eye - Near - Axis</th>
                                                    <th>Right Eye - Distant - Sphere</th>
                                                    <th>Right Eye - Distant - Cylinder</th>
                                                    <th>Right Eye - Distant - Axis</th> 
                                                    <th>Right Eye - Near - Sphere</th> 
                                                    <th>Right Eye - Near - Cylinder</th> 
                                                    <th>Right Eye - Near - Axis</th> 
                                                    <th>Single Vision</th> 
                                                    <th>Bifocal</th> 
                                                    <th>Progressive</th> 
                                                    <th>Prescription</th> 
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
