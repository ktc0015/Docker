<?php

$host = getenv('DB_HOST') ?: 'db';
$db   = getenv('DB_NAME') ?: 'sampledb';
$user = getenv('DB_USER') ?: 'sampleuser';
$pass = getenv('DB_PASSWORD') ?: 'samplepass';

$maxTries = 30;
$connected = false;
for ($i = 0; $i < $maxTries; $i++) {
    $conn = @new mysqli($host, $user, $pass, $db);
    if ($conn && !$conn->connect_error) { $connected = true; break; }
    sleep(1);
}
if (!$connected) {
    die('DB接続に失敗しました: ' . ($conn ? $conn->connect_error : 'unknown error'));
}

$result = $conn->query("SELECT id, name, email FROM users");
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <title>ユーザー一覧</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Hiragino Kaku Gothic ProN', 'Noto Sans JP', sans-serif; padding: 24px; }
    h1 { margin-bottom: 16px; }
    table { border-collapse: collapse; width: 100%; max-width: 800px; }
    th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
    th { background: #f5f5f5; }
    code { background: #f2f2f2; padding: 2px 6px; border-radius: 4px; }
    .muted { color: #666; }
  </style>
</head>
<body>
  <h1>ユーザー一覧</h1>
  <p class="muted">接続先: host=<code><?php echo htmlspecialchars($host); ?></code>, db=<code><?php echo htmlspecialchars($db); ?></code></p>
  <?php if ($result && $result->num_rows > 0): ?>
    <table>
      <thead>
        <tr><th>ID</th><th>名前</th><th>メール</th></tr>
      </thead>
      <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['id']); ?></td>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['email']); ?></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>データがありません。</p>
  <?php endif; ?>

  <hr>
  <details>
    <summary>動作確認やトラブル時のメモ</summary>
    <ul>
      <li>コンテナ一覧: <code>docker compose ps</code></li>
      <li>ログ監視（DB）: <code>docker compose logs -f db</code></li>
      <li>DBに入る: <code>docker exec -it my-mysql mysql -usampleuser -psamplepass sampledb</code></li>
    </ul>
  </details>
</body>
</html>
<?php
$conn->close();
?>
