<?php
require '../config.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$id=(int)$_POST['id'];$status=$_POST['status'];$allowed=['PLACED','PROCESSING','SHIPPED','DELIVERED','CANCELLED'];if(in_array($status,$allowed,true)){$s=$conn->prepare("UPDATE orders SET status=? WHERE id=?");$s->bind_param("si",$status,$id);$s->execute();log_event($conn,'ORDER_STATUS_CHANGED','Order #'.$id.' changed to '.$status);}redirect('admin/orders.php');}
$r=$conn->query("SELECT o.*,u.username FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC");$page_title='Manage Orders';require '../partials/header.php';
?>
<h1>Manage Orders</h1><div class="table-wrap"><table class="table"><tr><th>Order</th><th>User</th><th>Total</th><th>Status</th><th>Update</th></tr>
<?php while($o=$r->fetch_assoc()):?><tr><td>#<?=$o['id']?></td><td><?=e($o['username'])?></td><td><?=money((float)$o['total_amount'])?></td><td><?=e($o['status'])?></td><td><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=$o['id']?>"><select name="status"><?php foreach(['PLACED','PROCESSING','SHIPPED','DELIVERED','CANCELLED'] as $st):?><option <?=$st===$o['status']?'selected':''?>><?=$st?></option><?php endforeach;?></select><button class="btn">Save</button></form></td></tr><?php endwhile;?>
</table></div>
<?php require '../partials/footer.php'; ?>
