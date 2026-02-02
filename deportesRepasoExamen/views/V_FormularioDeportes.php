<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Formulario Deportes</title>
        <link rel="stylesheet" href="views/css/style.css">
    </head>
    <body>
        <header>
            <h1>FORMULARIO DEPORTES</h1>
            <h3><a href="index.php?c=C_Deportes&m=listarDeportes">VOLVER</a></h3>
        </header>
        <form action="index.php?c=C_Deportes&m=introducirDeporte" method="POST" enctype="multipart/form-data">
            <div>
                <label>Nombre:</label>
                <input type="text" name="nombre" placeholder="Fútbol">
            </div>
            <div>
                <label>Imagen:</label>
                <input type="file" name="imagen" accept="image/png">
            </div>
            <div>
                <input type="submit" value="Enviar">
            </div>
        </form>
    </body>
</html>