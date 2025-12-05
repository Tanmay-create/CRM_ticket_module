<?php
require_once 'functions.php';
require_auth();
$user = current_user();
$id = intval($_GET['id'] ?? 0);

// Only author can edit full details
if (!is_author($id, $user['id'])) {
    echo 'Access denied.'; exit;
}

$stmt = pdo()->prepare('SELECT * FROM tickets WHERE id = ?');
$stmt->execute([$id]);
$ticket = $stmt->fetch();
if (!$ticket) { echo 'Not found'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? $ticket['status'];
    $file_path = $ticket['file_path'];

    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $f = $_FILES['file'];
        $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
        $fname = uniqid('f_', true) . '.' . $ext;
        $dest = __DIR__ . '/uploads/' . $fname;
        if (move_uploaded_file($f['tmp_name'], $dest)) {
            $file_path = 'uploads/' . $fname;
        }
    }

    if ($name === '') {
        flash('Name required.');
    } else {
        $stmt = pdo()->prepare('UPDATE tickets SET name=?,description=?,status=?,file_path=?,updated_at=NOW() WHERE id = ?');
        $stmt->execute([$name,$description,$status,$file_path,$id]);
        header('Location: view_ticket.php?id=' . $id);
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Edit Ticket | CRM</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="edit_ticket.css">
</head>
<body>
  <div class="card">
    <h2>Edit Ticket</h2>

    <?php if ($m = flash()): ?><div style="color:#ffccd5;background:rgba(255,0,0,0.08);padding:10px;border-radius:8px;margin:8px 0;"><?php echo e($m); ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <label>Name</label>
      <input name="name" value="<?php echo e($ticket['name']); ?>" required>

      <label>Description</label>
      <textarea name="description"><?php echo e($ticket['description']); ?></textarea>

      <div class="row">
        <div class="col">
          <label>Status</label>
          <select name="status">
            <option value="pending" <?php echo $ticket['status']=='pending'?'selected':''; ?>>pending</option>
            <option value="inprogress" <?php echo $ticket['status']=='inprogress'?'selected':''; ?>>inprogress</option>
            <option value="completed" <?php echo $ticket['status']=='completed'?'selected':''; ?>>completed</option>
            <option value="onhold" <?php echo $ticket['status']=='onhold'?'selected':''; ?>>onhold</option>
          </select>
        </div>

        <div class="col">
          <label>Replace File</label>
          <input type="file" name="file">
          <?php if ($ticket['file_path']): ?>
            <div class="file-note">Current file: <a style="color:#fff;text-decoration:underline" href="<?php echo e($ticket['file_path']); ?>" target="_blank">Download</a></div>
          <?php endif; ?>
        </div>
      </div>

      <button class="btn" type="submit">Save</button>
      <a class="back" href="view_ticket.php?id=<?php echo e($ticket['id']); ?>">Back</a>
    </form>
  </div>
</body>
</html>
