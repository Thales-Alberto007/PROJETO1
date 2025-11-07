<?php

    include_once "topo.php";
    include_once "menu.php";

    // área de conteúdo
    if(empty($_SERVER['QUERY_STRING'])){
        $pg = "conteudo";
        include_once "$pg.php";
    }elseif(isset($_GET['pg'])) {
        $pg = $_GET['pg'];
        //evitar subir diretórios
        if(strpos($pg, '..') !== false){
            echo "Página não encontrada";
        } else {
            // se vier "produtos/index", transforma em "produtos/index.php" (NO GERAL VAI EVITAR UM ERRINHO)
            $arquivo = $pg . ".php";
            if(file_exists($arquivo)){
                include_once $arquivo;
            } else {
                echo "Página não encontrada";
            }
        }
    }else{
        echo "Página não encontrada";
    }

    include_once "rodape.php";
?>