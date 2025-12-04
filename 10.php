<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <style>
        .numero {
            display: inline-block;
            margin: 5px;
            padding: 10px;
            font-weight: bold;
            color:rgba(118, 111, 121, 1);
            background-color:rgba(0, 0, 0, 1);
            border: 2px solidrgb(56, 210, 55);
            border-radius: 3px;           
        }
    </style>
</head>
<body>  
    <form method="POST">
        <label for="inicio">inicio:</label>
        <input type="number" id="inicio" name="inicio" required>
        <label for="fim">Fim:</label>
        <input type="number" id="fim" name="fim" required>
        <button type="submit">Clique aqui</button>
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $inicio = intval($_POST['inicio']);
        $fim = intval($_POST['fim']);        
        if ($inicio > $fim) {
            [$inicio, $fim] = [$fim, $inicio];
        }
        echo "<h3>Números no intervalo de $inicio a $fim:</h3>";
        for ($i = $inicio; $i <= $fim; $i++) {
            echo "<span class='numero'>$i</span>";
        }
    }
    ?>
</body>
</html>