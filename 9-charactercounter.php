<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Contador de caracteres</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .resultado { margin-top: 10px; padding: 8px; background: #e9ecef; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Contador de caracteres (GET)</h2>
    <form method="GET">
        <label>Digite um texto:</label>
        <input type="text" name="texto" required><br><br>
        <button type="submit" name="contar">Contar</button>
    </form>

    <?php
    if (isset($_GET['contar']) && isset($_GET['texto'])) {
        $texto = $_GET['texto'];
        $qtde = strlen($texto);
        echo "<div class='resultado'>O texto \"$texto\" possui $qtde caractere(s).</div>";
    }
    ?>
</body>
</html>