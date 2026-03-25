<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .resultado { margin-top: 10px; padding: 8px; border-radius: 4px; }
        .sucesso { background: #d4edda; color: #155724; }
        .erro { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <h2>Login simples (POST)</h2>
    <!-- A senha correta está na seção PHP -->
    <form method="POST">
        <label>Usuário:</label>
        <input type="text" name="usuario" required><br><br>
        <label>Senha:</label>
        <input type="password" name="senha" required><br><br>
        <button type="submit" name="login">Entrar</button>
    </form>

    <?php
    $usuario_correto = "admin";
    $senha_correta = "admin123";

    if (isset($_POST['login'])) {
        $user = $_POST['usuario'];
        $pass = $_POST['senha'];
        if ($user === $usuario_correto && $pass === $senha_correta) {
            echo "<div class='resultado sucesso'>Login bem-sucedido! Bem-vindo, $user.</div>";
        } else {
            echo "<div class='resultado erro'>Usuário ou senha incorretos.</div>";
        }
    }
    ?>
</body>
</html>
