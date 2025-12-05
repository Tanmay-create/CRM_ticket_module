<?php
require_once 'functions.php';
require_auth();
$user = current_user();
$id = intval($_GET['id'] ?? 0);

if (!is_assignee($id, $user['id'])) {
    echo 'Access denied. Only assignee can update status.'; exit;
}

$stmt = pdo()->prepare('SELECT * FROM tickets WHERE id = ?');
$stmt->execute([$id]);
$ticket = $stmt->fetch();
if (!$ticket) { echo 'Not found'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? $ticket['status'];
    $completed_at = null;
    if ($status === 'completed') $completed_at = date('Y-m-d H:i:s');
    $stmt = pdo()->prepare('UPDATE tickets SET status = ?, completed_at = ? WHERE id = ?');
    $stmt->execute([$status, $completed_at, $id]);
    header('Location: view_ticket.php?id=' . $id);
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Update Status | CRM</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="update_status.css">
</head>
<body>
  <div class="card">
    <h2>Update Status</h2>

    <form method="post">
      <label>Status</label>
      <select name="status">
        <option value="pending" <?php echo $ticket['status']=='pending'?'selected':''; ?>>pending</option>
        <option value="inprogress" <?php echo $ticket['status']=='inprogress'?'selected':''; ?>>inprogress</option>
        <option value="completed" <?php echo $ticket['status']=='completed'?'selected':''; ?>>completed</option>
        <option value="onhold" <?php echo $ticket['status']=='onhold'?'selected':''; ?>>onhold</option>
      </select>

      <div style="margin-top:18px">
        <button class="btn" type="submit">Update Status</button>
        <a class="back" href="view_ticket.php?id=<?php echo e($ticket['id']); ?>">Back</a>
      </div>
    </form>
  </div>
</body>
</html>
