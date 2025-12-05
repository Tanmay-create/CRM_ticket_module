<?php
require_once 'functions.php';
require_auth();
$user = current_user();

// Default ticket values to avoid undefined variable errors
$ticket = [
    'file_path' => '',
    'name' => '',
    'description' => '',
    'status' => 'pending'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = 'pending'; // default for new ticket
    $file_path = null;

    // file upload handling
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
        flash('Name is required.');
    } else {
        $stmt = pdo()->prepare(
            'INSERT INTO tickets (name,description,status,file_path,created_by) VALUES (?,?,?,?,?)'
        );
        $stmt->execute([$name,$description,$status,$file_path,$user['id']]);
        header('Location: dashboard.php');
        exit;
    }
}
?>

<?php if ($ticket['file_path']): ?>
    <?php
    $ext = strtolower(pathinfo($ticket['file_path'], PATHINFO_EXTENSION));
    $image_types = ['jpg','jpeg','png','gif','webp'];
    ?>
    <p><strong>Attachment:</strong><br>
    <?php if (in_array($ext, $image_types)): ?>
        <img src="<?php echo e($ticket['file_path']); ?>" alt="Ticket Image" style="max-width:500px; max-height:400px; border:1px solid #ccc; padding:5px;">
        <br>
    <?php endif; ?>
    <a href="<?php echo e($ticket['file_path']); ?>" download>Download File</a>
    </p>
<?php endif; ?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Create Ticket | CRM</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="create_ticket.css">
</head>
<body>
  <div class="card">
    <h2>Create Ticket</h2>

    <?php if ($m = flash()): ?>
        <div style="color:#ffd6d6;background:rgba(255,0,0,0.06);padding:10px;border-radius:8px;margin-top:8px;">
            <?php echo e($m); ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <label>Name</label>
      <input name="name" required>

      <label>Description</label>
      <textarea name="description"></textarea>

      <label>File</label>
      <input type="file" name="file">

      <div style="margin-top:12px">
        <button class="btn" type="submit">Create</button>
        <a class="back" href="dashboard.php">Back</a>
      </div>
    </form>
  </div>
</body>
</html>
