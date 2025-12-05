<?php
require_once 'functions.php';
require_auth();
$user = current_user();

$id = intval($_GET['id'] ?? 0);
$stmt = pdo()->prepare('SELECT t.*, u.name as author_name, a.name as assignee_name FROM tickets t JOIN users u ON u.id=t.created_by LEFT JOIN users a ON a.id=t.assigned_to WHERE t.id = ?');
$stmt->execute([$id]);
$ticket = $stmt->fetch();
if (!$ticket) {
    echo 'Ticket not found'; exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>View Ticket | CRM</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="view_ticket.css">
</head>

<body>

<div class="container">

    <h2><?php echo e($ticket['name']); ?></h2>

    <!-- Description -->
    <div class="section">
        <div class="section-title">Description</div>
        <div class="text-box"><?php echo nl2br(e($ticket['description'])); ?></div>
    </div>

    <!-- Status -->
    <div class="section">
        <div class="section-title">Status</div>
        <div class="text-box">
            <span class="badge <?php echo e($ticket['status']); ?>">
                <?php echo e($ticket['status']); ?>
            </span>
        </div>
    </div>

    <!-- Author / Assignee -->
    <div class="section">
        <div class="section-title">People</div>
        <div class="text-box">
            <strong>Author:</strong> <?php echo e($ticket['author_name']); ?><br>
            <strong>Assignee:</strong> <?php echo e($ticket['assignee_name'] ?? 'Unassigned'); ?>
        </div>
    </div>

    <!-- File -->
    <?php if ($ticket['file_path']): ?>
    <div class="section">
        <div class="section-title">Attached File</div>
        <a class="file-link" href="<?php echo e($ticket['file_path']); ?>" target="_blank">📎 Download File</a>
    </div>
    <?php endif; ?>

    <!-- Actions -->
    <div class="actions">
        <?php if (is_author($ticket['id'], $user['id'])): ?>
            <a class="btn" href="edit_ticket.php?id=<?php echo e($ticket['id']); ?>">✏ Edit Ticket</a>
            <a class="btn" href="assign_ticket.php?id=<?php echo e($ticket['id']); ?>">👤 Assign</a>
        <?php endif; ?>

        <?php if (is_assignee($ticket['id'], $user['id'])): ?>
            <a class="btn" href="update_status.php?id=<?php echo e($ticket['id']); ?>">🔄 Update Status</a>
        <?php endif; ?>

        <a class="btn" href="dashboard.php">⬅ Back</a>
    </div>

</div>

</body>
</html>

