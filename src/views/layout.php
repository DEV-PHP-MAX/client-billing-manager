<?php /** Shared page layout. Expects $title and $content. */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Billing Manager') ?> · Client Billing Manager</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">
        <span class="logo">₿</span>
        <span>Client Billing Manager</span>
    </div>
    <nav>
        <a href="index.php?r=dashboard">Dashboard</a>
        <a href="index.php?r=clients">Clients</a>
        <a href="index.php?r=invoices">Invoices</a>
    </nav>
</header>

<main class="container">
    <?php if ($flash = getFlash()): ?>
        <div class="flash"><?= e($flash) ?></div>
    <?php endif; ?>

    <?= $content ?>
</main>

<footer class="footer">
    <span>Client Billing Manager — demo project by Max Gabriel · PHP + SQLite</span>
</footer>
</body>
</html>
