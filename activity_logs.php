<?php
session_start();

// 🔒 Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

include 'config/database.php';

$query = "SELECT * FROM activity_logs ORDER BY log_id DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - Gacha Café</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="site-header">
        <div class="brand">
            <span class="logo">GC</span>
            <h1>Gacha Café</h1>
        </div>
        <nav class="nav">
            <a href="index.php">Home</a>
            <a href="customers/read.php">Customers</a>
            <a href="orders/read.php">Orders</a>
            <a href="activity_logs.php">Logs</a>
            <a href="auth/logout.php">Logout</a>
        </nav>
    </header>

    <main class="container">
        <section class="panel">
            <h2>Activity Logs</h2>
            <table class="logs-table">
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Action</th>
                    <th>Date</th>
                </tr>
                <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['log_id']) ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['action']) ?></td>
                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                </tr>
                <?php } ?>
            </table>
        </section>
    </main>
</body>
</html>