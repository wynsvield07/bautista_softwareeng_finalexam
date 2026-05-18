<?php
session_start();

// 🔒 Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

include 'config/database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gacha Café System</title>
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
            <h2>Welcome Back</h2>
            <p class="small">Hello, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong>. Your Gacha Café dashboard is ready.</p>
        </section>

        <section class="panel">
            <h2>Customer Records</h2>
            <?php
            $query = "SELECT customers.*, users.first_name 
                      FROM customers
                      LEFT JOIN users ON customers.added_by = users.user_id";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            ?>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Added By</th>
                    <th>Last Updated</th>
                </tr>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['customer_id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['first_name']) ?></td>
                    <td><?= htmlspecialchars($row['last_updated']) ?></td>
                </tr>
                <?php } ?>
            </table>
        </section>

        <section class="panel">
            <h2>Order Records</h2>
            <?php
            $query = "SELECT orders.*, customers.name AS customer_name, users.first_name 
                      FROM orders
                      JOIN customers ON orders.customer_id = customers.customer_id
                      LEFT JOIN users ON orders.added_by = users.user_id";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            ?>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Order</th>
                    <th>Price</th>
                    <th>Customer</th>
                    <th>Added By</th>
                    <th>Last Updated</th>
                </tr>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['order_id']) ?></td>
                    <td><?= htmlspecialchars($row['order_name']) ?></td>
                    <td><?= htmlspecialchars($row['price']) ?></td>
                    <td><?= htmlspecialchars($row['customer_name']) ?></td>
                    <td><?= htmlspecialchars($row['first_name']) ?></td>
                    <td><?= htmlspecialchars($row['last_updated']) ?></td>
                </tr>
                <?php } ?>
            </table>
        </section>
    </main>
</body>
</html>