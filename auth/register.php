<?php
session_start();

$pageTitle = 'Register | Gacha Café';
$pageSubtitle = 'Create your Gacha Café account';
$basePath = '../';

include __DIR__ . '/../header.php';
include '../config/database.php';

if ($_POST) {
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ) {
        echo '<div class="panel"><p class="small">Password must be at least 8 characters with uppercase, lowercase, and number.</p></div>';
    } else {
        $password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (first_name, last_name, email, password)
                  VALUES (:fname, :lname, :email, :password)";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':fname', $fname);
        $stmt->bindParam(':lname', $lname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->execute();

        echo '<div class="panel"><p class="small">Registered successfully! <a href="login.php">Login now</a>.</p></div>';
    }
}
?>

<section class="panel">
    <form method="POST">
        <label>First Name</label>
        <input type="text" name="first_name" required>

        <label>Last Name</label>
        <input type="text" name="last_name" required>

        <label>Email</label>
        <input type="text" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn btn-primary">Register</button>
    </form>
    <p class="small">Already have an account? <a href="login.php">Login</a></p>
</section>

<?php include __DIR__ . '/../footer.php'; ?>