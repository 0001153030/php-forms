<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Média de notas</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .resultado { margin-top: 10px; padding: 8px; background: #e9ecef; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Média de notas (POST)</h2>
    <form method="POST">
        <label>Nota 1:</label>
        <input type="number" name="nota1" step="0.1" min="0" max="10" required><br><br>
        <label>Nota 2:</label>
        <input type="number" name="nota2" step="0.1" min="0" max="10" required><br><br>
        <label>Nota 3:</label>
        <input type="number" name="nota3" step="0.1" min="0" max="10" required><br><br>
        <button type="submit" name="calcular">Calcular Média</button>
    </form>

    <?php
    if (isset($_POST['calcular'])) {
        $n1 = $_POST['nota1'];
        $n2 = $_POST['nota2'];
        $n3 = $_POST['nota3'];
        if (is_numeric($n1) && is_numeric($n2) && is_numeric($n3)) {
            $media = ($n1 + $n2 + $n3) / 3;
            $status = ($media >= 6) ? "APROVADO" : "REPROVADO";
            echo "<div class='resultado'>Média: " . number_format($media, 2) . " - Situação: $status</div>";
        } else {
            echo "<div class='resultado'>Informe todas as notas corretamente.</div>";
        }
    }
    ?>
</body>
</html>