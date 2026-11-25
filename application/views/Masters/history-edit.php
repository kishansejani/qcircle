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
                                        <div class="">
<?php echo form_open('#', array('class'=>'custom-validation row repeater', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>
        <div class="form-group   col-sm-12 col-md-2 col-lg-2 col-xl-2 ml-0 mr-1 pr-0">
            <?php echo form_label('Diastolic', 'pa_h_diastolic'); ?>
            <?php echo form_dropdown('pa_h_diastolic', array('' => 'Select Diastolic') + $diastolic_array, (isset($pa_h_diastolic) ? $pa_h_diastolic : ""), 'class="form-control" tabindex="1" required id="pa_h_diastolic"'); ?>
                        <input type="hidden" name="pa_id" id="pa_id" class="form-control"  value="<?php echo (isset($pa_id) ? $pa_id : ""); ?>" />
        </div>  
        <div class="form-group   col-sm-12 col-md-2 col-lg-2 col-xl-2 ml-0 mr-1 pr-0">
            <?php echo form_label('Systolic', 'pa_h_systolic'); ?>
            <?php echo form_dropdown('pa_h_systolic', array('' => 'Select Systolic') + $systolic_array, (isset($pa_h_systolic) ? $pa_h_systolic : ""), 'class="form-control" tabindex="2" required id="pa_h_systolic"'); ?>   
        </div>  

        <div data-repeater-list="complain" class="form-group col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <?php
                $pa_id = $pa_id;
                $sql_hp = "SELECT * FROM ". TBL_H_PRESENT ." WHERE status='1' order by pa_h_pm_name ASC"; 
                $res_hp = $this->db->query($sql_hp);
                if($res_hp->num_rows() > 0)
                {
                    foreach($res_hp->result_array() as $hp_data)
                    {
                        $pa_h_present = $hp_data['pa_h_pm_id'];

                        $pa_h_complain_status = "";
                        $sql_query = $this->db->query("select * from ". TBL_HISTORY ." where pa_id='$pa_id' and pa_h_present='$pa_h_present' ")->row();                          
                        if (isset($sql_query)) 
                        {
                             $pa_h_complain_status =  $sql_query->pa_h_complain_status;  
                        }


            ?> 
            <div data-repeater-item class="row repeat-row">
                <div class="form-group col-sm-12 col-md-2 col-lg-2 col-xl-2 pr-0 ml-0">
                    <label for="pa_h_present"><?php echo $hp_data['pa_h_pm_name']; ?></label>
                    <input type="hidden" name="pa_h_present" class="form-control" value="<?php echo $hp_data['pa_h_pm_id']; ?>"/> 
                </div> 
                <div class="form-group col-sm-12 col-md-2 col-lg-2 col-xl-2 ml-1 mr-1 pr-0">                  
                    <select name="pa_h_complain_status" class="form-control"  required tabindex="3" id="pa_h_complain_status">
                        <option value="No" <?php if($pa_h_complain_status == "No") { echo "selected=''"; } ?>>No</option>
                        <option value="Yes"  <?php if($pa_h_complain_status == "Yes") { echo "selected=''"; } ?>>Yes</option>
                    </select>
                </div>   
            </div> 
            <?php }  } ?>
        </div> 

        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-0 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Update", "tabindex"=>"4"));?>  
            <a href="<?php echo (isset($controller) ? $controller : ""); ?>" class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="5">Cancel</a>
        </div> 
    <?php echo form_close(); ?>                                             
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
