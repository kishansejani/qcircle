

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
        "order": [],
        "ajax": {
            "url": BASEURL + 'vision/ajax_list',
            "type": "POST"
        },
        "columnDefs": [{
            "orderable": false,           
        }],
        "fnInitComplete": function () {}
    });
});

function reload_table() {
    table.ajax.reload(null, false);
}

$('.modal').on('shown.bs.modal', function () {
    $('[name="pa_v_vision1"]').focus()
});

var save_method;

function add_data() {
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Add Vision');
    $('#submit').attr('disabled', false);
    $("#submit").html('Save');

   
    $('[name="pa_v_left_unaided"]').val('');
    $('[name="pa_v_left_aided"]').val('');
    $('[name="pa_v_left_near"]').val('');
    $('[name="pa_v_left_colour"]').val('');
    $('[name="pa_v_right_unaided"]').val('');
    $('[name="pa_v_right_aided"]').val('');
    $('[name="pa_v_right_near"]').val('');
    $('[name="pa_v_right_colour"]').val('');
}

function view_data(id) {
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('View Vision');
    $("#submit").hide(); 
    $("#cancelForm").hide(); 
    $('#form input, #form select, #form textarea').prop('disabled', true); 
    $('.modal').modal('show');

    $.ajax({
        url: BASEURL + 'vision/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="pa_id"]').val(data.pa_id);
            // $('[name="pa_v_vision1"]').val(data.pa_v_vision1);
            // $('[name="pa_v_vision2"]').val(data.pa_v_vision2);
            // $('[name="pa_v_vision3"]').val(data.pa_v_vision3);
            // $('[name="pa_v_vision4"]').val(data.pa_v_vision4);

            $('[name="pa_v_left_unaided"]').val(data.pa_v_left_unaided);
            $('[name="pa_v_left_aided"]').val(data.pa_v_left_aided);
            $('[name="pa_v_left_near"]').val(data.pa_v_left_near);
            $('[name="pa_v_left_colour"]').val(data.pa_v_left_colour);
            $('[name="pa_v_right_unaided"]').val(data.pa_v_right_unaided);
            $('[name="pa_v_right_aided"]').val(data.pa_v_right_aided);
            $('[name="pa_v_right_near"]').val(data.pa_v_right_near);
            $('[name="pa_v_right_colour"]').val(data.pa_v_right_colour);
        },
        error: function () {
            alert('Error! Get data from database.');
        }
    });
}

function edit_data(id) {
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Edit Vision');
    $("#submit").html('Update');
    $('#submit').attr('disabled', false);
    $('#form input, #form select, #form textarea').prop('disabled', false); 
    $("#submit").show(); 
    $("#cancelForm").show(); 
    $('.modal').modal('show');

    $.ajax({
        url: BASEURL + 'vision/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="pa_id"]').val(data.pa_id);
            // $('[name="pa_v_vision1"]').val(data.pa_v_vision1);
            // $('[name="pa_v_vision2"]').val(data.pa_v_vision2);
            // $('[name="pa_v_vision3"]').val(data.pa_v_vision3);
            // $('[name="pa_v_vision4"]').val(data.pa_v_vision4);

            $('[name="pa_v_left_unaided"]').val(data.pa_v_left_unaided);
            $('[name="pa_v_left_aided"]').val(data.pa_v_left_aided);
            $('[name="pa_v_left_near"]').val(data.pa_v_left_near);
            $('[name="pa_v_left_colour"]').val(data.pa_v_left_colour);
            $('[name="pa_v_right_unaided"]').val(data.pa_v_right_unaided);
            $('[name="pa_v_right_aided"]').val(data.pa_v_right_aided);
            $('[name="pa_v_right_near"]').val(data.pa_v_right_near);
            $('[name="pa_v_right_colour"]').val(data.pa_v_right_colour);

            $("#btnSave").html('Update');
        },
        error: function () {
            alert('Error! Get data from database.');
        }
    });
}
function setDropdownValue(fieldName, value) {
    const normalized = value ? value.charAt(0).toUpperCase() + value.slice(1).toLowerCase() : '';
    const $field = $('[name="' + fieldName + '"]');

    if ($field.find('option[value="' + normalized + '"]').length > 0) {
        $field.val(normalized);
    } else {
        $field.val(''); // fallback to blank if no match
    }
}



$('#form').submit(function (e) {
    if ($('#form').parsley().isValid()) {
        $('#submit').attr('disabled', true);
        var url = (save_method === 'add') ? BASEURL + 'vision/ajax_add' : BASEURL + 'vision/ajax_update';
        $('#submit').text((save_method === 'add') ? 'Saving...' : 'Updating...');
        e.preventDefault();

        $.ajax({
            url: url,
            type: "POST",
            data: new FormData(this),
            processData: false,
            contentType: false,
            cache: false,
            dataType: "JSON",
            success: function (result) {
                if (result.status === 'ok') {
                    reload_table();
                    $('.modal').modal('hide');
                    $('#form').parsley().reset();
                    $('#form')[0].reset();
                    $('#submit').text('Save');
                    $('#submit').attr('disabled', false);
                    $(".alert-danger").hide();
                    $(".alert-success").show();
                    $(".alert-success-msg").html(result.message);
                    setTimeout(function () {
                        $(".alert-success").fadeOut(1000);
                    }, 10000);
                } else {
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
