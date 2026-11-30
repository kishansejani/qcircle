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

                                <?php

//                                 $this->db->from(TBL_INCOME);
// $this->db->where('add_uid', "39");
// echo $total_records = $this->db->count_all_results(); 

//                                echo  $this->db->where('add_uid', 39)->from(TBL_INCOME)->count_all_results();

?>
                            </div>
                            <!-- <div id="ajax_cust_loading1"><img src="<?php echo base_url(); ?>assets/images/logo-icon.png" alt="Loading"><br/><h5>Processing.....</h5></div> -->
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">  
<form class="custom-validation" action="#" id="form" name="form" method="post" enctype="multipart/form-data" accept-charset="utf-8" autocomplete="off">
    <div class="row"> 
     <?php
    $user_id = $this->session->userdata('user_id'); 
    $u_type = $this->session->userdata('u_type'); 

    if(rule_can_view('Administrator')) /* Q8 - Personnel Earning II: Personnel - View Administrator */ 
    {
?>         
        <div class="form-group col-sm-12 col-md-2 col-lg-2 col-xl-2 ml-1">
            <?php echo form_dropdown('s_name', array('' => 'Select Personnel') + $stakeholder_array, '', 'class="form-control" tabindex="1" id="s_name"'); ?> 
        </div>   
<?php } /* no hidden Personnel list for other users (Q8 - Personnel: View Administrator) */ ?>             
        <div class="form-group col-sm-12 col-md-2 col-lg-2 col-xl-2 ml-1">
            <?php echo form_dropdown('v_id', array('' => 'Select Vertical') + $vertical_array, '', 'class="form-control" tabindex="2" required id="v_id"'); ?>
            <ul class="parsley-errors-list filled" id="parsley-id-1"><li class="parsley-required">This field is required.</li></ul>
        </div>
        <div class="form-group col-sm-12 col-md-3 col-lg-3 col-xl-3"> 
            <div class="input-daterange input-group" id="datepicker6" data-date-format="dd M, yyyy" data-date-autoclose="true" data-provide="datepicker" data-date-container='#datepicker6'>
                <input type="text" class="form-control" name="from_date" id="from_date" placeholder="Start Date" tabindex="3"/>
                <input type="text" class="form-control" name="to_date" id="to_date" placeholder="End Date" tabindex="4"/>
            </div>
        </div>   
        <div class="form-group col-sm-12 col-md-4 col-lg-4 col-xl-4"> 
            <div>   
                <button type="button" class="btn btn-primary filter-search" tabindex="5">Search</button> 
                <button type="button" class="btn btn-danger reset-data" tabindex="6">Clear</button> 
                
            </div>
        </div>  
    </div> 
 </form>
                                        <style type="text/css"> 
                                        #data_info_filter { display:none; }    
  <?php  
    if(rule_can_view('Administrator')) /* Q8 - Personnel Earning II: Personnel - View Administrator */ 
    {
?>
#data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)  {width:15%; text-align: left; }
#data_info thead tr th:nth-child(2), #data_info tbody tr td:nth-child(2)  {width:25%; text-align: left; }
#data_info thead tr th:nth-child(3), #data_info tbody tr td:nth-child(3)  {width:25%; text-align: left; } 
#data_info thead tr th:nth-child(4), #data_info tbody tr td:nth-child(4)  {width:15%; text-align: right; } 
#data_info thead tr th:nth-child(5), #data_info tbody tr td:nth-child(5)  {width:20%; text-align: right; } 
<?php } else { ?>
#data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)  {width:15%; text-align: left; }
#data_info thead tr th:nth-child(2), #data_info tbody tr td:nth-child(2)  {width:25%; text-align: left; }
#data_info thead tr th:nth-child(3), #data_info tbody tr td:nth-child(3)  {width:15%; text-align: right; } 
#data_info thead tr th:nth-child(4), #data_info tbody tr td:nth-child(4)  {width:15%; text-align: right; } 
<?php }   ?>

#view-details-table-2 tr th:nth-child(1), #view_details_div #view-details-table-2 tr td:nth-child(1) 
{
    text-align: left !important;
}
#view-details-table-2 tr th:nth-child(2), #view_details_div #view-details-table-2 tr td:nth-child(2),
#view-details-table-2 tr th:nth-child(3), #view_details_div #view-details-table-2 tr td:nth-child(3) 
{
    text-align: right !important; padding-right: 15px !important;
}
#data_info tbody tr:last-child td, #view-details-table-2 tr:last-child td
{
    background-color: #F6F6F6 !important;
}
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>                                                    
                                                    <th>Vertical</th>
 <?php  
    if(rule_can_view('Administrator')) /* Q8 - Personnel Earning II: Personnel - View Administrator */ 
    {
?>                                                    
                                                    <th>Personnel</th>
<?php }   ?>                                                    
                                                    <th>Personnel Ratio</th> 
                                                    <th>Personnel Amount</th>  
                                                    <!-- <th>Amount</th>   -->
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
