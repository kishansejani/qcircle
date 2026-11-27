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
            "url": BASEURL + 'diagnosis-test/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [-1, 3, 4, 5, 6],
            "orderable": false, //set not orderable            
        }, ],

        "fnInitComplete": function () 
        { 
            if ($('#data_info').data('can-add') == 1) // QA10 - Diagnostic Test: Add
            $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-md" onclick="add_data()">+ Add New</button>');
        },

    });
});


function reload_table() 
{
    table.ajax.reload(null,false); //reload datatable ajax 
} 

var save_method;  
// QA10 - Diagnostic Test: disabled fields are not sent and not validated (the server enforces the rules too).
function apply_editable(editable)
{
    $.each(editable, function (name, ok) {
        var el = $('#form [name="' + name + '"]');
        el.prop('disabled', !ok);
        if (!ok) { el.prop('required', false); }
    });
}

// Lock - Diagnostic Test: the Report can be uploaded only after the customer accepts (Accept = Yes).
// While it can be uploaded it is required, unless a report is already saved.
var dt_report_allowed = true, dt_report_saved = false;
function sync_dt_report()
{
    var ok = dt_report_allowed && $('#dt_accept').val() == 'Yes';
    if (!ok) { $('#dt_report').val(''); }
    $('#dt_report').prop('disabled', !ok).prop('required', ok && !dt_report_saved);
    $('.dt_report_hint').toggle(!ok && dt_report_allowed);
}
$(document).on('change', '#dt_accept', sync_dt_report);

function add_data()
{
    save_method = 'add';
    apply_editable({'pa_id': true, 'dt_test': true, 'dt_accept': true, 'dt_report[]': true});
    $('#pa_id, #dt_test, #dt_accept, #dt_report').prop('required', true);
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Diagnostic Test');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
    $('[name="pa_id"]').focus();
    $("#pa_id").val('').trigger('change');
    $("#dt_test").val('').trigger('change');
    dt_report_allowed = true; dt_report_saved = false; sync_dt_report();
}

function edit_data(id) 
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Diagnostic Test');
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('.diagnosis-test').modal('show');
    $('[name="dt_test"]').focus()

    $.ajax({
        url: BASEURL + 'diagnosis-test/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="dt_id"]').val(data.dt_id); 
            $('[name="pa_id"]').val(data.pa_id); 
            $('[name="dt_test"]').val(data.dt_test); 
            $('[name="dt_price"]').val(data.dt_price); 
            $('[name="dt_accept"]').val(data.dt_accept); 

            $('#pa_id, #dt_test, #dt_accept').prop('required', true);
            $('[name="get_dt_report"]').val(data.dt_report); 
 
            if(data.dt_report == "")
            {
                $("#dt_report").prop("required", true);

            }
            else
            {
                $('#dt_report').removeAttr("required");
            }

            apply_editable({'pa_id': false, 'dt_test': data.editable.dt_test, 'dt_accept': data.editable.dt_accept, 'dt_report[]': data.editable.dt_report});
            dt_report_allowed = !!data.editable.dt_report; dt_report_saved = (data.dt_report || '') !== ''; sync_dt_report();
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
            url = BASEURL + 'diagnosis-test/submit';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'diagnosis-test/submit';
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
 

$('#dt_test').on('change',function()
{
    var dt_test = $("#dt_test").val();  
    $.ajax({
        url: BASEURL + 'diagnosis-test/get_data/' + dt_test,
        type: "GET",
        dataType: "JSON",
        success: function (data) 
        {
            $('[name="dt_price"]').val(data.dt_price); 
            $('[name="dt_gst"]').val(data.dt_gst); 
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
                var $url = BASEURL + 'diagnosis-test/ajax_delete/' + id;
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
        url: BASEURL + 'diagnosis-test/get_details/',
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



 