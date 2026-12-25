<?php
require 'config.php';
if(!isset($_SESSION['cart'])) $_SESSION['cart']=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $action=$_POST['action']??''; $id=(int)($_POST['product_id']??0); $qty=max(1,(int)($_POST['quantity']??1));
 if($action==='add'){
  $p=get_product($conn,$id);
  if($p){$_SESSION['cart'][$id]=min(($p['stock']),($_SESSION['cart'][$id]??0)+$qty);log_event($conn,'CART_ADD','Added product ID '.$id.' quantity '.$qty);}
 } elseif($action==='update'){
  if(isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]=$qty;
  log_event($conn,'CART_UPDATE','Updated product ID '.$id.' quantity '.$qty);
 } elseif($action==='remove'){
  unset($_SESSION['cart'][$id]); log_event($conn,'CART_REMOVE','Removed product ID '.$id);
 }
 redirect('cart.php');
}
$items=[];$total=0;
foreach($_SESSION['cart'] as $id=>$qty){
 $p=get_product($conn,(int)$id);
 if($p){$p['quantity']=$qty;$p['subtotal']=$qty*(float)$p['price'];$total+=$p['subtotal'];$items[]=$p;}
}
$page_title='Shopping Bag';require 'partials/header.php';
?>
<h1>Your Shopping Bag</h1>
<?php if(!$items):?><div class="empty"><h2>Your bag is empty</h2><a class="btn" href="<?=BASE_URL?>/products.php">Shop jewelry</a></div>
<?php else:?>
<div class="table-wrap"><table class="table"><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
<?php foreach($items as $p):?><tr>
<td><?=e($p['name'])?></td><td><?=money((float)$p['price'])?></td>
<td><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="update"><input type="hidden" name="product_id" value="<?=$p['id']?>"><input style="width:80px" type="number" min="1" max="<?=$p['stock']?>" name="quantity" value="<?=$p['quantity']?>"><button class="btn secondary">Update</button></form></td>
<td><?=money($p['subtotal'])?></td>
<td><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?=$p['id']?>"><button class="btn danger">Remove</button></form></td>
</tr><?php endforeach;?></table></div>
<div class="total">Total: <?=money($total)?></div>
<div class="actions"><a class="btn" href="<?=BASE_URL?>/checkout.php">Proceed to checkout</a><a class="btn secondary" href="<?=BASE_URL?>/products.php">Continue shopping</a></div>
<?php endif;?>
<?php require 'partials/footer.php'; ?>
