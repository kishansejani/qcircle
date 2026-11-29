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
            "url": BASEURL + 'patient-appointment/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            // "targets": [5, 6, 7, 8, 9, 10],
            "orderable": false, //set not orderable            
        }, ],

        "fnInitComplete": function () 
        { 
            $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
        },

    });
});


function reload_table() 
{
    table.ajax.reload(null,false); //reload datatable ajax 
}

$('.modal').on('shown.bs.modal', function () {
    $('[name="pa_doctor"]').focus();
})

var save_method;
function add_data() 
{
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Take Appointment');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
    $('#pa_time').attr("disabled", true);
    $("#pa_time").val('').trigger('change');
    $('#pa_time option:contains("Select Date First")').text('Select Time');
    // QA1: the Add form shows the appointment fields only (In / Out are edited by 6 in the Edit form).
    $('#edit_pa_id').val('').prop('disabled', true);
    show_pa_group('.pa_main', true);
    show_pa_group('.pa_inout', false);
    $('#pa_time').attr("disabled", true);
}

// Shows / hides a group of the appointment form; hidden fields are disabled so they are neither validated nor sent.
function show_pa_group(selector, show)
{
    $(selector).toggle(show);
    $(selector).find('input, select').each(function () {
        if ($(this).attr('id') == 'presentation') { return; }
        $(this).prop('disabled', !show);
    });
    if (show) { $('#presentation').prop('disabled', $("input[name='p_img_doc']:checked").val() != 'New'); }
    else { $('#presentation').prop('disabled', true); }
}

// QA1 - Patient Appointment: Edit (own appointment / Administrator: Date, Time, Doctor, Product; 6: In / Out).
function edit_data(id)
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Edit Appointment');
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $.ajax({
        url: BASEURL + 'patient-appointment/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('#edit_pa_id').val(data.pa_id).prop('disabled', false);
            show_pa_group('.pa_main', data.can_main);
            show_pa_group('.pa_inout', data.can_inout);
            if (data.can_main) {
                $('#pa_time option').attr("disabled", false);
                $('[name="pa_date"]').val(data.pa_date);
                $('[name="pa_time"]').val(data.pa_time).data('saved', data.pa_time);
                $('[name="pa_doctor"]').val(data.pa_doctor);
                $('[name="pa_product"]').val(data.pa_product);
                $('[name="pa_rate"]').val(data.pa_rate);
                $('[name="pa_gst"]').val(data.pa_gst);
            }
            if (data.can_inout) {
                $('[name="pa_in_time"]').val(data.pa_in_time);
                $('[name="pa_out_time"]').val(data.pa_out_time);
            }
            $('.bs-example-modal-lg').modal('show');
        },
        error: function (xhr) {
            alert((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error! Get data from database.');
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
            url = BASEURL + 'patient-appointment/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'patient-appointment/ajax_update';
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
            error: function (xhr) {
                // Refused by the server (QA1 access rules).
                $('.modal').modal('hide');
                $('#submit').text('Save');
                $('#submit').attr('disabled', false);
                $(".alert-success").hide();
                $(".alert-danger").show();
                $(".alert-danger-msg").html((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Not allowed.');
            }
        });
        return false;
    }
});

$('#pa_product').on('change',function()
{
    var pa_product = $("#pa_product").val();  
    $.ajax({
        url: BASEURL + 'patient-appointment/get_data/' + pa_product,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="pa_rate"]').val(data.pa_rate); 
            $('[name="pa_gst"]').val(data.pa_gst); 
        } 
    });
}); 

 
function status_deactive(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'patient-appointment/status_active/' + id,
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
        url: BASEURL + 'patient-appointment/status_deactive/' + id,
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
                var $url = BASEURL + 'patient-appointment/ajax_delete/' + id;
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
        url: BASEURL + 'patient-appointment/get_details/',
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

function patient_in(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'patient-appointment/patient_in/' + id,
        data: "id=" + id,
        dataType: "json",
        success: function (data) {
            if (data == 'sucess') 
            {
                reload_table();
                // setTimeout(function () 
                // {
                //     window.location.href = BASEURL + 'diagnosis-referral';  
                // }, 2500);
            }
            else 
            {
                alert('Status Update Fail');
            }
        }
    });
}
function patient_out(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'patient-appointment/patient_out/' + id,
        data: "id=" + id,
        dataType: "json",
        success: function (result) {
            if (result.status == 'ok') 
            {
                reload_table();
                $("#feedback-btn").trigger("click");
                $('[name="pa_id"]').val(result.pa_id);

            } else {
                alert('Status Update Fail');
            }
        }
    });
}

$('#form1').submit(function (e)
{
    // Lock - all data must be pinned: the feedback rating is required.
    if ($.trim($('#pa_feedback').val()) === '') {
        e.preventDefault();
        alert('Please give your feedback.');
        return false;
    }
    if ($('#form1').parsley().isValid())
    {
        // $('#submit').attr('disabled', true);
        var url;
        url = BASEURL + 'patient-appointment/ajax_update';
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

var today = new Date();
$('#pa_date').datepicker({
  // format: 'mm-dd-yyyy',
  autoclose:true,
  startDate: "today",
  minDate: today
}).on('changeDate', function (ev) 
{
  $(this).datepicker('hide');
});


$('#pa_time').attr("disabled", true); 

$('#pa_date').on('change',function() 
{
  pa_date = $("#pa_date").val(); 
  if(pa_date)
  {
      $.ajax(
      {
          type:'POST',
          url: BASEURL  + 'pa/getPAdata', 
          data:'pa_date='+pa_date,
          success:function(data)
          {
            
            $("#pa_time").val('').trigger('change');
            $('#pa_time option:contains("Select Date First")').text('Select Time');            
            $('#pa_time').attr("disabled", false); 
            $('#pa_time option').attr("disabled", false);  

            var dataObj = jQuery.parseJSON(data);
            if(dataObj)
            {
                $(dataObj).each(function()
                {  
                    $('#pa_time option[value="'+this.pa_time+'"]').attr("disabled", true); 
                    // $('#pa_time option[value="'+this.pa_time+'"]').append('&nbsp;&nbsp;&nbsp;Booked');

                });
            }  
            else
            { 
                $('#pa_time option').attr("disabled", false); 

            }
          }
      });
  }
  else
  {
        $('#pa_time').html('<option value="">Select Date First</option>'); 
  }  
});

// Lock (client answer): appointment slots update in real time. While the form is open, booked slots are
// fetched again every 10 seconds and closed without reloading the page; the list refreshes every 30 seconds.
function refresh_booked_slots()
{
    var pa_date = $("#pa_date").val();
    if (!pa_date || !$('.bs-example-modal-lg').is(':visible') || $('#pa_time').is('input')) return;
    $.ajax({
        type: 'POST',
        url: BASEURL + 'pa/getPAdata',
        data: 'pa_date=' + pa_date,
        success: function (data) {
            var chosen = $('#pa_time').val();
            var current = (typeof save_method !== 'undefined' && save_method === 'update') ? $('#pa_time').data('saved') : null;
            $('#pa_time option').attr("disabled", false);
            var dataObj = jQuery.parseJSON(data);
            var taken = false;
            $(dataObj || []).each(function () {
                if (current && this.pa_time == current) return;
                $('#pa_time option[value="' + this.pa_time + '"]').attr("disabled", true);
                if (chosen && this.pa_time == chosen) taken = true;
            });
            if (taken) {
                $('#pa_time').val('').trigger('change');
                Swal.fire({ title: "Slot booked", text: "This slot was just booked by another patient, please choose another time.", icon: "warning" });
            }
        }
    });
}
setInterval(refresh_booked_slots, 10000);
setInterval(function () { if (!$('.bs-example-modal-lg').is(':visible') && typeof table !== 'undefined') { table.ajax.reload(null, false); } }, 30000);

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

$(document).on("click", ".iop", function (event) 
{
    var id = $(this).attr('data-id');
    Swal.fire({        
        title: "Are you sure?",
        text: "You will not be able to revert this!",
        icon: "warning",
        showCancelButton: !0,
        confirmButtonText: "Yes",
        cancelButtonText: "No",
        confirmButtonClass: "btn btn-success mt-2",
        cancelButtonClass: "btn btn-danger ml-2 mt-2",
        buttonsStyling: !1
    }).then(
        function (t) {
            if (t.value) {
                var $url = BASEURL + 'patient-appointment/iop/' + id;
                $.ajax({
                    type: 'POST',
                    url: $url,
                    async: false,
                    data: {
                        id: id
                    },
                    dataType: 'json',                    
                    success: function (returnData) {
                        if (returnData.status == 'ok') {
                            Swal.fire({
                                title: "Success!",
                                text: "Congrates! You will be redirect Intraocular Pressure.",
                                icon: "success"
                            })
                            reload_table();
                            setTimeout(function () {
                                window.location.href = BASEURL + 'intraocular-pressure';  
                            }, 2500);
                        } 
                    }
                });
            } else { 
                t.dismiss === Swal.DismissReason.cancel && Swal.fire({
                    title: "Cancelled!",
                    text: "Rejected! You are not redirect Intraocular Pressure.",
                    icon: "error"
                })
            }
        })
}); 

$(document).on("click", ".counselling", function (event) 
{
    var id = $(this).attr('data-id');
    Swal.fire({        
        title: "Are you sure?",
        text: "You will not be able to revert this!",
        icon: "warning",
        showCancelButton: !0,
        confirmButtonText: "Yes",
        cancelButtonText: "No",
        confirmButtonClass: "btn btn-success mt-2",
        cancelButtonClass: "btn btn-danger ml-2 mt-2",
        buttonsStyling: !1
    }).then(
        function (t) {
            if (t.value) {
                var $url = BASEURL + 'patient-appointment/counselling/' + id;
                $.ajax({
                    type: 'POST',
                    url: $url,
                    async: false,
                    data: {
                        id: id
                    },
                    dataType: 'json',                    
                    success: function (returnData) {
                        if (returnData.status == 'ok') {
                            Swal.fire({
                                title: "Success!",
                                text: "Congrates! You will be redirect Counselling.",
                                icon: "success"
                            })
                            reload_table();
                            setTimeout(function () {
                                window.location.href = BASEURL + 'counselling';  
                            }, 2500);
                        } 
                    }
                });
            } else { 
                t.dismiss === Swal.DismissReason.cancel && Swal.fire({
                    title: "Cancelled!",
                    text: "Rejected! You are not redirect Counselling.",
                    icon: "error"
                })
            }
        })
}); 

$(document).on("click", ".diagnostic_test", function (event) 
{
    var id = $(this).attr('data-id');
    Swal.fire({        
        title: "Are you sure?",
        text: "You will not be able to revert this!",
        icon: "warning",
        showCancelButton: !0,
        confirmButtonText: "Yes",
        cancelButtonText: "No",
        confirmButtonClass: "btn btn-success mt-2",
        cancelButtonClass: "btn btn-danger ml-2 mt-2",
        buttonsStyling: !1
    }).then(
        function (t) {
            if (t.value) {
                var $url = BASEURL + 'patient-appointment/diagnostic_test/' + id;
                $.ajax({
                    type: 'POST',
                    url: $url,
                    async: false,
                    data: {
                        id: id
                    },
                    dataType: 'json',                    
                    success: function (returnData) {
                        if (returnData.status == 'ok') {
                            Swal.fire({
                                title: "Success!",
                                text: "Congrates! You will be redirect Diagnostic Test.",
                                icon: "success"
                            })
                            reload_table();
                            setTimeout(function () {
                                window.location.href = BASEURL + 'diagnosis-test';  
                            }, 2500);
                        } 
                    }
                });
            } else { 
                t.dismiss === Swal.DismissReason.cancel && Swal.fire({
                    title: "Cancelled!",
                    text: "Rejected! You are not redirect Diagnostic Test.",
                    icon: "error"
                })
            }
        })
}); 

$(document).on("click", ".history", function (event) 
{
    var id = $(this).attr('data-id');
    Swal.fire({        
        title: "Are you sure?",
        text: "You will not be able to revert this!",
        icon: "warning",
        showCancelButton: !0,
        confirmButtonText: "Yes",
        cancelButtonText: "No",
        confirmButtonClass: "btn btn-success mt-2",
        cancelButtonClass: "btn btn-danger ml-2 mt-2",
        buttonsStyling: !1
    }).then(
        function (t) {
            if (t.value) {
                var $url = BASEURL + 'patient-appointment/history/' + id;
                $.ajax({
                    type: 'POST',
                    url: $url,
                    async: false,
                    data: {
                        id: id
                    },
                    dataType: 'json',                    
                    success: function (returnData) {
                        if (returnData.status == 'ok') {
                            Swal.fire({
                                title: "Success!",
                                text: "Congrates! You will be redirect History.",
                                icon: "success"
                            })
                            reload_table();
                            setTimeout(function () {
                                window.location.href = BASEURL + 'history';  
                            }, 2500);
                        } 
                    }
                });
            } else { 
                t.dismiss === Swal.DismissReason.cancel && Swal.fire({
                    title: "Cancelled!",
                    text: "Rejected! You are not redirect History.",
                    icon: "error"
                })
            }
        })
}); 

$(document).on("click", ".refraction", function (event) 
{
    var id = $(this).attr('data-id');
    Swal.fire({        
        title: "Are you sure?",
        text: "You will not be able to revert this!",
        icon: "warning",
        showCancelButton: !0,
        confirmButtonText: "Yes",
        cancelButtonText: "No",
        confirmButtonClass: "btn btn-success mt-2",
        cancelButtonClass: "btn btn-danger ml-2 mt-2",
        buttonsStyling: !1
    }).then(
        function (t) {
            if (t.value) {
                var $url = BASEURL + 'patient-appointment/refraction/' + id;
                $.ajax({
                    type: 'POST',
                    url: $url,
                    async: false,
                    data: {
                        id: id
                    },
                    dataType: 'json',                    
                    success: function (returnData) {
                        if (returnData.status == 'ok') {
                            Swal.fire({
                                title: "Success!",
                                text: "Congrates! You will be redirect Refraction II.",
                                icon: "success"
                            })
                            reload_table();
                            setTimeout(function () {
                                window.location.href = BASEURL + 'refraction-ii';  
                            }, 2500);
                        } 
                    }
                });
            } else { 
                t.dismiss === Swal.DismissReason.cancel && Swal.fire({
                    title: "Cancelled!",
                    text: "Rejected! You are not redirect Refraction II.",
                    icon: "error"
                })
            }
        })
}); 