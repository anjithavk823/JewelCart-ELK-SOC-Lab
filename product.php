<?php
require 'config.php';
$id=(int)($_GET['id']??0);
$p=get_product($conn,$id);
if(!$p){http_response_code(404);die('Product not found.');}
log_event($conn,'PRODUCT_VIEW','Viewed product ID '.$id.' - '.$p['name']);
$page_title=$p['name'];
require 'partials/header.php';
?>
<div class="detail">
<div><img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>"></div>
<div>
<div class="muted"><?= e($p['category']) ?></div>
<h1><?= e($p['name']) ?></h1>
<p><?= e($p['description']) ?></p>
<div class="price"><?= money((float)$p['price']) ?></div>
<p class="muted"><?= (int)$p['stock'] ?> available</p>
<form method="post" action="<?= BASE_URL ?>/cart.php">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<input type="hidden" name="action" value="add">
<input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
<label>Quantity</label><input type="number" name="quantity" value="1" min="1" max="<?= (int)$p['stock'] ?>">
<div class="actions"><button class="btn" type="submit" <?= $p['stock']<1?'disabled':'' ?>>Add to Bag</button></div>
</form>
</div>
</div>
<?php require 'partials/footer.php'; ?>
