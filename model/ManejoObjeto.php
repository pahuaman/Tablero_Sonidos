<?php

    /** Incluir el archivo ObjetoAudio.php **/
    include_once("ObjetoAudio.php");

    class ManejoObjeto {

        private $conexion;

        public function __construct($conexion) {
            //throw new \Exception('Not implemented');
            $this->setConexion($conexion);
        }//constructor

        public function setConexion(PDO $conexion) {
            
            $this->conexion=$conexion;
            
        }//setConexion

        public function getContenido($desde, $tam) {
            
            $matriz    = array();
            $contador  = 0;
            
            $sql = "SELECT * FROM archivos_audio ORDER BY id DESC LIMIT :desde, :tam";

            $resultado = $this->conexion->prepare($sql);
            $resultado->bindValue(":desde", $desde, PDO::PARAM_INT);
            $resultado->bindValue(":tam", $tam, PDO::PARAM_INT);
            $resultado->execute();

            while($registro = $resultado->fetch(PDO::FETCH_ASSOC)) {
                
                $audio = new ObjetoAudio();

                $audio->setId($registro["id"]);
                $audio->setNombreArchivo($registro["nombre_archivo"]);
                $audio->setRutaArchivo($registro["ruta_archivo"]);

                $categoria = $registro["categoria"] ?: 'Sin Categoría'; // Si la categoría está vacía o NULL, asigna 'Sin Categoría'
                $audio->setCategoria($registro["categoria"]); // Establecer la categoría

                $matriz[$contador] = $audio;
                $contador++;
                
            }//while

            return $matriz;

        }//getContenidoFecha

        public function getEntradaPorId($id) {
            
            $sql       = "SELECT * FROM archivos_audio WHERE id = :id"; 
            $resultado = $this->conexion->prepare($sql);
            $resultado->bindParam(':id', $id, PDO::PARAM_INT);
            $resultado->execute();

            if ($registro = $resultado->fetch(PDO::FETCH_ASSOC)) {
                // Creamos una nueva instancia de ObjetoAudio y asignamos los valores
                $audio = new ObjetoAudio();
                $audio->setId($registro["id"]);
                $audio->setNombreArchivo($registro["nombre_archivo"]);
                $audio->setRutaArchivo($registro["ruta_archivo"]);
        
                return $audio;  // Retornamos el objeto con la entrada
                
            }//if

            return null;

        }//getEntradaPorId

        public function contarAudios() {
            
            $sql       = "SELECT COUNT(*) as total FROM archivos_audio";
            $resultado = $this->conexion->prepare($sql);
            $resultado->execute();
            $total = $resultado->fetch(PDO::FETCH_ASSOC);
            
            return $total['total'];

        }//contarAudios

        public function insertaContenido(ObjetoAudio $audio) {
            
            $sql = "INSERT INTO archivos_audio (nombre_archivo, ruta_archivo, categoria) VALUES ('" . $audio->getNombreArchivo() . "','" . $audio->getRutaArchivo() . "' , '" . $audio->getCategoria() . "')";
            $this->conexion->exec($sql);

        }//insertaContenido

        public function actualizarContenido(ObjetoAudio $audio) {
            
            $sql = "UPDATE archivos_audio SET nombre_archivo = :nombre, ruta_archivo = :ruta WHERE id = :id";
    
            // Preparar la consulta
            $stmt = $this->conexion->prepare($sql);
    
            // Asociar los parámetros
            $stmt->bindParam(':nombre', $audio->getNombreArchivo(), PDO::PARAM_STR);
            $stmt->bindParam(':ruta', $audio->getRutaArchivo(), PDO::PARAM_STR);
            $stmt->bindParam(':id', $audio->getId(), PDO::PARAM_INT);
    
            // Ejecutar la consulta
            $stmt->execute();

        }//actualizarContenido

    }//class