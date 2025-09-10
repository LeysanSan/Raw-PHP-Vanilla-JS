<?php
session_start();
require __DIR__ . '/../src/db.php';

// Require login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// If logged in as a student, show only their results
if ($_SESSION['role'] === 'student') {
    $stmt = $pdo->prepare("SELECT * FROM results WHERE student_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
} else {
    // Admin/staff can see all results
    $stmt = $pdo->query("SELECT * FROM results ORDER BY id ASC");
}
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Results</title>
</head>

<body>
    <h1>Results</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Exam</th>
            <th>Subject</th>
            <th>Marks</th>
            <th>Max Marks</th>
            <th>Status</th>
        </tr>
        <?php foreach ($results as $r): ?>
            <?php
            // Derive Pass/Fail from marks
            $status = ($r['marks'] >= 40) ? "Pass" : "Fail";
            ?>
            <tr>
                <td><?= htmlspecialchars($r['id']) ?></td>
                <td><?= htmlspecialchars($r['student_id']) ?></td>
                <td><?= htmlspecialchars($r['exam_name']) ?></td>
                <td><?= htmlspecialchars($r['subject']) ?></td>
                <td><?= htmlspecialchars($r['marks']) ?></td>
                <td><?= htmlspecialchars($r['max_marks']) ?></td>
                <td><?= $status ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <a href="dashboard.php">Back to Dashboard</a>
</body>

</html>