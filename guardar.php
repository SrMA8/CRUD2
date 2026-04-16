<?php
include("crud.php");

    $nombre = $_POST["nombre"];
    $crud = new Crud();

    if($crud->guardar($nombre)){
        header("location:index.php");
    }else{
        echo "no se guardo";
    }