<?php

require_once "../admin/config.inc.php";

$sql = "SELECT * FROM produtos";
$resultado = mysqli_query($conexao, $sql);

echo "<h2>Lista de Produtos</h2>";
echo "<a href='form_cadastrar.php' class='btn btn-primary'>Cadastrar Produto</a><br><br>";

if (mysqli_num_rows($resultado) > 0) {
?>
    <table class="table">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Preço</th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php
            while($dados = mysqli_fetch_array($resultado)) {
        ?>
            <tr>
                <td><?=$dados['nome']?></td>
                <td><?=$dados['preco']?></td>
                <td><?=$dados['descricao']?></td>
                <td>
                    <a href="form_editar.php?id=<?=$dados['id']?>">Editar</a> |
                    <a href="excluir.php?id=<?=$dados['id']?>" onclick="return confirm('Confirma exclusão?');">Excluir</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
<?php
} else {
    echo "<h3>Nenhum produto cadastrado.</h3>";
}
?>