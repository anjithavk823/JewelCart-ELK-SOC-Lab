<?php
require 'config.php';require_login();
$id=(int)($_GET['id']??0);
$s=$conn->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");$s->bind_param("ii",$id,$_SESSION['user']['id']);$s->execute();$o=$s->get_result()->fetch_assoc();
if(!$o){http_response_code(404);die('Order not found.');}
$i=$conn->prepare("SELECT * FROM order_items WHERE order_id=?");$i->bind_param("i",$id);$i->execute();$items=$i->get_result();
log_event($conn,'ORDER_VIEW','Viewed order #'.$id);
$page_title='Order #'.$id;require 'partials/header.php';
?>
<h1>Order #<?= $id ?></h1><p class="muted">Status: <?=e($o['status'])?> · <?=e($o['created_at'])?></p>
<div class="table-wrap"><table class="table"><tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
<?php while($it=$items->fetch_assoc()):?><tr><td><?=e($it['product_name'])?></td><td><?=$it['quantity']?></td><td><?=money((float)$it['unit_price'])?></td><td><?=money((float)$it['subtotal'])?></td></tr><?php endwhile;?></table></div>
<div class="total">Total: <?=money((float)$o['total_amount'])?></div>
<p><b>Ship to:</b><br><?=e($o['shipping_name'])?><br><?=e($o['shipping_phone'])?><br><?=nl2br(e($o['shipping_address']))?></p>
<?php require 'partials/footer.php'; ?>
