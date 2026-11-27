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
                                                        <h5 class="modal-title mt-0 font-size-20">Space</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>     
        <input type="hidden" name="s_id" id="s_id_edit" value="">
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Amount I [Customer]', 's_amount_1_cust'); ?> 
            <?php echo form_input(array("name"=>"s_amount_1_cust", "id"=>"s_amount_1_cust", "class"=>"form-control", "required"=>"required", "data-parsley-type"=>"digits", "tabindex"=>"1"));?>
        </div>  
<?php if(rule_can_change('Administrator')) { /* QC1 - Profit: Amount I [Company], Amount II [Company], Company, Presentation - Add / Edit "Administrator" */ ?>
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Amount I [Company]', 's_amount_1_comp'); ?>
            <?php echo form_input(array("name"=>"s_amount_1_comp", "id"=>"s_amount_1_comp", "class"=>"form-control", "required"=>"required", "data-parsley-type"=>"digits", "tabindex"=>"2"))?> 
        </div>   
        
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Amount II [Company]', 's_amount_2_comp'); ?>
            <?php echo form_input(array("name"=>"s_amount_2_comp", "id"=>"s_amount_2_comp", "class"=>"form-control", "required"=>"required", "data-parsley-type"=>"digits", "tabindex"=>"2"))?> 
        </div>           
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Company', 's_company_name'); ?>
            <?php echo form_dropdown('s_company_name', array('' => 'Select Company') + $space_array, '', 'class="form-control" tabindex="2" required id="s_company_name"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Presentation ', 'p_img'); ?>
            <div class="custom-control custom-radio  custom-control-right ml-2"> 
                <input type="radio" id="p_img1" name="p_img_doc" class="custom-control-input p_img_doc" value="Old">
                <label class="custom-control-label" for="p_img1">[ Old</label>
            </div>
            <div class="custom-control custom-radio custom-control-right">
                <input type="radio" id="p_img2" name="p_img_doc" class="custom-control-input p_img_doc"  value="New" checked>
                <label class="custom-control-label" for="p_img2">New Document</label> <label>&nbsp;]</label>
            </div>
            <?php echo form_input(array("name"=>"p_img[]", "id"=>"p_img", "class"=>"form-control", "type"=>"file", "tabindex"=>"5"))?> 
        </div> 
<?php } ?>
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Date II', 's_date_2'); ?>
            <?php echo form_input(array("name"=>"s_date_2", "id"=>"s_date_2", "class"=>"form-control", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"2"));?>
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
<?php  
    $user_id = $this->session->userdata('user_id'); 
    $u_type = $this->session->userdata('u_type');
      
        $current_date = strtotime(date("Y-m-d"));   

        $sql_s = "select s_id, s_date_2, s_feedback, add_uid from ". TBL_SPACE ." where s_date_2 IS NOT NULL and s_feedback IS NULL and add_uid='".$user_id."' order by s_date_2 ASC limit 1"; 
        $s_query = $this->db->query($sql_s);
        if($s_query->num_rows() > 0)
        {
            foreach ($s_query->result_array() as $s_data)
            {    
                $s_date_2 = strtotime($s_data['s_date_2']); 
                $s_id = $s_data['s_id']; 
                if($current_date >= $s_date_2)
                {
?>    
<?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form1', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>  
    <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1">
        <label for="s_feedback" style="width: 100%;">Give Your Feedback</label>
        <?php echo form_input(array("name"=>"s_feedback", "id"=>"s_feedback", "class"=>"rating-tooltip", "type"=>"hidden", "data-filled"=>"mdi mdi-star text-primary", "data-empty"=>"mdi mdi-star-outline text-muted", "tabindex"=>"5"))?>
        <?php echo form_input(array("name"=>"s_id", "id"=>"s_id", "class"=>"form-control", "type"=>"hidden", "value"=>"".$s_id.""))?>             
    </div>   
    <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
        <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"6"));?>  
        <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="7">Cancel</button>
    </div> 
<?php echo form_close(); 
                } 

?>

<?php            
            } 
        }
    else {
       
?> 

                                        <style type="text/css">
                                                #data_info tbody tr td:nth-child(1) { width:10%  }
                                                #data_info tbody tr td:nth-child(2) { width:15% }
                                            #data_info tbody tr td:nth-child(3) { width:5% }
                                                #data_info tbody tr td:nth-child(4) { width:15%; }  
                                            #data_info tbody tr td:nth-child(5) { width:5% }  
                                            #data_info tbody tr td:nth-child(6) { width:5% }  
                                            #data_info tbody tr td:nth-child(7) { width:5% } 
                                            #data_info tbody tr td:nth-child(8) { width:5% } 
                                            #data_info tbody tr td:nth-child(9) { width:5% } 
                                            #data_info tbody tr td:nth-child(10) { width:5% } 
                                                #data_info tbody tr td:nth-child(11) { width:10% } 
                                            #data_info tbody tr td:nth-child(12) { width:5% } 
                                            #data_info tbody tr td:nth-child(13) { width:5% } 
                                            #data_info tbody tr td:nth-child(14) { width:5% } 
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1), #data_info thead tr th:nth-child(13), #data_info tbody tr td:nth-child(13) { text-align: left; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <!-- <th>No.</th> -->
                                                    <th>Date</th>
                                                    <th>Name </th> 
                                                    <th>Identification</th> 
                                                    <th>Company</th> 
                                                    <th>Amount I<br/>[Customer]</th>
                                                    <th>Amount I<br/>[Company]</th>
                                                    <th>Stake</th> 
                                                    <th>Amount II<br/>[Customer]</th> 
                                                    <th>Amount II<br/>[Company]</th>  
                                                    <th>Profit</th>  
                                                    <th>Date II</th>  
                                                    <th>Presentation</th>  
<?php if(rule_can_view('Administrator')) { /* QC1 - Profit: Feedback - View "Administrator" */ ?>
                                                    <th>Feedback</th>  
<?php } ?>
                                                    <th>Action</th>
                                                    <!-- <th>Status</th> -->
                                                    <!-- <th class="text-center">Action</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
<?php }  
?>                                        
                                    </div>
                                </div>
                            </div> 
                        </div> 
                    </div> 
                </div>                
    <?php $this->load->view('include/footer'); ?>  
    <script src="<?php echo base_url(); ?>assets/libs/bootstrap-rating/bootstrap-rating.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/pages/rating-init.js"></script>
</body>
</html>
