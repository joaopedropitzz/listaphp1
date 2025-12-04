<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Calculadora</h1>
    <?php
        if (isset($_GET['nome']) && isset($_GET['email'])) {
            $nome = $_GET['nome'];
            $email = $_GET['email'];
        }
    ?>
    <form action="9.3.php" method="POST">
        <input type="hidden" name="nome" value="<?= htmlspecialchars($nome) ?>">
        <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
        <label for="peso">Peso: </label>
        <input type="number" step="0.01" name="peso" id="peso" required><br><br>
        <label for="altura">Altura: </label>
        <input type="number"  step="0.01" name="altura" id="altura" required><br><br>
        <button type="submit">Calcular</button>
    </form>
</body>
</html>