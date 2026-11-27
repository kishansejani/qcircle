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
            "url": BASEURL + 'amount/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [2, 3, 4, 5, 6, 7, 10, 11,  12],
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
    $('[name="s_amount_1_cust"]').focus()
})

var save_method;
function add_data() 
{
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Add Data');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
    $('#s_id_edit').val('');
    $('#p_img').attr('disabled', false);
}

// QC1 - Profit, Edit: own record (Amount I [Customer], Date II); the Administrator also Amount I [Company], Amount II [Company], Company, Presentation.
function edit_data(id)
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $('#p_img').attr('disabled', false);
    $.ajax({
        url: BASEURL + 'amount/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('#s_id_edit').val(data.s_id);
            $('[name="s_amount_1_cust"]').val(data.s_amount_1_cust);
            $('[name="s_date_2"]').val(data.s_date_2);
            if (typeof data.s_amount_1_comp !== 'undefined') {
                $('[name="s_amount_1_comp"]').val(data.s_amount_1_comp);
                $('[name="s_amount_2_comp"]').val(data.s_amount_2_comp);
                $('#s_company_name').val(data.s_company_name).trigger('change');
            }
            $(".modal-title").html('Edit Data');
            $('#submit').attr('disabled', false);
            $("#submit").html('Update');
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
        // $('#submit').attr('disabled', true);
        var url;
        if (save_method == 'add') {
            url = BASEURL + 'amount/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'amount/ajax_update';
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
            error: function (jqXHR) {
                $('#submit').text('Save');
                alert((jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Error! Could not save.');
            },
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
  
$('#o_p_qty').keyup(function() 
{ 
    var o_p_qty = parseFloat($(this).val());
    var o_p_price = parseFloat($("#o_p_price").val()); 
    var o_p_amount = parseFloat($("#o_p_amount").val()); 

    if(isNaN(o_p_qty)) { var o_p_qty = 0; }
    if(isNaN(o_p_price)) { var o_p_price = 0; } 
    if(isNaN(o_p_amount)) { var o_p_amount = 0; } 

    var p_discount_val = parseFloat(o_p_qty * o_p_price).toFixed(2);
 
    $('[name="o_p_amount"]').val(p_discount_val); 
});

function o_p_accept(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'amount/o_p_accept/' + id,
        data: "id=" + id,
        dataType: "json",
        success: function (result) {
            if (result.status == 'ok') 
            {
                reload_table();
                $("#feedback-btn").trigger("click");
                $('[name="o_id"]').val(result.o_id);                  
            } 
            else 
            {
                alert('Status Update Fail');
            }
        }
    });
}  

$('#form1').submit(function (e) 
{
    if ($('#form1').parsley().isValid()) 
    {
        var url;
        url = BASEURL + 'amount/feedback';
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
                var $url = BASEURL + 'amount/ajax_delete/' + id;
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
 
$(".p_img_doc").click(function () {
     var p_img_doc = $("input[name='p_img_doc']:checked").val();
     if(p_img_doc == "Old")
     {
        $('#p_img').attr('disabled', true);
     }
     else
     {
        $('#p_img').attr('disabled', false);  
     }
});



var today = new Date();
$('#s_date_2').datepicker({
  // format: 'mm-dd-yyyy',
  autoclose:true,
  startDate: "today",
  minDate: today
}).on('changeDate', function (ev) 
{
  $(this).datepicker('hide');
});
 