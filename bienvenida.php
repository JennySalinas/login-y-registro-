<?php

    session_start();

    if(isset($_SESSION['usuarios'])){
        echo'
            <script>
                alert("Por Favor debes iniciar sesion");
                 window.location = "index.php";
            </script>
        ';
        session_destroy();
        die();/*para el código acá para no ejecutar lo de abajo*/

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenida  - Jenni</title>
</head>
<body>
    <h1>¡Bienvenido a mi mundo!</h1>
    <a href ="php/cerrar_session.php">cerrar session</a>
</body>
</html>