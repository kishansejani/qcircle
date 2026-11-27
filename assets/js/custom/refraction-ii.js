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
            "url": BASEURL + 'refraction-ii/ajax_list',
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
    $('[name="p_r2_leds"]').focus()
})

var save_method; 
function edit_data(id) 
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Update Refraction II');
    $('[name="p_r2_leds"]').focus();
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('.bs-example-modal-lg').modal('show');

    $.ajax({
        url: BASEURL + 'refraction-ii/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="pa_id"]').val(data.pa_id);  
            $('[name="p_r2_leds"]').val(data.p_r2_leds);  
            $('[name="p_r2_ledc"]').val(data.p_r2_ledc);  
            $('[name="p_r2_leda"]').val(data.p_r2_leda);  
            $('[name="p_r2_lens"]').val(data.p_r2_lens);  
            $('[name="p_r2_lenc"]').val(data.p_r2_lenc);  
            $('[name="p_r2_lena"]').val(data.p_r2_lena);  
            $('[name="p_r2_reds"]').val(data.p_r2_reds);  
            $('[name="p_r2_redc"]').val(data.p_r2_redc);  
            $('[name="p_r2_reda"]').val(data.p_r2_reda);  
            $('[name="p_r2_rens"]').val(data.p_r2_rens);  
            $('[name="p_r2_renc"]').val(data.p_r2_renc);  
            $('[name="p_r2_rena"]').val(data.p_r2_rena);      
            $('[name="p_r2_suggestion"]').val(data.p_r2_suggestion);      
            $('[name="p_r2_lea"]').val(data.p_r2_lea);      
            $('[name="p_r2_rea"]').val(data.p_r2_rea);      
            $('[name="p_r2_pd"]').val(data.p_r2_pd);  

            $('[name="p_r2_lbcvad"]').val(data.p_r2_lbcvad);    
            $('[name="p_r2_lbcvan"]').val(data.p_r2_lbcvan);    
            $('[name="p_r2_rbcvad"]').val(data.p_r2_rbcvad);    
            $('[name="p_r2_rbcvan"]').val(data.p_r2_rbcvan);        
            // QA7 - Refraction II: lock the fields this user may not change (the server enforces it too).
            apply_editable(data.editable);

            
            // $('[name="p_r2_bifocal"]').val(data.p_r2_bifocal);      
            // $('[name="p_r2_progressive"]').val(data.p_r2_progressive);      
            $("#btnSave").html('Update'); 
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert('Error! Get data from database.');
        }
    });
}

// QA7 - Refraction II: disabled fields are not sent and not validated.
// Lock - Refraction II: all data must be pinned, so every field this user may set is required.
function apply_editable(editable) 
{
    $.each(editable || {}, function (name, ok) {
        var el = $('#form [name="' + name + '"]');
        el.prop('disabled', !ok).prop('required', !!ok);
    });
}

$('#form').submit(function (e) 
{
    if ($('#form').parsley().isValid()) 
    {
        $('#submit').attr('disabled', true);
        var url;
        if (save_method == 'add') {
            url = BASEURL + 'refraction-ii/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'refraction-ii/ajax_update';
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
        url: BASEURL + 'refraction-ii/get_details/',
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

$(document).on("click", ".view_prescription", function (event) 
{
    var data_id = $(this).attr('data-id');
    $.ajax({
        type: 'POST',
        url: BASEURL + 'refraction-ii/get_prescription_details/',
        async: false,
        data: {id: data_id},
        dataType: 'json',
        beforeSend: function () {
            $('.dataTables_processing').css('visibility', 'visible');
        },
        success: function (returnData) {
            if (returnData.status == 'ok') 
            {
                $("#viewPrescriptionTitle").html(returnData.heading);
                $("#viewPrescription_div").html(returnData.html);
                $('#viewPrescription').openModal();
            }
        },
        error: function (xhr, textStatus, errorThrown) {
            toster_message('There was an unknown error that occurred. You will need to refresh the page to continue working.', '', 'error');
        },
        complete: function () {
            $('.dataTables_processing').css('visibility', 'hidden');
        }
    }); 
}) 

$('#p_r2_lea').on('change',function()
{
    var p_r2_lea = parseFloat($(this).val());
    var p_r2_leds = parseFloat($("#p_r2_leds").val()); 
    var p_r2_lens = parseFloat($("#p_r2_lens").val()); 

    if(isNaN(p_r2_lea)) { var p_r2_lea = 0; }
    if(isNaN(p_r2_leds)) { var p_r2_leds = 0; } 
    if(isNaN(p_r2_lens)) { var p_r2_lens = 0; } 

    var p_amount_val = parseFloat(p_r2_lea + p_r2_leds).toFixed(2);
 
    $('[name="p_r2_lens"]').val(p_amount_val);
}); 

$('#p_r2_leds').on('change',function()
{
    var p_r2_lea = parseFloat($("#p_r2_lea").val()); 
    var p_r2_leds = parseFloat($(this).val());
    var p_r2_lens = parseFloat($("#p_r2_lens").val()); 

    if(isNaN(p_r2_lea)) { var p_r2_lea = 0; }
    if(isNaN(p_r2_leds)) { var p_r2_leds = 0; } 
    if(isNaN(p_r2_lens)) { var p_r2_lens = 0; } 

    var p_amount_val = parseFloat(p_r2_lea + p_r2_leds).toFixed(2);
 
    $('[name="p_r2_lens"]').val(p_amount_val);
}); 

$('#p_r2_ledc').on('change',function()
{
    var p_r2_ledc = parseFloat($(this).val()); 
    $('[name="p_r2_lenc"]').val(p_r2_ledc);
}); 

$('#p_r2_leda').on('change',function()
{
    var p_r2_leda = parseFloat($(this).val()); 
    $('[name="p_r2_lena"]').val(p_r2_leda);
}); 


$('#p_r2_rea').on('change',function()
{
    var p_r2_rea = parseFloat($(this).val());
    var p_r2_reds = parseFloat($("#p_r2_reds").val()); 
    var p_r2_rens = parseFloat($("#p_r2_rens").val()); 

    if(isNaN(p_r2_rea)) { var p_r2_rea = 0; }
    if(isNaN(p_r2_reds)) { var p_r2_reds = 0; } 
    if(isNaN(p_r2_rens)) { var p_r2_rens = 0; } 

    var p_amount_val = parseFloat(p_r2_rea + p_r2_reds).toFixed(2);
 
    $('[name="p_r2_rens"]').val(p_amount_val);
}); 

$('#p_r2_reds').on('change',function()
{
    var p_r2_rea = parseFloat($("#p_r2_rea").val()); 
    var p_r2_reds = parseFloat($(this).val());
    var p_r2_rens = parseFloat($("#p_r2_rens").val()); 

    if(isNaN(p_r2_rea)) { var p_r2_rea = 0; }
    if(isNaN(p_r2_reds)) { var p_r2_reds = 0; } 
    if(isNaN(p_r2_rens)) { var p_r2_rens = 0; } 

    var p_amount_val = parseFloat(p_r2_rea + p_r2_reds).toFixed(2);
 
    $('[name="p_r2_rens"]').val(p_amount_val);
}); 

$('#p_r2_redc').on('change',function()
{
    var p_r2_redc = parseFloat($(this).val()); 
    $('[name="p_r2_renc"]').val(p_r2_redc);
}); 

$('#p_r2_reda').on('change',function()
{
    var p_r2_reda = parseFloat($(this).val()); 
    $('[name="p_r2_rena"]').val(p_r2_reda);
}); 

