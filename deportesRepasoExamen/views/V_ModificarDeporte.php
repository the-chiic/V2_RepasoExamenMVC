<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Modificar Deporte</title>
        <link rel="stylesheet" href="views/css/style.css">
    </head>
    <body>
        <header>
            <h1>MODIFICAR DEPORTE</h1>
            <h3><a href="index.php?c=C_Deportes&m=listarDeportes">VOLVER</a></h3>
        </header>
        <form action="index.php?c=C_Deportes&m=modificarDeporte&id=<?php echo $deporte["idDeporte"]; ?>" method="POST" enctype="multipart/form-data">
            <div>
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?php echo $deporte["nombreDep"]; ?>">
            </div>
            <div>
                <label>Imagen:</label>
                <img src="img/<?php echo $deporte["imagen"]; ?>">
                <input type="file" name="imagen" accept="image/png" value>
            </div>
            <div>
                <input type="submit" value="Enviar">
            </div>
        </form>
    </body>
</html>