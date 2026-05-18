<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit();

}

include '../config/database.php';

$id = $_GET['id'];

$query = "DELETE FROM customers WHERE customer_id=:id";

$stmt = $conn->prepare($query);

$stmt->bindParam(':id', $id);

$stmt->execute();

$username = $_SESSION['name'];

$action = "Deleted customer ID: " . $id;

$log_query = "INSERT INTO activity_logs (username, action)
              VALUES (:username, :action)";

$log_stmt = $conn->prepare($log_query);

$log_stmt->bindParam(':username', $username);

$log_stmt->bindParam(':action', $action);

$log_stmt->execute();



header("Location: read.php");

?>