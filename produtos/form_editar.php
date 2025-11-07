<?php

require_once "../admin/config.inc.php";

$id = $_GET["id"];
$sql = "SELECT * FROM produtos WHERE id = '$id'";
$resultado = mysqli_query($conexao, $sql);

if(mysqli_num_rows($resultado) > 0){
    $dados = mysqli_fetch_array($resultado);
?>

<h2>Editar Produto</h2>

<form action="editar.php" method="post">
    <input type="hidden" name="id" value="<?=$dados['id']?>">

    <label>Nome:</label>
    <input type="text" name="nome" value="<?=$dados['nome']?>"><br>

    <label>Preço:</label>
    <input type="text" name="preco" value="<?=$dados['preco']?>"><br>

    <label>Descrição:</label>
    <input type="text" name="descricao" value="<?=$dados['descricao']?>"><br>

    <input type="submit" value="Salvar Alterações">
</form>

<?php
} else {
    echo "<h2>Produto não encontrado!</h2>";
}
?>