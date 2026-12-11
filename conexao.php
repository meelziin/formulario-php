<?php
    $endereco = "localhost"; // endereço do servidor MySQL
    $nome = "sistema"; // nome do banco de dados
    $usuario = "root"; // nome de usuário do MySQL
    $senha = ""; // senha do usuário do MySQL

    $conexao = mysqli_connect($endereco, $usuario, $senha, $nome); // cria a conexão com o banco de dados

    if (!$conexao) {
        die("Erro na conexão: " . mysqli_connect_error()); // se houver algum erro na conexão, exibe a mensagem de erro e encerra o script
    }else{
        echo "Conexão realizada com sucesso!";
    }
?>