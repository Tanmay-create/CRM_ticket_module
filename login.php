<?php
require_once 'functions.php';
require_guest();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = pdo()->prepare('SELECT id,password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        header('Location: dashboard.php');
        exit;
    } else {
        flash('Invalid credentials.');
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Login | CRM</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="login.css">
</head>

<body>

<div class="card">
    <h2>Login</h2>

    <?php if ($m = flash()): ?>
        <div class="error-box"><?php echo e($m); ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Email</label>
        <input name="email" type="email" required>

        <label>Password</label>
        <input name="password" type="password" required>

        <button type="submit">Login</button>

        <p class="link">No account?
            <a href="register.php">Register</a>
        </p>
    </form>
</div>

</body>
</html>

