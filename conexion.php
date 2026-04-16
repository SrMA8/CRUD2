<?php

    class Conexion{
        public function conectar(){
            return mysqli_connect(

                $servidor = "localhost",
                $usuario = "root",
                $password = "081005",
                $bd = "crud"
            );
        }
    }

?>