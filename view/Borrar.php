<?php

    include_once("../model/Conectar.php");
    include_once("../model/ManejoObjeto.php");
    include_once("../model/ObjetoAudio.php");

    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        try {
            
            $miconexion = Conectar::conexion();
            $manejoObjetos = new ManejoObjeto($miconexion);

            $entrada = $manejoObjetos->getEntradaPorId($id);

            if ($entrada) {
                // Obtener la ruta del archivo
                $rutaArchivo = $entrada->getRutaArchivo();

                // Eliminar el archivo físico
                if (file_exists($rutaArchivo)) {
                    unlink($rutaArchivo);
                }//if

                $sql = "DELETE FROM archivos_audio WHERE id = :id";
                $stmt = $miconexion->prepare($sql);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->execute();

                echo "<p>La entrada y el archivo de audio se han eliminado correctamente.</p>";
                echo "<a href='../index.php'>Volver al inicio</a>";

            }//if
            else {
                echo "<p>Error, no se pudo encontrar el audio.</p>";
            }//else
        }//try
        catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }//catch
        
    }//if
    else {
        echo "<p>No se proporcionó el ID de la entrada.</p>";
    }//else