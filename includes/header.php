<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="NTWALI Hub - delicious food, warm hospitality and memorable dining in Kigali.">
  <title><?php echo htmlspecialchars($pageTitle ?? 'Home'); ?> | NTWALI Hub</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header"><div class="nav-wrap">
  <a class="brand" href="index.php"><span class="brand-mark">N</span><span>NTWALI <small>HUB</small></span></a>
  <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
  <nav class="main-nav" id="mainNav">
    <a class="<?php echo $currentPage==='index.php'?'active':''; ?>" href="index.php">Home</a>
    <a class="<?php echo $currentPage==='menu.php'?'active':''; ?>" href="menu.php">Our Menu</a>
    <a class="<?php echo $currentPage==='about.php'?'active':''; ?>" href="about.php">About Us</a>
    <a class="<?php echo $currentPage==='contact.php'?'active':''; ?>" href="contact.php">Contact</a>
    <a class="nav-cta <?php echo $currentPage==='reservation.php'?'active':''; ?>" href="reservation.php">Reserve a table</a>
  </nav>
</div></header>
<main>
