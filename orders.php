<?php
require 'config.php';require_login();
log_event($conn,'ORDERS_VIEW','Viewed own orders');
$s=$conn->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY id DESC");$s->bind_param("i",$_SESSION['user']['id']);$s->execute();$r=$s->get_result();
$page_title='My Orders';require 'partials/header.php';
?>
<h1>My Orders</h1><div class="table-wrap"><table class="table"><tr><th>Order</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr>
<?php while($o=$r->fetch_assoc()):?><tr><td>#<?=$o['id']?></td><td><?=money((float)$o['total_amount'])?></td><td><?=e($o['status'])?></td><td><?=e($o['created_at'])?></td><td><a href="<?=BASE_URL?>/order.php?id=<?=$o['id']?>">View</a></td></tr><?php endwhile;?>
</table></div>
<?php require 'partials/footer.php'; ?>
