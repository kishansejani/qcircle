function wfMailSend(action, button) {
    var data = $('#wf-mail-form').serializeArray();
    data.push({ name: 'enabled', value: $('#mail_enabled').is(':checked') ? 'Yes' : 'No' });
    button.prop('disabled', true);
    wfPost(CONTROLLER + '/' + action, $.param(data), function (result) {
        button.prop('disabled', false);
        if (result.status === 'ok') {
            $('#mail_password').val('');
        }
        wfNotify(result.status, result.message);
    }, function () {
        button.prop('disabled', false);
    });
}

$('#wf-mail-form').on('submit', function (e) {
    e.preventDefault();
    wfMailSend('save', $(this).find('[type="submit"]'));
});

$('#wf-mail-test').on('click', function () {
    wfMailSend('test', $(this));
});
