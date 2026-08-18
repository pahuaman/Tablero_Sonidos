<?php

    class ObjetoAudio {
        
        private $id;
        private $nombre_archivo;
        private $ruta_archivo;
        private $categoria;

        /** Métodos Get - Set **/
        public function getId() {
            
            return $this->id;

        }//getTd

        public function setId($id) {
            
            $this->id=$id;

        }//setId

        public function getNombreArchivo() {
            
            return $this->nombre_archivo;

        }//getNombreArchivo

        public function setNombreArchivo($nombre_archivo) {
            
            $this->nombre_archivo=$nombre_archivo;

        }//setNombreArchivo

        public function getRutaArchivo() {
            
            return $this->ruta_archivo;

        }//getRutaArchivo

        public function setRutaArchivo($ruta_archivo) {
            
            $this->ruta_archivo=$ruta_archivo;

        }//setArchivo

        // Método Get y Set para la categoría
        public function getCategoria() {
            
            return $this->categoria;

        }//getCategoria

        public function setCategoria($categoria) {
            
            $this->categoria = $categoria;

        }//setCategoria

    }//class
