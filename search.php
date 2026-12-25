<?php
require 'config.php';

$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    log_event($conn, 'SEARCH', 'Search query: ' . $q);
}

$page_title = 'Search';
require 'partials/header.php';
?>

<div class="section-head">
    <h2>Search Results</h2>
</div>

<form method="get" action="search.php">
    <input
        type="text"
        name="q"
        value="<?= e($q) ?>"
        placeholder="Search jewelry..."
        required
    >

    <button class="btn" type="submit">Search</button>
</form>

<?php if ($q !== ''): ?>

    <?php
    $sql = "SELECT * FROM products
            WHERE is_active=1
            AND (name LIKE '%$q%' OR category LIKE '%$q%')
            ORDER BY id DESC";

    $result = $conn->query($sql);
    ?>

    <?php if ($result && $result->num_rows > 0): ?>

        <div class="grid">

            <?php while ($p = $result->fetch_assoc()): ?>

                <article class="card">

                    <img
                        src="<?= e($p['image_url']) ?>"
                        alt="<?= e($p['name']) ?>"
                    >

                    <div class="card-body">

                        <div class="muted">
                            <?= e($p['category']) ?>
                        </div>

                        <h3><?= e($p['name']) ?></h3>

                        <div class="price">
                            <?= money((float)$p['price']) ?>
                        </div>

                        <div class="actions">
                            <a
                                class="btn"
                                href="<?= BASE_URL ?>/product.php?id=<?= (int)$p['id'] ?>"
                            >
                                View
                            </a>
                        </div>

                    </div>

                </article>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <p>No products found.</p>

    <?php endif; ?>

<?php endif; ?>

<?php require 'partials/footer.php'; ?>

