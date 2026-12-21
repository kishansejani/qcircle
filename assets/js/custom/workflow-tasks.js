$('#wf-alerts-read').on('click', function () {
    wfPost(CONTROLLER + '/alerts_read', { read: 1 }, function () {
        $('.wf-alerts').fadeOut(200);
    });
});
