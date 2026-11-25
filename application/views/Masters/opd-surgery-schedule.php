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
        <div class="form-group row col-sm-12 col-md-12 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Task', 't_name'); ?>
            <?php echo form_input(array("name"=>"t_name", "id"=>"t_name", "class"=>"form-control", "required"=>"required", "tabindex"=>"1"));?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-12 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Personnel', 't_s_id'); ?>
            <?php echo form_dropdown('t_s_id', array('' => 'Select Personnel') + $stakeholder_array, '', 'class="form-control" tabindex="2" required id="t_s_id"'); ?>
            <?php echo form_input(array("name"=>"t_id", "id"=>"t_id", "class"=>"form-control", "type"=>"hidden"))?>
        </div> 
        <div class="form-group row col-sm-12 col-md-12 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Time I', 't_time_start'); ?>
            <div class="input-group">
                <input name="t_time_start" id="t_time_start" type="text" class="form-control" tabindex="3" required data-provide="timepicker">
                <div class="input-group-append">
                    <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
                </div>
            </div> 
        </div> 

        <div class="form-group row col-sm-12 col-md-12 col-lg-6 col-xl-6 ml-1 mr-0 pr-0">
            <?php echo form_label('Time II', 't_time_end'); ?>
            <div class="input-group">
                <input name="t_time_end" id="t_time_end" type="text" class="form-control" tabindex="4" required data-provide="timepicker">
                <div class="input-group-append">
                    <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
                </div>
            </div>
        </div>   
          
        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"5"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="9">Cancel</button>
        </div> 
    <?php echo form_close(); ?> 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>   
<?php $u_type = $this->session->userdata('u_type');     ?>
                                        <style type="text/css">
                                            #cb-add { display: none; }   #data_info_filter { margin-right: 0px !important; }
                                            input[switch]+label.sm_work_status {width: 80px !important; background-color: #ee324d !important; }
<?php   if($u_type == 'Admin')  { ?>                                        
                                            #data_info tbody tr td { text-transform: capitalize; }
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:20% }
                                            #data_info tbody tr td:nth-child(3) { width:20% }
                                            #data_info tbody tr td:nth-child(4) { width:10% }  
                                            #data_info tbody tr td:nth-child(5) { width:10% }  
                                            #data_info tbody tr td:nth-child(6) { width:10% }   
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1),
                                            #data_info thead tr th:nth-child(5), #data_info tbody tr td:nth-child(5)
                                            { text-align: left; }
<?php } else { ?>                                    
   
                                            #data_info tbody tr td { text-transform: capitalize; }
                                            #data_info tbody tr td:nth-child(1) { width:15%  }
                                            #data_info tbody tr td:nth-child(2) { width:30% }
                                            #data_info tbody tr td:nth-child(3) { width:15% }
                                            #data_info tbody tr td:nth-child(4) { width:15% }  
                                            #data_info tbody tr td:nth-child(5) { width:15% }   
                                            #data_info tbody tr td:nth-child(6) { width:15% }   
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1),
                                            #data_info thead tr th:nth-child(4), #data_info tbody tr td:nth-child(4)
                                            { text-align: left; }
<?php } ?>

                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Task</th>
<?php   if($u_type == 'Admin')  { ?>                                                      
                                                    <th>Personnel</th> 
<?php } ?>                                                     
                                                    <th>Time I</th>
                                                    <th>Time II</th>  
                                                    <!-- <th>Type</th> -->
                                                    <th>Work Status</th>
<?php   if($u_type == 'Admin')  { ?>   
                                                    <!-- <th class="text-center">Delete</th> -->
<?php } ?>                                                    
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
