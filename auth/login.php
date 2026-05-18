<?php
session_start();

$pageTitle = 'Login | Gacha Café';
$pageSubtitle = 'Sign in to your Gacha Café account';
$basePath = '../';

include __DIR__ . '/../header.php';
include '../config/database.php';

if ($_POST) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = :email";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['first_name'];
        header("Location: ../index.php");
        exit();
    } else {
        echo '<div class="panel"><p class="small">Invalid login. Please check your email and password.</p></div>';
    }
}
?>

<section class="panel">
    <form method="POST">
        <label>Email</label>
        <input type="text" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    <p class="small">Don&rsquo;t have an account? <a href="register.php">Register</a></p>
</section>

<?php include __DIR__ . '/../footer.php'; ?>