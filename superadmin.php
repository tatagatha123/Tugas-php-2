<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Superadmin Dashboard</title>
</head>
<body>
    <h2>Halo, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
    <p>Selamat datang di halaman superadmin.</p>

    <form method="POST" action="logout.php">
        <button type="submit">Logout</button>
    </form>
</body>
</html>
