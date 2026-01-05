<?php
session_start();
require __DIR__ . '/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $about = trim($_POST['about'] ?? '');
    if ($name) {
        $stmt = $conn->prepare('UPDATE users SET name = ?, about = ? WHERE id = ?');
        $stmt->bind_param('ssi', $name, $about, $userId);
        if ($stmt->execute()) {
            $_SESSION['user_name'] = $name;
            $message = 'Perfil atualizado.';
        }
    } else {
        $message = 'Nome obrigatório.';
    }
}

$stmt = $conn->prepare('SELECT name, email, about FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->bind_result($name, $email, $about);
$stmt->fetch();
$stmt->close();
$about = $about ?? ''; // avoid null warnings in htmlspecialchars
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Perfil - Orkut Clone</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 620px; margin: 20px auto; }
        form { border: 1px solid #ccc; padding: 16px; }
        label { display: block; margin-bottom: 6px; }
        input, textarea { width: 100%; padding: 8px; margin-bottom: 12px; }
        .msg { color: #0a7500; margin-bottom: 12px; }
        a { color: #005faf; }
    </style>
</head>
<body>
    <h1>Perfil</h1>
    <p><a href="index.php">Voltar</a></p>
    <?php if ($message): ?><div class="msg"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <form method="post">
        <label>Nome</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
        <label>Email (somente leitura)</label>
        <input type="email" value="<?php echo htmlspecialchars($email); ?>" disabled>
        <label>Sobre</label>
        <textarea name="about" rows="4"><?php echo htmlspecialchars($about); ?></textarea>
        <button type="submit">Salvar</button>
    </form>
</body>
</html>
