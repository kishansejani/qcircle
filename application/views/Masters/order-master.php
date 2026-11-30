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
                            <div id="ajax_cust_loading1" style="display: none;"><img src="<?php echo base_url(); ?>assets/images/logo-icon.png" alt=""><br/><h5>Processing.....</h5></div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">  
                                        <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title mt-0 font-size-20">Order</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Product', 'o_p_id'); ?> 
            <?php echo form_dropdown('o_p_id', array('' => 'Select Product') + $agri_product_array, '', 'class="form-control" tabindex="1" required id="o_p_id"'); ?>
            <?php echo form_input(array("name"=>"o_id", "id"=>"o_id", "class"=>"form-control", "type"=>"hidden"))?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1 pr-0">
            <?php echo form_label('Unit', 'o_p_unit'); ?>
            <?php echo form_input(array("name"=>"o_p_unit", "id"=>"o_p_unit", "class"=>"form-control", "readonly"=>"readonly"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1">
            <?php echo form_label('Rate', 'o_p_price'); ?>
            <?php echo form_input(array("name"=>"o_p_price", "id"=>"o_p_price", "class"=>"form-control", "readonly"=>"readonly"))?>  
            <?php echo form_input(array("name"=>"o_p_gst", "id"=>"o_p_gst", "class"=>"form-control", "type"=>"hidden"))?> 
        </div> 

        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Quantity ', 'o_p_qty'); ?> <small id="o_p_available" class="text-muted ml-2"></small> 
            <?php echo form_input(array("name"=>"o_p_qty", "id"=>"o_p_qty", "class"=>"form-control", "required"=>"required", "data-parsley-type"=>"digits", "data-parsley-min"=>"1", "tabindex"=>"2"));?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1 pr-0">
            <?php echo form_label('Amount', 'o_p_amount'); ?>
            <?php echo form_input(array("name"=>"o_p_amount", "id"=>"o_p_amount", "class"=>"form-control", "readonly"=>"readonly"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1">
            <?php echo form_label('Subscribe', 'o_p_subscribe'); ?>
            <?php echo form_dropdown('o_p_subscribe', array('No' => 'No', 'Daily' => 'Daily', 'Weekly' => 'Weekly', 'Monthly' => 'Monthly', 'Quarterly' => 'Quarterly', 'Semiannually' => 'Semiannually', 'Annually' => 'Annually'), '', 'class="form-control" required id="o_p_subscribe", "tabindex"=>"3"'); ?>    
        </div>   
        <!--  <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Accept ', 'o_p_accept'); ?> 
            <?php echo form_dropdown('o_p_accept', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="o_p_accept", "tabindex"=>"4"'); ?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1 pr-0">
            <label for="o_p_feedback" style="width: 100%;">Feedback</label>
            <?php echo form_input(array("name"=>"o_p_feedback", "id"=>"o_p_feedback", "class"=>"rating-tooltip", "type"=>"hidden", "data-filled"=>"mdi mdi-star text-primary", "data-empty"=>"mdi mdi-star-outline text-muted", "tabindex"=>"5"))?> 
        </div>   -->


        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"6"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="7">Cancel</button>
        </div> 
    <?php echo form_close(); ?> 
 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>
<button id="feedback-btn" data-toggle="modal" data-target=".bs-example-modal-md" style="visibility: hidden;"></button>
<div class="modal fade bs-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content"> 
            <div class="modal-body">
                <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form1', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>  
                    <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1">
                        <label for="o_p_feedback" style="width: 100%;">Give Your Feedback</label>
                        <?php echo form_input(array("name"=>"o_p_feedback", "id"=>"o_p_feedback", "class"=>"rating-tooltip", "type"=>"hidden", "data-filled"=>"mdi mdi-star text-primary", "data-empty"=>"mdi mdi-star-outline text-muted", "tabindex"=>"5"))?>
                        <?php echo form_input(array("name"=>"o_id", "id"=>"o_id", "class"=>"form-control", "type"=>"hidden"))?>             
                    </div>   
                    <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
                        <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"6"));?>  
                        <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="7">Cancel</button>
                    </div> 
                <?php echo form_close(); ?>  
            </div>
        </div> 
    </div> 
</div>

<form class="custom-validation" action="#" id="report_form" name="form" method="post" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
    <div class="row">  
        <div class="form-group col-sm-12 col-md-3 col-lg-3 col-xl-3"> 
            <div class="input-daterange input-group" id="datepicker6" data-date-format="dd M, yyyy" data-date-autoclose="true" data-provide="datepicker" data-date-container='#datepicker6'>
                <input type="text" class="form-control" name="from_date" id="from_date" placeholder="Start Date" />
                <input type="text" class="form-control" name="to_date" id="to_date" placeholder="End Date" />
            </div>
        </div>   
        <div class="form-group col-sm-12 col-md-4 col-lg-4 col-xl-4"> 
            <div>  
                <a href="javascript:void(0);" id="filter-search" class="btn btn-primary" tabindex="8"> Search</a> 
                <button type="button" class="btn btn-danger " id="reset-data" tabindex="9" onclick="reset()">Clear</button> 
                
            </div>
        </div>  
    </div> 
</form>

                                        <style type="text/css">
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:15% }
                                            #data_info tbody tr td:nth-child(3) { width:5% }
                                            #data_info tbody tr td:nth-child(4) { width:25%; }  
                                            #data_info tbody tr td:nth-child(5) { width:5% }  
                                            #data_info tbody tr td:nth-child(6) { width:8% }  
                                            #data_info tbody tr td:nth-child(7) { width:8% } 
                                            #data_info tbody tr td:nth-child(8) { width:5% } 
                                            #data_info tbody tr td:nth-child(9) { width:5% } 
                                            #data_info tbody tr td:nth-child(10) { width:5% } 
                                            #data_info tbody tr td:nth-child(11) { width:5% } 
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)
                                             { text-align: left; }

#get_report_data {font-size: 17px; }
    #get_report_data thead tr th, #get_report_data tbody tr td, #get_report_data tfoot tr td
    { padding: .3rem .5rem .3rem .5rem;}
    #get_report_data thead tr th:nth-child(1){ width:10%; text-align: left;}
    #get_report_data thead tr th:nth-child(2){ width:20%; text-align: left; }
    #get_report_data thead tr th:nth-child(3){ width:35%; text-align: left; }
    #get_report_data thead tr th:nth-child(4){ width:10%; text-align: right; }
    #get_report_data thead tr th:nth-child(5){ width:10%; text-align: right;}
    #get_report_data thead tr th:nth-child(6){ width:15%; text-align: right;}
    
    #get_report_data tbody tr td:nth-child(1){ width:10%; text-align: left;}
    #get_report_data tbody tr td:nth-child(2){ width:20%; text-align: left; }
    #get_report_data tbody tr td:nth-child(3){ width:35%; text-align: left; }
    #get_report_data tbody tr td:nth-child(4){ width:10%; text-align: right; }
    #get_report_data tbody tr td:nth-child(5){ width:10%; text-align: right;}
    #get_report_data tbody tr td:nth-child(6){ width:15%; text-align: right;}

    #get_report_data tfoot tr td:nth-child(2){text-align: right; }
    #get_report_data tfoot tr td:nth-child(3){text-align: right;} 

    #get_report_data thead tr:nth-child(1) th:nth-child(1){ padding-bottom: 10px; }
    #get_report_data tbody tr td{ line-height: 25px; vertical-align: text-top; }
    #get_report_data thead tr th{ line-height: 30px;  }
    #get_report_data thead tr:nth-child(2) th{  font-weight: normal;} 
    #get_report_data thead tr:nth-child(3) th{ color: #475F7B; background-color: #F1F1F1; font-size: 17px; font-family: 'IBM Plex Sans', sans-serif; border-bottom: 2px solid #d3d3d3; border-top: 2px solid #d3d3d3; } 
    #get_report_data tfoot tr:nth-child(1) td{ border-top: 2px solid #d3d3d3; } 
    #get_report_data tfoot tr:nth-child(2) td{ background-color: #F1F1F1; font-weight: bold; } 
    #get_report_data tfoot tr:nth-child(3) td,
    #get_report_data tfoot tr:last-child td{ border-bottom: 2px solid #d3d3d3; } 
    #get_report_data tfoot tr:nth-child(4) td div span{ font-weight: normal !important; }
    
#datatable-loader { border-radius:5px; width:80px; }
#datatable-loader-text { font-family: 'IBM Plex Sans', sans-serif; }
#ajax_cust_loading h5, #ajax_cust_loading1 h5 { font-family: 'IBM Plex Sans', sans-serif; }
#ajax_cust_loading img, #ajax_cust_loading1 img { border-radius:5px; width:80px; }
#ajax_cust_loading
{
  text-align: center; 
  top: 33%; 
  left: 39%; 
  position: fixed;  
  margin-top: 2em; 
  margin-left: 5em; 
  z-index: 1060; 
  background-color:#ffffff; 
  box-shadow: 0 .75rem 1.5rem rgba(18, 38, 63, .1);  
  padding: 10px 40px 10px 40px; border-radius:5px;
}

#ajax_cust_loading1
{
  text-align: center; 
  top: 42%; 
  left: 39%; 
  position: fixed;  
  margin-top: 2em; 
  margin-left: 5em; 
  z-index: 1060; 
  background-color:#ffffff; 
  box-shadow: 0 .75rem 1.5rem rgba(18, 38, 63, .1);  
  padding: 10px 40px 10px 40px; border-radius:5px;
}                                               
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Name</th>                                                    
                                                    <th>Identification</th>                                                    
                                                    <th>Product</th>
                                                    <th>Quantity</th>
                                                    <th>Rate</th>
                                                    <th>Amount</th>
                                                    <th>Subscribe</th> 
                                                    <th>Accept</th>  
<?php if(rule_can_view('Administrator')) { /* QB1 - Order: Feedback is viewed by the Administrator */ ?>
                                                    <th>Feedback</th>
<?php } ?>
                                                    <th>Action</th>  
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
    <script>
        // QB1 - Order: Feedback column for the Administrator only.
        var ORDER_SHOW_FEEDBACK = <?php echo rule_can_view('Administrator') ? 'true' : 'false'; ?>;
    </script>
    <?php $this->load->view('include/footer'); ?>  
    <script src="<?php echo base_url(); ?>assets/libs/bootstrap-rating/bootstrap-rating.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/pages/rating-init.js"></script>
   
</body>
</html>
