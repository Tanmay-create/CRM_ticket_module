<?php
require_once 'functions.php';
require_guest();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    // Basic validation
    if ($name === '' || $email === '' || $password === '') {
        flash('Please fill all required fields.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('Invalid email.');
    } elseif ($password !== $confirm) {
        flash('Passwords do not match.');
    } else {
        // Check existing email
        $stmt = pdo()->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            flash('Email already registered.');
        } else {
            // Insert user with password_hash
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = pdo()->prepare('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)');
            $stmt->execute([$name,$email,$hash]);
            $_SESSION['user_id'] = pdo()->lastInsertId();
            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Register | CRM</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="register.css">
</head>

<body>

<div class="card">
    <h2>Create Account</h2>

    <?php if ($m = flash()): ?>
        <div class="error-box"><?php echo e($m); ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Name</label>
        <input name="name" required>

        <label>Email</label>
        <input name="email" type="email" required>

        <label>Password</label>
        <input name="password" type="password" required>

        <label>Confirm Password</label>
        <input name="confirm" type="password" required>

        <button type="submit">Register</button>

        <p class="link">Already have an account?
            <a href="login.php">Login</a>
        </p>
    </form>
</div>

</body>
</html>

