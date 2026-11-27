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
            "url": BASEURL + 'income/ajax_list',
            "type": "POST"
        },
        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [6],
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
  
function verification(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'income/verification/' + id,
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
 
  
$(document).on("click", ".view_details", function (event) 
{
    var data_id = $(this).attr('data-id');
    $.ajax({
        type: 'POST',
        url: BASEURL + 'income/get_details/',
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
