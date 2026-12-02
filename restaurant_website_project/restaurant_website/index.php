<?php
require_once __DIR__ . '/includes/db_connect.php';
$pageTitle = 'Home | Savanna Table';
$stmt = $pdo->query("SELECT * FROM menu_items ORDER BY id ASC LIMIT 3");
$featuredItems = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <span class="eyebrow">A TASTE OF KIGALI</span>
        <h1>Gather around<br><em>something good.</em></h1>
        <p>Fresh ingredients, bold flavours and a seat waiting just for you.</p>
        <div class="hero-actions"><a class="btn btn-primary" href="menu.php">Explore our menu</a><a class="btn btn-outline" href="reservation.php">Reserve a table</a></div>
    </div>
    <div class="hero-note">FRESHLY PREPARED • LOCALLY INSPIRED</div>
</section>
<section class="section intro-section">
    <div class="container intro-grid">
        <div><span class="eyebrow">WELCOME TO SAVANNA TABLE</span><h2>More than a meal.<br><em>A place to belong.</em></h2></div>
        <div><p class="lead">At Savanna Table, we celebrate the joy of sharing food. Our kitchen brings together local inspiration and familiar favourites, prepared with care and served with genuine hospitality.</p><a class="text-link" href="about.php">Discover our story →</a></div>
    </div>
</section>
<section class="section soft-section">
    <div class="container">
        <div class="section-heading"><div><span class="eyebrow">FROM OUR KITCHEN</span><h2>Guest favourites</h2></div><a class="text-link" href="menu.php">View full menu →</a></div>
        <div class="menu-grid">
            <?php foreach ($featuredItems as $item): ?>
            <article class="food-card">
                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['item_name']) ?>">
                <div class="food-card-body"><span class="food-category"><?= htmlspecialchars($item['category']) ?></span><h3><?= htmlspecialchars($item['item_name']) ?></h3><p><?= htmlspecialchars($item['description']) ?></p><strong><?= number_format((float)$item['price'], 0) ?> RWF</strong></div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="cta-band"><div class="container cta-inner"><div><span class="eyebrow">YOUR TABLE IS READY</span><h2>Make room for a good moment.</h2></div><a class="btn btn-light" href="reservation.php">Book your table</a></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
