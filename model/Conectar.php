<?php

    class Conectar {

        public static function conexion() {
            
            try {
                
                $miconexion = new PDO('mysql:host=localhost; dbname=bbddblog', 'root', '');
                $miconexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $miconexion->exec("SET CHARACTER SET utf8");

            }//try
            catch(Exception $e) {

                die("Error: " . $e->getMessage() . "<br>");
                echo "Línea del error: " . $e->getLine();

            }//catch
            
            return $miconexion;
            
        }//conexion

    }//class
