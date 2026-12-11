<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste</title>
</head>
<body>
    <?php
    include './conexao.php';
    echo "<p>Olá, mundo!</p>";

    $idade = 25;
    if ($idade >= 18) {
        echo "<p>Você é maior de idade, pode votar.</p>";
    } else {
        echo "<p>Você é menor de idade, não pode votar.</p>";
    }
    ?>
</body>
</html>