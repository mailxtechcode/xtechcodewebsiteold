<?php
session_start();

// Session timeout (15 minutes)
$timeout = 900;

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

$_SESSION['LAST_ACTIVITY'] = time();


// Protect page
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require '../config/db.php';

// Pagination settings
$limit = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);
$offset = ($page - 1) * $limit;

// Total records
$totalStmt = $pdo->query("SELECT COUNT(*) FROM contact_leads");
$totalRecords = $totalStmt->fetchColumn();
$totalPages = ceil($totalRecords / $limit);


// Fetch contact leads
$stmt = $pdo->prepare("
    SELECT id, name, email, message, ip_address, created_at
    FROM contact_leads
    ORDER BY id DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$leads = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - XTech Code</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .header {
            background: #222;
            color: #fff;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .container {
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            vertical-align: top;
        }
        th {
            background: #333;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .logout {
            color: #fff;
            text-decoration: none;
            background: #d9534f;
            padding: 6px 12px;
            border-radius: 4px;
        }
        .logout:hover {
            background: #c9302c;
        }
        .no-data {
            text-align: center;
            padding: 20px;
            background: #fff;
        }
    </style>
</head>
<body>

<div class="header">
    <h3>Contact Form Submissions</h3>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="container">

<?php if (empty($leads)): ?>
    <div class="no-data">No submissions yet.</div>
<?php else: ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>IP Address</th>
            <th>Date</th>
			<th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($leads as $row): ?>
        <tr>
            <td><?= (int)$row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
            <td><?= htmlspecialchars($row['ip_address']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
			<td><form method="post" action="delete.php" onSubmit="return confirm('Are you sure you want to delete this entry?');">
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
        <button type="submit" style="background:#d9534f;color:#fff;border:none;padding:6px 10px;cursor:pointer;">
            Delete
        </button>
    </form>
</td>

        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($totalPages > 1): ?>
<div style="margin-top:15px;text-align:center;">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <?php if ($i == $page): ?>
            <strong style="margin:0 5px;"><?= $i ?></strong>
        <?php else: ?>
            <a href="?page=<?= $i ?>" style="margin:0 5px;text-decoration:none;">
                <?= $i ?>
            </a>
        <?php endif; ?>
    <?php endfor; ?>
</div>
<?php endif; ?>


<?php endif; ?>

</div>

</body>
</html>
