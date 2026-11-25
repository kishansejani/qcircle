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
                                            <div class="modal-dialog modal-sm modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title mt-0 font-size-20"></h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1">
            <?php echo form_label('Name', 'sp_name'); ?>
            <input type="text" class="form-control" name="sp_name" id="sp_name" required tabindex="1" > 
            <?php echo form_input(array("name"=>"sp_id", "id"=>"sp_id", "class"=>"form-control", "type"=>"hidden"))?>
        </div> 
        <div class="form-group row col-sm-12 col-md-12 col-lg-12col-xl-12 ml-1">
            <?php echo form_label('Rate', 'sp_price'); ?>
            <?php echo form_input(array("name"=>"sp_price", "id"=>"sp_price", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"));?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-12 col-lg-12col-xl-12 ml-1">
            <?php echo form_label('GST', 'sp_gst'); ?>
            <?php echo form_input(array("name"=>"sp_gst", "id"=>"sp_gst", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"));?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-12 col-lg-12col-xl-12 ml-1">
            <?php echo form_label('No. of Days', 'sp_days'); ?>
            <?php echo form_dropdown('sp_days', array('' => 'Select', '-3' => '-3', '-2' => '-2', '-1' => '-1', '0' => '0', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7', '8' => '8', '9' => '9', '10' => '10', '11' => '11', '12' => '12', '13' => '13', '14' => '14', '15' => '15', '16' => '16', '17' => '17', '18' => '18', '19' => '19', '20' => '20', '21' => '21', '22' => '22', '23' => '23', '24' => '24', '25' => '25', '26' => '26', '27' => '27', '28' => '28', '29' => '29', '30' => '30', '31' => '31', '32' => '32', '33' => '33', '34' => '34','35' => '35', '36' => '36', '37' => '37', '38' => '38', '39' => '39', '40' => '40', '41' => '41', '42' => '42', '43' => '43', '44' => '44', '45' => '45', '46' => '46', '47' => '47', '48' => '48', '49' => '49', '51' => '51', '52' => '52', '53' => '53', '54' => '54', '55' => '55', '56' => '56', '57' => '57', '58' => '58', '59' => '59', '61' => '61', '62' => '62', '63' => '63', '64' => '64', '65' => '65', '66' => '66', '67' => '67', '68' => '68', '69' => '69', '71' => '71', '72' => '72', '73' => '73', '74' => '74', '75' => '75', '76' => '76', '77' => '77', '78' => '78', '79' => '79', '81' => '81', '82' => '82', '83' => '83', '84' => '84', '85' => '85', '86' => '86', '87' => '87', '88' => '88', '89' => '89'), '', 'class="form-control" required id="sp_days" tabindex="3"'); ?>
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
                                            #data_info_wrapper { width: 70%; }
                                            #data_info tbody tr td:nth-child(1) { width:50%  }
                                            #data_info tbody tr td:nth-child(2) { width:20% }
                                            #data_info tbody tr td:nth-child(3) { width:15% }
                                            #data_info tbody tr td:nth-child(4) { width:15%; }  
                                            #data_info tbody tr td:nth-child(5) { width:15%; }  
                                            #data_info tbody tr td:nth-child(6) { width:15%; }  
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)
                                            { text-align: left; } 
                                        </style> 
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>                                                    
                                                    <th>Rate</th>
                                                    <th>GST</th>
                                                    <th>Days</th>
                                                    <th>Status</th> 
                                                    <th class="text-center">Delete</th>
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
