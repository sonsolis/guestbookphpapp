<?php
$dsn  = 'mysql:host=localhost;dbname=webapp;charset=utf8mb4';
$user = 'webuser';
$pass = 'choose_a_strong_password'; // same as above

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

$stmt = $pdo->query("SELECT id, name, message, created_at FROM guestbook ORDER BY created_at DESC");
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html>
  <head><meta charset="utf-8"><title>DB Test</title></head>
  <body>
    <h1>Guestbook Entries (DB Test)</h1>
    <?php if (!$rows): ?>
      <p>No rows found yet.</p>
    <?php else: ?>
      <ul>
        <?php foreach ($rows as $row): ?>
          <li>
            <strong><?= htmlspecialchars($row['name']) ?></strong>:
            <?= nl2br(htmlspecialchars($row['message'])) ?>
            <em>(<?= htmlspecialchars($row['created_at']) ?>)</em>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </body>
</html>
