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
            "url": BASEURL + 'delivery-master/ajax_list',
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
 
function o_p_delivered_accept(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'delivery-master/o_p_delivered_accept/' + id,
        data: "id=" + id,
        dataType: "json",
        success: function (result) {
            if (result.status == 'ok') 
            {
                reload_table();
                $("#feedback-btn").trigger("click");
                $('[name="o_id"]').val(result.o_id);                  
            } 
            else 
            {
                alert('Status Update Fail');
            }
        }
    });
} 
 
function o_p_delivered(id) 
{
    $.ajax({
        type: "POST",
        url: BASEURL + 'delivery-master/o_p_delivered/' + id,
        data: "id=" + id,
        dataType: "json",
        success: function (result) {
            if (result.status == 'ok') 
            {
                reload_table();
                $("#feedback-btn").trigger("click");
                $('[name="o_id"]').val(result.o_id);                  
            } 
            else 
            {
                alert('Status Update Fail');
            }
        }
    });
} 