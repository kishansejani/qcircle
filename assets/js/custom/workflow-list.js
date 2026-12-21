var table;
var save_method;

$(document).ready(function () {
    table = $('#data_info').DataTable({
        retrieve: true,
        processing: true,
        serverSide: true,
        lengthChange: true,
        ordering: true,
        autoWidth: false,
        pagingType: "full_numbers",
        iDisplayLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        order: [],
        ajax: {
            url: CONTROLLER + '/ajax_list',
            type: "POST"
        },
        columnDefs: [{
            targets: [-1, 6],
            orderable: false
        }],
        fnInitComplete: function () {
            $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
        }
    });
});

function reload_table() {
    table.ajax.reload(null, false);
}

function wfToday() {
    var m = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    var d = new Date();
    var day = d.getDate() < 10 ? '0' + d.getDate() : d.getDate();
    return day + ' ' + m[d.getMonth()] + ', ' + d.getFullYear();
}

$('.modal').on('shown.bs.modal', function () {
    $('[name="ws_buyer"]').focus();
});

function add_data() {
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $('#ws_id').val('');
    $(".modal-title").html('Add Shipment');
    $('#submit').attr('disabled', false).html('Save');
    $('#ws_date').val(wfToday());
    $('#start_step_box').show();
}

function edit_data(id) {
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Edit Shipment');
    $('#submit').attr('disabled', false).html('Update');
    $('#start_step_box').hide();
    $('.modal').modal('show');
    $.ajax({
        url: CONTROLLER + '/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $(".modal-title").html('Edit Shipment ' + data.ws_no);
            $('#ws_id').val(data.ws_id);
            $('#ws_buyer').val(data.ws_buyer);
            $('#ws_country').val(data.ws_country);
            $('#ws_product_id').val(data.ws_product_id);
            $('#ws_qty').val(data.ws_qty);
            $('#ws_unit').val(data.ws_unit);
            if (data.ws_containers) { $('#ws_containers').val(data.ws_containers); }
            $('#ws_date').val(data.ws_date);
        },
        error: function (jqXHR) {
            $('.modal').modal('hide');
            wfError(jqXHR);
        }
    });
}

$('#form').submit(function (e) {
    e.preventDefault();
    if (!$('#form').parsley().isValid()) {
        return false;
    }
    $('#submit').attr('disabled', true).text(save_method == 'add' ? 'Saving...' : 'Updating...');
    var url = CONTROLLER + (save_method == 'add' ? '/ajax_add' : '/ajax_update');
    wfPost(url, new FormData(this), function (result) {
        $('.modal').modal('hide');
        $('#submit').text('Save').attr('disabled', false);
        wfNotify(result.status == 'ok' ? 'ok' : 'not', result.message);
        reload_table();
    }, function () {
        $('.modal').modal('hide');
        $('#submit').text('Save').attr('disabled', false);
    });
    return false;
});

$(document).on("click", ".delete_btn", function () {
    var id = $(this).attr('data-id');
    Swal.fire({
        title: "Are you sure?",
        text: "You will not be able to recover this shipment!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "No, Cancel!",
        confirmButtonClass: "btn btn-primary mt-2",
        cancelButtonClass: "btn btn-danger ml-2 mt-2",
        buttonsStyling: false
    }).then(function (t) {
        if (!t.value) {
            return;
        }
        wfPost(CONTROLLER + '/ajax_delete/' + id, { id: id }, function (r) {
            if (r.status == 'ok') {
                Swal.fire({ title: "Deleted!", text: "Shipment has been deleted.", icon: "success" });
            } else {
                Swal.fire({ title: "Cancelled", text: "Shipment can't be deleted, because work has already started on it.", icon: "error" });
            }
            reload_table();
        });
    });
});
