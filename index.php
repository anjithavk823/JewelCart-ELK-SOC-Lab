<?php
require 'config.php';
log_event($conn, 'HOME_VIEW', 'Viewed home page');
$page_title='Home';
require 'partials/header.php';
?>

<section class="hero">
  <div>
    <div class="muted">TIMELESS · ELEGANT · EVERYDAY</div>
    <h1>Jewelry that tells your story.</h1>
    <p>Discover necklaces, earrings, rings and bracelets designed to add a little sparkle to every moment.</p>
    <a class="btn" href="<?= BASE_URL ?>/products.php">Explore Collection</a>
  </div>
  <div class="hero-art">💎</div>
</section>

<!-- Search Box -->
<div style="margin: 30px 0;">
  <form method="get" action="<?= BASE_URL ?>/search.php">
    <input
      type="text"
      name="q"
      placeholder="Search jewelry..."
      required
    >

    <button class="btn" type="submit">Search</button>
  </form>
</div>

<div class="section-head">
  <h2>Featured pieces</h2>
  <a href="<?= BASE_URL ?>/products.php">View all →</a>
</div>

<div class="grid">

<?php
$r=$conn->query("SELECT * FROM products WHERE is_active=1 ORDER BY id DESC LIMIT 3");

while($p=$r->fetch_assoc()):
?>

<article class="card">

<img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>">

<div class="card-body">

<div class="muted">
<?= e($p['category']) ?>
</div>

<h3>
<?= e($p['name']) ?>
</h3>

<div class="price">
<?= money((float)$p['price']) ?>
</div>

<div class="actions">
<a class="btn" href="<?= BASE_URL ?>/product.php?id=<?= (int)$p['id'] ?>">
View
</a>
</div>

</div>
</article>

<?php endwhile; ?>

</div>

<?php require 'partials/footer.php'; ?>

