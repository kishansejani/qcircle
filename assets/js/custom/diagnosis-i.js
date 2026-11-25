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
            "url": BASEURL + 'diagnosis-i/ajax_list',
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
    $('[name="pa_d1_d_id"]').focus()
})

var save_method; 
function edit_data(id) 
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Update Diagnosis I');
    $('[name="pa_d1_d_id"]').focus();
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('.bs-example-modal-lg').modal('show');

    $.ajax({
        url: BASEURL + 'diagnosis-i/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="pa_id"]').val(data.pa_id);  
            $('[name="pa_d1_d_id"]').val(data.pa_d1_d_id);  
            $('[name="pa_d1_treatment"]').val(data.pa_d1_treatment); 


            // var pa_d1_treatment = $(this).val();
            if(data.pa_d1_treatment == "Yes")
            {
                $('.part_1').fadeIn(500);
                $('[name="pa_d1_p_id"]').val(data.pa_d1_p_id);  
                $('[name="pa_d1_p_rate"]').val(data.pa_d1_p_rate);  
                $('[name="pa_d1_p_qty"]').val(data.pa_d1_p_qty);  
                $('[name="pa_d1_p_amount"]').val(data.pa_d1_p_amount);  
                $('[name="pa_d1_p_freq"]').val(data.pa_d1_p_freq);  
                $('[name="pa_d1_p_day"]').val(data.pa_d1_p_day);  
                $('[name="pa_d1_p_pei"]').val(data.pa_d1_p_pei);
                $('[name="pa_d1_const_date_2"]').val(data.pa_d1_const_date_2);  
                $('[name="pa_d1_const_date_3"]').val(data.pa_d1_const_date_3); 
            }
            else
            { 
              $('#pa_d1_p_id').attr("required", false);
              $("#pa_d1_p_freq").val('').trigger('change');
              $('#pa_d1_p_freq').attr("required", false);
              $("#pa_d1_p_eye").val('').trigger('change');
              $('#pa_d1_p_eye').attr("required", false);
              $("#pa_d1_p_day").val('').trigger('change');
              $('#pa_d1_p_day').attr("required", false);
              $("#pa_d1_p_pei").val('').trigger('change');
              $('#pa_d1_p_pei').attr("required", false);
              $('#pa_d1_p_qty').attr("required", false);
              $('#pa_d1_p_rate').attr("required", false);
              $('#pa_d1_const_date_2').attr("required", false);
              $('#pa_d1_const_date_3').attr("required", false);
              $('#pa_d1_p_rate').val('');
              $('#pa_d1_p_qty').val('');
              $('#pa_d1_p_amount').val('');
              $('#pa_d1_const_date_2').val('');
              $('#pa_d1_const_date_3').val('');
            }

            if(data.pa_d1_p_pei == "Yes")
            {
              $('.eye_div').fadeIn(500);
              $('[name="pa_d1_p_eye"]').val(data.pa_d1_p_eye);
            }
            else
            { 
              $('.eye_div').fadeOut(500);
              $("#pa_d1_p_eye").val('').trigger('change');
              $('#pa_d1_p_eye').attr("required", false);
            }
     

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
        // $('#submit').attr('disabled', true);
        var url;
        if (save_method == 'add') {
            url = BASEURL + 'diagnosis-i/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'diagnosis-i/ajax_update';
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
        url: BASEURL + 'Diagnosis_I/get_details/',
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

$('#pa_d1_p_id').on('change',function()
{
    var pa_d1_p_id = $("#pa_d1_p_id").val();  
    $.ajax({
        url: BASEURL + 'pharmacy/get_data/' + pa_d1_p_id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="pa_d1_p_rate"]').val(data.p_ph_p_rate);  
            $('[name="pa_d1_p_gst"]').val(data.p_ph_p_gst);  

            var p_ph_p_qty = parseFloat($("#pa_d1_p_qty").val()); 
            var p_ph_p_amount = parseFloat($("#pa_d1_p_amount").val());
            if(isNaN(p_ph_p_qty)) { var p_ph_p_qty = 0; } 
            if(isNaN(p_ph_p_amount)) { var p_ph_p_amount = 0; } 

            var p_discount_val = parseFloat(p_ph_p_qty * data.p_ph_p_rate).toFixed(2); 
            $('[name="pa_d1_p_amount"]').val(p_discount_val);  
        } 
    });
});

$('#pa_d1_p_qty').keyup(function() 
{ 
    var p_ph_p_qty = parseFloat($(this).val());
    var p_ph_p_rate = parseFloat($("#pa_d1_p_rate").val()); 
    var p_ph_p_amount = parseFloat($("#pa_d1_p_amount").val()); 

    if(isNaN(p_ph_p_qty)) { var p_ph_p_qty = 0; }
    if(isNaN(p_ph_p_rate)) { var p_ph_p_rate = 0; } 
    if(isNaN(p_ph_p_amount)) { var p_ph_p_amount = 0; } 

    var p_amount_val = parseFloat(p_ph_p_qty * p_ph_p_rate).toFixed(2);
 
    $('[name="pa_d1_p_amount"]').val(p_amount_val); 
});

$('.eye_div').fadeOut(0);
$('#pa_d1_p_pei').on('change',function()
{
    var pa_d1_p_pei = $(this).val();
    if(pa_d1_p_pei == "Yes")
    {
      $('.eye_div').fadeIn(500);
      $("#pa_d1_p_eye").val('').trigger('change');
      $('#pa_d1_p_eye').attr("required", true);
    }
    else
    { 
      $('.eye_div').fadeOut(500);
      $("#pa_d1_p_eye").val('').trigger('change');
      $('#pa_d1_p_eye').attr("required", false);
    }
});


$('.part_1').fadeOut(0);
$('#pa_d1_treatment').on('change',function()
{
    var pa_d1_treatment = $(this).val();
    if(pa_d1_treatment == "Yes")
    {
      $('.part_1').fadeIn(500);
      // $("#pa_d1_p_id").val('').trigger('change');
      // $('#pa_d1_p_id').attr("required", true);
      $("#pa_d1_p_eye").val('').trigger('change');
      $('#pa_d1_p_eye').attr("required", true);
      $("#pa_d1_p_freq").val('').trigger('change');
      $('#pa_d1_p_freq').attr("required", true);
      $("#pa_d1_p_day").val('').trigger('change');
      $('#pa_d1_p_day').attr("required", true);
      $("#pa_d1_p_pei").val('').trigger('change');
      $('#pa_d1_p_pei').attr("required", true);
      $('#pa_d1_p_qty').attr("required", true);
      $('#pa_d1_p_rate').val('');
      $('#pa_d1_p_qty').val('');
      $('#pa_d1_p_amount').val('');
      $('#pa_d1_const_date_2').val('');
      $('#pa_d1_const_date_3').val('');
      $('#pa_d1_const_date_2').attr("required", true);
      $('#pa_d1_const_date_3').attr("required", true);
    }
    else
    { 
      $('.part_1').fadeOut(500);
      // $("#pa_d1_p_id").val('').trigger('change');
      $('#pa_d1_p_id').attr("required", false);
      $("#pa_d1_p_freq").val('').trigger('change');
      $('#pa_d1_p_freq').attr("required", false);
      $("#pa_d1_p_eye").val('').trigger('change');
      $('#pa_d1_p_eye').attr("required", false);
      $("#pa_d1_p_day").val('').trigger('change');
      $('#pa_d1_p_day').attr("required", false);
      $("#pa_d1_p_pei").val('').trigger('change');
      $('#pa_d1_p_pei').attr("required", false);
      $('#pa_d1_p_qty').attr("required", false);
      $('#pa_d1_p_rate').attr("required", false);
      $('#pa_d1_const_date_2').attr("required", false);
      $('#pa_d1_const_date_3').attr("required", false);
      $('#pa_d1_p_rate').val('');
      $('#pa_d1_p_qty').val('');
      $('#pa_d1_p_amount').val('');
      $('#pa_d1_const_date_2').val('');
      $('#pa_d1_const_date_3').val('');
    }
});

var today = new Date();
$('#pa_d1_const_date_2, #pa_d1_const_date_3').datepicker({
  format: 'dd M, yyyy',
  autoclose:true,
  startDate: "today",
  minDate: today
}).on('changeDate', function (ev) 
{
  $(this).datepicker('hide');
});

 

$(document).ready(function() {
    $("#pa_d1_const_date_2").datepicker({
            todayBtn:  1,
            format: "dd M, yyyy",
            startDate: 'today',
            autoclose: true,
    }).on('changeDate', function (selected) 
    {
        var minDate = new Date(selected.date.valueOf());
        $('#pa_d1_const_date_3').datepicker('setStartDate', minDate);
        if($('#pa_d1_const_date_3').val() != "" && ($("#pa_d1_const_date_3").datepicker("getDate") == null || Date.parse($("#pa_d1_const_date_3").datepicker("getDate"))< Date.parse($("#pa_d1_const_date_2").datepicker("getDate")))) 
        {
            var date = new Date($("#pa_d1_const_date_2").datepicker("getDate")).toLocaleDateString();          
            var dateParts = date.split("/");

            var day = dateParts[0];
            var monthIndex = parseInt(dateParts[1], 10) - 1; // Months are 0-indexed
            var year = dateParts[2];

            // 2. Define short month names
            var months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            var monthName = months[monthIndex];

            // 3. Combine into the target format: dd MM, yyyy
            var formattedDate = day + " " + monthName + ", " + year; 
            $("#pa_d1_const_date_3").val(formattedDate); 
        }
    });

    $("#pa_d1_const_date_3").datepicker({
        format: "dd M, yyyy",
        autoclose: true,
    })
});
 
 