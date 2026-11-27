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
            "url": BASEURL + 'expense-ii/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [-1],
            "orderable": false, //set not orderable            
        }, ],

        "fnInitComplete": function () 
        { 
            // Q10 - Expense II: Add - 7.
            if (typeof EXPENSE_II_ACCESS !== 'undefined' && EXPENSE_II_ACCESS.add)
            $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
        },

    });
});


function reload_table() 
{
    table.ajax.reload(null,false); //reload datatable ajax 
}

$('.modal').on('shown.bs.modal', function () {
    $('[name="em2_p_id"]').focus()
})

var save_method;
function add_data() 
{
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Add Expense II');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');
    $('#em2_bill').attr('required', 'required');
    $("#em2_p_id").val('').trigger('change');
}

// Q10 - Expense II: Edit - 7 (Vertical ... Amount), 6 (Verification). Fields the user may not edit stay disabled.
function edit_data(id)
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Edit Expense II');
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('#em2_bill').removeAttr('required');
    $.ajax({
        url: BASEURL + 'expense-ii/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="em2_id"]').val(data.em2_id);
            $('#em2_p_id').val(data.em2_p_id);
            $('#em2_eh_id').val(data.em2_eh_id);
            $('#em2_esh_id').html('<option value="">Select Sub Head</option>');
            $(data.sub_heads).each(function ()
            {
                $('#em2_esh_id').append($('<option />').attr('value', this.esh_id).text(this.esh_name));
            });
            $('#em2_esh_id').val(data.em2_esh_id);
            $('#em2_s_id').val(data.em2_s_id);
            $('#em2_p_mode').val(data.em2_p_mode);
            $('[name="em2_amount"]').val(data.em2_amount);
            $('#em2_verification').val(data.em2_verification);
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
            url = BASEURL + 'expense-ii/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'expense-ii/ajax_update';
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
        url: BASEURL + 'expense-ii/paid/' + id,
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
                var $url = BASEURL + 'expense-ii/ajax_delete/' + id;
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
 

$('#em2_eh_id').on('change',function() 
{
  em2_eh_id = $("#em2_eh_id").val(); 
  if(em2_eh_id)
  {
      $.ajax(
      {
          type:'POST',
          url: CONTROLLER + '/getSubHead', 
          data:'em2_eh_id='+em2_eh_id,
          success:function(data)
          {
            $('#em2_esh_id').html('<option value="">Select Sub Head</option>'); 
            var dataObj = jQuery.parseJSON(data);
            if(dataObj)
            {
                $(dataObj).each(function()
                {
                    var option = $('<option />');
                    option.attr('value', this.esh_id).text(this.esh_name);           
                    $('#em2_esh_id').append(option); 
                });
            }
            else
            {
                $('#em2_esh_id').html('<option value="">Sub Head Not Available</option>');
            }
          }
      });
  }
  else
  {
      $('#em2_esh_id').html('<option value="">Select Head First</option>'); 
  }  
}); 
 

var today = new Date();
$('#em2_exp_date').datepicker({
  // format: 'mm-dd-yyyy',
  autoclose:true,
  startDate: "today",
  minDate: today
}).on('changeDate', function (ev) 
{
  $(this).datepicker('hide');
});