<?php
require_once 'config.php';
include 'includes/header.php';

$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic server-side validation and sanitization
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if ($message === '') $errors[] = 'Message cannot be empty.';

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)');
            $stmt->execute(['name' => $name, 'email' => $email, 'message' => $message]);
            $success = true;
        } catch (Exception $e) {
            $errors[] = 'Database error: ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>

<main>
  <h1>Contact</h1>

  <?php if ($success): ?>
    <p class="success">Thanks — your message was received.</p>
  <?php else: ?>
    <?php if (!empty($errors)): ?>
      <div class="errors">
        <ul>
          <?php foreach ($errors as $err): ?>
            <li><?php echo htmlspecialchars($err); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="contact.php" novalidate>
      <label>
        Name
        <input type="text" name="name" required value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
      </label>

      <label>
        Email
        <input type="email" name="email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
      </label>

      <label>
        Message
        <textarea name="message" required><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
      </label>

      <button type="submit">Send</button>
    </form>
  <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
