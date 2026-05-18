<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$pageTitle = 'Orders | Gacha Café';
$pageSubtitle = 'Track and manage every order';
$basePath = '../';

include __DIR__ . '/../header.php';
include '../config/database.php';

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$query = "SELECT orders.*, customers.name, users.first_name 
          FROM orders 
          JOIN customers ON orders.customer_id = customers.customer_id
          LEFT JOIN users ON orders.added_by = users.user_id
          WHERE orders.order_name LIKE :search";

$stmt = $conn->prepare($query);
$searchTerm = "%$search%";
$stmt->bindParam(':search', $searchTerm);
$stmt->execute();

if ($search === "") {
    $query = "SELECT orders.*, customers.name, users.first_name 
              FROM orders 
              JOIN customers ON orders.customer_id = customers.customer_id
              LEFT JOIN users ON orders.added_by = users.user_id";
    $stmt = $conn->prepare($query);
    $stmt->execute();
}
?>

<section class="panel">
    <form method="GET" class="card">
        <label>Search orders</label>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by order name">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Order</th>
            <th>Price</th>
            <th>Customer</th>
            <th>Added By</th>
            <th>Last Updated</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
        <tr>
            <td><?= htmlspecialchars($row['order_id']) ?></td>
            <td><?= htmlspecialchars($row['order_name']) ?></td>
            <td><?= htmlspecialchars($row['price']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['first_name']) ?></td>
            <td><?= htmlspecialchars($row['last_updated']) ?></td>
            <td>
                <a href="update.php?id=<?= $row['order_id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['order_id'] ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <div style="margin-top:18px;">
        <a class="btn btn-primary" href="create.php">Add Order</a>
    </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>