<?php
include("conexion.php");

    class Crud extends Conexion {  //Aqui agarramos lo de la otra clase que esta en conexion 
        public function guardar($nombre){
            $conexion = parent::conectar();
            $sql ="INSERT INTO t_nombre (nombre) VALUES ('$nombre')";
            $respuesta = mysqli_query ($conexion, $sql);
            return $respuesta;
        }

        public function mostrar (){
            $conexion = parent::conectar();
            $sql ="SELECT*FROM t_nombre";
            $respuesta = mysqli_query($conexion, $sql);
            return mysqli_fetch_all(
                $respuesta, MYSQLI_ASSOC
            );
        }

        public function eliminar ($id){
            $conexion = parent::conectar();
            $sql ="DELETE FROM t_nombre WHERE id = $id";
            $resultado = mysqli_query($conexion, $sql);
            return $resultado;  
        }

        public function editar ($id, $nombre){
            $conexion = parent::conectar();
            $sql = "UPDATE t_nombre SET nombre = '$nombre' WHERE id = $id";
            $resultado = mysqli_query($conexion, $sql);
            return $resultado;  

        }
    }

?>