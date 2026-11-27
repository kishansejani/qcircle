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
            "url": BASEURL + 'stakeholder/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [-1],
            "orderable": false, //set not orderable
        },
        {
            "targets": "no-sort",
            "orderable": false,
        },
            // { "className": "column_1", "targets": [ 0 ] },
            // { "className": "column_2", "targets": [ 1 ] },
            // { "className": "column_3", "targets": [ 2 ] },
            // { "className": "column_4", "targets": [ 3 ] },
            // { "className": "column_5", "targets": [ 4 ] },
            // { "className": "column_6", "targets": [ 5 ] },
            // { "className": "column_7", "targets": [ 6 ] },
            // { "className": "column_8", "targets": [ 7 ] },
            // { "className": "column_9", "targets": [ 8 ] },
            // { "className": "column_10", "targets": [ 9 ] },
            // { "className": "column_11", "targets": [ 10 ] },
            // { "className": "column_12", "targets": [ 11 ] },
            // { "className": "column_13", "targets": [ 12 ] }
        ],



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
    $('[name="s_name"]').focus()
})

var save_method;
function add_data() 
{
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Add Stakeholder');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
    $("#s_c_id").val('').trigger('change');
    $("#s_type").val('Employee').trigger('change'); 
}

function edit_data(id) 
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Edit Stakeholder');
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('.modal').modal('show');

    $.ajax({
        url: BASEURL + 'stakeholder/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="s_id"]').val(data.s_id);
            $('[name="s_name"]').val(data.s_name); 
            $('[name="s_mobile1"]').val(data.s_mobile1); 
            $('[name="s_mobile2"]').val(data.s_mobile2); 
            // $('[name="s_email"]').val(data.s_email); 
            // $('[name="s_salary"]').val(data.s_salary);  
            $('[name="s_dob"]').val(data.s_dob);  
            $('[name="s_type"]').val(data.s_type);  
            $('[name="s_address"]').val(data.s_address);  
            $('[name="s_pincode"]').val(data.s_pincode);  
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
            url = BASEURL + 'stakeholder/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'stakeholder/ajax_update';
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
                    $("#s_c_id").val('').trigger('change');
                    $("#s_type").val('Employee').trigger('change'); 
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
 
function category_deactive(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'stakeholder/category_deactive/' + id,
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

function category_active(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'stakeholder/category_active/' + id,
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

// Business II: Administrator only (Q1 - Stakeholder). Business I has no switch; the system sets it.
function business_II_set(id, value)
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'stakeholder/business_II_set',
        data: { id: id, value: value },
        dataType: "json",
        success: function (data) {
            reload_table();
        },
        error: function (jqXHR) {
            reload_table();
            var msg = (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Business II update failed.';
            alert(msg);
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
                var $url = BASEURL + 'stakeholder/ajax_delete/' + id;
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

$('.address_div').fadeOut(0);
$('.pincode_div').fadeOut(0);
$('#s_type').on('change',function()
{
    var s_type = $(this).val(); 
    if(s_type == "User")
    {
      $('.address_div').fadeIn(500);
      $('#s_address').attr("required", true);
      $('.pincode_div').fadeIn(500);
      $('#s_pincode').attr("required", true);
    }
    else
    {
      $('.address_div').fadeOut(500);
      $('#s_address').attr("required", false);
      $('.pincode_div').fadeOut(500);
      $('#s_pincode').attr("required", false);
    }
});  

$(document).on("click", ".view_details", function (event) 
{
    var data_id = $(this).attr('data-id');
    $.ajax({
        type: 'POST',
        url: BASEURL + 'stakeholder/get_details/',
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
 
// $(".switch2").change(function() {
//     if(this.checked) 
//     {
//         alert("Active");
//     }
//     else
//     {
//         alert("Inactive");
//     }
// });


// Designation of a stakeholder (Administrator only).
function designation_set(id, value)
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'stakeholder/designation_set',
        data: { id: id, value: value },
        dataType: "json",
        success: function () { reload_table(); },
        error: function (xhr) {
            alert((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Designation not changed.');
            reload_table();
        }
    });
}
