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
            "url": BASEURL + 'optical-delivery/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [-1],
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
    $('[name="p_od_frame"]').focus()
})

var save_method; 
function edit_data(id) 
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Update Optical Delivery');
    $('[name="p_od_frame"]').focus();
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('.bs-example-modal-lg').modal('show');

    $.ajax({
        url: BASEURL + 'optical-delivery/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="pa_id"]').val(data.pa_id);  
            $('[name="p_od_frame"]').val(data.p_od_frame);  
            $('[name="p_od_lens1"]').val(data.p_od_lens1);  
            $('[name="p_od_lens2"]').val(data.p_od_lens2);  
            $('[name="p_od_fitting"]').val(data.p_od_fitting);  
            $('[name="p_od_quality"]').val(data.p_od_quality); 
            $('[name="p_od_mail1"]').val(data.p_od_mail1);


            if(data.p_od_mail1 == "Yes")
            {
              $('.mail_div').fadeIn(500);
              $("#p_od_mail2").val('').trigger('change');
              $('#p_od_mail2').attr("required", true); 
              
              $("#p_od_logistic").val('').trigger('change');
              $('#p_od_logistic').attr("required", true);
            }
            else
            { 
              $('.mail_div').fadeOut(500);
              $("#p_od_mail2").val('').trigger('change');
              $('#p_od_mail2').attr("required", false);
               
              $("#p_od_logistic").val('').trigger('change');
              $('#p_od_logistic').attr("required", false);
            }


            $('[name="p_od_mail2"]').val(data.p_od_mail2); 
            $('[name="p_od_accept"]').val(data.p_od_accept); 
            // $('[name="p_od_delivery1"]').val(data.p_od_delivery1); 
            $('[name="p_od_logistic"]').val(data.p_od_logistic); 
            // $('[name="p_od_delivery2"]').val(data.p_od_delivery2); 
            $('[name="p_od_feedback"]').val(data.p_od_feedback); 
            $('[name="p_od_id"]').val(data.p_od_id);  
            $('[name="p_od_date"]').val(data.p_od_date);
            // QA15 - Optical Delivery: only the fields this user may change are open (the server checks again).
            var access = data.access || {};
            $.each(access, function (field, allowed) {
                var $f = $('#' + field);
                if ($f.data('req0') === undefined) { $f.data('req0', $f.is('[required]')); }
                $f.prop('disabled', !allowed);
                if (!allowed) { $f.prop('required', false); }
                else if ($.inArray(field, ['p_od_mail2', 'p_od_logistic']) < 0) { $f.prop('required', $f.data('req0')); }
            });
            // Lock: later steps stay closed until the earlier step is done; the fields to fill now are required.
            od_access = access;
            od_required = data.required || {};
            od_apply_locks();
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
        $('#submit').attr('disabled', true);
        var url;
        if (save_method == 'add') {
            url = BASEURL + 'optical-delivery/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'optical-delivery/ajax_update';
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

function p_od_delivery2(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'optical-delivery/p_od_delivery2/' + id,
        data: "id=" + id,
        dataType: "json",
        success: function (result) {
            if (result.status == 'ok') 
            {
                reload_table();
                $("#feedback-btn").trigger("click");
                $('[name="pa_id_2"]').val(result.pa_id);

            } else {
                alert('Status Update Fail');
            }
        }
    });
}

$('#form1').submit(function (e) 
{
    if ($('#form1').parsley().isValid()) 
    {
        // $('#submit').attr('disabled', true);
        var url;
        url = BASEURL + 'optical-delivery/feedback';
        $('#submit').text('Saving...');

        // if (save_method == 'add') {
        //     url = BASEURL + 'order-master/ajax_add';
        //     $('#submit').text('Saving...');
        // } else {
        //     url = BASEURL + 'order-master/ajax_update';
        //     $('#submit').text('Updating...');
        // }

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
                    // $('[name="pa_feedback"]').val('');  
                    $('.modal').modal('hide');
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
                    // $('[name="pa_feedback"]').val('');  
                    $('.modal').modal('hide');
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
 
$(document).on("click", ".view_details", function (event) 
{
    var data_id = $(this).attr('data-id');
    $.ajax({
        type: 'POST',
        url: BASEURL + 'optical-delivery/get_details/',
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

$('.mail_div').fadeOut(0);
$('#p_od_mail1').on('change',function()
{
    var p_od_mail1 = $(this).val();
    if(p_od_mail1 == "Yes")
    {
      $('.mail_div').fadeIn(500);
      $("#p_od_mail2").val('').trigger('change');
      $('#p_od_mail2').attr("required", !$('#p_od_mail2').prop('disabled')); // not for a field the user may not change (QA15)

      $("#p_od_logistic").val('').trigger('change');
      $('#p_od_logistic').attr("required", !$('#p_od_logistic').prop('disabled'));
    }
    else
    {
      $('.mail_div').fadeOut(500);
      $("#p_od_mail2").val('').trigger('change');
      $('#p_od_mail2').attr("required", false);

      $("#p_od_logistic").val('').trigger('change');
      $('#p_od_logistic').attr("required", false);
    }
});

// Lock (client's "Application - Lock"): the customer accepts first, after the logistic preferences
// (Mail I, and Logistic when Mail I is Yes); then Frame, and Lens I, Lens II, Fitting, Quality each only
// when the step before is "Yes". The server checks again.
var od_access = {}, od_required = {};
var od_chain = {p_od_frame: 'p_od_accept', p_od_lens1: 'p_od_frame', p_od_lens2: 'p_od_lens1', p_od_fitting: 'p_od_lens2', p_od_quality: 'p_od_fitting'};
function od_val(field) { return $.trim($('#' + field).val() || ''); }
function od_open(field)
{
    if (field == 'p_od_accept') { return od_val('p_od_mail1') !== '' && (od_val('p_od_mail1') != 'Yes' || od_val('p_od_logistic') !== ''); }
    if (od_chain[field]) { return od_open(od_chain[field]) && od_val(od_chain[field]) == 'Yes'; }
    return true;
}
function od_apply_locks()
{
    $.each(['p_od_mail1', 'p_od_mail2', 'p_od_logistic', 'p_od_accept', 'p_od_frame', 'p_od_lens1', 'p_od_lens2', 'p_od_fitting', 'p_od_quality'], function (i, field) {
        if (!od_access[field]) { return; }
        var open = od_open(field);
        var need = open && !!od_required[field];
        if (field == 'p_od_mail2' || field == 'p_od_logistic') { need = od_val('p_od_mail1') == 'Yes'; }
        $('#' + field).prop('disabled', !open).prop('required', need);
    });
}
$('#p_od_mail1, #p_od_logistic, #p_od_accept, #p_od_frame, #p_od_lens1, #p_od_lens2, #p_od_fitting').on('change', function () {
    if (save_method == 'update') { od_apply_locks(); }
});
