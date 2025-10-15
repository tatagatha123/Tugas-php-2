<?php
session_start();

// Jika sudah login, langsung arahkan sesuai role
if (isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'superadmin':
            header("Location: superadmin.php");
            exit;
        case 'admin':
            header("Location: admin.php");
            exit;
        case 'user':
            header("Location: user.php");
            exit;
    }
}

// Simulasi data user (tanpa database)
$users = [
    'superadmin' => ['password' => '123', 'role' => 'superadmin'],
    'admin' => ['password' => '123', 'role' => 'admin'],
    'user'  => ['password' => '123', 'role' => 'user']
];

// Cek form login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (isset($users[$username]) && $users[$username]['password'] === $password) {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $users[$username]['role'];
        header("Location: " . $users[$username]['role'] . ".php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Role System</title>
</head>
<body>
    <h2>Form Login</h2>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p>Gunakan salah satu akun berikut:<br>
        <b>superadmin</b> / 123<br>
        <b>admin</b> / 123<br>
        <b>user</b> / 123
    </p>
</body>
</html>
