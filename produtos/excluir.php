<?php

require_once "../admin/config.inc.php";

$id = $_GET["id"];

$sql = "DELETE FROM produtos WHERE id = '$id'";

if(mysqli_query($conexao, $sql)){
    echo "<h3>Produto excluído com sucesso!</h3>";
    echo "<a href='index.php'>Voltar</a>";
} else {
    echo "<h3>Erro ao excluir!</h3>";
}
?>