<?php
require 'config.php'; require_login();
if(empty($_SESSION['cart'])) redirect('cart.php');
$items=[];$total=0;
foreach($_SESSION['cart'] as $id=>$qty){$p=get_product($conn,(int)$id);if($p){$p['quantity']=$qty;$p['subtotal']=$qty*(float)$p['price'];$total+=$p['subtotal'];$items[]=$p;}}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $name=trim($_POST['shipping_name']??'');$phone=trim($_POST['shipping_phone']??'');$address=trim($_POST['shipping_address']??'');
 if($name===''||$phone===''||$address===''){$error='All shipping fields are required.';}
 else{
  log_event($conn,'CHECKOUT_STARTED','Checkout total '.$total);
  $conn->begin_transaction();
  try{
   $s=$conn->prepare("INSERT INTO orders(user_id,total_amount,shipping_name,shipping_phone,shipping_address) VALUES(?,?,?,?,?)");
   $s->bind_param("idsss",$_SESSION['user']['id'],$total,$name,$phone,$address);$s->execute();$oid=$s->insert_id;
   $i=$conn->prepare("INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) VALUES(?,?,?,?,?,?)");
   $u=$conn->prepare("UPDATE products SET stock=stock-? WHERE id=? AND stock>=?");
   foreach($items as $p){$sub=$p['subtotal'];$i->bind_param("iisidd",$oid,$p['id'],$p['name'],$p['quantity'],$p['price'],$sub);$i->execute();$u->bind_param("iii",$p['quantity'],$p['id'],$p['quantity']);$u->execute();if($u->affected_rows!==1)throw new Exception('Stock changed.');}
   $conn->commit();$_SESSION['cart']=[];log_event($conn,'ORDER_CREATED','Order #'.$oid.' created, total '.$total);redirect('order.php?id='.$oid);
  }catch(Throwable $e){$conn->rollback();$error='Order could not be completed. Please try again.';log_event($conn,'ORDER_FAILED',$e->getMessage());}
 }
}
$page_title='Checkout';require 'partials/header.php';
?>
<div class="form-card"><h1>Checkout</h1>
<?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?>
<p class="price">Order total: <?=money($total)?></p>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Shipping name</label><input name="shipping_name" required>
<label>Phone</label><input name="shipping_phone" required>
<label>Address</label><textarea name="shipping_address" required></textarea>
<div class="actions"><button class="btn">Place order</button></div></form></div>
<?php require 'partials/footer.php'; ?>
