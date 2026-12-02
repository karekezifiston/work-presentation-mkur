<?php
require_once __DIR__ . '/includes/db_connect.php';
$pageTitle = 'Our Menu | Savanna Table';
$items = $pdo->query("SELECT * FROM menu_items ORDER BY category, item_name")->fetchAll();
$categories = array_values(array_unique(array_column($items, 'category')));
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">MADE FRESH, SERVED WITH LOVE</span><h1>Our Menu</h1><p>Explore the flavours coming out of our kitchen.</p></div></section>
<section class="section"><div class="container">
    <div class="menu-tools"><input type="search" id="menuSearch" placeholder="Search dishes..." aria-label="Search menu items"><div class="filter-row"><button class="filter-btn active" data-filter="all">All</button><?php foreach ($categories as $category): ?><button class="filter-btn" data-filter="<?= htmlspecialchars(strtolower($category)) ?>"><?= htmlspecialchars($category) ?></button><?php endforeach; ?></div></div>
    <div class="menu-grid menu-page-grid" id="menuGrid">
    <?php foreach ($items as $item): ?>
        <article class="food-card menu-item" data-category="<?= htmlspecialchars(strtolower($item['category'])) ?>" data-name="<?= htmlspecialchars(strtolower($item['item_name'])) ?>">
            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['item_name']) ?>">
            <div class="food-card-body"><span class="food-category"><?= htmlspecialchars($item['category']) ?></span><h3><?= htmlspecialchars($item['item_name']) ?></h3><p><?= htmlspecialchars($item['description']) ?></p><strong><?= number_format((float)$item['price'], 0) ?> RWF</strong></div>
        </article>
    <?php endforeach; ?>
    </div><p class="empty-state" id="noResults" hidden>No dishes match your search. Try another name or category.</p>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
