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
            "url": BASEURL + 'system-verification/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [4, -1],
            "orderable": false, //set not orderable            
        }, ],

        "fnInitComplete": function () 
        { 
            $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
        },
        "createdRow": function( row, data, dataIndex)
        {
            if( data[5] ==  `No`){
                $('td', row).css('background-color', '#EE324D');
                $('td', row).css('color', '#ffffff');
                $('td i', row).css('color', '#ffffff');
            }
            else
            {
                $('td', row).css('background-color', '#ffffff');
            }
        }

    });
});


function reload_table() 
{
    table.ajax.reload(null,false); //reload datatable ajax 
}

var save_method;
function add_data() 
{
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
    $('[name="sv_id"]').val('');
}

// Q13 - System Verification: Edit - Administrator (Date I, Date II, Amount, Verification II; Credit is recalculated).
function edit_data(id)
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $('#submit').attr('disabled', false);
    $("#submit").html('Update');
    $.ajax({
        url: BASEURL + 'system-verification/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="sv_id"]').val(data.sv_id);
            $('[name="sv_date_1"]').val(data.sv_date_1);
            $('[name="sv_date_2"]').val(data.sv_date_2);
            $('[name="sv_credit_1"]').val(data.sv_credit_1);
            $('[name="sv_amount"]').val(data.sv_amount);
            $('#sv_verification').val(data.sv_verification);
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
            url = BASEURL + 'system-verification/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'system-verification/ajax_update';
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
            },
            error: function (jqXHR) {
                $('#submit').text('Save');
                $('#submit').attr('disabled', false);
                alert((jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Error! Data not saved.');
            }
        });
        return false;
    }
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
                var $url = BASEURL + 'system-verification/ajax_delete/' + id;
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
                    error: function (jqXHR) {
                        Swal.fire({
                            title: "Cancelled",
                            text: (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : "Record can't delete.",
                            icon: "error"
                        })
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


$('#sv_date_2').on('change',function()
{ 
    var sv_date_2 = $(this).val();
    var sv_date_1 = $("#sv_date_1").val(); 

    $.ajax({
        type: "POST",
        url: CONTROLLER + '/get_credit_data/',
        data: { "start_date": sv_date_1, "end_date": sv_date_2},
        dataType: "json",
        success: function (result) {
            if (result.status == 'ok') 
            {                
                $('[name="sv_credit_1"]').val(result.credit_amount);                  
            } 
            else 
            {
                alert('Status Update Fail');
            }
        }
    }); 
     
});