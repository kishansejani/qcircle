<link href="<?php echo base_url(); ?>assets/css/workflow.css?v=<?php echo @filemtime(FCPATH.'assets/css/workflow.css'); ?>" rel="stylesheet" type="text/css" />
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h3 class="mb-0 font-size-22">Email Settings</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="wf-note wf-note-box">
                                    <p><b>From:</b> the one email account below sends every mail. <b>To:</b> every address in the To box receives every mail.</p>
                                    <p>A mail is sent when a step is unlocked, submitted, sent back, put on hold, assigned or reopened, and when a shipment is completed or cancelled.</p>
                                    <p>For Gmail use host smtp.gmail.com, port 587, TLS, and a Google App Password (not the normal password).</p>
                                </div>
                                <form id="wf-mail-form" autocomplete="off">
                                    <div class="wf-box">
                                        <div class="wf-box-title">1. Who receives the mail</div>
                                        <div class="row">
                                    <div class="form-group col-12">
                                        <label class="d-block">Send notification emails</label>
                                        <div class="square-switch">
                                            <input type="checkbox" id="mail_enabled" switch="bool" <?php echo $mail['enabled'] ? 'checked' : ''; ?>>
                                            <label for="mail_enabled" data-on-label="Yes" data-off-label="No"></label>
                                        </div>
                                    </div>
                                    <div class="form-group col-12">
                                        <label for="mail_to">To: email addresses that will receive (one or more)</label>
                                        <textarea class="form-control" name="to" id="mail_to" rows="3"><?php echo html_escape(implode("\n", $mail['to'])); ?></textarea>
                                        <small class="text-muted">One email per line, or separate with commas.</small>
                                    </div>
                                        </div>
                                    </div>
                                    <div class="wf-box">
                                        <div class="wf-box-title">2. Which email sends the mail</div>
                                        <div class="row">
                                    <div class="form-group col-12 col-md-6">
                                        <label for="mail_host">SMTP Host</label>
                                        <input type="text" class="form-control" name="host" id="mail_host" value="<?php echo html_escape($mail['host']); ?>" placeholder="smtp.gmail.com">
                                    </div>
                                    <div class="form-group col-6 col-md-3">
                                        <label for="mail_port">Port</label>
                                        <input type="number" class="form-control" name="port" id="mail_port" value="<?php echo (int) $mail['port']; ?>" min="1" max="65535">
                                    </div>
                                    <div class="form-group col-6 col-md-3">
                                        <label for="mail_secure">Security</label>
                                        <?php echo form_dropdown('secure', array('tls' => 'TLS', 'ssl' => 'SSL', 'none' => 'None'), $mail['secure'], 'class="form-control" id="mail_secure"'); ?>
                                    </div>
                                    <div class="form-group col-12 col-md-6">
                                        <label for="mail_username">From: email address (login)</label>
                                        <input type="text" class="form-control" name="username" id="mail_username" value="<?php echo html_escape($mail['username']); ?>" autocomplete="off">
                                    </div>
                                    <div class="form-group col-12 col-md-6">
                                        <label for="mail_password">From: email password</label>
                                        <input type="password" class="form-control" name="password" id="mail_password" autocomplete="new-password" placeholder="<?php echo $mail['password'] !== '' ? 'Saved. Leave blank to keep it.' : ''; ?>">
                                    </div>
                                    <div class="form-group col-12 col-md-6">
                                        <label for="mail_from_email">Show as sender (optional)</label>
                                        <input type="email" class="form-control" name="from_email" id="mail_from_email" value="<?php echo html_escape($mail['from_email']); ?>">
                                        <small class="text-muted">Leave blank to use the From email address.</small>
                                    </div>
                                    <div class="form-group col-12 col-md-6">
                                        <label for="mail_from_name">Sender name</label>
                                        <input type="text" class="form-control" name="from_name" id="mail_from_name" value="<?php echo html_escape($mail['from_name']); ?>">
                                    </div>
                                        </div>
                                    </div>
                                    <div class="wf-mail-actions">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        <button type="button" class="btn btn-primary" id="wf-mail-test">Save and Send Test</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php $this->load->view('include/footer'); ?>
</body>
</html>
