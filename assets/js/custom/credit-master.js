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
            "url": BASEURL + 'credit-master/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [-1],
            "orderable": false, //set not orderable            
        }, ],

        "fnInitComplete": function () 
        { 
            $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-md" onclick="add_data()">+ Add New</button>');
        },

    });
});


function reload_table() 
{
    table.ajax.reload(null,false); //reload datatable ajax 
}

$('.modal').on('shown.bs.modal', function () {
    $('[name="t_name"]').focus()
})

var save_method;
function add_data() 
{
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Add Credit');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
    $("#cm_p_id").val('').trigger('change');
}

function edit_data(id) 
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Edit Credit');
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('.modal').modal('show');

    $.ajax({
        url: BASEURL + 'credit-master/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="cm_id"]').val(data.cm_id);
            $('#cm_p_id').val(data.cm_p_id).trigger('change');
            $('[name="cm_amount"]').val(data.cm_amount);
            $('#cm_p_mode').val(data.cm_p_mode).trigger('change');
        },
        error: function (jqXHR, textStatus, errorThrown) {
            $('.modal').modal('hide');
            alert((jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Error! Get data from database.');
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
            url = BASEURL + 'credit-master/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'credit-master/ajax_update';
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
                    $("#cm_p_id").val('').trigger('change');
                    setTimeout(function () {
                        $(".alert-success").fadeOut(500);
                    }, 10000);
                } else {
                    $('.modal').modal('hide');
                    $('#form').parsley().reset();
                    $('#form')[0].reset();
                    $('#submit').text('Save');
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
        return false;
    }
});

function verified_yes(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'credit-master/verified_yes/' + id,
        data: "id=" + id,
        dataType: "json",
        success: function (data) {
            if (data == 'sucess') {
                reload_table();
            } else {
                alert('Status Update Fail');
            }
        },
        error: function (jqXHR) {
            // Refused by the server (e.g. Verification is possible only after Credit).
            alert((jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Status Update Fail');
            reload_table();
        }
    });
} 
function credit_by(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'credit-master/credit_by/' + id,
        data: "id=" + id,
        dataType: "json",
        success: function (data) {
            if (data == 'sucess') {
                reload_table();
            } else {
                alert('Status Update Fail');
            }
        },
        error: function (jqXHR) {
            // Refused by the server (e.g. Credit is possible only after step 1 is filled).
            alert((jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Status Update Fail');
            reload_table();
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
                var $url = BASEURL + 'credit-master/ajax_delete/' + id;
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
                                text: returnData.message ? returnData.message : "Record can't delete, Because they are used in " + tbl_name + ".",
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
 