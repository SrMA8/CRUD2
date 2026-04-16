<?php
    include("crud.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="contenedor">
        <div class="titulo">Ingresa tus datos</div>
            <form action="guardar.php" method="post">
                <input class="input" type="text" name="nombre" placeholder="Ej: Carlos" required>
                <button class="boton">ENVIAR</button>
            </form>
            <br>
            <table class="tabla">
                <tr>
                    <th>Nombre</th>
                    <th>Editar</th>
                    <th>Eliminar</th>
                </tr>
                <?php
                    $crud = new Crud();
                    $datos= $crud->mostrar();
                    foreach ($datos as $dato):
                        $id = $dato['id'];
                ?>
                <tr>
                    <th><?php echo $dato['nombre'];?></th>
                    <th>
                        <a style="color:#b300ff" href="editar.php?id=<?php echo $dato['id']; ?>">Editar</a>
                    </th>
                    <th>
                        <a style="color:#b300ff" href="eliminar.php?id=<?php echo $dato['id']; ?>">Eliminar</a>
                    </th>
                </tr>
                <?php
                    endforeach
                ?> 
            </table>
        </div>
    </div>
</body>
</html>