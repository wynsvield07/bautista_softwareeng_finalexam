<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$pageTitle = 'Customers | Gacha Café';
$pageSubtitle = 'Customer records and management';
$basePath = '../';

include __DIR__ . '/../header.php';
include '../config/database.php';

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$query = "SELECT customers.*, users.first_name 
          FROM customers
          LEFT JOIN users ON customers.added_by = users.user_id
          WHERE customers.name LIKE :search
          OR customers.email LIKE :search";

$stmt = $conn->prepare($query);
$searchTerm = "%$search%";
$stmt->bindParam(':search', $searchTerm);
$stmt->execute();

if ($search === "") {
    $query = "SELECT customers.*, users.first_name 
              FROM customers
              LEFT JOIN users ON customers.added_by = users.user_id";
    $stmt = $conn->prepare($query);
    $stmt->execute();
}
?>

<section class="panel">
    <form method="GET" class="card">
        <label>Search customers</label>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name or email">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Added By</th>
            <th>Last Updated</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
        <tr>
            <td><?= htmlspecialchars($row['customer_id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['first_name']) ?></td>
            <td><?= htmlspecialchars($row['last_updated']) ?></td>
            <td>
                <a href="update.php?id=<?= $row['customer_id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['customer_id'] ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <div style="margin-top:18px;">
        <a class="btn btn-primary" href="create.php">Add Customer</a>
    </div>
</section>

<?php include __DIR__ . '/../footer.php'; ?>