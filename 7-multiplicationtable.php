<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Tabuada</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .resultado { margin-top: 10px; padding: 8px; background: #e9ecef; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Tabuada (POST)</h2>
    <form method="POST">
        <label>Número:</label>
        <input type="number" name="numero" min="1" step="1" required><br><br>
        <button type="submit" name="gerar">Gerar Tabuada</button>
    </form>

    <?php
    if (isset($_POST['gerar'])) {
        $n = intval($_POST['numero']);
        if ($n > 0) {
            echo "<div class='resultado' style='text-align:left;'>Tabuada do $n:<br>";
            for ($i = 1; $i <= 10; $i++) {
                echo "$n x $i = " . ($n * $i) . "<br>";
            }
            echo "</div>";
        } else {
            echo "<div class='resultado'>Informe um número inteiro positivo.</div>";
        }
    }
    ?>
</body>
</html>