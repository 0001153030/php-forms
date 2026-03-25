<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Conversor de temperatura</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .resultado { margin-top: 10px; padding: 8px; background: #e9ecef; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Conversor Celsius para Fahrenheit (POST)</h2>
    <form method="POST">
        <label>Temperatura em Celsius:</label>
        <input type="number" name="celsius" step="any" required><br><br>
        <button type="submit" name="converter">Converter</button>
    </form>

    <?php
    if (isset($_POST['converter'])) {
        $c = $_POST['celsius'];
        if (is_numeric($c)) {
            $f = ($c * 9/5) + 32;
            echo "<div class='resultado'>$c °C = " . round($f, 2) . " °F</div>";
        } else {
            echo "<div class='resultado'>Informe um valor numérico.</div>";
        }
    }
    ?>
</body>
</html>