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
<?php if(rule_can_view('Administrator') && rule_can_change('Administrator')) { /* Q7 - Personnel Earning I: Personnel [Filter] - View / Edit Administrator */ ?>
        <div class="form-group col-sm-12 col-md-2 col-lg-2 col-xl-2 ml-1">
            <?php echo form_dropdown('s_name', array('' => 'Select Personnel') + $stakeholder_array, '', 'class="form-control" tabindex="1" required id="s_name"'); ?>
            <ul class="parsley-errors-list filled" id="parsley-id-1"><li class="parsley-required">This field is required.</li></ul>
        </div>
<?php } ?>
<?php if(rule_can_view('Administrator') && rule_can_change('Administrator')) { /* Q7 - Personnel Earning I: Product [Filter] - View / Edit Administrator */ ?>
        <div class="form-group col-sm-12 col-md-2 col-lg-2 col-xl-2 ml-1">
            <?php echo form_dropdown('p_id', array('' => 'Select Product') + $product_array, '', 'class="form-control" tabindex="2" id="p_id"'); ?>
        </div>
<?php } ?>
        <div class="form-group col-sm-12 col-md-3 col-lg-3 col-xl-3"> 
            <div class="input-daterange input-group" id="datepicker6" data-date-format="dd M, yyyy" data-date-autoclose="true" data-provide="datepicker" data-date-container='#datepicker6'>
                <input type="text" class="form-control" name="from_date" id="from_date" placeholder="Start Date" tabindex="3"/>
                <input type="text" class="form-control" name="to_date" id="to_date" placeholder="End Date" tabindex="4"/>
            </div>
        </div>   
        <div class="form-group col-sm-12 col-md-4 col-lg-4 col-xl-4"> 
            <div>   
                <a href="javascript:void(0);" id="filter-search" class="btn btn-primary" tabindex="5"> Search</a> 
                <!-- <button type="submit" class="btn btn-danger " id="submit" tabindex="6"  >Search</button>  -->
                <button type="button" class="btn btn-danger " id="reset-data" tabindex="6" onclick="reset()">Clear</button> 
                
            </div>
        </div>  
    </div> 
 </form>
                                        <style type="text/css"> 
                                        #data_info_filter { display:none; }                                      
<?php if(rule_can_view('Administrator')) { /* the Administrator sees every column (9) */ ?>
#data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)  {width:10%; text-align: left; }
#data_info thead tr th:nth-child(2), #data_info tbody tr td:nth-child(2)  {width:12%; text-align: left; }
#data_info thead tr th:nth-child(3), #data_info tbody tr td:nth-child(3)  {width:8%; text-align: left; }
#data_info thead tr th:nth-child(4), #data_info tbody tr td:nth-child(4)  {width:12%; text-align: left; }
#data_info thead tr th:nth-child(5), #data_info tbody tr td:nth-child(5)  {width:15%; text-align: left; }
#data_info thead tr th:nth-child(6), #data_info tbody tr td:nth-child(6)  {width:15%; text-align: left; }
#data_info thead tr th:nth-child(7), #data_info tbody tr td:nth-child(7)  {width:8%; text-align: right; }
#data_info thead tr th:nth-child(8), #data_info tbody tr td:nth-child(8)  {width:10%; text-align: right; }
#data_info thead tr th:nth-child(9), #data_info tbody tr td:nth-child(9)  {width:10%; text-align: right; }
<?php } else { /* Personnel: every column except Personnel (8) */ ?>
#data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)  {width:10%; text-align: left; }
#data_info thead tr th:nth-child(2), #data_info tbody tr td:nth-child(2)  {width:15%; text-align: left; }
#data_info thead tr th:nth-child(3), #data_info tbody tr td:nth-child(3)  {width:10%; text-align: left; }
#data_info thead tr th:nth-child(4), #data_info tbody tr td:nth-child(4)  {width:15%; text-align: left; }
#data_info thead tr th:nth-child(5), #data_info tbody tr td:nth-child(5)  {width:20%; text-align: left; }
#data_info thead tr th:nth-child(6), #data_info tbody tr td:nth-child(6)  {width:10%; text-align: right; }
#data_info thead tr th:nth-child(7), #data_info tbody tr td:nth-child(7)  {width:10%; text-align: right; }
#data_info thead tr th:nth-child(8), #data_info tbody tr td:nth-child(8)  {width:10%; text-align: right; }
<?php } ?> 
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
<?php /* Q7 - Personnel Earning I: View - Personnel; Personnel: Administrator. data-col = key of the search list (personnel-earning-i.js) */ ?>
<?php if(rule_can_view('Personnel')) { ?>                                                    <th data-col="date">Date</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th data-col="name">Name</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th data-col="identification">Identification</th>
<?php } if(rule_can_view('Administrator')) { ?>                                                    <th data-col="personnel">Personnel</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th data-col="vertical">Vertical</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th data-col="product">Product</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th data-col="qty">Quantity</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th data-col="rate">Personnel Rate</th>
<?php } if(rule_can_view('Personnel')) { ?>                                                    <th data-col="amount">Amount</th>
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
