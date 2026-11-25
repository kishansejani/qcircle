$(".alert-dismissible").fadeOut(0);
$(".parsley-errors-list").fadeOut(0);
var table;
$(document).ready(function () 
{
    table = $('#data_info').DataTable({
        retrieve: true,
        columnDefs: [],
        "processing": true,
        "serverSide": true,
        "lengthChange": true,
        "ordering": false,
        'autoWidth': false,
        "pagingType": "full_numbers",
        "iDisplayLength": 10,
        "lengthMenu": [
            
            [10, 25, 50, 100, 200, 500],
            [10, 25, 50, 100, 200, 500]
        ],
        "order": [], 
        "ajax": {
            "url": BASEURL + 'personnel-earning-ii/ajax_list_new',
            "type": "POST",
            data: function (d) {
                d.from_date = $('#from_date').val();
                d.to_date = $('#to_date').val();
                d.s_name = $('#s_name').val();
                d.v_id = $('#v_id').val();
            }
        },

        "fnInitComplete": function () 
        { 
            // $(".dataTables_wrapper .dataTables_filter").append(' <div class="row" style="display: ruby;"> <div class="form-group col-sm-12 col-md-6 col-lg-6 col-xl-6 daterange-btn"> <div class="input-daterange input-group" id="datepicker6" data-date-format="dd M, yyyy" data-date-autoclose="true" data-provide="datepicker" data-date-container="#datepicker6"> <input type="text" class="form-control" name="from_date" id="from_date" placeholder="Start Date" /> <input type="text" class="form-control" name="to_date" id="to_date" placeholder="End Date" /> </div> </div> <div class="form-group col-sm-12 col-md-3 col-lg-3 col-xl-3 search-btn-part">  <a class="filter-search btn btn-primary" tabindex="8"> Search</a> <button type="button" class="btn btn-danger reset-data" tabindex="9">Clear</button> </div> </div>');
        },
    });
});

$(document).on('click', '.filter-search', function() 
{    
    reload_table(); 
    var x = document.forms["form"]["v_id"].value;
    if(x == "")
    {
        $(".parsley-errors-list").fadeIn(100); 
    }
    else
    {
        $(".parsley-errors-list").fadeOut(100); 
    }
});

$(document).on('click', '.reset-data', function() 
{ 
    $(".parsley-errors-list").fadeOut(100);
    $('#from_date').val(''); 
    $('#to_date').val('');  
    $('#v_id').val(''); 
    // $('#s_name').val(''); 
    reload_table(); 
});
 
function reload_table() 
{
    table.ajax.reload(null,false); //reload datatable ajax 
} 

$(document).on("click", ".view_details", function (event) 
{
    var data_total = $(this).attr('data-total');
    var data_vertical = $(this).attr('data-vertical');
    var data_date = $(this).attr('data-date');
    $.ajax({
        type: 'POST',
        url: BASEURL + 'personnel-earning-ii/get_details/',
        async: false,
        data: {total: data_total, vertical: data_vertical, date: data_date},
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