<?php
require_once 'functions.php';
require_auth();
$user = current_user();
$users = pdo()->query('SELECT id,name,email,created_at FROM users ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Users | CRM</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="users.css">
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div class="brand">CRM • Users</div>
      <div class="actions">
        <a class="btn" href="dashboard.php">← Dashboard</a>
        <a class="btn" href="create_ticket.php">＋ Create Ticket</a>
      </div>
    </div>

    <div class="card">
      <h3 style="margin:0 0 8px 0">Users</h3>

      <table>
        <thead>
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Created At</th></tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?php echo e($u['id']); ?></td>
              <td><?php echo e($u['name']); ?></td>
              <td class="small"><?php echo e($u['email']); ?></td>
              <td class="small"><?php echo e($u['created_at']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <?php if (empty($users)): ?>
        <p class="small" style="margin-top:12px;color:rgba(255,255,255,0.7)">No users found.</p>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>

