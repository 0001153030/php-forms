<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Par ou Ímpar</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .resultado { margin-top: 10px; padding: 8px; background: #e9ecef; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Verificar se o número é par ou ímpar (GET)</h2>
    <form method="GET">
        <label>Número:</label>
        <input type="number" name="numero" required><br><br>
        <button type="submit" name="verificar">Verificar</button>
    </form>

    <?php
    if (isset($_GET['verificar']) && isset($_GET['numero']) && $_GET['numero'] !== '') {
        $num = intval($_GET['numero']);
        $tipo = ($num % 2 == 0) ? "PAR" : "ÍMPAR";
        echo "<div class='resultado'>O número $num é $tipo.</div>";
    }
    ?>
</body>
</html>