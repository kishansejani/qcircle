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
            "url": BASEURL + 'blood-test/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [-1, 3, 4, 5, 6],
            "orderable": false, //set not orderable            
        }, ],

        "fnInitComplete": function () 
        { 
            if ($('#data_info').data('can-add') == 1) // QA11 - Blood Collection: Add
            $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-md" onclick="add_data()">+ Add New</button>');
        },

    });
});


function reload_table() 
{
    table.ajax.reload(null,false); //reload datatable ajax 
} 

var save_method;  
// QA11 - Blood Collection: disabled fields are not sent and not validated (the server enforces the rules too).
function apply_editable(editable)
{
    $.each(editable, function (name, ok) {
        var el = $('#form [name="' + name + '"]');
        el.prop('disabled', !ok);
        if (!ok) { el.prop('required', false); }
    });
}

// Lock - Blood Collection: the Report can be uploaded only after the customer accepts (Accept = Yes).
// While it can be uploaded it is required, unless a report is already saved.
var bt_report_allowed = true, bt_report_saved = false;
function sync_bt_report()
{
    var ok = bt_report_allowed && $('#bt_accept').val() == 'Yes';
    if (!ok) { $('#bt_report').val(''); }
    $('#bt_report').prop('disabled', !ok).prop('required', ok && !bt_report_saved);
    $('.bt_report_hint').toggle(!ok && bt_report_allowed);
}
$(document).on('change', '#bt_accept', sync_bt_report);

function add_data()
{
    save_method = 'add';
    apply_editable({'pa_id': true, 'bt_test': true, 'bt_accept': true, 'bt_report[]': true});
    $('#pa_id, #bt_test, #bt_accept, #bt_report').prop('required', true);
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Blood Test');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
    $('[name="pa_id"]').focus();
    $("#pa_id").val('').trigger('change');
    $("#bt_test").val('');
    bt_report_allowed = true; bt_report_saved = false; sync_bt_report();
}

function edit_data(id) 
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Blood Test');
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('.blood-test').modal('show');
    $('[name="bt_test"]').focus()

    $.ajax({
        url: BASEURL + 'blood-test/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="bt_id"]').val(data.bt_id); 
            $('[name="pa_id"]').val(data.pa_id); 
            $('[name="bt_test"]').val(data.bt_test); 
            $('[name="bt_price"]').val(data.bt_price); 
            $('[name="bt_accept"]').val(data.bt_accept); 

            $('#pa_id, #bt_test, #bt_accept').prop('required', true);
            $('[name="get_bt_report"]').val(data.bt_report); 
 
            if(data.bt_report == "")
            {
                $("#bt_report").prop("required", true);

            }
            else
            {
                $('#bt_report').removeAttr("required");
            }

            apply_editable({'pa_id': false, 'bt_test': data.editable.bt_test, 'bt_accept': data.editable.bt_accept, 'bt_report[]': data.editable.bt_report});
            bt_report_allowed = !!data.editable.bt_report; bt_report_saved = (data.bt_report || '') !== ''; sync_bt_report();
            $("#btnSave").html('Update');
            $('#modal').modal('show');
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
            url = BASEURL + 'blood-test/submit';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'blood-test/submit';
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
                    if (result.heading == 'Add' && result.bt_accept == "Yes") 
                    {
                        $("#feedback-btn").trigger("click");
                        $('[name="bt_id"]').val(result.bt_id);
                    }                    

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

$('#form1').submit(function (e)
{
    // Lock - Blood Collection: all data must be pinned - the feedback rating is required.
    if ($.trim($('#bt_feedback').val()) === '') {
        e.preventDefault();
        alert('Please give your feedback.');
        return false;
    }
    if ($('#form1').parsley().isValid())
    {
        // $('#submit').attr('disabled', true);
        var url;
        url = BASEURL + 'blood-test/feedback';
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

 

$('#bt_test').on('change',function()
{
    var bt_test = $("#bt_test").val();  
    $.ajax({
        url: BASEURL + 'blood-test/get_data/' + bt_test,
        type: "GET",
        dataType: "JSON",
        success: function (data) 
        {
            $('[name="bt_price"]').val(data.bt_price); 
            $('[name="bt_gst"]').val(data.bt_gst); 
        } 
    });
});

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
                var $url = BASEURL + 'blood-test/ajax_delete/' + id;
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
                            var tbl_name = returnData.tbl_name;
                            Swal.fire({
                                title: "Cancelled",
                                text: "Record can't delete, Because they are used in " + tbl_name + ".",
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
    var data_userid = $(this).attr('data-userid');
    $.ajax({
        type: 'POST',
        url: BASEURL + 'blood-test/get_details/',
        async: false,
        // data: {id: data_id, pa_id : data_pa_id, userid : data_userid},
        data: {userid : data_userid},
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



 