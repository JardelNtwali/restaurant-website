<?php
require_once __DIR__ . '/includes/db_connect.php';
$pageTitle = 'Welcome';
$featured = [];
try {
    $stmt = $pdo->query("SELECT * FROM menu_items ORDER BY id DESC LIMIT 3");
    $featured = $stmt->fetchAll();
} catch (PDOException $e) { $featured = []; }
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-content">
    <span class="eyebrow">GOOD FOOD · GOOD MOMENTS</span>
    <h1>Welcome to <span>NTWALI Hub</span></h1>
    <p>A warm place for delicious meals, memorable moments and genuine hospitality.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="menu.php">Explore our menu</a>
      <a class="btn btn-outline" href="reservation.php">Book a table</a>
    </div>
  </div>
  <div class="hero-note"><strong>Freshly prepared</strong><span>Made with care, served with love.</span></div>
</section>
<section class="section intro-grid">
  <div>
    <span class="eyebrow">A PLACE TO ENJOY</span>
    <h2>More than a meal.<br><em>It's an experience.</em></h2>
  </div>
  <p>At NTWALI Hub, we bring people together around thoughtfully prepared food. Whether you are meeting friends, sharing a family meal or taking a quiet break, there is always a seat waiting for you.</p>
</section>
<section class="section soft-section">
  <div class="section-heading">
    <div><span class="eyebrow">FROM OUR KITCHEN</span><h2>Guest favourites</h2></div>
    <a class="text-link" href="menu.php">View full menu →</a>
  </div>
  <div class="food-grid">
    <?php if ($featured): foreach ($featured as $item): ?>
      <article class="food-card">
        <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
        <div class="food-card-body"><span class="tag"><?php echo htmlspecialchars($item['category']); ?></span><h3><?php echo htmlspecialchars($item['item_name']); ?></h3><p><?php echo htmlspecialchars($item['description']); ?></p><strong><?php echo number_format((float)$item['price'], 0); ?> RWF</strong></div>
      </article>
    <?php endforeach; else: ?>
      <p class="notice">Add menu items using the database/restaurant_db.sql file to display featured meals here.</p>
    <?php endif; ?>
  </div>
</section>
<section class="cta-band"><div><span class="eyebrow">YOUR TABLE IS WAITING</span><h2>Make time for something delicious.</h2></div><a class="btn btn-light" href="reservation.php">Reserve now</a></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
