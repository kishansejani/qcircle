$(".alert-dismissible").fadeOut(0);
var table;
$(document).ready(function () {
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
            "url": BASEURL + 'order-ii/ajax_list',
            "type": "POST"
        },
        "columnDefs": [{
            "targets": [-1],
            "orderable": false,
            "className": "text-center"
        }],
        "fnInitComplete": function () {
            $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
        }
    });
    loadReport();
});

function reload_table() {
    table.ajax.reload(null, false);
    loadReport();
}

function loadReport() {
    $.ajax({
        url: BASEURL + 'order-ii/ajax_report',
        type: 'GET',
        dataType: 'JSON',
        success: function (res) {
            var tbody = $('#order_two_report_table tbody');
            tbody.empty();
            if (!res || !res.data || !res.data.length) {
                tbody.append('<tr><td colspan="4" class="text-center">No data available</td></tr>');
                return;
            }
            $.each(res.data, function (_, r) {
                var tr = $('<tr>');
                tr.append($('<td>').text(r.location));
                tr.append($('<td>').text(r.best_product));
                tr.append($('<td>').text(r.income));
                tr.append($('<td>').text(r.report_result));
                tbody.append(tr);
            });
        }
    });
}

function setSelectValue(id, val) {
    var el = document.getElementById(id);
    if (!el) return;
    el.value = val || '';
    el.dispatchEvent(new Event('change', { bubbles: true }));
}

function loadStates(countryId, selectedStateId, selectedCityId) {
    $('#ao_state_id').html('<option value=""></option>');
    $('#ao_city_id').html('<option value=""></option>');
    setSelectValue('ao_state_id', '');
    setSelectValue('ao_city_id', '');
    if (!countryId) return;
    $.ajax({
        type: 'POST',
        url: BASEURL + 'getStateList',
        data: { country_id: countryId },
        success: function (data) {
            var list = typeof data === 'string' ? jQuery.parseJSON(data) : data;
            if (list && list.length) {
                $(list).each(function () {
                    $('#ao_state_id').append($('<option />').attr('value', this.id).text(this.state_name));
                });
            }
            if (selectedStateId) {
                setSelectValue('ao_state_id', selectedStateId);
                loadCities(selectedStateId, selectedCityId);
            } else {
                setSelectValue('ao_state_id', '');
            }
        }
    });
}

function loadCities(stateId, selectedCityId) {
    $('#ao_city_id').html('<option value=""></option>');
    setSelectValue('ao_city_id', '');
    if (!stateId) return;
    $.ajax({
        type: 'POST',
        url: BASEURL + 'getCityList',
        data: { state_id: stateId },
        success: function (data) {
            var list = typeof data === 'string' ? jQuery.parseJSON(data) : data;
            if (list && list.length) {
                $(list).each(function () {
                    $('#ao_city_id').append($('<option />').attr('value', this.id).text(this.city_name));
                });
            }
            setSelectValue('ao_city_id', selectedCityId || '');
        }
    });
}

$(document).on('change', '#ao_country_id', function () {
    loadStates($(this).val(), '', '');
});

$(document).on('change', '#ao_state_id', function () {
    loadCities($(this).val(), '');
});

var save_method;
function add_data() {
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $('[name="ao_id"]').val('');
    setSelectValue('ao_country_id', '');
    loadStates('', '', '');
    setSelectValue('ao_quadrant', '');
    setSelectValue('ao_winter_product_id', '');
    setSelectValue('ao_summer_product_id', '');
    setSelectValue('ao_monsoon_product_id', '');
    $(".modal-title").html('Add Order II');
    $('#submit').attr('disabled', false).html('Save');
}

function edit_data(id) {
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    $(".modal-title").html('Edit Order II');
    $('#submit').attr('disabled', false).html('Update');
    $.ajax({
        url: BASEURL + 'order-ii/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="ao_id"]').val(data.ao_id);
            $('[name="ao_lease"]').val(data.ao_lease);
            setSelectValue('ao_quadrant', data.ao_quadrant || '');
            setSelectValue('ao_winter_product_id', data.ao_winter_product_id || '');
            $('[name="ao_winter_income"]').val(data.ao_winter_income);
            setSelectValue('ao_summer_product_id', data.ao_summer_product_id || '');
            $('[name="ao_summer_income"]').val(data.ao_summer_income);
            setSelectValue('ao_monsoon_product_id', data.ao_monsoon_product_id || '');
            $('[name="ao_monsoon_income"]').val(data.ao_monsoon_income);
            $('[name="ao_feedback"]').val(data.ao_feedback);

            var cEl = document.getElementById('ao_country_id');
            if (cEl) {
                cEl.value = data.ao_country_id || '';
                var wrap = cEl.closest('.qc-select-wrap');
                if (wrap) {
                    var opt = cEl.options[cEl.selectedIndex];
                    var lbl = wrap.querySelector('.qc-select-label');
                    if (lbl && opt) lbl.textContent = opt.text;
                }
            }
            if (data.ao_country_id) {
                loadStates(data.ao_country_id, data.ao_state_id, data.ao_city_id);
            } else {
                loadStates('', '', '');
            }

            $('.bs-example-modal-lg').modal('show');
        },
        error: function (jqXHR) {
            Swal.fire('Error', (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Error loading record.', 'error');
        }
    });
}

$('#form').submit(function (e) {
    e.preventDefault();
    if (!$('#form').parsley().isValid()) return;

    var url = (save_method === 'add') ? (BASEURL + 'order-ii/ajax_add') : (BASEURL + 'order-ii/ajax_update');
    $('#submit').attr('disabled', true).text(save_method === 'add' ? 'Saving...' : 'Updating...');

    $.ajax({
        url: url,
        type: "POST",
        data: $('#form').serialize(),
        dataType: "JSON",
        success: function (data) {
            $('#submit').attr('disabled', false).text(save_method === 'add' ? 'Save' : 'Update');
            if (data.status === 'ok') {
                $('.bs-example-modal-lg').modal('hide');
                reload_table();
                $(".alert-success-msg").html(data.message);
                $(".alert-success").fadeIn(200).delay(3000).fadeOut(300);
            } else {
                $(".alert-danger-msg").html(data.message || 'Could not save.');
                $(".alert-danger").fadeIn(200).delay(4000).fadeOut(300);
            }
        },
        error: function (jqXHR) {
            $('#submit').attr('disabled', false).text(save_method === 'add' ? 'Save' : 'Update');
            var msg = (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Error saving record.';
            $(".alert-danger-msg").html(msg);
            $(".alert-danger").fadeIn(200).delay(4000).fadeOut(300);
        }
    });
});

$(document).on('click', '.delete_btn', function () {
    var id = $(this).data('id');
    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to delete this record?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        confirmButtonClass: 'btn btn-primary mt-2',
        cancelButtonClass: 'btn btn-danger ml-2 mt-2',
        buttonsStyling: false
    }).then(function (result) {
        if (!result.value) return;
        $.ajax({
            url: BASEURL + 'order-ii/ajax_delete/' + id,
            type: "POST",
            dataType: "JSON",
            success: function () {
                reload_table();
                $(".alert-success-msg").html('Order II entry deleted.');
                $(".alert-success").fadeIn(200).delay(2500).fadeOut(300);
            }
        });
    });
});
