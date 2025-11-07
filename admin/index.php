<?php

    echo "<h1>Painel administrativo</h1>";

    echo "<a href='?pg=clientes-admin'>Listar Clientes</a> | ";
    echo "<a href='?pg=produtos-admin'>Gerenciar Produtos</a>";

    // área do conteúdo
    if(empty($_SERVER['QUERY_STRING'])){
       echo "<h3>Bem-vindo ao painel admin.</h3>";
    }else {
        $pg = $_GET['pg'];
        // evitar acessos de pesssoas indevidas!!!!!
        if(strpos($pg, '..') !== false){
            echo "<h3>Acesso negado</h3>";
        } else {
            $arquivo = $pg . ".php";
            if(file_exists($arquivo)){
                include_once $arquivo;
            } else {
                echo "<h3>Página não encontrada</h3>";
            }
        }
    }
?>