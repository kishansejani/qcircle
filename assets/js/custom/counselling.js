$(".alert-dismissible").fadeOut(0);
var table;
$(document).ready(function () 
{
    table = $('#data_info').DataTable({
        retrieve: true,
        columnDefs: [],
        "processing": true,
        "serverSide": true,
        "lengthChange": true,
        "ordering": true,
        'autoWidth': false,
        "pagingType": "full_numbers",
        "iDisplayLength": 10,
        "lengthMenu": [
            [10, 25, 50, -1],
            [10, 25, 50, "All"]
        ],
        "order": [], //Initial no order.
        // Load data for the table's content from an Ajax source
        "ajax": {
            "url": BASEURL + 'counselling/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [-1, -2],
            "orderable": false, //set not orderable            
        }, ],

        "fnInitComplete": function () 
        { 
            // $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
        },

    });
});


function reload_table() 
{
    table.ajax.reload(null,false); //reload datatable ajax 
}

$('.modal').on('shown.bs.modal', function () {
    $('[name="cg_qp_id"]').focus()
})

var save_method;
function add_data() 
{
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Add Counselling');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
} 

function edit_data(id) 
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Update Counselling');
    $('[name="cg_qp_id"]').focus();
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('.bs-example-modal-lg').modal('show');

    $.ajax({
        url: BASEURL + 'counselling/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="cg_id"]').val(data.cg_id);  
            $('[name="cg_qp_id"]').val(data.cg_qp_id);  
            $('[name="cg_date_2"]').val(data.cg_date_2);  
            $('[name="cg_time"]').val(data.cg_time);  
            $('[name="cg_rcl"]').val(data.cg_rcl);  
            $('[name="cg_rcr"]').val(data.cg_rcr);  
            $('[name="cg_diopter"]').val(data.cg_diopter);  
            $('[name="cg_eye"]').val(data.cg_eye);  
            $('[name="cg_d_r_id"]').val(data.cg_d_r_id);  
            $('[name="cg_aust_anti"]').val(data.cg_aust_anti);  
            $('[name="cg_hiv"]').val(data.cg_hiv);  
            $('[name="cg_fbs"]').val(data.cg_fbs);  
            $('[name="cg_ppbs"]').val(data.cg_ppbs);  
            $('[name="cg_topography"]').val(data.cg_topography);  
            $('[name="cg_oct"]').val(data.cg_oct);  
            $('[name="cg_arthritis"]').val(data.cg_arthritis);  
            $('[name="cg_rate"]').val(data.cg_rate);  
            $('[name="cg_gst"]').val(data.cg_gst);  
            $('[name="cg_accept"]').val(data.cg_accept);    
            $('[name="get_cg_consent"]').val(data.cg_consent);    
            $('[name="get_cg_presentation"]').val(data.cg_presentation); 


            $('[name="cg_blood_thinner"]').val(data.cg_blood_thinner);   
            $('[name="cg_cardiac_history"]').val(data.cg_cardiac_history);   
            $('[name="cg_drug_reaction"]').val(data.cg_drug_reaction);   
            $('[name="cg_special_consent"]').val(data.cg_special_consent);   
            $('[name="get_cg_consent_ii"]').val(data.cg_consent_ii);   
            $('[name="cg_b_scan"]').val(data.cg_b_scan);   
            $('[name="get_cg_b_scan_report"]').val(data.cg_b_scan_report);   

            if(data.cg_special_consent == "Yes")
            {
              $('.consent_ii_div').fadeIn(500);
              if(data.cg_consent_ii == "")
              {
                $('#cg_consent_ii').attr("required", true);  
              } 
              else
              {
                $('#cg_consent_ii').attr("required", false); 
              }             
            }
            else
            { 
              $('.consent_ii_div').fadeOut(500);
              $('#cg_consent_ii').attr("required", false);
              $("#get_cg_consent").val('');
            }


            if(data.cg_b_scan == "Yes")
            {
              $('.b_scan_div').fadeIn(500);
              if(data.cg_b_scan_report == "")
              {
                $('#cg_b_scan_report').attr("required", true);  
              }     
              else
              {
                $('#cg_b_scan_report').attr("required", false); 
              }         
            }
            else
            { 
              $('.b_scan_div').fadeOut(500);
              $('#cg_b_scan_report').attr("required", false);
              $("#get_cg_b_scan_report").val('');
            }


             
            $("#btnSave").html('Update'); 
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert('Error! Get data from database.');
        }
    });
}



$('#form').submit(function (e) 
{
    if ($('#form').parsley().isValid()) 
    {
        // $('#submit').attr('disabled', true);
        var url;
        if (save_method == 'add') {
            url = BASEURL + 'counselling/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'counselling/ajax_update';
            $('#submit').text('Updating...');
        }

        e.preventDefault();
        $.ajax({
            url: url,
            type: "POST",
            data: new FormData(this),
            processData: false,
            contentType: false,
            cache: false,
            // async: false,
            dataType: "JSON",
            success: function (result) {
                if (result.status == 'ok') 
                {
                    reload_table(); 
                    $('.modal').modal('hide');
                    $('#form').parsley().reset();
                    $('#form')[0].reset();
                    $('#submit').text('Save');
                    $('#submit').attr('disabled', false);
                    $(".alert-danger").hide();
                    $(".alert-success").show();
                    $(".alert-success-msg").html(result.message);
                    setTimeout(function () 
                    {
                        $(".alert-success").fadeOut(1000);
                    }, 10000);
                } 
                else 
                {
                    $('.modal').modal('hide');
                    $('#form').parsley().reset();
                    $('#form')[0].reset();
                    $('#submit').text('Save');
                    $('#submit').attr('disabled', false);
                    $(".alert-success").hide();
                    $(".alert-danger").show();
                    $(".alert-danger-msg").html(result.message);
                    setTimeout(function () {
                        $(".alert-danger").fadeOut(1000);
                    }, 10000);
                }
            }
        });
        return false;
    }
});

$('#cg_qp_id').on('change',function()
{
    var cg_qp_id = $("#cg_qp_id").val();  
    $.ajax({
        url: BASEURL + 'counselling/get_data/' + cg_qp_id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="cg_rate"]').val(data.cg_rate); 
            $('[name="cg_gst"]').val(data.cg_gst); 
        } 
    });
}); 

 
function status_deactive(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'counselling/status_active/' + id,
        data: "id=" + id,
        dataType: "json",
        success: function (data) {
            if (data == 'sucess') {
                reload_table();
            } else {
                alert('Status Update Fail');
            }
        }
    });
}

function status_active(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'counselling/status_deactive/' + id,
        data: "id=" + id,
        dataType: "json",
        success: function (data) {
            if (data == 'sucess') {
                reload_table();
            } else {
                alert('Status Update Fail');
            }
        }
    });
} 
 

$(document).on("click", ".delete_btn", function (event) 
{
    var id = $(this).attr('data-id');
    Swal.fire({
        
        title: "Are you sure?",
        text: "You will not be able to recover this data!",
        icon: "warning",
        showCancelButton: !0,
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "No, Cancel!",
        confirmButtonClass: "btn btn-success mt-2",
        cancelButtonClass: "btn btn-danger ml-2 mt-2",
        buttonsStyling: !1
    }).then(
        function (t) {
            if (t.value) {
                var $url = BASEURL + 'counselling/ajax_delete/' + id;
                $.ajax({
                    type: 'POST',
                    url: $url,
                    async: false,
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    beforeSend: function () {
                        $('.dataTables_processing').css('visibility', 'visible');
                    },
                    success: function (returnData) {
                        if (returnData.status == 'ok') {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Record has been deleted.",
                                icon: "success"
                            })
                            reload_table();
                        } else if (returnData.status == 'not') {
                            var tbc_name = returnData.tbc_name;
                            Swal.fire({
                                title: "Cancelled",
                                text: "Record can't delete, Because they are used in " + tbc_name + ".",
                                icon: "error"
                            })
                            reload_table();
                        }
                    },
                    complete: function () {
                        $('.dataTables_processing').css('visibility', 'hidden');
                    }
                });
            } else {
                t.dismiss === Swal.DismissReason.cancel && Swal.fire({
                    title: "Cancelled",
                    text: "Congrates! Your data is safe.",
                    icon: "error"
                })
            }
        })
}); 
 
 $(document).on("click", ".view_details", function (event) 
{
    var data_id = $(this).attr('data-id');
    $.ajax({
        type: 'POST',
        url: BASEURL + 'counselling/get_details/',
        async: false,
        data: {id: data_id},
        dataType: 'json',
        beforeSend: function () {
            $('.dataTables_processing').css('visibility', 'visible');
        },
        success: function (returnData) {
            if (returnData.status == 'ok') 
            {
                $("#viewDetailsTitle").html(returnData.heading);
                $("#view_details_div").html(returnData.html);
                $('#viewDetails').openModal();
            }
        },
        error: function (xhr, textStatus, errorThrown) {
            toster_message('There was an unknown error that occurred. You will need to refresh the page to continue working.', '', 'error');
        },
        complete: function () {
            $('.dataTables_processing').css('visibility', 'hidden');
        }
    }); 
}); 

$(".p_img_doc").click(function () {
     var p_img_doc = $("input[name='p_img_doc']:checked").val();
     if(p_img_doc == "Old")
     {
        $('#presentation').attr('disabled', true);
     }
     else
     {
        $('#presentation').attr('disabled', false);  
     }
});

var today = new Date();
$('#cg_date_2').datepicker({
  // format: 'mm-dd-yyyy',
  autoclose:true,
  startDate: "today",
  minDate: today
}).on('changeDate', function (ev) 
{
  $(this).datepicker('hide');
});


$('#form1').submit(function (e) 
{
    if ($('#form1').parsley().isValid()) 
    {
        var url;
        url = BASEURL + 'surgery/feedback';
        $('#submit').text('Saving...');
        e.preventDefault();
        $.ajax({
            url: url,
            type: "POST",
            data: new FormData(this),
            processData: false,
            contentType: false,
            cache: false,
            // async: false,
            dataType: "JSON",
            success: function (result) {
                if (result.status == 'ok') 
                {
                    reload_table(); 
                    window.location.href = CONTROLLER;  
                    $('#form1').parsley().reset();
                    $('#form1')[0].reset();
                    $('#submit').text('Save');
                    $('#submit').attr('disabled', false);
                    $(".alert-danger").hide();
                    $(".alert-success").show();
                    $(".alert-success-msg").html(result.message);
                    setTimeout(function () 
                    {
                        $(".alert-success").fadeOut(1000);
                    }, 10000);
                } 
                else 
                {
                    $('#form1').parsley().reset();
                    $('#form1')[0].reset();
                    $('#submit').text('Save');
                    $('#submit').attr('disabled', false);
                    $(".alert-success").hide();
                    $(".alert-danger").show();
                    $(".alert-danger-msg").html(result.message);
                    setTimeout(function () {
                        $(".alert-danger").fadeOut(1000);
                    }, 10000);
                }
            }
        });
        return false;
    }
});

$('.consent_ii_div').fadeOut(0);
$('#cg_special_consent').on('change',function()
{
    var cg_special_consent = $(this).val();
    if(cg_special_consent == "Yes")
    {
      $('.consent_ii_div').fadeIn(500);
      $('#cg_consent_ii').attr("required", true);
    }
    else
    { 
      $('.consent_ii_div').fadeOut(500);
      $('#cg_consent_ii').attr("required", false);
    }
});

$('.b_scan_div').fadeOut(0);
$('#cg_b_scan').on('change',function()
{
    var cg_b_scan = $(this).val();
    if(cg_b_scan == "Yes")
    {
      $('.b_scan_div').fadeIn(500);
      $('#cg_b_scan_report').attr("required", true);
    }
    else
    { 
      $('.b_scan_div').fadeOut(500);
      $('#cg_b_scan_report').attr("required", false);

    }
});