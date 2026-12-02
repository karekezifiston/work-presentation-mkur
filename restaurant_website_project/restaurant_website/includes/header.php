<?php
$pageTitle = $pageTitle ?? 'Savanna Table | Kigali';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Savanna Table — fresh food, warm hospitality and memorable dining in Kigali.">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="index.php"><span class="brand-mark">S</span><span>Savanna<span class="brand-light">Table</span><small>FOOD • PEOPLE • CULTURE</small></span></a>
        <button class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
        <nav class="main-nav">
            <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
            <a class="<?= $currentPage === 'menu.php' ? 'active' : '' ?>" href="menu.php">Our Menu</a>
            <a class="<?= $currentPage === 'about.php' ? 'active' : '' ?>" href="about.php">About Us</a>
            <a class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact</a>
            <a class="nav-cta" href="reservation.php">Book a Table</a>
        </nav>
    </div>
</header>
<main>
