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
            "url": BASEURL + 'optical-lens/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [-1],
            "orderable": false, //set not orderable            
        }, ],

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
    $('[name="p_ol_p_id"]').focus()
})

var save_method; 
function edit_data(id) 
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Update Optical Lens');
    $('#presentation').attr('disabled', true).prop('required', false); // back to "Old" after the reset
    $('[name="p_ol_p_id"]').focus();
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('.bs-example-modal-lg').modal('show');

    $.ajax({
        url: BASEURL + 'optical-lens/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="pa_id"]').val(data.pa_id);  
            // $('[name="p_ol_contact_i"]').val(data.p_ol_contact_i);  
            $('[name="p_ol_p_id"]').val(data.p_ol_p_id);  
            $('[name="p_ol_p_rate"]').val(data.p_ol_p_rate);  
            $('[name="p_ol_p_gst"]').val(data.p_ol_p_gst);  
            $('[name="p_ol_p_qty"]').val(data.p_ol_p_qty);  
            $('[name="p_ol_p_amount"]').val(data.p_ol_p_amount);  
            $('[name="p_ol_lens_manu"]').val(data.p_ol_lens_manu);  
            $('[name="p_ol_lens_kind"]').val(data.p_ol_lens_kind);    
            $('[name="get_p_ol_p_pn"]').val(data.get_p_ol_p_pn);
            // QA13 - Optical Lens: only the fields this user may change are open (the server checks again).
            var access = data.access || {};
            $('#p_ol_p_id, #p_ol_lens_manu, #p_ol_lens_kind').prop('disabled', !access.product).prop('required', !!access.product);
            $('#p_ol_p_qty').prop('readonly', !access.qty).prop('required', !!access.qty); // Lock: all data must be pinned
            $('#presentation_div').toggle(!!access.presentation);
            $("#btnSave").html('Update');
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
            url = BASEURL + 'optical-lens/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'optical-lens/ajax_update';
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
 
$(document).on("click", ".view_details", function (event) 
{
    var data_id = $(this).attr('data-id');
    $.ajax({
        type: 'POST',
        url: BASEURL + 'optical-lens/get_details/',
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

$('#p_ol_p_id').on('change',function()
{
    var p_ol_p_id = $("#p_ol_p_id").val();  
    $.ajax({
        url: BASEURL + 'optical-lens/get_data/' + p_ol_p_id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="p_ol_p_rate"]').val(data.p_ol_p_rate);
            $('[name="p_ol_p_gst"]').val(data.p_ol_p_gst);

            var p_ol_p_qty = parseFloat($("#p_ol_p_qty").val()); 
            var p_ol_p_amount = parseFloat($("#p_ol_p_amount").val());
            if(isNaN(p_ol_p_qty)) { var p_ol_p_qty = 0; } 
            if(isNaN(p_ol_p_amount)) { var p_ol_p_amount = 0; } 

            var p_discount_val = parseFloat(p_ol_p_qty * data.p_ol_p_rate).toFixed(2); 
            $('[name="p_ol_p_amount"]').val(p_discount_val); 
        } 
    });
}); 

$('#p_ol_p_qty').keyup(function() 
{ 
    var p_ol_p_qty = parseFloat($(this).val());
    var p_ol_p_rate = parseFloat($("#p_ol_p_rate").val()); 
    var p_ol_p_amount = parseFloat($("#p_ol_p_amount").val()); 

    if(isNaN(p_ol_p_qty)) { var p_ol_p_qty = 0; }
    if(isNaN(p_ol_p_rate)) { var p_ol_p_rate = 0; } 
    if(isNaN(p_ol_p_amount)) { var p_ol_p_amount = 0; } 

    var p_amount_val = parseFloat(p_ol_p_qty * p_ol_p_rate).toFixed(2);
 
    $('[name="p_ol_p_amount"]').val(p_amount_val); 
});

$(".p_img_doc").click(function () {
     var p_img_doc = $("input[name='p_img_doc']:checked").val();
     if(p_img_doc == "Old")
     {
        $('#presentation').attr('disabled', true).prop('required', false);
     }
     else
     {
        $('#presentation').attr('disabled', false).prop('required', $('#get_p_ol_p_pn').val() == ''); // Lock: a new document must be chosen when none is saved
     }
});