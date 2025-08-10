<?php
require_once 'config.php';

$admin_password = getenv('ADMIN_PASSWORD') ?: 'admin';
$authenticated = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if ($password === $admin_password) {
        $authenticated = true;
    } else {
        $error = 'Invalid password';
    }
}

if ($authenticated) {
    $stmt = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC');
    $messages = $stmt->fetchAll();
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin - Messages</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<h1>Admin - Contact Messages</h1>

<?php if (!$authenticated): ?>
  <?php if ($error): ?><p class="errors"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
  <form method="post">
    <label>Admin Password
      <input type="password" name="password" required>
    </label>
    <button type="submit">Login</button>
  </form>
<?php else: ?>
  <?php if (empty($messages)): ?>
    <p>No messages found.</p>
  <?php else: ?>
    <table border="1" cellpadding="6">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Message</th>
          <th>Created At</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($messages as $msg): ?>
          <tr>
            <td><?php echo $msg['id']; ?></td>
            <td><?php echo htmlspecialchars($msg['name']); ?></td>
            <td><?php echo htmlspecialchars($msg['email']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
            <td><?php echo $msg['created_at']; ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
<?php endif; ?>
</main>
</body>
</html>

