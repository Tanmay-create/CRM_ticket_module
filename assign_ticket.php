<?php
require_once 'functions.php';
require_auth();
$user = current_user();
$id = intval($_GET['id'] ?? 0);

if (!is_author($id, $user['id'])) {
    echo 'Access denied.'; exit;
}

// fetch ticket & users list
$stmt = pdo()->prepare('SELECT * FROM tickets WHERE id = ?');
$stmt->execute([$id]);
$ticket = $stmt->fetch();
if (!$ticket) { echo 'Not found'; exit; }

$users = pdo()->query('SELECT id,name FROM users ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $assigned_to = intval($_POST['assigned_to'] ?? 0) ?: null;
    if ($assigned_to === $user['id']) $assigned_to = $user['id']; // author can assign to self if needed
    $stmt = pdo()->prepare('UPDATE tickets SET assigned_to = ?, assigned_at = NOW() WHERE id = ?');
    $stmt->execute([$assigned_to, $id]);
    header('Location: view_ticket.php?id=' . $id);
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Assign Ticket | CRM</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="assign_ticket.css">
</head>

<body>

<div class="card">
    <h2>Assign Ticket</h2>

    <form method="post">

        <label>Assign To:</label>
        <select name="assigned_to">
            <option value="">-- Unassigned --</option>
            <?php foreach ($users as $u): ?>
            <option value="<?php echo e($u['id']); ?>"
                <?php echo ($ticket['assigned_to']==$u['id'])?'selected':''; ?>>
                <?php echo e($u['name']); ?>
            </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Save Assignment</button>

        <p class="back-link">
            <a href="view_ticket.php?id=<?php echo e($ticket['id']); ?>">Back</a>
        </p>
    </form>
</div>

</body>
</html>

