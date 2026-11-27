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
            "url": BASEURL + 'preference/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [-1],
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
    $('[name="t_l_id"]').focus()
})

var save_method;
function add_data() 
{
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Add Stay Details');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
    $("#t_l_id").val('').trigger('change');
    $('#t_id_edit').val('');
    $('#p_img').attr('disabled', false);
    travel_has_present = false;
    travel_lock();
} 

// QD1 - Preference, Edit: own record (Location, Date I, Date II, Flight, Drive, Car, Stay, Personnel); the Administrator also Amount, Presentation.
function edit_data(id)
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $('#p_img').attr('disabled', false);
    travel_has_present = false;
    $.ajax({
        url: BASEURL + 'preference/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('#t_id_edit').val(data.t_id);
            $('#t_l_id').val(data.t_l_id).trigger('change');
            $('[name="t_date_1"]').val(data.t_date_1);
            $('[name="t_date_2"]').val(data.t_date_2);
            $('#t_f_id').val(data.t_f_id).trigger('change');
            $('#t_d_id').val(data.t_d_id).trigger('change');
            $('#t_c_id').val(data.t_c_id).trigger('change');
            $('#t_s_id').val(data.t_s_id).trigger('change');
            $('#t_personnel').val(data.t_personnel).trigger('change');
            if (typeof data.t_amount !== 'undefined') {
                $('[name="t_amount"]').val(data.t_amount);
                $('#t_accept').val(data.t_accept).trigger('change');
            }
            travel_has_present = !!data.t_has_present;
            travel_lock();
            $(".modal-title").html('Edit Preference');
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
            url = BASEURL + 'preference/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'preference/ajax_update';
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
                var $url = BASEURL + 'preference/ajax_delete/' + id;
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
        url: BASEURL + 'preference/get_details/',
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
        $('#p_img').attr('disabled', true);
     }
     else
     {
        $('#p_img').attr('disabled', false);  
     }
});

var today = new Date();
$('#t_date_1, #t_date_2').datepicker({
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
        url = BASEURL + 'preference/ajax_update';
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

// Lock (Application - Lock): Amount / Presentation open only when Location, Date I, Date II, Flight, Drive, Car, Stay, Personnel
// are filled; Accept opens only after the Amount is given. (Amount / Presentation / Accept exist only on the Administrator's form.)
var travel_has_present = false;
function travel_lock()
{
    if (!$('#t_amount').length) return;
    var filled = true;
    $.each(['t_l_id', 't_date_1', 't_date_2', 't_f_id', 't_d_id', 't_c_id', 't_s_id', 't_personnel'], function (i, name) {
        if ($.trim($('#form [name="' + name + '"]').val() || '') === '') filled = false;
    });
    $('#t_amount, .p_img_doc').prop('disabled', !filled);
    var old_doc = $("input[name='p_img_doc']:checked").val() == "Old";
    $('#p_img').prop('disabled', !filled || old_doc);
    // Presentation is required unless one is already stored or the old document is chosen.
    $('#p_img').prop('required', filled && !old_doc && !travel_has_present);
    var amount_given = filled && $.trim($('#t_amount').val()) !== '';
    $('#t_accept').prop('disabled', !amount_given);
}
$(document).on('change keyup changeDate', '#form select, #form input', function () {
    travel_lock();
});
