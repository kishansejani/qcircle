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
            "url": BASEURL + 'diagnosis-ii/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [3, -1], // Notes and (Administrator) Delete
            "orderable": false, //set not orderable            
        }, ],

        "fnInitComplete": function () 
        { 
            // $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
        },

    });
});

 $('.summernote').summernote({
    height: 100,
    toolbar: [
        ['style', ['bold', 'italic', 'underline']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['insert', ['link', 'picture']],
        ['view', ['codeview']]
    ],
    disableDragAndDrop: true,
    shortcuts: false   
});


function reload_table() 
{
    table.ajax.reload(null,false); //reload datatable ajax 
}

$('.modal').on('shown.bs.modal', function () {
    $('[name="d_name"]').focus()
})

var save_method;
function edit_data(id) 
{
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Update Diagnosis II');
    $('[name="pa_d2_details"]').focus();
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('.bs-example-modal-lg').modal('show');

    $.ajax({
        url: BASEURL + 'diagnosis-ii/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="pa_id"]').val(data.pa_id);  
            $('#pa_d2_details').summernote('code', data.pa_d2_details); 
            $("#btnSave").html('Update'); 
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert('Error! Get data from database.');
        }
    });
}  

$('#form').submit(function (e)
{
    // Lock - Diagnosis II: all data must be pinned - the Note is required.
    if ($('#pa_d2_details').summernote('isEmpty') || $.trim($('<div>').html($('#pa_d2_details').summernote('code')).text()) === '')
    {
        e.preventDefault();
        alert('Please write the Note before saving.');
        return false;
    }
    if ($('#form').parsley().isValid())
    {
        $('#submit').attr('disabled', true);
        var url;
        if (save_method == 'add') {
            url = BASEURL + 'diagnosis-ii/ajax_add';
            $('#submit').text('Saving...');
        } else {
            url = BASEURL + 'diagnosis-ii/ajax_update';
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
  
// QA9 - Diagnosis II: Delete (Administrator) clears the Note.
$(document).on("click", ".delete_btn", function (event) 
{
    var id = $(this).attr('data-id');
    Swal.fire({
        title: "Are you sure?",
        text: "The Diagnosis II note will be removed.",
        icon: "warning",
        showCancelButton: !0,
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "No, Cancel!",
        confirmButtonClass: "btn btn-success mt-2",
        cancelButtonClass: "btn btn-danger ml-2 mt-2",
        buttonsStyling: !1
    }).then(function (t) {
        if (t.value) {
            $.ajax({
                type: 'POST',
                url: BASEURL + 'diagnosis-ii/ajax_delete/' + id,
                data: {id: id},
                dataType: 'json',
                success: function (returnData) {
                    Swal.fire({title: returnData.heading, text: returnData.message, icon: returnData.status == 'ok' ? "success" : "error"});
                    reload_table();
                },
                error: function (xhr) {
                    var r = xhr.responseJSON || {};
                    Swal.fire({title: "Not allowed", text: r.message || "You are not allowed to do this.", icon: "error"});
                }
            });
        }
    });
});
