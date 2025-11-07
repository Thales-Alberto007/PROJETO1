<?php

require_once "../admin/config.inc.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $id = $_POST["id"];
    $nome = $_POST["nome"];
    $preco = $_POST["preco"];
    $descricao = $_POST["descricao"];

    $sql = "UPDATE produtos SET 
            nome = '$nome',
            preco = '$preco',
            descricao = '$descricao'
            WHERE id = '$id'";

    if(mysqli_query($conexao, $sql)){
        echo "<h3>Produto alterado com sucesso!</h3>";
        echo "<a href='index.php'>Voltar</a>";
    } else {
        echo "<h3>Erro ao alterar!</h3>";
    }
} else {
    echo "Acesso negado!";
}
?>