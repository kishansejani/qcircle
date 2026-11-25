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
            "url": BASEURL + 'intraocular-pressure/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            // "targets": [-1],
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
    $('[name="pa_ip_ip1"]').focus()
})

var save_method;
function add_data() 
{
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Add Intraocular Pressure');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
}

function edit_data(id) 
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Edit Intraocular Pressure');
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('.modal').modal('show');

    $.ajax({
        url: BASEURL + 'intraocular-pressure/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="ip_id"]').val(data.ip_id); 
            $('[name="pa_ip_left"]').val(data.pa_ip_left); 
            $('[name="pa_ip_right"]').val(data.pa_ip_right); 
            $('[name="pa_ip_manual"]').val(data.pa_ip_manual); 
            $('[name="pa_ip_m_left"]').val(data.pa_ip_m_left); 
            $('[name="pa_ip_m_right"]').val(data.pa_ip_m_right); 

            if(data.pa_ip_manual == "Yes")
            {
              $('.manual_div').fadeIn(500);               
              $('#pa_ip_m_left').attr("required", true);               
              $('#pa_ip_m_right').attr("required", true);
              $('[name="pa_ip_m_left"]').val(data.pa_ip_m_left); 
                $('[name="pa_ip_m_right"]').val(data.pa_ip_m_right); 
              // $('#pa_ip_m_right').attr("data-parsley-greaterthan2", '#pa_ip_m_left');
            }
            else
            { 
              $('.manual_div').fadeOut(500);
              $("#pa_ip_m_left").val('').trigger('change');
              $('#pa_ip_m_left').attr("required", false);
              $("#pa_ip_m_right").val('').trigger('change');
              $('#pa_ip_m_right').attr("required", false);
              // $('#pa_ip_m_right').attr("data-parsley-greaterthan2", '');

            }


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
            url = BASEURL + 'intraocular-pressure/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'intraocular-pressure/ajax_update';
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
 



// window.Parsley.addValidator('greaterthan1', {
//   validateNumber: function(value, requirement) { 
//     var firstInputValue = parseFloat($(requirement).val()); 
//     return value > firstInputValue;
//   },
//   requirementType: 'string',
//   messages: {
//     en: 'Intraocular Pressure - Right is greater than Intraocular Pressure - Left.'
//   }
// });
// window.Parsley.addValidator('greaterthan2', {
//   validateNumber: function(value, requirement) { 
//     var firstInputValue = parseFloat($(requirement).val()); 
//     return value > firstInputValue;
//   },
//   requirementType: 'string',
//   messages: {
//     en: 'Intraocular Pressure - Manual - Right is greater than Intraocular Pressure - Manual - Left.'
//   }
// });
 

$('.manual_div').fadeOut(0);
$('#pa_ip_manual').on('change',function()
{
    var pa_ip_manual = $(this).val();
    if(pa_ip_manual == "Yes")
    {
      $('.manual_div').fadeIn(500);
      $("#pa_ip_m_left").val('').trigger('change');
      $('#pa_ip_m_left').attr("required", true);
      $("#pa_ip_m_right").val('').trigger('change');
      $('#pa_ip_m_right').attr("required", true);
      // $('#pa_ip_m_right').attr("data-parsley-greaterthan2", '#pa_ip_m_left');
    }
    else
    { 
      $('.manual_div').fadeOut(500);
      $("#pa_ip_m_left").val('').trigger('change');
      $('#pa_ip_m_left').attr("required", false);
      $("#pa_ip_m_right").val('').trigger('change');
      $('#pa_ip_m_right').attr("required", false);
      // $('#pa_ip_m_right').attr("data-parsley-greaterthan2", '');

    }
});

