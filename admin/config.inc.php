<?php

    // Conexão com o banco de dados 'projeto1'
    $conexao = mysqli_connect("localhost", "root", "", "projeto1");

    if(!$conexao){
       echo "<h2>Erro ao conectar o banco de dados</h2>";
       exit;
    }

    mysqli_set_charset($conexao, "utf8mb4");
?>