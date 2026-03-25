<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Nome completo</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .resultado { margin-top: 10px; padding: 8px; background: #e9ecef; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Nome completo (GET)</h2>
    <form method="GET">
        <label>Nome:</label>
        <input type="text" name="nome" required><br><br>
        <label>Sobrenome:</label>
        <input type="text" name="sobrenome" required><br><br>
        <button type="submit" name="enviar">Exibir</button>
    </form>

    <?php
    if (isset($_GET['enviar']) && isset($_GET['nome']) && isset($_GET['sobrenome'])) {
        $nome = htmlspecialchars($_GET['nome']);
        $sobrenome = htmlspecialchars($_GET['sobrenome']);
        $completo = $nome . ' ' . $sobrenome;
        echo "<div class='resultado'>Nome completo: $completo</div>";
    }
    ?>
</body>
</html>