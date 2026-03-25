<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calculadora</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .resultado { margin-top: 10px; padding: 8px; background: #e9ecef; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Calculadora simples (POST)</h2>
    <form method="POST">
        <label>Número 1:</label>
        <input type="number" name="num1" step="any" required><br><br>
        <label>Número 2:</label>
        <input type="number" name="num2" step="any" required><br><br>
        <label>Operação:</label>
        <select name="operacao">
            <option value="soma">+ Soma</option>
            <option value="subtracao">- Subtração</option>
            <option value="multiplicacao">* Multiplicação</option>
            <option value="divisao">/ Divisão</option>
        </select><br><br>
        <button type="submit" name="calcular">Calcular</button>
    </form>

    <?php
    if (isset($_POST['calcular'])) {
        $n1 = $_POST['num1'];
        $n2 = $_POST['num2'];
        $op = $_POST['operacao'];
        if (is_numeric($n1) && is_numeric($n2)) {
            $resultado = null;
            switch ($op) {
                case 'soma': $resultado = $n1 + $n2; $simbolo = '+'; break;
                case 'subtracao': $resultado = $n1 - $n2; $simbolo = '-'; break;
                case 'multiplicacao': $resultado = $n1 * $n2; $simbolo = '*'; break;
                case 'divisao':
                    if ($n2 == 0) {
                        echo "<div class='resultado'>Erro: divisão por zero!</div>";
                        break 2;
                    }
                    $resultado = $n1 / $n2;
                    $simbolo = '/';
                    break;
            }
            if ($resultado !== null) {
                echo "<div class='resultado'>$n1 $simbolo $n2 = $resultado</div>";
            }
        } else {
            echo "<div class='resultado'>Informe números válidos.</div>";
        }
    }
    ?>
</body>
</html>