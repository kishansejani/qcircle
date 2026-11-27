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
            "url": BASEURL + 'expense-i/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [-1],
            "orderable": false, //set not orderable            
        }, ],

        "fnInitComplete": function () 
        { 
            // Q9 - Expense I: Add - 7.
            if (typeof EXPENSE_I_ACCESS !== 'undefined' && EXPENSE_I_ACCESS.add)
            $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
        },

    });
});


function reload_table() 
{
    table.ajax.reload(null,false); //reload datatable ajax 
}

$('.modal').on('shown.bs.modal', function () {
    $('[name="em1_p_id"]').focus()
})

var save_method;
function add_data() 
{
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Add Expense I');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
    $('#em1_bill').attr('required', 'required');
    $("#em1_p_id").val('').trigger('change');
}

// Q9 - Expense I: Edit - 7 (Vertical ... Amount), 6 (Verification). Fields the user may not edit stay disabled.
function fill_options($select, list, valueKey, textKey, firstText, selected)
{
    $select.html('<option value="">' + firstText + '</option>');
    $(list).each(function ()
    {
        $select.append($('<option />').attr('value', this[valueKey]).text(this[textKey]));
    });
    $select.val(selected);
}

function edit_data(id)
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Edit Expense I');
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('#em1_bill').removeAttr('required');
    $.ajax({
        url: BASEURL + 'expense-i/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="em1_id"]').val(data.em1_id);
            $('#em1_p_id').val(data.em1_p_id);
            $('#em1_eh_id').val(data.em1_eh_id);
            fill_options($('#em1_esh_id'), data.sub_heads, 'esh_id', 'esh_name', 'Select Sub Head', data.em1_esh_id);
            fill_options($('#em1_sp_id'), data.products, 'p_id', 'p_name', 'Select Product', data.em1_sp_id);
            $('#em1_s_id').val(data.em1_s_id);
            $('#em1_p_mode').val(data.em1_p_mode);
            $('[name="em1_order"]').val(data.em1_order);
            $('[name="em1_qty"]').val(data.em1_qty);
            $('[name="em1_rate"]').val(data.em1_rate);
            $('[name="em1_gst"]').val(data.em1_gst);
            $('[name="em1_amount"]').val(data.em1_amount);
            $('[name="em1_exp_date"]').val(data.em1_exp_date);
            $('#em1_verification').val(data.em1_verification);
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
            url = BASEURL + 'expense-i/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'expense-i/ajax_update';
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
                    $("#l_substitute").val('').trigger('change');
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
                $('#submit').text('Save');
                alert((jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Error! Data not saved.');
            }
        });
        return false;
    }
});

 

function paid(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'expense-i/paid/' + id,
        data: "id=" + id,
        dataType: "json",
        success: function (result) {
            if (result.status == 'ok') 
            {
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
                var $url = BASEURL + 'expense-i/ajax_delete/' + id;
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

$('#em1_p_id').on('change',function() 
{
  em1_p_id = $("#em1_p_id").val(); 
  if(em1_p_id)
  {
      $.ajax(
      {
          type:'POST',
          url: CONTROLLER + '/getProduct', 
          data:'em1_p_id='+em1_p_id,
          success:function(data)
          {
            $('#em1_sp_id').html('<option value="">Select Product</option>'); 
            var dataObj = jQuery.parseJSON(data);
            if(dataObj)
            {
                $(dataObj).each(function()
                {
                    var option = $('<option />');
                    option.attr('value', this.p_id).text(this.p_name);           
                    $('#em1_sp_id').append(option); 
                });
            }
            else
            {
                $('#em1_sp_id').html('<option value="">Product Not Available</option>');
            }
 
            $('[name="em1_rate"]').val(0);
            $('[name="em1_gst"]').val(0);
            $('[name="em1_qty"]').val(0);
            $('[name="em1_amount"]').val(0);

          }
      });
  }
  else
  {
      $('#em1_sp_id').html('<option value="">Select Vertical First</option>'); 
  }  
}); 

$('#em1_eh_id').on('change',function() 
{
  em1_eh_id = $("#em1_eh_id").val(); 
  if(em1_eh_id)
  {
      $.ajax(
      {
          type:'POST',
          url: CONTROLLER + '/getSubHead', 
          data:'em1_eh_id='+em1_eh_id,
          success:function(data)
          {
            $('#em1_esh_id').html('<option value="">Select Sub Head</option>'); 
            var dataObj = jQuery.parseJSON(data);
            if(dataObj)
            {
                $(dataObj).each(function()
                {
                    var option = $('<option />');
                    option.attr('value', this.esh_id).text(this.esh_name);           
                    $('#em1_esh_id').append(option); 
                });
            }
            else
            {
                $('#em1_esh_id').html('<option value="">Sub Head Not Available</option>');
            }
          }
      });
  }
  else
  {
      $('#em1_esh_id').html('<option value="">Select Head First</option>'); 
  }  
}); 

$('#em1_sp_id').on('change',function()
{
    var em1_sp_id = $("#em1_sp_id").val();  
    $.ajax({
        url: BASEURL + 'expense-i/get_data/' + em1_sp_id,
        type: "GET",
        dataType: "JSON",
        success: function (data) { 
            $('[name="em1_rate"]').val(parseFloat(data.em1_rate).toFixed(2));  
            $('[name="em1_gst"]').val(data.em1_gst);  
            
            var em1_qty = parseFloat($("#em1_qty").val()); 
            var em1_amount = parseFloat($("#em1_amount").val());
            if(isNaN(em1_qty)) { var em1_qty = 0; } 
            if(isNaN(em1_amount)) { var em1_amount = 0; } 

            var p_discount_val = parseFloat(em1_qty * data.em1_rate).toFixed(2); 
            $('[name="em1_amount"]').val(p_discount_val);  
 
        } 
    });
});

$(document).on("click", ".view_details", function (event) 
{
    var data_id = $(this).attr('data-id');
    $.ajax({
        type: 'POST',
        url: BASEURL + 'expense-i/get_details/',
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

$('#em1_qty').keyup(function() 
{ 
    var em1_qty = parseFloat($(this).val());
    var em1_rate = parseFloat($("#em1_rate").val()); 
    var em1_amount = parseFloat($("#em1_amount").val()); 

    if(isNaN(em1_qty)) { var em1_qty = 0; }
    if(isNaN(em1_rate)) { var em1_rate = 0; } 
    if(isNaN(em1_amount)) { var em1_amount = 0; } 

    var p_discount_val = parseFloat(em1_qty * em1_rate).toFixed(2);
 
    $('[name="em1_amount"]').val(p_discount_val); 
});

var today = new Date();
$('#em1_exp_date').datepicker({
  // format: 'mm-dd-yyyy',
  autoclose:true,
  startDate: "today",
  minDate: today
}).on('changeDate', function (ev) 
{
  $(this).datepicker('hide');
});