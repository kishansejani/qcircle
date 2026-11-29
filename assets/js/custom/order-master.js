$(".alert-dismissible").fadeOut(0);
var table;

function reload_table() 
{
    table.ajax.reload(null,false); //reload datatable ajax 
}
$(document).ready(function () 
{ 
    var search_list = function(){
    return {
        init:function(){
           $("#data_info").DataTable({
                 "aoColumns": [
                            {"mData": "hash"},
                            {"mData": "name"},
                            {"mData": "identification"},
                            {"mData": "product"},
                            {"mData": "quantity"},
                            {"mData": "rate"},
                            {"mData": "amount"},
                            {"mData": "subscribe"},
                            {"mData": "accept"}
                ].concat((typeof ORDER_SHOW_FEEDBACK === 'undefined' || ORDER_SHOW_FEEDBACK) ? [{"mData": "feedback"}] : []).concat([
                            {"mData": "action"}
                ]),
                "bLengthChange": true,
                "iDisplayLength": 10,
                "bDestroy": true,
                "aaSorting": [],
                "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
                "bProcessing": true,
                "bServerSide": true,
                "sServerMethod": "POST",
                "sAjaxSource": BASEURL + 'Order_Master/datatable_list_filterlist',
                "fnServerData": function ( sSource, aoData, fnCallback ) {                             
                    aoData.push( { "name": "from_date", "value": $("#from_date").val() } );
                    aoData.push( { "name": "to_date", "value": $("#to_date").val() } );                             
                    $.ajax( {
                        "dataType": 'json', 
                        "type": "POST", 
                        "url": sSource, 
                        "data": aoData, 
                        "success": fnCallback
                    } );
                },
                "columnDefs": [{
                    "targets": [-1],
                    "orderable": false, //set not orderable            
                }, ],
                "fnInitComplete": function () 
                { 
                    $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
                },
                
            });
        }  
    } 
}(); 

    $(document).on('click', '#filter-search', function() {             
        search_list.init();
    });

    $(document).on('click', '#reset-data', function() {             
        search_list.init();
        $('#from_date').val(''); 
        $('#to_date').val(''); 
    });

    table = $('#data_info').DataTable({
        retrieve: true,
        columnDefs: [],
        "processing": false,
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
            "url": BASEURL + 'order-master/ajax_list',
            "type": "POST"
        },

        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [-1],
            "orderable": false, //set not orderable            
        }, ],

        "fnInitComplete": function () 
        { 
            $(".dataTables_wrapper .dataTables_filter").append(' <button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
        },

    });


    function reload_table()
{
    table.ajax.reload(null,false); //reload datatable ajax 
}

});




$('.modal').on('shown.bs.modal', function () {
    $('[name="o_p_id"]').focus()
})

var save_method;
function add_data() 
{
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Place Order');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
    $("#o_p_id").val('').trigger('change');
    $('#form [name="o_id"]').val('');
}

// Edit Product / Quantity / Subscribe: own order (Administrator any) (QB1 - Order).
function edit_data(id)
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Edit Order');
    $('#submit').attr('disabled', false);
    $("#submit").html('Update');
    $.ajax({
        url: BASEURL + 'order-master/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('#form [name="o_id"]').val(data.o_id);
            $('#o_p_qty').val(data.o_p_qty);
            $('#o_p_subscribe').val(data.o_p_subscribe);
            $('#o_p_id').val(data.o_p_id).trigger('change');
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
            url = BASEURL + 'order-master/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'Order_Master/ajax_update_order';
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
                    $("#o_p_id").val('').trigger('change');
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
                $('#submit').text('Save');
                $('#submit').attr('disabled', false);
                alert((jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Error! Data not saved.');
            }
        });
        return false;
    }
}); 
 
$('#o_p_id').on('change',function()
{
    var o_p_id = $("#o_p_id").val();  
    $.ajax({
        url: BASEURL + 'order-master/get_data/' + o_p_id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="o_p_unit"]').val(data.p_unit);
            $('[name="o_p_price"]').val(data.p_price);  
            $('[name="o_p_gst"]').val(data.p_gst);  
            $('#o_p_available').text(data.available !== undefined ? 'Available: ' + data.available : ''); // Lock: available quantity
            
            var o_p_qty = parseFloat($("#o_p_qty").val()); 
            var o_p_amount = parseFloat($("#o_p_amount").val());
            if(isNaN(o_p_qty)) { var o_p_qty = 0; } 
            if(isNaN(o_p_amount)) { var o_p_amount = 0; } 

            var p_discount_val = parseFloat(o_p_qty * data.p_price).toFixed(2); 
            $('[name="o_p_amount"]').val(p_discount_val);  
 
        } 
    });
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

function o_p_accept_yes(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'order-master/o_p_accept/' + id,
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
        // $('#submit').attr('disabled', true);
        var url;
        // Lock: all data must be pinned - the rating (a hidden input parsley skips) is required.
        if ($.trim($('#form1 [name="o_p_feedback"]').val()) === '') {
            e.preventDefault();
            alert('Please give a rating before saving the feedback.');
            return false;
        }
        url = BASEURL + 'order-master/ajax_update';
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
                    // $('[name="o_p_feedback"]').val('5');  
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
                    // $('[name="o_p_feedback"]').val('5');  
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
            },
            error: function (jqXHR) {
                // Refused by the server (e.g. a field is empty): keep the form open and show why.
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
                var $url = BASEURL + 'order-master/ajax_delete/' + id;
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
 

$('#export_excel').fadeOut(0);
$('#ajax_cust_loading1').fadeOut(0);
// $('#report_form').submit(function (e) 
// {
//     if ($('#report_form').parsley().isValid()) 
//     {
//         url = BASEURL + 'order-master/report-data'; 
//         e.preventDefault();
//         $.ajax({
//             url: url,
//             type: "POST",
//             data: new FormData(this),
//             processData: false,
//             contentType: false,
//             cache: false,
//             // async: false,
//             dataType: "JSON",
//             beforeSend: function()
//             { 
//                 $('#btn_submit').attr('disabled', true);
//                 $('#ajax_cust_loading1').fadeIn(100);
//             },
//             complete: function()
//             { 
//                 $('#btn_submit').attr('disabled', false);
//                 $('#ajax_cust_loading1').fadeOut(500);
//             },      
//             success: function (result) 
//             {
//                 if(result.status == "ok")
//                 {
//                     $("#preview_data").html(result.html);
//                     if(result.id > 0)
//                     {
//                         $('#export_excel').fadeIn(1000);
//                     }
//                     else
//                     {
//                         $('#export_excel').fadeOut(1000);
//                     } 
//                 }
//             }
//         });
//         return false;
//     }
// });
 
// function reset_data()
// {
//     $('#report_form').parsley().reset();
//     $('#report_form')[0].reset();
//     $("#preview_data").html(''); 
//     $('#export_excel').fadeOut(0);  
    
// }

// $(function () 
// {
//     $("#export_excel").click(function () 
//     { 
//         var from_date = $("#from_date").val(); 
//         var to_date = $("#to_date").val(); 

//         $("#get_report_data").table2excel(
//         {
//             filename: from_date + " to " + to_date + "-Dentist's Account Statement" 
//         });
//     });
// });
