<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Modificación Incorrecta Deporte</title>
        <link rel="stylesheet" href="views/css/style.css">
    </head>
    <body>
        <h1><?php echo $mensajeError; ?></h1>
        <h3><a href="index.php?c=C_Deportes&m=modificarFormularioDeporte&id=<?php echo $deporte["idDeporte"] ?>">VOLVER</a></h3>
    </body>
</html>