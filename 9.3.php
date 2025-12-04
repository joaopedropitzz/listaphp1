<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Resultado</h1>
    <?php
        if (isset($_POST['nome'], $_POST['email'], $_POST['peso'], $_POST['altura'])) {
            $nome = $_POST['nome'];
            $email = $_POST['email'];
            $peso = $_POST['peso'];
            $altura = $_POST['altura'];
            $imc = $peso / ($altura * $altura);
            $imc = number_format($imc, 2);
        }
    ?>
    <p>Nome: <?= htmlspecialchars($nome) ?></p>
    <p>Email: <?= htmlspecialchars($email) ?></p>
    <p>Peso: <?= $peso ?> kg</p>
    <p>Altura: <?= $altura ?> m</p>
    <p>IMC: <?= $imc ?></p>
</body>
</html>