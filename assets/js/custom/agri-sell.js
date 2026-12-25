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
            "url": BASEURL + 'agri-sell/ajax_list',
            "type": "POST"
        },
        "columnDefs": [{
            "targets": [-4, -3, -1],
            "orderable": false
        }, {
            "targets": [-4, -3, -2, -1],
            "className": "text-center"
        }],
        "fnInitComplete": function () {
            $(".dataTables_wrapper .dataTables_filter").append('<button type="button" id="cb-add" class="btn btn-secondary waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg" onclick="add_data()">+ Add New</button>');
        }
    });
});

function reload_table() {
    table.ajax.reload(null, false);
}

function resetDropzones() {
    $('.sell-dropzone[data-target="as_report"]').html('<span class="dz-text">Upload Report</span>');
    $('.sell-dropzone[data-target="as_image1"]').html('<span class="dz-text">Upload Image I</span>');
    $('.sell-dropzone[data-target="as_image2"]').html('<span class="dz-text">Upload Image II</span>');
    $('.sell-dropzone[data-target="as_video"]').html('<span class="dz-text">Upload Video</span>');
}

function previewDropzoneFile(input, file) {
    var id = input.id;
    var dz = $('.sell-dropzone[data-target="' + id + '"]');
    if (!file) return;
    if (id === 'as_report' || (file.type && file.type === 'application/pdf')) {
        var pdfUrl = URL.createObjectURL(file);
        dz.html('<a href="' + pdfUrl + '" target="_blank" class="dz-text" onclick="event.stopPropagation();">You click on that</a>');
    } else if (file.type && file.type.indexOf('image/') === 0) {
        var reader = new FileReader();
        reader.onload = function (e) {
            dz.html('<img src="' + e.target.result + '" class="dz-thumb" alt="Preview" /><span class="dz-text mt-1">' + $('<div>').text(file.name).html() + '</span>');
        };
        reader.readAsDataURL(file);
    } else {
        var url = URL.createObjectURL(file);
        dz.html('<video src="' + url + '" class="dz-thumb" muted playsinline preload="metadata"></video><span class="dz-text mt-1">' + $('<div>').text(file.name).html() + '</span>');
    }
}

$(document).on('change', '.sell-dz-input', function () {
    if (this.files && this.files[0]) {
        previewDropzoneFile(this, this.files[0]);
    }
});

$(document).on('dragover dragenter', '.sell-dropzone', function (e) {
    e.preventDefault();
    e.stopPropagation();
    $(this).addClass('is-dragover');
});

$(document).on('dragleave drop', '.sell-dropzone', function (e) {
    e.preventDefault();
    e.stopPropagation();
    $(this).removeClass('is-dragover');
});

$(document).on('drop', '.sell-dropzone', function (e) {
    var dt = e.originalEvent.dataTransfer;
    if (!dt || !dt.files || !dt.files.length) return;
    var targetId = $(this).data('target');
    var input = document.getElementById(targetId);
    if (!input) return;
    input.files = dt.files;
    previewDropzoneFile(input, dt.files[0]);
});

function setSelectValue(id, val) {
    var el = document.getElementById(id);
    if (!el) return;
    el.value = val || '';
    el.dispatchEvent(new Event('change', { bubbles: true }));
}

function loadStates(countryId, selectedStateId, selectedCityId) {
    $('#as_state_id').html('<option value=""></option>');
    $('#as_city_id').html('<option value=""></option>');
    setSelectValue('as_state_id', '');
    setSelectValue('as_city_id', '');
    if (!countryId) return;
    $.ajax({
        type: 'POST',
        url: BASEURL + 'getStateList',
        data: { country_id: countryId },
        success: function (data) {
            var list = typeof data === 'string' ? jQuery.parseJSON(data) : data;
            if (list && list.length) {
                $(list).each(function () {
                    $('#as_state_id').append($('<option />').attr('value', this.id).text(this.state_name));
                });
            }
            if (selectedStateId) {
                setSelectValue('as_state_id', selectedStateId);
                loadCities(selectedStateId, selectedCityId);
            } else {
                setSelectValue('as_state_id', '');
            }
        }
    });
}

function loadCities(stateId, selectedCityId) {
    $('#as_city_id').html('<option value=""></option>');
    setSelectValue('as_city_id', '');
    if (!stateId) return;
    $.ajax({
        type: 'POST',
        url: BASEURL + 'getCityList',
        data: { state_id: stateId },
        success: function (data) {
            var list = typeof data === 'string' ? jQuery.parseJSON(data) : data;
            if (list && list.length) {
                $(list).each(function () {
                    $('#as_city_id').append($('<option />').attr('value', this.id).text(this.city_name));
                });
            }
            setSelectValue('as_city_id', selectedCityId || '');
        }
    });
}

$(document).on('change', '#as_country_id', function () {
    loadStates($(this).val(), '', '');
});

$(document).on('change', '#as_state_id', function () {
    loadCities($(this).val(), '');
});

// Clicking directly on preview image/video inside Dropzone opens it instead of file picker
$(document).on('click', '.sell-dropzone .dz-thumb', function (e) {
    e.preventDefault();
    e.stopPropagation();
    var url = $(this).data('open-url') || $(this).attr('src');
    if (!url) return;
    if ($(this).is('video')) {
        var player = document.getElementById('sellVideoPlayer');
        player.src = url;
        $('#sellVideoModal').modal('show');
    } else {
        window.open(url, '_blank');
    }
});

var save_method;
function add_data() {
    save_method = 'add';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    resetDropzones();
    $('[name="as_id"]').val('');
    setSelectValue('as_product_id', '');
    setSelectValue('as_rate', '');
    $('[name="as_spec_moisture"], [name="as_spec_decoloration"], [name="as_spec_broken"], [name="as_spec_impurity"], [name="as_spec_size"]').val('');
    loadStates('', '', '');
    $('#prev_report').html('');
    $(".modal-title").html('Add Sell');
    $('#submit').attr('disabled', false).html('Save');
}

function edit_data(id) {
    save_method = 'update';
    $('#form').parsley().reset();
    $('#form')[0].reset();
    resetDropzones();
    $('#prev_report').html('');
    $(".modal-title").html('Edit Sell');
    $('#submit').attr('disabled', false).html('Update');
    $.ajax({
        url: BASEURL + 'agri-sell/ajax_edit/' + id,
        type: "GET",
        dataType: "JSON",
        success: function (data) {
            $('[name="as_id"]').val(data.as_id);
            setSelectValue('as_product_id', data.as_product_id);
            $('[name="as_qty"]').val(data.as_qty);

            var specObj = null;
            if (data.as_specification) {
                try {
                    var parsed = JSON.parse(data.as_specification);
                    if (parsed && typeof parsed === 'object') specObj = parsed;
                } catch (e) {}
            }
            $('[name="as_spec_moisture"]').val(specObj && specObj.moisture ? specObj.moisture : '');
            $('[name="as_spec_decoloration"]').val(specObj && specObj.decoloration ? specObj.decoloration : '');
            $('[name="as_spec_broken"]').val(specObj && specObj.broken ? specObj.broken : '');
            $('[name="as_spec_impurity"]').val(specObj && specObj.impurity ? specObj.impurity : '');
            $('[name="as_spec_size"]').val(specObj && specObj.size ? specObj.size : '');

            var rateVal = (data.as_rate !== null && data.as_rate !== '') ? String(parseFloat(data.as_rate)) : '';
            setSelectValue('as_rate', rateVal);

            var cEl = document.getElementById('as_country_id');
            if (cEl) {
                cEl.value = data.as_country_id || '';
                // Sync custom select label without triggering loadStates reset
                var wrap = cEl.closest('.qc-select-wrap');
                if (wrap) {
                    var opt = cEl.options[cEl.selectedIndex];
                    var lbl = wrap.querySelector('.qc-select-label');
                    if (lbl && opt) lbl.textContent = opt.text;
                }
            }
            if (data.as_country_id) {
                loadStates(data.as_country_id, data.as_state_id, data.as_city_id);
            } else {
                loadStates('', '', '');
            }

            var base = BASEURL + 'assets/docs/';
            if (data.as_report) {
                var rUrl = base + encodeURIComponent(data.as_report);
                $('.sell-dropzone[data-target="as_report"]').html('<a href="' + rUrl + '" target="_blank" class="dz-text" onclick="event.stopPropagation();">You click on that</a>');
            }
            if (data.as_image1) {
                var i1 = base + encodeURIComponent(data.as_image1);
                $('.sell-dropzone[data-target="as_image1"]').html('<img src="' + i1 + '" data-open-url="' + i1 + '" class="dz-thumb" title="Click to open Image I" alt="Image I" /><span class="dz-text mt-1">Click box or drop to replace</span>');
            }
            if (data.as_image2) {
                var i2 = base + encodeURIComponent(data.as_image2);
                $('.sell-dropzone[data-target="as_image2"]').html('<img src="' + i2 + '" data-open-url="' + i2 + '" class="dz-thumb" title="Click to open Image II" alt="Image II" /><span class="dz-text mt-1">Click box or drop to replace</span>');
            }
            if (data.as_video) {
                var vUrl = base + encodeURIComponent(data.as_video);
                $('.sell-dropzone[data-target="as_video"]').html('<video src="' + vUrl + '#t=0.5" data-open-url="' + vUrl + '" class="dz-thumb" title="Click to play Video" muted playsinline preload="metadata"></video><span class="dz-text mt-1">Click box or drop to replace</span>');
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

    var url = (save_method === 'add') ? (BASEURL + 'agri-sell/ajax_add') : (BASEURL + 'agri-sell/ajax_update');
    $('#submit').attr('disabled', true).text(save_method === 'add' ? 'Saving...' : 'Updating...');

    $.ajax({
        url: url,
        type: "POST",
        data: new FormData(this),
        processData: false,
        contentType: false,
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

function confirm_sell(id) {
    $.ajax({
        url: BASEURL + 'agri-sell/confirm_sell/' + id,
        type: "POST",
        dataType: "JSON",
        success: function (data) {
            if (data.status === 'ok') {
                $(".alert-success-msg").html(data.message);
                $(".alert-success").fadeIn(200).delay(2500).fadeOut(300);
            }
            reload_table();
        },
        error: function () {
            reload_table();
        }
    });
}

$(document).on('click', '.sell-video-btn', function () {
    var url = $(this).data('url');
    var player = document.getElementById('sellVideoPlayer');
    player.src = url;
    $('#sellVideoModal').modal('show');
});

$('#sellVideoModal').on('hidden.bs.modal', function () {
    var player = document.getElementById('sellVideoPlayer');
    player.pause();
    player.src = '';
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
            url: BASEURL + 'agri-sell/ajax_delete/' + id,
            type: "POST",
            dataType: "JSON",
            success: function () {
                reload_table();
                $(".alert-success-msg").html('Sell entry deleted.');
                $(".alert-success").fadeIn(200).delay(2500).fadeOut(300);
            }
        });
    });
});
