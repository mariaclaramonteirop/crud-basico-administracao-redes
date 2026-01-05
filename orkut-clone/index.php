<?php
session_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$message = '';

// Create or update or delete posts
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $body = trim($_POST['body'] ?? '');
    $postId = (int) ($_POST['post_id'] ?? 0);

    if ($action === 'add' && $body) {
        $stmt = $conn->prepare('INSERT INTO posts (user_id, body) VALUES (?, ?)');
        $stmt->bind_param('is', $userId, $body);
        $stmt->execute();
    }

    if ($action === 'edit' && $postId && $body) {
        // Restrict edit to owner
        $stmt = $conn->prepare('UPDATE posts SET body = ? WHERE id = ? AND user_id = ?');
        $stmt->bind_param('sii', $body, $postId, $userId);
        $stmt->execute();
    }

    if ($action === 'delete' && $postId) {
        $stmt = $conn->prepare('DELETE FROM posts WHERE id = ? AND user_id = ?');
        $stmt->bind_param('ii', $postId, $userId);
        $stmt->execute();
    }
}

// Fetch current user
$stmt = $conn->prepare('SELECT name, about FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->bind_result($userName, $about);
$stmt->fetch();
$stmt->close();
$about = $about ?? '';

// Fetch posts
$posts = [];
$sql = 'SELECT p.id, p.body, p.created_at, u.name, p.user_id FROM posts p JOIN users u ON u.id = p.user_id ORDER BY p.created_at DESC';
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Orkut Clone - Mural</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 820px; margin: 20px auto; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .card { border: 1px solid #ccc; padding: 12px; margin-bottom: 12px; }
        textarea { width: 100%; min-height: 80px; padding: 8px; }
        .post-actions { display: flex; gap: 8px; margin-top: 8px; }
        .meta { color: #777; font-size: 12px; }
        a { color: #005faf; }
    </style>
</head>
<body>
    <header>
        <div>
            <strong><?php echo htmlspecialchars($userName); ?></strong>
            <div class="meta">"<?php echo htmlspecialchars($about ?? 'Sem recado'); ?>"</div>
        </div>
        <nav>
            <a href="profile.php">Perfil</a> | <a href="logout.php">Sair</a>
        </nav>
    </header>

    <div class="card">
        <h3>Novo recado</h3>
        <form method="post">
            <input type="hidden" name="action" value="add">
            <textarea name="body" required placeholder="Escreva algo..."></textarea>
            <button type="submit">Publicar</button>
        </form>
    </div>

    <?php foreach ($posts as $post): ?>
        <div class="card">
            <div class="meta">Por <?php echo htmlspecialchars($post['name']); ?> em <?php echo $post['created_at']; ?></div>
            <?php if ($post['user_id'] === $userId): ?>
                <form method="post" style="margin-top: 8px;">
                    <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                    <textarea name="body" required><?php echo htmlspecialchars($post['body']); ?></textarea>
                    <div class="post-actions">
                        <button type="submit" name="action" value="edit">Salvar</button>
                        <button type="submit" name="action" value="delete" onclick="return confirm('Excluir?');">Excluir</button>
                    </div>
                </form>
            <?php else: ?>
                <p><?php echo nl2br(htmlspecialchars($post['body'])); ?></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</body>
</html>
