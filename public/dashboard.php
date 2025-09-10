<?php
require __DIR__ . '/../src/auth.php';
require_login();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>
    <h2>Welcome, <?= htmlspecialchars($_SESSION['role']) ?></h2>

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="students.php">Manage Students</a><br>
    <?php endif; ?>

    <?php if ($_SESSION['role'] === 'student'): ?>
        <a href="results.php">View Results</a><br>
    <?php endif; ?>

    <a href="logout.php">Logout</a>
</body>

</html>