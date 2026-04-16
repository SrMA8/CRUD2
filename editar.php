<?php
include("crud.php");

$crud = new Crud();

if (isset($_POST['nombre'])) {

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];

    if ($crud->editar($id, $nombre)){
        header("location:index.php");
    }else{
        echo "no se puede editar";
    }

} else {
    $id = $_GET['id'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="contenedor">
        <div class="titulo">Actualiza tus datos</div>
            <form action="editar.php" method="post">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input class="input" type="text" name="nombre" placeholder="Nuevo Nombre" required>
            <button class="boton">Actualizar</button>
        </form>
    </div>
</div>
</body>
</html>

