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
            "url": BASEURL + 'pharmacy/ajax_list',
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
    $('[name="p_ph_p_id"]').focus();
})

var save_method; 
function edit_data(id) 
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Update Pharmacy');
    $('[name="p_ph_p_id"]').focus();
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('.bs-example-modal-lg').modal('show');

    $.ajax({
        url: BASEURL + 'pharmacy/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="p_ph_p_id"]').focus();
            $('[name="v_id"]').val(data.v_id);  
            $('[name="pa_id"]').val(data.pa_id);  
            $('[name="p_ph_p_id"]').val(data.p_ph_p_id);  
            $('[name="p_ph_freq"]').val(data.p_ph_freq);  
            $('[name="p_ph_day"]').val(data.p_ph_day);  
            
            $('[name="p_pei"]').val(data.p_pei);  
            $('[name="p_ph_subscribe"]').val(data.p_ph_subscribe); 
            $('[name="p_ph_reminder"]').val(data.p_ph_reminder); 
            $('[name="p_ph_check"]').val(data.p_ph_check); 
            $('[name="p_ph_p_rate"]').val(data.p_ph_p_rate); 
            $('[name="p_ph_p_gst"]').val(data.p_ph_p_gst); 
            $('[name="p_ph_p_qty"]').val(data.p_ph_p_qty); 
            $('[name="p_ph_p_amount"]').val(data.p_ph_p_amount); 
            $('[name="p_ph_doctor"]').val(data.p_ph_doctor); 
            $('[name="p_ph_mail1"]').val(data.p_ph_mail1); 
            if(data.p_ph_mail1 == "Yes")
            {
              $('.mail_div').fadeIn(500);
              $('[name="p_ph_mail2"]').val(data.p_ph_mail2);  
              $('#p_ph_mail2').attr("required", true);
              $('[name="p_ph_logistic"]').val(data.p_ph_logistic);        
              $('#p_ph_logistic').attr("required", true);
            } 


          


            
            // $('[name="p_ph_mail2"]').val(data.p_ph_mail2);  

            $('[name="p_ph_accept"]').val(data.p_ph_accept);        
            // $('[name="p_ph_delivery1"]').val(data.p_ph_delivery1);        
            
            $('[name="p_ph_id"]').val(data.p_ph_id);        
            $('[name="p_ph_date"]').val(data.p_ph_date);

            $('[name="p_ph_pei"]').val(data.p_ph_pei);   
            // if(data.p_ph_pei == "Yes")
            // {
            //   $('.eye_div').fadeIn(500);
            //   $('[name="p_ph_eye"]').val(data.p_ph_eye);  
            //   // $("#p_ph_eye").val('').trigger('change');
            //   $('#p_ph_eye').attr("required", true);
            // } 



              if(data.p_ph_pei == "Yes")
                {
                  $('.eye_div').fadeIn(500);
                  $('[name="p_ph_eye"]').val(data.p_ph_eye);  
                  $('#p_ph_eye').attr("required", true);
                }
                else
                { 
                  $('.eye_div').fadeOut(500);
                  $("#p_ph_eye").val('').trigger('change');
                  $('#p_ph_eye').attr("required", false);
                }


    
            // $('[name="p_ph_type"]').val(data.p_ph_type);
            // QA18 - Pharmacy: only the fields this user may change are open (the server checks again).
            $.each(data.access || {}, function (field, allowed) {
                var $f = $('#' + field);
                if ($f.data('req0') === undefined) { $f.data('req0', $f.is('[required]')); }
                $f.prop('disabled', !allowed);
                if (!allowed) { $f.prop('required', false); }
                else if ($.inArray(field, ['p_ph_mail2', 'p_ph_logistic', 'p_ph_eye']) < 0) { $f.prop('required', $f.data('req0')); }
            });
            $.each(data.view || {}, function (field, visible) {
                $('#' + field + '_div').toggle(!!visible);
            });
            // Lock: Check stays closed until the rest of the data is filled.
            ph_access = data.access || {};
            ph_pinned = data.pinned || {};
            ph_apply_lock();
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
            url = BASEURL + 'pharmacy/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'pharmacy/ajax_update';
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
 
function p_ph_delivery2(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'pharmacy/p_ph_delivery2/' + id,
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
        url = BASEURL + 'pharmacy/feedback';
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
        url: BASEURL + 'pharmacy/get_details/',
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

$('#p_ph_p_id').on('change',function()
{
    var p_ph_p_id = $("#p_ph_p_id").val();  
    $.ajax({
        url: BASEURL + 'pharmacy/get_data/' + p_ph_p_id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('#p_ph_available').text(data.available !== undefined ? 'Available: ' + data.available : ''); // Lock: available quantity
            $('[name="p_ph_p_rate"]').val(data.p_ph_p_rate);  
            $('[name="p_ph_p_gst"]').val(data.p_ph_p_gst);  
            $('[name="v_id"]').val(data.v_id);  

            var p_ph_p_qty = parseFloat($("#p_ph_p_qty").val()); 
            var p_ph_p_amount = parseFloat($("#p_ph_p_amount").val());
            if(isNaN(p_ph_p_qty)) { var p_ph_p_qty = 0; } 
            if(isNaN(p_ph_p_amount)) { var p_ph_p_amount = 0; } 

            var p_discount_val = parseFloat(p_ph_p_qty * data.p_ph_p_rate).toFixed(2); 
            $('[name="p_ph_p_amount"]').val(p_discount_val);  
        } 
    });
}); 

$('#p_ph_p_qty').keyup(function() 
{ 
    var p_ph_p_qty = parseFloat($(this).val());
    var p_ph_p_rate = parseFloat($("#p_ph_p_rate").val()); 
    var p_ph_p_amount = parseFloat($("#p_ph_p_amount").val()); 

    if(isNaN(p_ph_p_qty)) { var p_ph_p_qty = 0; }
    if(isNaN(p_ph_p_rate)) { var p_ph_p_rate = 0; } 
    if(isNaN(p_ph_p_amount)) { var p_ph_p_amount = 0; } 

    var p_amount_val = parseFloat(p_ph_p_qty * p_ph_p_rate).toFixed(2);
 
    $('[name="p_ph_p_amount"]').val(p_amount_val); 
});

$('.eye_div').fadeOut(0);
$('#p_ph_pei').on('change',function()
{
    var p_ph_pei = $(this).val();
    if(p_ph_pei == "Yes")
    {
      $('.eye_div').fadeIn(500);
      $("#p_ph_eye").val('').trigger('change');
      $('#p_ph_eye').attr("required", !$('#p_ph_eye').prop('disabled')); // not for a field the user may not change (QA18)
    }
    else
    { 
      $('.eye_div').fadeOut(500);
      $("#p_ph_eye").val('').trigger('change');
      $('#p_ph_eye').attr("required", false);
    }
});


$('.mail_div').fadeOut(0);
$('#p_ph_mail1').on('change',function()
{
    var p_ph_mail1 = $(this).val();
    if(p_ph_mail1 == "Yes")
    {
      $('.mail_div').fadeIn(500);
      $("#p_ph_mail2").val('').trigger('change');
      $('#p_ph_mail2').attr("required", !$('#p_ph_mail2').prop('disabled')); // QA18
      
    //   $("#p_ph_delivery1").val('').trigger('change');
    //   $('#p_ph_delivery1').attr("required", true);
      
      $("#p_ph_logistic").val('').trigger('change');
      $('#p_ph_logistic').attr("required", !$('#p_ph_logistic').prop('disabled')); // QA18
    }
    else
    { 
      $('.mail_div').fadeOut(500);
      $("#p_ph_mail2").val('').trigger('change');
      $('#p_ph_mail2').attr("required", false);
      
    //   $("#p_ph_delivery1").val('').trigger('change');
    //   $('#p_ph_delivery1').attr("required", false);
      
      $("#p_ph_logistic").val('').trigger('change');
      $('#p_ph_logistic').attr("required", false);
    }
});

// Lock (client's "Application - Lock"): Check can only be done when the rest of the data is pinned.
// A field the user may change is read from the form, any other from its saved state. The server checks again.
var ph_access = {}, ph_pinned = {};
function ph_has(field)
{
    if (ph_access[field]) { return $.trim($('#' + field).val() || '') !== ''; }
    return !!ph_pinned[field];
}
function ph_rest_pinned()
{
    var ok = true;
    $.each(['p_ph_p_id', 'p_ph_p_qty', 'p_ph_freq', 'p_ph_day', 'p_ph_pei', 'p_ph_subscribe', 'p_ph_doctor', 'p_ph_mail1', 'p_ph_accept'], function (i, field) {
        if (!ph_has(field)) { ok = false; }
    });
    if (!ph_has('p_ph_reminder') && !ph_has('p_ph_day')) { ok = false; } // the Reminder is worked out from Day
    // Eye only when Product - Eye - Instil is Yes; Mail II [Rate] and Logistic only when Mail I is Yes.
    var eye_ok = ph_access.p_ph_pei ? ($('#p_ph_pei').val() != 'Yes' || ph_has('p_ph_eye')) : (!!ph_pinned.eye_ok || (ph_access.p_ph_eye && ph_has('p_ph_eye')));
    if (!eye_ok) { ok = false; }
    if ($('#p_ph_mail1').val() == 'Yes' && (!ph_has('p_ph_mail2') || !ph_has('p_ph_logistic'))) { ok = false; }
    return ok;
}
function ph_apply_lock()
{
    if (!ph_access.p_ph_check) { return; }
    var $check = $('#p_ph_check');
    if ($check.data('req0') === undefined) { $check.data('req0', $check.is('[required]')); }
    var ready = ph_rest_pinned();
    $check.prop('disabled', !ready).prop('required', ready && !!$check.data('req0'));
}
$('#form').on('change keyup', 'input, select', function () {
    if (save_method == 'update' && this.id != 'p_ph_check') { ph_apply_lock(); }
});
