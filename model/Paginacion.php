<?php

    require_once("Conectar.php");

    $base = Conectar::conexion();

    $tam = 10;

    // Página actual (segura)
    $pagina = isset($_GET["pagina"]) && is_numeric($_GET["pagina"]) 
            ? (int)$_GET["pagina"] 
            : 1;

    if ($pagina < 1) {
        $pagina = 1;
    }//if

    // Calcular desde dónde empezar
    $desde = ($pagina - 1) * $tam;

    // CONTAR REGISTROS (FORMA CORRECTA)
    $sql_total = "SELECT COUNT(*) FROM archivos_audio";
    $resultado = $base->prepare($sql_total);
    $resultado->execute();
    $total_registros = $resultado->fetchColumn();

    // Total de páginas
    $total_paginas = ceil($total_registros / $tam);
