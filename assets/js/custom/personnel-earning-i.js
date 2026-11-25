$(".alert-dismissible").fadeOut(0);
$(".parsley-errors-list").fadeOut(0);
var table;

$(document).ready(function () 
{
    var search_list = function(){
        return {
            init:function(){
               $("#data_info").DataTable({
                     "aoColumns": [
                                {"mData": "date"},
                                {"mData": "name"},
                                {"mData": "identification"},
                                {"mData": "personnel"}, 
                                {"mData": "vertical"}, 
                                {"mData": "product"}, 
                                {"mData": "qty"},
                                {"mData": "rate"}, 
                                {"mData": "amount"}, 
                    ],
                    "lengthChange": true,
                    "iDisplayLength": 10,
                    "bDestroy": true,
                    "aaSorting": [],
                    "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
                    "bProcessing": true,
                    "serverSide": true,
                    "sServerMethod": "POST",
                    "sAjaxSource": BASEURL + 'personnel-earning-i/datatable_list_filterlist',
                    "fnServerData": function ( sSource, aoData, fnCallback ) {                             
                        aoData.push( { "name": "from_date", "value": $("#from_date").val() } );
                        aoData.push( { "name": "to_date", "value": $("#to_date").val() } );                             
                        aoData.push( { "name": "s_name", "value": $("#s_name").val() } );                             
                        // aoData.push( { "name": "p_id", "value": $("#p_id").val() } );                             
                        $.ajax( {
                            "dataType": 'json', 
                            "type": "POST", 
                            "url": sSource, 
                            "data": aoData, 
                            "success": fnCallback
                        } );
                    },
                    "columnDefs": [{
                        "targets": [-1],
                        "orderable": false, //set not orderable            
                    }, ],
                    "fnInitComplete": function () 
                    { 
                        // $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
                    },
                    
                });
            }  
        } 
    }(); 

    $(document).on('click', '#filter-search', function() 
    {  
        var x = document.forms["form"]["s_name"].value;
        if(x == "")
        {
            $(".parsley-errors-list").fadeIn(100); 
        }
        else
        {
            $(".parsley-errors-list").fadeOut(100); 
            search_list.init();   
        }
    });

    $(document).on('click', '#reset-data', function() 
    {             
        search_list.init();
        $(".parsley-errors-list").fadeOut(100);
        $('#from_date').val(''); 
        $('#to_date').val('');  
        // $('#p_id').val(''); 
        $('#s_name').val(''); 
    });

    table = $('#data_info').DataTable({
        retrieve: true,
        columnDefs: [],
        "processing": false,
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
            "url": BASEURL + 'personnel-earning-i/ajax_list',
            "type": "POST"
        },

        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [-1],
            "orderable": false, //set not orderable            
        }, ],

        "fnInitComplete": function () 
        { 
            // $(".dataTables_wrapper .dataTables_filter").append(' <button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
        },

    });


    function reload_table()
    {
        table.ajax.reload(null,false); //reload datatable ajax 
    }

});




$('#export_excel').fadeOut(0);
$('#ajax_cust_loading1').fadeOut(0);