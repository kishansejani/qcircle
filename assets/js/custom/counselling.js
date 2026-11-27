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


            // QA16 - Counselling: only the fields this user may change are open (the server checks again).
            var access = data.access || {};
            $.each(access, function (field, allowed) {
                if (field == 'presentation') { $('#presentation_div').toggle(!!allowed); return; }
                if (field == 'cg_consent') { $('#consent_div').toggle(!!allowed); return; }
                $('#' + field).prop('disabled', !allowed).prop('required', !!allowed);
            });
            $('#diopter_div').toggle(!!data.can_view_diopter); // Diopter: View "3"
            // Lock rules: step order, saved fields read-only for Personnel, Consent only on the day of surgery.
            cg_lock_state = { access: access, locks: data.cg_locks || {}, steps: data.cg_steps || [] };
            cg_refresh_steps();
            $("#btnSave").html('Update');
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert('Error! Get data from database.');
        }
    });
}



// Lock rules (client's "Application - Lock.pdf"); the server checks the same rules again.
var cg_lock_state = null;
function cg_lock_fields(field)
{
    if (field == 'presentation') return $('#presentation, .p_img_doc');
    return $('#' + field);
}
function cg_lock_note(field, text)
{
    var $group = cg_lock_fields(field).first().closest('.form-group');
    $group.find('.cg-lock-note').remove();
    if (text) $group.append($('<small class="cg-lock-note text-danger d-block w-100"></small>').text(text));
}
function cg_refresh_steps()
{
    if (!cg_lock_state) return;
    var earlier_empty = '';
    $.each(cg_lock_state.steps, function (i, step) {
        $.each(step.fields, function (j, field) {
            var $el = cg_lock_fields(field);
            if (!$el.length) return;
            var allowed = cg_lock_state.access[field] === undefined ? true : !!cg_lock_state.access[field];
            var note = '';
            if (!allowed) { cg_lock_note(field, ''); return; } // not this user's field (stays as before)
            if (cg_lock_state.locks[field]) note = cg_lock_state.locks[field];
            else if (earlier_empty) note = 'Fill ' + earlier_empty + ' first.';
            var open = note === '';
            $el.prop('disabled', !open);
            if ($el.is('[type="file"]')) {
                if (!open) $el.prop('required', false);
                else if (field == 'cg_consent_ii') $el.prop('required', $('#cg_special_consent').val() == 'Yes' && !$('#get_cg_consent_ii').val());
                else if (field == 'cg_b_scan_report') $el.prop('required', $('#cg_b_scan').val() == 'Yes' && !$('#get_cg_b_scan_report').val());
            } else if (!$el.is('[type="radio"]')) {
                $el.prop('required', open);
            }
            cg_lock_note(field, note);
        });
        if (!earlier_empty) {
            $.each(step.need, function (j, field) {
                var v = $('#' + field).val();
                if (v === null || $.trim(v) === '' || (v === '0' && (field == 'cg_qp_id' || field == 'cg_d_r_id'))) { earlier_empty = step.label; return false; }
            });
        }
    });
}
$(document).on('change changeDate changeTime.timepicker', '#form select, #form input', function () { cg_refresh_steps(); });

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
            },
            error: function (jqXHR) {
                // Refused on the server (lock / access rules, HTTP 403 JSON).
                var msg = (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Not saved.';
                $('.modal').modal('hide');
                $('#submit').text('Save');
                $('#submit').attr('disabled', false);
                $(".alert-success").hide();
                $(".alert-danger").show();
                $(".alert-danger-msg").text(msg);
                setTimeout(function () {
                    $(".alert-danger").fadeOut(1000);
                }, 10000);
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