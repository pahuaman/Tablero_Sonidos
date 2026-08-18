<?php
    
    require_once '../model/Conectar.php';
    require_once '../model/ManejoObjeto.php';
    require_once '../model/ObjetoAudio.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        $id         = $_POST['id'];
        $nombre     = $_POST['nombre'];
        $rutaActual = $_POST['ruta'];
    
        $db          = new Conectar();
        $conexion    = $db->conexion();
        $gestorAudio = new ManejoObjeto($conexion);

        // Verificar si se ha subido un nuevo archivo
        if ($_FILES['audio']['name']) {
            // Nombre del archivo
            $nombreArchivo = $_FILES['audio']['name'];
        
            // Ruta donde se guardará el archivo
            $rutaDestino = '../uploads/' . $nombreArchivo;
        
            // Mover el archivo a la carpeta de uploads
            if (move_uploaded_file($_FILES['audio']['tmp_name'], $rutaDestino)) {
                $rutaArchivo = $rutaDestino;
            }//if
            else {
                die("Hubo un error al subir el archivo.");
            }//else
            
        }//if
        else {
            $rutaArchivo = $rutaActual;
        }//else

        $audio = new ObjetoAudio();
        $audio->setId($id);
        $audio->setNombreArchivo($nombre);
        $audio->setRutaArchivo($rutaArchivo);

        try {

            $gestorAudio->actualizarContenido($audio);
            header('Location: ../view/MostrarAudios.php');
            exit();

        }//try
        catch (Exception $e) {
            die("Error al actualizar el registro: " . $e->getMessage());
        }//catch

    }//if
