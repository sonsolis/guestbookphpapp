<?php
$dsn  = 'mysql:host=localhost;dbname=webapp;charset=utf8mb4';
$user = 'webuser';
$pass = 'choose_a_strong_password'; // same as before

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo "DB connection failed: " . htmlspecialchars($e->getMessage());
    exit;
}

$error = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $message === '') {
        $error = 'Name and message are required.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO guestbook (name, message) VALUES (:name, :message)");
        $stmt->execute([
            ':name'    => $name,
            ':message' => $message,
        ]);
        // Redirect to avoid form resubmission on refresh
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }
}

// Fetch messages
$stmt = $pdo->query("SELECT name, message, created_at FROM guestbook ORDER BY created_at DESC");
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Pi Guestbook</title>
</head>
<body>
  <h1>Pi Guestbook</h1>

  <?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <p>
      <label>
        Name:<br>
        <input type="text" name="name" required>
      </label>
    </p>
    <p>
      <label>
        Message:<br>
        <textarea name="message" rows="4" cols="40" required></textarea>
      </label>
    </p>
    <button type="submit">Sign Guestbook</button>
  </form>

  <hr>

  <h2>Entries</h2>
  <?php if (!$rows): ?>
    <p>No entries yet. Be the first!</p>
  <?php else: ?>
    <ul>
      <?php foreach ($rows as $row): ?>
        <li>
          <strong><?= htmlspecialchars($row['name']) ?></strong>
          (<?= htmlspecialchars($row['created_at']) ?>):<br>
          <?= nl2br(htmlspecialchars($row['message'])) ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</body>
</html>
