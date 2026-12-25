<?php
require '../config.php';require_admin();log_event($conn,'ADMIN_LOG_VIEW','Viewed activity logs');
$r=$conn->query("SELECT * FROM activity_logs ORDER BY id DESC LIMIT 200");$page_title='Activity Logs';require '../partials/header.php';
?>
<h1>Activity Logs</h1>
<p class="muted">Latest 200 events from the database audit table. The same events are also written to <code>logs/activity.log</code>.</p>
<div class="table-wrap"><table class="table"><tr><th>Time</th><th>Event</th><th>User</th><th>IP</th><th>Details</th></tr>
<?php while($x=$r->fetch_assoc()):?><tr><td><?=e($x['created_at'])?></td><td><?=e($x['event_type'])?></td><td><?=e($x['username']??'-')?></td><td><?=e($x['ip_address'])?></td><td><?=e($x['details'])?></td></tr><?php endwhile;?>
</table></div>
<?php require '../partials/footer.php'; ?>
