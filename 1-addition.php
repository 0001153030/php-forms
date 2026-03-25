<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Soma de dois números</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .resultado { margin-top: 10px; padding: 8px; background: #e9ecef; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Soma de dois números (POST)</h2>
    <form method="POST">
        <label>Número 1:</label>
        <input type="number" name="num1" step="any" required><br><br>
        <label>Número 2:</label>
        <input type="number" name="num2" step="any" required><br><br>
        <button type="submit" name="calcular">Somar</button>
    </form>

    <?php
    if (isset($_POST['calcular'])) {
        $n1 = $_POST['num1'];
        $n2 = $_POST['num2'];
        if (is_numeric($n1) && is_numeric($n2)) {
            $soma = $n1 + $n2;
            echo "<div class='resultado'>Resultado: $n1 + $n2 = $soma</div>";
        } else {
            echo "<div class='resultado'>Informe números válidos.</div>";
        }
    }
    ?>
</body>
</html>