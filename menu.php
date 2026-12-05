<?php
require_once __DIR__ . '/includes/db_connect.php';
$pageTitle = 'Our Menu';
$items = [];
try { $items = $pdo->query("SELECT * FROM menu_items ORDER BY category, item_name")->fetchAll(); }
catch (PDOException $e) { $dbError = true; }
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><span class="eyebrow">MADE FRESH FOR YOU</span><h1>Our Menu</h1><p>Explore satisfying favourites and discover your next meal.</p></section>
<section class="section">
  <div class="menu-tools"><input type="search" id="menuSearch" placeholder="Search meals..." aria-label="Search meals">
    <div class="filter-row"><button class="filter-btn active" data-filter="all">All</button><button class="filter-btn" data-filter="Main Course">Main Course</button><button class="filter-btn" data-filter="Snacks">Snacks</button><button class="filter-btn" data-filter="Drinks">Drinks</button><button class="filter-btn" data-filter="Desserts">Desserts</button></div>
  </div>
  <?php if (empty($items)): ?>
    <p class="notice">No menu items found. Import <strong>database/restaurant_db.sql</strong> in phpMyAdmin, then refresh this page.</p>
  <?php else: ?>
  <div class="food-grid menu-grid" id="menuGrid">
    <?php foreach ($items as $item): ?>
    <article class="food-card menu-item" data-category="<?php echo htmlspecialchars($item['category']); ?>" data-name="<?php echo htmlspecialchars(strtolower($item['item_name'].' '.$item['description'])); ?>">
      <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
      <div class="food-card-body"><span class="tag"><?php echo htmlspecialchars($item['category']); ?></span><h3><?php echo htmlspecialchars($item['item_name']); ?></h3><p><?php echo htmlspecialchars($item['description']); ?></p><strong><?php echo number_format((float)$item['price'], 0); ?> RWF</strong></div>
    </article>
    <?php endforeach; ?>
  </div><p class="empty-state" id="emptyState" hidden>No meals match your search.</p>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
