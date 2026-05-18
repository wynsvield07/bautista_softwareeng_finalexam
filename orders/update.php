<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$pageTitle = 'Update Order | Gacha Café';
$pageSubtitle = 'Edit order details';
$basePath = '../';

include __DIR__ . '/../header.php';
include '../config/database.php';

$id = $_GET['id'];

if ($_POST) {
    $order_name = $_POST['order_name'];
    $price = $_POST['price'];

    $query = "UPDATE orders SET order_name=:order_name, price=:price WHERE order_id=:id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':order_name', $order_name);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    $username = $_SESSION['name'];
    $action = "Updated order ID: " . $id;
    $log_query = "INSERT INTO activity_logs (username, action)
                  VALUES (:username, :action)";
    $log_stmt = $conn->prepare($log_query);
    $log_stmt->bindParam(':username', $username);
    $log_stmt->bindParam(':action', $action);
    $log_stmt->execute();

    echo '<div class="panel"><p class="small">Order updated successfully.</p></div>';
}

$query = "SELECT * FROM orders WHERE order_id=:id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':id', $id);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<section class="panel">
    <form method="POST">
        <label>Order Name</label>
        <input type="text" name="order_name" value="<?= htmlspecialchars($row['order_name']) ?>" required>

        <label>Price</label>
        <input type="text" name="price" value="<?= htmlspecialchars($row['price']) ?>" required>

        <button type="submit" class="btn btn-primary">Update Order</button>
    </form>
    <p class="small"><a href="read.php">Back to Orders</a></p>
</section>

<?php include __DIR__ . '/../footer.php'; ?>