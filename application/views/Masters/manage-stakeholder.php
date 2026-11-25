<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/vinayak.select.css">  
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
                                        <?php 
                                            $s_id = $this->session->userdata('user_id'); 
                                        ?>  
                                        <div class="row">
                                        <div class="col-sm-12 col-md-8 col-lg-8 col-xl-8">
    <form class="custom-validation form1 row" action="#" id="form1" enctype="multipart/form-data">
<?php      
    $sql_setting = "select s_id, s_column from ". TBL_STAKEHOLDER_MANAGE ." where s_id != '0' ORDER BY s_id ASC";
    $res_setting = $this->db->query($sql_setting);
    foreach($res_setting->result_array() as $setting_data)
    {
?>        
        <div class="form-group row col-sm-12 col-md-6 col-lg-4 col-xl-4 ml-1">
            <label for="column_<?php echo $setting_data['s_column'];?>">Column <?php echo $setting_data['s_id'];?></label>
            <select name="column_<?php echo $setting_data['s_id'];?>" class="form-control column_data column_<?php echo $setting_data['s_id'];?>" tabindex="1" required="" id="column_<?php echo $setting_data['s_id'];?>" data-id='<?php echo $setting_data['s_id'];?>'>
                <option value="" selected="selected">Select Designation</option> 
                <option value="1" <?php if($setting_data['s_column'] == "1") { echo "selected"; }?>>Identification</option>
                <option value="2" <?php if($setting_data['s_column'] == "2") { echo "selected"; }?>>Name</option> 
                <option value="3" <?php if($setting_data['s_column'] == "3") { echo "selected"; }?>>Business</option> 
                <option value="4" <?php if($setting_data['s_column'] == "4") { echo "selected"; }?>>Designation</option> 
                <option value="5" <?php if($setting_data['s_column'] == "5") { echo "selected"; }?>>Contact I</option>
                <option value="6" <?php if($setting_data['s_column'] == "6") { echo "selected"; }?>>Contact II</option> 
                <option value="7" <?php if($setting_data['s_column'] == "7") { echo "selected"; }?>>Country</option> 
                <option value="8" <?php if($setting_data['s_column'] == "8") { echo "selected"; }?>>State</option> 
                <option value="9" <?php if($setting_data['s_column'] == "9") { echo "selected"; }?>>City</option> 
                <option value="10" <?php if($setting_data['s_column'] == "10") { echo "selected"; }?>>Pin</option> 
                <option value="11" <?php if($setting_data['s_column'] == "11") { echo "selected"; }?>>Birth</option> 
                <option value="12" <?php if($setting_data['s_column'] == "12") { echo "selected"; }?>>Password</option>
                <option value="13" <?php if($setting_data['s_column'] == "13") { echo "selected"; }?>>Good Service Tax</option> 
            </select>
        </div> 
<?php } ?>
        <!-- <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1"> 
            <button class="btn btn-primary waves-effect waves-light" type="submit" id="submit" tabindex="8">Update</button> 
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" id="resetForm" tabindex="9">Cancel</button>   
        </div> --> 
    </form>
                                        </div> 
                                        </div>
                                        
                                    </div>
                                </div>
                            </div> 
                        </div> 
                    </div> 
                </div>                
    <?php $this->load->view('include/footer'); ?> 
<script type="text/javascript">
$(document).on("change", ".column_data", function (event) 
{
    var data_id = $(this).attr('data-id');
    // var column_data = $('[name="column_1"]').val();
    var column_data = $("#column_" + data_id).val();
    var column_data1 = "column_" + data_id;
    $.ajax({
        url: BASEURL + 'stakeholder/update_column',
        type: "POST", 
        async: false,
        cache: false, 
        data:{
            id: data_id,
            column_data: column_data
        },
        dataType: 'json', 
        success: function (result) {
            if (result.status == 'ok') 
            {
                // $(".s_state option[value='" + column_data + "'").prop("selected", true);
                // alert($(".column_" + data_id + " option[value='" + column_data + "'"));
                // $(".column_1 option[value='" + column_data + "'").prop("selected", true)
                // $(".column_1 option[value='7']").prop("selected", true)



                // $(".s_state option[value='" + get_u_state + "'").prop("selected", true);

                // $('#form1').parsley().reset();
                // $('#form1')[0].reset();
                $('#submit').text('Update');
                $('#submit').attr('disabled', false);
                $(".alert-danger").hide();
                $(".alert-success").show();
                $(".alert-success-msg").html(result.message);
                setTimeout(function () {
                    $(".alert-success").fadeOut(500);
                }, 10000);
            } else {
                // $('#form1').parsley().reset();
                // $('#form1')[0].reset();
                $('#submit').text('Update');
                $('#submit').attr('disabled', false);
                $(".alert-success").hide();
                $(".alert-danger").show();
                $(".alert-danger-msg").html(result.message);
                setTimeout(function () {
                    $(".alert-danger").fadeOut(500);
                }, 10000);
            }
        }
    });

    // $.ajax({
    //     type: 'POST',
    //     url: BASEURL + 'stakeholder/get_details/',
    //     async: false,
    //     data: {id: data_id},
    //     dataType: 'json',
    //     beforeSend: function () {
    //         $('.dataTables_processing').css('visibility', 'visible');
    //     },
    //     success: function (returnData) {
    //         if (returnData.status == 'ok') 
    //         {
    //             $("#viewDetailsTitle").html(returnData.heading);
    //             $("#view_details_div").html(returnData.html);
    //             $('#viewDetails').openModal();
    //         }
    //     },
    //     error: function (xhr, textStatus, errorThrown) {
    //         toster_message('There was an unknown error that occurred. You will need to refresh the page to continue working.', '', 'error');
    //     },
    //     complete: function () {
    //         $('.dataTables_processing').css('visibility', 'hidden');
    //     }
    // }); 
});     
</script>    
</body>
</html>
