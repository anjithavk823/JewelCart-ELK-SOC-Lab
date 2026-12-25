<?php
require 'config.php';
log_event($conn, 'PRODUCT_LIST_VIEW', 'Viewed product catalog');
$page_title='Jewelry Collection';
require 'partials/header.php';
?>
<h1>Jewelry Collection</h1>
<p class="muted">Find your next favorite piece.</p>
<div class="grid">
<?php
$r=$conn->query("SELECT * FROM products WHERE is_active=1 ORDER BY id DESC");
while($p=$r->fetch_assoc()):
?>
<article class="card">
<img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>">
<div class="card-body">
<div class="muted"><?= e($p['category']) ?> · <?= (int)$p['stock'] ?> in stock</div>
<h3><?= e($p['name']) ?></h3>
<p><?= e($p['description']) ?></p>
<div class="price"><?= money((float)$p['price']) ?></div>
<div class="actions"><a class="btn" href="<?= BASE_URL ?>/product.php?id=<?= (int)$p['id'] ?>">View details</a></div>
</div></article>
<?php endwhile; ?>
</div>
<?php require 'partials/footer.php'; ?>
