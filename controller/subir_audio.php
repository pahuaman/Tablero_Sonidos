<?php

    require_once '../model/ObjetoAudio.php';
    require_once '../model/ManejoObjeto.php';
    require_once '../model/Conectar.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['audio']) && isset($_POST['nombre']) && isset($_POST['categoria'])) {

        $nombreArchivo         = $_POST['nombre'];
        $categoriaSeleccionada = $_POST['categoria'];
        $archivoTemporal       = $_FILES['audio']['tmp_name'];
        $nombreArchivoReal     = $_FILES['audio']['name'];  

        // Validar categoría
        $categoriasValidas = ['Nimu', 'Solem', 'Pato', 'Varios'];
            
        if (!in_array($categoriaSeleccionada, $categoriasValidas)) {
            die("Categoría inválida.");
        }//if

        // Ruta destino física para mover el archivo
        $rutaFisica = __DIR__ . '/../uploads/' . $nombreArchivoReal;

        // Ruta relativa para la base de datos (accesible desde el navegador)
        $rutaRelativa = 'uploads/' . $nombreArchivoReal;

        if (move_uploaded_file($archivoTemporal, $rutaFisica)) {

            $audio = new ObjetoAudio();
            $audio->setNombreArchivo($nombreArchivo);
            $audio->setRutaArchivo($rutaRelativa);
            $audio->setCategoria($categoriaSeleccionada);

            $db = new Conectar();
            $conexion = $db->conexion();
            $gestorAudio = new ManejoObjeto($conexion);
            $gestorAudio->insertaContenido($audio);

            header('Location: ../index.php');
            exit();
            
        }//if
        else {
            echo "Error al subir el archivo.";
        }//else

    }//if
    else {
        echo "Faltan datos del formulario.";
    }//else