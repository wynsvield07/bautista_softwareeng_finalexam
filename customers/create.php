<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$pageTitle = 'Add Customer | Gacha Café';
$pageSubtitle = 'Create a new customer';
$basePath = '../';

include __DIR__ . '/../header.php';
include '../config/database.php';

if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO customers (name, email, added_by)
              VALUES (:name, :email, :user_id)";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();

    $username = $_SESSION['name'];
    $action = "Inserted customer: " . $name;
    $log_query = "INSERT INTO activity_logs (username, action)
                  VALUES (:username, :action)";
    $log_stmt = $conn->prepare($log_query);
    $log_stmt->bindParam(':username', $username);
    $log_stmt->bindParam(':action', $action);
    $log_stmt->execute();

    echo '<div class="panel"><p class="small">Customer added successfully.</p></div>';
}
?>

<section class="panel">
    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="text" name="email" required>

        <button type="submit" class="btn btn-primary">Add Customer</button>
    </form>
    <p class="small"><a href="read.php">Back to Customers</a></p>
</section>

<?php include __DIR__ . '/../footer.php'; ?>