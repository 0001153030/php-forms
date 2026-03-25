<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Verificador de idade</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .resultado { margin-top: 10px; padding: 8px; background: #e9ecef; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Verificar maioridade (GET)</h2>
    <form method="GET">
        <label>Idade:</label>
        <input type="number" name="idade" min="0" required><br><br>
        <button type="submit" name="verificar">Verificar</button>
    </form>

    <?php
    if (isset($_GET['verificar']) && isset($_GET['idade']) && $_GET['idade'] !== '') {
        $idade = intval($_GET['idade']);
        $status = ($idade >= 18) ? "maior de idade" : "menor de idade";
        echo "<div class='resultado'>Pessoa com $idade anos é $status.</div>";
    }
    ?>
</body>
</html>