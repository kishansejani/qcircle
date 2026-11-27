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
            "url": BASEURL + 'milk-quality/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": (typeof QUALITY_HAS_ACTION === 'undefined' || QUALITY_HAS_ACTION) ? [{
            "targets": [-1],
            "orderable": false, //set not orderable
        }, ] : [],

        "fnInitComplete": function ()
        {
            // Add: Producer only (QB3 - Milk - Quality).
            if (typeof QUALITY_CAN_ADD === 'undefined' || QUALITY_CAN_ADD) {
                $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
            }
        },

    });
});


function reload_table() 
{
    table.ajax.reload(null,false); //reload datatable ajax 
}

$('.modal').on('shown.bs.modal', function () {
    $('[name="mq_fat"]').focus()
})

var save_method;
function add_data() 
{
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $('[name="mq_id"]').val('');
    $(".modal-title").html('Add New');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
}

// Edit: employee 30 only (QB3 - Milk - Quality).
function edit_data(id)
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Edit');
    $('#submit').attr('disabled', false);
    $("#submit").html('Update');
    $.ajax({
        url: BASEURL + 'milk-quality/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="mq_id"]').val(data.mq_id);
            $('[name="mq_fat"]').val(data.mq_fat);
            $('[name="mq_taste"]').val(data.mq_taste);
            $('[name="mq_smell"]').val(data.mq_smell);
            $('[name="mq_colour"]').val(data.mq_colour);
            $('[name="mq_viscosity"]').val(data.mq_viscosity);
            $('[name="mq_clean"]').val(data.mq_clean);
            $('[name="mq_seal"]').val(data.mq_seal);
            $('.bs-example-modal-lg').modal('show');
        },
        error: function (jqXHR) {
            alert((jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Error! Get data from database.');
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
            url = BASEURL + 'milk-quality/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'milk-quality/ajax_update';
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
                // Refused by the server (e.g. a field is empty): keep the form open and show why.
                $('#submit').text(save_method == 'add' ? 'Save' : 'Update');
                $('#submit').attr('disabled', false);
                alert((jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Error! Data not saved.');
            }
        });
        return false;
    }
}); 
   
function mq_verification(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'milk-quality/mq_verification/' + id,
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
                var $url = BASEURL + 'milk-quality/ajax_delete/' + id;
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
 