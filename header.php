<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Gacha Café';
}
if (!isset($pageSubtitle)) {
    $pageSubtitle = '';
}
if (!isset($basePath)) {
    $basePath = '';
}
$loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath) ?>styles.css">
</head>
<body>
    <header class="site-header">
        <div class="brand">
            <span class="logo">GC</span>
            <h1>Gacha Café</h1>
        </div>
        <nav class="nav">
            <a href="<?= htmlspecialchars($basePath) ?>index.php">Home</a>
            <?php if ($loggedIn): ?>
                <a href="<?= htmlspecialchars($basePath) ?>customers/read.php">Customers</a>
                <a href="<?= htmlspecialchars($basePath) ?>orders/read.php">Orders</a>
                <a href="<?= htmlspecialchars($basePath) ?>activity_logs.php">Logs</a>
                <a href="<?= htmlspecialchars($basePath) ?>auth/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?= htmlspecialchars($basePath) ?>auth/login.php">Login</a>
                <a href="<?= htmlspecialchars($basePath) ?>auth/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="container">
        <?php if ($pageSubtitle !== '') : ?>
            <section class="panel">
                <h2><?= htmlspecialchars($pageSubtitle) ?></h2>
            </section>
        <?php endif; ?>
