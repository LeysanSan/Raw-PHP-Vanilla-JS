<?php
session_start();
require __DIR__ . '/../src/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM fees ORDER BY id ASC");
$fees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Fees</title>
</head>

<body>
    <h1>Fees</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Amount</th>
            <th>Due Date</th>
            <th>Status</th>
        </tr>
        <?php foreach ($fees as $f): ?>
            <tr>
                <td><?= htmlspecialchars($f['id']) ?></td>
                <td><?= htmlspecialchars($f['student_id']) ?></td>
                <td><?= htmlspecialchars($f['amount']) ?></td>
                <td><?= htmlspecialchars($f['due_date']) ?></td>
                <td><?= htmlspecialchars($f['status']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</body>

</html>