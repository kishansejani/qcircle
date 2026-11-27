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
        <div class="form-group row col-sm-12 col-md-12 col-lg-8 col-xl-8 ml-1">
            <?php echo form_label('Task', 't_name'); ?>
            <?php echo form_input(array("name"=>"t_name", "id"=>"t_name", "class"=>"form-control", "required"=>"required", "tabindex"=>"1"));?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-6 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Date I', 't_start_dt'); ?>
            <input type="text" class="form-control" name="t_start_dt" id="t_start_dt" data-date-format="dd M, yyyy" data-provide="datepicker" data-date-autoclose="true" required tabindex="2" autocomplete="none" onfocus="this.setAttribute('autocomplete', 'none');"> 
        </div>  
        <div class="form-group row col-sm-12 col-md-6 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Personnel', 't_s_id'); ?>
            <?php echo form_dropdown('t_s_id', array('' => 'Select Personnel') + $stakeholder_array, '', 'class="form-control" tabindex="3" required id="t_s_id"'); ?>
            <?php echo form_input(array("name"=>"t_id", "id"=>"t_id", "class"=>"form-control", "type"=>"hidden"))?>
        </div> 
        <div class="form-group row col-sm-12 col-md-6 col-lg-4 col-xl-4 ml-1 pr-0">
            <?php echo form_label('Frequency', 'frequency'); ?>
            <?php echo form_dropdown('frequency', array('Daily' => 'Daily', 'Weekly' => 'Weekly', 'Monthly' => 'Monthly', 'Quarterly' => 'Quarterly', 'Semiannually' => 'Semiannually', 'Annually' => 'Annually', ), '', 'class="form-control" tabindex="4" required id="frequency"'); ?> 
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
<?php   if(rule_can_change('Administrator'))  { /* Q5 - Task: Add (Task, Date I, Personnel) - Administrator */ ?>                                         
                                            #data_info tbody tr td { text-transform: capitalize; }
                                            #data_info tbody tr td:nth-child(1) { width:20%  }
                                            #data_info tbody tr td:nth-child(2) { width:15% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            #data_info tbody tr td:nth-child(4) { width:10% }  
                                            #data_info tbody tr td:nth-child(5) { width:10% }  
                                            #data_info tbody tr td:nth-child(6) { width:10% }  
                                            #data_info tbody tr td:nth-child(7) { width:10%;  }  
                                            #data_info tbody tr td:nth-child(8) { width:8% }  
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)
                                            { text-align: left; } 
                                            #data_info thead tr th:nth-child(6), #data_info tbody tr td:nth-child(6),
                                            #data_info thead tr th:nth-child(7), #data_info tbody tr td:nth-child(7)
                                            { text-align: center; } 
                                              
<?php } else { ?>                                    
   #cb-add { display: none; }   #data_info_filter { margin-right: 0px !important; }
                                            #data_info tbody tr td { text-transform: capitalize; }
                                            #data_info tbody tr td:nth-child(1) { width:20%  }
                                            #data_info tbody tr td:nth-child(2) { width:15% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            #data_info tbody tr td:nth-child(4) { width:10% }  
                                            #data_info tbody tr td:nth-child(5) { width:10% }  
                                            #data_info tbody tr td:nth-child(6) { width:10% }  
                                            #data_info tbody tr td:nth-child(7) { width:10%;  }  
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1),
                                            { text-align: left; }    
                                            #data_info thead tr th:nth-child(6), #data_info tbody tr td:nth-child(6),
                                            #data_info thead tr th:nth-child(7), #data_info tbody tr td:nth-child(7)
                                             { text-align: center; }    

<?php } ?>                                               
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
<?php /* Q5 - Task: View - Task, Personnel, Frequency, Date I, Date II, Status, Verified: Personnel; Delete: Administrator */ ?>
<?php if(rule_can_view('Personnel')) { ?>                                                    <th>Task</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th>Personnel</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th>Frequency</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th>Date I</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th>Date II</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th>Status</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th>Verified</th>
<?php } if(rule_can_view('Administrator')) { /* Edit and Delete: Administrator */ ?>
                                                    <th class="text-center">Action</th>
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
