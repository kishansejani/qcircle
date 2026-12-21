<link href="<?php echo base_url(); ?>assets/css/workflow.css?v=<?php echo @filemtime(FCPATH.'assets/css/workflow.css'); ?>" rel="stylesheet" type="text/css" />
<ul class="nav nav-tabs wf-tabs">
    <li class="nav-item">
        <a class="nav-link <?php echo $tab === 'shipments' ? 'active' : ''; ?>" href="<?php echo base_url($mod['slug']); ?>">Shipments</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $tab === 'tasks' ? 'active' : ''; ?>" href="<?php echo base_url($mod['slug'] . '/my_tasks'); ?>">My Tasks</a>
    </li>
<?php if(is_admin_user()) { ?>
    <li class="nav-item">
        <a class="nav-link <?php echo $tab === 'dashboard' ? 'active' : ''; ?>" href="<?php echo base_url($mod['slug'] . '/dashboard'); ?>">Dashboard</a>
    </li>
<?php } ?>
</ul>
