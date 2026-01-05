<?php
require __DIR__ . '/config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'add' && $title) {
        $stmt = $conn->prepare('INSERT INTO projects (title, description, link) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $title, $description, $link);
        $stmt->execute();
    }

    if ($action === 'edit' && $id && $title) {
        $stmt = $conn->prepare('UPDATE projects SET title = ?, description = ?, link = ? WHERE id = ?');
        $stmt->bind_param('sssi', $title, $description, $link, $id);
        $stmt->execute();
    }

    if ($action === 'delete' && $id) {
        $stmt = $conn->prepare('DELETE FROM projects WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
}

$projects = [];
$res = $conn->query('SELECT * FROM projects ORDER BY created_at DESC');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $projects[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>CRUD Basico - Maria</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 820px; margin: 20px auto; }
        header { margin-bottom: 20px; }
        form { border: 1px solid #ccc; padding: 12px; margin-bottom: 16px; }
        input, textarea { width: 100%; padding: 8px; margin-bottom: 10px; }
        .card { border: 1px solid #ddd; padding: 12px; margin-bottom: 10px; }
        .meta { color: #777; font-size: 12px; }
        a { color: #005faf; }
    </style>
</head>
<body>
    <header>
        <h1>Portfólio - Maria</h1>
        <p>CRUD simples de projetos.</p>
    </header>

    <form method="post">
        <h3>Novo projeto</h3>
        <input type="hidden" name="action" value="add">
        <label>Título</label>
        <input type="text" name="title" required>
        <label>Descrição</label>
        <textarea name="description" rows="3"></textarea>
        <label>Link</label>
        <input type="url" name="link" placeholder="https://...">
        <button type="submit">Salvar</button>
    </form>

    <?php foreach ($projects as $p): ?>
        <div class="card">
            <form method="post">
                <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                <label>Título</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($p['title']); ?>" required>
                <label>Descrição</label>
                <textarea name="description" rows="3"><?php echo htmlspecialchars($p['description']); ?></textarea>
                <label>Link</label>
                <input type="url" name="link" value="<?php echo htmlspecialchars($p['link']); ?>">
                <div>
                    <button type="submit" name="action" value="edit">Atualizar</button>
                    <button type="submit" name="action" value="delete" onclick="return confirm('Excluir projeto?');">Excluir</button>
                </div>
                <div class="meta">Criado em <?php echo $p['created_at']; ?></div>
            </form>
        </div>
    <?php endforeach; ?>
</body>
</html>
