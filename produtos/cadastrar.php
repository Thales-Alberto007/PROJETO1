<?php

require_once "../admin/config.inc.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nome = $_POST["nome"];
    $preco = $_POST["preco"];
    $descricao = $_POST["descricao"];

    $sql = "INSERT INTO produtos (nome, preco, descricao)
            VALUES ('$nome', '$preco', '$descricao')";

    if(mysqli_query($conexao, $sql)){
        echo "<h3>Produto cadastrado com sucesso!</h3>";
        echo "<a href='index.php'>Voltar</a>";
    } else {
        echo "<h3>Erro ao cadastrar!</h3>";
    }
} else {
    echo "Acesso negado!";
}
?>