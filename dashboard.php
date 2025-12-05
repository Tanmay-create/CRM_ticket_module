<?php
require_once 'functions.php';
require_auth();
$user = current_user();

// Fetch tickets that user created OR is assigned to (but not others)
$stmt = pdo()->prepare('SELECT t.*, u.name as author_name, a.name as assignee_name
    FROM tickets t
    JOIN users u ON u.id = t.created_by
    LEFT JOIN users a ON a.id = t.assigned_to
    WHERE (t.created_by = ? OR t.assigned_to = ? ) AND t.deleted_at IS NULL
    ORDER BY t.created_at DESC');
$stmt->execute([$user['id'], $user['id']]);
$tickets = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Dashboard | CRM</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="dashboard.css">
</head>
<body>
  <div class="wrap">
    <div class="top">
      <div>
        <div class="brand">CRM Dashboard</div>
        <div class="meta">Welcome, <?php echo e($user['name']); ?> • <a style="color:#fff;text-decoration:underline" href="logout.php">Logout</a></div>
      </div>
      <div class="controls">
        <a class="btn" href="create_ticket.php">＋ Create Ticket</a>
        <a class="btn" href="users.php">Users</a>
      </div>
    </div>

    <div class="grid">
      <div class="main card">
        <h3 style="margin:0 0 8px 0">Your Tickets</h3>

        <?php if (!$tickets): ?>
          <p style="opacity:.9">No tickets found.</p>
        <?php else: ?>
          <table>
            <thead>
              <tr><th>ID</th><th>Name</th><th>Status</th><th>Author</th><th>Assignee</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php foreach ($tickets as $t): ?>
                <tr>
                  <td><?php echo e($t['id']); ?></td>
                  <td><?php echo e($t['name']); ?></td>
                  <td><span class="badge <?php echo e($t['status']); ?>"><?php echo e($t['status']); ?></span></td>
                  <td><?php echo e($t['author_name']); ?></td>
                  <td><?php echo e($t['assignee_name'] ?? '—'); ?></td>
                  <td class="actions">
                    <a href="view_ticket.php?id=<?php echo e($t['id']); ?>">View</a>
                    <?php if (is_author($t['id'], $user['id'])): ?>
                      | <a href="edit_ticket.php?id=<?php echo e($t['id']); ?>">Edit</a>
                      | <a href="assign_ticket.php?id=<?php echo e($t['id']); ?>">Assign</a>
                    <?php endif; ?>
                    <?php if (is_assignee($t['id'], $user['id'])): ?>
                      | <a href="update_status.php?id=<?php echo e($t['id']); ?>">Update Status</a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>

      </div>

      <aside class="side card">
        <h4 style="margin:0 0 10px 0">Quick Stats</h4>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <?php
            $cPending=0;$cIn=0;$cDone=0;$cHold=0;
            foreach($tickets as $tt){
              if($tt['status']=='pending')$cPending++;
              if($tt['status']=='inprogress')$cIn++;
              if($tt['status']=='completed')$cDone++;
              if($tt['status']=='onhold')$cHold++;
            }
          ?>
          <div style="background:rgba(255,255,255,0.03);padding:10px;border-radius:10px;width:100%;display:flex;justify-content:space-between">
            <div>Pending</div><div class="badge pending"><?php echo e($cPending); ?></div>
          </div>
          <div style="background:rgba(255,255,255,0.03);padding:10px;border-radius:10px;width:100%;display:flex;justify-content:space-between;margin-top:8px">
            <div>In Progress</div><div class="badge inprogress"><?php echo e($cIn); ?></div>
          </div>
          <div style="background:rgba(255,255,255,0.03);padding:10px;border-radius:10px;width:100%;display:flex;justify-content:space-between;margin-top:8px">
            <div>Completed</div><div class="badge completed"><?php echo e($cDone); ?></div>
          </div>
          <div style="background:rgba(255,255,255,0.03);padding:10px;border-radius:10px;width:100%;display:flex;justify-content:space-between;margin-top:8px">
            <div>On Hold</div><div class="badge onhold"><?php echo e($cHold); ?></div>
          </div>
        </div>

        <div style="margin-top:14px;font-size:14px;opacity:.95">
          <div><strong>Total:</strong> <?php echo e(count($tickets)); ?></div>
        </div>
      </aside>
    </div>
  </div>
</body>
</html>
