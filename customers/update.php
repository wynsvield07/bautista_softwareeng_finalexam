<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$pageTitle = 'Update Customer | Gacha Café';
$pageSubtitle = 'Edit customer details';
$basePath = '../';

include __DIR__ . '/../header.php';
include '../config/database.php';

$id = $_GET['id'];

if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $query = "UPDATE customers SET name=:name, email=:email WHERE customer_id=:id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    $username = $_SESSION['name'];
    $action = "Updated customer ID: " . $id;
    $log_query = "INSERT INTO activity_logs (username, action)
                  VALUES (:username, :action)";
    $log_stmt = $conn->prepare($log_query);
    $log_stmt->bindParam(':username', $username);
    $log_stmt->bindParam(':action', $action);
    $log_stmt->execute();

    echo '<div class="panel"><p class="small">Customer updated successfully.</p></div>';
}

$query = "SELECT * FROM customers WHERE customer_id=:id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':id', $id);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<section class="panel">
    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>

        <label>Email</label>
        <input type="text" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>

        <button type="submit" class="btn btn-primary">Update Customer</button>
    </form>
    <p class="small"><a href="read.php">Back to Customers</a></p>
</section>

<?php include __DIR__ . '/../footer.php'; ?>