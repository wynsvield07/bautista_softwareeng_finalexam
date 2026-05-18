<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$pageTitle = 'Add Order | Gacha Café';
$pageSubtitle = 'Create a new order';
$basePath = '../';

include __DIR__ . '/../header.php';
include '../config/database.php';

$customers = $conn->query("SELECT * FROM customers")->fetchAll(PDO::FETCH_ASSOC);

if ($_POST) {
    $order_name = $_POST['order_name'];
    $price = $_POST['price'];
    $customer_id = $_POST['customer_id'];
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO orders (order_name, price, customer_id, added_by)
              VALUES (:order_name, :price, :customer_id, :user_id)";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':order_name', $order_name);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();

    $username = $_SESSION['name'];
    $action = "Inserted order: " . $order_name;
    $log_query = "INSERT INTO activity_logs (username, action)
                  VALUES (:username, :action)";
    $log_stmt = $conn->prepare($log_query);
    $log_stmt->bindParam(':username', $username);
    $log_stmt->bindParam(':action', $action);
    $log_stmt->execute();

    echo '<div class="panel"><p class="small">Order added successfully.</p></div>';
}
?>

<section class="panel">
    <form method="POST">
        <label>Order Name</label>
        <input type="text" name="order_name" required>

        <label>Price</label>
        <input type="text" name="price" required>

        <label>Customer</label>
        <select name="customer_id" required>
            <?php foreach ($customers as $c) { ?>
                <option value="<?= htmlspecialchars($c['customer_id']) ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php } ?>
        </select>

        <button type="submit" class="btn btn-primary">Add Order</button>
    </form>
    <p class="small"><a href="read.php">Back to Orders</a></p>
</section>

<?php include __DIR__ . '/../footer.php'; ?>