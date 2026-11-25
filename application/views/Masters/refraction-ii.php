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
                                                        <h5 class="modal-title mt-0 font-size-20">Refraction II</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1">
            <?php echo form_label('Left Eye - Distant - Sphere', 'p_r2_leds'); ?>    
            <?php echo form_dropdown('p_r2_leds', array('' => 'Select') + $eye_sc_array, '', 'class="form-control" tabindex="1" required id="p_r2_leds"'); ?>    
            <?php echo form_input(array("name"=>"pa_id", "id"=>"pa_id", "class"=>"form-control", "type"=>"hidden"))?> 
        </div>   
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye - Distant - Cylinder', 'p_r2_ledc'); ?>
            <?php echo form_dropdown('p_r2_ledc', array('' => 'Select') + $eye_sc_array, '', 'class="form-control" tabindex="2" required id="p_r2_ledc"'); ?>  
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye - Distant - Axis', 'p_r2_leda'); ?>
            <?php echo form_dropdown('p_r2_leda', array('' => 'Select') + $eye_a_array, '', 'class="form-control" tabindex="3" required id="p_r2_leda"'); ?>  
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye Addition', 'p_r2_lea'); ?>
            <?php echo form_dropdown('p_r2_lea', array('' => 'Select', '0' => '0', '0.25' => '0.25', '0.50' => '0.50', '0.75' => '0.75', '1.00' => '1.00', '1.25' => '1.25', '1.50' => '1.50', '1.75' => '1.75', '2.00' => '2.00', '2.25' => '2.25', '2.50' => '2.50', '2.75' => '2.75', '3.00' => '3.00', '3.25' => '3.25', '3.50' => '3.50', '3.75' => '3.75', '4.00' => '4.00', '4.25' => '4.25', '4.50' => '4.50', '4.75' => '4.75', '5.00' => '5.00', '5.25' => '5.25', '5.50' => '5.50', '5.75' => '5.75', '6.00' => '6.00'), '', 'class="form-control" required id="p_r2_lea" tabindex="4"'); ?>
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye - Near - Sphere', 'p_r2_lens'); ?> 
            <?php echo form_input(array("name"=>"p_r2_lens", "id"=>"p_r2_lens", "class"=>"form-control", "type"=>"text", "readonly"=>"readonly"))?>    
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye - Near - Cylinder', 'p_r2_lenc'); ?> 
            <?php echo form_input(array("name"=>"p_r2_lenc", "id"=>"p_r2_lenc", "class"=>"form-control", "type"=>"text", "readonly"=>"readonly"))?>    
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left Eye - Near - Axis', 'p_r2_lena'); ?>
            <?php echo form_input(array("name"=>"p_r2_lena", "id"=>"p_r2_lena", "class"=>"form-control", "type"=>"text", "readonly"=>"readonly"))?>    
        </div> 

        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1">
            <?php echo form_label('Right Eye - Distant - Sphere', 'p_r2_reds'); ?>    
            <?php echo form_dropdown('p_r2_reds', array('' => 'Select') + $eye_sc_array, '', 'class="form-control" tabindex="7" required id="p_r2_reds"'); ?>    
        </div>   
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Distant - Cylinder', 'p_r2_redc'); ?>
            <?php echo form_dropdown('p_r2_redc', array('' => 'Select') + $eye_sc_array, '', 'class="form-control" tabindex="8" required id="p_r2_redc"'); ?>  
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Distant - Axis', 'p_r2_reda'); ?>
            <?php echo form_dropdown('p_r2_reda', array('' => 'Select') + $eye_a_array, '', 'class="form-control" tabindex="9" required id="p_r2_reda"'); ?>  
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye Addition', 'p_r2_rea'); ?>
            <?php echo form_dropdown('p_r2_rea', array('' => 'Select', '0' => '0', '0.25' => '0.25', '0.50' => '0.50', '0.75' => '0.75', '1.00' => '1.00', '1.25' => '1.25', '1.50' => '1.50', '1.75' => '1.75', '2.00' => '2.00', '2.25' => '2.25', '2.50' => '2.50', '2.75' => '2.75', '3.00' => '3.00', '3.25' => '3.25', '3.50' => '3.50', '3.75' => '3.75', '4.00' => '4.00', '4.25' => '4.25', '4.50' => '4.50', '4.75' => '4.75', '5.00' => '5.00', '5.25' => '5.25', '5.50' => '5.50', '5.75' => '5.75', '6.00' => '6.00'), '', 'class="form-control" required id="p_r2_rea" tabindex="10"'); ?>
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Near - Sphere', 'p_r2_rens'); ?>
            <?php echo form_input(array("name"=>"p_r2_rens", "id"=>"p_r2_rens", "class"=>"form-control", "type"=>"text", "readonly"=>"readonly"))?>    
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Near - Cylinder', 'p_r2_renc'); ?>
            <?php echo form_input(array("name"=>"p_r2_renc", "id"=>"p_r2_renc", "class"=>"form-control", "type"=>"text", "readonly"=>"readonly"))?>     
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right Eye - Near - Axis', 'p_r2_rena'); ?>
            <?php echo form_input(array("name"=>"p_r2_rena", "id"=>"p_r2_rena", "class"=>"form-control", "type"=>"text", "readonly"=>"readonly"))?>          
        </div>

        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Pupillary Distance', 'p_r2_pd'); ?>
            <?php echo form_dropdown('p_r2_pd', array('' => 'Select') + $intraocular_pressure_array, '', 'class="form-control mr-2"  tabindex="11" required id="p_r2_pd"'); ?>          
        </div>

        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left BCVA - Distant', 'p_r2_lbcvad'); ?>
            <?php echo form_dropdown('p_r2_lbcvad', array('' => 'Select') + $vision1_array, '', 'class="form-control"   required id="p_r2_lbcvad"'); ?>          
        </div>
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Left BCVA - Near', 'p_r2_lbcvan'); ?>
            <?php echo form_dropdown('p_r2_lbcvan', array('' => 'Select') + $vision2_array, '', 'class="form-control"   required id="p_r2_lbcvan"'); ?>          
        </div>
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right BCVA - Distant', 'p_r2_rbcvad'); ?>
            <?php echo form_dropdown('p_r2_rbcvad', array('' => 'Select') + $vision1_array, '', 'class="form-control"   required id="p_r2_rbcvad"'); ?>          
        </div>
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Right BCVA - Near', 'p_r2_rbcvan'); ?>
            <?php echo form_dropdown('p_r2_rbcvan', array('' => 'Select') + $vision2_array, '', 'class="form-control"   required id="p_r2_rbcvan"'); ?>          
        </div>


        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Suggestion', 'p_r2_suggestion'); ?>
            <?php echo form_dropdown('p_r2_suggestion', array('' => 'Select', 'Single Vision' => 'Single Vision', 'Bifocal' => 'Bifocal', 'Progressive' => 'Progressive'), '', 'class="form-control" tabindex="11" required id="p_r2_suggestion"'); ?>   

        </div>  
        <!-- <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Bifocal', 'p_r2_bifocal'); ?>
            <?php echo form_dropdown('p_r2_bifocal', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_r2_bifocal", "tabindex"=>"14"'); ?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Progressive', 'p_r2_progressive'); ?>
            <?php echo form_dropdown('p_r2_progressive', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_r2_progressive", "tabindex"=>"15"'); ?>   
        </div> -->  
        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"14"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="15">Cancel</button>
        </div> 
    <?php echo form_close(); ?> 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>     
                                        <style type="text/css">
                                            #data_info_filter { margin-right: 0px !important; }
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:19% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            #data_info tbody tr td:nth-child(4) { width:15%; }  
                                            #data_info tbody tr td:nth-child(5) { width:15% }  
                                            #data_info tbody tr td:nth-child(6) { width:15% }  
                                            #data_info tbody tr td:nth-child(7) { width:8% } 
                                            #data_info tbody tr td:nth-child(8) { width:8% }  
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1), 
                                            #data_info thead tr th:nth-child(7), #data_info tbody tr td:nth-child(7) { text-align: left; }

                                            .view_prescription i { width: 30px; font-size: 20px; color: #475F7B; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Name</th>
                                                    <th>Identification</th>
                                                    <th>Left Eye - Distant - Sphere</th>
                                                    <th>Left Eye - Distant - Cylinder</th>
                                                    <th>Left Eye - Distant - Axis</th> 
                                                    <th>Suggestion</th>  
                                                    <th>Action</th>  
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
<div class="modal fade" id="viewPrescription" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-scrollable modal-lg modal-xl-n">
        <div class="modal-content">
            <div class="modal-header"> 
                <h5 class="modal-title mt-0" id="viewPrescriptionTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="viewPrescription_div"></div> 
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
