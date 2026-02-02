<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Lista Deportes</title>
        <link rel="stylesheet" href="views/css/style.css">
    </head>
    <body>
        <header>
            <h1>DEPORTES</h1>
            <h3><a href="index.php?c=C_Deportes&m=formularioDeporte">Introducir Deporte</a></h3>
            <h3><a href="index.php?c=C_Menu&m=volverMenu">VOLVER</a></h3>
        </header>
        <?php

            foreach($deportes as $deporte){
                echo    "<div>".
                            "<h3>".$deporte["nombreDep"]."</h3>".
                            "<img src='img/".$deporte["imagen"]."'>".
                            "<button><a href='index.php?c=C_Deportes&m=modificarFormularioDeporte&id=".$deporte["idDeporte"]."'>MODIFICAR</a></button>".
                            "<button><a href='index.php?c=C_Deportes&m=borrarDeporte&id=".$deporte["idDeporte"]."'>BORRAR</a></button>".
                        "</div>";
            }

        ?>
    </body>
</html>