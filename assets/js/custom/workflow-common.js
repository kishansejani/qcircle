$(".alert-dismissible").fadeOut(0);

function wfEsc(text) {
    return $('<div>').text(text === null || text === undefined ? '' : text).html();
}

function wfNotify(type, message) {
    var ok = (type === 'ok');
    $(ok ? ".alert-danger" : ".alert-success").hide();
    $(ok ? ".alert-success" : ".alert-danger").show();
    $(ok ? ".alert-success-msg" : ".alert-danger-msg").text(message);
    $('html, body').animate({ scrollTop: 0 }, 200);
    setTimeout(function () {
        $(ok ? ".alert-success" : ".alert-danger").fadeOut(500);
    }, 8000);
}

function wfError(jqXHR) {
    var msg = (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'Something went wrong.';
    wfNotify('not', msg);
}

function wfPost(url, data, done, fail) {
    var opts = {
        url: url,
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function (result) {
            if (done) { done(result); }
        },
        error: function (jqXHR) {
            wfError(jqXHR);
            if (fail) { fail(jqXHR); }
        }
    };
    if (data instanceof FormData) {
        opts.processData = false;
        opts.contentType = false;
        opts.cache = false;
    }
    $.ajax(opts);
}

function wfAsk(title, placeholder, callback) {
    $(document).off('focusin.bs.modal');
    Swal.fire({
        title: title,
        input: 'textarea',
        inputPlaceholder: placeholder,
        showCancelButton: true,
        confirmButtonText: 'Save',
        cancelButtonText: 'Cancel',
        confirmButtonClass: 'btn btn-primary mt-2',
        cancelButtonClass: 'btn btn-danger ml-2 mt-2',
        buttonsStyling: false,
        inputValidator: function (value) {
            if (!value || !value.trim()) {
                return 'Reason is required.';
            }
        }
    }).then(function (result) {
        if (result.value) {
            callback(result.value.trim());
        }
    });
}
