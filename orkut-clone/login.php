<?php
session_start();
require __DIR__ . '/config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $name = trim($_POST['name'] ?? '');

    if ($action === 'register') {
        if ($email && $password && $name) {
            $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $message = 'Email já cadastrado.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
                $stmt->bind_param('sss', $name, $email, $hash);
                if ($stmt->execute()) {
                    $_SESSION['user_id'] = $stmt->insert_id;
                    $_SESSION['user_name'] = $name;
                    header('Location: index.php');
                    exit;
                }
                $message = 'Erro ao registrar.';
            }
        } else {
            $message = 'Preencha nome, email e senha.';
        }
    }

    if ($action === 'login') {
        $stmt = $conn->prepare('SELECT id, name, password_hash FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->bind_result($id, $nameFound, $hash);
        if ($stmt->fetch() && password_verify($password, $hash)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $nameFound;
            header('Location: index.php');
            exit;
        }
        $message = 'Login inválido.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Orkut Clone - Login</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto; }
        form { border: 1px solid #ccc; padding: 16px; margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; }
        input, textarea { width: 100%; padding: 8px; margin-bottom: 12px; }
        .msg { color: #b00; margin-bottom: 12px; }
        a { color: #005faf; }
    </style>
</head>
<body>
    <h1>Orkut Clone</h1>
    <?php if ($message): ?>
        <div class="msg"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post">
        <h2>Entrar</h2>
        <input type="hidden" name="action" value="login">
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Senha</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>

    <form method="post">
        <h2>Criar conta</h2>
        <input type="hidden" name="action" value="register">
        <label>Nome</label>
        <input type="text" name="name" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Senha</label>
        <input type="password" name="password" required>
        <button type="submit">Registrar</button>
    </form>
</body>
</html>
